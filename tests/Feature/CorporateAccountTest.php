<?php

use App\Models\CorporateAccount;
use App\Models\CorporateBooking;
use App\Models\Guest;
use App\Models\Property;
use App\Models\Reservation;
use App\Services\Sales\CorporateAccountService;

beforeEach(function () {
    // Shim portabilitas untuk test sqlite: performanceReport memakai
    // MONTH(created_at) khas-MySQL (lihat CorporateAccountService.php:100).
    $pdo = DB::connection()->getPdo();
    if (method_exists($pdo, 'sqliteCreateFunction')) {
        $pdo->sqliteCreateFunction('MONTH', fn ($d) => (int) Carbon\Carbon::parse($d)->format('n'));
    }

    $this->property = Property::create([
        'name' => 'Corporate Service Hotel', 'slug' => 'corporate-service-hotel',
        'region_code' => 'ID-JK', 'total_rooms' => 10, 'is_active' => true,
    ]);
    $this->svc = app(CorporateAccountService::class);
});

function corpAccount(Property $property, string $name): CorporateAccount
{
    return CorporateAccount::create([
        'property_id' => $property->id,
        'company_name' => $name,
        'status' => 'active',
    ]);
}

function corpReservation(Property $property, string $checkIn, string $checkOut, string $status = 'confirmed'): Reservation
{
    $guest = Guest::create(['first_name' => 'Corp Guest']);
    $nights = (int) \Carbon\Carbon::parse($checkIn)->diffInDays(\Carbon\Carbon::parse($checkOut));

    return Reservation::create([
        'property_id' => $property->id,
        'ref' => 'CORP-'.uniqid(),
        'primary_guest_id' => $guest->id,
        'source' => 'corporate',
        'check_in' => $checkIn,
        'check_out' => $checkOut,
        'nights' => $nights,
        'status' => $status,
        'total_room' => 500000 * $nights,
    ]);
}

function corpBooking(Property $property, CorporateAccount $account, Reservation $reservation, float $rate, float $discount = 0.0): CorporateBooking
{
    return CorporateBooking::create([
        'property_id' => $property->id,
        'corporate_account_id' => $account->id,
        'reservation_id' => $reservation->id,
        'booking_source' => 'direct',
        'rate_applied' => $rate,
        'discount_amount' => $discount,
    ]);
}

it('aggregates revenue, discount and nights per corporate account', function () {
    $a = corpAccount($this->property, 'PT Maju Terus');
    $b = corpAccount($this->property, 'PT Jalan Sendiri');

    corpBooking($this->property, $a,
        corpReservation($this->property, now()->addDays(1)->toDateString(), now()->addDays(3)->toDateString()),
        1000000, 100000); // 2 malam
    corpBooking($this->property, $a,
        corpReservation($this->property, now()->addDays(5)->toDateString(), now()->addDays(6)->toDateString()),
        500000); // 1 malam
    corpBooking($this->property, $b,
        corpReservation($this->property, now()->addDays(7)->toDateString(), now()->addDays(9)->toDateString()),
        1000000); // milik akun lain, 2 malam

    $reportA = $this->svc->performanceReport($a);
    $reportB = $this->svc->performanceReport($b);

    expect($reportA['total_bookings'])->toBe(2)
        ->and((float) $reportA['total_revenue'])->toBe(1500000.0)
        ->and((float) $reportA['total_discount'])->toBe(100000.0)
        ->and((int) $reportA['total_nights'])->toBe(3)
        ->and($reportB['total_bookings'])->toBe(1)
        ->and((float) $reportB['total_revenue'])->toBe(1000000.0)
        ->and((int) $reportB['total_nights'])->toBe(2);
});

it('excludes cancelled reservations from performanceReport', function () {
    $a = corpAccount($this->property, 'PT Anti Batal');

    corpBooking($this->property, $a,
        corpReservation($this->property, now()->addDays(1)->toDateString(), now()->addDays(3)->toDateString()),
        1000000); // aktif: 2 malam
    corpBooking($this->property, $a,
        corpReservation($this->property, now()->addDays(8)->toDateString(), now()->addDays(10)->toDateString(), 'cancelled'),
        1000000); // dibatalkan: 2 malam, harus dikecualikan

    $report = $this->svc->performanceReport($a);

    expect($report['total_bookings'])->toBe(1)
        ->and((float) $report['total_revenue'])->toBe(1000000.0)
        ->and((int) $report['total_nights'])->toBe(2);
});

it('filters performanceReport by stay period', function () {
    $a = corpAccount($this->property, 'PT Tepat Periode');

    corpBooking($this->property, $a,
        corpReservation($this->property, now()->addDays(1)->toDateString(), now()->addDays(2)->toDateString()),
        500000); // dalam periode berjalan: 1 malam
    corpBooking($this->property, $a,
        corpReservation(
            $this->property,
            now()->subYear()->toDateString(),
            now()->subYear()->addDay()->toDateString()
        ),
        750000); // di luar periode (tahun lalu): 1 malam, harus dikecualikan

    $report = $this->svc->performanceReport($a);

    expect($report['total_bookings'])->toBe(1)
        ->and((float) $report['total_revenue'])->toBe(500000.0)
        ->and((int) $report['total_nights'])->toBe(1);
});
