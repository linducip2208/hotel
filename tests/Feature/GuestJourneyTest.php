<?php

use App\Models\Guest;
use App\Models\Property;
use App\Models\Reservation;
use App\Models\Review;
use App\Services\Analytics\GuestJourneyService;

beforeEach(function () {
    $this->property = Property::create(['name' => 'GJ Hotel', 'slug' => 'gj-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 10, 'is_active' => true]);
    $this->svc = new GuestJourneyService;
});

function makeJourneyReservation($property, string $name, string $email, string $ref, string $status): Reservation
{
    $g = Guest::create(['property_id' => $property->id, 'first_name' => $name, 'email' => $email]);

    return Reservation::create([
        'property_id' => $property->id, 'ref' => $ref, 'primary_guest_id' => $g->id,
        'check_in' => now(), 'check_out' => now()->addDays(2), 'nights' => 2, 'adults' => 1,
        'status' => $status, 'total_room' => 1000000, 'grand_total' => 1000000, 'balance' => 0, 'currency' => 'IDR',
    ]);
}

function journeyStage(array $funnel, string $name): array
{
    return collect($funnel['stages'])->firstWhere('name', $name);
}

function journeyDropoff(array $funnel, string $stage): ?array
{
    return collect($funnel['dropoffs'])->firstWhere('stage', $stage);
}

it('funnel search>book>checkin>checkout>review menghitung konversi tiap tahap', function () {
    makeJourneyReservation($this->property, 'Cancel', 'gj-cancel@x.com', 'GJ-001', 'cancelled');
    makeJourneyReservation($this->property, 'Booked', 'gj-booked@x.com', 'GJ-002', 'confirmed');
    makeJourneyReservation($this->property, 'InHouse', 'gj-inhouse@x.com', 'GJ-003', 'checked_in');
    $out1 = makeJourneyReservation($this->property, 'OutOne', 'gj-out1@x.com', 'GJ-004', 'checked_out');
    $out2 = makeJourneyReservation($this->property, 'OutTwo', 'gj-out2@x.com', 'GJ-005', 'checked_out');
    Review::create([
        'property_id' => $this->property->id, 'reservation_id' => $out2->id,
        'guest_id' => $out2->primary_guest_id, 'rating' => 5, 'comment' => 'Mantap',
    ]);

    $funnel = $this->svc->getFunnel($this->property);

    // search=5 > book=4 > checkin=3 > checkout=2 > review=1
    expect(journeyStage($funnel, 'Pencarian')['count'])->toBe(5);
    expect(journeyStage($funnel, 'Booking')['count'])->toBe(4);
    expect(journeyStage($funnel, 'Check-in')['count'])->toBe(3);
    expect(journeyStage($funnel, 'Check-out')['count'])->toBe(2);
    expect(journeyStage($funnel, 'Ulasan')['count'])->toBe(1);

    // konversi tiap tahap relatif ke tahap sebelumnya
    expect(journeyStage($funnel, 'Booking')['pct'])->toBe(80.0);   // 4/5
    expect(journeyStage($funnel, 'Check-in')['pct'])->toBe(75.0);  // 3/4
    expect(journeyStage($funnel, 'Check-out')['pct'])->toBe(66.7); // 2/3
    expect(journeyStage($funnel, 'Ulasan')['pct'])->toBe(50.0);    // 1/2
});

it('tamu dropout di tengah tercatat di tahap terakhirnya', function () {
    makeJourneyReservation($this->property, 'DropSearch', 'gj-ds@x.com', 'GJ-101', 'cancelled');   // berhenti di search
    makeJourneyReservation($this->property, 'DropBook', 'gj-db@x.com', 'GJ-102', 'confirmed');     // berhenti di booking
    makeJourneyReservation($this->property, 'DropIn', 'gj-di@x.com', 'GJ-103', 'checked_in');      // berhenti di check-in
    makeJourneyReservation($this->property, 'Finish', 'gj-fin@x.com', 'GJ-104', 'checked_out');    // sampai check-out

    $funnel = $this->svc->getFunnel($this->property);

    expect(journeyStage($funnel, 'Pencarian')['count'])->toBe(4);
    expect(journeyStage($funnel, 'Booking')['count'])->toBe(3);
    expect(journeyStage($funnel, 'Check-in')['count'])->toBe(2);
    expect(journeyStage($funnel, 'Check-out')['count'])->toBe(1);

    // dropout antar tahap yang berurutan
    expect(journeyDropoff($funnel, 'Pencarian → Booking')['lost'])->toBe(1);
    expect(journeyDropoff($funnel, 'Booking → Check-in')['lost'])->toBe(1);
    expect(journeyDropoff($funnel, 'Check-in → Check-out')['lost'])->toBe(1);
    expect(journeyDropoff($funnel, 'Check-out → Ulasan')['lost'])->toBe(1);
});
