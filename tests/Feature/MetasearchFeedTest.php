<?php

use App\Models\Property;
use App\Models\Rate;
use App\Models\RatePlan;
use App\Models\RoomType;
use App\Services\Fo\PricingService;
use App\Services\Marketing\MetasearchService;
use Carbon\Carbon;

beforeEach(function () {
    $this->service = app(MetasearchService::class);
    $this->property = Property::create([
        'name' => 'Metasearch Hotel',
        'slug' => 'metasearch-hotel-'.uniqid(),
        'region_code' => 'ID-JK',
        'total_rooms' => 20,
        'is_active' => true,
    ]);
    $this->roomType = RoomType::create([
        'property_id' => $this->property->id,
        'code' => 'DLX',
        'name' => 'Deluxe Room',
        'slug' => 'deluxe-room-'.uniqid(),
        'max_occupancy' => 2,
        'base_rate' => 500000,
        'is_active' => true,
    ]);
    $this->ratePlan = RatePlan::create([
        'property_id' => $this->property->id,
        'code' => 'BAR',
        'name' => 'Best Available Rate',
        'is_refundable' => true,
        'is_active' => true,
    ]);
});

function metasearchFeedRate($property, $roomType, $ratePlan, string $date, float $amount): Rate
{
    return Rate::create([
        'property_id' => $property->id,
        'room_type_id' => $roomType->id,
        'rate_plan_id' => $ratePlan->id,
        'date' => $date,
        'amount' => $amount,
        'currency' => 'IDR',
    ]);
}

it('generates csv feed containing real rates from the pricing engine', function () {
    metasearchFeedRate(
        $this->property, $this->roomType, $this->ratePlan,
        now()->addDays(5)->toDateString(), 750000
    );

    $csv = $this->service->generateFeed($this->property, 'google', 'csv');

    expect($csv)->toContain('750000')
        ->and($csv)->toContain('Deluxe Room')
        ->and($csv)->toContain('google');

    $rows = array_values(array_filter(explode("\n", trim($csv))));
    expect(count($rows))->toBeGreaterThan(1, 'CSV feed must have header + at least one data row');
});

it('generates xml feed containing real rates with a valid schema', function () {
    metasearchFeedRate(
        $this->property, $this->roomType, $this->ratePlan,
        now()->addDays(5)->toDateString(), 750000
    );

    $xmlContent = $this->service->generateFeed($this->property, 'google', 'xml');

    $xml = simplexml_load_string($xmlContent);
    expect($xml)->not->toBeFalse('XML feed must be well-formed');

    expect($xml->getName())->toBe('hotel_feed')
        ->and((string) $xml['channel'])->toBe('google')
        ->and(isset($xml->property))->toBeTrue();

    $roomNodes = $xml->property->room_type;
    expect(count($roomNodes))->toBeGreaterThan(0);
    expect((string) $roomNodes[0]->rate)->toContain('750000');
    expect((string) $roomNodes[0]->rate['currency'])->toBe('IDR');
    expect(isset($roomNodes[0]->availability))->toBeTrue();
});

it('returns a valid empty feed — not an error — when the hotel has no active rates', function () {
    // No Rate rows at all: feed must still be a valid empty document.
    $csv = $this->service->generateFeed($this->property, 'google', 'csv');

    $rows = array_values(array_filter(explode("\n", trim($csv))));
    expect($rows)->toHaveCount(1, 'Empty CSV feed must contain only the header line');
    expect($rows[0])->toBe(
        'property_id,property_name,room_type,base_rate,currency,availability,check_in,check_out,channel'
    );

    $xmlContent = $this->service->generateFeed($this->property, 'google', 'xml');
    $xml = simplexml_load_string($xmlContent);
    expect($xml)->not->toBeFalse('Empty XML feed must still be well-formed');
    expect(count($xml->property->room_type))->toBe(0);
});

it('uses pricing engine amounts per stay date in the feed', function () {
    $date1 = now()->addDays(3)->startOfDay();
    $date2 = now()->addDays(4)->startOfDay();
    metasearchFeedRate($this->property, $this->roomType, $this->ratePlan, $date1->toDateString(), 800000);
    metasearchFeedRate($this->property, $this->roomType, $this->ratePlan, $date2->toDateString(), 950000);

    $pricing = app(PricingService::class);

    $quote1 = $pricing->quote($this->property, $this->roomType->id, $this->ratePlan->id, $date1->copy(), $date1->copy()->addDay());
    $quote2 = $pricing->quote($this->property, $this->roomType->id, $this->ratePlan->id, $date2->copy(), $date2->copy()->addDay());

    expect($quote1['nightly'][0]['amount'])->toBe(800000.0);
    expect($quote2['nightly'][0]['amount'])->toBe(950000.0);

    $csv = $this->service->generateFeed($this->property, 'google', 'csv');
    $rows = array_values(array_filter(explode("\n", trim($csv))));
    $dataRows = array_slice($rows, 1);

    // Satu baris feed per tanggal stay (cocokkan kolom check_in, bukan substring
    // — check_out baris tetangga bisa mengandung tanggal yang sama).
    $col = fn ($r) => str_getcsv($r);
    $rowsForDate1 = array_filter($dataRows, fn ($r) => ($col($r)[6] ?? null) === $date1->toDateString());
    expect($rowsForDate1)->toHaveCount(1, 'Feed must have exactly one row for '.$date1->toDateString());
    expect(reset($rowsForDate1))->toContain('800000');

    $rowsForDate2 = array_filter($dataRows, fn ($r) => ($col($r)[6] ?? null) === $date2->toDateString());
    expect($rowsForDate2)->toHaveCount(1, 'Feed must have exactly one row for '.$date2->toDateString());
    expect(reset($rowsForDate2))->toContain('950000');
});

it('csv header matches the required column schema', function () {
    metasearchFeedRate(
        $this->property, $this->roomType, $this->ratePlan,
        now()->addDays(5)->toDateString(), 750000
    );

    $csv = $this->service->generateFeed($this->property, 'google', 'csv');
    $header = explode("\n", trim($csv))[0];

    $columns = str_getcsv($header);
    expect($columns)->toBe([
        'property_id', 'property_name', 'room_type', 'base_rate', 'currency',
        'availability', 'check_in', 'check_out', 'channel',
    ]);

    // Every data row must have the same 9 columns.
    foreach (array_slice(array_filter(explode("\n", trim($csv))), 1) as $row) {
        expect(str_getcsv($row))->toHaveCount(9);
    }
});
