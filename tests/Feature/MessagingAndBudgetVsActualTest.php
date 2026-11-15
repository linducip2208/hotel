<?php

use App\Models\ChartOfAccount;
use App\Models\Guest;
use App\Models\Property;
use App\Services\Accounting\JournalPoster;
use App\Services\Comm\GuestMessagingService;
use App\Services\Reports\BudgetVsActualService;

it('threads inbound guest messages and tracks unread counts', function () {
    $property = Property::create(['name' => 'MSG', 'slug' => 'msg-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true]);
    $guest = Guest::create(['property_id' => $property->id, 'first_name' => 'T', 'email' => 't@x.com']);
    $svc = app(GuestMessagingService::class);

    $thread = $svc->getOrCreateThread($property->id, $guest->id);
    $same = $svc->getOrCreateThread($property->id, $guest->id);
    expect($same->id)->toBe($thread->id); // idempoten per guest

    $svc->sendMessage($thread->id, 'inbound', 'guest', 'hotel', 'Kamar AC-nya kurang dingin');
    $svc->sendMessage($thread->id, 'outbound', 'hotel', 'guest', 'Baik, teknisi kami kirim sekarang');
    expect($svc->getUnreadCount($property->id))->toBe(1);

    expect($svc->getThreadMessages($thread->id))->toHaveCount(2);
    $svc->markThreadRead($thread->id);
    expect($svc->getUnreadCount($property->id))->toBe(0);

    $svc->closeThread($thread->id);
    expect($thread->fresh()->status)->toBe('closed');
});

it('compares budget vs actual from posted journals', function () {
    $property = Property::create(['name' => 'BVA', 'slug' => 'bva-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true]);
    $rev = ChartOfAccount::create(['property_id' => $property->id, 'code' => '4-1010', 'name' => 'Revenue', 'type' => 'revenue', 'normal_balance' => 'credit', 'is_active' => true]);
    $cash = ChartOfAccount::create(['property_id' => $property->id, 'code' => '1-1010', 'name' => 'Kas', 'type' => 'asset', 'normal_balance' => 'debit', 'is_active' => true]);

    $period = \App\Models\BudgetPeriod::create(['property_id' => $property->id, 'year' => (int) now()->year, 'status' => 'draft']);
    \App\Models\BudgetLine::create(['budget_period_id' => $period->id, 'account_id' => $rev->id, 'month' => (int) now()->month, 'amount' => 50000000]);

    app(JournalPoster::class)->post($property->id, 'Revenue bulan berjalan', [
        ['account_code' => '1-1010', 'debit' => 30000000, 'credit' => 0],
        ['account_code' => '4-1010', 'debit' => 0, 'credit' => 30000000],
    ]);

    $report = app(BudgetVsActualService::class)->report($property, (int) now()->year, (int) now()->month);
    expect($report['rows'])->toHaveCount(1)
        ->and($report['rows'][0]['budget'])->toBe(50000000.0)
        ->and($report['rows'][0]['actual'])->toBe(30000000.0)
        ->and($report['rows'][0]['variance'])->toBe(-20000000.0)
        ->and($report['rows'][0]['variance_pct'])->toBe(-40.0);
});
