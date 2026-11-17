<?php

use App\Adapters\Channel\BaseChannelAdapter;
use App\Models\AriSyncLog;
use App\Models\Channel;
use App\Models\Property;
use App\Services\Channel\AriSyncService;

class FakeTestChannelAdapter extends BaseChannelAdapter
{
    public static array $pushed = [];

    public static ?string $fetchedSince = null;

    public static int $fetchCalls = 0;

    public function pushAvailability(array $updates): array
    {
        static::$pushed = $updates;

        return ['ok' => true, 'message' => 'OK', 'pushed' => count($updates)];
    }

    public function pushRates(array $updates): array
    {
        return ['ok' => true, 'message' => 'OK'];
    }

    public function pushRestrictions(array $updates): array
    {
        return ['ok' => true, 'message' => 'OK'];
    }

    public function fetchBookings(?\DateTimeInterface $since = null): array
    {
        static::$fetchedSince = $since?->format('Y-m-d H:i:s');
        static::$fetchCalls++;

        return ['bookings' => [
            ['channel_ref' => 'BK-1', 'guest_name' => 'Test Guest', 'check_in' => '2026-01-01', 'check_out' => '2026-01-02', 'total' => 100, 'status' => 'confirmed'],
        ]];
    }

    public function test(): array
    {
        return ['ok' => true, 'message' => 'OK'];
    }

    protected function defaultBaseUrl(): string
    {
        return 'https://fake.test/';
    }
}

beforeEach(function () {
    FakeTestChannelAdapter::$pushed = [];
    FakeTestChannelAdapter::$fetchedSince = null;
    FakeTestChannelAdapter::$fetchCalls = 0;

    config()->set('integrations.channel_adapters.fake_test', FakeTestChannelAdapter::class);

    $this->property = Property::create(['name' => 'ARI OK', 'slug' => 'ari-ok-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 10, 'is_active' => true]);
    $this->channel = Channel::create([
        'property_id' => $this->property->id, 'code' => 'fake_test', 'name' => 'Fake Test',
        'adapter_class' => FakeTestChannelAdapter::class, 'is_active' => true,
    ]);
    $this->svc = app(AriSyncService::class);
});

it('logs a successful ARI push with finished_at set', function () {
    $result = $this->svc->pushAri($this->channel, [['date' => now()->toDateString(), 'available' => 5]]);

    expect($result['ok'])->toBeTrue();
    expect(FakeTestChannelAdapter::$pushed)->toHaveCount(1);

    $log = AriSyncLog::where('channel_id', $this->channel->id)->where('operation', 'push_availability')->first();
    expect($log)->not->toBeNull()->and($log->status)->toBe('success')->and($log->finished_at)->not->toBeNull();
});

it('updates last_sync_at and logs success on booking fetch', function () {
    expect($this->channel->last_sync_at)->toBeNull();

    $result = $this->svc->fetchBookings($this->channel);

    expect($result['bookings'])->toHaveCount(1);
    expect($this->channel->fresh()->last_sync_at)->not->toBeNull();

    $log = AriSyncLog::where('channel_id', $this->channel->id)->where('operation', 'fetch_bookings')->first();
    expect($log)->not->toBeNull()->and($log->status)->toBe('success')->and($log->finished_at)->not->toBeNull();
});
