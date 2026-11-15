<?php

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
    $this->property = Property::create(['name' => 'MB', 'slug' => 'mb-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true]);
    $rt = RoomType::create(['property_id' => $this->property->id, 'code' => 'STD', 'name' => 'STD', 'slug' => 'std-mb', 'base_rate' => 500000, 'max_occupancy' => 2, 'is_active' => true]);
    $this->room = Room::create(['property_id' => $this->property->id, 'room_type_id' => $rt->id, 'number' => 'M01', 'floor' => 1, 'status' => 'vacant']);
    $this->product = MinibarProduct::create(['property_id' => $this->property->id, 'name' => 'Cola', 'category' => 'beverage', 'selling_price' => 25000, 'cost_price' => 10000]);
    MinibarStock::create(['property_id' => $this->property->id, 'room_id' => $this->room->id, 'minibar_product_id' => $this->product->id, 'initial_qty' => 4, 'current_qty' => 4]);
    $guest = Guest::create(['property_id' => $this->property->id, 'first_name' => 'M', 'email' => 'm@x.com']);
    $this->reservation = Reservation::create([
        'property_id' => $this->property->id, 'ref' => 'MB-1', 'primary_guest_id' => $guest->id,
        'check_in' => now()->toDateString(), 'check_out' => now()->addDay()->toDateString(),
        'nights' => 1, 'status' => 'checked_in', 'total_room' => 500000, 'grand_total' => 500000, 'balance' => 500000, 'currency' => 'IDR',
    ]);
    $this->folio = Folio::create(['property_id' => $this->property->id, 'reservation_id' => $this->reservation->id, 'folio_no' => 'F-MB-1', 'status' => 'open']);
    $this->user = User::create(['name' => 'HK', 'email' => 'hk-mb@x.com', 'password' => bcrypt('password-password')]);
    $this->svc = app(MinibarService::class);
});

it('records consumption to the open folio and decrements stock', function () {
    $this->svc->snapshotOnCheckIn($this->room->id);
    $charges = $this->svc->recordConsumption($this->room->id, $this->reservation->id, [
        ['product_id' => $this->product->id, 'qty' => 2],
    ], $this->user->id);

    expect($charges)->toHaveCount(1)
        ->and((float) $charges[0]->total_amount)->toBe(50000.0);
    expect(MinibarStock::first()->current_qty)->toBe(2);
    expect($this->folio->charges()->where('category', 'minibar')->count())->toBe(1);
});

it('auto-charges only unrecorded shortfall exactly once on checkout', function () {
    $this->svc->snapshotOnCheckIn($this->room->id);
    // HK mencatat 1 selama stay → stok 3.
    $this->svc->recordConsumption($this->room->id, $this->reservation->id, [
        ['product_id' => $this->product->id, 'qty' => 1],
    ], $this->user->id);
    // Tamu ambil 1 lagi tanpa tercatat → HK update stok jadi 2.
    MinibarStock::first()->update(['current_qty' => 2]);

    $auto = $this->svc->autoChargeOnCheckout($this->reservation->id, $this->room->id, $this->user->id);
    expect($auto)->toHaveCount(1)->and((int) $auto[0]->qty)->toBe(1);

    // Checkout kedua tidak menagih lagi.
    expect($this->svc->autoChargeOnCheckout($this->reservation->id, $this->room->id, $this->user->id))->toHaveCount(0);
    expect((float) MinibarConsumption::sum('qty'))->toBe(2.0);
});
