<?php

use App\Models\PosCategory;
use App\Models\PosMenuItem;
use App\Models\PosOrder;
use App\Models\PosOrderItem;
use App\Models\PosOutlet;
use App\Models\Property;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'KDS Test Hotel', 'slug' => 'kds-test-hotel',
        'region_code' => 'ID-JK', 'total_rooms' => 10, 'is_active' => true,
    ]);
    $this->outlet = PosOutlet::create([
        'property_id' => $this->property->id,
        'name' => 'Main Restaurant', 'code' => 'RST',
        'type' => 'restaurant', 'is_active' => true,
    ]);
    $this->category = PosCategory::create([
        'outlet_id' => $this->outlet->id, 'name' => 'Mains', 'display_order' => 0,
    ]);
    $this->menu1 = PosMenuItem::create([
        'outlet_id' => $this->outlet->id, 'category_id' => $this->category->id,
        'code' => 'NASI-GORENG', 'name' => 'Nasi Goreng',
        'price' => 50000, 'is_taxable' => true, 'is_available' => true, 'is_active' => true,
    ]);
    $this->menu2 = PosMenuItem::create([
        'outlet_id' => $this->outlet->id, 'category_id' => $this->category->id,
        'code' => 'ES-TEH', 'name' => 'Es Teh',
        'price' => 25000, 'is_taxable' => true, 'is_available' => true, 'is_active' => true,
    ]);

    // Mirrors Panel\Pos\KdsController::orders active-queue filter.
    $this->kdsActive = function () {
        return PosOrder::where('property_id', $this->property->id)
            ->whereIn('status', ['open', 'sent', 'preparing']);
    };

    // Mirrors Panel\Pos\KdsController::orders active items filter.
    $this->kdsActiveItems = function (PosOrder $order) {
        return $order->items()->where('is_void', false)->get();
    };

    $this->makeOrder = function (string $orderNo, string $status = 'open') {
        $order = PosOrder::create([
            'outlet_id' => $this->outlet->id,
            'property_id' => $this->property->id,
            'order_no' => $orderNo,
            'type' => 'dine_in',
            'status' => $status,
        ]);
        PosOrderItem::create([
            'order_id' => $order->id,
            'menu_item_id' => $this->menu1->id,
            'name' => $this->menu1->name,
            'unit_price' => $this->menu1->price,
            'qty' => 1,
            'subtotal' => (float) $this->menu1->price,
        ]);

        return $order->fresh();
    };
});

it('shows a new order in the KDS active queue with its initial status', function () {
    $order = ($this->makeOrder)('ORD-KDS-001');

    expect($order->status)->toBe('open');

    $visible = ($this->kdsActive)()->whereKey($order->id)->exists();

    expect($visible)->toBeTrue();
    expect(($this->kdsActiveItems)($order)->count())->toBe(1);
});

it('moves an order from preparing to ready and out of the active queue', function () {
    $order = ($this->makeOrder)('ORD-KDS-002');

    // Mirrors KdsController::startPreparing.
    $order->update(['status' => 'preparing']);
    $order->items()->update(['sent_to_kitchen' => true, 'sent_at' => now()]);

    $order = $order->fresh();
    expect($order->status)->toBe('preparing');
    expect(($this->kdsActive)()->whereKey($order->id)->exists())->toBeTrue();
    expect((bool) $order->items()->first()->sent_to_kitchen)->toBeTrue();

    // Mirrors KdsController::markReady (status 'served' = ready).
    $order->update(['status' => 'served']);

    $order = $order->fresh();
    expect($order->status)->toBe('served');
    expect(($this->kdsActive)()->whereKey($order->id)->exists())->toBeFalse();

    // Mirrors KdsController::orders completed filter.
    $completed = PosOrder::where('property_id', $this->property->id)
        ->whereIn('status', ['served', 'settled'])
        ->whereKey($order->id)
        ->exists();

    expect($completed)->toBeTrue();
});

it('excludes a voided item from the KDS active queue items', function () {
    $order = ($this->makeOrder)('ORD-KDS-003');
    $cancelled = PosOrderItem::create([
        'order_id' => $order->id,
        'menu_item_id' => $this->menu2->id,
        'name' => $this->menu2->name,
        'unit_price' => $this->menu2->price,
        'qty' => 1,
        'subtotal' => (float) $this->menu2->price,
    ]);

    expect(($this->kdsActiveItems)($order->fresh())->count())->toBe(2);

    // Item dibatalkan (void) — KDS hanya menampilkan is_void = false.
    $cancelled->update(['is_void' => true, 'void_reason' => 'Salah pesan']);

    $activeItems = ($this->kdsActiveItems)($order->fresh());

    expect($activeItems->count())->toBe(1);
    expect($activeItems->pluck('id')->all())->not->toContain($cancelled->id);
    // Order-nya sendiri tetap tampil di antrian aktif.
    expect(($this->kdsActive)()->whereKey($order->id)->exists())->toBeTrue();
});
