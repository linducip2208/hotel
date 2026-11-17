<?php

use App\Models\Employee;
use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use App\Models\Property;
use App\Models\User;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Leave Destroy Hotel', 'slug' => 'leave-destroy-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $this->user = User::create([
        'name' => 'HR Manager', 'email' => 'hr-leave-destroy@test.com', 'password' => bcrypt('password'),
        'property_id' => $this->property->id, 'is_active' => true,
    ]);
    $this->actingAs($this->user);
    $this->employee = Employee::create([
        'property_id' => $this->property->id, 'employee_no' => 'EMP-LD-'.uniqid(),
        'first_name' => 'Sari', 'last_name' => 'Nirmala',
        'position' => 'Receptionist', 'department' => 'Front Office',
        'joined_at' => '2025-04-01', 'basic_salary' => 4500000,
        'employment_type' => 'permanent', 'is_active' => true,
    ]);
    $this->balance = LeaveBalance::create([
        'property_id' => $this->property->id, 'employee_id' => $this->employee->id, 'year' => 2026,
        'total_annual' => 12, 'used_annual' => 0, 'total_sick' => 12, 'used_sick' => 0,
    ]);
});

it('hapus cuti approved mengembalikan used_annual', function () {
    $leave = LeaveRequest::create([
        'property_id' => $this->property->id, 'employee_id' => $this->employee->id,
        'type' => 'annual', 'start_date' => '2026-08-10', 'end_date' => '2026-08-12',
        'total_days' => 3, 'reason' => 'Family vacation', 'status' => 'pending',
    ]);

    $this->post(route('panel.hr.leave.approve', $leave->id))->assertRedirect();
    expect((int) $this->balance->fresh()->used_annual)->toBe(3);

    $this->delete(route('panel.hr.leave.destroy', $leave->id))->assertRedirect();

    expect(LeaveRequest::find($leave->id))->toBeNull()
        ->and((int) $this->balance->fresh()->used_annual)->toBe(0);
});

it('hapus cuti pending tidak mengubah jatah', function () {
    $leave = LeaveRequest::create([
        'property_id' => $this->property->id, 'employee_id' => $this->employee->id,
        'type' => 'annual', 'start_date' => '2026-09-01', 'end_date' => '2026-09-02',
        'total_days' => 2, 'reason' => 'Personal matters', 'status' => 'pending',
    ]);

    $this->delete(route('panel.hr.leave.destroy', $leave->id))->assertRedirect();

    expect(LeaveRequest::find($leave->id))->toBeNull()
        ->and((int) $this->balance->fresh()->used_annual)->toBe(0);
});

it('hapus cuti properti lain mengembalikan 404', function () {
    $otherProperty = Property::create([
        'name' => 'Other Hotel', 'slug' => 'other-hotel-'.uniqid(), 'region_code' => 'ID-BD', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $otherEmployee = Employee::create([
        'property_id' => $otherProperty->id, 'employee_no' => 'EMP-LD-'.uniqid(),
        'first_name' => 'Budi', 'last_name' => 'Santoso',
        'position' => 'Housekeeping', 'department' => 'Housekeeping',
        'joined_at' => '2025-04-01', 'basic_salary' => 4000000,
        'employment_type' => 'permanent', 'is_active' => true,
    ]);
    $otherLeave = LeaveRequest::create([
        'property_id' => $otherProperty->id, 'employee_id' => $otherEmployee->id,
        'type' => 'annual', 'start_date' => '2026-10-01', 'end_date' => '2026-10-02',
        'total_days' => 2, 'reason' => 'Other property leave', 'status' => 'pending',
    ]);

    $this->delete(route('panel.hr.leave.destroy', $otherLeave->id))->assertNotFound();

    expect(LeaveRequest::find($otherLeave->id))->not->toBeNull();
});
