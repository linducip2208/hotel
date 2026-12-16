<?php

use App\Models\Allotment;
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
        'name' => 'TA Hotel', 'slug' => 'ta-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 10, 'is_active' => true,
    ]);
    $this->roomType = RoomType::create([
        'property_id' => $this->property->id, 'code' => 'STD', 'name' => 'Standard', 'slug' => 'standard',
        'max_occupancy' => 2, 'base_rate' => 500000, 'is_active' => true,
    ]);
    $this->ratePlan = RatePlan::create([
        'property_id' => $this->property->id, 'code' => 'BAR', 'name' => 'BAR', 'is_refundable' => true, 'is_active' => true,
    ]);
    foreach (range(0, 30) as $d) {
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
    $this->svc = app(ReservationService::class);
});

function taReservation(ReservationService $svc, Property $property, RoomType $roomType, RatePlan $ratePlan, ?TravelAgent $agent, int $fromDay, int $toDay): Reservation
{
    return $svc->create([
        'property_id' => $property->id,
        'check_in' => now()->addDays($fromDay)->toDateString(),
        'check_out' => now()->addDays($toDay)->toDateString(),
        'rooms' => [['room_type_id' => $roomType->id, 'rate_plan_id' => $ratePlan->id, 'adults' => 2]],
        'primary_guest' => ['first_name' => 'TA Guest', 'email' => 'ta-'.uniqid().'@example.com'],
        'source' => $agent ? 'travel_agent' : 'direct',
        'travel_agent_id' => $agent?->id,
    ]);
}

// Kontrak komisi: komisi = total_room (room revenue, di luar pajak/service)
// dikali default_commission_pct agen saat reservasi dibuat.
function taExpectedCommission(TravelAgent $agent, Reservation $reservation): float
{
    return round((float) $reservation->total_room * (float) $agent->default_commission_pct / 100, 2);
}

// Agregasi produksi per agen (mirror CorporateAccountService::performanceReport):
// hanya reservasi aktif (cancelled/no_show dikecualikan).
function taProduction(TravelAgent $agent): array
{
    $rows = $agent->reservations()->whereNotIn('status', ['cancelled', 'no_show'])->get();
    $revenue = (float) $rows->sum('total_room');
    $nights = (int) $rows->sum(fn ($r) => $r->check_in->diffInDays($r->check_out));

    return [
        'total_bookings' => $rows->count(),
        'total_nights' => $nights,
        'total_revenue' => $revenue,
        'total_commission' => round($revenue * (float) $agent->default_commission_pct / 100, 2),
    ];
}

it('creates travel agent with commission pct', function () {
    $agent = TravelAgent::create([
        'property_id' => $this->property->id, 'name' => 'Mulia Tours',
        'iata_code' => '1234567', 'default_commission_pct' => 10, 'credit_limit' => 5000000,
    ]);

    expect((float) $agent->default_commission_pct)->toBe(10.0)
        ->and($agent->fresh()->is_active)->toBeTrue()
        ->and((float) $agent->fresh()->credit_limit)->toBe(5000000.0);
});

it('computes correct commission for reservation via agent', function () {
    $agent = TravelAgent::create([
        'property_id' => $this->property->id, 'name' => 'Mulia Tours', 'default_commission_pct' => 10,
    ]);

    $r = taReservation($this->svc, $this->property, $this->roomType, $this->ratePlan, $agent, 1, 3);

    expect($r->travel_agent_id)->toBe($agent->id)
        ->and($r->travelAgent->id)->toBe($agent->id)
        ->and((float) $r->total_room)->toBe(1000000.0)
        ->and(taExpectedCommission($agent->fresh(), $r))->toBe(100000.0);
});

it('applies each agent own pct to its reservations', function () {
    $a = TravelAgent::create(['property_id' => $this->property->id, 'name' => 'A Tours', 'default_commission_pct' => 10]);
    $b = TravelAgent::create(['property_id' => $this->property->id, 'name' => 'B Travel', 'default_commission_pct' => 5]);

    $ra = taReservation($this->svc, $this->property, $this->roomType, $this->ratePlan, $a, 1, 3);
    $rb = taReservation($this->svc, $this->property, $this->roomType, $this->ratePlan, $b, 5, 6);

    expect(taExpectedCommission($a, $ra))->toBe(100000.0)
        ->and(taExpectedCommission($b, $rb))->toBe(25000.0);
});

it('aggregates production per agent excluding cancelled', function () {
    $a = TravelAgent::create(['property_id' => $this->property->id, 'name' => 'A Tours', 'default_commission_pct' => 10]);
    $b = TravelAgent::create(['property_id' => $this->property->id, 'name' => 'B Travel', 'default_commission_pct' => 5]);

    taReservation($this->svc, $this->property, $this->roomType, $this->ratePlan, $a, 1, 3); // 2n = 1.000.000
    taReservation($this->svc, $this->property, $this->roomType, $this->ratePlan, $a, 5, 6); // 1n = 500.000
    $cancelled = taReservation($this->svc, $this->property, $this->roomType, $this->ratePlan, $a, 8, 10);
    taReservation($this->svc, $this->property, $this->roomType, $this->ratePlan, $b, 12, 13); // 1n = 500.000
    taReservation($this->svc, $this->property, $this->roomType, $this->ratePlan, null, 15, 16); // direct
    $this->svc->cancel($cancelled, 'Tamu membatalkan', 0);

    $pa = taProduction($a->fresh());
    expect($pa['total_bookings'])->toBe(2)
        ->and($pa['total_nights'])->toBe(3)
        ->and($pa['total_revenue'])->toBe(1500000.0)
        ->and($pa['total_commission'])->toBe(150000.0);

    $pb = taProduction($b->fresh());
    expect($pb['total_bookings'])->toBe(1)
        ->and($pb['total_revenue'])->toBe(500000.0)
        ->and($pb['total_commission'])->toBe(25000.0);
});

it('links allotment pickup to agent production scope', function () {
    $agent = TravelAgent::create(['property_id' => $this->property->id, 'name' => 'Mulia Tours', 'default_commission_pct' => 10]);
    Allotment::create([
        'property_id' => $this->property->id, 'travel_agent_id' => $agent->id,
        'room_type_id' => $this->roomType->id, 'from_date' => now()->addDay()->toDateString(),
        'to_date' => now()->addDays(7)->toDateString(), 'rooms_blocked' => 10, 'rooms_picked_up' => 3,
    ]);

    $agent = $agent->fresh()->loadCount(['reservations', 'allotments']);

    expect($agent->allotments_count)->toBe(1)
        ->and($agent->allotments->first()->remaining)->toBe(7);
});

it('menyimpan snapshot komisi dan tidak berubah saat persentase agen diubah', function () {
    $agent = TravelAgent::create([
        'property_id' => $this->property->id, 'name' => 'Snapshot Tours', 'default_commission_pct' => 10,
    ]);

    $first = taReservation($this->svc, $this->property, $this->roomType, $this->ratePlan, $agent, 1, 3);

    expect((float) $first->commission_pct)->toBe(10.0)
        ->and((float) $first->commission_amount)->toBe(100000.0);

    // Ubah persentase agen setelah booking pertama dibuat.
    $agent->update(['default_commission_pct' => 20]);
    $svc = app(TravelAgentService::class);
    $report = $svc->productionReport($this->property, now()->toDateString(), now()->addDays(30)->toDateString());

    expect($svc->commissionFor($first->fresh()))->toBe(100000.0)
        ->and($report[0]['commission'])->toBe(100000.0);

    // Booking baru memakai persentase baru.
    $second = taReservation($this->svc, $this->property, $this->roomType, $this->ratePlan, $agent->fresh(), 5, 6);

    expect((float) $second->commission_pct)->toBe(20.0)
        ->and((float) $second->commission_amount)->toBe(100000.0);

    $report = $svc->productionReport($this->property, now()->toDateString(), now()->addDays(30)->toDateString());

    expect($report[0]['bookings'])->toBe(2)
        ->and($report[0]['revenue'])->toBe(1500000.0)
        ->and($report[0]['commission'])->toBe(200000.0);
});
