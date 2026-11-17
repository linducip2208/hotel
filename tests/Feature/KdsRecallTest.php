<?php

/*
 * KdsRecallTest — KDS recall / re-fire lifecycle via HTTP.
 *
 * Sources read:
 *  - App\Http\Controllers\Panel\Pos\KdsController::startPreparing
 *  - App\Http\Controllers\Panel\Pos\KdsController::markReady
 *  - App\Http\Controllers\Panel\Pos\KdsController::recall
 *  - tests/Feature/KdsFlowTest.php (setup pattern: property/outlet/category/menu)
 *  - tests/Feature/ChannelConflictTest.php (HTTP pattern: app()->instance
 *    'current_property' + actingAs(user with property_id) + route('panel...'))
 */

use App\Models\PosCategory;
use App\Models\PosMenuItem;
use App\Models\PosOrder;
use App\Models\PosOrderItem;
use App\Models\PosOutlet;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'KDS Recall Hotel', 'slug' => 'kds-recall-hotel-'.uniqid(),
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
    $this->user = User::create([
        'name' => 'KDS Recall', 'email' => 'kds-recall-'.uniqid().'@x.com',
        'password' => bcrypt('password-password'), 'property_id' => $this->property->id,
    ]);
    app()->instance('current_property', $this->property);
    $this->actingAs($this->user);
});

function recallMakeOrder($test, string $orderNo, string $status = 'open'): PosOrder
{
    $order = PosOrder::create([
        'outlet_id' => $test->outlet->id,
        'property_id' => $test->property->id,
        'order_no' => $orderNo,
        'type' => 'dine_in',
        'status' => $status,
    ]);
    PosOrderItem::create([
        'order_id' => $order->id,
        'menu_item_id' => $test->menu1->id,
        'name' => $test->menu1->name,
        'unit_price' => $test->menu1->price,
        'qty' => 1,
        'subtotal' => (float) $test->menu1->price,
    ]);

    return $order->fresh();
}

it('marks only non-void items sent to kitchen on startPreparing via HTTP', function () {
    $order = recallMakeOrder($this, 'ORD-RECALL-001');
    $voidItem = PosOrderItem::create([
        'order_id' => $order->id,
        'menu_item_id' => $this->menu2->id,
        'name' => $this->menu2->name,
        'unit_price' => $this->menu2->price,
        'qty' => 1,
        'subtotal' => (float) $this->menu2->price,
        'is_void' => true,
        'void_reason' => 'Salah pesan',
    ]);

    $this->postJson(route('panel.pos.kds.prepare', $order->id))
        ->assertOk()
        ->assertJsonPath('ok', true);

    $order = $order->fresh();
    expect($order->status)->toBe('preparing');

    $normalItem = $order->items()->where('is_void', false)->first();
    expect((bool) $normalItem->sent_to_kitchen)->toBeTrue();
    expect($normalItem->sent_at)->not->toBeNull();

    // Item void wajib dikecualikan — tetap belum terkirim ke dapur.
    $voidItem = $voidItem->fresh();
    expect((bool) $voidItem->sent_to_kitchen)->toBeFalse();
    expect($voidItem->sent_at)->toBeNull();
});

it('recalls a served order back to preparing via HTTP', function () {
    $order = recallMakeOrder($this, 'ORD-RECALL-002', 'served');

    $this->postJson(route('panel.pos.kds.recall', $order->id))
        ->assertOk()
        ->assertJsonPath('ok', true);

    expect($order->fresh()->status)->toBe('preparing');
});

it('rejects recall on a settled order with 422 via HTTP', function () {
    $order = recallMakeOrder($this, 'ORD-RECALL-003', 'settled');

    $this->postJson(route('panel.pos.kds.recall', $order->id))
        ->assertStatus(422);

    expect($order->fresh()->status)->toBe('settled');
});

it('rejects markReady on a settled order with 422 via HTTP', function () {
    $order = recallMakeOrder($this, 'ORD-RECALL-004', 'settled');

    $this->postJson(route('panel.pos.kds.ready', $order->id))
        ->assertStatus(422);

    expect($order->fresh()->status)->toBe('settled');
});
