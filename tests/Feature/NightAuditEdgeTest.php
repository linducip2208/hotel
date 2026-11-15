<?php

// Edge-case coverage for App\Services\Accounting\NightAuditService.
// Pola setup mengikuti tests/Feature/NightAuditServiceTest.php.
// BUG yang terdokumentasi di sini DILAPORKAN TANPA DIPERBAIKI
// (lihat ringkasan run di akhir file).

use App\Models\ChartOfAccount;
use App\Models\Folio;
use App\Models\Guest;
use App\Models\JournalEntry;
use App\Models\NightAudit;
use App\Models\Property;
use App\Models\RatePlan;
use App\Models\Reservation;
use App\Models\ReservationRoom;
use App\Models\Room;
use App\Models\RoomType;
use App\Services\Accounting\NightAuditService;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Audit Edge Hotel', 'slug' => 'audit-edge-hotel',
        'region_code' => 'ID-JK', 'total_rooms' => 10, 'is_active' => true,
    ]);
    $this->rt = RoomType::create([
        'property_id' => $this->property->id,
        'name' => 'Standard', 'code' => 'STD', 'slug' => 'std-na-edge',
        'base_rate' => 500000, 'max_occupancy' => 2, 'is_active' => true,
    ]);
    $this->rp = RatePlan::create([
        'property_id' => $this->property->id,
        'name' => 'BAR', 'code' => 'BAR', 'is_active' => true,
    ]);
    $this->guest = Guest::create(['first_name' => 'Tamu', 'property_id' => $this->property->id]);

    // COA accounts required by NightAuditService journal posting
    ChartOfAccount::create(['property_id' => $this->property->id, 'code' => '1-1100', 'name' => 'Piutang Tamu',    'type' => 'asset',     'normal_balance' => 'debit',  'is_active' => true]);
    ChartOfAccount::create(['property_id' => $this->property->id, 'code' => '4-1010', 'name' => 'Pendapatan Kamar', 'type' => 'revenue',   'normal_balance' => 'credit', 'is_active' => true]);
    ChartOfAccount::create(['property_id' => $this->property->id, 'code' => '4-2000', 'name' => 'Service Charge',  'type' => 'revenue',   'normal_balance' => 'credit', 'is_active' => true]);
    ChartOfAccount::create(['property_id' => $this->property->id, 'code' => '2-1100', 'name' => 'PB1 Payable',     'type' => 'liability', 'normal_balance' => 'credit', 'is_active' => true]);

    $this->svc = app(NightAuditService::class);
    $this->auditDate = '2026-09-01';
});

// Helper lokal file ini (nama unik agar tidak bentrok dengan naReservation()
// milik NightAuditServiceTest.php yang dimuat Pest dalam satu proses).
function naeReservation(array $override = [], array $roomOverride = [], bool $withFolio = true): Reservation
{
    $p = test()->property;
    $rt = test()->rt;
    $rp = test()->rp;
    $g = test()->guest;

    $res = Reservation::create(array_merge([
        'property_id' => $p->id,
        'ref' => 'HMS-NAE-'.uniqid(),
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
            'folio_no' => 'F-NAE-'.$res->id,
            'type' => 'guest',
            'status' => 'open',
        ]);
    }

    return $res;
}

it('charges a no-show penalty on the folio (edge: no-show penalty)', function () {
    $res = naeReservation([
        'status' => 'confirmed',
        'ref' => 'HMS-NAE-NS-'.uniqid(),
        'check_in' => $this->auditDate,
        'check_out' => '2026-09-02',
    ]);

    $this->svc->run($this->property, new DateTime($this->auditDate));

    $res = $res->fresh();

    // Status boleh berubah, tapi penalti kebijakan pembatalan wajib tercatat
    // (kolom cancellation_penalty, sebagaimana ReservationService::cancel())
    // dan terposting sebagai charge folio agar outstanding-nya benar.
    expect($res->status)->toBe('no_show')
        ->and((float) ($res->cancellation_penalty ?? 0))->toBeGreaterThan(0);

    $folio = $res->folios()->first();
    expect($folio)->not->toBeNull();
    expect(
        $folio->charges()
            ->where('is_void', false)
            ->where(fn ($q) => $q->where('category', 'other')
                ->orWhere('source_type', 'cancellation')
                ->orWhere('description', 'like', '%penalty%'))
            ->exists()
    )->toBeTrue('folio no-show harus memuat charge penalti pembatalan');
});

it('releases the room on no-show (edge: room freed)', function () {
    $room = Room::create([
        'property_id' => $this->property->id,
        'room_type_id' => $this->rt->id,
        'number' => '101',
        'fo_status' => 'occupied',
        'hk_status' => 'clean',
        'is_active' => true,
    ]);

    $res = naeReservation(
        [
            'status' => 'confirmed',
            'ref' => 'HMS-NAE-NSR-'.uniqid(),
            'check_in' => $this->auditDate,
            'check_out' => '2026-09-02',
        ],
        ['room_id' => $room->id]
    );

    $this->svc->run($this->property, new DateTime($this->auditDate));

    expect($res->fresh()->status)->toBe('no_show');
    // Kamar yang sudah di-assign ke reservasi no-show harus kembali vacant
    // agar bisa dijual lagi (state machine: occupied -> vacant/dirty,
    // sebagaimana ReservationService::checkOut()).
    expect($room->fresh()->fo_status)->toBe('vacant');
});

it('closes folio on early checkout (edge: departure on audit date)', function () {
    // Tamu checked-in yang check_out-nya tepat di tanggal audit
    // (early checkout / departure hari ini) dengan folio bersaldo nol.
    $res = naeReservation([
        'status' => 'checked_in',
        'ref' => 'HMS-NAE-ECO-'.uniqid(),
        'check_in' => '2026-08-31',
        'check_out' => $this->auditDate,
        'nights' => 1,
    ]);

    $this->svc->run($this->property, new DateTime($this->auditDate));

    // Departure harus diproses: reservasi keluar dari checked_in dan
    // folio yang sudah lunas ikut ditutup — tidak boleh menggantung open.
    expect($res->fresh()->status)->not->toBe('checked_in');
    expect($res->folios()->first()->fresh()->status)->toBe('closed');
});

it('rejects a duplicate audit on the same date (edge: idempotent re-run)', function () {
    $res = naeReservation();

    $first = $this->svc->run($this->property, new DateTime($this->auditDate));
    $second = $this->svc->run($this->property, new DateTime($this->auditDate));

    // Audit ganda di tanggal sama harus ditolak / idempoten: satu record,
    // charge malam itu hanya terposting sekali, jurnal agregat hanya satu.
    expect($second->id)->toBe($first->id)
        ->and($second->status)->toBe('completed')
        ->and(NightAudit::where('property_id', $this->property->id)
            ->whereDate('audit_date', $this->auditDate)->count())->toBe(1);

    $folio = $res->folios()->first();
    expect($folio->charges()->where('source_type', 'night_audit')->where('is_void', false)->count())
        ->toBeGreaterThan(0, 'run pertama harus memposting charge malam berjalan');
    expect($folio->charges()->where('source_type', 'night_audit')->where('is_void', false)
        ->where('category', 'room')->count())->toBe(1, 'run kedua tidak boleh memposting ulang room charge');

    expect(JournalEntry::where('property_id', $this->property->id)
        ->where('source_type', 'night_audit')->count())->toBe(1);
});
