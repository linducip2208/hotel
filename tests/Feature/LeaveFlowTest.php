<?php

use App\Models\Employee;
use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use App\Models\Property;
use App\Models\User;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Leave Hotel', 'slug' => 'leave-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $this->user = User::create([
        'name' => 'HR Manager', 'email' => 'hr-leave@test.com', 'password' => bcrypt('password'),
        'property_id' => $this->property->id, 'is_active' => true,
    ]);
    $this->actingAs($this->user);
    $this->employee = Employee::create([
        'property_id' => $this->property->id, 'employee_no' => 'EMP-LV-'.uniqid(),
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

it('mengajukan cuti mengurangi sisa jatah setelah approve', function () {
    $this->post(route('panel.hr.leave.store'), [
        'employee_id' => $this->employee->id,
        'type' => 'annual',
        'start_date' => '2026-08-10',
        'end_date' => '2026-08-12',
        'reason' => 'Family vacation',
    ])->assertRedirect(route('panel.hr.leave.index'));

    $leave = LeaveRequest::where('employee_id', $this->employee->id)->first();
    expect($leave)->not->toBeNull()
        ->and($leave->status)->toBe('pending')
        ->and((int) $leave->total_days)->toBe(3);

    $this->post(route('panel.hr.leave.approve', $leave->id))->assertRedirect();

    expect($leave->fresh()->status)->toBe('approved');
    expect((int) $this->balance->fresh()->used_annual)->toBe(3)
        ->and((int) ($this->balance->fresh()->total_annual - $this->balance->fresh()->used_annual))->toBe(9);
});

it('cuti melebihi sisa jatah ditolak', function () {
    $this->balance->update(['used_annual' => 10]); // sisa tinggal 2 hari

    $this->post(route('panel.hr.leave.store'), [
        'employee_id' => $this->employee->id,
        'type' => 'annual',
        'start_date' => '2026-09-01',
        'end_date' => '2026-09-05', // 5 hari > sisa 2 hari
        'reason' => 'Long vacation',
    ])->assertRedirect();

    $leave = LeaveRequest::where('employee_id', $this->employee->id)->first();

    $this->post(route('panel.hr.leave.approve', $leave->id));

    // Jatah tidak boleh overdraw: approve harus gagal, status tetap pending, saldo utuh.
    expect($leave->fresh()->status)->toBe('pending')
        ->and((int) $this->balance->fresh()->used_annual)->toBe(10);
});

it('approve mengubah status menjadi approved', function () {
    $leave = LeaveRequest::create([
        'property_id' => $this->property->id, 'employee_id' => $this->employee->id,
        'type' => 'sick', 'start_date' => '2026-06-20', 'end_date' => '2026-06-21',
        'total_days' => 2, 'reason' => 'Fever', 'status' => 'pending',
    ]);

    $this->post(route('panel.hr.leave.approve', $leave->id))->assertRedirect();

    expect($leave->fresh()->status)->toBe('approved')
        ->and($leave->fresh()->approved_by)->toBe($this->user->id)
        ->and($leave->fresh()->approved_at)->not->toBeNull();
});

it('reject mengubah status menjadi rejected tanpa memotong jatah', function () {
    $leave = LeaveRequest::create([
        'property_id' => $this->property->id, 'employee_id' => $this->employee->id,
        'type' => 'annual', 'start_date' => '2026-07-01', 'end_date' => '2026-07-02',
        'total_days' => 2, 'reason' => 'Personal matters', 'status' => 'pending',
    ]);

    $this->post(route('panel.hr.leave.reject', $leave->id), ['notes' => 'Peak season'])
        ->assertRedirect();

    expect($leave->fresh()->status)->toBe('rejected')
        ->and((int) $this->balance->fresh()->used_annual)->toBe(0);
});

it('cancel cuti yang sudah di-approve mengembalikan jatah', function () {
    $leave = LeaveRequest::create([
        'property_id' => $this->property->id, 'employee_id' => $this->employee->id,
        'type' => 'annual', 'start_date' => '2026-08-10', 'end_date' => '2026-08-13',
        'total_days' => 4, 'reason' => 'Family trip', 'status' => 'pending',
    ]);

    $this->post(route('panel.hr.leave.approve', $leave->id))->assertRedirect();
    expect((int) $this->balance->fresh()->used_annual)->toBe(4);

    $this->delete(route('panel.hr.leave.destroy', $leave->id))->assertRedirect();

    // Pembatalan harus mengembalikan jatah yang sudah terpakai.
    expect((int) $this->balance->fresh()->used_annual)->toBe(0);
});
