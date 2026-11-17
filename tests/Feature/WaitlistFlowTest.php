<?php

use App\Models\Inventory;
use App\Models\Property;
use App\Models\Rate;
use App\Models\RatePlan;
use App\Models\RoomType;
use App\Models\WaitlistEntry;
use App\Services\Fo\ReservationService;
use App\Services\Fo\RoomSoldOutException;
use App\Services\Fo\WaitlistService;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Waitlist Flow Hotel', 'slug' => 'waitlist-flow-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 1, 'is_active' => true,
    ]);
    $this->roomType = RoomType::create([
        'property_id' => $this->property->id, 'code' => 'STD', 'name' => 'Standard', 'slug' => 'standard-waitlist-flow',
        'max_occupancy' => 2, 'base_rate' => 500000, 'is_active' => true,
    ]);
    $this->ratePlan = RatePlan::create([
        'property_id' => $this->property->id, 'code' => 'BAR', 'name' => 'BAR', 'is_refundable' => true, 'is_active' => true,
    ]);
    foreach (range(0, 6) as $d) {
        $date = now()->addDays($d)->toDateString();
        Rate::create([
            'property_id' => $this->property->id, 'room_type_id' => $this->roomType->id,
            'rate_plan_id' => $this->ratePlan->id, 'date' => $date, 'amount' => 500000, 'currency' => 'IDR',
        ]);
        Inventory::create([
            'property_id' => $this->property->id, 'room_type_id' => $this->roomType->id,
            'date' => $date, 'total' => 1,
        ]);
    }
    $this->reservations = app(ReservationService::class);
    $this->svc = app(WaitlistService::class);
    $this->payload = [
        'property_id' => $this->property->id,
        'check_in' => now()->addDay()->toDateString(),
        'check_out' => now()->addDays(2)->toDateString(),
        'rooms' => [['room_type_id' => $this->roomType->id, 'rate_plan_id' => $this->ratePlan->id, 'adults' => 1]],
        'source' => 'direct',
    ];
});

it('tamu masuk waitlist saat sold out', function () {
    $this->reservations->create($this->payload + ['primary_guest' => ['first_name' => 'A', 'email' => 'a@x.com']]);

    expect(fn () => $this->reservations->create($this->payload + ['primary_guest' => ['first_name' => 'B', 'email' => 'b@x.com']]))
        ->toThrow(RoomSoldOutException::class);

    $entry = $this->svc->add([
        'property_id' => $this->property->id,
        'first_name' => 'Budi',
        'email' => 'budi@x.com',
        'check_in' => $this->payload['check_in'],
        'check_out' => $this->payload['check_out'],
        'rooms' => 1,
        'preferred_room_type_id' => $this->roomType->id,
    ]);

    expect($entry->status)->toBe('waiting')
        ->and(WaitlistEntry::where('property_id', $this->property->id)->where('status', 'waiting')->count())->toBe(1);
});

it('kamar kosong memicu notifikasi waitlist teratas', function () {
    $this->reservations->create($this->payload + ['primary_guest' => ['first_name' => 'A', 'email' => 'a@x.com']]);

    $first = $this->svc->add([
        'property_id' => $this->property->id,
        'first_name' => 'AntreanPertama',
        'check_in' => $this->payload['check_in'],
        'check_out' => $this->payload['check_out'],
        'rooms' => 1,
        'preferred_room_type_id' => $this->roomType->id,
    ]);
    $second = $this->svc->add([
        'property_id' => $this->property->id,
        'first_name' => 'AntreanKedua',
        'check_in' => $this->payload['check_in'],
        'check_out' => $this->payload['check_out'],
        'rooms' => 1,
        'preferred_room_type_id' => $this->roomType->id,
    ]);

    // Saat sold out: tidak ada yang ter-notify.
    expect($this->svc->processNotifications($this->property->id))->toBe(0)
        ->and($first->fresh()->status)->toBe('waiting');

    // Kamar kosong (tamu checkout / pembatalan membebaskan 1 kamar).
    Inventory::where('property_id', $this->property->id)
        ->where('room_type_id', $this->roomType->id)
        ->where('date', $this->payload['check_in'])
        ->update(['sold' => 0]);

    $count = $this->svc->processNotifications($this->property->id);

    expect($count)->toBeGreaterThanOrEqual(1)
        ->and($first->fresh()->status)->toBe('notified')
        ->and($first->fresh()->notified_at)->not->toBeNull();
});

it('entri kedaluwarsa dibersihkan', function () {
    $stale = $this->svc->add([
        'property_id' => $this->property->id,
        'first_name' => 'Kadaluarsa',
        'check_in' => now()->subDays(5)->toDateString(),
        'check_out' => now()->subDays(3)->toDateString(),
        'rooms' => 1,
        'preferred_room_type_id' => $this->roomType->id,
    ]);

    $method = collect(['pruneExpired', 'cleanupExpired', 'expireStaleEntries'])
        ->first(fn ($m) => method_exists($this->svc, $m));

    expect($method)->not->toBeNull('BUG: WaitlistService belum punya metode pembersihan entri kedaluwarsa (mis. pruneExpired); entri lewat check-out menumpuk dengan status waiting.');

    $count = $this->svc->{$method}($this->property->id);

    expect($count)->toBeGreaterThanOrEqual(1)
        ->and($stale->fresh()->status)->toBe('expired');
});
