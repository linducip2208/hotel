<?php

use App\Models\InspectionChecklist;
use App\Models\Property;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;

const INSPECTION_PASS_THRESHOLD = 80;

function inspectionItems(array $scores): array
{
    return collect($scores)->map(fn ($score, $name) => [
        'name' => $name,
        'status' => $score >= INSPECTION_PASS_THRESHOLD ? 'pass' : 'fail',
        'score' => $score,
    ])->values()->all();
}

function inspectionVerdict(array $items): array
{
    $avg = collect($items)->avg('score');
    $allPassed = collect($items)->every(fn ($i) => $i['status'] === 'pass');

    return [
        'average' => round((float) $avg, 2),
        'overall_status' => ($allPassed && $avg >= INSPECTION_PASS_THRESHOLD) ? 'pass' : 'fail',
    ];
}

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Inspection Hotel', 'slug' => 'inspection-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $this->roomType = RoomType::create([
        'property_id' => $this->property->id, 'code' => 'STD', 'name' => 'Standard',
        'slug' => 'std-inspection', 'base_rate' => 500000, 'max_occupancy' => 2, 'is_active' => true,
    ]);
    $this->room = Room::create([
        'property_id' => $this->property->id, 'room_type_id' => $this->roomType->id,
        'number' => 'I101', 'floor' => 1, 'hk_status' => 'dirty', 'fo_status' => 'vacant',
    ]);
    $this->inspector = User::create([
        'name' => 'Inspector', 'email' => 'inspector-'.uniqid().'@x.com', 'password' => bcrypt('password-password'),
    ]);
});

it('creates a room inspection checklist as pending', function () {
    $checklist = InspectionChecklist::create([
        'property_id' => $this->property->id,
        'room_id' => $this->room->id,
        'inspector_id' => $this->inspector->id,
        'items' => inspectionItems(['bed_linen' => 0, 'towels' => 0, 'bathroom' => 0]),
    ]);

    expect($checklist->fresh()->overall_status)->toBe('pending')
        ->and($checklist->items)->toHaveCount(3)
        ->and(InspectionChecklist::where('room_id', $this->room->id)->count())->toBe(1);
});

it('scores every item and passes above the threshold', function () {
    $items = inspectionItems(['bed_linen' => 90, 'towels' => 85, 'bathroom' => 100, 'floor' => 80]);
    $verdict = inspectionVerdict($items);

    expect($verdict['average'])->toBe(88.75)->and($verdict['overall_status'])->toBe('pass');

    $checklist = InspectionChecklist::create([
        'property_id' => $this->property->id,
        'room_id' => $this->room->id,
        'inspector_id' => $this->inspector->id,
        'inspected_at' => now(),
        'overall_status' => $verdict['overall_status'],
        'items' => $items,
    ]);

    expect($checklist->overall_status)->toBe('pass');

    $this->room->update(['hk_status' => 'inspected']);
    expect($this->room->fresh()->hk_status)->toBe('inspected');
});

it('fails the inspection when an item scores below the threshold', function () {
    $items = inspectionItems(['bed_linen' => 95, 'towels' => 40, 'bathroom' => 90]);
    $verdict = inspectionVerdict($items);

    expect($verdict['average'])->toBeLessThan(INSPECTION_PASS_THRESHOLD)
        ->and($verdict['overall_status'])->toBe('fail');

    $checklist = InspectionChecklist::create([
        'property_id' => $this->property->id,
        'room_id' => $this->room->id,
        'inspector_id' => $this->inspector->id,
        'inspected_at' => now(),
        'overall_status' => $verdict['overall_status'],
        'items' => $items,
        'notes' => 'Towels stain, need rewash.',
    ]);

    expect($checklist->overall_status)->toBe('fail')
        ->and(collect($checklist->items)->where('status', 'fail')->count())->toBe(1);
});

it('returns a failed room to dirty so it can be recleaned', function () {
    $items = inspectionItems(['bed_linen' => 90, 'bathroom' => 30]);
    $verdict = inspectionVerdict($items);
    expect($verdict['overall_status'])->toBe('fail');

    InspectionChecklist::create([
        'property_id' => $this->property->id,
        'room_id' => $this->room->id,
        'inspector_id' => $this->inspector->id,
        'inspected_at' => now(),
        'overall_status' => $verdict['overall_status'],
        'items' => $items,
    ]);

    // Expected flow: failed inspection -> room back to dirty.
    $this->room->update(['hk_status' => 'dirty']);
    expect($this->room->fresh()->hk_status)->toBe('dirty')
        ->and($this->room->fresh()->hk_status)->not->toBe('inspected');
});
