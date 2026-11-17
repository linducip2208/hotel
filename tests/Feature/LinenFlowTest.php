<?php

use App\Models\Employee;
use App\Models\LinenCategory;
use App\Models\Property;
use App\Services\Hk\LinenService;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Linen Hotel', 'slug' => 'linen-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $this->svc = app(LinenService::class);
    $this->category = LinenCategory::create([
        'property_id' => $this->property->id, 'name' => 'Bed Sheet',
        'type' => 'bed', 'par_level' => 100, 'current_stock' => 10,
    ]);
    $this->employee = Employee::create([
        'property_id' => $this->property->id, 'employee_no' => 'EMP-LINEN-001',
        'first_name' => 'Slamet', 'last_name' => 'Riyadi',
        'position' => 'Housekeeping', 'department' => 'HK',
        'joined_at' => '2025-01-01', 'basic_salary' => 4000000,
        'employment_type' => 'permanent', 'is_active' => true,
    ]);
});

it('receives linen stock via return transaction', function () {
    $this->svc->recordTransaction([
        'linen_category_id' => $this->category->id, 'transaction_type' => 'return', 'quantity' => 5,
    ]);

    expect((int) $this->category->fresh()->current_stock)->toBe(15)
        ->and(
            \App\Models\LaundryTransaction::where('linen_category_id', $this->category->id)
                ->where('transaction_type', 'return')->count()
        )->toBe(1);
});

it('decrements stock when assigning uniform to an employee', function () {
    $assignment = $this->svc->assignUniform([
        'property_id' => $this->property->id,
        'employee_id' => $this->employee->id,
        'linen_category_id' => $this->category->id,
        'quantity_assigned' => 2,
    ]);

    expect($assignment->employee_id)->toBe($this->employee->id)
        ->and((int) $this->category->fresh()->current_stock)->toBe(8);
});

it('increments stock and records condition when uniform is returned', function () {
    $assignment = $this->svc->assignUniform([
        'property_id' => $this->property->id,
        'employee_id' => $this->employee->id,
        'linen_category_id' => $this->category->id,
        'quantity_assigned' => 2,
    ]);
    $stockAfterAssign = (int) $this->category->fresh()->current_stock;

    request()->merge(['condition' => 'rusak']);
    $returned = $this->svc->returnUniform($assignment->id, 'rusak');

    expect($returned->fresh()->returned_date)->not->toBeNull()
        ->and($returned->fresh()->condition)->toBe('rusak')
        ->and((int) $this->category->fresh()->current_stock)->toBe($stockAfterAssign + 2);
});
