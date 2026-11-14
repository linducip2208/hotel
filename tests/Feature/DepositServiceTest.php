<?php

use App\Models\Deposit;
use App\Models\Property;
use App\Services\Finance\DepositService;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Deposit Hotel', 'slug' => 'deposit-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $this->svc = app(DepositService::class);
});

it('receives a deposit as held', function () {
    $d = $this->svc->receive($this->property, ['amount' => 500000, 'payment_method' => 'cash']);
    expect($d->status)->toBe('held')->and((float) $d->amount)->toBe(500000.0);
});

it('tracks partial then full refund', function () {
    $d = $this->svc->receive($this->property, ['amount' => 500000]);
    $d = $this->svc->refund($d, 200000, 'cash', 'early checkout');
    expect($d->status)->toBe('partially_refunded')->and((float) $d->refunded_amount)->toBe(200000.0);

    $d = $this->svc->refund($d, 300000, 'cash');
    expect($d->status)->toBe('fully_refunded')->and((float) $d->refunded_amount)->toBe(500000.0);
});

it('forfeits a no-show guarantee with reason', function () {
    $d = $this->svc->receive($this->property, ['amount' => 250000, 'deposit_type' => 'guarantee']);
    $d = $this->svc->forfeit($d, 'no-show, non-refundable rate');
    expect($d->status)->toBe('forfeited')->and($d->forfeiture_reason)->toContain('no-show');
});

it('reports held/refunded/forfeited stats', function () {
    $a = $this->svc->receive($this->property, ['amount' => 500000]);
    $b = $this->svc->receive($this->property, ['amount' => 300000]);
    $this->svc->refund($a, 500000, 'cash');
    $this->svc->forfeit($b, 'damage charge');

    $stats = $this->svc->getStats($this->property);
    expect((float) $stats['total_held'])->toBe(0.0)
        ->and((float) $stats['refunded_this_month'])->toBe(500000.0)
        ->and((float) $stats['forfeited_this_month'])->toBe(300000.0)
        ->and($stats['total_active'])->toBe(0);
    expect(Deposit::where('property_id', $this->property->id)->count())->toBe(2);
});
