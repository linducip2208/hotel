<?php

use App\Models\IotCommand;
use App\Models\IotDevice;
use App\Models\IotEnergyLog;
use App\Models\Property;
use App\Models\Room;
use App\Models\RoomType;
use App\Services\Iot\IotService;
use App\Services\Sustainability\EnergyService;

const ENERGY_TARIFF = 1500; // Rp/kWh — mirrors EnergyService::getDashboard dailyCost tariff

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Energy Hotel', 'slug' => 'energy-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $this->roomType = RoomType::create([
        'property_id' => $this->property->id, 'code' => 'STD', 'name' => 'Standard', 'slug' => 'standard',
        'max_occupancy' => 2, 'base_rate' => 500000, 'is_active' => true,
    ]);
    $this->room101 = Room::create([
        'property_id' => $this->property->id, 'room_type_id' => $this->roomType->id,
        'number' => 'E-101', 'floor' => 1, 'hk_status' => 'clean', 'fo_status' => 'occupied', 'is_active' => true,
    ]);
    $this->room102 = Room::create([
        'property_id' => $this->property->id, 'room_type_id' => $this->roomType->id,
        'number' => 'E-102', 'floor' => 1, 'hk_status' => 'clean', 'fo_status' => 'occupied', 'is_active' => true,
    ]);
    $this->iot = app(IotService::class);
    $this->energy = app(EnergyService::class);
});

function energyLog(Property $p, Room $room, float $kwh, string $date, ?IotDevice $device = null): IotEnergyLog
{
    return IotEnergyLog::create([
        'property_id' => $p->id, 'room_id' => $room->id, 'iot_device_id' => $device?->id,
        'energy_kwh' => $kwh, 'cost_estimate' => $kwh * ENERGY_TARIFF, 'log_date' => $date,
    ]);
}

function energyDevice(Property $p, Room $room, string $type, string $suffix): IotDevice
{
    return IotDevice::create([
        'property_id' => $p->id, 'room_id' => $room->id, 'device_type' => $type,
        'name' => "{$type} {$suffix}", 'device_id' => "dev-{$type}-{$suffix}", 'status' => 'online',
    ]);
}

it('records room kWh consumption per room', function () {
    $today = now()->toDateString();
    energyLog($this->property, $this->room101, 12.5, $today);
    energyLog($this->property, $this->room102, 7.5, $today);

    $report = $this->iot->getEnergyReport($this->property, $today, $today);

    expect((float) $report['totalKwh'])->toBe(20.0)
        ->and($report['byRoom'])->toHaveCount(2)
        ->and($report['byRoom'][0]['room'])->toBe('E-101')
        ->and($report['byRoom'][0]['kwh'])->toBe(12.5)
        ->and($report['byRoom'][1]['kwh'])->toBe(7.5);
});

it('estimates cost from kWh at the property tariff', function () {
    $today = now()->toDateString();
    energyLog($this->property, $this->room101, 10, $today); // 15.000
    energyLog($this->property, $this->room102, 4, $today);  //  6.000

    $report = $this->iot->getEnergyReport($this->property, $today, $today);
    expect((float) $report['totalCost'])->toBe(21000.0)
        ->and($report['byRoom'][0]['cost'])->toBe(15000.0);

    $dash = $this->energy->getDashboard($this->property);
    $expectedDaily = round((14 / max(now()->day, 1)) * ENERGY_TARIFF, 0);
    expect((float) $dash['dailyCost'])->toBe((float) $expectedDaily);
});

it('lowers the baseline with saving mode on checkout', function () {
    $thermostat = energyDevice($this->property, $this->room101, 'thermostat', 'e101');
    energyDevice($this->property, $this->room101, 'lighting', 'e101');
    energyDevice($this->property, $this->room101, 'tv', 'e101');

    // check-in comfort baseline first, then checkout saving mode
    $this->iot->guestWelcomeMode($this->room101);
    expect($thermostat->fresh()->current_state['temperature'])->toBe(23);

    $this->iot->energySavingMode($this->room101);

    $saving = IotCommand::where('trigger', 'energy_saving')->get();
    expect($saving)->toHaveCount(3);
    expect($thermostat->fresh()->current_state['temperature'])->toBe(28)
        ->and($thermostat->fresh()->current_state['temperature'])->toBeGreaterThan(23);
    expect($saving->where('command', 'turn_off'))->toHaveCount(2); // lighting + tv
    expect($saving->firstWhere('command', 'set_temperature')->payload['temperature'])->toBe(28);
});

it('aggregates monthly kWh correctly', function () {
    $curMonthDay = now()->toDateString();
    $lastMonthDay = now()->subMonth()->startOfMonth()->addDays(5)->toDateString();

    energyLog($this->property, $this->room101, 10, $curMonthDay);
    energyLog($this->property, $this->room102, 20, $curMonthDay);
    energyLog($this->property, $this->room101, 100, $lastMonthDay);

    $dash = $this->energy->getDashboard($this->property);
    expect((float) $dash['currentEnergy'])->toBe(30.0)
        ->and((float) $dash['lastMonthEnergy'])->toBe(100.0)
        ->and($dash['change'])->toBe(round(((30 - 100) / 100) * 100, 1));

    $annual = $this->energy->getAnnualReport($this->property, now()->year);
    $monthIdx = now()->month - 1;
    $lastIdx = now()->subMonth()->month - 1;
    expect((float) $annual['monthly'][$monthIdx]['kwh'])->toBe(30.0)
        ->and((float) $annual['monthly'][$monthIdx]['cost'])->toBe(45000.0);
    if ($lastIdx !== $monthIdx) {
        expect((float) $annual['monthly'][$lastIdx]['kwh'])->toBe(100.0);
    }
});
