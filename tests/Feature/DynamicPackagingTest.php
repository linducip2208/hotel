<?php

use App\Models\Folio;
use App\Models\Guest;
use App\Models\Package;
use App\Models\PackageItem;
use App\Models\Property;
use App\Models\Reservation;
use App\Services\Revenue\DynamicPackageService;

beforeEach(function () {
    $this->property = Property::create(['name' => 'PKG', 'slug' => 'pkg-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 10, 'is_active' => true]);
    $this->package = Package::create([
        'property_id' => $this->property->id, 'name' => 'Romantic Escape', 'slug' => 'romantic-escape',
        'base_price' => 1200000, 'is_active' => true, 'is_dynamic' => true,
        'dynamic_options' => [
            ['type' => 'spa', 'name' => 'Couple Spa', 'price_modifier' => 500000],
            ['type' => 'dinner', 'name' => 'Candlelight Dinner', 'price_modifier' => 350000],
        ],
    ]);
    PackageItem::create(['package_id' => $this->package->id, 'item_type' => 'room', 'name' => 'Deluxe 1 malam', 'quantity' => 1, 'unit_price' => 900000]);
    PackageItem::create(['package_id' => $this->package->id, 'item_type' => 'breakfast', 'name' => 'Breakfast berdua', 'quantity' => 2, 'unit_price' => 150000]);
    $guest = Guest::create(['property_id' => $this->property->id, 'first_name' => 'P', 'email' => 'p@x.com']);
    $this->reservation = Reservation::create([
        'property_id' => $this->property->id, 'ref' => 'PKG-1', 'primary_guest_id' => $guest->id,
        'check_in' => now()->toDateString(), 'check_out' => now()->addDay()->toDateString(),
        'nights' => 1, 'status' => 'confirmed', 'total_room' => 900000, 'grand_total' => 900000, 'balance' => 900000, 'currency' => 'IDR',
    ]);
    $this->svc = app(DynamicPackageService::class);
});

it('builds a package with items and priced customizations', function () {
    $built = $this->svc->buildPackage($this->package->id, [
        ['type' => 'spa', 'name' => 'Couple Spa', 'price_modifier' => 500000],
    ]);
    expect($built['base_price'])->toBe(1200000.0)
        ->and($built['total_price'])->toBe(1700000.0)
        ->and($built['items'])->toHaveCount(3);
});

it('computes min-max price range for dynamic packages', function () {
    $range = $this->svc->calculatePriceRange($this->package->id);
    expect($range['min'])->toBe(1200000.0)->and($range['max'])->toBe(2050000.0);
});

it('attaches a package to a reservation and bumps totals', function () {
    $rp = $this->svc->attachToReservation($this->reservation->id, $this->package->id, [
        ['type' => 'dinner', 'name' => 'Candlelight Dinner', 'price_modifier' => 350000],
    ]);
    expect((float) $rp->price_charged)->toBe(1550000.0);
    $r = $this->reservation->fresh();
    expect((float) $r->total_addons)->toBe(1550000.0)
        ->and((float) $r->grand_total)->toBe(2450000.0);
});

it('posts a folio charge when attached to a checked-in reservation', function () {
    $this->reservation->update(['status' => 'checked_in']);
    Folio::create(['property_id' => $this->property->id, 'reservation_id' => $this->reservation->id, 'folio_no' => 'F-PKG-1', 'status' => 'open']);

    $this->svc->attachToReservation($this->reservation->id, $this->package->id);
    expect(Folio::first()->charges()->where('category', 'package')->count())->toBe(1);
});
