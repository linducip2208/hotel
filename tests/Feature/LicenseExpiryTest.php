<?php

use App\Models\Property;
use App\Models\PropertyLicense;
use App\Services\Compliance\LicenseService;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'License Hotel',
        'slug' => 'license-hotel-'.uniqid(),
        'region_code' => 'ID-JK',
        'total_rooms' => 10,
        'is_active' => true,
    ]);
    $this->service = app(LicenseService::class);
});

it('memasukkan izin yang mendekati kedaluwarsa ke daftar reminder', function () {
    $license = $this->service->create($this->property, [
        'license_name' => 'Izin Operasional',
        'expiry_date' => now()->addDays(10)->toDateString(),
        'renewal_reminder_days' => 30,
    ]);

    $result = $this->service->checkExpiry($this->property);

    expect($result['expiring'])->toBe(1)
        ->and($license->fresh()->status)->toBe('expiring_soon');
});

it('menandai izin kedaluwarsa berstatus expired', function () {
    $license = PropertyLicense::create([
        'property_id' => $this->property->id,
        'license_name' => 'Izin Kedaluwarsa',
        'expiry_date' => now()->subDay()->toDateString(),
        'renewal_reminder_days' => 30,
        'status' => 'active',
    ]);

    $result = $this->service->checkExpiry($this->property);

    expect($result['expired'])->toBe(1)
        ->and($license->fresh()->status)->toBe('expired');
});

it('tidak memasukkan izin aktif berjangka panjang ke reminder', function () {
    $license = $this->service->create($this->property, [
        'license_name' => 'Izin Jangka Panjang',
        'expiry_date' => now()->addDays(90)->toDateString(),
        'renewal_reminder_days' => 30,
    ]);

    $result = $this->service->checkExpiry($this->property);

    expect($result['expiring'])->toBe(0)
        ->and($result['expired'])->toBe(0)
        ->and($license->fresh()->status)->toBe('active');
});
