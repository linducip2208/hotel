<?php

use App\Models\Property;
use App\Models\Rate;
use App\Models\RatePlan;
use App\Models\RateScraperLog;
use App\Models\RateScraperTarget;
use App\Models\RateShopperSnapshot;
use App\Models\RoomType;
use App\Services\Rms\RateScraperService;

beforeEach(function () {
    $this->property = Property::create(['name' => 'RS', 'slug' => 'rs-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 10, 'is_active' => true]);
    $rt = RoomType::create(['property_id' => $this->property->id, 'code' => 'STD', 'name' => 'STD', 'slug' => 'std-rs', 'base_rate' => 500000, 'max_occupancy' => 2, 'is_active' => true]);
    $rp = RatePlan::create(['property_id' => $this->property->id, 'code' => 'BAR', 'name' => 'BAR', 'is_refundable' => true, 'is_active' => true]);
    foreach (range(0, 3) as $d) {
        Rate::create(['property_id' => $this->property->id, 'room_type_id' => $rt->id, 'rate_plan_id' => $rp->id, 'date' => now()->addDays($d)->toDateString(), 'amount' => 500000, 'currency' => 'IDR']);
    }
    $this->target = RateScraperTarget::create([
        'property_id' => $this->property->id, 'name' => 'Kompetitor A',
        'website_url' => 'https://kompetitor-a.example',
        'ota_urls' => ['booking' => 'https://booking.example/a', 'agoda' => 'https://agoda.example/a'],
        'is_active' => true,
    ]);
    $this->svc = app(RateScraperService::class);
});

it('scrapes 4 future dates into logs and shopper snapshots', function () {
    $results = $this->svc->scrapeTarget($this->target);
    expect($results)->toHaveCount(4);
    expect(RateScraperLog::where('property_id', $this->property->id)->count())->toBe(4);
    expect(RateScraperLog::where('status', 'success')->count())->toBe(4);
    // snapshot per tanggal untuk chart
    expect(RateShopperSnapshot::where('property_id', $this->property->id)->count())->toBe(4);
    $snap = RateShopperSnapshot::first();
    expect((float) $snap->our_rate)->toBe(500000.0)
        ->and((float) $snap->avg_competitor_rate)->toBeGreaterThan(0);
});

it('marks targets without sources as failed without crashing', function () {
    $empty = RateScraperTarget::create(['property_id' => $this->property->id, 'name' => 'Tanpa Sumber', 'is_active' => true]);
    $results = $this->svc->scrapeTarget($empty);
    expect($results)->toHaveCount(4);
    expect(RateScraperLog::where('rate_scraper_target_id', $empty->id)->where('status', 'failed')->count())->toBe(4);
});
