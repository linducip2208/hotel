<?php

use App\Models\ApBill;
use App\Models\ApSupplier;
use App\Models\Folio;
use App\Models\FolioCharge;
use App\Models\Property;
use App\Models\PropertyOwner;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(RolesAndPermissionsSeeder::class);
});

function makeOwnerDashProperty(string $suffix): Property
{
    return Property::create([
        'name' => 'OwnerDash '.$suffix,
        'slug' => 'ownerdash-'.strtolower($suffix).'-hotel',
        'region_code' => 'ID-JK',
        'total_rooms' => 10,
        'is_active' => true,
    ]);
}

function makeOwnerDashUser(string $suffix, ?int $propertyId = null): User
{
    $user = User::create([
        'name' => 'OwnerDash '.$suffix,
        'email' => 'ownerdash-'.strtolower($suffix).'@example.com',
        'password' => bcrypt('password-password'),
        'property_id' => $propertyId,
    ]);
    $user->assignRole('super_owner');

    return $user;
}

function seedOwnerDashTurnover(Property $property, string $folioNo, float $revenue, float $expense): void
{
    $date = now()->startOfMonth()->toDateString();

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

it('returns 200 with matching revenue/expense summary for the property owner', function () {
    $property = makeOwnerDashProperty('HTTP');
    $owner = makeOwnerDashUser('HTTP', $property->id);
    PropertyOwner::create(['property_id' => $property->id, 'user_id' => $owner->id, 'ownership_pct' => 60]);

    seedOwnerDashTurnover($property, 'F-OD-HTTP', 1000000, 400000);

    $response = $this->actingAs($owner)->get(route('owner-portal.dashboard'));

    $response->assertOk();
    $summary = $response->viewData('summary');
    expect((float) $summary['total_revenue'])->toBe(1000000.0)
        ->and((float) $summary['total_expense'])->toBe(400000.0)
        ->and((float) $summary['nop'])->toBe(600000.0)
        ->and((float) $response->viewData('ownershipPct'))->toBe(60.0);
});

it('redirects guests to login', function () {
    $this->get(route('owner-portal.dashboard'))->assertRedirect('/login');
});

it('redirects users without a property to login', function () {
    $user = makeOwnerDashUser('NOPROP', null);

    $this->actingAs($user)->get(route('owner-portal.dashboard'))->assertRedirect('/login');
});

it('redirects or forbids users with a property but no ownership record', function () {
    $property = makeOwnerDashProperty('STRANGER');
    $stranger = makeOwnerDashUser('STRANGER', $property->id);

    $response = $this->actingAs($stranger)->get(route('owner-portal.dashboard'));

    expect($response->status())->toBeIn([302, 403]);
});
