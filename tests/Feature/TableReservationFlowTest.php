<?php

use App\Models\Property;
use App\Models\RestaurantTable;
use App\Services\Pos\TableReservationService;
use Carbon\Carbon;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Resto Hotel', 'slug' => 'resto-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 10, 'is_active' => true,
    ]);
    $this->table = RestaurantTable::create([
        'property_id' => $this->property->id, 'table_number' => 'T-01', 'capacity' => 4, 'is_active' => true,
    ]);
    $this->date = now()->addDays(3)->toDateString();
    $this->svc = app(TableReservationService::class);
});

it('reserves a table for a time slot', function () {
    $res = $this->svc->reserve($this->property, [
        'restaurant_table_id' => $this->table->id,
        'guest_name' => 'Budi', 'party_size' => 2,
        'reservation_date' => $this->date, 'start_time' => '19:00',
    ]);

    expect($res->status)->toBe('confirmed')
        ->and($res->restaurant_table_id)->toBe($this->table->id)
        ->and(Carbon::parse($res->end_time)->format('H:i'))->toBe('20:30');
});

it('excludes an occupied table from availability for an overlapping slot', function () {
    $this->svc->reserve($this->property, [
        'restaurant_table_id' => $this->table->id,
        'guest_name' => 'Budi', 'party_size' => 2,
        'reservation_date' => $this->date, 'start_time' => '19:00',
    ]);

    $available = $this->svc->findAvailable($this->property, $this->date, '19:30', 2);

    expect(collect($available)->pluck('id'))->not->toContain($this->table->id);
});

it('rejects a double-booking of the same table in an overlapping slot', function () {
    $this->svc->reserve($this->property, [
        'restaurant_table_id' => $this->table->id,
        'guest_name' => 'Budi', 'party_size' => 2,
        'reservation_date' => $this->date, 'start_time' => '19:00',
    ]);

    // Slot 19:30 (+60 mnt) tumpang tindih dengan 19:00-20:30 -> harus ditolak.
    expect(fn () => $this->svc->reserve($this->property, [
        'restaurant_table_id' => $this->table->id,
        'guest_name' => 'Ani', 'party_size' => 2,
        'reservation_date' => $this->date, 'start_time' => '19:30', 'duration_minutes' => 60,
    ]))->toThrow(\Exception::class);
});

it('frees the slot after cancel', function () {
    $res = $this->svc->reserve($this->property, [
        'restaurant_table_id' => $this->table->id,
        'guest_name' => 'Budi', 'party_size' => 2,
        'reservation_date' => $this->date, 'start_time' => '19:00',
    ]);

    $this->svc->cancel($res->id);

    expect($res->fresh()->status)->toBe('cancelled');

    $available = $this->svc->findAvailable($this->property, $this->date, '19:30', 2);

    expect(collect($available)->pluck('id'))->toContain($this->table->id);
});
