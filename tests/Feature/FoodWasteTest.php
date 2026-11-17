<?php

use App\Models\FoodWasteLog;
use App\Models\FoodWasteTarget;
use App\Models\Property;
use App\Services\Sustainability\FoodWasteService;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'FW Hotel', 'slug' => 'fw-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $this->svc = app(FoodWasteService::class);
});

function foodWasteLog(Property $p, string $category, float $kg, float $cost = 0, ?string $date = null): FoodWasteLog
{
    return FoodWasteLog::create([
        'property_id' => $p->id,
        'waste_category' => $category,
        'food_name' => 'Nasi ' . $category,
        'quantity_kg' => $kg,
        'estimated_cost' => $cost,
        'logged_date' => $date ?? now()->toDateString(),
        'meal_period' => 'lunch',
    ]);
}

it('mencatat waste per kategori', function () {
    foodWasteLog($this->property, 'prep', 10.5);
    foodWasteLog($this->property, 'spoilage', 4.25);
    foodWasteLog($this->property, 'plate_return', 2.0);

    $stats = $this->svc->getStats($this->property);
    $byCategory = collect($stats['by_category'])->keyBy('waste_category');

    expect($byCategory)->toHaveCount(3);
    expect((float) $byCategory['prep']->total_kg)->toBe(10.5);
    expect((float) $byCategory['spoilage']->total_kg)->toBe(4.25);
    expect((float) $byCategory['plate_return']->total_kg)->toBe(2.0);
});

it('menghitung total dan biaya waste', function () {
    foodWasteLog($this->property, 'prep', 10, 50000);
    foodWasteLog($this->property, 'spoilage', 5, 25000);

    $stats = $this->svc->getStats($this->property);

    expect((float) ($stats['today']->total_kg ?? 0))->toBe(15.0);
    expect((float) ($stats['today']->total_cost ?? 0))->toBe(75000.0);
    expect((float) ($stats['this_month']->total_kg ?? 0))->toBe(15.0);
    expect((float) ($stats['this_month']->total_cost ?? 0))->toBe(75000.0);
});

it('membandingkan target reduksi vs aktual', function () {
    $target = FoodWasteTarget::create([
        'property_id' => $this->property->id,
        'period_start' => now()->startOfMonth()->toDateString(),
        'period_end' => now()->endOfMonth()->toDateString(),
        'target_reduction_pct' => 20,
        'baseline_kg' => 100,
        'actual_kg' => 0,
        'status' => 'active',
    ]);

    foodWasteLog($this->property, 'prep', 40);
    foodWasteLog($this->property, 'spoilage', 30);

    $this->svc->updateTargetActuals($this->property);

    expect((float) $target->fresh()->actual_kg)->toBe(70.0);

    $stats = $this->svc->getStats($this->property);
    expect($stats['target_progress'])->not->toBeNull();
    expect((float) $stats['target_progress']['achieved_kg'])->toBe(70.0);
    expect((float) $stats['target_progress']['baseline_kg'])->toBe(100.0);
    expect((float) $stats['target_progress']['reduction_pct'])->toBe(30.0);
    expect((float) $stats['target_progress']['target_pct'])->toBe(20.0);
});

it('kategori tanpa data kembali nol bukan error', function () {
    $stats = null;
    expect(fn () => $stats = $this->svc->getStats($this->property))->not->toThrow(Exception::class);

    $stats = $this->svc->getStats($this->property);

    expect((float) ($stats['today']->total_kg ?? 0))->toBe(0.0);
    expect((float) ($stats['today']->total_cost ?? 0))->toBe(0.0);
    expect((float) ($stats['this_month']->total_kg ?? 0))->toBe(0.0);
    expect($stats['by_category'])->toBeEmpty();
    expect($stats['target_progress'])->toBeNull();
    expect($this->svc->getTrend($this->property))->toBe([]);
});
