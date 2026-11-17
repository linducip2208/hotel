<?php

use App\Http\Controllers\Panel\Fo\DigitalKeyController;
use App\Models\DoorLockEvent;
use App\Models\Guest;
use App\Models\Property;
use App\Models\RatePlan;
use App\Models\Reservation;
use App\Models\ReservationRoom;
use App\Models\Room;
use App\Models\RoomType;
use App\Services\Fo\ReservationValidationException;
use App\Services\Lock\LockService;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Digital Key Hotel', 'slug' => 'digital-key-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $this->roomType = RoomType::create([
        'property_id' => $this->property->id, 'code' => 'STD', 'name' => 'Standard', 'slug' => 'standard',
        'max_occupancy' => 2, 'base_rate' => 500000, 'is_active' => true,
    ]);
    $this->plan = RatePlan::create([
        'property_id' => $this->property->id, 'code' => 'BAR', 'name' => 'BAR', 'is_active' => true,
    ]);
    $this->room = Room::create([
        'property_id' => $this->property->id, 'room_type_id' => $this->roomType->id,
        'number' => '101', 'hk_status' => 'clean', 'fo_status' => 'occupied', 'is_active' => true,
    ]);
    $this->guest = Guest::create([
        'property_id' => $this->property->id, 'first_name' => 'Digital', 'last_name' => 'Guest',
        'email' => 'digital.guest@x.com',
    ]);
    $this->reservation = Reservation::create([
        'property_id' => $this->property->id, 'ref' => 'HMS-DKEY-0001',
        'primary_guest_id' => $this->guest->id,
        'check_in' => now()->toDateString(), 'check_out' => now()->addDay()->toDateString(),
        'nights' => 1, 'status' => 'checked_in', 'checked_in_at' => now(),
    ]);
    ReservationRoom::create([
        'reservation_id' => $this->reservation->id, 'room_type_id' => $this->roomType->id,
        'rate_plan_id' => $this->plan->id, 'room_id' => $this->room->id,
        'check_in' => now()->toDateString(), 'check_out' => now()->addDay()->toDateString(),
        'subtotal' => 500000,
    ]);
    $this->svc = app(LockService::class);
});

it('issues a digital PIN for a checked-in reservation and records the event', function () {
    $pin = $this->svc->generatePin($this->reservation->fresh(), 6);

    expect($pin)->toMatch('/^\d{6}$/');

    $event = DoorLockEvent::where('reservation_id', $this->reservation->id)
        ->where('event_type', 'key_issued')
        ->where('source', 'mobile_pin')
        ->latest('id')->first();

    expect($event)->not->toBeNull()
        ->and($event->payload['pin'] ?? null)->toBe($pin)
        ->and($event->property_id)->toBe($this->property->id)
        ->and($event->room_id)->toBe($this->room->id);
});

it('revoke disables the issued PIN', function () {
    $pin = $this->svc->generatePin($this->reservation->fresh(), 6);

    app()->instance('current_property', $this->property);
    $response = app(DigitalKeyController::class)->revoke($this->reservation->id);

    expect($response->getStatusCode())->toBe(302);

    $issued = DoorLockEvent::where('reservation_id', $this->reservation->id)
        ->where('event_type', 'key_issued')
        ->where('source', 'mobile_pin')
        ->latest('id')->first();

    expect($issued->payload['pin'] ?? null)->toBe($pin)
        ->and($issued->payload['revoked'] ?? null)->toBeTrue();

    expect(DoorLockEvent::where('reservation_id', $this->reservation->id)
        ->where('event_type', 'key_revoked')
        ->where('source', 'mobile_pin')
        ->count())->toBe(1);
});

it('refuses to issue a PIN for an inactive reservation', function () {
    $this->reservation->update(['status' => 'cancelled']);

    expect(fn () => $this->svc->generatePin($this->reservation->fresh(), 6))
        ->toThrow(ReservationValidationException::class);
});
