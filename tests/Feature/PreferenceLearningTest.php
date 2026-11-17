<?php

use App\Models\Guest;
use App\Models\Property;
use App\Models\Reservation;
use App\Services\Guest\PreferenceLearningService;

beforeEach(function () {
    $this->property = Property::create(['name' => 'Pref Learn', 'slug' => 'pref-learn', 'region_code' => 'ID-JK', 'total_rooms' => 10, 'is_active' => true]);
    $this->svc = new PreferenceLearningService;
});

function makePrefStay($property, $guest, string $ref, string $requests): Reservation
{
    return Reservation::create([
        'property_id' => $property->id, 'ref' => $ref, 'primary_guest_id' => $guest->id,
        'check_in' => now(), 'check_out' => now()->addDays(1), 'nights' => 1, 'adults' => 1,
        'status' => 'checked_out', 'total_room' => 1000000, 'grand_total' => 1000000, 'balance' => 0, 'currency' => 'IDR',
        'special_requests' => $requests,
    ]);
}

it('learns high-floor preference from repeated stays', function () {
    $g = Guest::create(['property_id' => $this->property->id, 'first_name' => 'High', 'email' => 'highfloor@x.com']);

    $this->svc->learn(makePrefStay($this->property, $g, 'PL-001', 'Minta lantai 8'));
    $first = $g->fresh()->preferences['preferred_floor'];

    $this->svc->learn(makePrefStay($this->property, $g, 'PL-002', 'Minta lantai 8'));
    $second = $g->fresh()->preferences['preferred_floor'];

    expect($first['value'])->toBe(8);
    expect($second['value'])->toBe(8);
    expect($second['confidence'])->toBeGreaterThan($first['confidence']);
    expect($second['confidence'])->toBeGreaterThanOrEqual(60);

    $suggestions = $this->svc->suggestForCheckin(makePrefStay($this->property, $g, 'PL-003', ''));
    expect($suggestions['preferred_floor']['value'] ?? null)->toBe(8);
});

it('overwrites old preference when newer evidence is stronger', function () {
    $g = Guest::create(['property_id' => $this->property->id, 'first_name' => 'Switch', 'email' => 'switchfloor@x.com']);

    $this->svc->learn(makePrefStay($this->property, $g, 'PL-010', 'Minta lantai 8'));
    $this->svc->learn(makePrefStay($this->property, $g, 'PL-011', 'Minta lantai 8'));
    expect($g->fresh()->preferences['preferred_floor']['value'])->toBe(8);

    $this->svc->learn(makePrefStay($this->property, $g, 'PL-012', 'Minta lantai 3'));
    $this->svc->learn(makePrefStay($this->property, $g, 'PL-013', 'Minta lantai 3'));
    $this->svc->learn(makePrefStay($this->property, $g, 'PL-014', 'Minta lantai 3'));

    $prefs = $g->fresh()->preferences;
    expect($prefs['preferred_floor']['value'])->toBe(3);
    expect($prefs['preferred_floor']['confidence'])->toBeGreaterThanOrEqual(60);
});

it('guest without stay history has no preferences', function () {
    $g = Guest::create(['property_id' => $this->property->id, 'first_name' => 'Fresh', 'email' => 'freshstay@x.com']);

    $prefs = $this->svc->getPreferences($g);

    expect($prefs['preferred_floor'])->toBeNull();
    expect($prefs['pillow_type'])->toBeNull();
    expect($prefs['history'])->toBe([]);

    $r = makePrefStay($this->property, $g, 'PL-020', '');
    expect($this->svc->suggestForCheckin($r))->toBe([]);
});
