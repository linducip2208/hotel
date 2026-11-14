<?php

use App\Models\Inventory;
use App\Models\Property;
use App\Models\Reservation;
use App\Models\RoomType;
use App\Services\Revenue\OverbookingService;
use Carbon\Carbon;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'OB Hotel', 'slug' => 'ob-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 10, 'is_active' => true,
    ]);
    $this->roomType = RoomType::create([
        'property_id' => $this->property->id, 'code' => 'STD', 'name' => 'Standard', 'slug' => 'standard-ob',
        'max_occupancy' => 2, 'base_rate' => 500000, 'is_active' => true,
    ]);
    $this->ratePlan = \App\Models\RatePlan::create([
        'property_id' => $this->property->id, 'code' => 'BAR', 'name' => 'BAR', 'is_refundable' => true, 'is_active' => true,
    ]);
    $this->svc = app(OverbookingService::class);
});

it('computes zero safe overbooking with no history (conservative default)', function () {
    Inventory::create([
        'property_id' => $this->property->id, 'room_type_id' => $this->roomType->id,
        'date' => now()->addDays(7)->toDateString(), 'total' => 10, 'sold' => 10,
    ]);
    $safe = $this->svc->calculateSafeOverbooking($this->property, $this->roomType->id, Carbon::now()->addDays(7));
    // default no-show 5% + cancel 2%*0.5 = 6% dari 10 = 0 (floor)
    expect($safe)->toBe(0);
});

it('flags critical risk at 100% occupancy and suggests stop-sell', function () {
    $date = now()->addDays(7)->toDateString();
    Inventory::create([
        'property_id' => $this->property->id, 'room_type_id' => $this->roomType->id,
        'date' => $date, 'total' => 10, 'sold' => 10,
    ]);
    $risks = $this->svc->getOverbookingRisk($this->property, Carbon::parse($date));
    expect($risks)->toHaveCount(1)
        ->and($risks[0]['risk_level'])->toBe('critical')
        ->and($risks[0]['occupancy_pct'])->toBe(100.0);

    $actions = $this->svc->suggestMitigation($risks);
    expect($actions[0])->toContain('STOP SELL');
});

it('runs on sqlite without DAYOFWEEK (driver-portable history query)', function () {
    $guest = \App\Models\Guest::create([
        'property_id' => $this->property->id, 'first_name' => 'OB', 'email' => 'ob@x.com',
    ]);
    // histori no-show 90 hari: 1 dari 20 = 5% -> safe = floor(10 * 0.05+) >= 0, tanpa error SQL.
    foreach (range(1, 20) as $i) {
        $r = Reservation::create([
            'property_id' => $this->property->id, 'ref' => 'OB-'.$i,
            'primary_guest_id' => $guest->id, 'check_in' => now()->subDays($i)->toDateString(),
            'check_out' => now()->subDays($i - 1)->toDateString(), 'nights' => 1,
            'status' => $i === 1 ? 'no_show' : 'checked_out',
            'total_room' => 100000, 'grand_total' => 100000, 'balance' => 0, 'currency' => 'IDR',
        ]);
        $r->rooms()->create([
            'room_type_id' => $this->roomType->id, 'rate_plan_id' => $this->ratePlan->id,
            'check_in' => now()->subDays($i)->toDateString(),
            'check_out' => now()->subDays($i - 1)->toDateString(), 'subtotal' => 100000,
        ]);
    }
    Inventory::create([
        'property_id' => $this->property->id, 'room_type_id' => $this->roomType->id,
        'date' => now()->addDays(7)->toDateString(), 'total' => 10, 'sold' => 5,
    ]);
    $safe = $this->svc->calculateSafeOverbooking($this->property, $this->roomType->id, Carbon::now()->addDays(7));
    expect($safe)->toBeInt()->toBeGreaterThanOrEqual(0);
});
