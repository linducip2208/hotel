<?php

use App\Models\Allotment;
use App\Models\Property;
use App\Models\RoomType;
use App\Models\TravelAgent;
use App\Services\Sales\AllotmentService;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Allotment Svc Hotel', 'slug' => 'allotment-svc-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 20, 'is_active' => true,
    ]);
    $this->roomType = RoomType::create([
        'property_id' => $this->property->id, 'code' => 'STD', 'name' => 'Standard', 'slug' => 'standard-al-svc',
        'max_occupancy' => 2, 'base_rate' => 500000, 'is_active' => true,
    ]);
    $this->agent = TravelAgent::create([
        'property_id' => $this->property->id, 'name' => 'Maju Travel', 'is_active' => true,
    ]);
    $this->svc = app(AllotmentService::class);
});

function makeAllotmentSvc($property, $agent, $roomType, int $blocked = 10): Allotment
{
    return Allotment::create([
        'property_id' => $property->id,
        'travel_agent_id' => $agent->id,
        'room_type_id' => $roomType->id,
        'from_date' => now()->addDay()->toDateString(),
        'to_date' => now()->addDays(3)->toDateString(),
        'rooms_blocked' => $blocked,
        'status' => 'active',
    ]);
}

it('pickup reduces remaining allotment', function () {
    $allotment = makeAllotmentSvc($this->property, $this->agent, $this->roomType, 10);

    $allotment = $this->svc->pickup($allotment, 3);

    expect($allotment->rooms_picked_up)->toBe(3)
        ->and($allotment->remaining)->toBe(7);
});

it('rejects over-pickup beyond remaining', function () {
    $allotment = makeAllotmentSvc($this->property, $this->agent, $this->roomType, 2);

    expect(fn () => $this->svc->pickup($allotment, 3))->toThrow(OverflowException::class);

    expect($allotment->refresh()->rooms_picked_up)->toBe(0)
        ->and($allotment->remaining)->toBe(2);
});

it('release sets status to released', function () {
    $allotment = makeAllotmentSvc($this->property, $this->agent, $this->roomType, 10);

    $allotment = $this->svc->release($allotment);

    expect($allotment->status)->toBe('released');
});
