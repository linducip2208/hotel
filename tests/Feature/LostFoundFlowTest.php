<?php

use App\Models\Guest;
use App\Models\Property;
use App\Models\User;
use App\Services\Hk\LostFoundService;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'LostFound Hotel', 'slug' => 'lostfound-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $this->staff = User::create([
        'name' => 'HK Staff', 'email' => 'hk@example.com', 'password' => bcrypt('secret123'),
        'property_id' => $this->property->id,
    ]);
    $this->svc = app(LostFoundService::class);
});

function lostFoundPayload(): array
{
    return [
        'name' => 'Jam tangan hitam',
        'category' => 'jewelry',
        'description' => 'Jam tangan ditemukan di lobi',
        'location_found' => 'Lobby',
        'found_at' => now(),
        'storage_location' => 'Rak HK-01',
        'disposal_days' => 90,
    ];
}

it('records a found item with generated item number', function () {
    $item = $this->svc->store($this->property->id, lostFoundPayload(), $this->staff->id);

    expect($item->status)->toBe('found')
        ->and($item->item_number)->toStartWith('LF-')
        ->and($item->found_by_user_id)->toBe($this->staff->id)
        ->and($item->property_id)->toBe($this->property->id);
});

it('matches a found item with a guest claim', function () {
    $item = $this->svc->store($this->property->id, lostFoundPayload(), $this->staff->id);
    $guest = Guest::create([
        'property_id' => $this->property->id, 'first_name' => 'Budi', 'last_name' => 'Santoso',
    ]);

    $claimed = $this->svc->claim($item->id, $this->property->id, [
        'claimed_by_guest_id' => $guest->id,
        'claim_verified_by' => 'FO Manager',
    ]);

    expect($claimed->status)->toBe('claimed')
        ->and((int) $claimed->claimed_by_guest_id)->toBe($guest->id)
        ->and($claimed->claimed_at)->not->toBeNull()
        ->and($claimed->claim_verified_by)->toBe('FO Manager');
});

it('disposes an item after the retention period', function () {
    $item = $this->svc->store($this->property->id, array_merge(lostFoundPayload(), [
        'found_at' => now()->subDays(100),
        'disposal_days' => 90,
    ]), $this->staff->id);

    expect($item->fresh()->isExpired())->toBeTrue();

    $expiring = $this->svc->getExpiringItems($this->property->id);
    expect(collect($expiring)->pluck('id'))->toContain($item->id);

    $disposed = $this->svc->dispose($item->id, $this->property->id);

    expect($disposed->status)->toBe('disposed');
});

it('documents item statuses in counts and labels', function () {
    $a = $this->svc->store($this->property->id, lostFoundPayload(), $this->staff->id);
    $b = $this->svc->store($this->property->id, array_merge(lostFoundPayload(), ['name' => 'Kunci kamar']), $this->staff->id);
    $guest = Guest::create(['property_id' => $this->property->id, 'first_name' => 'Siti']);
    $this->svc->claim($a->id, $this->property->id, ['claimed_by_guest_id' => $guest->id]);
    $this->svc->dispose($b->id, $this->property->id);

    $counts = $this->svc->statusCounts($this->property->id);

    expect((int) ($counts['claimed'] ?? 0))->toBe(1)
        ->and((int) ($counts['disposed'] ?? 0))->toBe(1);

    expect($a->fresh()->statusLabel())->toBe('Diklaim')
        ->and($b->fresh()->statusLabel())->toBe('Dibuang');
});
