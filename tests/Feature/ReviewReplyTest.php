<?php

use App\Models\Property;
use App\Models\Review;
use App\Services\Ai\ReviewReplyGenerator;
use App\Services\Integrations\ProviderRegistry;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

class FakeReviewChatAdapter
{
    public array $seen = [];

    public function chat(array $messages, array $options = []): array
    {
        $this->seen[] = $messages;

        return ['ok' => true, 'content' => 'Terima kasih atas ulasan Anda.'];
    }
}

it('fails soft without a provider and never throws', function () {
    $property = Property::create([
        'name' => 'RR', 'slug' => 'rr-hotel', 'region_code' => 'ID-JK',
        'total_rooms' => 5, 'is_active' => true,
    ]);

    $negative = Review::create(['property_id' => $property->id, 'rating' => 1, 'comment' => 'Kamar kotor, AC mati.']);
    $positive = Review::create(['property_id' => $property->id, 'rating' => 5, 'comment' => 'Pelayanan luar biasa!']);

    // Tanpa provider di DB, registry asli mengembalikan null → soft-fail.
    foreach ([$negative, $positive] as $review) {
        $result = null;
        try {
            $result = app(ReviewReplyGenerator::class)->generate($review);
        } catch (\Throwable $e) {
            $this->fail('generate() threw instead of failing soft: '.$e->getMessage());
        }

        expect($result['ok'])->toBeFalse()
            ->and($result)->toHaveKey('error')
            ->and($result['error'])->toBeString()->not->toBeEmpty();
    }
});

it('builds different prompts for negative vs positive reviews when a provider exists', function () {
    $property = Property::create([
        'name' => 'RR2', 'slug' => 'rr2-hotel', 'region_code' => 'ID-JK',
        'total_rooms' => 5, 'is_active' => true,
    ]);

    $fake = new FakeReviewChatAdapter;

    $this->mock(ProviderRegistry::class, function ($mock) use ($fake) {
        $mock->shouldReceive('forFeature')->andReturn($fake);
    });

    $negative = Review::create(['property_id' => $property->id, 'rating' => 1, 'comment' => 'Kamar kotor, AC mati.']);
    $positive = Review::create(['property_id' => $property->id, 'rating' => 5, 'comment' => 'Pelayanan luar biasa!']);

    $negResult = app(ReviewReplyGenerator::class)->generate($negative);
    $posResult = app(ReviewReplyGenerator::class)->generate($positive);

    expect($negResult['ok'])->toBeTrue()->and($negResult)->toHaveKey('reply');
    expect($posResult['ok'])->toBeTrue()->and($posResult)->toHaveKey('reply');

    expect($fake->seen)->toHaveCount(2);

    [$negMessages, $posMessages] = $fake->seen;

    // Struktur pesan: [system, user].
    foreach ([$negMessages, $posMessages] as $messages) {
        expect($messages)->toHaveCount(2)
            ->and($messages[0]['role'])->toBe('system')
            ->and($messages[1]['role'])->toBe('user');
    }

    // Prompt berbeda berdasarkan sentimen.
    expect($negMessages)->not->toEqual($posMessages)
        ->and($negMessages[0]['content'])->toContain('Sentiment: negative')
        ->and($posMessages[0]['content'])->toContain('Sentiment: positive')
        ->and($negMessages[1]['content'])->toContain('rating 1/5')
        ->and($posMessages[1]['content'])->toContain('rating 5/5');
});
