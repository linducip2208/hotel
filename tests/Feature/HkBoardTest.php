<?php

use App\Models\HkTask;
use App\Models\Property;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(RolesAndPermissionsSeeder::class);
    $this->property = Property::create([
        'name' => 'HK Hotel', 'slug' => 'hk-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 10, 'is_active' => true,
    ]);
    $this->user = User::create([
        'name' => 'HK Admin', 'email' => 'hk-admin@x.com',
        'password' => bcrypt('password-password'), 'property_id' => $this->property->id,
    ]);
    $this->user->assignRole('super_owner');
    $this->actingAs($this->user);

    $this->roomType = RoomType::create([
        'property_id' => $this->property->id,
        'code' => 'STD', 'name' => 'Standard', 'slug' => 'standard',
    ]);

    $this->room101 = Room::create([
        'property_id' => $this->property->id, 'room_type_id' => $this->roomType->id,
        'number' => '101', 'floor' => 1, 'hk_status' => 'dirty', 'fo_status' => 'vacant',
    ]);
    $this->room102 = Room::create([
        'property_id' => $this->property->id, 'room_type_id' => $this->roomType->id,
        'number' => '102', 'floor' => 1, 'hk_status' => 'clean', 'fo_status' => 'vacant',
    ]);
    $this->room201 = Room::create([
        'property_id' => $this->property->id, 'room_type_id' => $this->roomType->id,
        'number' => '201', 'floor' => 2, 'hk_status' => 'inspected', 'fo_status' => 'occupied',
    ]);

    $today = now()->toDateString();
    HkTask::create([
        'property_id' => $this->property->id, 'room_id' => $this->room101->id,
        'type' => 'cleaning', 'status' => 'pending', 'scheduled_date' => $today,
    ]);
    HkTask::create([
        'property_id' => $this->property->id, 'room_id' => $this->room102->id,
        'type' => 'cleaning', 'status' => 'in_progress', 'scheduled_date' => $today,
    ]);
    HkTask::create([
        'property_id' => $this->property->id, 'room_id' => $this->room201->id,
        'type' => 'inspection', 'status' => 'done', 'scheduled_date' => $today,
    ]);
    // Tugas kemarin: tidak boleh muncul di daftar tugas hari ini.
    HkTask::create([
        'property_id' => $this->property->id, 'room_id' => $this->room101->id,
        'type' => 'cleaning', 'status' => 'pending', 'scheduled_date' => now()->subDay()->toDateString(),
    ]);
});

it('board menampilkan kamar per status', function () {
    $r = $this->get(route('panel.hk.board'));
    $r->assertOk();
    $rooms = $r->viewData('rooms');
    expect($rooms->where('hk_status', 'dirty')->count())->toBe(1)
        ->and($rooms->where('hk_status', 'clean')->count())->toBe(1)
        ->and($rooms->where('hk_status', 'inspected')->count())->toBe(1);
    $r->assertSee('101')->assertSee('201');
});

it('tasks menampilkan tugas hari ini per status', function () {
    $r = $this->get(route('panel.hk.tasks'));
    $r->assertOk();
    $tasks = $r->viewData('tasks');
    // Hanya 3 tugas hari ini (tugas kemarin terfilter).
    expect($tasks->total())->toBe(3);
    expect($tasks->where('status', 'pending')->count())->toBe(1)
        ->and($tasks->where('status', 'in_progress')->count())->toBe(1)
        ->and($tasks->where('status', 'done')->count())->toBe(1);
});

it('dashboard memuat ringkasan HK', function () {
    $r = $this->get(route('panel.dashboard'));
    $r->assertOk();
    $metrics = $r->viewData('roleMetrics');
    expect($metrics)->toHaveKey('hk');
    expect($metrics['hk']['pending_tasks'])->toBe(2);
});

it('filter per lantai bekerja', function () {
    $r = $this->get(route('panel.hk.board', ['floor' => 1]));
    $r->assertOk();
    $rooms = $r->viewData('rooms');
    expect($rooms->pluck('number')->sort()->values()->all())->toBe(['101', '102']);
});

it('update status kamar via endpoint', function () {
    $this->patch(route('panel.hk.rooms.status', $this->room101->id), ['status' => 'clean'])
        ->assertRedirect();
    expect($this->room101->fresh()->hk_status)->toBe('clean');
});
