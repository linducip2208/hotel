<?php

use App\Models\Property;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Public Rooms Hotel', 'slug' => 'public-rooms-hotel',
        'region_code' => 'ID-JK', 'total_rooms' => 10, 'is_active' => true,
    ]);

    $this->activeType = RoomType::create([
        'property_id' => $this->property->id,
        'code' => 'DLX', 'name' => 'Deluxe Published', 'slug' => 'deluxe-published',
        'max_occupancy' => 2, 'base_rate' => 500000, 'is_active' => true,
    ]);

    $this->inactiveType = RoomType::create([
        'property_id' => $this->property->id,
        'code' => 'STD', 'name' => 'Standard Hidden', 'slug' => 'standard-hidden',
        'max_occupancy' => 2, 'base_rate' => 250000, 'is_active' => false,
    ]);
});

it('menampilkan hanya tipe kamar aktif di halaman rooms', function () {
    $r = $this->get(route('rooms.index'));

    $r->assertOk();
    $r->assertSee($this->activeType->name);
    $r->assertDontSee($this->inactiveType->name);

    $roomTypes = $r->viewData('roomTypes');
    expect($roomTypes->pluck('id'))
        ->toContain($this->activeType->id)
        ->not->toContain($this->inactiveType->id);
});

it('menampilkan hanya kamar aktif di halaman rooms', function () {
    $activeRoom = Room::create([
        'property_id' => $this->property->id, 'room_type_id' => $this->activeType->id,
        'number' => '101', 'floor' => 1, 'is_active' => true,
    ]);
    Room::create([
        'property_id' => $this->property->id, 'room_type_id' => $this->activeType->id,
        'number' => '102', 'floor' => 1, 'is_active' => false,
    ]);

    $r = $this->get(route('rooms.index'));

    $r->assertOk();
    $rooms = $r->viewData('rooms');
    expect($rooms->pluck('number'))->toContain($activeRoom->number)->not->toContain('102');
});

it('menampilkan detail tipe kamar yang valid', function () {
    $r = $this->get(route('rooms.show', $this->activeType->slug));

    $r->assertOk();
    $r->assertSee($this->activeType->name);
    expect($r->viewData('roomType')->id)->toBe($this->activeType->id);
});

it('mengembalikan 404 untuk slug yang tidak valid', function () {
    $this->get(route('rooms.show', 'slug-tidak-ada'))->assertNotFound();
});

it('hanya menampilkan tipe milik properti yang benar', function () {
    $otherProperty = Property::create([
        'name' => 'Other Hotel', 'slug' => 'other-hotel',
        'region_code' => 'ID-BD', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $otherType = RoomType::create([
        'property_id' => $otherProperty->id,
        'code' => 'DLX', 'name' => 'Deluxe Other Property', 'slug' => 'deluxe-other-property',
        'max_occupancy' => 2, 'base_rate' => 600000, 'is_active' => true,
    ]);

    // Index memakai properti pertama: tipe properti lain tidak boleh muncul.
    $index = $this->get(route('rooms.index'));
    $index->assertOk();
    $index->assertDontSee($otherType->name);
    expect($index->viewData('roomTypes')->pluck('id'))->not->toContain($otherType->id);

    // Show di-scope ke properti pertama: slug properti lain harus 404.
    $this->get(route('rooms.show', $otherType->slug))->assertNotFound();
});
