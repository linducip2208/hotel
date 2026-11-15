<?php

use App\Models\CancellationPolicy;
use App\Models\GdsBooking;
use App\Models\Guest;
use App\Models\Property;
use App\Models\RatePlan;
use App\Models\Reservation;
use App\Models\RoomType;
use App\Services\Fo\ReservationService;

beforeEach(function () {
    $this->property = Property::create(['name' => 'CX', 'slug' => 'cx-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true]);
    $rt = RoomType::create(['property_id' => $this->property->id, 'code' => 'STD', 'name' => 'STD', 'slug' => 'std-cx', 'base_rate' => 500000, 'max_occupancy' => 2, 'is_active' => true]);
    $this->plan = RatePlan::create(['property_id' => $this->property->id, 'code' => 'BAR', 'name' => 'BAR', 'is_refundable' => true, 'is_active' => true]);
    $guest = Guest::create(['property_id' => $this->property->id, 'first_name' => 'C', 'email' => 'c@x.com']);
    $this->mkRes = function (string $checkIn, float $total) use ($guest, $rt) {
        $r = Reservation::create([
            'property_id' => $this->property->id, 'ref' => 'CX-' . uniqid(), 'primary_guest_id' => $guest->id,
            'check_in' => $checkIn, 'check_out' => now()->addDays(30)->toDateString(),
            'nights' => 1, 'status' => 'confirmed', 'total_room' => $total, 'grand_total' => $total, 'balance' => $total, 'currency' => 'IDR',
        ]);
        $r->rooms()->create(['room_type_id' => $rt->id, 'rate_plan_id' => $this->plan->id, 'check_in' => $checkIn, 'check_out' => now()->addDays(30)->toDateString(), 'subtotal' => $total]);

        return $r;
    };
    CancellationPolicy::create([
        'property_id' => $this->property->id, 'name' => 'Default', 'code' => 'DEF',
        'is_default' => true, 'is_active' => true,
        'rules' => [
            ['days_before' => 7, 'penalty_pct' => 100],
            ['days_before' => 3, 'penalty_pct' => 50],
            ['days_before' => 0, 'penalty_pct' => 10],
        ],
    ]);
    $this->svc = app(ReservationService::class);
});

it('computes tiered cancellation penalties by days remaining', function () {
    // 10 hari lagi → tier 7 hari → 100%
    $far = ($this->mkRes)(now()->addDays(10)->toDateString(), 1000000);
    expect($this->svc->computeCancellationPenalty($far))->toBe(1000000.0);

    // 5 hari lagi → tier 3 hari → 50%
    $mid = ($this->mkRes)(now()->addDays(5)->toDateString(), 1000000);
    expect($this->svc->computeCancellationPenalty($mid))->toBe(500000.0);

    // besok → tier 0 hari → 10%
    $near = ($this->mkRes)(now()->addDay()->toDateString(), 1000000);
    expect($this->svc->computeCancellationPenalty($near))->toBe(100000.0);
});

it('returns zero penalty without any policy', function () {
    CancellationPolicy::query()->delete();
    $r = ($this->mkRes)(now()->addDays(10)->toDateString(), 1000000);
    expect($this->svc->computeCancellationPenalty($r))->toBe(0.0);
});

it('rejects duplicate GDS ingest by gds+locator unique key', function () {
    GdsBooking::create(['property_id' => $this->property->id, 'gds' => 'sabre', 'booking_locator' => 'ABC123', 'payload' => ['pax' => 'John']]);

    // Ingest kedua dengan locator sama wajib ditolak di level DB.
    try {
        GdsBooking::create(['property_id' => $this->property->id, 'gds' => 'sabre', 'booking_locator' => 'ABC123', 'payload' => ['pax' => 'John']]);
        $duplicated = true;
    } catch (\Illuminate\Database\QueryException) {
        $duplicated = false;
    }
    expect($duplicated)->toBeFalse();
    expect(GdsBooking::where('gds', 'sabre')->where('booking_locator', 'ABC123')->count())->toBe(1);

    // GDS berbeda dengan locator sama tetap boleh.
    GdsBooking::create(['property_id' => $this->property->id, 'gds' => 'amadeus', 'booking_locator' => 'ABC123', 'payload' => []]);
    expect(GdsBooking::where('booking_locator', 'ABC123')->count())->toBe(2);
});
