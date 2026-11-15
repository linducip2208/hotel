<?php

use App\Models\Guest;
use App\Models\LoyaltyTier;
use App\Models\Property;
use App\Models\Reservation;
use App\Services\Loyalty\LoyaltyService;

beforeEach(function () {
    $this->property = Property::create(['name' => 'Loy ER', 'slug' => 'loy-er', 'region_code' => 'ID-JK', 'total_rooms' => 1, 'is_active' => true]);
    $this->silver = LoyaltyTier::create(['property_id' => $this->property->id, 'name' => 'Silver', 'slug' => 'silver', 'points_threshold' => 0]);
    $this->gold = LoyaltyTier::create(['property_id' => $this->property->id, 'name' => 'Gold', 'slug' => 'gold', 'points_threshold' => 1000]);
    $this->svc = new LoyaltyService;
});

function makeCheckedOutReservation($property, $guest, string $ref, int $totalRoom): Reservation
{
    return Reservation::create([
        'property_id' => $property->id, 'ref' => $ref, 'primary_guest_id' => $guest->id,
        'check_in' => now(), 'check_out' => now()->addDays(2), 'nights' => 2, 'adults' => 1,
        'status' => 'checked_out', 'total_room' => $totalRoom, 'grand_total' => $totalRoom, 'balance' => 0, 'currency' => 'IDR',
    ]);
}

it('member earns points from stay', function () {
    $g = Guest::create(['property_id' => $this->property->id, 'first_name' => 'Earn', 'email' => 'earn@x.com']);
    $member = $this->svc->enroll($g);
    $r = makeCheckedOutReservation($this->property, $g, 'ER-001', 5000000); // 5jt × 0.0001 = 500

    $tx = $this->svc->awardForStay($r);

    expect($tx)->not->toBeNull();
    expect($tx->type)->toBe('earn');
    expect($tx->points)->toBe(500);
    expect($member->fresh()->points_balance)->toBe(500);
    expect($member->fresh()->lifetime_points)->toBe(500);
});

it('tier upgrades when threshold reached', function () {
    $g = Guest::create(['property_id' => $this->property->id, 'first_name' => 'Tier', 'email' => 'tier@x.com']);
    $this->svc->enroll($g);
    $r = makeCheckedOutReservation($this->property, $g, 'ER-002', 15000000); // 1500 pts

    $this->svc->awardForStay($r);

    expect($g->fresh('loyaltyMember')->loyaltyMember->tier?->slug)->toBe('gold');
});

it('redeem voucher reduces points', function () {
    $g = Guest::create(['property_id' => $this->property->id, 'first_name' => 'Redeem', 'email' => 'redeem@x.com']);
    $member = $this->svc->enroll($g);
    $r = makeCheckedOutReservation($this->property, $g, 'ER-003', 15000000); // 1500 pts
    $this->svc->awardForStay($r);

    $tx = $this->svc->redeem($member->fresh(), 400, 'Voucher F&B 400 pts');

    expect($tx)->not->toBeNull();
    expect($tx->type)->toBe('redeem');
    expect($tx->points)->toBe(-400);
    expect($member->fresh()->points_balance)->toBe(1100);
});

it('redeem exceeding balance is rejected', function () {
    $g = Guest::create(['property_id' => $this->property->id, 'first_name' => 'Over', 'email' => 'over@x.com']);
    $member = $this->svc->enroll($g);
    $r = makeCheckedOutReservation($this->property, $g, 'ER-004', 5000000); // 500 pts
    $this->svc->awardForStay($r);
    $before = $member->fresh()->points_balance;

    $result = $this->svc->redeem($member->fresh(), $before + 100, 'Voucher over balance');

    expect($result)->toBeNull();
    expect($member->fresh()->points_balance)->toBe($before);
});
