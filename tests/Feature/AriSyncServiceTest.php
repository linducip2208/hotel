<?php

use App\Models\AriSyncLog;
use App\Models\Channel;
use App\Models\Property;
use App\Services\Channel\AriSyncService;

beforeEach(function () {
    $this->property = Property::create(['name' => 'ARI', 'slug' => 'ari-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 10, 'is_active' => true]);
    // Channel tanpa kredensial → adapter wajib gagal aman (exception),
    // dan service wajib mencatat log failed.
    $this->channel = Channel::create([
        'property_id' => $this->property->id, 'code' => 'booking_com', 'name' => 'Booking.com',
        'adapter_class' => 'App\\Adapters\\Channel\\BookingComAdapter', 'is_active' => true,
    ]);
    $this->svc = app(AriSyncService::class);
});

it('resolves the configured adapter per channel code', function () {
    expect($this->svc->adapter($this->channel))->toBeInstanceOf(\App\Adapters\Channel\BookingComAdapter::class);
});

it('logs a failed ARI push when the adapter cannot sync', function () {
    try {
        $this->svc->pushAri($this->channel, [['date' => now()->toDateString(), 'available' => 5]]);
        $thrown = false;
    } catch (\Throwable) {
        $thrown = true;
    }
    expect($thrown)->toBeTrue();
    $log = AriSyncLog::where('channel_id', $this->channel->id)->where('operation', 'push_availability')->first();
    expect($log)->not->toBeNull()->and($log->status)->toBe('failed')->and($log->finished_at)->not->toBeNull();
});

it('marks channel sync failed when booking fetch fails', function () {
    try {
        $this->svc->fetchBookings($this->channel);
    } catch (\Throwable) {
    }
    $log = AriSyncLog::where('channel_id', $this->channel->id)->where('operation', 'fetch_bookings')->first();
    expect($log->status)->toBe('failed');
    expect($this->channel->fresh()->last_sync_status)->toBe('failed');
});
