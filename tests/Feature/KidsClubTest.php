<?php

use App\Models\KidsActivity;
use App\Models\Property;
use App\Services\Activities\KidsClubService;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Kids Hotel', 'slug' => 'kids-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $this->svc = app(KidsClubService::class);
});

it('creates an activity', function () {
    $activity = KidsActivity::create([
        'property_id' => $this->property->id,
        'name' => 'Menggambar Ceria',
        'age_min' => 4,
        'age_max' => 10,
        'capacity' => 8,
        'price' => 50000,
        'duration_minutes' => 60,
        'is_active' => true,
    ]);

    expect($activity->id)->not->toBeNull()
        ->and($activity->age_range)->toBe('4–10 tahun');

    $activities = $this->svc->getActivities($this->property->id);
    expect($activities)->toHaveCount(1);
});

it('registers a child within the eligible age', function () {
    $activity = KidsActivity::create([
        'property_id' => $this->property->id,
        'name' => 'Berenang Anak',
        'age_min' => 5,
        'age_max' => 12,
        'capacity' => 10,
        'price' => 0,
        'duration_minutes' => 60,
        'is_active' => true,
    ]);

    $booking = $this->svc->book([
        'kids_activity_id' => $activity->id,
        'child_name' => 'Budi',
        'child_age' => 7,
        'booking_date' => today()->toDateString(),
        'start_time' => '09:00',
    ]);

    expect($booking->status)->toBe('booked')
        ->and($booking->child_name)->toBe('Budi')
        ->and((int) $booking->child_age)->toBe(7);
});

it('rejects booking when capacity is full', function () {
    $activity = KidsActivity::create([
        'property_id' => $this->property->id,
        'name' => 'Melukis Mini',
        'age_min' => 4,
        'age_max' => 10,
        'capacity' => 2,
        'price' => 0,
        'duration_minutes' => 60,
        'is_active' => true,
    ]);

    $date = today()->toDateString();
    foreach (['Andi', 'Sinta'] as $i => $name) {
        $this->svc->book([
            'kids_activity_id' => $activity->id,
            'child_name' => $name,
            'child_age' => 6,
            'booking_date' => $date,
            'start_time' => '10:00',
        ]);
    }

    expect(fn () => $this->svc->book([
        'kids_activity_id' => $activity->id,
        'child_name' => 'Rina',
        'child_age' => 6,
        'booking_date' => $date,
        'start_time' => '10:00',
    ]))->toThrow(RuntimeException::class, 'penuh');
});

it('rejects age outside the allowed range', function () {
    $activity = KidsActivity::create([
        'property_id' => $this->property->id,
        'name' => 'Kelas Balita',
        'age_min' => 5,
        'age_max' => 10,
        'capacity' => 10,
        'price' => 0,
        'duration_minutes' => 60,
        'is_active' => true,
    ]);

    expect(fn () => $this->svc->book([
        'kids_activity_id' => $activity->id,
        'child_name' => 'Terlalu Muda',
        'child_age' => 3,
        'booking_date' => today()->toDateString(),
        'start_time' => '09:00',
    ]))->toThrow(RuntimeException::class);

    expect(fn () => $this->svc->book([
        'kids_activity_id' => $activity->id,
        'child_name' => 'Terlalu Tua',
        'child_age' => 13,
        'booking_date' => today()->toDateString(),
        'start_time' => '09:00',
    ]))->toThrow(RuntimeException::class);
});
