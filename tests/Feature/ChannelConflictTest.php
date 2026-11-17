<?php

/*
 * ChannelConflictTest — inventory conflict (OTA vs PMS) lifecycle.
 *
 * Sources read:
 *  - App\Http\Controllers\Panel\ChannelManager\ChannelController::resolveConflict
 *  - App\Models\ChannelConflict
 *  - App\Services\Pricing\ParityAutoSuggestService (parity-alert only: analyze/autoFix
 *    operate on ChannelParityAlert, there is NO auto-suggest path for ChannelConflict)
 *
 * Pattern follows tests/Feature/ParityMonitorTest.php (RefreshDatabase via Pest.php,
 * direct model setup in beforeEach, service/HTTP behaviour assertions).
 */

use App\Models\AuditLog;
use App\Models\Channel;
use App\Models\ChannelConflict;
use App\Models\Property;
use App\Models\User;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Conflict Hotel', 'slug' => 'conflict-hotel-'.uniqid(), 'region_code' => 'ID-JK', 'total_rooms' => 20, 'is_active' => true,
    ]);
    $this->channel = Channel::create([
        'property_id' => $this->property->id, 'code' => 'booking_com', 'name' => 'Booking.com',
        'adapter_class' => 'App\\Adapters\\Channel\\BookingComAdapter', 'is_active' => true,
    ]);
    $this->user = User::create([
        'name' => 'Channel Mgr', 'email' => 'chanmgr-'.uniqid().'@x.com', 'password' => bcrypt('password'),
        'property_id' => $this->property->id, 'is_active' => true,
    ]);
    app()->instance('current_property', $this->property);
});

function inventoryConflict(Property $property, Channel $channel, array $overrides = []): ChannelConflict
{
    return ChannelConflict::create(array_merge([
        'property_id' => $property->id,
        'channel_id' => $channel->id,
        'conflict_type' => 'inventory_mismatch',
        'details' => [
            'date' => now()->addDays(5)->toDateString(),
            'room_type' => 'STD',
            'ota_value' => 0, // OTA shows sold out
            'pms_value' => 5, // PMS still holds 5 rooms
        ],
        'status' => 'open',
    ], $overrides));
}

it('creates an open inventory conflict between OTA and PMS values', function () {
    $conflict = inventoryConflict($this->property, $this->channel);

    expect($conflict->status)->toBe('open')
        ->and($conflict->conflict_type)->toBe('inventory_mismatch')
        ->and($conflict->details['ota_value'])->toBe(0)
        ->and($conflict->details['pms_value'])->toBe(5);
});

it('resolves a conflict by choosing the PMS value and records an audit entry', function () {
    $conflict = inventoryConflict($this->property, $this->channel);

    $this->actingAs($this->user)->post(route('panel.channel.conflicts.resolve', $conflict->id), [
        'notes' => 'Keep PMS value (5 rooms available)',
        'chosen_source' => 'pms',
    ])->assertRedirect();

    $conflict->refresh();

    expect($conflict->status)->toBe('resolved')
        ->and($conflict->resolved_by_user_id)->toBe($this->user->id)
        ->and($conflict->resolved_at)->not->toBeNull();

    // Resolution must be audit-trailed against the conflict.
    expect(AuditLog::where('auditable_type', ChannelConflict::class)
        ->where('auditable_id', $conflict->id)
        ->where('action', 'channel.conflict.resolved')
        ->exists())->toBeTrue();
});

it('does not create a duplicate open conflict for the same channel and type', function () {
    $attrs = [
        'property_id' => $this->property->id,
        'channel_id' => $this->channel->id,
        'conflict_type' => 'inventory_mismatch',
        'status' => 'open',
    ];

    ChannelConflict::firstOrCreate($attrs, ['details' => ['ota_value' => 0, 'pms_value' => 5]]);
    ChannelConflict::firstOrCreate($attrs, ['details' => ['ota_value' => 0, 'pms_value' => 5]]);

    expect(ChannelConflict::where($attrs)->count())->toBe(1);
});
