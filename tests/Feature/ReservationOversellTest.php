<?php

use App\Models\Inventory;
use App\Models\Property;
use App\Models\Rate;
use App\Models\RatePlan;
use App\Models\RoomType;
use App\Services\Fo\ReservationService;
use App\Services\Fo\RoomSoldOutException;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Oversell Hotel', 'slug' => 'oversell-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 1, 'is_active' => true,
    ]);
    $this->roomType = RoomType::create([
        'property_id' => $this->property->id, 'code' => 'STD', 'name' => 'Standard', 'slug' => 'standard-ov',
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
            'date' => $date, 'total' => 1,
        ]);
    }
    $this->svc = app(ReservationService::class);
});

it('rejects the second booking when only one room is available (oversell guard)', function () {
    $payload = [
        'property_id' => $this->property->id,
        'check_in' => now()->addDay()->toDateString(),
        'check_out' => now()->addDays(2)->toDateString(),
        'rooms' => [['room_type_id' => $this->roomType->id, 'rate_plan_id' => $this->ratePlan->id, 'adults' => 1]],
        'source' => 'direct',
    ];

    $first = $this->svc->create($payload + ['primary_guest' => ['first_name' => 'A', 'email' => 'a@x.com']]);
    expect($first->status)->toBe('confirmed');

    expect(fn () => $this->svc->create($payload + ['primary_guest' => ['first_name' => 'B', 'email' => 'b@x.com']]))
        ->toThrow(RoomSoldOutException::class);

    expect(\App\Models\Reservation::where('property_id', $this->property->id)->where('status', 'confirmed')->count())->toBe(1);
});
