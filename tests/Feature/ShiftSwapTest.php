<?php

use App\Models\Employee;
use App\Models\Property;
use App\Models\ShiftSchedule;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;

beforeEach(function () {
    $this->seed(RolesAndPermissionsSeeder::class);

    $this->property = Property::create([
        'name' => 'Swap Hotel', 'slug' => 'swap-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 10, 'is_active' => true,
    ]);
    $this->user = User::create([
        'name' => 'Swap Admin', 'email' => 'swap-admin@x.com',
        'password' => bcrypt('password-password'), 'property_id' => $this->property->id,
    ]);
    $this->user->assignRole('super_owner');
    $this->actingAs($this->user);

    $this->emp1 = Employee::create([
        'property_id' => $this->property->id, 'employee_no' => 'EMP-2026-SWP1',
        'first_name' => 'Swap', 'last_name' => 'Satu',
        'position' => 'Receptionist', 'department' => 'Front Office',
        'joined_at' => '2025-01-01', 'basic_salary' => 4500000,
        'employment_type' => 'permanent', 'is_active' => true,
    ]);
    $this->emp2 = Employee::create([
        'property_id' => $this->property->id, 'employee_no' => 'EMP-2026-SWP2',
        'first_name' => 'Swap', 'last_name' => 'Dua',
        'position' => 'Housekeeping', 'department' => 'Housekeeping',
        'joined_at' => '2025-01-01', 'basic_salary' => 4200000,
        'employment_type' => 'permanent', 'is_active' => true,
    ]);
});

it('menukar shift dua karyawan beda tipe via HTTP tanpa error unique', function () {
    ShiftSchedule::create([
        'property_id' => $this->property->id, 'employee_id' => $this->emp1->id,
        'date' => '2026-11-18', 'shift_type' => 'morning',
    ]);
    ShiftSchedule::create([
        'property_id' => $this->property->id, 'employee_id' => $this->emp2->id,
        'date' => '2026-11-18', 'shift_type' => 'night',
    ]);

    $this->post(route('panel.hr.schedule.swap'), [
        'employee_1_id' => $this->emp1->id,
        'employee_2_id' => $this->emp2->id,
        'date' => '2026-11-18',
    ])->assertRedirect()->assertSessionHasNoErrors();

    expect(ShiftSchedule::where('employee_id', $this->emp1->id)->whereDate('date', '2026-11-18')->first()->shift_type)->toBe('night')
        ->and(ShiftSchedule::where('employee_id', $this->emp2->id)->whereDate('date', '2026-11-18')->first()->shift_type)->toBe('morning')
        ->and(ShiftSchedule::whereDate('date', '2026-11-18')->count())->toBe(2);
});

it('memindahkan shift saat salah satu karyawan kosong via HTTP', function () {
    $schedule = ShiftSchedule::create([
        'property_id' => $this->property->id, 'employee_id' => $this->emp1->id,
        'date' => '2026-11-19', 'shift_type' => 'afternoon',
    ]);

    $this->post(route('panel.hr.schedule.swap'), [
        'employee_1_id' => $this->emp1->id,
        'employee_2_id' => $this->emp2->id,
        'date' => '2026-11-19',
    ])->assertRedirect()->assertSessionHasNoErrors();

    expect($schedule->fresh()->employee_id)->toBe($this->emp2->id)
        ->and($schedule->fresh()->shift_type)->toBe('afternoon')
        ->and(ShiftSchedule::whereDate('date', '2026-11-19')->count())->toBe(1);
});

it('swap idem (karyawan sama) ditolak validasi tanpa error 500', function () {
    ShiftSchedule::create([
        'property_id' => $this->property->id, 'employee_id' => $this->emp1->id,
        'date' => '2026-11-20', 'shift_type' => 'morning',
    ]);

    $this->post(route('panel.hr.schedule.swap'), [
        'employee_1_id' => $this->emp1->id,
        'employee_2_id' => $this->emp1->id,
        'date' => '2026-11-20',
    ])->assertSessionHasErrors('employee_2_id');

    expect(ShiftSchedule::where('employee_id', $this->emp1->id)->whereDate('date', '2026-11-20')->first()->shift_type)->toBe('morning')
        ->and(ShiftSchedule::whereDate('date', '2026-11-20')->count())->toBe(1);
});
