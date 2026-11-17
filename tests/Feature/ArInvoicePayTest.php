<?php

use App\Models\ArAccount;
use App\Models\ArInvoice;
use App\Models\ArPayment;
use App\Models\Property;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'AR Pay Hotel', 'slug' => 'ar-pay-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $this->user = User::create([
        'name' => 'AR Cashier', 'email' => 'ar-cashier@x.com',
        'password' => bcrypt('password-password'), 'property_id' => $this->property->id,
    ]);
    Sanctum::actingAs($this->user);
    $this->account = ArAccount::create([
        'property_id' => $this->property->id, 'account_type' => 'city_ledger', 'payment_terms_days' => 30,
    ]);
});

function arPayInvoice(Property $p, ArAccount $a, string $no, array $lines): ArInvoice
{
    $subtotal = collect($lines)->sum(fn ($l) => $l['qty'] * $l['unit_price']);

    $inv = ArInvoice::create([
        'property_id' => $p->id, 'ar_account_id' => $a->id, 'invoice_no' => $no,
        'issued_at' => now()->toDateString(), 'due_at' => now()->addDays(30)->toDateString(),
        'subtotal' => $subtotal, 'grand_total' => $subtotal, 'balance' => $subtotal, 'status' => 'open',
    ]);

    foreach ($lines as $l) {
        $inv->lines()->create([
            'description' => $l['description'],
            'qty' => $l['qty'],
            'unit_price' => $l['unit_price'],
            'amount' => $l['qty'] * $l['unit_price'],
        ]);
    }

    return $inv->fresh();
}

it('creates AR invoice with lines totaling grand total', function () {
    $inv = arPayInvoice($this->property, $this->account, 'INV-PAY-1', [
        ['description' => 'Room charge', 'qty' => 2, 'unit_price' => 150000],
        ['description' => 'Banquet', 'qty' => 1, 'unit_price' => 200000],
    ]);

    expect($inv->lines)->toHaveCount(2)
        ->and((float) $inv->lines->sum('amount'))->toBe(500000.0)
        ->and((float) $inv->subtotal)->toBe(500000.0)
        ->and((float) $inv->grand_total)->toBe(500000.0)
        ->and((float) $inv->balance)->toBe(500000.0)
        ->and((float) $inv->paid_total)->toBe(0.0)
        ->and($inv->status)->toBe('open');
});

it('applies partial payment with partial status and reduced balance', function () {
    $inv = arPayInvoice($this->property, $this->account, 'INV-PAY-2', [
        ['description' => 'Room charge', 'qty' => 2, 'unit_price' => 150000],
        ['description' => 'Banquet', 'qty' => 1, 'unit_price' => 200000],
    ]);

    $this->postJson("/api/v1/ar/invoices/{$inv->id}/pay", [
        'amount' => 200000, 'method' => 'transfer', 'reference_no' => 'REF-PARTIAL',
    ])->assertCreated();

    $inv = $inv->fresh();
    expect((float) $inv->paid_total)->toBe(200000.0)
        ->and((float) $inv->balance)->toBe(300000.0)
        ->and($inv->status)->toBe('partial')
        ->and($inv->payments)->toHaveCount(1)
        ->and((float) $inv->payments->first()->amount)->toBe(200000.0);
});

it('settles invoice as paid when paid in full', function () {
    $inv = arPayInvoice($this->property, $this->account, 'INV-PAY-3', [
        ['description' => 'Room charge', 'qty' => 1, 'unit_price' => 500000],
    ]);

    $this->postJson("/api/v1/ar/invoices/{$inv->id}/pay", [
        'amount' => 200000, 'method' => 'transfer', 'reference_no' => 'REF-1',
    ])->assertCreated();

    $this->postJson("/api/v1/ar/invoices/{$inv->id}/pay", [
        'amount' => 300000, 'method' => 'cash', 'reference_no' => 'REF-2',
    ])->assertCreated();

    $inv = $inv->fresh();
    expect((float) $inv->paid_total)->toBe(500000.0)
        ->and((float) $inv->balance)->toBe(0.0)
        ->and($inv->status)->toBe('paid')
        ->and($inv->payments)->toHaveCount(2);
});

it('rejects overpayment exceeding outstanding balance', function () {
    $inv = arPayInvoice($this->property, $this->account, 'INV-PAY-4', [
        ['description' => 'Room charge', 'qty' => 1, 'unit_price' => 500000],
    ]);

    $this->postJson("/api/v1/ar/invoices/{$inv->id}/pay", [
        'amount' => 600000, 'method' => 'transfer', 'reference_no' => 'REF-OVER',
    ])->assertUnprocessable();

    $inv = $inv->fresh();
    expect((float) $inv->balance)->toBe(500000.0)
        ->and((float) $inv->paid_total)->toBe(0.0)
        ->and($inv->status)->toBe('open')
        ->and(ArPayment::where('invoice_id', $inv->id)->count())->toBe(0);
});
