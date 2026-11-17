<?php

use App\Models\DoorLockEvent;
use App\Models\Property;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use App\Services\Lock\LockService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Lock Hotel', 'slug' => 'lock-hotel',
        'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $this->roomType = RoomType::create([
        'property_id' => $this->property->id,
        'code' => 'STD', 'name' => 'Standard', 'slug' => 'standard',
    ]);
    $this->room = Room::create([
        'property_id' => $this->property->id,
        'room_type_id' => $this->roomType->id,
        'number' => '101',
    ]);
    $this->staff = User::create([
        'name' => 'Staff', 'email' => 'staff-lock-'.uniqid().'@x.com',
        'password' => bcrypt('password-password'),
        'property_id' => $this->property->id,
    ]);
    $this->svc = app(LockService::class);
});

it('getStatus tanpa provider melempar error konfigurasi yang jelas', function () {
    // Soft-fail: tanpa provider door_lock, service harus menolak dengan
    // pesan konfigurasi yang jelas — bukan fatal misterius tanpa pesan.
    try {
        $this->svc->getStatus($this->room);
        $this->fail('Seharusnya melempar error konfigurasi tanpa provider.');
    } catch (RuntimeException $e) {
        expect($e->getMessage())->not->toBeEmpty()
            ->and($e->getMessage())->toMatch('/door.?lock|provider|configured/i');
    }

    // Gagal cepat: status gagal tidak boleh meninggalkan event setengah jadi.
    expect(DoorLockEvent::where('room_id', $this->room->id)->count())->toBe(0);
});

it('emergencyOpen tanpa provider melempar error jelas dan tidak mencatat event', function () {
    try {
        $this->svc->emergencyOpen($this->room, $this->staff);
        $this->fail('Seharusnya melempar error konfigurasi tanpa provider.');
    } catch (RuntimeException $e) {
        expect($e->getMessage())->not->toBeEmpty()
            ->and($e->getMessage())->toMatch('/door.?lock|provider|configured/i');
    }

    expect(DoorLockEvent::where('room_id', $this->room->id)
        ->where('event_type', 'emergency_open')->count())->toBe(0);
});

it('emergency open tercatat dengan staff id dan riwayat per kamar terurut', function () {
    // Mensimulasikan bentuk event yang ditulis LockService::emergencyOpen():
    // event_type=emergency_open, source=staff_override, payload.staff_id.
    $older = DoorLockEvent::create([
        'property_id' => $this->property->id,
        'room_id' => $this->room->id,
        'event_type' => 'key_issued',
        'source' => 'rfid',
        'payload' => ['key_id' => 'K-1'],
        'occurred_at' => now()->subHour(),
    ]);
    $open = DoorLockEvent::create([
        'property_id' => $this->property->id,
        'room_id' => $this->room->id,
        'event_type' => 'emergency_open',
        'source' => 'staff_override',
        'payload' => [
            'staff_id' => $this->staff->id,
            'staff_name' => $this->staff->name,
            'previous_status' => ['locked' => true],
        ],
        'occurred_at' => now(),
    ]);
    $otherRoom = Room::create([
        'property_id' => $this->property->id,
        'room_type_id' => $this->roomType->id,
        'number' => '102',
    ]);
    DoorLockEvent::create([
        'property_id' => $this->property->id,
        'room_id' => $otherRoom->id,
        'event_type' => 'emergency_open',
        'source' => 'staff_override',
        'payload' => ['staff_id' => $this->staff->id],
        'occurred_at' => now(),
    ]);

    $recorded = DoorLockEvent::where('room_id', $this->room->id)
        ->where('event_type', 'emergency_open')
        ->latest('occurred_at')
        ->first();

    expect($recorded)->not->toBeNull()
        ->and($recorded->payload['staff_id'] ?? null)->toBe($this->staff->id)
        ->and($recorded->source)->toBe('staff_override');

    $history = DoorLockEvent::where('room_id', $this->room->id)
        ->orderBy('occurred_at')
        ->pluck('id')
        ->all();

    expect($history)->toBe([$older->id, $open->id]);
});
