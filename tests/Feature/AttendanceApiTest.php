<?php

use App\Models\AttendanceLog;
use App\Models\Employee;
use App\Models\Property;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Attendance API Hotel',
        'slug' => 'attendance-api-hotel',
        'region_code' => 'ID-JK',
        'total_rooms' => 5,
        'is_active' => true,
    ]);
    $this->employee = Employee::create([
        'property_id' => $this->property->id,
        'employee_no' => 'EMP-API-001',
        'first_name' => 'Siti',
        'last_name' => 'Rahayu',
        'position' => 'Receptionist',
        'department' => 'Front Office',
        'joined_at' => '2024-01-10',
        'basic_salary' => 5000000,
        'is_active' => true,
    ]);
    $this->user = User::create([
        'name' => 'HR Staff',
        'email' => 'hr-api-'.uniqid().'@x.com',
        'password' => bcrypt('password-password'),
        'property_id' => $this->property->id,
    ]);
    Sanctum::actingAs($this->user);
    app()->instance('current_property', $this->property);
});

it('clock-in via API mencatat kehadiran dan mengembalikan 201', function () {
    $res = $this->postJson('/api/v1/hr/attendance/clock', [
        'employee_id' => $this->employee->id,
        'date' => '2026-11-17',
        'clock_in' => '08:00:00',
        'status' => 'present',
    ]);

    $res->assertCreated();

    $log = AttendanceLog::where('employee_id', $this->employee->id)
        ->whereDate('date', '2026-11-17')
        ->firstOrFail();

    expect($log->status)->toBe('present')
        ->and($log->clock_in->format('H:i'))->toBe('08:00');
});

it('menolak clock-in karyawan nonaktif dengan 422', function () {
    $inactive = Employee::create([
        'property_id' => $this->property->id,
        'employee_no' => 'EMP-API-002',
        'first_name' => 'Budi',
        'position' => 'Housekeeping',
        'department' => 'Housekeeping',
        'joined_at' => '2023-05-01',
        'basic_salary' => 4500000,
        'is_active' => false,
    ]);

    $this->postJson('/api/v1/hr/attendance/clock', [
        'employee_id' => $inactive->id,
        'date' => '2026-11-17',
        'clock_in' => '08:00:00',
        'status' => 'present',
    ])->assertUnprocessable();

    expect(AttendanceLog::where('employee_id', $inactive->id)->count())->toBe(0);
});

it('menolak clock-in duplikat di hari yang sama dengan 422', function () {
    $this->postJson('/api/v1/hr/attendance/clock', [
        'employee_id' => $this->employee->id,
        'date' => '2026-11-17',
        'clock_in' => '08:00:00',
        'status' => 'present',
    ])->assertCreated();

    $this->postJson('/api/v1/hr/attendance/clock', [
        'employee_id' => $this->employee->id,
        'date' => '2026-11-17',
        'clock_in' => '08:05:00',
        'status' => 'present',
    ])->assertUnprocessable();

    expect(AttendanceLog::where('employee_id', $this->employee->id)->whereDate('date', '2026-11-17')->count())->toBe(1);
});

it('mengembalikan 404 untuk karyawan dari properti lain', function () {
    $otherProperty = Property::create([
        'name' => 'Other Hotel',
        'slug' => 'other-hotel-'.uniqid(),
        'region_code' => 'ID-BD',
        'total_rooms' => 3,
        'is_active' => true,
    ]);
    $otherEmployee = Employee::create([
        'property_id' => $otherProperty->id,
        'employee_no' => 'EMP-API-003',
        'first_name' => 'Andi',
        'position' => 'Waiter',
        'department' => 'F&B',
        'joined_at' => '2024-03-01',
        'basic_salary' => 4000000,
        'is_active' => true,
    ]);

    $this->postJson('/api/v1/hr/attendance/clock', [
        'employee_id' => $otherEmployee->id,
        'date' => '2026-11-17',
        'clock_in' => '08:00:00',
        'status' => 'present',
    ])->assertNotFound();

    expect(AttendanceLog::where('employee_id', $otherEmployee->id)->count())->toBe(0);
});
