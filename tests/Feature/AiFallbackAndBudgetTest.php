<?php

use App\Models\BudgetLine;
use App\Models\BudgetPeriod;
use App\Models\ChartOfAccount;
use App\Models\Property;
use App\Models\User;
use App\Services\Ai\ConciergeService;
use App\Services\Ai\SentimentAnalyzer;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('concierge fails soft without provider and sentiment defaults to neutral', function () {
    $property = Property::create(['name' => 'AI', 'slug' => 'ai-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true]);

    $chat = app(ConciergeService::class)->chat($property, 'Halo, jam check-in?');
    expect($chat['ok'])->toBeFalse()->and($chat)->toHaveKey('error');

    expect(app(SentimentAnalyzer::class)->classify($property->id, 'Pelayanan luar biasa!'))->toBe('neutral');
});

it('opens the budget page (auto-creates draft period) and stores a line', function () {
    $this->seed(RolesAndPermissionsSeeder::class);
    $property = Property::create(['name' => 'BGT', 'slug' => 'bgt-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true]);
    $user = User::create(['name' => 'B', 'email' => 'b@x.com', 'password' => bcrypt('password-password'), 'property_id' => $property->id]);
    $user->assignRole('super_owner');
    $this->actingAs($user);
    $coa = ChartOfAccount::create(['property_id' => $property->id, 'code' => '4-1010', 'name' => 'Revenue', 'type' => 'revenue', 'normal_balance' => 'credit', 'is_active' => true]);

    $this->get(route('panel.finance.budget'))->assertOk();
    $period = BudgetPeriod::where('property_id', $property->id)->first();
    expect($period->status)->toBe('draft');

    $this->post(route('panel.finance.budget.store'), [
        'budget_period_id' => $period->id, 'account_id' => $coa->id, 'month' => 1, 'amount' => 50000000,
    ])->assertRedirect();
    // idempoten: simpan lagi bulan sama → tetap 1 baris
    $this->post(route('panel.finance.budget.store'), [
        'budget_period_id' => $period->id, 'account_id' => $coa->id, 'month' => 1, 'amount' => 55000000,
    ])->assertRedirect();
    expect(BudgetLine::where('budget_period_id', $period->id)->count())->toBe(1);
    expect((float) BudgetLine::first()->amount)->toBe(55000000.0);
});
