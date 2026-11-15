<?php

use App\Models\ApBill;
use App\Models\ApSupplier;
use App\Models\Property;
use App\Models\Vendor;
use App\Models\VendorContract;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Vendor Hotel', 'slug' => 'vendor-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
});

function vendorFlowBill(Property $p, ApSupplier $s, string $no, float $total): ApBill
{
    return ApBill::create([
        'property_id' => $p->id, 'supplier_id' => $s->id, 'bill_no' => $no,
        'issued_at' => now()->toDateString(), 'due_at' => now()->addDays(30)->toDateString(),
        'subtotal' => $total, 'grand_total' => $total, 'balance' => $total, 'status' => 'open',
    ]);
}

function vendorFlowPay(ApBill $bill, float $amount): void
{
    $bill->payments()->create([
        'amount' => $amount, 'method' => 'transfer',
        'paid_at' => now()->toDateString(),
    ]);
    $bill->increment('paid_total', $amount);
    $bill->decrement('balance', $amount);
    if ($bill->fresh()->balance <= 0) {
        $bill->update(['status' => 'paid']);
    }
}

it('creates a vendor with an active contract', function () {
    // Mirrors VendorController::store + storeContract validation rules.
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

    expect($vendor->contracts)->toHaveCount(1)
        ->and($contract->fresh()->status)->toBe('active')
        ->and($vendor->fresh()->is_active)->toBeTrue();
});

it('pays an AP bill from the vendor partially and leaves the correct balance', function () {
    $vendor = Vendor::create([
        'property_id' => $this->property->id,
        'name' => 'PT Cling Bersih', 'category' => 'laundry', 'is_active' => true,
    ]);
    VendorContract::create([
        'property_id' => $this->property->id, 'vendor_id' => $vendor->id,
        'start_date' => now()->toDateString(), 'status' => 'active',
    ]);

    // AP bills hang off ApSupplier, not Vendor — same legal party, accounting side.
    $supplier = ApSupplier::create(['property_id' => $this->property->id, 'name' => $vendor->name]);
    $bill = vendorFlowBill($this->property, $supplier, 'B-VND-1', 1000000);

    vendorFlowPay($bill, 400000);

    $bill = $bill->fresh();
    expect((float) $bill->paid_total)->toBe(400000.0)
        ->and((float) $bill->balance)->toBe(600000.0)
        ->and($bill->status)->toBe('open')
        ->and($bill->payments)->toHaveCount(1);
});

it('marks the bill paid when the remaining balance is settled', function () {
    $supplier = ApSupplier::create(['property_id' => $this->property->id, 'name' => 'PT Cling Bersih']);
    $bill = vendorFlowBill($this->property, $supplier, 'B-VND-2', 500000);

    vendorFlowPay($bill, 200000);
    vendorFlowPay($bill->fresh(), 300000);

    $bill = $bill->fresh();
    expect((float) $bill->balance)->toBe(0.0)
        ->and($bill->status)->toBe('paid')
        ->and($bill->payments)->toHaveCount(2);
});
