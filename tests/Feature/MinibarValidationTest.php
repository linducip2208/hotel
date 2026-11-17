<?php

// Audit Phase 1 — Minibar validation via HTTP (JSON → 422 on failure).
// Pola mengikuti tests/Feature/MinibarProductsTest.php (actingAs + property).
// Controller: app/Http/Controllers/Panel/Hk/MinibarController.php (store/update/record).

use App\Models\Folio;
use App\Models\Guest;
use App\Models\MinibarProduct;
use App\Models\Property;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'MV Hotel', 'slug' => 'mv-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $rt = RoomType::create([
        'property_id' => $this->property->id, 'code' => 'STD', 'name' => 'STD',
        'slug' => 'std-mv', 'base_rate' => 500000, 'max_occupancy' => 2, 'is_active' => true,
    ]);
    $this->room = Room::create([
        'property_id' => $this->property->id, 'room_type_id' => $rt->id, 'number' => 'MV-101', 'floor' => 1,
    ]);
    $this->product = MinibarProduct::create([
        'property_id' => $this->property->id, 'name' => 'Cola', 'category' => 'beverage',
        'selling_price' => 25000, 'cost_price' => 10000,
    ]);
    $guest = Guest::create(['property_id' => $this->property->id, 'first_name' => 'MV', 'email' => 'mv@x.com']);
    $this->reservation = Reservation::create([
        'property_id' => $this->property->id, 'ref' => 'MV-1', 'primary_guest_id' => $guest->id,
        'check_in' => now()->toDateString(), 'check_out' => now()->addDay()->toDateString(),
        'nights' => 1, 'status' => 'checked_in', 'total_room' => 500000,
        'grand_total' => 500000, 'balance' => 500000, 'currency' => 'IDR',
    ]);
    $this->folio = Folio::create([
        'property_id' => $this->property->id, 'reservation_id' => $this->reservation->id,
        'folio_no' => 'F-MV-1', 'status' => 'open',
    ]);
    $this->user = User::create([
        'name' => 'HK', 'email' => 'hk-mv@x.com',
        'password' => bcrypt('password-password'), 'property_id' => $this->property->id,
    ]);
    $this->actingAs($this->user);
});

it('rejects creating a product with selling price below cost price', function () {
    $this->postJson(route('panel.hk.minibar.products.store'), [
        'name' => 'Rugi', 'category' => 'snack',
        'selling_price' => 5000, 'cost_price' => 10000,
    ])->assertStatus(422)->assertJsonValidationErrors('selling_price');

    $this->assertDatabaseMissing('minibar_products', ['name' => 'Rugi']);
});

it('rejects updating a product with selling price below cost price', function () {
    $this->putJson(route('panel.hk.minibar.products.update', $this->product->id), [
        'name' => 'Cola', 'category' => 'beverage',
        'selling_price' => 5000, 'cost_price' => 10000,
    ])->assertStatus(422)->assertJsonValidationErrors('selling_price');

    expect((float) $this->product->fresh()->selling_price)->toBe(25000.0);
});

it('rejects recording consumption for an unknown product', function () {
    $this->postJson(route('panel.hk.minibar.consume'), [
        'room_id' => $this->room->id,
        'reservation_id' => $this->reservation->id,
        'items' => [['product_id' => 999999, 'qty' => 1]],
    ])->assertStatus(422)->assertJsonValidationErrors('items.0.product_id');
});

it('rejects recording consumption for another property product', function () {
    $other = Property::create([
        'name' => 'Other', 'slug' => 'other-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 2, 'is_active' => true,
    ]);
    $foreign = MinibarProduct::create([
        'property_id' => $other->id, 'name' => 'Foreign Cola', 'category' => 'beverage',
        'selling_price' => 25000, 'cost_price' => 10000,
    ]);

    $response = $this->postJson(route('panel.hk.minibar.consume'), [
        'room_id' => $this->room->id,
        'reservation_id' => $this->reservation->id,
        'items' => [['product_id' => $foreign->id, 'qty' => 1]],
    ]);

    expect($response->getStatusCode())->toBeIn([404, 422]);
});
