<?php

use App\Models\Property;
use App\Models\User;
use App\Services\Fo\CashierShiftService;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Var A', 'slug' => 'var-a-'.uniqid(), 'region_code' => 'ID-JK', 'total_rooms' => 1, 'is_active' => true,
    ]);
    $this->propertyB = Property::create([
        'name' => 'Var B', 'slug' => 'var-b-'.uniqid(), 'region_code' => 'ID-BD', 'total_rooms' => 1, 'is_active' => true,
    ]);
    $this->user = User::create([
        'name' => 'Cashier A', 'email' => 'vara-'.uniqid().'@x.com', 'password' => bcrypt('x'),
        'property_id' => $this->property->id, 'is_active' => true,
    ]);
    app()->instance('current_property', $this->property);
});

it('records over (surplus) cash variance on close', function () {
    $svc = app(CashierShiftService::class);
    $shift = $svc->open($this->user, 100000);
    $svc->close($shift, 150000, 'Over test');
    $shift->refresh();

    expect((float) $shift->expected_cash)->toEqual(100000.0);
    expect((float) $shift->actual_cash)->toEqual(150000.0);
    expect((float) $shift->cash_variance)->toEqual(50000.0);
    expect($shift->closed_at)->not->toBeNull();
});

it('records short (negative) cash variance on close', function () {
    $svc = app(CashierShiftService::class);
    $shift = $svc->open($this->user, 100000);
    $svc->close($shift, 70000, 'Short test');
    $shift->refresh();

    expect((float) $shift->expected_cash)->toEqual(100000.0);
    expect((float) $shift->actual_cash)->toEqual(70000.0);
    expect((float) $shift->cash_variance)->toEqual(-30000.0);
    expect($shift->closed_at)->not->toBeNull();
});

it('rejects opening a second shift while one is still open', function () {
    $svc = app(CashierShiftService::class);
    $first = $svc->open($this->user, 100000);

    expect(fn () => $svc->open($this->user, 50000))->toThrow(Exception::class);

    expect($first->fresh()->closed_at)->toBeNull();
});

it('does not list another property shifts on index', function () {
    $otherCashier = User::create([
        'name' => 'ZZZ OtherProp Cashier', 'email' => 'varb-'.uniqid().'@x.com', 'password' => bcrypt('x'),
        'property_id' => $this->propertyB->id, 'is_active' => true,
    ]);
    app(CashierShiftService::class)->open($otherCashier, 999000);

    $this->actingAs($this->user);
    $response = $this->get(route('panel.fo.shifts.index'));

    $response->assertOk();
    $response->assertDontSee('ZZZ OtherProp Cashier');
});

it('does not expose another property shift detail', function () {
    $otherCashier = User::create([
        'name' => 'Cashier B', 'email' => 'varb2-'.uniqid().'@x.com', 'password' => bcrypt('x'),
        'property_id' => $this->propertyB->id, 'is_active' => true,
    ]);
    $shiftB = app(CashierShiftService::class)->open($otherCashier, 1000);

    $this->actingAs($this->user);
    $this->get(route('panel.fo.shifts.show', $shiftB->id))->assertNotFound();
});
