<?php

use App\Models\Property;
use App\Models\Vendor;
use App\Models\VendorContract;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Vendor Contract Hotel', 'slug' => 'vendor-contract-hotel',
        'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
});

function vendorContractOutstanding(Vendor $vendor): float
{
    // Kontrak "aktif" = status active DAN belum lewat end_date (null = open-ended).
    return (float) $vendor->contracts()
        ->where('status', 'active')
        ->where(function ($q) {
            $q->whereNull('end_date')->orWhere('end_date', '>=', now()->toDateString());
        })
        ->sum('value');
}

it('creates an active contract with a value', function () {
    $vendor = Vendor::create([
        'property_id' => $this->property->id,
        'name' => 'PT Cling Bersih', 'category' => 'laundry',
        'contact_person' => 'Budi', 'payment_terms_days' => 30,
        'is_active' => true,
    ]);

    $contract = VendorContract::create([
        'property_id' => $this->property->id, 'vendor_id' => $vendor->id,
        'contract_number' => 'K-001', 'start_date' => now()->toDateString(),
        'end_date' => now()->addYear()->toDateString(),
        'value' => 12000000, 'status' => 'active', 'scope_of_work' => 'Laundry linen',
    ]);

    expect($contract->wasRecentlyCreated)->toBeTrue()
        ->and($contract->status)->toBe('active')
        ->and((float) $contract->fresh()->value)->toBe(12000000.0)
        ->and($vendor->contracts)->toHaveCount(1);
});

it('excludes expired contracts from outstanding', function () {
    $vendor = Vendor::create([
        'property_id' => $this->property->id,
        'name' => 'PT Cling Bersih', 'category' => 'laundry', 'is_active' => true,
    ]);

    VendorContract::create([
        'property_id' => $this->property->id, 'vendor_id' => $vendor->id,
        'contract_number' => 'K-AKTIF', 'start_date' => now()->toDateString(),
        'end_date' => now()->addYear()->toDateString(),
        'value' => 10000000, 'status' => 'active',
    ]);
    VendorContract::create([
        'property_id' => $this->property->id, 'vendor_id' => $vendor->id,
        'contract_number' => 'K-EXPIRED', 'start_date' => now()->subYears(2)->toDateString(),
        'end_date' => now()->subYear()->toDateString(),
        'value' => 5000000, 'status' => 'expired',
    ]);

    expect(vendorContractOutstanding($vendor->fresh()))->toBe(10000000.0);
});

it('sums only active contract values per vendor', function () {
    $vendor = Vendor::create([
        'property_id' => $this->property->id,
        'name' => 'PT Cling Bersih', 'category' => 'laundry', 'is_active' => true,
    ]);
    $other = Vendor::create([
        'property_id' => $this->property->id,
        'name' => 'PT Kilap Abadi', 'category' => 'cleaning', 'is_active' => true,
    ]);

    VendorContract::create([
        'property_id' => $this->property->id, 'vendor_id' => $vendor->id,
        'contract_number' => 'K-1', 'start_date' => now()->toDateString(),
        'end_date' => now()->addYear()->toDateString(),
        'value' => 4000000, 'status' => 'active',
    ]);
    VendorContract::create([
        'property_id' => $this->property->id, 'vendor_id' => $vendor->id,
        'contract_number' => 'K-2', 'start_date' => now()->toDateString(),
        'end_date' => null, // open-ended tetap dihitung aktif
        'value' => 6000000, 'status' => 'active',
    ]);
    VendorContract::create([
        'property_id' => $this->property->id, 'vendor_id' => $vendor->id,
        'contract_number' => 'K-3', 'start_date' => now()->subYears(2)->toDateString(),
        'end_date' => now()->subYear()->toDateString(),
        'value' => 9000000, 'status' => 'expired',
    ]);
    VendorContract::create([
        'property_id' => $this->property->id, 'vendor_id' => $other->id,
        'contract_number' => 'K-X', 'start_date' => now()->toDateString(),
        'end_date' => now()->addYear()->toDateString(),
        'value' => 7000000, 'status' => 'active',
    ]);

    expect(vendorContractOutstanding($vendor->fresh()))->toBe(10000000.0)
        ->and(vendorContractOutstanding($other->fresh()))->toBe(7000000.0);
});
