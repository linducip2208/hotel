<?php

use App\Models\DynamicPricingLog;
use App\Models\DynamicPricingRule;
use App\Models\Guest;
use App\Models\Property;
use App\Models\RateOverride;
use App\Models\Reservation;
use App\Models\RoomType;
use App\Services\Pricing\DynamicPricingService;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Dynamic Hotel', 'slug' => 'dynamic-hotel', 'region_code' => 'ID-JK',
        'total_rooms' => 10, 'is_active' => true,
    ]);
    $this->roomType = RoomType::create([
        'property_id' => $this->property->id, 'code' => 'STD', 'name' => 'Standard', 'slug' => 'std-dyn',
        'max_occupancy' => 2, 'base_rate' => 500000, 'is_active' => true,
    ]);
    $this->guest = Guest::create(['first_name' => 'Dyn', 'last_name' => 'Tester']);
    $this->svc = app(DynamicPricingService::class);
});

function seedHighOccupancy($property, $guest, int $booked = 9): void
{
    $checkIn = now()->addDay()->toDateString();
    $checkOut = now()->addDays(5)->toDateString();
    for ($i = 1; $i <= $booked; $i++) {
        Reservation::create([
            'property_id' => $property->id, 'ref' => 'DYN-HIGH-'.$i,
            'primary_guest_id' => $guest->id, 'check_in' => $checkIn,
            'check_out' => $checkOut, 'nights' => 4,
            'status' => 'confirmed',
            'total_room' => 500000, 'grand_total' => 500000, 'balance' => 0, 'currency' => 'IDR',
        ]);
    }
}

function makeOccupancyRule($property, $roomType): DynamicPricingRule
{
    return DynamicPricingRule::create([
        'property_id' => $property->id,
        'room_type_id' => $roomType->id,
        'channel_id' => null,
        'name' => 'High occupancy uplift',
        'trigger_metric' => 'occupancy_pct',
        'operator' => 'gte',
        'threshold_low' => 80,
        'action' => 'pct_increase',
        'action_value' => 10,
        'lookahead_days' => 3,
        'is_active' => true,
    ]);
}

it('raises rate by multiplier when occupancy exceeds 80%', function () {
    seedHighOccupancy($this->property, $this->guest);
    $rule = makeOccupancyRule($this->property, $this->roomType);

    $applied = $this->svc->applyRules($this->property);

    // 3 hari lookahead × 1 room type
    expect($applied)->toBe(3);

    $expected = (float) round(500000 * 1.10, 0);
    $overrides = RateOverride::where('property_id', $this->property->id)->get();
    expect($overrides)->toHaveCount(3)
        ->and($overrides->pluck('price')->map(fn ($p) => (float) $p)->all())->each->toBe($expected)
        ->and($overrides->pluck('source')->unique()->all())->toBe(['dynamic']);
});

it('writes nothing when the rule threshold is not met', function () {
    // tanpa reservasi: forecast = 0 + 15 = 15% < 80%
    $rule = makeOccupancyRule($this->property, $this->roomType);

    $applied = $this->svc->applyRules($this->property);

    expect($applied)->toBe(0)
        ->and(RateOverride::where('property_id', $this->property->id)->count())->toBe(0)
        ->and(DynamicPricingLog::where('property_id', $this->property->id)->count())->toBe(0);
});

it('records one log row per applied override', function () {
    seedHighOccupancy($this->property, $this->guest);
    $rule = makeOccupancyRule($this->property, $this->roomType);

    $applied = $this->svc->applyRules($this->property);

    $logs = DynamicPricingLog::where('property_id', $this->property->id)->get();
    expect($logs)->toHaveCount($applied)
        ->and($applied)->toBeGreaterThan(0);

    $expected = (float) round(500000 * 1.10, 0);
    foreach ($logs as $log) {
        expect($log->rule_id)->toBe($rule->id)
            ->and((float) $log->price_before)->toBe(500000.0)
            ->and((float) $log->price_after)->toBe($expected)
            ->and($log->trigger_reason)->toContain('occupancy_pct')
            ->and($log->metrics_snapshot)->toHaveKey('forecast_occupancy_pct');
    }
});
