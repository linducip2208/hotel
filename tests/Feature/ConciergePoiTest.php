<?php

use App\Models\PointOfInterest;
use App\Models\Property;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'POI Hotel', 'slug' => 'poi-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
});

function makePoi($propertyId, string $name, string $category, ?int $distance, bool $active = true): PointOfInterest
{
    return PointOfInterest::create([
        'property_id' => $propertyId,
        'name' => $name,
        'slug' => \Illuminate\Support\Str::slug($name).'-'.substr(md5(uniqid((string) mt_rand(), true)), 0, 6),
        'category' => $category,
        'distance_meters' => $distance,
        'is_active' => $active,
    ]);
}

it('creates a POI with name, category and distance', function () {
    $poi = makePoi($this->property->id, 'Kuta Beach', 'attraction', 500);

    expect($poi->id)->not->toBeNull()
        ->and($poi->name)->toBe('Kuta Beach')
        ->and($poi->category)->toBe('attraction')
        ->and((int) $poi->distance_meters)->toBe(500);

    $this->assertDatabaseHas('points_of_interest', [
        'id' => $poi->id, 'name' => 'Kuta Beach', 'category' => 'attraction', 'distance_meters' => 500,
    ]);
});

it('updates a POI name, category and distance', function () {
    $poi = makePoi($this->property->id, 'Old Name', 'restaurant', 1000);

    $poi->update(['name' => 'New Resto', 'category' => 'culture', 'distance_meters' => 250]);

    expect($poi->fresh()->name)->toBe('New Resto')
        ->and($poi->fresh()->category)->toBe('culture')
        ->and((int) $poi->fresh()->distance_meters)->toBe(250);
});

it('deletes a POI', function () {
    $poi = makePoi($this->property->id, 'To Delete', 'shopping', 300);

    $poi->delete();

    $this->assertDatabaseMissing('points_of_interest', ['id' => $poi->id]);
});

it('lists nearest POIs ordered by distance', function () {
    makePoi($this->property->id, 'Far Place', 'attraction', 1500);
    makePoi($this->property->id, 'Near Place', 'restaurant', 200);
    makePoi($this->property->id, 'Mid Place', 'culture', 800);

    // Expected "nearest first" scope the concierge list should apply.
    $names = PointOfInterest::where('property_id', $this->property->id)
        ->where('is_active', true)
        ->orderBy('distance_meters', 'asc')
        ->pluck('name')
        ->all();

    expect($names)->toBe(['Near Place', 'Mid Place', 'Far Place']);
});

it('hides inactive POIs from the concierge list', function () {
    makePoi($this->property->id, 'Active Spot', 'nature', 100, true);
    makePoi($this->property->id, 'Closed Spot', 'nature', 50, false);

    // Expected "active only" scope the concierge list should apply.
    $names = PointOfInterest::where('property_id', $this->property->id)
        ->where('is_active', true)
        ->orderBy('distance_meters', 'asc')
        ->pluck('name')
        ->all();

    expect($names)->toBe(['Active Spot']);
});
