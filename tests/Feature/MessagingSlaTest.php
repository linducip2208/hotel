<?php

use App\Models\Guest;
use App\Models\Property;
use App\Services\Comm\GuestMessagingService;

it('keeps messaging sla queue: unread inbound is active, reading resets, resolved leaves', function () {
    $property = Property::create(['name' => 'SLA', 'slug' => 'sla-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true]);
    $guest = Guest::create(['property_id' => $property->id, 'first_name' => 'S', 'email' => 's@x.com']);
    $svc = app(GuestMessagingService::class);

    $thread = $svc->getOrCreateThread($property->id, $guest->id);
    $svc->sendMessage($thread->id, 'inbound', 'guest', 'hotel', 'AC kurang dingin, mohon bantuan');

    // 1. thread dengan pesan inbound tak dibaca masuk antrean aktif
    expect($thread->fresh()->unread_count)->toBe(1);
    $active = $svc->getActiveThreads($property->id);
    expect(collect($active)->pluck('id'))->toContain($thread->id);

    // 2. markThreadRead mereset unread
    $svc->markThreadRead($thread->id);
    expect($thread->fresh()->unread_count)->toBe(0);

    // 3. thread resolved keluar dari antrean aktif
    $thread->update(['status' => 'resolved']);
    $activeAfter = $svc->getActiveThreads($property->id);
    expect(collect($activeAfter)->pluck('id'))->not->toContain($thread->id);
});
