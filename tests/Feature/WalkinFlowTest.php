<?php

use App\Models\Inventory;
use App\Models\Property;
use App\Models\Rate;
use App\Models\RatePlan;
use App\Models\Room;
use App\Models\RoomType;
use App\Services\Fo\ReservationService;
use App\Services\Fo\RoomSoldOutException;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Test Hotel', 'slug' => 'test-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 10, 'is_active' => true,
    ]);
    $this->roomType = RoomType::create([
        'property_id' => $this->property->id, 'code' => 'STD', 'name' => 'Standard', 'slug' => 'standard',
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
    $this->room = Room::create([
        'property_id' => $this->property->id, 'room_type_id' => $this->roomType->id,
        'number' => '101', 'floor' => 1,
        'hk_status' => 'clean', 'fo_status' => 'vacant', 'is_active' => true,
    ]);
});

it('walk-in creates an immediately checked-in reservation with open folio and occupied room', function () {
    $svc = app(ReservationService::class);

    $r = $svc->createWalkIn(
        $this->property,
        [$this->room],
        ['first_name' => 'Walk', 'email' => 'walk@example.com', 'adults' => 2],
        now()->addDay()
    );

    expect($r->status)->toBe('checked_in');
    expect($r->checked_in_at)->not->toBeNull();
    expect($r->source)->toBe('walk_in');

    $folio = $r->folios()->first();
    expect($folio)->not->toBeNull();
    expect($folio->status)->toBe('open');

    expect($r->rooms->first()->room_id)->toBe($this->room->id);
    expect($r->rooms->first()->status)->toBe('occupied');
    expect($this->room->fresh()->fo_status)->toBe('occupied');
});

it('walk-in with no available room is rejected', function () {
    Inventory::where('property_id', $this->property->id)
        ->where('room_type_id', $this->roomType->id)
        ->where('date', now()->toDateString())
        ->update(['sold' => 5]);

    $svc = app(ReservationService::class);

    expect(fn () => $svc->createWalkIn(
        $this->property,
        [$this->room],
        ['first_name' => 'Full', 'email' => 'full@example.com'],
        now()->addDay()
    ))->toThrow(RoomSoldOutException::class);
});

it('createCheckedIn kiosk path creates an in-house stay session', function () {
    $svc = app(ReservationService::class);

    $r = $svc->createCheckedIn([
        'property_id' => $this->property->id,
        'check_in' => now()->toDateString(),
        'check_out' => now()->addDay()->toDateString(),
        'rooms' => [[
            'room_type_id' => $this->roomType->id,
            'rate_plan_id' => $this->ratePlan->id,
            'room_id' => $this->room->id,
            'adults' => 1,
        ]],
        'primary_guest' => ['first_name' => 'Kiosk', 'email' => 'kiosk@example.com'],
        'source' => 'kiosk',
    ]);

    expect($r->status)->toBe('checked_in');
    expect($r->checked_in_at)->not->toBeNull();
    expect($r->folios()->where('status', 'open')->count())->toBe(1);
    expect($this->room->fresh()->fo_status)->toBe('occupied');
});
