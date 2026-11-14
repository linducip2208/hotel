<?php

use App\Models\ApBill;
use App\Models\ApSupplier;
use App\Models\FolioCharge;
use App\Models\Property;
use App\Models\PropertyOwner;
use App\Models\RateOverride;
use App\Models\RoomType;
use App\Models\User;
use App\Services\Finance\OwnerPortalService;
use App\Services\Revenue\AiRevenueAgentService;
use Carbon\Carbon;

beforeEach(function () {
    $this->property = Property::create(['name' => 'OWN', 'slug' => 'own-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 10, 'is_active' => true]);
    $this->owner = User::create(['name' => 'Owner', 'email' => 'owner@x.com', 'password' => bcrypt('password-password')]);
    PropertyOwner::create(['property_id' => $this->property->id, 'user_id' => $this->owner->id, 'ownership_pct' => 60]);
    $this->rt = RoomType::create(['property_id' => $this->property->id, 'code' => 'STD', 'name' => 'Standard', 'slug' => 'std-own', 'base_rate' => 500000, 'max_occupancy' => 2, 'is_active' => true]);
});

it('summarizes owner financials and splits distributions by ownership', function () {
    $folio = \App\Models\Folio::create(['property_id' => $this->property->id, 'folio_no' => 'F-OWN-1', 'status' => 'open']);
    FolioCharge::create(['folio_id' => $folio->id, 'property_id' => $this->property->id, 'charge_date' => now()->toDateString(), 'description' => 'Room', 'category' => 'room', 'qty' => 1, 'unit_price' => 1000000, 'amount' => 1000000]);
    $sup = ApSupplier::create(['property_id' => $this->property->id, 'name' => 'Vendor']);
    ApBill::create(['property_id' => $this->property->id, 'supplier_id' => $sup->id, 'bill_no' => 'B-OWN-1', 'issued_at' => now()->toDateString(), 'due_at' => now()->addMonth()->toDateString(), 'subtotal' => 400000, 'grand_total' => 400000, 'balance' => 400000]);

    $svc = app(OwnerPortalService::class);
    $summary = $svc->getFinancialSummary($this->property, now()->format('Y-m'));
    expect((float) $summary['total_revenue'])->toBe(1000000.0)
        ->and((float) $summary['total_expense'])->toBe(400000.0)
        ->and((float) $summary['gop'])->toBe(600000.0);

    $dist = $svc->calculateDistribution($this->property, now()->format('Y-m'));
    expect($dist['distributions'])->toHaveCount(1)
        ->and((float) $dist['distributions'][0]['distribution_amount'])->toBe(360000.0);

    $pnl = $svc->getMonthlyPnl($this->property, now()->format('Y-m'));
    expect((float) $pnl['room_revenue'])->toBe(1000000.0)
        ->and((float) $pnl['other_expense'])->toBe(400000.0)
        ->and((float) $pnl['noi'])->toBe(600000.0);
});

it('ai revenue agent fails soft without provider and applies valid overrides', function () {
    $svc = app(AiRevenueAgentService::class);
    $noProvider = $svc->analyze($this->property, Carbon::today());
    expect($noProvider)->toHaveKey('error');

    $applied = $svc->applyRecommendations($this->property, Carbon::today(), [
        ['room_type' => 'Standard', 'suggested_rate' => 650000, 'reason' => 'high demand'],
        ['room_type' => 'Tidak Ada', 'suggested_rate' => 999],
    ]);
    expect($applied)->toBe(1);
    $ov = RateOverride::where('property_id', $this->property->id)->first();
    expect((float) $ov->price)->toBe(650000.0)->and($ov->source)->toBe('dynamic');
});
