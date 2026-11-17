<?php

use App\Models\DigitalRegistration;
use App\Models\Guest;
use App\Models\Property;
use App\Models\Reservation;
use App\Models\User;
use App\Services\Fo\DigitalRegistrationService;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(RolesAndPermissionsSeeder::class);
    $this->property = Property::create([
        'name' => 'E-Reg Hotel', 'slug' => 'e-reg-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $this->user = User::create([
        'name' => 'E-Reg Admin', 'email' => 'ereg-admin@x.com',
        'password' => bcrypt('password-password'), 'property_id' => $this->property->id,
    ]);
    $this->user->assignRole('super_owner');
    $this->actingAs($this->user);

    $this->guest = Guest::create([
        'property_id' => $this->property->id,
        'first_name' => 'Tamu', 'last_name' => 'Reg',
        'email' => 'tamu-reg@x.com', 'phone' => '08123456789',
    ]);
    $this->reservation = Reservation::create([
        'property_id' => $this->property->id,
        'ref' => 'REG-'.uniqid(),
        'primary_guest_id' => $this->guest->id,
        'check_in' => now()->toDateString(),
        'check_out' => now()->addDay()->toDateString(),
        'nights' => 1, 'status' => 'confirmed', 'currency' => 'IDR',
    ]);
});

it('creates a digital registration card from a reservation with a public token', function () {
    $r = $this->post(route('panel.fo.digital-registrations.create', $this->reservation->id));

    $r->assertRedirect();
    $reg = DigitalRegistration::where('reservation_id', $this->reservation->id)->first();
    expect($reg)->not->toBeNull()
        ->and($reg->token)->toBeString()
        ->and(strlen($reg->token))->toBe(64);

    // Idempotent: creating twice for the same reservation returns the same card.
    $again = app(DigitalRegistrationService::class)->createForReservation($this->reservation->fresh());
    expect($again->id)->toBe($reg->id)
        ->and(DigitalRegistration::where('reservation_id', $this->reservation->id)->count())->toBe(1);
});

it('lets the guest fill the form via token and stores the data', function () {
    Storage::fake('public');

    $reg = app(DigitalRegistrationService::class)->createForReservation($this->reservation);

    $this->get(route('registration.form', ['token' => $reg->token]))->assertOk();
    expect($reg->fresh()->status)->toBe('viewed');

    $payload = [
        'full_name' => 'Tamu Reg',
        'phone' => '08123456789',
        'email' => 'tamu-reg@x.com',
        'id_number' => '3174050101900001',
        'id_type' => 'KTP',
        'nationality' => 'Indonesia',
        'vehicle_plate' => 'B 1234 ABC',
        'special_requests' => 'Late check-in',
        'signature' => 'data:image/png;base64,'.base64_encode('fake-signature-bytes'),
        'agreement' => '1',
    ];

    $this->post(route('registration.submit', ['token' => $reg->token]), $payload)
        ->assertRedirect(route('registration.thanks'));

    $fresh = $reg->fresh();
    expect($fresh->status)->toBe('signed')
        ->and($fresh->signed_at)->not->toBeNull()
        ->and($fresh->form_data['full_name'] ?? null)->toBe('Tamu Reg')
        ->and($fresh->form_data['id_number'] ?? null)->toBe('3174050101900001')
        ->and($fresh->signature_path)->not->toBeNull();
    Storage::disk('public')->assertExists($fresh->signature_path);
});

it('rejects an invalid token', function () {
    $this->get(route('registration.form', ['token' => 'invalid-token-xyz']))->assertNotFound();

    $this->post(route('registration.submit', ['token' => 'invalid-token-xyz']), [
        'full_name' => 'X', 'id_number' => '1', 'id_type' => 'KTP',
        'nationality' => 'Indonesia',
        'signature' => 'data:image/png;base64,'.base64_encode('x'),
        'agreement' => '1',
    ])->assertNotFound();
});
