<?php

use App\Models\Guest;
use App\Models\Property;
use App\Models\Referral;
use App\Services\Marketing\ReferralService;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Referral Hotel', 'slug' => 'referral-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $this->referrer = Guest::create([
        'property_id' => $this->property->id, 'first_name' => 'Referrer', 'email' => 'referrer@test.id',
    ]);
    $this->referee = Guest::create([
        'property_id' => $this->property->id, 'first_name' => 'Referee', 'email' => 'referee@test.id',
    ]);
    $this->svc = app(ReferralService::class);
});

it('generates a referral code for a guest', function () {
    $code = $this->svc->generateCode($this->referrer);

    expect($code->code)->not->toBeEmpty()
        ->and($code->owner_guest_id)->toBe($this->referrer->id)
        ->and($code->is_active)->toBeTrue();

    // regenerating for the same guest returns the existing code, not a duplicate
    $again = $this->svc->generateCode($this->referrer);
    expect($again->id)->toBe($code->id);
});

it('redeems a code for a new guest and rewards both parties', function () {
    $code = $this->svc->generateCode($this->referrer);

    $referral = $this->svc->trackReferral($code->code, $this->referee);

    expect($referral)->not->toBeNull()
        ->and($referral->referrer_guest_id)->toBe($this->referrer->id)
        ->and($referral->referred_guest_id)->toBe($this->referee->id)
        ->and($referral->status)->toBe('pending');

    $this->svc->completeReferral($referral, 50000);

    $referral->refresh();
    $code->refresh();

    // reward recorded on the referral and visible to both sides
    expect($referral->status)->toBe('completed')
        ->and($referral->is_rewarded)->toBeTrue()
        ->and((float) $referral->reward_amount)->toBe(50000.0)
        ->and($referral->completed_at)->not->toBeNull();

    // referrer-side aggregate reflects the reward
    expect($code->total_referrals)->toBe(1)
        ->and((float) $code->total_rewards_earned)->toBe(50000.0);
});

it('rejects a double redeem of the same code by the same guest', function () {
    $code = $this->svc->generateCode($this->referrer);

    $first = $this->svc->trackReferral($code->code, $this->referee);
    expect($first)->not->toBeNull();
    $this->svc->completeReferral($first, 50000);

    // second redeem attempt by the same guest must be refused
    $second = $this->svc->trackReferral($code->code, $this->referee);

    expect($second)->toBeNull()
        ->and(Referral::where('referral_code_id', $code->id)->where('referred_guest_id', $this->referee->id)->count())->toBe(1);
});
