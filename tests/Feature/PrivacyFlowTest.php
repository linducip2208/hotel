<?php

use App\Models\Guest;
use App\Models\Property;
use App\Models\RatePlan;
use App\Models\Reservation;
use App\Models\Review;
use App\Models\RoomType;
use App\Models\User;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Privacy Hotel', 'slug' => 'privacy-hotel',
        'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $this->user = User::create([
        'name' => 'Privacy Admin', 'email' => 'privacy-admin@x.com',
        'password' => bcrypt('password-password'), 'property_id' => $this->property->id,
    ]);
    $this->actingAs($this->user);

    $this->guest = Guest::create([
        'property_id' => $this->property->id,
        'first_name' => 'Budi',
        'last_name' => 'Santoso',
        'email' => 'budi.santoso@example.com',
        'phone' => '081234567890',
        'nationality' => 'ID',
        'id_type' => 'ktp',
        'id_number' => '3174050101900001',
        'address_line1' => 'Jl. Merdeka No. 1',
        'city' => 'Jakarta',
        'marketing_consent' => true,
    ]);

    $roomType = RoomType::create([
        'property_id' => $this->property->id, 'code' => 'STD', 'name' => 'Standard',
        'slug' => 'standard-privacy', 'max_occupancy' => 2, 'base_rate' => 500000, 'is_active' => true,
    ]);
    $plan = RatePlan::create([
        'property_id' => $this->property->id, 'code' => 'BAR', 'name' => 'BAR',
        'is_refundable' => true, 'is_active' => true,
    ]);

    $this->reservation = Reservation::create([
        'property_id' => $this->property->id, 'ref' => 'PRV-'.uniqid(),
        'primary_guest_id' => $this->guest->id,
        'check_in' => now()->subDays(10)->toDateString(),
        'check_out' => now()->subDays(8)->toDateString(),
        'nights' => 2, 'status' => 'checked_out',
        'total_room' => 1000000, 'grand_total' => 1000000, 'balance' => 0, 'currency' => 'IDR',
    ]);
    $room = $this->reservation->rooms()->create([
        'room_type_id' => $roomType->id, 'rate_plan_id' => $plan->id,
        'check_in' => now()->subDays(10)->toDateString(),
        'check_out' => now()->subDays(8)->toDateString(),
        'subtotal' => 1000000,
    ]);
    $room->guests()->create(['guest_id' => $this->guest->id, 'is_primary' => true]);

    Review::create([
        'property_id' => $this->property->id, 'reservation_id' => $this->reservation->id,
        'guest_id' => $this->guest->id, 'rating' => 5, 'comment' => 'Menginap menyenangkan',
        'is_public' => false, 'is_published' => true,
    ]);
});

it('export data tamu berisi profil dan riwayat reservasi', function () {
    $response = $this->get(route('panel.compliance.privacy.export', $this->guest->id));

    $response->assertOk();
    $response->assertHeader('Content-Disposition');

    $payload = json_decode($response->getContent(), true);

    expect($payload['email'])->toBe('budi.santoso@example.com');
    expect($payload['first_name'])->toBe('Budi');
    expect($payload)->toHaveKey('reservations');
    expect($payload['reservations'])->toHaveCount(1);
    expect($payload['reservations'][0]['id'])->toBe($this->reservation->id);
});

it('permintaan hapus menganonimkan data pribadi tetapi riwayat reservasi tetap ada', function () {
    $response = $this->post(route('panel.compliance.privacy.anonymize', $this->guest->id));

    $response->assertRedirect();

    $guest = $this->guest->fresh();

    expect($guest->first_name)->toBe('Anonim');
    expect($guest->email)->toBeNull();
    expect($guest->phone)->toBeNull();
    expect($guest->id_number)->toBeNull();
    expect($guest->marketing_consent)->toBeFalse();
    expect($guest->forgotten_at)->not->toBeNull();

    // Reservasi historis tidak ikut terhapus.
    expect(Reservation::whereKey($this->reservation->id)->exists())->toBeTrue();
    expect($this->reservation->fresh()->primary_guest_id)->toBe($guest->id);
});

it('consent tamu tercatat dan dapat dibaca', function () {
    $response = $this->get(route('panel.compliance.privacy.consent', $this->guest->id));

    $response->assertOk();

    $payload = $response->json();

    expect($payload['guest_id'])->toBe($this->guest->id);
    expect($payload['marketing_consent'])->toBeTrue();
});

it('consent mencerminkan status setelah anonymize', function () {
    $this->post(route('panel.compliance.privacy.anonymize', $this->guest->id));

    $payload = $this->get(route('panel.compliance.privacy.consent', $this->guest->id))->json();

    expect($payload['marketing_consent'])->toBeFalse();
    expect($payload['forgotten_at'])->not->toBeNull();
});
