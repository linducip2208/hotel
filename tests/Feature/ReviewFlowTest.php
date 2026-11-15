<?php

use App\Models\Property;
use App\Models\Review;
use App\Services\Ai\ReviewReplyGenerator;
use App\Services\Integrations\ProviderRegistry;
use App\Services\Marketing\ReviewAggregatorService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('stores multi-source reviews and aggregates rating correctly', function () {
    $property = Property::create(['name' => 'RV', 'slug' => 'rv-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true]);

    Review::create(['property_id' => $property->id, 'source' => 'google', 'external_id' => 'g-1', 'rating' => 5, 'comment' => 'Bagus!', 'author_name' => 'A', 'reviewed_at' => now(), 'is_public' => true, 'is_published' => true]);
    Review::create(['property_id' => $property->id, 'source' => 'google', 'external_id' => 'g-2', 'rating' => 4, 'comment' => 'Lumayan', 'author_name' => 'B', 'reviewed_at' => now(), 'is_public' => true, 'is_published' => true]);
    Review::create(['property_id' => $property->id, 'source' => 'booking', 'external_id' => 'b-1', 'rating' => 3, 'comment' => 'Biasa', 'author_name' => 'C', 'reviewed_at' => now(), 'is_public' => true, 'is_published' => true]);
    Review::create(['property_id' => $property->id, 'source' => 'internal', 'external_id' => 'i-1', 'rating' => 5, 'comment' => 'Internal', 'author_name' => 'D', 'reviewed_at' => now(), 'is_public' => true, 'is_published' => true]);
    // non-publik tidak boleh masuk agregat
    Review::create(['property_id' => $property->id, 'source' => 'google', 'external_id' => 'g-hidden', 'rating' => 1, 'comment' => 'Hidden', 'author_name' => 'X', 'reviewed_at' => now(), 'is_public' => false, 'is_published' => false]);

    $stats = app(ReviewAggregatorService::class)->getReviewStats($property);

    expect($stats['total'])->toBe(4)
        ->and($stats['avgRating'])->toBe(4.3) // (5+4+3+5)/4 = 4.25 → 4.3
        ->and($stats['byRating'][5])->toBe(2)
        ->and($stats['byRating'][1])->toBe(0);

    $bySource = collect($stats['bySource'])->keyBy('source');
    expect($bySource['google']['count'])->toBe(2)
        ->and($bySource['booking']['count'])->toBe(1)
        ->and($bySource['internal']['count'])->toBe(1);
});

it('pull google reviews returns empty without provider instead of crashing', function () {
    $property = Property::create(['name' => 'RV2', 'slug' => 'rv2-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true]);

    $result = app(ReviewAggregatorService::class)->pullGoogleReviews($property);

    expect($result)->toBe([]);
});

it('reply generator soft-fails without provider and succeeds with fake provider', function () {
    $property = Property::create(['name' => 'RV3', 'slug' => 'rv3-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true]);
    $review = Review::create(['property_id' => $property->id, 'source' => 'google', 'external_id' => 'g-9', 'rating' => 2, 'comment' => 'AC bocor, kecewa.', 'author_name' => 'E', 'reviewed_at' => now(), 'is_public' => true, 'is_published' => true]);

    // tanpa provider → soft-fail seperti pola AiFallbackAndBudgetTest
    $fail = app(ReviewReplyGenerator::class)->generate($review);
    expect($fail['ok'])->toBeFalse()->and($fail)->toHaveKey('error');

    // dengan provider fake → reply terisi
    $fakeAdapter = new class
    {
        public function chat(array $messages, ?string $model = null, array $options = []): array
        {
            return ['ok' => true, 'content' => 'Terima kasih atas ulasan Anda, kami mohon maaf dan akan perbaiki.'];
        }
    };
    $registry = Mockery::mock(ProviderRegistry::class);
    $registry->shouldReceive('forFeature')->with($property->id, 'ai_review_reply')->andReturn($fakeAdapter);

    $ok = (new ReviewReplyGenerator($registry))->generate($review);
    expect($ok['ok'])->toBeTrue()->and($ok['reply'])->not->toBeEmpty();
});
