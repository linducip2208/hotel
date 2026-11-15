<?php

use App\Models\Folio;
use App\Models\FolioCharge;
use App\Models\OwnerDistribution;
use App\Models\Property;
use App\Models\PropertyOwner;
use App\Models\User;
use App\Services\Finance\OwnerPortalService;

it('records pending owner distributions idempotently', function () {
    $property = Property::create(['name' => 'OD', 'slug' => 'od-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 10, 'is_active' => true]);
    $owner = User::create(['name' => 'O', 'email' => 'o@x.com', 'password' => bcrypt('password-password')]);
    PropertyOwner::create(['property_id' => $property->id, 'user_id' => $owner->id, 'ownership_pct' => 60]);
    $folio = Folio::create(['property_id' => $property->id, 'folio_no' => 'F-OD-1', 'status' => 'open']);
    FolioCharge::create(['folio_id' => $folio->id, 'property_id' => $property->id, 'charge_date' => now()->toDateString(), 'description' => 'Room', 'category' => 'room', 'qty' => 1, 'unit_price' => 1000000, 'amount' => 1000000]);

    $svc = app(OwnerPortalService::class);
    $period = now()->format('Y-m');
    $rows = $svc->recordDistribution($property, $period, $owner->id);
    expect($rows)->toHaveCount(1)
        ->and((float) $rows[0]->distribution_amount)->toBe(600000.0)
        ->and($rows[0]->status)->toBe('pending');

    // Idempoten: jalan kedua tidak menambah baris.
    expect($svc->recordDistribution($property, $period))->toHaveCount(1);
    expect(OwnerDistribution::where('property_id', $property->id)->count())->toBe(1);
});
