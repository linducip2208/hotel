<?php

use App\Models\Guest;
use App\Models\GuestProfile;
use App\Models\Property;
use App\Models\Reservation;
use App\Models\RfmSegmentRule;
use App\Services\Guest\RfmSegmentationService;

beforeEach(function () {
    $this->property = Property::create(['name' => 'RFM Hotel', 'slug' => 'rfm-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 10, 'is_active' => true]);
    $this->svc = new RfmSegmentationService;
});

function makeRfmGuest($property, string $name, string $email, string $ref, int $stays, float $ltv, int $daysAgoCheckout): Guest
{
    $g = Guest::create(['property_id' => $property->id, 'first_name' => $name, 'email' => $email]);
    GuestProfile::create(['guest_id' => $g->id, 'total_stays' => $stays, 'total_lifetime_value' => $ltv]);
    $out = now()->subDays($daysAgoCheckout);
    Reservation::create([
        'property_id' => $property->id, 'ref' => $ref, 'primary_guest_id' => $g->id,
        'check_in' => $out->copy()->subDays(2), 'check_out' => $out, 'nights' => 2, 'adults' => 1,
        'status' => 'checked_out', 'total_room' => $ltv, 'grand_total' => $ltv, 'balance' => 0, 'currency' => 'IDR',
    ]);

    return $g;
}

it('tamu champions (baru, sering, besar) masuk segmen vip', function () {
    makeRfmGuest($this->property, 'Champ', 'champ@x.com', 'RFM-C-1', 20, 50000000, 1);
    makeRfmGuest($this->property, 'Mid1', 'mid1@x.com', 'RFM-C-2', 10, 20000000, 5);
    makeRfmGuest($this->property, 'Mid2', 'mid2@x.com', 'RFM-C-3', 6, 12000000, 10);
    makeRfmGuest($this->property, 'Low1', 'low1@x.com', 'RFM-C-4', 3, 6000000, 30);
    makeRfmGuest($this->property, 'Low2', 'low2@x.com', 'RFM-C-5', 1, 1000000, 200);

    $count = $this->svc->calculateAll($this->property->id);

    expect($count)->toBe(5);
    $champ = Guest::where('email', 'champ@x.com')->first()->fresh('profile');
    expect((int) $champ->profile->rfm_score)->toBe(15);
    expect($champ->profile->rfm_segment)->toBe('vip');
    expect($champ->profile->rfm_calculated_at)->not->toBeNull();
    expect($champ->fresh()->tags)->toContain('vip');
});

it('tamu hibernating (lama tak kembali tapi bernilai) terdeteksi', function () {
    // H: stays paling sedikit (F=1), checkout paling lama (R=1), LTV peringkat 7/10 (M=4) => total 6 => hibernating
    makeRfmGuest($this->property, 'Hiber', 'hiber@x.com', 'RFM-H-0', 1, 60000000, 400);
    $ltvs = [10000000, 20000000, 30000000, 40000000, 50000000, 55000000, 70000000, 80000000, 90000000];
    foreach (range(2, 10) as $i) {
        makeRfmGuest($this->property, "Aktif{$i}", "aktif{$i}@x.com", "RFM-H-{$i}", $i, $ltvs[$i - 2], $i);
    }

    $count = $this->svc->calculateAll($this->property->id);

    expect($count)->toBe(10);
    $hiber = Guest::where('email', 'hiber@x.com')->first()->fresh('profile');
    expect((int) $hiber->profile->rfm_score)->toBe(6);
    expect($hiber->profile->rfm_segment)->toBe('hibernating');
    expect($hiber->fresh()->tags)->toContain('hibernating');
});

it('aturan threshold kustom dari DB dipakai untuk penentuan segmen', function () {
    $g = makeRfmGuest($this->property, 'Custom', 'custom@x.com', 'RFM-T-1', 5, 25000000, 2);
    RfmSegmentRule::create([
        'property_id' => $this->property->id,
        'segment_name' => 'vip',
        'recency_min' => 1, 'frequency_min' => 1, 'monetary_min' => 1,
        'color' => 'gold', 'is_active' => true,
        'auto_actions' => [['type' => 'tag_guest', 'tag' => 'vip-perk']],
    ]);

    $this->svc->calculateAll($this->property->id);

    // Tamu tunggal: R=5, F=3, M=3 (skor 11) => memenuhi threshold kustom vip (1/1/1), harusnya vip.
    $profile = GuestProfile::where('guest_id', $g->id)->first();
    expect((int) $profile->rfm_score)->toBe(11);
    expect($profile->rfm_segment)->toBe('vip');
});
