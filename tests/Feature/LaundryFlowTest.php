<?php

use App\Models\Folio;
use App\Models\Guest;
use App\Models\LinenCategory;
use App\Models\PosLaundryOrder;
use App\Models\Property;
use App\Models\RatePlan;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\RoomType;
use App\Services\Fo\FolioService;
use App\Services\Hk\LinenService;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Laundry Flow Hotel', 'slug' => 'laundry-flow-hotel',
        'region_code' => 'ID-JK', 'total_rooms' => 10, 'is_active' => true,
    ]);
    $this->roomType = RoomType::create([
        'property_id' => $this->property->id, 'code' => 'DLX', 'name' => 'Deluxe',
        'slug' => 'deluxe', 'base_rate' => 500000, 'is_active' => true,
    ]);
    $this->room = Room::create([
        'property_id' => $this->property->id, 'room_type_id' => $this->roomType->id,
        'number' => '101', 'is_active' => true,
    ]);
    $this->guest = Guest::create([
        'property_id' => $this->property->id,
        'first_name' => 'Budi', 'last_name' => 'Santoso', 'id_number' => 'laundry-flow-1',
    ]);
    $this->ratePlan = RatePlan::create([
        'property_id' => $this->property->id, 'code' => 'BAR', 'name' => 'Best Available',
    ]);
    $this->reservation = Reservation::create([
        'property_id' => $this->property->id, 'ref' => 'LDRY-FLOW-001',
        'primary_guest_id' => $this->guest->id,
        'check_in' => now()->toDateString(), 'check_out' => now()->addDay()->toDateString(),
        'nights' => 1, 'status' => 'checked_in',
    ]);
    $this->reservation->rooms()->create([
        'room_type_id' => $this->roomType->id, 'rate_plan_id' => $this->ratePlan->id,
        'room_id' => $this->room->id,
        'check_in' => now()->toDateString(), 'check_out' => now()->addDay()->toDateString(),
        'subtotal' => 500000,
    ]);
    $this->folio = Folio::create([
        'property_id' => $this->property->id, 'reservation_id' => $this->reservation->id,
        'guest_id' => $this->guest->id, 'folio_no' => 'F-LDRY-001',
        'type' => 'guest', 'status' => 'open', 'currency' => 'IDR',
    ]);

    // Mirrors Panel\Pos\LaundryController::store pricing logic.
    $this->priceItems = function (array $lines) {
        $priceMap = [];
        foreach (PosLaundryOrder::laundryItems() as $li) {
            $priceMap[$li['key']] = $li;
        }
        $items = [];
        $total = 0;
        foreach ($lines as [$key, $service, $qty]) {
            $unit = $priceMap[$key][$service] ?? 0;
            $items[] = [
                'item' => $key, 'name' => $priceMap[$key]['name'] ?? $key,
                'service' => $service, 'qty' => $qty,
                'unit_price' => $unit, 'line_total' => $unit * $qty,
            ];
            $total += $unit * $qty;
        }

        return [$items, $total];
    };

    $this->makeOrder = function (array $lines = [['shirt', 'wash', 2], ['pants', 'iron', 1]]) {
        [$items, $total] = ($this->priceItems)($lines);

        return PosLaundryOrder::create([
            'property_id' => $this->property->id, 'guest_id' => $this->guest->id,
            'room_id' => $this->room->id,
            'order_number' => 'LDRY-'.uniqid().'-'.random_int(100, 999),
            'status' => 'received', 'items' => $items, 'total_amount' => $total,
        ]);
    };
});

it('creates a guest laundry order with priced items', function () {
    $order = ($this->makeOrder)()->fresh();

    // shirt wash 8000 x2 + pants iron 6000 x1 = 22000
    expect($order->status)->toBe('received')
        ->and($order->payment_status)->toBe('unpaid')
        ->and((float) $order->total_amount)->toEqual(22000.0)
        ->and(count($order->items))->toBe(2)
        ->and($order->items[0]['line_total'])->toEqual(16000)
        ->and($order->guest_id)->toBe($this->guest->id)
        ->and($order->room_id)->toBe($this->room->id);
});

it('supports adding an item to an existing order', function () {
    $order = ($this->makeOrder)();
    [$items, $total] = ($this->priceItems)([
        ['shirt', 'wash', 2], ['pants', 'iron', 1], ['dress', 'dry_clean', 1],
    ]);
    $order->update(['items' => $items, 'total_amount' => $total]);

    // 22000 + dress dry_clean 22000 = 44000
    expect(count($order->fresh()->items))->toBe(3)
        ->and((float) $order->fresh()->total_amount)->toEqual(44000.0);
});

it('walks the status workflow received to delivered', function () {
    $order = ($this->makeOrder)();

    foreach (['washing', 'ready', 'delivered'] as $status) {
        $order->update(['status' => $status]);
        expect($order->fresh()->status)->toBe($status);
    }

    expect($order->fresh()->status)->toBe('delivered');
});

it('charges a delivered order to the guest open folio', function () {
    $order = ($this->makeOrder)();

    // Mirrors Panel\Pos\LaundryController::markDelivered folio lookup.
    $folio = Folio::where('property_id', $this->property->id)
        ->where('status', 'open')
        ->whereHas('reservation', fn ($q) => $q
            ->where('primary_guest_id', $order->guest_id)
            ->where('status', 'checked_in'))
        ->first();
    expect($folio)->not->toBeNull();

    $charge = app(FolioService::class)->postCharge($folio, [
        'description' => 'Laundry '.$order->order_number,
        'category' => 'laundry',
        'amount' => $order->total_amount,
        'tax_code' => 'PPN_OUT',
        'is_taxable' => true,
        'source_type' => 'pos_laundry',
        'source_ref' => (string) $order->id,
    ]);
    $order->update(['status' => 'delivered', 'payment_status' => 'charged_to_room']);

    $expectedTax = app(\App\Services\Accounting\PpnCalculator::class)->calculate(22000);
    expect($charge->category)->toBe('laundry')
        ->and($charge->source_type)->toBe('pos_laundry')
        ->and((float) $charge->tax_amount)->toEqual((float) $expectedTax)
        ->and((float) $folio->fresh()->total_charges)->toEqual(22000 + (float) $expectedTax)
        ->and($order->fresh()->payment_status)->toBe('charged_to_room');
});

it('leaves the order unpaid when the guest has no open folio', function () {
    $this->folio->update(['status' => 'closed']);

    $order = ($this->makeOrder)();

    $folio = Folio::where('property_id', $this->property->id)
        ->where('status', 'open')
        ->whereHas('reservation', fn ($q) => $q
            ->where('primary_guest_id', $order->guest_id)
            ->where('status', 'checked_in'))
        ->first();

    expect($folio)->toBeNull()
        ->and($order->fresh()->payment_status)->toBe('unpaid');
    expect(Folio::find($this->folio->id)->charges()->count())->toBe(0);
});

it('moves linen stock on laundry inventory transactions', function () {
    $svc = app(LinenService::class);
    $category = LinenCategory::create([
        'property_id' => $this->property->id, 'name' => 'Bed Sheet',
        'type' => 'bed', 'par_level' => 100, 'current_stock' => 50,
    ]);

    $svc->recordTransaction([
        'linen_category_id' => $category->id, 'transaction_type' => 'issue', 'quantity' => 10,
    ]);
    expect((int) $category->fresh()->current_stock)->toBe(40);

    $svc->recordTransaction([
        'linen_category_id' => $category->id, 'transaction_type' => 'return', 'quantity' => 4,
    ]);
    expect((int) $category->fresh()->current_stock)->toBe(44);

    $svc->recordTransaction([
        'linen_category_id' => $category->id, 'transaction_type' => 'wash', 'quantity' => 10,
    ]);
    expect((int) $category->fresh()->current_stock)->toBe(44);

    $svc->recordTransaction([
        'linen_category_id' => $category->id, 'transaction_type' => 'discard', 'quantity' => 4,
    ]);
    expect((int) $category->fresh()->current_stock)->toBe(40)
        ->and((int) $category->fresh()->damaged_count)->toBe(4);
});
