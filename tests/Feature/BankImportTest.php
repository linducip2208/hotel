<?php

use App\Models\BankAccount;
use App\Models\BankStatement;
use App\Models\ChartOfAccount;
use App\Models\Property;
use App\Services\Accounting\BankReconciliationService;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Bank Import Hotel', 'slug' => 'bank-import-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $this->cash = ChartOfAccount::create(['property_id' => $this->property->id, 'code' => '1-1010', 'name' => 'Kas Bank', 'type' => 'asset', 'normal_balance' => 'debit', 'is_active' => true]);
    $this->account = BankAccount::create([
        'property_id' => $this->property->id, 'coa_account_id' => $this->cash->id,
        'bank_name' => 'BCA', 'account_no' => '9876543210', 'account_holder' => 'Hotel',
    ]);
    $this->svc = app(BankReconciliationService::class);
});

function writeTempCsv(array $rows): string
{
    $path = tempnam(sys_get_temp_dir(), 'stmt_').'.csv';
    $handle = fopen($path, 'w');
    fputcsv($handle, ['date', 'description', 'amount', 'balance', 'reference']);
    foreach ($rows as $row) {
        fputcsv($handle, $row);
    }
    fclose($handle);

    return $path;
}

it('imports a CSV statement and maps debit/credit correctly', function () {
    $path = writeTempCsv([
        ['2026-11-01', 'Transfer masuk tamu', '500000', '1500000', 'TRF-500'],
        ['2026-11-02', 'Bayar vendor', '-200000', '1300000', 'VND-200'],
    ]);

    try {
        $stmt = $this->svc->importBankStatement($path, $this->account->id);
    } finally {
        @unlink($path);
    }

    expect($stmt)->toBeInstanceOf(BankStatement::class)
        ->and($stmt->bank_account_id)->toBe($this->account->id)
        ->and($stmt->status)->toBe('imported');

    $lines = $stmt->lines()->orderBy('transaction_date')->get();
    expect($lines)->toHaveCount(2);

    // Kredit: amount positif -> credit, debit 0.
    expect((float) $lines[0]->credit)->toBe(500000.0)
        ->and((float) $lines[0]->debit)->toBe(0.0)
        ->and($lines[0]->reference_no)->toBe('TRF-500')
        ->and($lines[0]->description)->toBe('Transfer masuk tamu');

    // Debit: amount negatif -> debit abs, credit 0.
    expect((float) $lines[1]->debit)->toBe(200000.0)
        ->and((float) $lines[1]->credit)->toBe(0.0)
        ->and($lines[1]->reference_no)->toBe('VND-200');

    // Saldo: opening = balance pertama - amount pertama, closing = balance terakhir.
    expect((float) $stmt->fresh()->opening_balance)->toBe(1000000.0)
        ->and((float) $stmt->fresh()->closing_balance)->toBe(1300000.0);
});

it('rejects unknown file formats', function () {
    $path = tempnam(sys_get_temp_dir(), 'stmt_').'.txt';
    file_put_contents($path, "bukan format bank\n");

    try {
        $this->svc->importBankStatement($path, $this->account->id);
    } finally {
        @unlink($path);
    }

    // Seharusnya melempar sebelum sampai sini.
    expect(false)->toBeTrue('import file .txt seharusnya ditolak');
})->throws(RuntimeException::class, 'Unsupported file format');
