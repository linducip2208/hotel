<?php

use App\Models\Guest;
use App\Models\Property;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\UpsellOffer;
use App\Models\User;
use App\Services\Revenue\UpsellService;

beforeEach(function () {
    $this->property = Property::create(['name' => 'UP', 'slug' => 'up-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 10, 'is_active' => true]);
    $this->std = RoomType::create(['property_id' => $this->property->id, 'code' => 'STD', 'name' => 'STD', 'slug' => 'std-up', 'base_rate' => 500000, 'max_occupancy' => 2, 'is_active' => true]);
    $this->dlx = RoomType::create(['property_id' => $this->property->id, 'code' => 'DLX', 'name' => 'DLX', 'slug' => 'dlx-up', 'base_rate' => 900000, 'max_occupancy' => 2, 'is_active' => true]);
    $this->room = Room::create(['property_id' => $this->property->id, 'room_type_id' => $this->std->id, 'number' => 'U01', 'floor' => 1, 'status' => 'occupied', 'fo_status' => 'clean']);
    $this->ratePlan = \App\Models\RatePlan::create(['property_id' => $this->property->id, 'code' => 'BAR', 'name' => 'BAR', 'is_refundable' => true, 'is_active' => true]);
    $guest = Guest::create(['property_id' => $this->property->id, 'first_name' => 'U', 'email' => 'u@x.com']);
    $this->reservation = Reservation::create([
        'property_id' => $this->property->id, 'ref' => 'UP-1', 'primary_guest_id' => $guest->id,
        'check_in' => now()->toDateString(), 'check_out' => now()->addDays(3)->toDateString(),
        'nights' => 3, 'status' => 'checked_in', 'total_room' => 1500000, 'grand_total' => 1500000, 'balance' => 1500000, 'currency' => 'IDR',
    ]);
    $this->reservation->rooms()->create([
        'room_type_id' => $this->std->id, 'rate_plan_id' => $this->ratePlan->id, 'room_id' => $this->room->id,
        'check_in' => now()->toDateString(), 'check_out' => now()->addDays(3)->toDateString(), 'subtotal' => 1500000,
    ]);
    $this->offer = UpsellOffer::create([
        'property_id' => $this->property->id, 'name' => 'Upgrade Deluxe', 'type' => 'room_upgrade',
        'price' => 300000, 'min_stay_nights' => 2, 'target_guest_tier' => 'all',
        'upgrade_to_room_type_id' => $this->dlx->id, 'is_active' => true,
    ]);
    $this->user = User::create(['name' => 'FO', 'email' => 'fo-up@x.com', 'password' => bcrypt('password-password')]);
    $this->svc = app(UpsellService::class);
});

it('lists eligible offers for a 3-night stay and skips short stays', function () {
    $eligible = $this->svc->getEligibleOffers($this->reservation);
    expect($eligible)->toHaveCount(1)->and($eligible[0]['name'])->toBe('Upgrade Deluxe');

    $short = $this->reservation->replicate();
    $short->check_out = now()->addDay()->toDateString();
    expect($this->svc->getEligibleOffers($short))->toHaveCount(0);
});

it('presents, accepts with room move, and never double-presents', function () {
    $dlxRoom = Room::create(['property_id' => $this->property->id, 'room_type_id' => $this->dlx->id, 'number' => 'U02', 'floor' => 1, 'status' => 'vacant', 'fo_status' => 'clean']);

    $auto = $this->svc->autoSuggestUpsells($this->reservation);
    expect($auto)->toHaveCount(1);
    expect($this->svc->autoSuggestUpsells($this->reservation->fresh()))->toHaveCount(0); // dedup

    $this->svc->acceptOffer($auto[0], $this->user->id);
    expect($auto[0]->fresh()->status)->toBe('accepted');
    // kamar reservasi pindah ke deluxe
    expect($this->reservation->rooms()->first()->room_id)->toBe($dlxRoom->id);
});

it('declines an offer without moving rooms', function () {
    $p = $this->svc->presentOffer($this->reservation, $this->offer);
    $this->svc->declineOffer($p);
    expect($p->fresh()->status)->toBe('declined');
    expect($this->reservation->rooms()->first()->room_id)->toBe($this->room->id);
});
