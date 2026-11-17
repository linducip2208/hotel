<?php

use App\Models\Guest;
use App\Models\Property;
use App\Models\Reservation;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Ical Hotel', 'slug' => 'ical-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $this->guest = Guest::create([
        'property_id' => $this->property->id,
        'first_name' => 'Tamu', 'last_name' => 'Ical',
        'email' => 'tamu-ical@x.com', 'phone' => '08123456789',
    ]);
    $this->reservation = Reservation::create([
        'property_id' => $this->property->id,
        'ref' => 'ICAL-'.uniqid(),
        'primary_guest_id' => $this->guest->id,
        'check_in' => '2026-11-20',
        'check_out' => '2026-11-22',
        'nights' => 2, 'status' => 'confirmed', 'currency' => 'IDR',
    ]);
});

it('returns a valid text/calendar response containing the reservation event', function () {
    $response = $this->get(route('booking.ical', ['ref' => $this->reservation->ref]));

    $response->assertOk();
    $response->assertHeader('Content-Type', 'text/calendar; charset=utf-8');

    $body = $response->getContent();
    expect($body)->toContain('BEGIN:VCALENDAR')
        ->and($body)->toContain('END:VCALENDAR')
        ->and($body)->toContain('BEGIN:VEVENT')
        ->and($body)->toContain('END:VEVENT')
        ->and($body)->toContain('UID:booking-'.$this->reservation->ref.'@')
        ->and($body)->toContain('DTSTART;VALUE=DATE:20261120')
        ->and($body)->toContain('DTEND;VALUE=DATE:20261122');
});

it('does not export a cancelled reservation', function () {
    $cancelled = Reservation::create([
        'property_id' => $this->property->id,
        'ref' => 'ICAL-CXL-'.uniqid(),
        'primary_guest_id' => $this->guest->id,
        'check_in' => '2026-11-20',
        'check_out' => '2026-11-22',
        'nights' => 2, 'status' => 'cancelled', 'currency' => 'IDR',
        'cancelled_at' => now(),
    ]);

    // A cancelled stay must not be downloadable as a confirmed calendar event.
    $this->get(route('booking.ical', ['ref' => $cancelled->ref]))->assertNotFound();
});

it('uses correct UTC date format', function () {
    $response = $this->get(route('booking.ical', ['ref' => $this->reservation->ref]));

    $response->assertOk();

    $body = $response->getContent();

    // DTSTAMP must be a real UTC timestamp (RFC 5545 date-time with Z suffix).
    expect($body)->toMatch('/DTSTAMP:\d{8}T\d{6}Z/');

    preg_match('/DTSTAMP:(\d{8}T\d{6}Z)/', $body, $m);
    expect($m[1] ?? null)->not->toBeNull();
    $stated = \Carbon\Carbon::createFromFormat('Ymd\THis\Z', $m[1], 'UTC');
    expect(abs($stated->diffInSeconds(now('UTC'))))->toBeLessThan(300);

    // All-day stay boundaries: DATE values equal check-in / check-out days.
    expect($body)->toContain('DTSTART;VALUE=DATE:'.$this->reservation->fresh()->check_in->format('Ymd'))
        ->and($body)->toContain('DTEND;VALUE=DATE:'.$this->reservation->fresh()->check_out->format('Ymd'));
});
