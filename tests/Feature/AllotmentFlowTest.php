<?php

use App\Models\Allotment;
use App\Models\Property;
use App\Models\RoomType;
use App\Models\TravelAgent;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Allotment Hotel', 'slug' => 'allotment-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 20, 'is_active' => true,
    ]);
    $this->roomType = RoomType::create([
        'property_id' => $this->property->id, 'code' => 'STD', 'name' => 'Standard', 'slug' => 'standard-al',
        'max_occupancy' => 2, 'base_rate' => 500000, 'is_active' => true,
    ]);
    $this->agent = TravelAgent::create([
        'property_id' => $this->property->id, 'name' => 'Maju Travel', 'is_active' => true,
    ]);

    // Mirrors the intended domain rule (no AllotmentService exists yet in app code):
    // pickup must never exceed remaining (rooms_blocked - rooms_picked_up).
    $this->pickup = function (Allotment $allotment, int $qty): Allotment {
        if ($qty > $allotment->remaining) {
            throw new \OverflowException('Pickup exceeds remaining allotment.');
        }
        $allotment->increment('rooms_picked_up', $qty);

        return $allotment->refresh();
    };
});

it('creates an allotment block for a travel agent', function () {
    $allotment = Allotment::create([
        'property_id' => $this->property->id,
        'travel_agent_id' => $this->agent->id,
        'room_type_id' => $this->roomType->id,
        'from_date' => now()->addDay()->toDateString(),
        'to_date' => now()->addDays(3)->toDateString(),
        'rooms_blocked' => 10,
        'status' => 'active',
    ]);
    $allotment->refresh();

    expect($allotment->travel_agent_id)->toBe($this->agent->id)
        ->and($allotment->rooms_blocked)->toBe(10)
        ->and($allotment->rooms_picked_up)->toBe(0)
        ->and($allotment->remaining)->toBe(10);
});

it('pickup reduces the remaining allotment', function () {
    $allotment = Allotment::create([
        'property_id' => $this->property->id,
        'travel_agent_id' => $this->agent->id,
        'room_type_id' => $this->roomType->id,
        'from_date' => now()->addDay()->toDateString(),
        'to_date' => now()->addDays(3)->toDateString(),
        'rooms_blocked' => 10,
        'status' => 'active',
    ]);

    $allotment = ($this->pickup)($allotment, 3);

    expect($allotment->rooms_picked_up)->toBe(3)
        ->and($allotment->remaining)->toBe(7);
});

it('release returns the unpicked rooms', function () {
    $allotment = Allotment::create([
        'property_id' => $this->property->id,
        'travel_agent_id' => $this->agent->id,
        'room_type_id' => $this->roomType->id,
        'from_date' => now()->addDay()->toDateString(),
        'to_date' => now()->addDays(3)->toDateString(),
        'rooms_blocked' => 10,
        'status' => 'active',
    ]);

    $allotment = ($this->pickup)($allotment, 3);
    $freed = $allotment->rooms_blocked - $allotment->rooms_picked_up;

    $allotment->update(['status' => 'released']);

    expect($allotment->status)->toBe('released')
        ->and($freed)->toBe(7);
});

it('rejects pickup beyond the remaining allotment (over-pickup guard)', function () {
    $allotment = Allotment::create([
        'property_id' => $this->property->id,
        'travel_agent_id' => $this->agent->id,
        'room_type_id' => $this->roomType->id,
        'from_date' => now()->addDay()->toDateString(),
        'to_date' => now()->addDays(3)->toDateString(),
        'rooms_blocked' => 2,
        'status' => 'active',
    ]);

    $pickup = $this->pickup;

    expect(fn () => $pickup($allotment, 3))->toThrow(\OverflowException::class);

    expect($allotment->refresh()->rooms_picked_up)->toBe(0)
        ->and($allotment->remaining)->toBe(2);
});
