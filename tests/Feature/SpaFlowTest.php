<?php

use App\Models\Guest;
use App\Models\Property;
use App\Models\SpaAppointment;
use App\Models\SpaCabin;
use App\Models\SpaTherapist;
use App\Models\SpaTreatment;
use App\Services\Spa\SpaService;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Spa Flow Hotel', 'slug' => 'spa-flow-hotel', 'region_code' => 'ID-BA', 'total_rooms' => 20, 'is_active' => true,
    ]);
    $this->treatment = SpaTreatment::create([
        'property_id' => $this->property->id,
        'name' => 'Balinese Massage', 'code' => 'BAL-60-FLOW',
        'duration_minutes' => 60, 'price' => 350000, 'is_active' => true,
    ]);
    $this->therapist = SpaTherapist::create([
        'property_id' => $this->property->id, 'name' => 'Ayuni', 'gender' => 'F', 'is_active' => true,
    ]);
    $this->cabin = SpaCabin::create([
        'property_id' => $this->property->id, 'name' => 'Lotus Room', 'type' => 'single', 'is_active' => true,
    ]);
    $this->svc = app(SpaService::class);
});

it('creates a treatment', function () {
    $t = SpaTreatment::create([
        'property_id' => $this->property->id,
        'name' => 'Aromatherapy', 'code' => 'ARO-60-FLOW',
        'duration_minutes' => 60, 'price' => 380000, 'is_active' => true,
    ]);

    expect($t->code)->toBe('ARO-60-FLOW')
        ->and((float) $t->price)->toBe(380000.0)
        ->and($t->is_active)->toBeTrue();
});

it('books an appointment with correct end time', function () {
    $guest = Guest::create([
        'property_id' => $this->property->id, 'first_name' => 'Sari', 'last_name' => 'W', 'id_number' => 'flow-1',
    ]);

    $appt = $this->svc->book([
        'treatment_id' => $this->treatment->id,
        'therapist_id' => $this->therapist->id,
        'cabin_id' => $this->cabin->id,
        'guest_id' => $guest->id,
        'start_at' => '2026-06-01 10:00:00',
    ]);

    expect($appt->status)->toBe('booked')
        ->and($appt->end_at->format('H:i'))->toBe('11:00')
        ->and((float) $appt->price)->toBe(350000.0);
});

it('prevents double-booking the same slot', function () {
    $this->svc->book([
        'treatment_id' => $this->treatment->id,
        'therapist_id' => $this->therapist->id,
        'cabin_id' => $this->cabin->id,
        'start_at' => '2026-06-01 10:00:00',
    ]);

    // Slot yang tumpang tindih (10:30, masih dalam sesi 10:00-11:00) untuk
    // therapist + cabin yang sama harus ditolak.
    expect(fn () => $this->svc->book([
        'treatment_id' => $this->treatment->id,
        'therapist_id' => $this->therapist->id,
        'cabin_id' => $this->cabin->id,
        'start_at' => '2026-06-01 10:30:00',
    ]))->toThrow(Exception::class);
});

it('frees the slot after cancel', function () {
    $appt = $this->svc->book([
        'treatment_id' => $this->treatment->id,
        'therapist_id' => $this->therapist->id,
        'cabin_id' => $this->cabin->id,
        'start_at' => '2026-06-01 10:00:00',
    ]);

    $appt->update(['status' => 'cancelled']);

    $rebook = $this->svc->book([
        'treatment_id' => $this->treatment->id,
        'therapist_id' => $this->therapist->id,
        'cabin_id' => $this->cabin->id,
        'start_at' => '2026-06-01 10:00:00',
    ]);

    expect($rebook->status)->toBe('booked')
        ->and(SpaAppointment::where('status', 'cancelled')->count())->toBe(1)
        ->and(SpaAppointment::where('status', 'booked')->count())->toBe(1);
});
