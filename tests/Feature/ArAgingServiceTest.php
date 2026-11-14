<?php

use App\Models\ArAccount;
use App\Models\ArInvoice;
use App\Models\Property;
use App\Services\Accounting\ArAgingService;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'AR Hotel', 'slug' => 'ar-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $this->account = ArAccount::create([
        'property_id' => $this->property->id, 'account_type' => 'city_ledger', 'payment_terms_days' => 30,
    ]);
    $this->svc = app(ArAgingService::class);
});

function arInvoice(Property $p, ArAccount $a, string $no, string $due, float $balance, string $status = 'open'): ArInvoice
{
    return ArInvoice::create([
        'property_id' => $p->id, 'ar_account_id' => $a->id, 'invoice_no' => $no,
        'issued_at' => now()->subDays(60)->toDateString(), 'due_at' => $due,
        'subtotal' => $balance, 'grand_total' => $balance, 'balance' => $balance, 'status' => $status,
    ]);
}

it('buckets outstanding invoices by overdue age', function () {
    arInvoice($this->property, $this->account, 'INV-1', now()->addDays(10)->toDateString(), 100000); // current
    arInvoice($this->property, $this->account, 'INV-2', now()->subDays(10)->toDateString(), 200000); // 1-30
    arInvoice($this->property, $this->account, 'INV-3', now()->subDays(45)->toDateString(), 300000); // 31-60
    arInvoice($this->property, $this->account, 'INV-4', now()->subDays(75)->toDateString(), 400000); // 61-90
    arInvoice($this->property, $this->account, 'INV-5', now()->subDays(120)->toDateString(), 500000); // 90+
    arInvoice($this->property, $this->account, 'INV-6', now()->subDays(200)->toDateString(), 600000, 'paid'); // excluded

    $b = $this->svc->buckets($this->property);
    expect($b['current'])->toBe(100000.0)->and($b['d1_30'])->toBe(200000.0)
        ->and($b['d31_60'])->toBe(300000.0)->and($b['d61_90'])->toBe(400000.0)
        ->and($b['d90_plus'])->toBe(500000.0)->and($b['total'])->toBe(1500000.0);
});

it('marks past-due invoices overdue without touching paid ones', function () {
    arInvoice($this->property, $this->account, 'INV-A', now()->subDay()->toDateString(), 100000, 'open');
    arInvoice($this->property, $this->account, 'INV-B', now()->subDay()->toDateString(), 50000, 'partial');
    arInvoice($this->property, $this->account, 'INV-C', now()->subDay()->toDateString(), 0, 'paid');

    expect($this->svc->markOverdue($this->property))->toBe(2);
    expect(ArInvoice::where('invoice_no', 'INV-A')->first()->status)->toBe('overdue');
    expect(ArInvoice::where('invoice_no', 'INV-C')->first()->status)->toBe('paid');
});

it('summarizes outstanding per AR account', function () {
    $acc2 = ArAccount::create(['property_id' => $this->property->id, 'account_type' => 'ota']);
    arInvoice($this->property, $this->account, 'INV-X', now()->subDays(5)->toDateString(), 100000);
    arInvoice($this->property, $acc2, 'INV-Y', now()->subDays(5)->toDateString(), 250000);

    $rows = $this->svc->perAccount($this->property);
    expect($rows)->toHaveCount(2);
    expect(collect($rows)->sum('outstanding'))->toBe(350000.0);
});
