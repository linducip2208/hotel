<?php

use App\Models\Folio;
use App\Models\Guest;
use App\Models\Property;
use App\Models\Reservation;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(RolesAndPermissionsSeeder::class);

    $this->propA = Property::create([
        'name' => 'Property A', 'slug' => 'property-a', 'region_code' => 'ID-JK', 'total_rooms' => 10, 'is_active' => true,
    ]);
    $this->propB = Property::create([
        'name' => 'Property B', 'slug' => 'property-b', 'region_code' => 'ID-BD', 'total_rooms' => 10, 'is_active' => true,
    ]);

    $this->owner = User::create([
        'name' => 'Switch Owner', 'email' => 'switch-owner@x.com',
        'password' => bcrypt('password-password'), 'property_id' => $this->propA->id,
    ]);
    $this->owner->assignRole('super_owner');
    $this->actingAs($this->owner);

    $makeStay = function (Property $prop, string $ref): array {
        $guest = Guest::create([
            'property_id' => $prop->id, 'first_name' => 'Tamu', 'last_name' => $ref,
        ]);
        $reservation = Reservation::create([
            'property_id' => $prop->id, 'ref' => $ref, 'primary_guest_id' => $guest->id,
            'source' => 'direct', 'check_in' => now()->toDateString(),
            'check_out' => now()->addDays(2)->toDateString(), 'nights' => 2,
            'adults' => 2, 'children' => 0, 'status' => 'confirmed', 'grand_total' => 1000000,
        ]);
        $folio = Folio::create([
            'property_id' => $prop->id, 'reservation_id' => $reservation->id,
            'guest_id' => $guest->id, 'folio_no' => 'F-'.$ref,
            'type' => 'guest', 'status' => 'open',
        ]);

        return [$reservation, $folio];
    };

    [$this->resA, $this->folioA] = $makeStay($this->propA, 'HMS-SW-A001');
    [$this->resB, $this->folioB] = $makeStay($this->propB, 'HMS-SW-B001');
});

it('switches the active property via the switch endpoint', function () {
    $this->post(route('panel.property.switch', $this->propB->id))->assertRedirect();

    expect(session('current_property_id'))->toBe($this->propB->id);

    // Switching back works as well.
    $this->post(route('panel.property.switch', $this->propA->id))->assertRedirect();

    expect(session('current_property_id'))->toBe($this->propA->id);
});

it('isolates reservation data per property after switching', function () {
    $this->post(route('panel.property.switch', $this->propA->id));

    $indexA = $this->get(route('panel.fo.reservations.index'));
    $indexA->assertOk();
    $refsA = collect($indexA->viewData('reservations')->items())->pluck('ref');
    expect($refsA)->toContain($this->resA->ref)->and($refsA)->not->toContain($this->resB->ref);

    $this->get(route('panel.fo.reservations.show', $this->resA->id))->assertOk();
    $this->get(route('panel.fo.reservations.show', $this->resB->id))->assertNotFound();

    $this->post(route('panel.property.switch', $this->propB->id));

    $indexB = $this->get(route('panel.fo.reservations.index'));
    $indexB->assertOk();
    $refsB = collect($indexB->viewData('reservations')->items())->pluck('ref');
    expect($refsB)->toContain($this->resB->ref)->and($refsB)->not->toContain($this->resA->ref);

    $this->get(route('panel.fo.reservations.show', $this->resB->id))->assertOk();
    $this->get(route('panel.fo.reservations.show', $this->resA->id))->assertNotFound();
});

it('isolates folio data per property after switching', function () {
    $this->post(route('panel.property.switch', $this->propA->id));

    $this->get(route('panel.fo.folios.show', $this->folioA->id))->assertOk();
    $this->get(route('panel.fo.folios.show', $this->folioB->id))->assertNotFound();

    $this->post(route('panel.property.switch', $this->propB->id));

    $this->get(route('panel.fo.folios.show', $this->folioB->id))->assertOk();
    $this->get(route('panel.fo.folios.show', $this->folioA->id))->assertNotFound();
});

it('blocks a scoped user from accessing another property', function () {
    $staff = User::create([
        'name' => 'Staff B', 'email' => 'staff-b@x.com',
        'password' => bcrypt('password-password'), 'property_id' => $this->propB->id,
    ]);
    $staff->assignRole('front_office');
    $this->actingAs($staff);

    $this->post(route('panel.property.switch', $this->propA->id))->assertForbidden();

    $index = $this->get(route('panel.fo.reservations.index'));
    $index->assertOk();
    $refs = collect($index->viewData('reservations')->items())->pluck('ref');
    expect($refs)->toContain($this->resB->ref)->and($refs)->not->toContain($this->resA->ref);

    $this->get(route('panel.fo.reservations.show', $this->resA->id))->assertNotFound();
    $this->get(route('panel.fo.folios.show', $this->folioA->id))->assertNotFound();
});
