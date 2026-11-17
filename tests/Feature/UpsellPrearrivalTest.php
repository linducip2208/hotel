<?php

use App\Models\Guest;
use App\Models\Property;
use App\Models\Reservation;
use App\Models\UpsellCampaign;
use App\Models\UpsellOffer;
use App\Models\UpsellPresentation;
use App\Services\Revenue\UpsellPreArrivalService;

beforeEach(function () {
    $this->property = Property::create(['name' => 'UPP', 'slug' => 'upp-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 10, 'is_active' => true]);
    $this->guest = Guest::create(['property_id' => $this->property->id, 'first_name' => 'Pre', 'last_name' => 'Arrival', 'email' => 'pre@x.com', 'phone' => '08123456789']);
    $this->offer = UpsellOffer::create([
        'property_id' => $this->property->id, 'name' => 'Late Checkout', 'type' => 'late_checkout',
        'price' => 150000, 'is_active' => true,
    ]);
    $this->campaign = UpsellCampaign::create([
        'property_id' => $this->property->id, 'name' => 'Pre-Arrival Blast', 'offer_ids' => [$this->offer->id],
        'status' => 'active', 'days_before_arrival' => 3, 'channel' => 'email',
    ]);
    $this->reservation = Reservation::create([
        'property_id' => $this->property->id, 'ref' => 'PRE-1', 'primary_guest_id' => $this->guest->id,
        'check_in' => today()->addDays(3)->toDateString(), 'check_out' => today()->addDays(5)->toDateString(),
        'nights' => 2, 'status' => 'confirmed', 'pre_checkin_complete' => false,
        'total_room' => 1000000, 'grand_total' => 1000000, 'balance' => 1000000, 'currency' => 'IDR',
    ]);
    $this->svc = app(UpsellPreArrivalService::class);
});

it('offers eligible pre-arrival guests', function () {
    $result = $this->svc->runCampaign($this->campaign->id);

    expect($result['sent'])->toBe(1);

    $presentation = UpsellPresentation::where('reservation_id', $this->reservation->id)->first();
    expect($presentation)->not->toBeNull()
        ->and($presentation->status)->toBe('offered')
        ->and((float) $presentation->price_offered)->toBe(150000.0);
});

it('expires the offer after check-in', function () {
    $presentation = UpsellPresentation::create([
        'property_id' => $this->property->id, 'reservation_id' => $this->reservation->id,
        'upsell_offer_id' => $this->offer->id, 'status' => 'offered',
        'offered_at' => now(), 'price_offered' => $this->offer->price,
    ]);

    $this->reservation->update(['status' => 'checked_in', 'checked_in_at' => now()]);

    $result = $this->svc->runCampaign($this->campaign->id);
    expect($result['sent'] ?? 0)->toBe(0);

    expect($presentation->fresh()->status)->toBe('expired');
});

it('records price_accepted on accept', function () {
    $presentation = UpsellPresentation::create([
        'property_id' => $this->property->id, 'reservation_id' => $this->reservation->id,
        'upsell_offer_id' => $this->offer->id, 'status' => 'offered',
        'offered_at' => now(), 'price_offered' => $this->offer->price,
    ]);

    $this->svc->recordAcceptance($presentation->id);

    $fresh = $presentation->fresh();
    expect($fresh->status)->toBe('accepted')
        ->and((float) $fresh->price_accepted)->toBe((float) $fresh->price_offered);
});
