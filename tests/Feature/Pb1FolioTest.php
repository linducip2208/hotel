<?php

use App\Models\Inventory;
use App\Models\Pb1Rate;
use App\Models\Property;
use App\Models\Rate;
use App\Models\RatePlan;
use App\Models\RoomType;
use App\Services\Accounting\Pb1Calculator;
use App\Services\Fo\ReservationService;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'BD PB1 Folio', 'slug' => 'bd-pb1-folio', 'region_code' => 'ID-BD', 'total_rooms' => 10, 'is_active' => true,
    ]);
    // Tarif regional aktif yang berbeda dari default 10% agar test membuktikan
    // wiring tarif regional (bukan fallback default).
    Pb1Rate::create([
        'region_code' => 'ID-BD', 'region_name' => 'Bandung', 'rate' => 12.000,
        'is_active' => true, 'effective_from' => now()->subMonth()->toDateString(),
    ]);
    $this->roomType = RoomType::create([
        'property_id' => $this->property->id, 'code' => 'STD', 'name' => 'Standard', 'slug' => 'standard',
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
            'date' => $date, 'total' => 5,
        ]);
    }
});

it('posts PB1 folio line matching the Pb1Calculator oracle', function () {
    $svc = app(ReservationService::class);
    $calc = app(Pb1Calculator::class);

    $r = $svc->create([
        'property_id' => $this->property->id,
        'check_in' => now()->addDay()->toDateString(),
        'check_out' => now()->addDays(3)->toDateString(),
        'rooms' => [['room_type_id' => $this->roomType->id, 'rate_plan_id' => $this->ratePlan->id, 'adults' => 2]],
        'primary_guest' => ['first_name' => 'PB1', 'email' => 'pb1@example.com'],
        'source' => 'direct',
    ]);

    // Oracle: tarif regional aktif ID-BD (12%), bukan default 10%.
    expect($calc->rate($r->property))->toBe(12.0);

    // Taxable base mengikuti rumus ReservationService:
    // (total_room - discount) + total_addons + service_charge.
    $taxableBase = (float) $r->total_room - (float) $r->discount_amount
        + (float) $r->total_addons + (float) $r->service_charge;
    $expected = $calc->calculate($r->property, $taxableBase);

    $folio = $r->folios()->first();
    expect($folio)->not->toBeNull();

    $pb1Line = $folio->charges()->where('category', 'pb1')->where('is_void', false)->first();
    expect($pb1Line)->not->toBeNull('folio harus memuat baris PB1');
    expect($pb1Line->tax_code)->toBe('PB1');
    expect((float) $pb1Line->amount)->toEqual($expected);
    expect((float) $r->tax_total)->toEqual($expected);

    // Konsistensi: folio total = room + service + PB1 = reservation grand_total.
    expect((float) $folio->fresh()->total_charges)->toEqual((float) $r->grand_total);
});
