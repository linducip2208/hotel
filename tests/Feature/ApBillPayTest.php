<?php

use App\Models\ApBill;
use App\Models\ApSupplier;
use App\Models\ChartOfAccount;
use App\Models\Property;
use App\Models\User;
use App\Services\Accounting\ApAgingService;
use Laravel\Sanctum\Sanctum;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'AP Pay Hotel', 'slug' => 'ap-pay-hotel-'.uniqid(), 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $this->supplier = ApSupplier::create(['property_id' => $this->property->id, 'name' => 'PT Sayur Segar']);
    $this->account = ChartOfAccount::create([
        'property_id' => $this->property->id, 'code' => '5-'.uniqid(), 'name' => 'Beban Operasional',
        'type' => 'expense', 'normal_balance' => 'debit',
    ]);
    $this->user = User::create([
        'name' => 'AP Cashier', 'email' => 'appay-'.uniqid().'@x.com', 'password' => bcrypt('x'),
        'property_id' => $this->property->id, 'is_active' => true,
    ]);
    Sanctum::actingAs($this->user);
    $this->aging = app(ApAgingService::class);
});

function makeApPayBill(Property $p, ApSupplier $s, ChartOfAccount $a, string $no, float $total): ApBill
{
    $bill = ApBill::create([
        'property_id' => $p->id, 'supplier_id' => $s->id, 'bill_no' => $no,
        'issued_at' => now()->subDays(10)->toDateString(), 'due_at' => now()->addDays(20)->toDateString(),
        'subtotal' => $total, 'grand_total' => $total, 'balance' => $total, 'status' => 'open',
    ]);
    $bill->lines()->create([
        'account_id' => $a->id, 'description' => 'Belanja bahan A',
        'qty' => 2, 'unit_price' => $total / 2, 'amount' => $total / 2,
    ]);
    $bill->lines()->create([
        'account_id' => $a->id, 'description' => 'Belanja bahan B',
        'qty' => 1, 'unit_price' => $total / 2, 'amount' => $total / 2,
    ]);

    return $bill->fresh();
}

it('membuat bill dari supplier lengkap dengan lines', function () {
    $bill = makeApPayBill($this->property, $this->supplier, $this->account, 'BILL-1', 1000000);

    expect($bill->supplier_id)->toBe($this->supplier->id)
        ->and((float) $bill->grand_total)->toEqual(1000000.0)
        ->and((float) $bill->paid_total)->toEqual(0.0)
        ->and((float) $bill->balance)->toEqual(1000000.0)
        ->and($bill->status)->toBe('open')
        ->and($bill->lines)->toHaveCount(2)
        ->and($bill->lines->sum(fn ($l) => (float) $l->amount))->toEqual(1000000.0);
});

it('mencatat pembayaran parsial dan menandai bill partial', function () {
    $bill = makeApPayBill($this->property, $this->supplier, $this->account, 'BILL-2', 1000000);

    $res = $this->postJson("/api/v1/ap/bills/{$bill->id}/pay", [
        'amount' => 400000, 'method' => 'transfer', 'reference_no' => 'TRF-001',
    ]);

    $res->assertCreated();
    $bill->refresh();

    expect($bill->payments)->toHaveCount(1)
        ->and((float) $bill->paid_total)->toEqual(400000.0)
        ->and((float) $bill->balance)->toEqual(600000.0)
        ->and($bill->status)->toBe('partial');
});

it('melunasi bill mengubah status menjadi paid', function () {
    $bill = makeApPayBill($this->property, $this->supplier, $this->account, 'BILL-3', 1000000);

    $this->postJson("/api/v1/ap/bills/{$bill->id}/pay", ['amount' => 400000, 'method' => 'transfer'])->assertCreated();
    $this->postJson("/api/v1/ap/bills/{$bill->id}/pay", ['amount' => 600000, 'method' => 'transfer'])->assertCreated();
    $bill->refresh();

    expect((float) $bill->paid_total)->toEqual(1000000.0)
        ->and((float) $bill->balance)->toEqual(0.0)
        ->and($bill->status)->toBe('paid')
        ->and($this->aging->buckets($this->property)['total'])->toEqual(0.0);
});

it('void bill yang belum dibayar mengeluarkannya dari aging', function () {
    $bill = makeApPayBill($this->property, $this->supplier, $this->account, 'BILL-4', 500000);

    expect($bill->payments()->count())->toBe(0);

    // Belum ada endpoint void: void model-level via status 'void'
    // (status yang dikecualikan ApAgingService::buckets/perSupplier).
    $bill->update(['status' => 'void']);
    $bill->refresh();

    expect($bill->status)->toBe('void')
        ->and($this->aging->buckets($this->property)['total'])->toEqual(0.0)
        ->and($this->aging->perSupplier($this->property))->toBe([]);
});
