<?php

use App\Models\FleetDriver;
use App\Models\FleetTrip;
use App\Models\FleetVehicle;
use App\Models\Property;
use App\Models\ShuttleSchedule;
use App\Services\Fo\FleetService;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Fleet Hotel', 'slug' => 'fleet-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $this->svc = app(FleetService::class);
    $this->vehicle = FleetVehicle::create([
        'property_id' => $this->property->id, 'name' => 'Shuttle Van 1', 'plate_number' => 'B1234FLT',
        'type' => 'van', 'capacity' => 12, 'fuel_type' => 'solar', 'is_active' => true,
    ]);
    $this->driver = FleetDriver::create([
        'property_id' => $this->property->id, 'license_number' => 'SIM-B-001',
        'license_expiry' => now()->addYear()->toDateString(), 'is_active' => true,
    ]);
});

it('creates a vehicle and a driver', function () {
    expect(FleetVehicle::where('property_id', $this->property->id)->count())->toBe(1)
        ->and(FleetDriver::where('property_id', $this->property->id)->count())->toBe(1)
        ->and($this->vehicle->plate_number)->toBe('B1234FLT')
        ->and($this->driver->is_active)->toBeTrue();
});

it('schedules an airport shuttle trip', function () {
    ShuttleSchedule::create([
        'property_id' => $this->property->id, 'route_name' => 'Hotel - Bandara',
        'from_location' => 'Hotel Lobby', 'to_location' => 'Bandara CGK',
        'departure_time' => '08:00', 'arrival_time' => '09:00',
        'days_of_week' => [1, 2, 3, 4, 5], 'capacity' => 12, 'is_active' => true,
    ]);

    $trip = $this->svc->scheduleTrip($this->property, [
        'vehicle_id' => $this->vehicle->id, 'driver_id' => $this->driver->id,
        'trip_type' => 'shuttle', 'pickup_location' => 'Hotel Lobby', 'dropoff_location' => 'Bandara CGK',
        'scheduled_at' => now()->addHour()->toDateTimeString(), 'passenger_count' => 8,
    ]);

    expect($trip->status)->toBe('scheduled')
        ->and($trip->vehicle_id)->toBe($this->vehicle->id)
        ->and($trip->driver_id)->toBe($this->driver->id);
    expect(FleetTrip::where('property_id', $this->property->id)->where('status', 'scheduled')->count())->toBe(1);
});

it('completes a trip and records km/fuel', function () {
    $trip = $this->svc->scheduleTrip($this->property, [
        'vehicle_id' => $this->vehicle->id, 'driver_id' => $this->driver->id,
        'trip_type' => 'airport_pickup', 'pickup_location' => 'Bandara CGK', 'dropoff_location' => 'Hotel Lobby',
        'scheduled_at' => now()->addHour()->toDateTimeString(), 'passenger_count' => 3,
    ]);

    $this->svc->startTrip($trip->id);

    // km/bbm dicatat di notes karena tabel fleet_trips belum punya kolom khusus.
    $trip->update(['notes' => 'km awal 12000, km akhir 12045 (45 km), bbm 5 liter solar']);

    $done = $this->svc->completeTrip($trip->id);

    expect($done->status)->toBe('completed')
        ->and($done->actual_arrival)->not->toBeNull()
        ->and($done->fresh()->notes)->toContain('45 km');
});

it('rejects an overlapping trip for the same vehicle', function () {
    $at = now()->addHours(2)->toDateTimeString();
    $this->svc->scheduleTrip($this->property, [
        'vehicle_id' => $this->vehicle->id, 'driver_id' => $this->driver->id,
        'trip_type' => 'shuttle', 'pickup_location' => 'Hotel Lobby', 'dropoff_location' => 'Bandara CGK',
        'scheduled_at' => $at, 'passenger_count' => 8,
    ]);

    expect(fn () => $this->svc->scheduleTrip($this->property, [
        'vehicle_id' => $this->vehicle->id, 'driver_id' => $this->driver->id,
        'trip_type' => 'airport_dropoff', 'pickup_location' => 'Hotel Lobby', 'dropoff_location' => 'Bandara CGK',
        'scheduled_at' => $at, 'passenger_count' => 4,
    ]))->toThrow(RuntimeException::class, 'Kendaraan sudah terjadwal.');
});
