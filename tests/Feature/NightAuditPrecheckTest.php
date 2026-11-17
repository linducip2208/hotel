<?php

// Pre-check coverage for App\Services\Accounting\NightAuditService::precheck.
// Pola setup mengikuti tests/Feature/NightAuditEdgeTest.php.

use App\Models\CashierShift;
use App\Models\Folio;
use App\Models\Guest;
use App\Models\Property;
use App\Models\RatePlan;
use App\Models\Reservation;
use App\Models\ReservationRoom;
use App\Models\RoomType;
use App\Models\User;
use App\Services\Accounting\NightAuditService;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Audit Precheck Hotel', 'slug' => 'audit-precheck-hotel',
        'region_code' => 'ID-JK', 'total_rooms' => 10, 'is_active' => true,
    ]);
    $this->rt = RoomType::create([
        'property_id' => $this->property->id,
        'name' => 'Standard', 'code' => 'STD', 'slug' => 'std-na-precheck',
        'base_rate' => 500000, 'max_occupancy' => 2, 'is_active' => true,
    ]);
    $this->rp = RatePlan::create([
        'property_id' => $this->property->id,
        'name' => 'BAR', 'code' => 'BAR', 'is_active' => true,
    ]);
    $this->guest = Guest::create(['first_name' => 'Tamu', 'property_id' => $this->property->id]);

    $this->svc = app(NightAuditService::class);
    $this->auditDate = '2026-09-01';
});

// Helper lokal file ini (nama unik agar tidak bentrok dengan helper
// naReservation()/naeReservation() yang dimuat Pest dalam satu proses).
function napReservation(array $override = [], bool $withOpenFolio = true): Reservation
{
    $p = test()->property;
    $rt = test()->rt;
    $rp = test()->rp;
    $g = test()->guest;

    $res = Reservation::create(array_merge([
        'property_id' => $p->id,
        'ref' => 'HMS-NAP-'.uniqid(),
        'primary_guest_id' => $g->id,
        'status' => 'checked_in',
        'check_in' => '2026-09-01',
        'check_out' => '2026-09-02',
        'nights' => 1,
        'adults' => 1,
        'grand_total' => 500000,
    ], $override));

    ReservationRoom::create([
        'reservation_id' => $res->id,
        'room_type_id' => $rt->id,
        'rate_plan_id' => $rp->id,
        'check_in' => '2026-09-01',
        'check_out' => '2026-09-02',
        'subtotal' => 500000,
    ]);

    if ($withOpenFolio) {
        Folio::create([
            'property_id' => $p->id,
            'reservation_id' => $res->id,
            'folio_no' => 'F-NAP-'.$res->id,
            'type' => 'guest',
            'status' => 'open',
        ]);
    }

    return $res;
}

it('reports an open cashier shift as a warning', function () {
    $cashier = User::create([
        'name' => 'Kasir Satu',
        'email' => 'kasir1-'.uniqid().'@example.test',
        'password' => bcrypt('password'),
    ]);
    CashierShift::create([
        'property_id' => $this->property->id,
        'cashier_id' => $cashier->id,
        'opened_at' => now(),
        'closed_at' => null,
        'opening_float' => 0,
    ]);

    $issues = $this->svc->precheck($this->property, new DateTime($this->auditDate));

    $shiftIssues = array_values(array_filter(
        $issues,
        fn ($i) => ($i['label'] ?? '') === 'Sesi kasir masih terbuka'
    ));

    expect($shiftIssues)->toHaveCount(1)
        ->and($shiftIssues[0]['severity'])->toBe('warning');
});

it('reports a checked-in reservation without an open folio as an error', function () {
    napReservation([], false);

    $issues = $this->svc->precheck($this->property, new DateTime($this->auditDate));

    $folioIssues = array_values(array_filter(
        $issues,
        fn ($i) => ($i['label'] ?? '') === 'Reservasi in-house tanpa folio terbuka'
    ));

    expect($folioIssues)->toHaveCount(1)
        ->and($folioIssues[0]['severity'])->toBe('error');
});

it('returns an empty list when there is nothing to flag', function () {
    napReservation([], true);

    $issues = $this->svc->precheck($this->property, new DateTime($this->auditDate));

    expect($issues)->toBe([]);
});
