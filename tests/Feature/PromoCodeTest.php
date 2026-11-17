<?php

use App\Models\Inventory;
use App\Models\PromoCode;
use App\Models\Property;
use App\Models\Rate;
use App\Models\RatePlan;
use App\Models\RoomType;
use App\Services\Fo\PricingService;
use App\Services\Fo\ReservationService;
use App\Services\Fo\ReservationValidationException;
use App\Services\Promo\PromoService;
use Carbon\Carbon;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Promo Hotel', 'slug' => 'promo-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $this->roomType = RoomType::create([
        'property_id' => $this->property->id, 'code' => 'STD', 'name' => 'Standard', 'slug' => 'standard-promo',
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
    $this->promo = app(PromoService::class);
});

function promoPayload(array $overrides = []): array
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
        'primary_guest' => ['first_name' => 'Promo', 'email' => 'promo-'.uniqid().'@x.com'],
    ];
}

it('memberi diskon pada quote reservasi untuk kode valid', function () {
    PromoCode::create([
        'property_id' => $this->property->id, 'code' => 'HEMAT10',
        'discount_type' => 'pct', 'discount_value' => 10,
        'valid_from' => now()->subDay()->toDateString(),
        'valid_until' => now()->addDay()->toDateString(),
        'is_active' => true,
    ]);

    $found = $this->promo->lookup('hemat10', $this->property->id);
    expect($found)->not->toBeNull()
        ->and($found->code)->toBe('HEMAT10');

    $quote = app(PricingService::class)->quote(
        $this->property, $this->roomType->id, $this->ratePlan->id,
        Carbon::parse(now()->addDay()->toDateString()), Carbon::parse(now()->addDays(2)->toDateString()),
        1, 0, $found,
    );
    expect($quote['discount'])->toBeGreaterThan(0)
        ->and($quote['promo_id'])->toBe($found->id);

    $payload = promoPayload([
        'property_id' => $this->property->id,
        'room_type_id' => $this->roomType->id,
        'rate_plan_id' => $this->ratePlan->id,
    ]) + ['promo_code' => 'HEMAT10'];

    $reservation = $this->svc->create($payload);

    expect($reservation->promo_code)->toBe('HEMAT10')
        ->and((float) $reservation->discount_amount)->toBeGreaterThan(0);
});

it('menolak kode kedaluwarsa', function () {
    PromoCode::create([
        'property_id' => $this->property->id, 'code' => 'EXPIRED',
        'discount_type' => 'pct', 'discount_value' => 10,
        'valid_from' => now()->subDays(10)->toDateString(),
        'valid_until' => now()->subDay()->toDateString(),
        'is_active' => true,
    ]);

    expect($this->promo->lookup('EXPIRED', $this->property->id))->toBeNull();

    $payload = promoPayload([
        'property_id' => $this->property->id,
        'room_type_id' => $this->roomType->id,
        'rate_plan_id' => $this->ratePlan->id,
    ]) + ['promo_code' => 'EXPIRED'];

    expect(fn () => $this->svc->create($payload))->toThrow(ReservationValidationException::class);
});

it('menolak kode nonaktif', function () {
    PromoCode::create([
        'property_id' => $this->property->id, 'code' => 'OFFCODE',
        'discount_type' => 'pct', 'discount_value' => 10,
        'valid_from' => now()->subDay()->toDateString(),
        'valid_until' => now()->addDay()->toDateString(),
        'is_active' => false,
    ]);

    expect($this->promo->lookup('OFFCODE', $this->property->id))->toBeNull();

    $payload = promoPayload([
        'property_id' => $this->property->id,
        'room_type_id' => $this->roomType->id,
        'rate_plan_id' => $this->ratePlan->id,
    ]) + ['promo_code' => 'OFFCODE'];

    expect(fn () => $this->svc->create($payload))->toThrow(ReservationValidationException::class);
});

it('menolak kode yang melebihi usage_limit', function () {
    $promo = PromoCode::create([
        'property_id' => $this->property->id, 'code' => 'LIMIT1',
        'discount_type' => 'pct', 'discount_value' => 10,
        'valid_from' => now()->subDay()->toDateString(),
        'valid_until' => now()->addDay()->toDateString(),
        'usage_limit' => 1, 'usage_count' => 1,
        'is_active' => true,
    ]);

    $applied = $this->promo->apply($promo, 500000);
    expect($applied['ok'])->toBeFalse()
        ->and($applied['reason'])->toBe('usage_limit_reached');

    $payload = promoPayload([
        'property_id' => $this->property->id,
        'room_type_id' => $this->roomType->id,
        'rate_plan_id' => $this->ratePlan->id,
    ]) + ['promo_code' => 'LIMIT1'];

    // Expected: booking ditolak karena kuota promo habis.
    expect(fn () => $this->svc->create($payload))->toThrow(ReservationValidationException::class);
});
