<?php

use App\Models\ChartOfAccount;
use App\Models\Property;
use App\Models\User;
use App\Services\Accounting\JournalPoster;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(RolesAndPermissionsSeeder::class);
    $this->property = Property::create([
        'name' => 'Report Hotel', 'slug' => 'report-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $this->user = User::create([
        'name' => 'Report Admin', 'email' => 'report-admin@x.com',
        'password' => bcrypt('password-password'), 'property_id' => $this->property->id,
    ]);
    $this->user->assignRole('super_owner');
    $this->actingAs($this->user);

    ChartOfAccount::create(['property_id' => $this->property->id, 'code' => '1-1010', 'name' => 'Kas', 'type' => 'asset', 'normal_balance' => 'debit', 'is_active' => true]);
    ChartOfAccount::create(['property_id' => $this->property->id, 'code' => '4-1010', 'name' => 'Room Revenue', 'type' => 'revenue', 'normal_balance' => 'credit', 'is_active' => true]);
    ChartOfAccount::create(['property_id' => $this->property->id, 'code' => '6-1010', 'name' => 'Gaji', 'type' => 'expense', 'normal_balance' => 'debit', 'is_active' => true]);

    app(JournalPoster::class)->post($this->property->id, 'Room revenue', [
        ['account_code' => '1-1010', 'debit' => 1000000, 'credit' => 0],
        ['account_code' => '4-1010', 'debit' => 0, 'credit' => 1000000],
    ]);
    app(JournalPoster::class)->post($this->property->id, 'Gaji', [
        ['account_code' => '6-1010', 'debit' => 400000, 'credit' => 0],
        ['account_code' => '1-1010', 'debit' => 0, 'credit' => 400000],
    ]);
});

it('renders trial balance with correct account balances', function () {
    $r = $this->get(route('panel.accounting.reports.tb'));
    $r->assertOk();
    // Kas: debit 1.000.000 - kredit 400.000 = 600.000
    $accounts = $r->viewData('accounts');
    $kas = $accounts->firstWhere('code', '1-1010');
    expect((float) $kas->balance)->toBe(600000.0);
});

it('renders profit and loss with revenue minus expense', function () {
    $r = $this->get(route('panel.accounting.reports.pl'));
    $r->assertOk();
    expect((float) $r->viewData('revenue'))->toBe(1000000.0)
        ->and((float) $r->viewData('expense'))->toBe(400000.0);
});

it('renders balance sheet with assets equal cash balance', function () {
    $r = $this->get(route('panel.accounting.reports.balance-sheet'));
    $r->assertOk();
    expect((float) $r->viewData('totalAssets'))->toBe(600000.0);
});

it('locks and unlocks an accounting period', function () {
    $this->post(route('panel.accounting.period.close'), ['year' => now()->year, 'month' => now()->month])
        ->assertRedirect();
    $this->assertDatabaseHas('accounting_periods', [
        'property_id' => $this->property->id, 'year' => now()->year, 'month' => now()->month, 'status' => 'locked',
    ]);

    $this->post(route('panel.accounting.period.unlock'), ['year' => now()->year, 'month' => now()->month])
        ->assertRedirect();
    $this->assertDatabaseHas('accounting_periods', [
        'property_id' => $this->property->id, 'year' => now()->year, 'month' => now()->month, 'status' => 'open',
    ]);
});
