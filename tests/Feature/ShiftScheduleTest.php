<?php

use App\Models\Employee;
use App\Models\Property;
use App\Models\ShiftSchedule;
use Carbon\Carbon;
use Illuminate\Database\QueryException;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Shift Hotel', 'slug' => 'shift-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 10, 'is_active' => true,
    ]);
    $this->employee = Employee::create([
        'property_id' => $this->property->id, 'employee_no' => 'EMP-2026-SHF1',
        'first_name' => 'Shift', 'last_name' => 'Worker',
        'position' => 'Receptionist', 'department' => 'Front Office',
        'joined_at' => '2025-01-01', 'basic_salary' => 4500000,
        'employment_type' => 'permanent', 'is_active' => true,
    ]);
    // Asumsi durasi shift (tidak ada kolom jam di tabel): tiap shift kerja = 8 jam, off = 0.
    $this->shiftHours = ['morning' => 8, 'afternoon' => 8, 'night' => 8, 'off' => 0];
});

it('membuat jadwal shift', function () {
    $schedule = ShiftSchedule::create([
        'property_id' => $this->property->id,
        'employee_id' => $this->employee->id,
        'date' => '2026-11-16',
        'shift_type' => 'morning',
        'department' => 'Front Office',
    ]);

    expect($schedule->id)->not->toBeNull()
        ->and($schedule->shift_type)->toBe('morning')
        ->and($schedule->employee_id)->toBe($this->employee->id)
        ->and($schedule->date->toDateString())->toBe('2026-11-16');
});

it('menolak shift tumpang tindih karyawan yang sama di hari sama', function () {
    ShiftSchedule::create([
        'property_id' => $this->property->id,
        'employee_id' => $this->employee->id,
        'date' => '2026-11-17',
        'shift_type' => 'morning',
    ]);

    // Unique [employee_id, date] di migration menolak baris kedua.
    expect(fn () => ShiftSchedule::create([
        'property_id' => $this->property->id,
        'employee_id' => $this->employee->id,
        'date' => '2026-11-17',
        'shift_type' => 'afternoon',
    ]))->toThrow(QueryException::class);

    expect(ShiftSchedule::where('employee_id', $this->employee->id)
        ->whereDate('date', '2026-11-17')->count())->toBe(1);
});

it('menghitung total jam mingguan', function () {
    $start = Carbon::parse('2026-11-16'); // Senin
    $types = ['morning', 'morning', 'afternoon', 'night', 'morning', 'off', 'off']; // 5x8 = 40 jam

    foreach ($types as $i => $type) {
        ShiftSchedule::create([
            'property_id' => $this->property->id,
            'employee_id' => $this->employee->id,
            'date' => $start->copy()->addDays($i)->toDateString(),
            'shift_type' => $type,
        ]);
    }

    $schedules = ShiftSchedule::where('employee_id', $this->employee->id)
        ->whereDate('date', '>=', $start->toDateString())
        ->whereDate('date', '<=', $start->copy()->addDays(6)->toDateString())
        ->get();

    $totalHours = $schedules->sum(fn ($s) => $this->shiftHours[$s->shift_type] ?? 0);

    expect($schedules)->toHaveCount(7)
        ->and($totalHours)->toBe(40);
});
