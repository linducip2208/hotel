<?php

use App\Models\BankAccount;
use App\Models\BankStatement;
use App\Models\BankStatementLine;
use App\Models\ChartOfAccount;
use App\Models\Property;
use App\Services\Accounting\BankReconciliationService;
use App\Services\Accounting\JournalPoster;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Bank Hotel', 'slug' => 'bank-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $this->cash = ChartOfAccount::create(['property_id' => $this->property->id, 'code' => '1-1010', 'name' => 'Kas Bank', 'type' => 'asset', 'normal_balance' => 'debit', 'is_active' => true]);
    $this->rev = ChartOfAccount::create(['property_id' => $this->property->id, 'code' => '4-1010', 'name' => 'Revenue', 'type' => 'revenue', 'normal_balance' => 'credit', 'is_active' => true]);
    $this->svc = app(BankReconciliationService::class);
});

function bankSetup(Property $property, ChartOfAccount $cash): array
{
    $account = BankAccount::create([
        'property_id' => $property->id, 'coa_account_id' => $cash->id,
        'bank_name' => 'BCA', 'account_no' => '1234567890', 'account_holder' => 'Hotel',
    ]);
    $stmt = BankStatement::create([
        'bank_account_id' => $account->id,
        'statement_date' => now()->toDateString(),
        'period_from' => now()->subDay()->toDateString(),
        'period_to' => now()->toDateString(),
        'opening_balance' => 0, 'closing_balance' => 1000000, 'status' => 'imported',
    ]);

    return [$account, $stmt];
}

it('auto-matches a bank credit to the posted cash journal (posted_at, not journal_date)', function () {
    // Jurnal kas 1jt hari ini via JournalPoster (posted_at = today).
    app(JournalPoster::class)->post($this->property->id, 'Settle', [
        ['account_code' => '1-1010', 'debit' => 1000000, 'credit' => 0],
        ['account_code' => '4-1010', 'debit' => 0, 'credit' => 1000000],
    ]);

    [, $stmt] = bankSetup($this->property, $this->cash);
    BankStatementLine::create([
        'statement_id' => $stmt->id, 'transaction_date' => now()->toDateString(),
        'description' => 'Transfer masuk tamu', 'credit' => 1000000, 'reference_no' => 'TRF-1',
    ]);

    $result = $this->svc->autoMatch($stmt->id);
    expect($result['matched'])->toBe(1)->and($result['unmatched'])->toBe(0)
        ->and($result['pairs'][0]['confidence'])->toBe('high');
    expect(BankStatementLine::first()->is_reconciled)->toBeTrue();
});

it('scores folio-payment matches: full match, suggestion, and bank-only', function () {
    $pay = \App\Models\FolioPayment::create([
        'folio_id' => \App\Models\Folio::create(['property_id' => $this->property->id, 'folio_no' => 'F-B-1', 'status' => 'open'])->id,
        'property_id' => $this->property->id, 'payment_date' => now()->toDateString(),
        'amount' => 500000, 'method' => 'transfer', 'gateway_payload' => ['reference' => 'TRF-500'],
    ]);

    $bank = collect([
        new BankStatementLine(['id' => 1, 'credit' => 500000, 'debit' => 0, 'transaction_date' => now(), 'reference_no' => 'TRF-500']),
        new BankStatementLine(['id' => 2, 'credit' => 500050, 'debit' => 0, 'transaction_date' => now()->addDays(5), 'reference_no' => 'ZZZ-9']),
    ]);
    $folios = collect([$pay]);

    $out = $this->svc->match($bank, $folios);
    expect($out['matched'])->toHaveCount(1)
        ->and($out['bank_only'])->toHaveCount(1)
        ->and($out['pms_only'])->toHaveCount(0);
});
