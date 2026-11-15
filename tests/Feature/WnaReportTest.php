<?php

use App\Models\Guest;
use App\Models\Property;
use App\Models\Reservation;
use App\Models\WnaLog;
use App\Services\Compliance\WnaReporter;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'WNA Hotel', 'slug' => 'wna-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $this->svc = app(WnaReporter::class);

    $property = $this->property;
    $this->makeReservation = function (array $guestAttrs, string $ref, string $checkIn, string $checkOut) use ($property) {
        $guest = Guest::create(array_merge([
            'property_id' => $property->id,
            'first_name' => 'John',
            'last_name' => 'Doe',
        ], $guestAttrs));

        return Reservation::create([
            'property_id' => $property->id,
            'ref' => $ref,
            'primary_guest_id' => $guest->id,
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'nights' => 2,
            'status' => 'checked_in',
            'checked_in_at' => now(),
        ]);
    };
});

it('logs a foreign guest in the WNA log on check-in', function () {
    $res = ($this->makeReservation)([
        'country' => 'US', 'nationality' => 'US',
        'id_type' => 'passport', 'id_number' => 'X1234567',
        'id_expires_at' => '2030-01-01',
    ], 'WNA-0001', '2026-03-10', '2026-03-12');

    $this->svc->captureFromReservation($res->fresh('primaryGuest'));

    $log = WnaLog::where('reservation_id', $res->id)->first();
    expect($log)->not->toBeNull()
        ->and($log->guest_id)->toBe($res->primary_guest_id)
        ->and($log->property_id)->toBe($this->property->id)
        ->and($log->passport_no)->toBe('X1234567')
        ->and($log->nationality)->toBe('US')
        ->and($log->check_in_date->toDateString())->toBe('2026-03-10')
        ->and($log->check_out_date->toDateString())->toBe('2026-03-12')
        ->and($log->passport_expires_at->toDateString())->toBe('2030-01-01');
});

it('does not log a domestic guest', function () {
    $res = ($this->makeReservation)([
        'country' => 'ID', 'nationality' => 'ID',
        'id_type' => 'ktp', 'id_number' => '3174050101900001',
    ], 'WNA-0002', '2026-03-10', '2026-03-12');

    $this->svc->captureFromReservation($res->fresh('primaryGuest'));

    expect(WnaLog::where('reservation_id', $res->id)->count())->toBe(0);
});

it('does not duplicate the WNA log on repeated capture', function () {
    $res = ($this->makeReservation)([
        'country' => 'US', 'nationality' => 'US',
        'id_type' => 'passport', 'id_number' => 'X7654321',
    ], 'WNA-0003', '2026-03-10', '2026-03-12');

    $this->svc->captureFromReservation($res->fresh('primaryGuest'));
    $this->svc->captureFromReservation($res->fresh('primaryGuest'));

    expect(WnaLog::where('reservation_id', $res->id)->count())->toBe(1);
});

it('exports the correct monthly period', function () {
    $a = ($this->makeReservation)([
        'first_name' => 'Alice', 'country' => 'US', 'nationality' => 'US',
        'id_type' => 'passport', 'id_number' => 'A1111111',
    ], 'WNA-0101', '2026-03-05', '2026-03-07');
    $b = ($this->makeReservation)([
        'first_name' => 'Bob', 'country' => 'GB', 'nationality' => 'GB',
        'id_type' => 'passport', 'id_number' => 'B2222222',
    ], 'WNA-0102', '2026-03-20', '2026-03-22');
    $c = ($this->makeReservation)([
        'first_name' => 'Cara', 'country' => 'AU', 'nationality' => 'AU',
        'id_type' => 'passport', 'id_number' => 'C3333333',
    ], 'WNA-0103', '2026-04-02', '2026-04-04');

    foreach ([$a, $b, $c] as $res) {
        $this->svc->captureFromReservation($res->fresh('primaryGuest'));
    }

    $csv = $this->svc->exportMonth($this->property, 2026, 3);
    $lines = explode("\n", $csv);

    expect($lines[0])->toBe('passport_no,nationality,name,check_in,check_out,property')
        ->and(count($lines))->toBe(3)
        ->and($csv)->toContain('A1111111')
        ->and($csv)->toContain('B2222222')
        ->and($csv)->toContain('"Alice Doe"')
        ->and($csv)->toContain('2026-03-05')
        ->and($csv)->toContain('WNA Hotel')
        ->and($csv)->not->toContain('C3333333');
});
