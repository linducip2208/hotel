<?php

use App\Models\Channel;
use App\Models\Property;
use App\Models\RateOverride;
use App\Models\RoomType;
use App\Services\Pricing\OpenPricingService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Override Hotel', 'slug' => 'override-hotel',
        'region_code' => 'ID-JK', 'total_rooms' => 10, 'is_active' => true,
    ]);
    $this->roomType = RoomType::create([
        'property_id' => $this->property->id, 'code' => 'STD', 'name' => 'Standard',
        'slug' => 'standard', 'max_occupancy' => 2, 'base_rate' => 500000, 'is_active' => true,
    ]);
    $this->channel = Channel::create([
        'property_id' => $this->property->id, 'code' => 'booking_com', 'name' => 'Booking.com',
        'adapter_class' => 'BookingComAdapter', 'is_active' => true,
    ]);
    $this->date = '2026-06-15';
    $this->svc = app(OpenPricingService::class);
});

it('prefers channel-specific override over general override', function () {
    RateOverride::create([
        'property_id' => $this->property->id, 'room_type_id' => $this->roomType->id,
        'channel_id' => null, 'override_date' => $this->date, 'price' => 600000,
    ]);
    RateOverride::create([
        'property_id' => $this->property->id, 'room_type_id' => $this->roomType->id,
        'channel_id' => $this->channel->id, 'override_date' => $this->date, 'price' => 750000,
    ]);

    $r = $this->svc->effectivePrice($this->property->id, $this->roomType->id, $this->channel->id, $this->date);

    expect((float) $r['price'])->toBe(750000.0)->and($r['source'])->toBe('override');
});

it('reads stop_sell from the override', function () {
    RateOverride::create([
        'property_id' => $this->property->id, 'room_type_id' => $this->roomType->id,
        'channel_id' => null, 'override_date' => $this->date, 'price' => 600000, 'stop_sell' => true,
    ]);

    $r = $this->svc->effectivePrice($this->property->id, $this->roomType->id, null, $this->date);

    expect($r['stop_sell'])->toBeTrue()->and($r['source'])->toBe('override');
});

it('falls back to base_rate when no override exists', function () {
    $r = $this->svc->effectivePrice($this->property->id, $this->roomType->id, $this->channel->id, $this->date);

    expect((float) $r['price'])->toBe(500000.0)->and($r['source'])->toBe('base_rate');
});

it('does not apply an override to a different date', function () {
    RateOverride::create([
        'property_id' => $this->property->id, 'room_type_id' => $this->roomType->id,
        'channel_id' => null, 'override_date' => $this->date, 'price' => 600000,
    ]);

    $r = $this->svc->effectivePrice($this->property->id, $this->roomType->id, $this->channel->id, '2026-06-16');

    expect((float) $r['price'])->toBe(500000.0)->and($r['source'])->toBe('base_rate');
});
