<?php

use App\Models\Guest;
use App\Models\PosLaundryOrder;
use App\Models\Property;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;

beforeEach(function () {
    $this->seed(RolesAndPermissionsSeeder::class);

    $this->property = Property::create([
        'name' => 'Laundry Transition Hotel', 'slug' => 'laundry-transition-hotel',
        'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $this->roomType = RoomType::create([
        'property_id' => $this->property->id, 'code' => 'DLX', 'name' => 'Deluxe',
        'slug' => 'deluxe-laundry-transition', 'base_rate' => 500000, 'is_active' => true,
    ]);
    $this->room = Room::create([
        'property_id' => $this->property->id, 'room_type_id' => $this->roomType->id,
        'number' => '101', 'is_active' => true,
    ]);
    $this->guest = Guest::create([
        'property_id' => $this->property->id,
        'first_name' => 'Budi', 'last_name' => 'Laundry', 'id_number' => 'laundry-transition-1',
    ]);
    $this->user = User::create([
        'name' => 'Laundry Admin', 'email' => 'laundry-transition-admin@x.com',
        'password' => bcrypt('password-password'), 'property_id' => $this->property->id,
    ]);
    $this->user->assignRole('super_owner');
    $this->actingAs($this->user);

    $this->makeOrder = function (string $status = 'received') {
        return PosLaundryOrder::create([
            'property_id' => $this->property->id, 'guest_id' => $this->guest->id,
            'room_id' => $this->room->id,
            'order_number' => 'LDRY-TRANS-'.uniqid().'-'.random_int(100, 999),
            'status' => $status,
            'items' => [[
                'item' => 'shirt', 'name' => 'Shirt', 'service' => 'wash',
                'qty' => 2, 'unit_price' => 8000, 'line_total' => 16000,
            ]],
            'total_amount' => 16000,
        ]);
    };
});

it('maju berurutan received > washing > drying > folding > ready via HTTP', function () {
    $order = ($this->makeOrder)();

    expect($order->fresh()->status)->toBe('received');

    foreach (['washing', 'drying', 'folding', 'ready'] as $next) {
        $this->patch(route('panel.pos.laundry.status', $order->id), ['status' => $next])
            ->assertSessionHasNoErrors();

        expect($order->fresh()->status)->toBe($next);
    }
});

it('menolak lompat mundur ready > washing via HTTP', function () {
    $order = ($this->makeOrder)('ready');

    $this->patch(route('panel.pos.laundry.status', $order->id), ['status' => 'washing'])
        ->assertSessionHas('error');

    expect($order->fresh()->status)->toBe('ready');
});

it('menolak lompat langsung ke delivered via updateStatus (harus via markDelivered)', function () {
    $order = ($this->makeOrder)('ready');

    $this->patch(route('panel.pos.laundry.status', $order->id), ['status' => 'delivered'])
        ->assertSessionHasErrors('status');

    expect($order->fresh()->status)->toBe('ready');
});
