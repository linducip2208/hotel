<?php

use App\Models\Employee;
use App\Models\PerformanceReview;
use App\Models\Property;
use App\Models\User;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Performance Hotel', 'slug' => 'performance-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $this->reviewer = User::create([
        'name' => 'HR Reviewer', 'email' => 'reviewer@test.com', 'password' => bcrypt('password'),
        'property_id' => $this->property->id, 'is_active' => true,
    ]);
    $this->emp = fn (string $no, string $first) => Employee::create([
        'property_id' => $this->property->id, 'employee_no' => $no,
        'first_name' => $first, 'last_name' => 'Test',
        'position' => 'Staff', 'department' => 'Front Office',
        'joined_at' => '2025-01-01', 'basic_salary' => 4000000,
        'employment_type' => 'permanent', 'is_active' => true,
    ]);
});

it('creates a review cycle with scores', function () {
    $emp = ($this->emp)('EMP-2026-RV01', 'Rina');

    $review = PerformanceReview::create([
        'property_id' => $this->property->id,
        'employee_id' => $emp->id,
        'reviewer_id' => $this->reviewer->id,
        'review_date' => '2026-06-30',
        'period_start' => '2026-01-01',
        'period_end' => '2026-06-30',
        'scores' => ['service' => 5, 'teamwork' => 4, 'attendance' => 5],
        'strengths' => 'Great attitude',
        'improvements' => 'Time management',
        'overall_rating' => 5,
        'status' => 'draft',
    ]);

    expect($review->scores)->toBe(['service' => 5, 'teamwork' => 4, 'attendance' => 5])
        ->and($review->status)->toBe('draft')
        ->and($review->employee_id)->toBe($emp->id);
});

it('computes average score as final rating', function () {
    $emp = ($this->emp)('EMP-2026-RV02', 'Doni');

    $review = PerformanceReview::create([
        'property_id' => $this->property->id,
        'employee_id' => $emp->id,
        'reviewer_id' => $this->reviewer->id,
        'review_date' => '2026-06-30',
        'period_start' => '2026-01-01',
        'period_end' => '2026-06-30',
        'scores' => ['service' => 5, 'teamwork' => 4, 'attendance' => 3],
        'status' => 'draft',
    ]);

    $expectedAverage = round(array_sum($review->scores) / count($review->scores), 1);

    // The system must derive the final rating from the score aspects.
    expect((float) $review->fresh()->overall_rating)->toBe($expectedAverage);
});

it('locks a review after final submit', function () {
    $emp = ($this->emp)('EMP-2026-RV03', 'Sinta');

    $review = PerformanceReview::create([
        'property_id' => $this->property->id,
        'employee_id' => $emp->id,
        'reviewer_id' => $this->reviewer->id,
        'review_date' => '2026-06-30',
        'period_start' => '2026-01-01',
        'period_end' => '2026-06-30',
        'scores' => ['service' => 4, 'teamwork' => 4, 'attendance' => 4],
        'overall_rating' => 4,
        'status' => 'draft',
    ]);

    // Submit final.
    $review->update(['status' => 'completed']);

    // A finalized review must be locked: this update must NOT take effect.
    $review->update(['overall_rating' => 1, 'scores' => ['service' => 1, 'teamwork' => 1, 'attendance' => 1]]);

    expect($review->fresh()->overall_rating)->toBe(4);
});

it('excludes employees without reviews from recap', function () {
    $withReview = ($this->emp)('EMP-2026-RV04', 'Bima');
    $withoutReview = ($this->emp)('EMP-2026-RV05', 'Candra');

    PerformanceReview::create([
        'property_id' => $this->property->id,
        'employee_id' => $withReview->id,
        'reviewer_id' => $this->reviewer->id,
        'review_date' => '2026-06-30',
        'period_start' => '2026-01-01',
        'period_end' => '2026-06-30',
        'scores' => ['service' => 5, 'teamwork' => 5, 'attendance' => 5],
        'overall_rating' => 5,
        'status' => 'completed',
    ]);

    $recapEmployeeIds = PerformanceReview::where('property_id', $this->property->id)
        ->distinct()->pluck('employee_id');

    expect($recapEmployeeIds)->toContain($withReview->id)
        ->and($recapEmployeeIds)->not->toContain($withoutReview->id);
});
