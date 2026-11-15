<?php

use App\Models\Folio;
use App\Models\ParkingRecord;
use App\Models\ParkingSlot;
use App\Models\Property;
use App\Services\Fo\ParkingService;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Parking Hotel', 'slug' => 'parking-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $this->svc = app(ParkingService::class);
    $this->slot = ParkingSlot::create([
        'property_id' => $this->property->id, 'slot_number' => 'A-01', 'area' => 'main', 'status' => 'available',
    ]);
});

it('checks in a vehicle and occupies the slot', function () {
    $record = $this->svc->checkIn($this->property, [
        'parking_slot_id' => $this->slot->id, 'vehicle_plate' => 'B1234XYZ',
    ]);

    expect($record->status)->toBe('parked')
        ->and($record->parking_slot_id)->toBe($this->slot->id);
    expect($this->slot->fresh()->status)->toBe('occupied');
    expect(ParkingRecord::where('property_id', $this->property->id)->where('status', 'parked')->count())->toBe(1);
});

it('rejects check-in when the slot is full', function () {
    $this->svc->checkIn($this->property, [
        'parking_slot_id' => $this->slot->id, 'vehicle_plate' => 'B1234XYZ',
    ]);

    expect(fn () => $this->svc->checkIn($this->property, [
        'parking_slot_id' => $this->slot->id, 'vehicle_plate' => 'B9999ZZZ',
    ]))->toThrow(RuntimeException::class, 'Slot parkir tidak tersedia.');
});

it('checks out and frees the slot', function () {
    $record = $this->svc->checkIn($this->property, [
        'parking_slot_id' => $this->slot->id, 'vehicle_plate' => 'B1234XYZ', 'daily_rate' => 10000,
    ]);

    $out = $this->svc->checkOut($record->id);

    expect($out->status)->toBe('exited')
        ->and($out->check_out)->not->toBeNull()
        ->and((float) $out->total_charge)->toBe(10000.0);
    expect($this->slot->fresh()->status)->toBe('available');
});

it('records a valet folio charge on checkout', function () {
    $folio = Folio::create([
        'property_id' => $this->property->id, 'folio_no' => 'F-P-001', 'type' => 'guest', 'status' => 'open', 'currency' => 'IDR',
    ]);
    $record = $this->svc->checkIn($this->property, [
        'parking_slot_id' => $this->slot->id, 'vehicle_plate' => 'B valet 1', 'daily_rate' => 5000, 'is_valet' => true,
    ]);

    $out = $this->svc->checkOut($record->id);
    $charge = $this->svc->chargeToFolio($out, $folio);

    expect($charge->folio_id)->toBe($folio->id)
        ->and((float) $charge->amount)->toBe((float) $out->fresh()->total_charge)
        ->and($charge->description)->toContain('B valet 1');
    expect($out->fresh()->folio_charge_id)->toBe($charge->id);
    expect((float) $folio->fresh()->balance)->toBe((float) $charge->amount);
    expect($this->slot->fresh()->status)->toBe('available');
});
