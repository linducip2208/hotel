<?php

use App\Models\PosCategory;
use App\Models\PosMenuItem;
use App\Models\PosOrder;
use App\Models\PosOrderItem;
use App\Models\PosOutlet;
use App\Models\Property;
use App\Services\Accounting\PpnCalculator;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'POS Test Hotel', 'slug' => 'pos-test-hotel',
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

    // Mirrors Panel\Pos\PosController::createOrder totals logic
    // (service 10% default + PPN 11% via PpnCalculator).
    $this->recalc = function (PosOrder $order) {
        $subtotal = (float) $order->items()->where('is_void', false)->sum('subtotal');
        $service = round($subtotal * 10 / 100, 2);
        $tax = app(PpnCalculator::class)->calculate($subtotal + $service);
        $order->update([
            'subtotal' => $subtotal,
            'service_charge' => $service,
            'tax_total' => $tax,
            'grand_total' => $subtotal + $service + $tax,
        ]);

        return $order->fresh();
    };

    $this->addItem = function (PosOrder $order, PosMenuItem $menu, int $qty) {
        PosOrderItem::create([
            'order_id' => $order->id,
            'menu_item_id' => $menu->id,
            'name' => $menu->name,
            'unit_price' => $menu->price,
            'qty' => $qty,
            'subtotal' => (float) $menu->price * $qty,
        ]);

        return ($this->recalc)($order);
    };
});

it('creates pos order with items and correct totals', function () {
    $order = PosOrder::create([
        'outlet_id' => $this->outlet->id,
        'property_id' => $this->property->id,
        'order_no' => 'ORD-TEST-001',
        'type' => 'dine_in',
        'status' => 'open',
    ]);

    $order = ($this->addItem)($order, $this->menu1, 2); // 100000
    $order = ($this->addItem)($order, $this->menu2, 1); // 25000

    expect($order->items()->count())->toBe(2);
    expect((float) $order->subtotal)->toEqual(125000.0);
    expect((float) $order->service_charge)->toEqual(12500.0);
    expect((float) $order->tax_total)->toEqual(15125.0);
    expect((float) $order->grand_total)->toEqual(152625.0);
    expect($order->status)->toBe('open');
});

it('supports adding items to an existing open order', function () {
    $order = PosOrder::create([
        'outlet_id' => $this->outlet->id,
        'property_id' => $this->property->id,
        'order_no' => 'ORD-TEST-002',
        'type' => 'dine_in',
        'status' => 'open',
    ]);

    $order = ($this->addItem)($order, $this->menu1, 1);
    expect((float) $order->fresh()->subtotal)->toEqual(50000.0);

    $order = ($this->addItem)($order, $this->menu2, 2);
    $order = $order->fresh();
    expect($order->items()->count())->toBe(2);
    expect((float) $order->subtotal)->toEqual(100000.0);
    expect((float) $order->grand_total)->toBeGreaterThan(100000.0);
    expect($order->status)->toBe('open');
});

it('settles order with payment and verifies totals and status', function () {
    $order = PosOrder::create([
        'outlet_id' => $this->outlet->id,
        'property_id' => $this->property->id,
        'order_no' => 'ORD-TEST-003',
        'type' => 'dine_in',
        'status' => 'open',
    ]);

    $order = ($this->addItem)($order, $this->menu1, 2);
    $order = ($this->addItem)($order, $this->menu2, 1);
    $order = $order->fresh();

    // Mirrors Panel\Pos\PosController::settleOrder cash path:
    // record payment capped at remaining balance, mark settled.
    $remaining = round((float) $order->grand_total - (float) $order->paid_total, 2);
    $order->payments()->create([
        'method' => 'cash',
        'amount' => min($remaining, $remaining),
        'reference_no' => 'CASH-001',
    ]);
    $order->update(['status' => 'settled', 'paid_total' => (float) $order->paid_total + $remaining]);

    $order = $order->fresh();
    expect($order->status)->toBe('settled');
    expect((float) $order->paid_total)->toEqual((float) $order->grand_total);
    expect($order->payments()->count())->toBe(1);
    expect((float) $order->payments()->sum('amount'))->toEqual((float) $order->grand_total);
});
