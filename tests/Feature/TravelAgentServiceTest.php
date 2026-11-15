<?php

use App\Models\Inventory;
use App\Models\Property;
use App\Models\Rate;
use App\Models\RatePlan;
use App\Models\Reservation;
use App\Models\RoomType;
use App\Models\TravelAgent;
use App\Services\Fo\ReservationService;
use App\Services\Sales\TravelAgentService;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'TA Service Hotel', 'slug' => 'ta-service-hotel',
        'region_code' => 'ID-JK', 'total_rooms' => 10, 'is_active' => true,
    ]);
    $this->roomType = RoomType::create([
        'property_id' => $this->property->id, 'code' => 'STD', 'name' => 'Standard', 'slug' => 'standard-tasvc',
        'max_occupancy' => 2, 'base_rate' => 500000, 'is_active' => true,
    ]);
    $this->ratePlan = RatePlan::create([
        'property_id' => $this->property->id, 'code' => 'BAR', 'name' => 'BAR', 'is_refundable' => true, 'is_active' => true,
    ]);
    foreach (range(0, 40) as $d) {
        $date = now()->addDays($d)->toDateString();
        Rate::create([
            'property_id' => $this->property->id, 'room_type_id' => $this->roomType->id,
            'rate_plan_id' => $this->ratePlan->id, 'date' => $date, 'amount' => 500000, 'currency' => 'IDR',
        ]);
        Inventory::create([
            'property_id' => $this->property->id, 'room_type_id' => $this->roomType->id,
            'date' => $date, 'total' => 5,
        ]);
    }
    $this->fo = app(ReservationService::class);
    $this->svc = app(TravelAgentService::class);
});

function tasvcReservation(ReservationService $fo, Property $property, RoomType $roomType, RatePlan $ratePlan, ?TravelAgent $agent, int $fromDay, int $toDay): Reservation
{
    return $fo->create([
        'property_id' => $property->id,
        'check_in' => now()->addDays($fromDay)->toDateString(),
        'check_out' => now()->addDays($toDay)->toDateString(),
        'rooms' => [['room_type_id' => $roomType->id, 'rate_plan_id' => $ratePlan->id, 'adults' => 2]],
        'primary_guest' => ['first_name' => 'TA Svc', 'email' => 'tasvc-'.uniqid().'@example.com'],
        'source' => $agent ? 'travel_agent' : 'direct',
        'travel_agent_id' => $agent?->id,
    ]);
}

it('computes commissionFor as total_room x agent pct', function () {
    $agent = TravelAgent::create([
        'property_id' => $this->property->id, 'name' => 'Mulia Tours', 'default_commission_pct' => 10,
    ]);

    $r = tasvcReservation($this->fo, $this->property, $this->roomType, $this->ratePlan, $agent, 1, 3);

    expect((float) $r->total_room)->toBe(1000000.0)
        ->and($this->svc->commissionFor($r))->toBe(100000.0);
});

it('returns zero commission without agent or zero pct', function () {
    $direct = tasvcReservation($this->fo, $this->property, $this->roomType, $this->ratePlan, null, 1, 2);

    expect($this->svc->commissionFor($direct))->toBe(0.0);

    $zero = TravelAgent::create([
        'property_id' => $this->property->id, 'name' => 'Zero Tours', 'default_commission_pct' => 0,
    ]);
    $r = tasvcReservation($this->fo, $this->property, $this->roomType, $this->ratePlan, $zero, 3, 4);

    expect($this->svc->commissionFor($r))->toBe(0.0);
});

it('aggregates productionReport per agent excluding cancelled and no_show', function () {
    $a = TravelAgent::create(['property_id' => $this->property->id, 'name' => 'A Tours', 'default_commission_pct' => 10]);
    $b = TravelAgent::create(['property_id' => $this->property->id, 'name' => 'B Travel', 'default_commission_pct' => 5]);

    tasvcReservation($this->fo, $this->property, $this->roomType, $this->ratePlan, $a, 1, 3); // 2n = 1.000.000
    tasvcReservation($this->fo, $this->property, $this->roomType, $this->ratePlan, $a, 5, 6); // 1n = 500.000
    $cancelled = tasvcReservation($this->fo, $this->property, $this->roomType, $this->ratePlan, $a, 8, 10);
    $noShow = tasvcReservation($this->fo, $this->property, $this->roomType, $this->ratePlan, $a, 9, 10);
    tasvcReservation($this->fo, $this->property, $this->roomType, $this->ratePlan, $b, 12, 13); // 1n = 500.000
    tasvcReservation($this->fo, $this->property, $this->roomType, $this->ratePlan, null, 15, 16); // direct, bukan agen

    $this->fo->cancel($cancelled, 'Tamu membatalkan', 0);
    $noShow->update(['status' => 'no_show']);

    $from = now()->toDateString();
    $to = now()->addDays(30)->toDateString();
    $report = $this->svc->productionReport($this->property, $from, $to);
    $byName = collect($report)->keyBy('agent_name');

    expect($byName['A Tours']['bookings'])->toBe(2)
        ->and($byName['A Tours']['nights'])->toBe(3)
        ->and((float) $byName['A Tours']['revenue'])->toBe(1500000.0)
        ->and((float) $byName['A Tours']['commission'])->toBe(150000.0)
        ->and($byName['B Travel']['bookings'])->toBe(1)
        ->and((float) $byName['B Travel']['revenue'])->toBe(500000.0)
        ->and((float) $byName['B Travel']['commission'])->toBe(25000.0);
});

it('filters productionReport by check_in date range', function () {
    $a = TravelAgent::create(['property_id' => $this->property->id, 'name' => 'A Tours', 'default_commission_pct' => 10]);

    tasvcReservation($this->fo, $this->property, $this->roomType, $this->ratePlan, $a, 1, 2); // dalam range
    tasvcReservation($this->fo, $this->property, $this->roomType, $this->ratePlan, $a, 25, 26); // luar range

    $report = $this->svc->productionReport(
        $this->property,
        now()->toDateString(),
        now()->addDays(10)->toDateString()
    );
    $row = collect($report)->firstWhere('agent_name', 'A Tours');

    expect($row['bookings'])->toBe(1)
        ->and($row['nights'])->toBe(1)
        ->and((float) $row['revenue'])->toBe(500000.0)
        ->and((float) $row['commission'])->toBe(50000.0);
});
