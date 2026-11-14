<?php

use App\Models\Channel;
use App\Models\ChannelParityAlert;
use App\Models\Property;
use App\Models\Rate;
use App\Models\RatePlan;
use App\Models\RateShopperSnapshot;
use App\Models\RoomType;
use App\Services\Channel\ParityMonitorService;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Parity Hotel', 'slug' => 'parity-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 10, 'is_active' => true,
    ]);
    $this->roomType = RoomType::create([
        'property_id' => $this->property->id, 'code' => 'STD', 'name' => 'Standard', 'slug' => 'standard-pa',
        'max_occupancy' => 2, 'base_rate' => 500000, 'is_active' => true,
    ]);
    $this->ratePlan = RatePlan::create([
        'property_id' => $this->property->id, 'code' => 'BAR', 'name' => 'BAR', 'is_refundable' => true, 'is_active' => true,
    ]);
    $this->channel = Channel::create([
        'property_id' => $this->property->id, 'code' => 'booking_com', 'name' => 'Booking.com',
        'adapter_class' => 'App\\Adapters\\Channel\\BookingComAdapter', 'is_active' => true,
    ]);
    $this->svc = app(ParityMonitorService::class);
});

function paritySnapshot($property, string $stayDate, array $competitors): RateShopperSnapshot
{
    return RateShopperSnapshot::create([
        'property_id' => $property->id,
        'check_date' => now()->toDateString(),
        'shopped_for_date' => $stayDate,
        'competitor_set' => $competitors,
    ]);
}

it('creates a high alert when OTA undercuts direct by 12%', function () {
    $stay = now()->addDays(10)->toDateString();
    Rate::create([
        'property_id' => $this->property->id, 'room_type_id' => $this->roomType->id,
        'rate_plan_id' => $this->ratePlan->id, 'date' => $stay, 'amount' => 500000, 'currency' => 'IDR',
    ]);
    paritySnapshot($this->property, $stay, [
        ['name' => 'Booking.com', 'ota_source' => 'booking_com', 'rate' => 440000, 'available' => true],
    ]);

    $alerts = $this->svc->checkAndAlert($this->property);
    expect($alerts)->toHaveCount(1)
        ->and($alerts[0]->severity)->toBe('high')
        ->and((float) $alerts[0]->gap_pct)->toBe(12.0)
        ->and($alerts[0]->channel_id)->toBe($this->channel->id);
});

it('ignores gaps within 2% tolerance', function () {
    $stay = now()->addDays(11)->toDateString();
    Rate::create([
        'property_id' => $this->property->id, 'room_type_id' => $this->roomType->id,
        'rate_plan_id' => $this->ratePlan->id, 'date' => $stay, 'amount' => 500000, 'currency' => 'IDR',
    ]);
    paritySnapshot($this->property, $stay, [
        ['name' => 'Agoda', 'ota_source' => 'agoda', 'rate' => 495000, 'available' => true],
    ]);

    expect($this->svc->checkAndAlert($this->property))->toHaveCount(0);
});

it('does not duplicate an already open alert and supports ack/resolve', function () {
    $stay = now()->addDays(12)->toDateString();
    Rate::create([
        'property_id' => $this->property->id, 'room_type_id' => $this->roomType->id,
        'rate_plan_id' => $this->ratePlan->id, 'date' => $stay, 'amount' => 500000, 'currency' => 'IDR',
    ]);
    paritySnapshot($this->property, $stay, [
        ['name' => 'Booking.com', 'ota_source' => 'booking_com', 'rate' => 300000, 'available' => true],
    ]);

    expect($this->svc->checkAndAlert($this->property))->toHaveCount(1);
    expect($this->svc->checkAndAlert($this->property))->toHaveCount(0); // dedup
    expect(ChannelParityAlert::where('property_id', $this->property->id)->where('status', 'open')->count())->toBe(1);

    $alert = ChannelParityAlert::first();
    expect($alert->severity)->toBe('critical');
    $user = \App\Models\User::create(['name' => 'Parity', 'email' => 'parity@x.com', 'password' => bcrypt('password-password')]);
    $this->svc->acknowledge($alert, $user->id, 'checking');
    expect($alert->fresh()->status)->toBe('acknowledged');
    $this->svc->resolve($alert->fresh(), $user->id, 'rate_adjusted');
    expect($alert->fresh()->status)->toBe('resolved');
});
