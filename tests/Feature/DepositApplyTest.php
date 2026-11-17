<?php

use App\Models\Deposit;
use App\Models\Folio;
use App\Models\FolioCharge;
use App\Models\Property;
use App\Services\Finance\DepositService;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Deposit Apply Hotel', 'slug' => 'deposit-apply-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $this->svc = app(DepositService::class);
    $this->folio = Folio::create([
        'property_id' => $this->property->id, 'folio_no' => 'F-DEP-APPLY-1', 'type' => 'guest', 'status' => 'open', 'currency' => 'IDR',
    ]);
});

function makeCharge(Folio $folio, Property $property, float $amount = 500000): FolioCharge
{
    return FolioCharge::create([
        'folio_id' => $folio->id,
        'property_id' => $property->id,
        'charge_date' => now()->toDateString(),
        'description' => 'Room charge',
        'category' => 'room',
        'qty' => 1,
        'unit_price' => $amount,
        'amount' => $amount,
    ]);
}

it('applies held deposit to folio charge', function () {
    $d = $this->svc->receive($this->property, ['amount' => 500000, 'payment_method' => 'cash']);
    expect($d->status)->toBe('held');

    $charge = makeCharge($this->folio, $this->property, 500000);

    $this->svc->applyToFolio($d, $charge);

    $d = $d->fresh();
    expect($d->status)->toBe('fully_refunded')
        ->and((float) $d->refunded_amount)->toBe(500000.0)
        ->and((int) $d->folio_charge_id)->toBe((int) $charge->id);
});

it('partial refund on another deposit leaves first deposit untouched', function () {
    $first = $this->svc->receive($this->property, ['amount' => 500000, 'payment_method' => 'cash']);
    $charge = makeCharge($this->folio, $this->property, 500000);
    $this->svc->applyToFolio($first, $charge);
    $first = $first->fresh();

    $other = $this->svc->receive($this->property, ['amount' => 300000, 'payment_method' => 'cash']);
    $other = $this->svc->refund($other, 100000, 'cash', 'partial');

    expect($other->status)->toBe('partially_refunded')
        ->and((float) $other->refunded_amount)->toBe(100000.0);

    $first = $first->fresh();
    expect($first->status)->toBe('fully_refunded')
        ->and((float) $first->refunded_amount)->toBe(500000.0)
        ->and((int) $first->folio_charge_id)->toBe((int) $charge->id);

    expect(Deposit::where('property_id', $this->property->id)->count())->toBe(2);
});
