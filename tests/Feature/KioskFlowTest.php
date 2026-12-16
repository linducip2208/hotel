<?php

use App\Models\Guest;
use App\Models\KioskSession;
use App\Models\Property;
use App\Models\Reservation;
use App\Models\User;
// NOTE: file app/Services/Fo/KioskService.php mendeklarasikan
// `namespace App\Services;` (bukan `App\Services\Fo`), sehingga kelas
// yang bisa di-resolve adalah App\Services\KioskService.
use App\Services\Fo\KioskService;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    // BUG (dilaporkan, tidak diperbaiki): file app/Services/Fo/KioskService.php
    // mendeklarasikan `namespace App\Services;`, sehingga TIDAK autoloadable
    // sebagai App\Services\Fo\KioskService (yang di-import Panel\KioskController)
    // maupun sebagai App\Services\KioskService (PSR-4: App\ -> app/).
    // require_once di bawah ini hanya workaround sisi-test agar logika service
    // tetap bisa diuji tanpa mengubah file aplikasi.
    require_once app_path('Services/Fo/KioskService.php');

    $this->seed(RolesAndPermissionsSeeder::class);
    $this->property = Property::create([
        'name' => 'Kiosk Hotel', 'slug' => 'kiosk-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    // BUG (dilaporkan, tidak diperbaiki): route publik /kiosk/* tidak memakai
    // middleware `property`, padahal Public\KioskController memanggil
    // app('current_property') yang throw bila belum ter-bind. Di test, bind manual.
    app()->instance('current_property', $this->property);
    $this->user = User::create([
        'name' => 'Kiosk Admin', 'email' => 'kiosk-admin@x.com',
        'password' => bcrypt('password-password'), 'property_id' => $this->property->id,
    ]);
    $this->user->assignRole('super_owner');
    $this->actingAs($this->user);

    $this->guest = Guest::create([
        'property_id' => $this->property->id,
        'first_name' => 'Tamu', 'last_name' => 'Kiosk',
        'email' => 'tamu-kiosk@x.com', 'phone' => '08123456789',
    ]);
    $this->reservation = Reservation::create([
        'property_id' => $this->property->id,
        'ref' => 'KSK-'.uniqid(),
        'primary_guest_id' => $this->guest->id,
        'check_in' => now()->toDateString(),
        'check_out' => now()->addDay()->toDateString(),
        'nights' => 1, 'status' => 'confirmed', 'currency' => 'IDR',
    ]);
});

it('looks up a reservation by ref via kiosk', function () {
    $this->postJson(route('kiosk.lookup'), ['ref' => $this->reservation->ref])
        ->assertOk()
        ->assertJsonPath('found', true)
        ->assertJsonPath('reservation.ref', $this->reservation->ref)
        ->assertJsonPath('reservation.status', 'confirmed');

    $this->postJson(route('kiosk.lookup'), ['ref' => 'TIDAK-ADA-123'])
        ->assertOk()
        ->assertJsonPath('found', false);
});

it('creates a kiosk session on self check-in and marks the reservation checked_in', function () {
    $service = app(KioskService::class);

    $session = $service->startSession($this->property->id, $this->reservation->ref);

    expect($session)->not->toBeNull()
        ->and($session->status)->toBe('started')
        ->and($session->reservation_id)->toBe($this->reservation->id);

    $service->verifyIdentity($session->id, 'ktp', '3174050101900001');
    expect($session->fresh()->status)->toBe('verified');

    $service->signAndComplete($session->id, 'data:image/png;base64,'.base64_encode('fake-signature'));

    expect($session->fresh()->status)->toBe('completed');
    expect($this->reservation->fresh()->status)->toBe('checked_in');
});

it('rejects a duplicate kiosk session for the same reservation (idempotent)', function () {
    $service = app(KioskService::class);

    $first = $service->startSession($this->property->id, $this->reservation->ref);
    $second = $service->startSession($this->property->id, $this->reservation->ref);

    expect($second->id)->toBe($first->id)
        ->and(KioskSession::where('reservation_id', $this->reservation->id)->count())->toBe(1);
});

it('public kiosk lookup and receipt work without current_property binding', function () {
    app()->forgetInstance('current_property');

    $this->postJson(route('kiosk.lookup'), ['ref' => $this->reservation->ref])
        ->assertOk()
        ->assertJsonPath('found', true)
        ->assertJsonPath('reservation.ref', $this->reservation->ref);

    $this->get(route('kiosk.print', $this->reservation->id))->assertOk();
});
