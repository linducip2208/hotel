<?php

use App\Models\ApBill;
use App\Models\ApSupplier;
use App\Models\Property;
use App\Services\Accounting\ApAgingService;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'AP Hotel', 'slug' => 'ap-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $this->supplier = ApSupplier::create(['property_id' => $this->property->id, 'name' => 'PT Sayur Segar']);
    $this->svc = app(ApAgingService::class);
});

function apBill(Property $p, ApSupplier $s, string $no, string $due, float $balance, string $status = 'open'): ApBill
{
    return ApBill::create([
        'property_id' => $p->id, 'supplier_id' => $s->id, 'bill_no' => $no,
        'issued_at' => now()->subDays(60)->toDateString(), 'due_at' => $due,
        'subtotal' => $balance, 'grand_total' => $balance, 'balance' => $balance, 'status' => $status,
    ]);
}

it('buckets supplier bills by overdue age', function () {
    apBill($this->property, $this->supplier, 'B-1', now()->addDays(10)->toDateString(), 100000);
    apBill($this->property, $this->supplier, 'B-2', now()->subDays(20)->toDateString(), 200000);
    apBill($this->property, $this->supplier, 'B-3', now()->subDays(100)->toDateString(), 300000);
    apBill($this->property, $this->supplier, 'B-4', now()->subDays(200)->toDateString(), 400000, 'paid');

    $b = $this->svc->buckets($this->property);
    expect($b['current'])->toBe(100000.0)->and($b['d1_30'])->toBe(200000.0)
        ->and($b['d90_plus'])->toBe(300000.0)->and($b['total'])->toBe(600000.0);
});

it('summarizes outstanding per supplier', function () {
    $s2 = ApSupplier::create(['property_id' => $this->property->id, 'name' => 'PT Daging Prima']);
    apBill($this->property, $this->supplier, 'B-X', now()->subDays(5)->toDateString(), 150000);
    apBill($this->property, $s2, 'B-Y', now()->subDays(5)->toDateString(), 250000);

    $rows = $this->svc->perSupplier($this->property);
    expect($rows)->toHaveCount(2);
    expect(collect($rows)->sum('outstanding'))->toBe(400000.0);
});
