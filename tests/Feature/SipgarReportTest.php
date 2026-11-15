<?php

use App\Models\Employee;
use App\Models\Guest;
use App\Models\Property;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\RoomType;
use App\Services\Indonesia\SipgarReportService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Sipgar Hotel', 'slug' => 'sipgar-hotel', 'region_code' => 'ID-JK',
        'star_rating' => 4, 'total_rooms' => 2, 'is_active' => true,
    ]);
    $this->roomType = RoomType::create([
        'property_id' => $this->property->id, 'code' => 'STD', 'name' => 'Standard',
        'slug' => 'std-sipgar', 'max_occupancy' => 2, 'base_rate' => 500000, 'is_active' => true,
    ]);
    foreach (['101', '102'] as $number) {
        Room::create([
            'property_id' => $this->property->id, 'room_type_id' => $this->roomType->id,
            'number' => $number, 'is_active' => true,
        ]);
    }

    $this->mkGuest = fn (string $country) => Guest::create([
        'property_id' => $this->property->id, 'first_name' => 'Sipgar',
        'last_name' => $country, 'country' => $country,
    ]);

    $this->mkReservation = fn (Guest $guest, string $checkIn, string $checkOut, float $total, string $status = 'confirmed') => Reservation::create([
        'property_id' => $this->property->id, 'ref' => 'SIPGAR-'.uniqid(),
        'primary_guest_id' => $guest->id,
        'check_in' => $checkIn, 'check_out' => $checkOut,
        'nights' => Carbon::parse($checkIn)->diffInDays(Carbon::parse($checkOut)),
        'adults' => 1, 'status' => $status,
        'total_room' => $total, 'grand_total' => $total, 'balance' => $total, 'currency' => 'IDR',
    ]);

    $this->svc = app(SipgarReportService::class);
    $this->month = Carbon::create(2026, 5, 1)->startOfMonth();
});

it('generates BPS report consistent with reservation data', function () {
    Employee::create([
        'property_id' => $this->property->id, 'employee_no' => 'EMP-SIP-1',
        'first_name' => 'Aktif', 'position' => 'FO', 'department' => 'Front Office',
        'joined_at' => '2025-01-01', 'basic_salary' => 5000000, 'is_active' => true,
    ]);
    Employee::create([
        'property_id' => $this->property->id, 'employee_no' => 'EMP-SIP-2',
        'first_name' => 'Keluar', 'position' => 'HK', 'department' => 'Housekeeping',
        'joined_at' => '2025-01-01', 'basic_salary' => 4000000, 'is_active' => false,
    ]);

    ($this->mkReservation)(($this->mkGuest)('ID'), '2026-05-05', '2026-05-07', 1000000);
    ($this->mkReservation)(($this->mkGuest)('US'), '2026-05-10', '2026-05-13', 2000000);
    // Reservasi batal wajib dikecualikan dari semua angka.
    ($this->mkReservation)(($this->mkGuest)('ID'), '2026-05-15', '2026-05-17', 5000000, 'cancelled');

    $report = $this->svc->generateMonthlyReport($this->property->id, $this->month);

    // 2 kamar x 31 hari = 62 room nights; terisi 2 + 3 = 5 malam.
    expect($report['total_rooms'])->toBe(2)
        ->and($report['total_room_nights'])->toBe(62)
        ->and($report['occupied_room_nights'])->toEqual(5)
        ->and($report['occupancy_pct'])->toEqual(round(5 / 62 * 100, 2))
        ->and($report['domestic_guests'])->toBe(1)
        ->and($report['foreign_guests'])->toBe(1)
        ->and($report['total_guests'])->toBe(2)
        ->and((float) $report['total_revenue'])->toEqual(3000000.0)
        ->and($report['employee_count'])->toBe(1)
        ->and($report['report_month'])->toBe('2026-05');
});

it('returns zeros without error for an empty period', function () {
    $report = $this->svc->generateMonthlyReport($this->property->id, Carbon::create(2026, 6, 1)->startOfMonth());

    expect($report['total_rooms'])->toBe(2)
        ->and($report['total_room_nights'])->toBe(60)
        ->and($report['occupied_room_nights'])->toBe(0)
        ->and($report['occupancy_pct'])->toEqual(0)
        ->and($report['domestic_guests'])->toBe(0)
        ->and($report['foreign_guests'])->toBe(0)
        ->and($report['total_guests'])->toBe(0)
        ->and((float) $report['total_revenue'])->toEqual(0.0)
        ->and($report['employee_count'])->toBe(0);
});
