<?php

use App\Models\Employee;
use App\Models\EmployeeBadge;
use App\Models\EmployeePoint;
use App\Models\GamificationBadge;
use App\Models\Property;
use App\Services\Hr\GamificationService;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Gami Hotel', 'slug' => 'gami-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $this->svc = app(GamificationService::class);

    $this->mkEmployee = fn (string $no, string $first, string $dept = 'Housekeeping', bool $active = true) => Employee::create([
        'property_id' => $this->property->id,
        'employee_no' => $no,
        'first_name' => $first,
        'position' => 'Staff',
        'department' => $dept,
        'joined_at' => '2024-01-10',
        'basic_salary' => 5000000,
        'is_active' => $active,
    ]);
});

it('accumulates points from actions', function () {
    $emp = ($this->mkEmployee)('EMP-GAM-001', 'Siti');

    $this->svc->awardPoints($emp, 40, 'Tugas selesai', 'service');
    $this->svc->awardPoints($emp, 60, 'Tamu puas', 'service');

    expect((int) EmployeePoint::where('employee_id', $emp->id)->sum('points'))->toBe(100);

    $stats = $this->svc->getEmployeeStats($emp);
    expect($stats['total_points'])->toBe(100)
        ->and($stats['monthly_points'])->toBe(100)
        ->and($stats['recent_points'])->toHaveCount(2);
});

it('triggers a badge when the threshold is reached (once)', function () {
    $emp = ($this->mkEmployee)('EMP-GAM-002', 'Budi');

    GamificationBadge::create([
        'property_id' => $this->property->id,
        'name' => 'Bintang 100',
        'icon' => 'star',
        'color' => 'amber',
        'category' => 'all',
        'criteria' => 'total_points',
        'threshold' => 100,
    ]);

    $this->svc->awardPoints($emp, 40, 'Aksi 1', 'service');
    expect(EmployeeBadge::where('employee_id', $emp->id)->count())->toBe(0);

    $this->svc->awardPoints($emp, 60, 'Aksi 2', 'service');
    expect(EmployeeBadge::where('employee_id', $emp->id)->count())->toBe(1);

    // Tidak digandakan saat poin bertambah lagi.
    $this->svc->awardPoints($emp, 10, 'Aksi 3', 'service');
    expect(EmployeeBadge::where('employee_id', $emp->id)->count())->toBe(1);
});

it('orders the leaderboard correctly', function () {
    $alice = ($this->mkEmployee)('EMP-GAM-010', 'Alice');
    $bob = ($this->mkEmployee)('EMP-GAM-011', 'Bob');
    $cara = ($this->mkEmployee)('EMP-GAM-012', 'Cara');

    $this->svc->awardPoints($alice, 50, 'Aksi', 'service');
    $this->svc->awardPoints($bob, 150, 'Aksi', 'service');
    $this->svc->awardPoints($cara, 100, 'Aksi', 'service');

    // Poin bulan lalu tidak masuk leaderboard bulanan.
    EmployeePoint::create([
        'property_id' => $this->property->id,
        'employee_id' => $alice->id,
        'points' => 1000,
        'reason' => 'lama',
        'category' => 'service',
        'earned_at' => now()->subMonths(2),
    ]);

    $board = $this->svc->getLeaderboard($this->property, 'monthly');

    expect(array_column($board, 'name'))->toBe(['Bob', 'Cara', 'Alice']);
    expect(array_column($board, 'points'))->toBe([150, 100, 50]);
    expect(array_column($board, 'rank'))->toBe([1, 2, 3]);
});
