<?php

use App\Models\ApBill;
use App\Models\ApSupplier;
use App\Models\Folio;
use App\Models\FolioCharge;
use App\Models\OwnerDistribution;
use App\Models\OwnerStatement;
use App\Models\Property;
use App\Models\PropertyOwner;
use App\Models\User;
use App\Services\Finance\OwnerPortalService;

function makeOwnerProperty(string $suffix, array $overrides = []): Property
{
    return Property::create(array_merge([
        'name' => 'OS '.$suffix,
        'slug' => 'os-'.strtolower($suffix).'-hotel',
        'region_code' => 'ID-JK',
        'total_rooms' => 10,
        'is_active' => true,
    ], $overrides));
}

function makeOwnerUser(string $suffix, ?int $propertyId = null): User
{
    return User::create([
        'name' => 'Owner '.$suffix,
        'email' => 'owner-'.strtolower($suffix).'@example.com',
        'password' => bcrypt('password-password'),
        'property_id' => $propertyId,
    ]);
}

function seedMonthlyTurnover(Property $property, string $folioNo, float $revenue, float $expense, string $day = null): void
{
    $date = $day ?? now()->startOfMonth()->toDateString();

    $folio = Folio::create(['property_id' => $property->id, 'folio_no' => $folioNo, 'status' => 'open']);
    FolioCharge::create([
        'folio_id' => $folio->id,
        'property_id' => $property->id,
        'charge_date' => $date,
        'description' => 'Room',
        'category' => 'room',
        'qty' => 1,
        'unit_price' => $revenue,
        'amount' => $revenue,
    ]);

    if ($expense > 0) {
        $supplier = ApSupplier::create(['property_id' => $property->id, 'name' => 'Supplier '.$folioNo]);
        ApBill::create([
            'property_id' => $property->id,
            'supplier_id' => $supplier->id,
            'bill_no' => 'BILL-'.$folioNo,
            'issued_at' => $date,
            'due_at' => $date,
            'subtotal' => $expense,
            'grand_total' => $expense,
            'balance' => $expense,
            'status' => 'open',
        ]);
    }
}

it('builds a monthly statement with revenue, expense and net', function () {
    $property = makeOwnerProperty('STMT');
    $period = now()->format('Y-m');

    seedMonthlyTurnover($property, 'F-OS-STMT', 1000000, 400000);

    $svc = app(OwnerPortalService::class);
    $summary = $svc->getFinancialSummary($property, $period);

    expect((float) $summary['total_revenue'])->toBe(1000000.0)
        ->and((float) $summary['total_expense'])->toBe(400000.0)
        ->and((float) $summary['nop'])->toBe(600000.0);

    // Statement bulanan model OwnerStatement: net = gross - mgmt_fee - expenses.
    $gross = 1000000;
    $mgmtPct = 20;
    $mgmtFee = $gross * $mgmtPct / 100;
    $statement = OwnerStatement::create([
        'property_id' => $property->id,
        'room_id' => null,
        'owner_name' => 'Owner STMT',
        'year' => (int) now()->format('Y'),
        'month' => (int) now()->format('n'),
        'gross_revenue' => $gross,
        'mgmt_fee_pct' => $mgmtPct,
        'mgmt_fee_amount' => $mgmtFee,
        'expenses_total' => 400000,
        'net_payable_to_owner' => $gross - $mgmtFee - 400000,
        'status' => 'draft',
    ]);

    expect((float) $statement->fresh()->net_payable_to_owner)->toBe(400000.0)
        ->and((float) $statement->fresh()->gross_revenue)->toBe(1000000.0)
        ->and((float) $statement->fresh()->expenses_total)->toBe(400000.0);
});

it('splits net profit per owner ownership pct', function () {
    $property = makeOwnerProperty('SPLIT');
    $ownerA = makeOwnerUser('SPLITA', $property->id);
    $ownerB = makeOwnerUser('SPLITB', $property->id);
    PropertyOwner::create(['property_id' => $property->id, 'user_id' => $ownerA->id, 'ownership_pct' => 60]);
    PropertyOwner::create(['property_id' => $property->id, 'user_id' => $ownerB->id, 'ownership_pct' => 40]);

    seedMonthlyTurnover($property, 'F-OS-SPLIT', 1000000, 0);

    $svc = app(OwnerPortalService::class);
    $period = now()->format('Y-m');
    $rows = $svc->recordDistribution($property, $period);

    expect($rows)->toHaveCount(2);

    $byOwner = collect($rows)->keyBy('owner_user_id');
    expect((float) $byOwner[$ownerA->id]->distribution_amount)->toBe(600000.0)
        ->and((float) $byOwner[$ownerA->id]->distribution_pct)->toBe(60.0)
        ->and((float) $byOwner[$ownerB->id]->distribution_amount)->toBe(400000.0)
        ->and((float) $byOwner[$ownerB->id]->distribution_pct)->toBe(40.0)
        ->and((float) $byOwner[$ownerA->id]->total_revenue)->toBe(1000000.0)
        ->and((float) $byOwner[$ownerA->id]->net_profit)->toBe(1000000.0);
});

it('shows distributions only to the owner of the related property', function () {
    $propA = makeOwnerProperty('A');
    $propB = makeOwnerProperty('B');
    $ownerA = makeOwnerUser('A', $propA->id);
    $ownerB = makeOwnerUser('B', $propB->id);
    PropertyOwner::create(['property_id' => $propA->id, 'user_id' => $ownerA->id, 'ownership_pct' => 60]);
    PropertyOwner::create(['property_id' => $propB->id, 'user_id' => $ownerB->id, 'ownership_pct' => 50]);

    seedMonthlyTurnover($propA, 'F-OS-PA', 1000000, 0);
    // HH: nominal B dibuat berbeda agar tidak bertabrakan dengan angka A
    // (distribusi B = 50% x 2.500.000 = 1.250.000, unik di halaman A).
    seedMonthlyTurnover($propB, 'F-OS-PB', 2500000, 0);

    $svc = app(OwnerPortalService::class);
    $period = now()->format('Y-m');
    $svc->recordDistribution($propA, $period);
    $svc->recordDistribution($propB, $period);

    // Service scope: dashboard pemilik A hanya memuat distribusi miliknya.
    $data = $svc->getOwnerDashboard($ownerA, $propA);
    expect($data['distributions']->pluck('owner_user_id')->unique()->values()->all())->toBe([$ownerA->id])
        ->and($data['ownership_pct'])->toBe(60.0);

    // HTTP scope: portal pemilik A tidak membocorkan angka milik properti B.
    $this->actingAs($ownerA)->get(route('owner-portal.distributions'))
        ->assertOk()
        ->assertSee('Rp 600.000')
        ->assertDontSee('Rp 1.250.000');

    expect(
        OwnerDistribution::where('property_id', $propA->id)->where('owner_user_id', $ownerB->id)->count()
    )->toBe(0);
});
