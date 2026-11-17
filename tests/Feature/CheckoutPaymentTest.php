<?php

// End-to-end publik checkout (service-level, mirror dari
// Public\BookingEngineController@checkout/@submit):
// ReservationService::create -> FolioService::postPayment (cash) ->
// JournalPoster::postFolioPayment (idempoten, tepat 1 jurnal) -> folio balance nol.

use App\Models\ChartOfAccount;
use App\Models\FolioPayment;
use App\Models\Inventory;
use App\Models\JournalEntry;
use App\Models\Property;
use App\Models\Rate;
use App\Models\RatePlan;
use App\Models\RoomType;
use App\Services\Accounting\JournalPoster;
use App\Services\Fo\FolioService;
use App\Services\Fo\ReservationService;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Checkout Hotel', 'slug' => 'checkout-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 10, 'is_active' => true,
    ]);
    $this->roomType = RoomType::create([
        'property_id' => $this->property->id, 'code' => 'STD', 'name' => 'Standard', 'slug' => 'standard',
        'max_occupancy' => 2, 'base_rate' => 500000, 'is_active' => true,
    ]);
    $this->ratePlan = RatePlan::create([
        'property_id' => $this->property->id, 'code' => 'BAR', 'name' => 'BAR', 'is_refundable' => true, 'is_active' => true,
    ]);
    foreach (range(0, 6) as $d) {
        $date = now()->addDays($d)->toDateString();
        Rate::create([
            'property_id' => $this->property->id, 'room_type_id' => $this->roomType->id,
            'rate_plan_id' => $this->ratePlan->id, 'date' => $date, 'amount' => 500000, 'currency' => 'IDR',
        ]);
        Inventory::create([
            'property_id' => $this->property->id, 'room_type_id' => $this->roomType->id,
            'date' => $date, 'total' => 5,
        ]);
    }
    // COA minimal untuk jurnal folio_payment (cash: debit 1-1010 / kredit 1-1100).
    foreach ([
        ['1-1010', 'Cash', 'asset', 'debit'],
        ['1-1020', 'Bank', 'asset', 'debit'],
        ['1-1100', 'Piutang Tamu', 'asset', 'debit'],
        ['6-1070', 'MDR', 'expense', 'debit'],
    ] as [$code, $name, $type, $balance]) {
        ChartOfAccount::create([
            'property_id' => $this->property->id, 'code' => $code, 'name' => $name,
            'type' => $type, 'normal_balance' => $balance, 'is_active' => true,
        ]);
    }
});

it('checkout cash payment settles folio with exactly one idempotent journal', function () {
    $reservation = app(ReservationService::class)->create([
        'property_id' => $this->property->id,
        'check_in' => now()->addDay()->toDateString(),
        'check_out' => now()->addDays(3)->toDateString(),
        'rooms' => [['room_type_id' => $this->roomType->id, 'rate_plan_id' => $this->ratePlan->id, 'adults' => 2]],
        'primary_guest' => ['first_name' => 'Checkout', 'email' => 'checkout@example.com'],
        'source' => 'direct',
    ]);

    $folio = $reservation->folios()->first();
    expect($folio)->not->toBeNull();

    $amount = (float) $folio->fresh()->balance;
    expect($amount)->toBeGreaterThan(0);

    $pay = app(FolioService::class)->postPayment($folio, ['amount' => $amount, 'method' => 'cash']);

    expect($pay->fresh()->status)->toBe(FolioPayment::STATUS_PAID)
        ->and((float) $folio->fresh()->balance)->toEqual(0.0)
        ->and(JournalEntry::where('source_type', 'folio_payment')->where('source_id', $pay->id)->count())->toBe(1);

    // Retry / double-post jurnal pembayaran yang sama tidak boleh menduplikasi entry.
    $poster = app(JournalPoster::class);
    $e1 = $poster->postFolioPayment($folio->fresh(), $pay);
    $e2 = $poster->postFolioPayment($folio->fresh(), $pay);

    expect($e1->id)->toBe($e2->id)
        ->and(JournalEntry::where('source_type', 'folio_payment')->where('source_id', $pay->id)->count())->toBe(1);
});
