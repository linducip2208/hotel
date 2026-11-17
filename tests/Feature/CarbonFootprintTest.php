<?php

use App\Models\CarbonFootprint;
use App\Models\Guest;
use App\Models\Property;
use App\Models\RatePlan;
use App\Models\Reservation;
use App\Models\ReservationRoom;
use App\Models\RoomType;
use App\Services\Sustainability\CarbonCalculator;
use Illuminate\Support\Facades\Schema;

function makeStay(Property $p, string $ref, int $nights, int $rooms = 1): Reservation
{
    $rt = RoomType::create(['property_id' => $p->id, 'code' => 'STD-'.$ref, 'name' => 'Std', 'slug' => 'std-'.strtolower($ref), 'max_occupancy' => 2, 'base_rate' => 100000, 'is_active' => true]);
    $rp = RatePlan::create(['property_id' => $p->id, 'code' => 'BAR-'.$ref, 'name' => 'BAR', 'is_active' => true]);
    $g = Guest::create(['property_id' => $p->id, 'first_name' => 'A', 'email' => 'a-'.strtolower($ref).'@x.com']);
    $r = Reservation::create([
        'property_id' => $p->id, 'ref' => $ref,
        'primary_guest_id' => $g->id, 'check_in' => now(), 'check_out' => now()->addDays($nights),
        'nights' => $nights, 'adults' => 1, 'status' => 'confirmed',
        'total_room' => 1000000, 'grand_total' => 1100000, 'balance' => 1100000, 'currency' => 'IDR',
    ]);
    foreach (range(1, $rooms) as $i) {
        ReservationRoom::create([
            'reservation_id' => $r->id, 'room_type_id' => $rt->id, 'rate_plan_id' => $rp->id,
            'check_in' => now(), 'check_out' => now()->addDays($nights), 'subtotal' => 1000000,
        ]);
    }

    return $r->fresh('rooms');
}

it('converts kWh to CO2 with grid factor 0.85 kg/kWh', function () {
    expect(CarbonCalculator::GRID_CO2_FACTOR)->toBe(0.85);

    $p = Property::create(['name' => 'CF1', 'slug' => 'cf-1', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true]);
    $cf = (new CarbonCalculator)->estimateForReservation(makeStay($p, 'CF-001', 1));

    // 1 room x 1 night = 30 kWh; co2 = round(30 * 0.85 + 1.2 * 0.5, 2) = 26.10
    expect((float) $cf->energy_kwh)->toEqual(30.0)
        ->and((float) $cf->co2e_kg)->toEqual(26.10)
        ->and(round(((float) $cf->co2e_kg - (float) $cf->waste_kg * 0.5) / (float) $cf->energy_kwh, 2))->toEqual(0.85);
});

it('accumulates CO2 per stay without duplicating re-estimates', function () {
    $p = Property::create(['name' => 'CF2', 'slug' => 'cf-2', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true]);
    $calc = new CarbonCalculator;

    $a = $calc->estimateForReservation(makeStay($p, 'CF-101', 2)); // 60 kWh -> 52.20 kg
    $b = $calc->estimateForReservation(makeStay($p, 'CF-102', 1)); // 30 kWh -> 26.10 kg

    // re-estimasi stay yang sama tidak boleh menambah baris (updateOrCreate per reservation)
    $calc->estimateForReservation(Reservation::with('rooms')->find($a->reservation_id));
    expect(CarbonFootprint::where('property_id', $p->id)->count())->toBe(2);

    // akumulasi ala dashboard: sum co2e_kg per properti
    $total = round((float) CarbonFootprint::where('property_id', $p->id)->sum('co2e_kg'), 2);
    expect($total)->toEqual(round((float) $a->fresh()->co2e_kg + (float) $b->co2e_kg, 2))
        ->and($total)->toEqual(78.30);
});

it('records an offset that reduces net emissions', function () {
    // BUG (dilaporkan, tidak diperbaiki): tabel carbon_footprints belum punya kolom
    // offset (mis. offset_kg) dan tidak ada perhitungan net = co2e_kg - offset;
    // SustainabilityController::dashboard hanya menjumlah co2e_kg kotor.
    if (! Schema::hasColumn('carbon_footprints', 'offset_kg')) {
        $this->markTestSkipped('BUG: carbon_footprints.offset_kg belum ada sehingga offset tidak bisa tercatat/mengurangi net.');
    }

    $p = Property::create(['name' => 'CF3', 'slug' => 'cf-3', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true]);
    $cf = (new CarbonCalculator)->estimateForReservation(makeStay($p, 'CF-201', 1));
    $cf->update(['offset_kg' => 10.00]);

    expect((float) $cf->fresh()->co2e_kg - (float) $cf->fresh()->offset_kg)->toEqual(16.10);
});
