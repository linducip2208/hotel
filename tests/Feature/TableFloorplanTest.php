<?php

use App\Models\PosOutlet;
use App\Models\Property;
use App\Models\RestaurantTable;
use App\Services\Pos\TableReservationService;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Resto Floorplan', 'slug' => 'resto-floorplan',
        'region_code' => 'ID-JK', 'total_rooms' => 10, 'is_active' => true,
    ]);
    $this->outletA = PosOutlet::create([
        'property_id' => $this->property->id,
        'name' => 'Main Resto', 'code' => 'MAIN',
    ]);
    $this->outletB = PosOutlet::create([
        'property_id' => $this->property->id,
        'name' => 'Rooftop Bar', 'code' => 'ROOF',
    ]);
    $this->date = now()->addDays(3)->toDateString();
    $this->svc = app(TableReservationService::class);
});

function makeFloorTable($propertyId, $outletId, $number, $section)
{
    return RestaurantTable::create([
        'property_id' => $propertyId,
        'outlet_id' => $outletId,
        'table_number' => $number,
        'section' => $section,
        'capacity' => 4,
        'is_active' => true,
    ]);
}

it('mengelompokkan peta lantai per section', function () {
    makeFloorTable($this->property->id, $this->outletA->id, 'A-01', 'Indoor');
    makeFloorTable($this->property->id, $this->outletA->id, 'A-02', 'Indoor');
    makeFloorTable($this->property->id, $this->outletA->id, 'B-01', 'Terrace');

    $plan = $this->svc->getFloorPlan($this->property, $this->date);

    expect($plan)->toHaveCount(3);

    $grouped = collect($plan)->groupBy(fn ($entry) => $entry['table']->section);

    expect($grouped->keys()->sort()->values()->all())->toBe(['Indoor', 'Terrace'])
        ->and($grouped['Indoor'])->toHaveCount(2)
        ->and($grouped['Terrace'])->toHaveCount(1);
});

it('menandai meja dengan reservasi confirmed sebagai reserved', function () {
    $table = makeFloorTable($this->property->id, $this->outletA->id, 'A-01', 'Indoor');

    $this->svc->reserve($this->property, [
        'restaurant_table_id' => $table->id,
        'guest_name' => 'Budi', 'party_size' => 2,
        'reservation_date' => $this->date, 'start_time' => '19:00',
    ]);

    $plan = $this->svc->getFloorPlan($this->property, $this->date);
    $entry = collect($plan)->firstWhere(fn ($e) => $e['table']->id === $table->id);

    expect($entry['status'])->toBe('reserved')
        ->and($entry['current_reservation'])->not->toBeNull()
        ->and($entry['current_reservation']->guest_name)->toBe('Budi');
});

it('menandai meja yang sudah check-in (seated) sebagai occupied', function () {
    $table = makeFloorTable($this->property->id, $this->outletA->id, 'A-01', 'Indoor');

    $res = $this->svc->reserve($this->property, [
        'restaurant_table_id' => $table->id,
        'guest_name' => 'Ani', 'party_size' => 2,
        'reservation_date' => $this->date, 'start_time' => '19:00',
    ]);
    $this->svc->checkIn($res->id);

    $plan = $this->svc->getFloorPlan($this->property, $this->date);
    $entry = collect($plan)->firstWhere(fn ($e) => $e['table']->id === $table->id);

    expect($entry['status'])->toBe('occupied')
        ->and($entry['current_reservation']->status)->toBe('seated');
});

it('menandai meja tanpa reservasi aktif sebagai available', function () {
    $busy = makeFloorTable($this->property->id, $this->outletA->id, 'A-01', 'Indoor');
    $free = makeFloorTable($this->property->id, $this->outletA->id, 'A-02', 'Indoor');

    $this->svc->reserve($this->property, [
        'restaurant_table_id' => $busy->id,
        'guest_name' => 'Budi', 'party_size' => 2,
        'reservation_date' => $this->date, 'start_time' => '19:00',
    ]);

    // Reservasi cancelled tidak boleh membuat meja reserved.
    $cancelled = $this->svc->reserve($this->property, [
        'restaurant_table_id' => $free->id,
        'guest_name' => 'Cici', 'party_size' => 2,
        'reservation_date' => $this->date, 'start_time' => '20:00',
    ]);
    $this->svc->cancel($cancelled->id);

    $plan = $this->svc->getFloorPlan($this->property, $this->date);
    $entry = collect($plan)->firstWhere(fn ($e) => $e['table']->id === $free->id);

    expect($entry['status'])->toBe('available')
        ->and($entry['current_reservation'])->toBeNull();
});

it('filter outlet hanya menampilkan meja outlet tersebut', function () {
    $tableA = makeFloorTable($this->property->id, $this->outletA->id, 'A-01', 'Indoor');
    makeFloorTable($this->property->id, $this->outletB->id, 'R-01', 'Deck');

    $this->svc->reserve($this->property, [
        'restaurant_table_id' => $tableA->id,
        'guest_name' => 'Budi', 'party_size' => 2,
        'reservation_date' => $this->date, 'start_time' => '19:00',
    ]);

    $planA = $this->svc->getFloorPlan($this->property, $this->date, $this->outletA->id);
    $planB = $this->svc->getFloorPlan($this->property, $this->date, $this->outletB->id);

    expect(collect($planA)->pluck('table.id')->all())->toBe([$tableA->id])
        ->and(collect($planA)->first()['status'])->toBe('reserved');

    expect(count($planB))->toBe(1)
        ->and($planB[0]['table']->table_number)->toBe('R-01')
        ->and($planB[0]['status'])->toBe('available');
});
