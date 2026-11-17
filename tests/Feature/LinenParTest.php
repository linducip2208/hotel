<?php

use App\Models\LinenCategory;
use App\Models\Property;
use App\Services\Hk\LinenService;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Linen PAR Hotel', 'slug' => 'linen-par-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $this->svc = app(LinenService::class);
});

it('includes categories below PAR level in alerts', function () {
    $low = LinenCategory::create([
        'property_id' => $this->property->id, 'name' => 'Bed Sheet Low',
        'type' => 'bed', 'par_level' => 100, 'current_stock' => 10,
    ]);

    $alerts = $this->svc->getParAlerts($this->property->id);

    expect($alerts->pluck('id')->all())->toContain($low->id);
});

it('excludes categories above PAR level from alerts', function () {
    $high = LinenCategory::create([
        'property_id' => $this->property->id, 'name' => 'Towel High',
        'type' => 'bath', 'par_level' => 50, 'current_stock' => 80,
    ]);

    $alerts = $this->svc->getParAlerts($this->property->id);

    expect($alerts->pluck('id')->all())->not->toContain($high->id);
});

it('counts transactions correctly in stock levels', function () {
    $category = LinenCategory::create([
        'property_id' => $this->property->id, 'name' => 'Pillow Case',
        'type' => 'bed', 'par_level' => 20, 'current_stock' => 20,
    ]);

    $this->svc->recordTransaction([
        'linen_category_id' => $category->id, 'transaction_type' => 'return', 'quantity' => 5,
    ]);
    $this->svc->recordTransaction([
        'linen_category_id' => $category->id, 'transaction_type' => 'return', 'quantity' => 3,
    ]);

    $levels = $this->svc->getStockLevels($this->property->id);
    $row = $levels->firstWhere('id', $category->id);

    expect($row)->not->toBeNull()
        ->and((int) $row->transactions_count)->toBe(2)
        ->and((int) $row->fresh()->current_stock)->toBe(28);
});
