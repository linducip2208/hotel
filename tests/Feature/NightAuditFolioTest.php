<?php

// Folio posting coverage for App\Services\Accounting\NightAuditService::run.
// Pola setup mengikuti tests/Feature/NightAuditEdgeTest.php.
// BUG yang ditemukan DILAPORKAN TANPA DIPERBAIKI (lihat ringkasan run).

use App\Models\ChartOfAccount;
use App\Models\Folio;
use App\Models\Guest;
use App\Models\JournalEntry;
use App\Models\Property;
use App\Models\RatePlan;
use App\Models\Reservation;
use App\Models\ReservationRoom;
use App\Models\RoomType;
use App\Services\Accounting\NightAuditService;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Audit Folio Hotel', 'slug' => 'audit-folio-hotel',
        'region_code' => 'ID-JK', 'total_rooms' => 10, 'is_active' => true,
    ]);
    $this->rt = RoomType::create([
        'property_id' => $this->property->id,
        'name' => 'Standard', 'code' => 'STD', 'slug' => 'std-na-folio',
        'base_rate' => 500000, 'max_occupancy' => 2, 'is_active' => true,
    ]);
    $this->rp = RatePlan::create([
        'property_id' => $this->property->id,
        'name' => 'BAR', 'code' => 'BAR', 'is_active' => true,
    ]);
    $this->guest = Guest::create(['first_name' => 'Tamu', 'property_id' => $this->property->id]);

    // COA accounts required by NightAuditService journal posting
    ChartOfAccount::create(['property_id' => $this->property->id, 'code' => '1-1100', 'name' => 'Piutang Tamu', 'type' => 'asset', 'normal_balance' => 'debit', 'is_active' => true]);
    ChartOfAccount::create(['property_id' => $this->property->id, 'code' => '4-1010', 'name' => 'Pendapatan Kamar', 'type' => 'revenue', 'normal_balance' => 'credit', 'is_active' => true]);
    ChartOfAccount::create(['property_id' => $this->property->id, 'code' => '4-2000', 'name' => 'Service Charge', 'type' => 'revenue', 'normal_balance' => 'credit', 'is_active' => true]);
    ChartOfAccount::create(['property_id' => $this->property->id, 'code' => '2-1100', 'name' => 'PB1 Payable', 'type' => 'liability', 'normal_balance' => 'credit', 'is_active' => true]);

    $this->svc = app(NightAuditService::class);
    $this->auditDate = '2026-09-01';
});

// Helper lokal file ini (nama unik agar tidak bentrok dengan naReservation()
// / naeReservation() yang dimuat Pest dalam satu proses).
function nafReservation(array $override = [], array $roomOverride = [], bool $withFolio = true): Reservation
{
    $p = test()->property;
    $rt = test()->rt;
    $rp = test()->rp;
    $g = test()->guest;

    $res = Reservation::create(array_merge([
        'property_id' => $p->id,
        'ref' => 'HMS-NAF-'.uniqid(),
        'primary_guest_id' => $g->id,
        'status' => 'checked_in',
        'check_in' => '2026-09-01',
        'check_out' => '2026-09-02',
        'nights' => 1,
        'adults' => 1,
        'grand_total' => 500000,
    ], $override));

    ReservationRoom::create(array_merge([
        'reservation_id' => $res->id,
        'room_type_id' => $rt->id,
        'rate_plan_id' => $rp->id,
        'check_in' => $res->check_in->format('Y-m-d'),
        'check_out' => $res->check_out->format('Y-m-d'),
        'subtotal' => 500000,
    ], $roomOverride));

    if ($withFolio) {
        Folio::create([
            'property_id' => $p->id,
            'reservation_id' => $res->id,
            'folio_no' => 'F-NAF-'.$res->id,
            'type' => 'guest',
            'status' => 'open',
        ]);
    }

    return $res;
}

it('posts room charge to in-house folio (folio: room charge)', function () {
    $res = nafReservation();

    $this->svc->run($this->property, new DateTime($this->auditDate));

    $folio = $res->folios()->first();
    expect($folio)->not->toBeNull();

    $charge = $folio->charges()
        ->where('category', 'room')
        ->where('source_type', 'night_audit')
        ->where('is_void', false)
        ->first();

    expect($charge)->not->toBeNull('run audit harus memposting room charge ke folio in-house')
        ->and((float) $charge->amount)->toBe(500000.0)
        ->and($charge->charge_date->format('Y-m-d'))->toBe($this->auditDate);
});

it('skips full-prepaid folio without double charging (folio: prepaid skip)', function () {
    $res = nafReservation();

    // Simulasi folio full-prepaid: seluruh biaya menginap sudah diposting
    // saat pembuatan reservasi (source_type=reservation_full).
    $folio = $res->folios()->first();
    $folio->charges()->create([
        'property_id' => $this->property->id,
        'charge_date' => $this->auditDate,
        'description' => 'Full stay prepaid',
        'category' => 'room',
        'qty' => 1,
        'unit_price' => 500000,
        'amount' => 500000,
        'source_type' => 'reservation_full',
        'source_ref' => $res->ref,
    ]);

    $this->svc->run($this->property, new DateTime($this->auditDate));

    // Folio prepaid harus dilewati: tidak ada charge night_audit tambahan.
    expect($folio->charges()->where('source_type', 'night_audit')->where('is_void', false)->count())
        ->toBe(0, 'folio full-prepaid tidak boleh di-charge ulang oleh night audit');
});

it('posts aggregate night_audit journal (folio: aggregate journal)', function () {
    nafReservation();

    $this->svc->run($this->property, new DateTime($this->auditDate));

    $entry = JournalEntry::where('property_id', $this->property->id)
        ->where('source_type', 'night_audit')
        ->first();

    expect($entry)->not->toBeNull('jurnal agregat night_audit harus terbentuk')
        ->and($entry->status)->toBe('posted')
        ->and(round((float) $entry->total_debit, 2))->toBe(round((float) $entry->total_credit, 2))
        ->and($entry->lines()->count())->toBe(4);
});
