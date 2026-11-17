<?php

use App\Models\Inventory;
use App\Models\OutOfOrderPeriod;
use App\Models\Property;
use App\Models\Rate;
use App\Models\RatePlan;
use App\Models\Room;
use App\Models\RoomType;
use App\Services\Fo\ReservationService;
use App\Services\Fo\RoomSoldOutException;
use Carbon\Carbon;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'OOO Hotel', 'slug' => 'ooo-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 1, 'is_active' => true,
    ]);
    $this->roomType = RoomType::create([
        'property_id' => $this->property->id, 'code' => 'STD', 'name' => 'Standard', 'slug' => 'standard-ooo',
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
    $this->room = Room::create([
        'property_id' => $this->property->id, 'room_type_id' => $this->roomType->id, 'number' => '101',
    ]);
    $this->svc = app(ReservationService::class);
    $this->checkIn = now()->addDay()->toDateString();
    $this->checkOut = now()->addDays(2)->toDateString();

    // Mirrors Panel\Fo\OooController::store (period + hk_status + inventory.out_of_order).
    $this->markOoo = function () {
        OutOfOrderPeriod::create([
            'property_id' => $this->property->id, 'room_id' => $this->room->id,
            'from_date' => $this->checkIn, 'to_date' => $this->checkIn,
            'reason' => 'maintenance', 'status' => 'active',
        ]);
        $this->room->update(['hk_status' => 'out_of_order']);

        $cursor = Carbon::parse($this->checkIn);
        $end = Carbon::parse($this->checkIn);
        while ($cursor->lte($end)) {
            Inventory::firstOrCreate(
                ['property_id' => $this->property->id, 'room_type_id' => $this->roomType->id, 'date' => $cursor->toDateString()],
                ['total' => 0, 'sold' => 0, 'blocked' => 0, 'out_of_order' => 0]
            )->increment('out_of_order');
            $cursor->addDay();
        }
    };

    // Mirrors Panel\Fo\OooController::clear (status + hk_status + decrement).
    $this->clearOoo = function () {
        $period = OutOfOrderPeriod::where('property_id', $this->property->id)->firstOrFail();
        $period->update(['status' => 'cleared', 'cleared_at' => now()]);
        $this->room->update(['hk_status' => 'dirty']);

        Inventory::where([
            'property_id' => $this->property->id,
            'room_type_id' => $this->roomType->id,
            'date' => $this->checkIn,
        ])->where('out_of_order', '>', 0)->decrement('out_of_order');
    };

    $this->payload = function (string $email) {
        return [
            'property_id' => $this->property->id,
            'check_in' => $this->checkIn,
            'check_out' => $this->checkOut,
            'rooms' => [['room_type_id' => $this->roomType->id, 'rate_plan_id' => $this->ratePlan->id, 'adults' => 1]],
            'source' => 'direct',
            'primary_guest' => ['first_name' => 'OOO', 'email' => $email],
        ];
    };
});

it('excludes OOO rooms from physical availability', function () {
    ($this->markOoo)();

    $method = new ReflectionMethod(ReservationService::class, 'physicalAvailability');
    $method->setAccessible(true);
    $avail = $method->invoke($this->svc, $this->property->id, $this->roomType->id, $this->checkIn);

    expect($avail)->toBe(0);
});

it('rejects a reservation when the only room is out of order', function () {
    ($this->markOoo)();

    expect(fn () => $this->svc->create(($this->payload)('ooo@x.com')))
        ->toThrow(RoomSoldOutException::class);
});

it('returns the room to inventory after OOO is cleared', function () {
    ($this->markOoo)();
    ($this->clearOoo)();

    expect(Inventory::where('property_id', $this->property->id)
        ->where('room_type_id', $this->roomType->id)
        ->where('date', $this->checkIn)->first()->out_of_order)->toBe(0);

    $res = $this->svc->create(($this->payload)('back@x.com'));

    expect($res->status)->toBe('confirmed');
});
