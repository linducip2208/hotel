<?php

use App\Models\Event;
use App\Models\FunctionRoom;
use App\Models\Property;
use App\Services\Banquet\EventService;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Banquet Flow', 'slug' => 'banquet-flow', 'region_code' => 'ID-JK', 'total_rooms' => 10, 'is_active' => true,
    ]);
    $this->room = FunctionRoom::create([
        'property_id' => $this->property->id,
        'name' => 'Grand Ballroom', 'code' => 'FLOW-GRAND',
        'capacity_banquet' => 300, 'full_day_rate' => 10000000, 'is_active' => true,
    ]);
    $this->svc = app(EventService::class);
    $this->baseData = [
        'property_id' => $this->property->id,
        'function_room_id' => $this->room->id,
        'title' => 'Wedding Reception',
        'event_type' => 'wedding',
        'event_date' => '2026-12-25',
        'start_time' => '18:00',
        'end_time' => '22:00',
        'expected_attendees' => 200,
        'venue_rate' => 10000000,
    ];
});

it('creates an event booking with a venue', function () {
    $event = $this->svc->create($this->baseData);

    expect($event->event_no)->toStartWith('EVT-')
        ->and($event->status)->toBe('inquiry')
        ->and($event->function_room_id)->toBe($this->room->id)
        ->and((float) $event->grand_total)->toBe(10000000.0);
});

it('adds catering services and computes the BEO total', function () {
    $event = $this->svc->create($this->baseData);

    $this->svc->addMenuItem($event, ['name' => 'Buffet Catering A', 'qty' => 100, 'unit_price' => 75000]);
    $this->svc->addMenuItem($event, ['name' => 'Buffet Catering B', 'qty' => 100, 'unit_price' => 95000]);

    $event->refresh();
    expect((float) $event->fnb_total)->toBe(17000000.0)
        ->and((float) $event->grand_total)->toBe(27000000.0)
        ->and((float) $event->balance)->toBe(27000000.0);
});

it('generates a BEO with venue and catering totals', function () {
    $event = $this->svc->create($this->baseData);
    $this->svc->addMenuItem($event, ['name' => 'Buffet Catering', 'qty' => 200, 'unit_price' => 65000]);

    $beo = $this->svc->generateBeo($event->fresh('functionRoom', 'menuItems'));

    expect($beo)->toHaveKeys(['event', 'function_room', 'menu_items', 'totals'])
        ->and((float) $beo['totals']['venue'])->toBe(10000000.0)
        ->and((float) $beo['totals']['fnb'])->toBe(13000000.0)
        ->and((float) $beo['totals']['grand_total'])->toBe(23000000.0);
});

it('rejects or flags venue double-booking on the same date', function () {
    $this->svc->create($this->baseData);

    $rejected = false;
    try {
        $this->svc->create($this->baseData + [
            'title' => 'Overlapping Gala',
            'start_time' => '19:00',
            'end_time' => '23:00',
        ]);
    } catch (\Throwable) {
        $rejected = true;
    }

    $overlappingCount = Event::where('function_room_id', $this->room->id)
        ->whereDate('event_date', '2026-12-25')
        ->where('status', '!=', 'cancelled')
        ->where('start_time', '<', '23:00')
        ->where('end_time', '>', '19:00')
        ->count();

    expect($rejected || $overlappingCount < 2)->toBeTrue('venue double-booked pada tanggal/jam yang sama harus ditolak atau di-flag konflik');
});
