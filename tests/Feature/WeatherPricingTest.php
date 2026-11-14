<?php

use App\Models\Property;
use App\Models\RateOverride;
use App\Models\RoomType;
use App\Services\Revenue\WeatherPricingService;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Weather Hotel', 'slug' => 'weather-hotel', 'region_code' => 'ID-JK',
        'total_rooms' => 10, 'is_active' => true,
        // tanpa lat/lng → mock forecast deterministik (tanpa network)
    ]);
    $this->roomType = RoomType::create([
        'property_id' => $this->property->id, 'code' => 'STD', 'name' => 'Standard', 'slug' => 'std-wx',
        'max_occupancy' => 2, 'base_rate' => 500000, 'is_active' => true,
    ]);
    $this->svc = app(WeatherPricingService::class);
});

it('suggests a multiplier-consistent rate from the mock forecast', function () {
    $date = now()->addDays(5)->toDateString();
    $s = $this->svc->suggestPriceAdjustment($this->property, $this->roomType, $date);

    $map = ['sunny' => 1.15, 'clear' => 1.10, 'partly_cloudy' => 1.05, 'cloudy' => 1.00];
    expect($s['adjusted'])->toBeTrue()
        ->and($map)->toHaveKey($s['condition'])
        ->and($s['multiplier'])->toBe($map[$s['condition']])
        ->and($s['suggested_rate'])->toBe((float) round(500000 * $map[$s['condition']], -3));
});

it('applies weather overrides idempotently without SQL errors', function () {
    // cari tanggal mock yang ber-multiplier != 1 (bukan cloudy)
    $date = null;
    foreach (range(1, 30) as $d) {
        $candidate = now()->addDays($d)->toDateString();
        $s = $this->svc->suggestPriceAdjustment($this->property, $this->roomType, $candidate);
        if ($s['adjustment_pct'] != 0) {
            $date = $candidate;
            break;
        }
    }
    expect($date)->not->toBeNull();

    expect($this->svc->applyWeatherPricing($this->property, $date))->toBe(1);
    // idempoten: jalan kedua tidak menambah baris
    expect($this->svc->applyWeatherPricing($this->property, $date))->toBe(1);
    expect(RateOverride::where('property_id', $this->property->id)->whereDate('override_date', $date)->count())->toBe(1);
    expect(RateOverride::where('property_id', $this->property->id)->first()->source)->toBe('dynamic');
});
