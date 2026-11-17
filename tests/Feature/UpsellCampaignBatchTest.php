<?php

use App\Models\Guest;
use App\Models\Property;
use App\Models\Reservation;
use App\Models\UpsellCampaign;
use App\Models\UpsellOffer;
use App\Services\Revenue\UpsellPreArrivalService;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Upsell Batch Hotel', 'slug' => 'upsell-batch-'.uniqid(), 'region_code' => 'ID-JK', 'total_rooms' => 10, 'is_active' => true,
    ]);
    $this->offer = UpsellOffer::create([
        'property_id' => $this->property->id, 'name' => 'Late Checkout', 'type' => 'late_checkout',
        'price' => 150000, 'is_active' => true,
    ]);

    $makeGuestReservation = function (string $tag) {
        $guest = Guest::create([
            'property_id' => $this->property->id, 'first_name' => 'Batch', 'last_name' => $tag,
            'email' => 'batch-'.$tag.'-'.uniqid().'@example.com', 'phone' => '0812'.rand(10000000, 99999999),
        ]);
        $reservation = Reservation::create([
            'property_id' => $this->property->id, 'ref' => 'UB-'.$tag.'-'.uniqid(), 'primary_guest_id' => $guest->id,
            'check_in' => today()->addDays(3)->toDateString(), 'check_out' => today()->addDays(5)->toDateString(),
            'nights' => 2, 'status' => 'confirmed', 'pre_checkin_complete' => false,
            'total_room' => 1000000, 'grand_total' => 1000000, 'balance' => 1000000, 'currency' => 'IDR',
        ]);

        return [$guest, $reservation];
    };

    [$this->guestA, $this->reservationA] = $makeGuestReservation('A');
    [$this->guestB, $this->reservationB] = $makeGuestReservation('B');

    $this->campaignA = UpsellCampaign::create([
        'property_id' => $this->property->id, 'name' => 'Batch Campaign A',
        'offer_ids' => [$this->offer->id], 'status' => 'active',
        'days_before_arrival' => 3, 'channel' => 'email',
    ]);
    $this->campaignB = UpsellCampaign::create([
        'property_id' => $this->property->id, 'name' => 'Batch Campaign B',
        'offer_ids' => [$this->offer->id], 'status' => 'active',
        'days_before_arrival' => 3, 'channel' => 'email',
    ]);
    $this->pausedCampaign = UpsellCampaign::create([
        'property_id' => $this->property->id, 'name' => 'Paused Campaign',
        'offer_ids' => [$this->offer->id], 'status' => 'paused',
        'days_before_arrival' => 3, 'channel' => 'email',
    ]);

    $this->svc = app(UpsellPreArrivalService::class);
});

it('processes every active campaign in the batch run', function () {
    $results = $this->svc->runAllActiveCampaigns();

    $names = collect($results)->pluck('campaign')->all();
    expect($results)->toHaveCount(2)
        ->and($names)->toContain($this->campaignA->name)
        ->and($names)->toContain($this->campaignB->name);
});

it('skips inactive campaigns in the batch run', function () {
    $results = $this->svc->runAllActiveCampaigns();

    $names = collect($results)->pluck('campaign')->all();
    expect($names)->not->toContain($this->pausedCampaign->name);
    expect($this->pausedCampaign->fresh()->sent_count)->toBe(0);
});

it('returns a correct aggregate result for the batch', function () {
    $results = $this->svc->runAllActiveCampaigns();

    // Dua reservasi memenuhi syarat untuk setiap kampanye aktif.
    foreach ($results as $row) {
        expect($row['sent'] ?? null)->toBe(2);
    }
    expect(array_sum(array_column($results, 'sent')))->toBe(4);

    expect($this->campaignA->fresh()->sent_count)->toBe(2)
        ->and($this->campaignB->fresh()->sent_count)->toBe(2);
});

it('runs the batch via the hotel:upsell-campaigns schedule entry', function () {
    $this->artisan('hotel:upsell-campaigns')->assertSuccessful();

    expect($this->campaignA->fresh()->sent_count)->toBe(2)
        ->and($this->campaignB->fresh()->sent_count)->toBe(2)
        ->and($this->pausedCampaign->fresh()->sent_count)->toBe(0);
});
