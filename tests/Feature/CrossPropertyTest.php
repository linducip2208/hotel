<?php

use App\Models\Guest;
use App\Models\Property;
use App\Models\Reservation;
use App\Models\User;
use App\Services\Guest\CrossPropertyService;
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
        'name' => 'Cross Owner', 'email' => 'cross-owner@x.com',
        'password' => bcrypt('password-password'), 'property_id' => $this->propA->id,
    ]);
    $this->owner->assignRole('super_owner');
    $this->actingAs($this->owner);

    // Tamu yang sama (email + phone identik) punya profil di kedua properti.
    $this->email = 'lintas.properti@x.com';
    $this->phone = '+628100000001';

    $this->guestA = Guest::create([
        'property_id' => $this->propA->id, 'first_name' => 'Lintas', 'last_name' => 'Properti',
        'email' => $this->email, 'phone' => $this->phone,
    ]);
    $this->guestB = Guest::create([
        'property_id' => $this->propB->id, 'first_name' => 'Lintas', 'last_name' => 'Properti',
        'email' => $this->email, 'phone' => $this->phone,
    ]);
    // Tamu yang hanya ada di Property A (untuk uji kebocoran scope).
    $this->guestAOnly = Guest::create([
        'property_id' => $this->propA->id, 'first_name' => 'Hanya', 'last_name' => 'PropA',
        'email' => 'hanya.a@x.com', 'phone' => '+628100000002',
    ]);

    $makeStay = function (Property $prop, Guest $guest, string $ref): void {
        Reservation::create([
            'property_id' => $prop->id, 'ref' => $ref, 'primary_guest_id' => $guest->id,
            'source' => 'direct', 'check_in' => now()->subDays(5)->toDateString(),
            'check_out' => now()->subDays(3)->toDateString(), 'nights' => 2,
            'adults' => 2, 'children' => 0, 'status' => 'checked_out', 'grand_total' => 1500000,
        ]);
    };
    $makeStay($this->propA, $this->guestA, 'HMS-CP-A001');
    $makeStay($this->propB, $this->guestB, 'HMS-CP-B001');

    $this->service = new CrossPropertyService;
});

it('finds a guest profile in another property by email', function () {
    $results = $this->service->searchAcrossProperties($this->email);

    expect($results)->toHaveCount(1);
    expect($results[0]['properties'])->toContain($this->propA->name)
        ->and($results[0]['properties'])->toContain($this->propB->name);
    expect($results[0]['guest_ids'])->toContain($this->guestA->id)
        ->and($results[0]['guest_ids'])->toContain($this->guestB->id);
});

it('finds a guest profile in another property by phone', function () {
    $results = $this->service->searchAcrossProperties($this->phone);

    expect($results)->toHaveCount(1);
    expect($results[0]['properties'])->toContain($this->propA->name)
        ->and($results[0]['properties'])->toContain($this->propB->name);
    expect($results[0]['guest_ids'])->toContain($this->guestA->id)
        ->and($results[0]['guest_ids'])->toContain($this->guestB->id);
});

it('exposes the other property profile through the cross-property search page', function () {
    $response = $this->get(route('panel.guests.cross-property', ['q' => $this->email]));

    $response->assertOk();

    $props = collect($response->viewData('results'))->pluck('properties')->flatten()->all();
    expect($props)->toContain($this->propA->name)->and($props)->toContain($this->propB->name);
});

it('does not leak another property data to a user without access', function () {
    $staff = User::create([
        'name' => 'Staff B', 'email' => 'staff-cp-b@x.com',
        'password' => bcrypt('password-password'), 'property_id' => $this->propB->id,
    ]);
    $staff->assignRole('front_office');
    $this->actingAs($staff);

    $response = $this->get(route('panel.guests.cross-property', ['q' => 'hanya.a@x.com']));

    $response->assertOk();

    $ids = collect($response->viewData('results'))->pluck('guest_ids')->flatten()->all();
    expect($ids)->not->toContain($this->guestAOnly->id);
});

it('shows a unified profile spanning both properties', function () {
    $profile = $this->service->getUnifiedProfile([$this->guestA->id, $this->guestB->id]);

    expect(array_keys($profile['by_property']))->toContain($this->propA->name)
        ->and(array_keys($profile['by_property']))->toContain($this->propB->name);
    expect($profile['total_stays'])->toBe(2);
});
