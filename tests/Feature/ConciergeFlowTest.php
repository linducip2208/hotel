<?php

use App\Models\AiUsageLog;
use App\Models\Guest;
use App\Models\Property;
use App\Services\Ai\AiUsageTracker;
use App\Services\Ai\ConciergeService;
use App\Services\Ai\SentimentAnalyzer;
use App\Services\Comm\GuestMessagingService;
use App\Services\Communication\MessagingService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('concierge fails soft without provider but the conversation is still recorded in thread/outbox', function () {
    $property = Property::create(['name' => 'CCF', 'slug' => 'ccf-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true]);
    $guest = Guest::create(['property_id' => $property->id, 'first_name' => 'C', 'email' => 'c@x.com']);
    $threads = app(GuestMessagingService::class);

    $thread = $threads->getOrCreateThread($property->id, $guest->id);
    $threads->sendMessage($thread->id, 'inbound', 'guest', 'hotel', 'Halo, jam check-in?');

    $chat = app(ConciergeService::class)->chat($property, 'Halo, jam check-in?');
    expect($chat['ok'])->toBeFalse()->and($chat)->toHaveKey('error');

    // Fallback non-AI tetap tercatat di outbox walau tanpa provider pengiriman.
    $outbox = app(MessagingService::class)->reply($thread->fresh(), 'Resepsionis kami akan segera membantu.');
    expect($outbox->direction)->toBe('outbound')
        ->and($outbox->thread_id)->toBe($thread->id)
        ->and($outbox->status)->toBe('queued');
    expect($thread->messages()->count())->toBe(2);
});

it('sentiment analyzer stays neutral without provider', function () {
    $property = Property::create(['name' => 'CSF', 'slug' => 'csf-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true]);

    expect(app(SentimentAnalyzer::class)->classify($property->id, 'Pelayanan luar biasa!'))->toBe('neutral')
        ->and(app(SentimentAnalyzer::class)->classify($property->id, 'Kamar kotor, kecewa berat'))->toBe('neutral');
});

it('blocks concierge with a clear message when the AI budget is exhausted', function () {
    $property = Property::create(['name' => 'CBF', 'slug' => 'cbf-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true]);
    $property->forceFill(['ai_monthly_token_budget' => 1500])->save();
    $property = $property->fresh();

    app(AiUsageTracker::class)->record($property, 'ai_concierge', ['prompt_tokens' => 1000, 'completion_tokens' => 600]);

    $gate = app(AiUsageTracker::class)->allowed($property->fresh(), 'ai_concierge');
    expect($gate['allowed'])->toBeFalse();

    $chat = app(ConciergeService::class)->chat($property->fresh(), 'Halo, info sarapan?');
    expect($chat['ok'])->toBeFalse()
        ->and($chat['error'])->toContain('budget');

    expect(AiUsageLog::where('property_id', $property->id)->where('status', 'blocked_budget')->count())->toBeGreaterThanOrEqual(1);
});
