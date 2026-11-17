<?php

use App\Models\Folio;
use App\Models\Property;
use App\Models\User;
use App\Services\Fo\CashierShiftService;
use App\Services\Fo\FolioService;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'FullFlow', 'slug' => 'fullflow-'.uniqid(), 'region_code' => 'ID-JK', 'total_rooms' => 1, 'is_active' => true,
    ]);
    $this->cashier = User::create([
        'name' => 'Cashier Full', 'email' => 'full-'.uniqid().'@x.com', 'password' => bcrypt('x'),
        'property_id' => $this->property->id, 'is_active' => true,
    ]);
    app()->instance('current_property', $this->property);
    $this->folio = Folio::create([
        'property_id' => $this->property->id, 'folio_no' => 'F-FULL-'.uniqid(), 'status' => 'open',
    ]);
});

it('full flow: cash payment with shift_id counts toward expected cash on close', function () {
    $shifts = app(CashierShiftService::class);
    $shift = $shifts->open($this->cashier, 100000);

    $payment = app(FolioService::class)->postPayment($this->folio, [
        'amount' => 250000,
        'method' => 'cash',
        'shift_id' => $shift->id,
        'cashier_id' => $this->cashier->id,
    ]);

    // Payment must be linked to the shift that collected it.
    expect((int) $payment->fresh()->shift_id)->toBe($shift->id);

    $shifts->close($shift, 350000, 'Full flow close');
    $shift->refresh();

    expect((float) $shift->expected_cash)->toEqual(350000.0); // float + cash
    expect((float) $shift->actual_cash)->toEqual(350000.0);
    expect((float) $shift->cash_variance)->toEqual(0.0);
});

it('full flow: non-cash payments are excluded from expected cash', function () {
    $shifts = app(CashierShiftService::class);
    $shift = $shifts->open($this->cashier, 50000);

    app(FolioService::class)->postPayment($this->folio, [
        'amount' => 100000,
        'method' => 'cash',
        'shift_id' => $shift->id,
        'cashier_id' => $this->cashier->id,
    ]);
    app(FolioService::class)->postPayment($this->folio, [
        'amount' => 200000,
        'method' => 'qris',
        'shift_id' => $shift->id,
        'cashier_id' => $this->cashier->id,
    ]);

    $shifts->close($shift, 150000, 'Non-cash excluded');
    $shift->refresh();

    expect((float) $shift->expected_cash)->toEqual(150000.0); // float + cash only
    expect((float) $shift->cash_variance)->toEqual(0.0);
    expect($shift->breakdown['by_method']['cash']['total'] ?? null)->toEqual(100000.0);
    expect($shift->breakdown['by_method']['qris']['total'] ?? null)->toEqual(200000.0);
});
