<?php

use App\Models\Folio;
use App\Models\Guest;
use App\Models\Property;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use App\Services\Fo\FolioService;

beforeEach(function () {
    $this->property = Property::create(['name' => 'FC', 'slug' => 'fc-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true]);
    $rt = RoomType::create(['property_id' => $this->property->id, 'code' => 'STD', 'name' => 'STD', 'slug' => 'std-fc', 'base_rate' => 500000, 'max_occupancy' => 2, 'is_active' => true]);
    $this->room = Room::create(['property_id' => $this->property->id, 'room_type_id' => $rt->id, 'number' => 'F01', 'floor' => 1, 'status' => 'vacant']);
    $guest = Guest::create(['property_id' => $this->property->id, 'first_name' => 'F', 'email' => 'f@x.com']);
    $this->reservation = Reservation::create([
        'property_id' => $this->property->id, 'ref' => 'FC-1', 'primary_guest_id' => $guest->id,
        'check_in' => now()->toDateString(), 'check_out' => now()->addDay()->toDateString(),
        'nights' => 1, 'status' => 'checked_in', 'total_room' => 500000, 'grand_total' => 500000, 'balance' => 500000, 'currency' => 'IDR',
    ]);
    $this->folio = Folio::create(['property_id' => $this->property->id, 'reservation_id' => $this->reservation->id, 'folio_no' => 'F-FC-1', 'status' => 'open']);
    $this->user = User::create(['name' => 'FO', 'email' => 'fo-fc@x.com', 'password' => bcrypt('password-password')]);
    $this->svc = app(FolioService::class);
});

it('adds manual charge to folio total', function () {
    $this->svc->postCharge($this->folio, [
        'description' => 'Extra bed', 'category' => 'other', 'amount' => 150000,
        'is_taxable' => false, 'source_type' => 'manual', 'posted_by_user_id' => $this->user->id,
    ]);

    expect((float) $this->folio->fresh()->total_charges)->toBe(150000.0)
        ->and((float) $this->folio->fresh()->balance)->toBe(150000.0);
});

it('reduces folio total when discount applied', function () {
    $this->svc->postCharge($this->folio, [
        'description' => 'Room', 'category' => 'room', 'amount' => 500000, 'is_taxable' => false,
    ]);
    $this->svc->applyDiscount($this->folio, 100000, 'Promo', $this->user->id);

    $f = $this->folio->fresh();
    expect((float) $f->total_charges)->toBe(400000.0)
        ->and($f->charges()->where('category', 'discount')->where('amount', '<', 0)->count())->toBe(1);
});

it('restores total and marks void when charge voided', function () {
    $charge = $this->svc->postCharge($this->folio, [
        'description' => 'Laundry', 'category' => 'laundry', 'amount' => 75000, 'is_taxable' => false,
    ]);
    expect((float) $this->folio->fresh()->total_charges)->toBe(75000.0);

    // Void: tidak ada method voidCharge di FolioService, pakai flag is_void + recalculate.
    $charge->update(['is_void' => true, 'void_reason' => 'Input salah']);
    $this->folio->fresh()->recalculate();

    $f = $this->folio->fresh();
    expect((float) $f->total_charges)->toBe(0.0)
        ->and((float) $f->balance)->toBe(0.0)
        ->and($charge->fresh()->is_void)->toBeTrue();
});
