<?php

// Audit Phase 1 — Minibar products + room stock.
// Pola mengikuti tests/Feature/DepositServiceTest.php (service-level, RefreshDatabase via Pest.php)
// Controller: app/Http/Controllers/Panel/Hk/MinibarController.php
// Model: app/Models/MinibarProduct.php, app/Models/MinibarStock.php
// Service: app/Services/Hk/MinibarService.php

use App\Models\Folio;
use App\Models\Guest;
use App\Models\MinibarConsumption;
use App\Models\MinibarProduct;
use App\Models\MinibarStock;
use App\Models\Property;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use App\Services\Hk\MinibarService;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'MP Hotel', 'slug' => 'mp-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $rt = RoomType::create([
        'property_id' => $this->property->id, 'code' => 'STD', 'name' => 'STD',
        'slug' => 'std-mp', 'base_rate' => 500000, 'max_occupancy' => 2, 'is_active' => true,
    ]);
    $this->room = Room::create([
        'property_id' => $this->property->id, 'room_type_id' => $rt->id, 'number' => 'MP-101', 'floor' => 1,
    ]);
    $this->product = MinibarProduct::create([
        'property_id' => $this->property->id, 'name' => 'Cola', 'category' => 'beverage',
        'selling_price' => 25000, 'cost_price' => 10000,
    ]);
    $guest = Guest::create(['property_id' => $this->property->id, 'first_name' => 'MP', 'email' => 'mp@x.com']);
    $this->reservation = Reservation::create([
        'property_id' => $this->property->id, 'ref' => 'MP-1', 'primary_guest_id' => $guest->id,
        'check_in' => now()->toDateString(), 'check_out' => now()->addDay()->toDateString(),
        'nights' => 1, 'status' => 'checked_in', 'total_room' => 500000,
        'grand_total' => 500000, 'balance' => 500000, 'currency' => 'IDR',
    ]);
    $this->folio = Folio::create([
        'property_id' => $this->property->id, 'reservation_id' => $this->reservation->id,
        'folio_no' => 'F-MP-1', 'status' => 'open',
    ]);
    $this->user = User::create([
        'name' => 'HK', 'email' => 'hk-mp@x.com',
        'password' => bcrypt('password-password'), 'property_id' => $this->property->id,
    ]);
    $this->actingAs($this->user);
    $this->svc = app(MinibarService::class);
});

// --- CRUD produk via HTTP (Panel/Hk) ---

it('creates a minibar product via HTTP', function () {
    $this->post(route('panel.hk.minibar.products.store'), [
        'name' => 'Chips', 'category' => 'snack',
        'selling_price' => 20000, 'cost_price' => 8000, 'sku' => 'SNK-01',
    ])->assertRedirect();

    $this->assertDatabaseHas('minibar_products', [
        'property_id' => $this->property->id, 'name' => 'Chips', 'sku' => 'SNK-01',
    ]);
});

it('updates and deletes a minibar product via HTTP', function () {
    $this->put(route('panel.hk.minibar.products.update', $this->product->id), [
        'name' => 'Cola Zero', 'category' => 'beverage',
        'selling_price' => 27000, 'cost_price' => 11000,
    ])->assertRedirect();

    expect($this->product->fresh()->name)->toBe('Cola Zero')
        ->and((float) $this->product->fresh()->selling_price)->toBe(27000.0);

    $this->delete(route('panel.hk.minibar.products.destroy', $this->product->id))->assertRedirect();

    expect(MinibarProduct::where('id', $this->product->id)->exists())->toBeFalse();
});

it('rejects a selling price below cost price', function () {
    $response = $this->post(route('panel.hk.minibar.products.store'), [
        'name' => 'Rugi', 'category' => 'snack',
        'selling_price' => 5000, 'cost_price' => 10000,
    ]);

    $response->assertSessionHasErrors('selling_price');
    $this->assertDatabaseMissing('minibar_products', ['name' => 'Rugi']);
});

// --- Stok per kamar ---

it('sets stock per room via restock', function () {
    $this->svc->restock($this->room->id, [
        ['product_id' => $this->product->id, 'qty' => 4],
    ]);

    expect((int) MinibarStock::where('room_id', $this->room->id)
        ->where('minibar_product_id', $this->product->id)->first()->current_qty)->toBe(4);

    // Top-up menumpuk di kamar yang sama.
    $this->svc->restock($this->room->id, [
        ['product_id' => $this->product->id, 'qty' => 2],
    ]);

    expect((int) MinibarStock::first()->current_qty)->toBe(6);
});

// --- Konsumsi produk nonaktif ---

it('records consumption for an active product', function () {
    MinibarStock::create([
        'property_id' => $this->property->id, 'room_id' => $this->room->id,
        'minibar_product_id' => $this->product->id, 'initial_qty' => 4, 'current_qty' => 4,
    ]);

    $charges = $this->svc->recordConsumption($this->room->id, $this->reservation->id, [
        ['product_id' => $this->product->id, 'qty' => 1],
    ], $this->user->id);

    expect($charges)->toHaveCount(1)
        ->and(MinibarConsumption::count())->toBe(1);
});

it('does not consume an inactive product', function () {
    $this->product->update(['is_active' => false]);
    MinibarStock::create([
        'property_id' => $this->property->id, 'room_id' => $this->room->id,
        'minibar_product_id' => $this->product->id, 'initial_qty' => 4, 'current_qty' => 4,
    ]);

    $charges = $this->svc->recordConsumption($this->room->id, $this->reservation->id, [
        ['product_id' => $this->product->id, 'qty' => 1],
    ], $this->user->id);

    expect($charges)->toBeEmpty();
    expect(MinibarConsumption::count())->toBe(0);
    expect((int) MinibarStock::first()->current_qty)->toBe(4);
});

// --- Daftar stok per kamar (Panel/Hk) ---

it('lists room stock per room via HTTP', function () {
    $this->get(route('panel.hk.minibar.rooms'))->assertOk();
});
