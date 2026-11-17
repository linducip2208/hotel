<?php

use App\Models\Inventory;
use App\Models\Property;
use App\Models\Rate;
use App\Models\RatePlan;
use App\Models\Room;
use App\Models\RoomType;
use App\Services\Fo\ReservationService;
use App\Services\Fo\ReservationValidationException;

beforeEach(function () {
    config(['hotel.auto_assign_room' => false]);

    $this->property = Property::create([
        'name' => 'Move Room Hotel', 'slug' => 'move-room-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 10, 'is_active' => true,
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

    $mkRoom = fn (string $number) => Room::create([
        'property_id' => $this->property->id, 'room_type_id' => $this->roomType->id,
        'number' => $number, 'floor' => 1, 'hk_status' => 'clean', 'fo_status' => 'vacant', 'is_active' => true,
    ]);
    $this->roomA = $mkRoom('101');
    $this->roomB = $mkRoom('102');
    $this->roomC = $mkRoom('103');

    $this->svc = app(ReservationService::class);
});

function moveRoomMakeReservation($svc, $property, $roomType, $plan, string $email): \App\Models\Reservation
{
    return $svc->create([
        'property_id' => $property->id,
        'check_in' => now()->toDateString(),
        'check_out' => now()->addDays(2)->toDateString(),
        'rooms' => [['room_type_id' => $roomType->id, 'rate_plan_id' => $plan->id, 'adults' => 1]],
        'primary_guest' => ['first_name' => 'Move', 'email' => $email],
        'source' => 'direct',
    ]);
}

it('moves room within the same reservation and updates old/new room statuses', function () {
    $r = moveRoomMakeReservation($this->svc, $this->property, $this->roomType, $this->ratePlan, 'move1@x.com');
    $r->rooms->first()->update(['room_id' => $this->roomA->id]);
    $r = $this->svc->checkIn($r, 1);
    $rrId = $r->rooms->first()->id;

    $result = $this->svc->moveRoom($r, $rrId, $this->roomB->id);

    expect($result->id)->toBe($r->id)
        ->and($result->rooms->find($rrId)->room_id)->toBe($this->roomB->id)
        ->and($this->roomA->fresh()->fo_status)->toBe('vacant')
        ->and($this->roomA->fresh()->hk_status)->toBe('dirty')
        ->and($this->roomB->fresh()->fo_status)->toBe('occupied');
});

it('rejects moving to a room used by another active reservation', function () {
    $resA = moveRoomMakeReservation($this->svc, $this->property, $this->roomType, $this->ratePlan, 'moveA@x.com');
    $resA->rooms->first()->update(['room_id' => $this->roomA->id]);

    $resB = moveRoomMakeReservation($this->svc, $this->property, $this->roomType, $this->ratePlan, 'moveB@x.com');
    $rrB = $resB->rooms->first();
    $rrB->update(['room_id' => $this->roomB->id]);

    expect(fn () => $this->svc->moveRoom($resB, $rrB->id, $this->roomA->id))
        ->toThrow(ReservationValidationException::class);

    expect($rrB->fresh()->room_id)->toBe($this->roomB->id);
});
