<?php

use App\Models\Guest;
use App\Models\Property;
use App\Models\Reservation;
use App\Models\UpsellCampaign;
use App\Models\UpsellCampaignLog;
use App\Models\UpsellOffer;
use App\Models\UpsellPresentation;
use App\Services\Revenue\UpsellPreArrivalService;

beforeEach(function () {
    $this->property = Property::create(['name' => 'UPE', 'slug' => 'upe-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 10, 'is_active' => true]);
    $this->guest = Guest::create(['property_id' => $this->property->id, 'first_name' => 'Ex', 'last_name' => 'Piry', 'email' => 'expiry@x.com', 'phone' => '08123456789']);
    $this->offer = UpsellOffer::create([
        'property_id' => $this->property->id, 'name' => 'Late Checkout', 'type' => 'late_checkout',
        'price' => 150000, 'is_active' => true,
    ]);
    $this->campaign = UpsellCampaign::create([
        'property_id' => $this->property->id, 'name' => 'Pre-Arrival Expiry', 'offer_ids' => [$this->offer->id],
        'status' => 'active', 'days_before_arrival' => 3, 'channel' => 'email',
    ]);
    $this->resConfirmed = Reservation::create([
        'property_id' => $this->property->id, 'ref' => 'EXP-CFM', 'primary_guest_id' => $this->guest->id,
        'check_in' => today()->addDays(3)->toDateString(), 'check_out' => today()->addDays(5)->toDateString(),
        'nights' => 2, 'status' => 'confirmed', 'pre_checkin_complete' => false,
        'total_room' => 1000000, 'grand_total' => 1000000, 'balance' => 1000000, 'currency' => 'IDR',
    ]);
    $this->resCheckedIn = Reservation::create([
        'property_id' => $this->property->id, 'ref' => 'EXP-CKI', 'primary_guest_id' => $this->guest->id,
        'check_in' => today()->addDays(3)->toDateString(), 'check_out' => today()->addDays(5)->toDateString(),
        'nights' => 2, 'status' => 'checked_in', 'checked_in_at' => now(),
        'total_room' => 1000000, 'grand_total' => 1000000, 'balance' => 1000000, 'currency' => 'IDR',
    ]);
    $this->svc = app(UpsellPreArrivalService::class);
});

it('expires checked-in presentation but keeps confirmed offered and sent', function () {
    $presentCheckedIn = UpsellPresentation::create([
        'property_id' => $this->property->id, 'reservation_id' => $this->resCheckedIn->id,
        'upsell_offer_id' => $this->offer->id, 'status' => 'offered',
        'offered_at' => now(), 'price_offered' => $this->offer->price,
    ]);

    $presentConfirmed = UpsellPresentation::create([
        'property_id' => $this->property->id, 'reservation_id' => $this->resConfirmed->id,
        'upsell_offer_id' => $this->offer->id, 'status' => 'offered',
        'offered_at' => now(), 'price_offered' => $this->offer->price,
    ]);

    $result = $this->svc->runCampaign($this->campaign->id);

    expect($presentCheckedIn->fresh()->status)->toBe('expired');

    expect($presentConfirmed->fresh()->status)->toBe('offered');

    expect($result['sent'] ?? 0)->toBeGreaterThanOrEqual(1);

    expect(
        UpsellCampaignLog::where('upsell_campaign_id', $this->campaign->id)
            ->where('reservation_id', $this->resConfirmed->id)
            ->exists()
    )->toBeTrue();
});
