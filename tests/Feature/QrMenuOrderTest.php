<?php

use App\Models\PosCategory;
use App\Models\PosMenuItem;
use App\Models\PosOrder;
use App\Models\PosOutlet;
use App\Models\PosTable;
use App\Models\Property;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'QR Menu Test Hotel', 'slug' => 'qr-menu-test-hotel',
        'region_code' => 'ID-JK', 'total_rooms' => 10, 'is_active' => true,
    ]);
    $this->outlet = PosOutlet::create([
        'property_id' => $this->property->id,
        'name' => 'Main Restaurant', 'code' => 'RST',
        'type' => 'restaurant', 'is_active' => true,
    ]);
    $this->table = PosTable::create([
        'outlet_id' => $this->outlet->id,
        'label' => 'T1', 'seats' => 2, 'status' => 'available', 'is_active' => true,
    ]);
    $this->category = PosCategory::create([
        'outlet_id' => $this->outlet->id, 'name' => 'Mains', 'display_order' => 0,
    ]);
    $this->menuActive = PosMenuItem::create([
        'outlet_id' => $this->outlet->id, 'category_id' => $this->category->id,
        'code' => 'NASI-GORENG', 'name' => 'Nasi Goreng QR',
        'price' => 50000, 'is_taxable' => true, 'is_available' => true, 'is_active' => true,
    ]);
    $this->menuInactive = PosMenuItem::create([
        'outlet_id' => $this->outlet->id, 'category_id' => $this->category->id,
        'code' => 'SOTO-OFF', 'name' => 'Soto Nonaktif QR',
        'price' => 40000, 'is_taxable' => true, 'is_available' => true, 'is_active' => false,
    ]);
});

it('shows only active menu items via QR', function () {
    $response = $this->get(route('qr-menu', [$this->outlet->id, $this->table->id]));

    $response->assertOk();
    $response->assertSee($this->menuActive->name);
    $response->assertDontSee($this->menuInactive->name);
});

it('creates guest order from table with initial status', function () {
    $response = $this->postJson(route('qr-menu.order'), [
        'outlet_id' => $this->outlet->id,
        'table_id' => $this->table->id,
        'items' => [
            ['menu_id' => $this->menuActive->id, 'qty' => 2],
        ],
    ]);

    $response->assertOk();
    $response->assertJsonPath('ok', true);

    $order = PosOrder::where('order_no', $response->json('order_no'))->firstOrFail();

    expect($order->table_id)->toBe($this->table->id);
    expect($order->outlet_id)->toBe($this->outlet->id);
    expect($order->status)->toBe('open');
    expect($order->items()->count())->toBe(1);
    expect((float) $order->grand_total)->toBeGreaterThan(0);
});

it('places new order into KDS initial status bucket', function () {
    $response = $this->postJson(route('qr-menu.order'), [
        'outlet_id' => $this->outlet->id,
        'table_id' => $this->table->id,
        'items' => [
            ['menu_id' => $this->menuActive->id, 'qty' => 1],
        ],
    ]);

    $response->assertOk();
    $order = PosOrder::where('order_no', $response->json('order_no'))->firstOrFail();

    // Mirrors Panel\Pos\KdsController::orders active filter.
    expect($order->status)->toBeIn(['open', 'sent', 'preparing']);

    $kdsVisible = PosOrder::where('property_id', $this->property->id)
        ->whereIn('status', ['open', 'sent', 'preparing'])
        ->whereKey($order->id)
        ->exists();

    expect($kdsVisible)->toBeTrue();
});

it('rejects inactive menu items', function () {
    $response = $this->postJson(route('qr-menu.order'), [
        'outlet_id' => $this->outlet->id,
        'table_id' => $this->table->id,
        'items' => [
            ['menu_id' => $this->menuInactive->id, 'qty' => 1],
        ],
    ]);

    $response->assertNotFound();
    expect(PosOrder::count())->toBe(0);
});
