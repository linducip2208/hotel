<?php

use App\Models\EventType;
use App\Models\Guest;
use App\Models\Property;
use App\Services\Sales\EventPlanningService;

beforeEach(function () {
    $this->property = Property::create(['name' => 'EVT', 'slug' => 'evt-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 10, 'is_active' => true]);
    $this->type = EventType::create([
        'property_id' => $this->property->id, 'name' => 'Wedding',
        'min_guests' => 50, 'max_guests' => 500, 'is_active' => true,
    ]);
    $this->guest = Guest::create(['property_id' => $this->property->id, 'first_name' => 'E', 'email' => 'e@x.com']);
    $this->svc = app(EventPlanningService::class);
    $this->bookingData = [
        'event_name' => 'Pernikahan A & B',
        'event_type_id' => $this->type->id,
        'guest_id' => $this->guest->id,
        'event_date' => now()->addDays(30)->toDateString(),
        'start_time' => '09:00',
        'end_time' => '17:00',
        'expected_guests' => 200,
        'total_quoted' => 50000000,
        'deposit_paid' => 10000000,
        'setup_requirements' => ['stage', 'sound_system'],
        'catering_requirements' => ['menu' => 'prasmanan', 'pax' => 200],
    ];
});

it('creates an event plan with layanan and catering services', function () {
    $booking = $this->svc->createBooking($this->property, $this->bookingData);

    $this->svc->addService($booking, ['service_name' => 'Sound System', 'vendor_name' => 'Vendor A', 'cost' => 3000000, 'sell_price' => 5000000]);
    $this->svc->addService($booking, ['service_name' => 'Catering Prasmanan 200 pax', 'vendor_name' => 'Catering B', 'cost' => 30000000, 'sell_price' => 40000000]);

    expect($booking->id)->not->toBeNull()
        ->and($booking->status)->toBe('inquiry')
        ->and($booking->catering_requirements)->toMatchArray(['menu' => 'prasmanan', 'pax' => 200])
        ->and($booking->fresh()->services)->toHaveCount(2);
});

it('calculates the estimated total of venue plus services', function () {
    $booking = $this->svc->createBooking($this->property, $this->bookingData);
    $this->svc->addService($booking, ['service_name' => 'Sound System', 'cost' => 3000000, 'sell_price' => 5000000]);
    $this->svc->addService($booking, ['service_name' => 'Catering Prasmanan 200 pax', 'cost' => 30000000, 'sell_price' => 40000000]);

    $totals = $this->svc->calculateTotal($booking->fresh());

    expect($totals['venue_base'])->toBe(50000000.0)
        ->and($totals['services_total'])->toBe(45000000.0)
        ->and($totals['grand_total'])->toBe(95000000.0)
        ->and($totals['deposit_paid'])->toBe(10000000.0)
        ->and($totals['balance_due'])->toBe(85000000.0);
});

it('marks the event milestone as completed', function () {
    $booking = $this->svc->createBooking($this->property, $this->bookingData);

    $confirmed = $this->svc->updateStatus($booking, 'confirmed');
    expect($confirmed->status)->toBe('confirmed');

    $done = $this->svc->updateStatus($confirmed, 'completed');
    expect($done->status)->toBe('completed')
        ->and($done->fresh()->status)->toBe('completed');
});
