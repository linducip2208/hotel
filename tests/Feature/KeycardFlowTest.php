<?php

use App\Models\Guest;
use App\Models\KeycardInventory;
use App\Models\KeycardType;
use App\Models\Property;
use App\Models\Reservation;
use App\Services\Fo\KeycardService;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Keycard Hotel', 'slug' => 'keycard-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $this->type = KeycardType::create([
        'property_id' => $this->property->id, 'name' => 'RFID Standard', 'encoding_type' => 'rfid',
    ]);
    $this->svc = app(KeycardService::class);
    $this->seq = 0;
    $this->mkCard = function (string $status = 'available') {
        $this->seq++;
        return KeycardInventory::create([
            'property_id' => $this->property->id,
            'keycard_type_id' => $this->type->id,
            'card_number' => 'KC-' . str_pad((string) $this->seq, 5, '0', STR_PAD_LEFT),
            'status' => $status,
        ]);
    };
    $this->mkReservation = function () {
        $guest = Guest::create(['property_id' => $this->property->id, 'first_name' => 'K', 'email' => 'k' . uniqid() . '@x.com']);
        return Reservation::create([
            'property_id' => $this->property->id, 'ref' => 'KC-' . uniqid(), 'primary_guest_id' => $guest->id,
            'check_in' => now()->toDateString(), 'check_out' => now()->addDay()->toDateString(),
            'nights' => 1, 'status' => 'checked_in',
        ]);
    };
});

it('adds card stock to inventory', function () {
    ($this->mkCard)();
    ($this->mkCard)();
    ($this->mkCard)();

    $overview = $this->svc->getInventoryOverview($this->property->id);
    expect($overview['total'])->toBe(3)->and($overview['available'])->toBe(3);
    expect($this->svc->getAvailableCards($this->property->id))->toHaveCount(3);
});

it('issues a card to a reservation and reduces stock', function () {
    $card = ($this->mkCard)();
    ($this->mkCard)();
    $reservation = ($this->mkReservation)();

    $issued = $this->svc->issue($card->id, $reservation->id);

    expect($issued->status)->toBe('assigned')
        ->and($issued->assigned_to_reservation_id)->toBe($reservation->id)
        ->and($issued->issued_at)->not->toBeNull();

    $overview = $this->svc->getInventoryOverview($this->property->id);
    expect($overview['available'])->toBe(1)->and($overview['assigned'])->toBe(1);
});

it('returns a card and restores stock', function () {
    $card = ($this->mkCard)();
    $reservation = ($this->mkReservation)();
    $this->svc->issue($card->id, $reservation->id);

    $returned = $this->svc->returnCard($card->id);

    expect($returned->status)->toBe('available')
        ->and($returned->assigned_to_reservation_id)->toBeNull()
        ->and($returned->returned_at)->not->toBeNull()
        ->and($returned->times_reused)->toBe(1);

    $overview = $this->svc->getInventoryOverview($this->property->id);
    expect($overview['available'])->toBe(1)->and($overview['assigned'])->toBe(0);
});

it('marks cards lost or damaged out of circulation', function () {
    $lost = ($this->mkCard)();
    $damaged = ($this->mkCard)();
    ($this->mkCard)();

    $this->svc->markLost($lost->id);
    $this->svc->markDamaged($damaged->id);

    expect($lost->fresh()->status)->toBe('lost')->and($lost->fresh()->returned_at)->not->toBeNull();
    expect($damaged->fresh()->status)->toBe('damaged')->and($damaged->fresh()->returned_at)->not->toBeNull();

    $overview = $this->svc->getInventoryOverview($this->property->id);
    expect($overview['lost'])->toBe(1)->and($overview['damaged'])->toBe(1)->and($overview['available'])->toBe(1);
    expect($this->svc->getAvailableCards($this->property->id))->toHaveCount(1);
});
