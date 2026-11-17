<?php

use App\Models\Inventory;
use App\Models\PromoCode;
use App\Models\Property;
use App\Models\Rate;
use App\Models\RatePlan;
use App\Models\RoomType;
use App\Services\Fo\ReservationService;
use App\Services\Fo\ReservationValidationException;
use App\Services\Promo\PromoService;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Promo Usage Hotel', 'slug' => 'promo-usage-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $this->roomType = RoomType::create([
        'property_id' => $this->property->id, 'code' => 'STD', 'name' => 'Standard', 'slug' => 'standard-usage',
        'max_occupancy' => 2, 'base_rate' => 500000, 'is_active' => true,
    ]);
    $this->ratePlan = RatePlan::create([
        'property_id' => $this->property->id, 'code' => 'BAR', 'name' => 'BAR', 'is_refundable' => true, 'is_active' => true,
    ]);
    foreach (range(0, 6) as $d) {
        $date = now()->addDays($d)->toDateString();
        Rate::create([
            'property_id' => $this->property->id, 'room_type_id' => $this->roomType->id,
            'rate_plan_id' => $this->ratePlan->id, 'date' => $date, 'amount' => 500000, 'currency' => 'IDR',
        ]);
        Inventory::create([
            'property_id' => $this->property->id, 'room_type_id' => $this->roomType->id,
            'date' => $date, 'total' => 5,
        ]);
    }
    $this->svc = app(ReservationService::class);
});

function usagePayload(array $overrides = []): array
{
    return [
        'property_id' => $overrides['property_id'],
        'check_in' => now()->addDay()->toDateString(),
        'check_out' => now()->addDays(2)->toDateString(),
        'rooms' => [[
            'room_type_id' => $overrides['room_type_id'],
            'rate_plan_id' => $overrides['rate_plan_id'],
            'adults' => 1,
        ]],
        'source' => 'direct',
        'primary_guest' => ['first_name' => 'Usage', 'email' => 'usage-'.uniqid().'@x.com'],
    ];
}

function makeUsagePromo(int $propertyId, string $code = 'USE10'): PromoCode
{
    return PromoCode::create([
        'property_id' => $propertyId, 'code' => $code,
        'discount_type' => 'pct', 'discount_value' => 10,
        'valid_from' => now()->subDay()->toDateString(),
        'valid_until' => now()->addDay()->toDateString(),
        'usage_count' => 0,
        'is_active' => true,
    ]);
}

it('reservasi sukses dengan kode promo menaikkan usage_count tepat 1', function () {
    $promo = makeUsagePromo($this->property->id);

    $payload = usagePayload([
        'property_id' => $this->property->id,
        'room_type_id' => $this->roomType->id,
        'rate_plan_id' => $this->ratePlan->id,
    ]) + ['promo_code' => 'USE10'];

    $reservation = $this->svc->create($payload);

    expect($reservation->promo_code)->toBe('USE10');
    expect($promo->fresh()->usage_count)->toBe(1);
});

it('reservasi gagal validasi tidak menaikkan usage_count', function () {
    $promo = makeUsagePromo($this->property->id);

    // room_type_id fiktif: lookup promo sukses, lalu validasi properti
    // melempar ReservationValidationException sebelum recordUsage().
    $payload = usagePayload([
        'property_id' => $this->property->id,
        'room_type_id' => 999999,
        'rate_plan_id' => $this->ratePlan->id,
    ]) + ['promo_code' => 'USE10'];

    expect(fn () => $this->svc->create($payload))->toThrow(ReservationValidationException::class);
    expect($promo->fresh()->usage_count)->toBe(0);
});
