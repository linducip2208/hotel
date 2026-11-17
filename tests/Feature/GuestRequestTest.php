<?php

use App\Models\GuestRequest;
use App\Models\Property;
use App\Models\User;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Guest Request Hotel', 'slug' => 'guest-request-hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    $this->staff = User::create([
        'name' => 'Concierge Staff',
        'email' => 'concierge@example.com',
        'password' => 'password',
    ]);
});

it('creates a guest amenity request as open', function () {
    $request = GuestRequest::create([
        'property_id' => $this->property->id,
        'category' => 'amenity',
        'subject' => 'Extra towel & amenities',
        'description' => 'Tamu minta handuk dan amenities tambahan.',
        'priority' => 'normal',
        'status' => 'open',
        'opened_at' => now(),
    ]);

    expect($request->status)->toBe('open')
        ->and($request->category)->toBe('amenity')
        ->and($request->responded_at)->toBeNull()
        ->and($request->resolved_at)->toBeNull();
    expect(GuestRequest::where('property_id', $this->property->id)->count())->toBe(1);
});

it('assigns staff and starts response SLA', function () {
    $request = GuestRequest::create([
        'property_id' => $this->property->id,
        'category' => 'amenity',
        'subject' => 'Extra pillow',
        'description' => 'Tamu minta bantal tambahan.',
        'status' => 'open',
        'opened_at' => now()->subMinutes(20),
    ]);

    $request->update(['assignee_id' => $this->staff->id, 'status' => 'in_progress']);
    $request->markResponded();
    $request->refresh();

    expect($request->assignee_id)->toBe($this->staff->id)
        ->and($request->status)->toBe('in_progress')
        ->and($request->responded_at)->not->toBeNull()
        ->and($request->response_minutes)->not->toBeNull()
        ->and($request->response_minutes)->toBeGreaterThanOrEqual(20);
});

it('resolves within SLA and records resolution time', function () {
    $request = GuestRequest::create([
        'property_id' => $this->property->id,
        'category' => 'amenity',
        'subject' => 'Air mineral tambahan',
        'description' => 'Tamu minta air mineral.',
        'status' => 'in_progress',
        'assignee_id' => $this->staff->id,
        'opened_at' => now()->subMinutes(25),
        'responded_at' => now()->subMinutes(10),
        'response_minutes' => 15,
    ]);

    $request->markResolved('Amenities diantar ke kamar, tamu puas.');
    $request->refresh();

    expect($request->status)->toBe('resolved')
        ->and($request->resolved_at)->not->toBeNull()
        ->and($request->resolution_minutes)->not->toBeNull()
        ->and($request->resolution_minutes)->toBeGreaterThanOrEqual(25)
        ->and($request->resolution_notes)->toContain('tamu puas');
});

it('detects overdue requests', function () {
    $slaMinutes = 60;

    $overdue = GuestRequest::create([
        'property_id' => $this->property->id,
        'category' => 'amenity',
        'subject' => 'Request lama belum ditangani',
        'status' => 'open',
        'opened_at' => now()->subMinutes($slaMinutes + 30),
    ]);

    $fresh = GuestRequest::create([
        'property_id' => $this->property->id,
        'category' => 'amenity',
        'subject' => 'Request baru',
        'status' => 'open',
        'opened_at' => now(),
    ]);

    $done = GuestRequest::create([
        'property_id' => $this->property->id,
        'category' => 'amenity',
        'subject' => 'Request lama tapi selesai',
        'status' => 'open',
        'opened_at' => now()->subMinutes($slaMinutes + 30),
    ]);
    $done->markResolved('Selesai walau lewat SLA.');

    $overdueList = GuestRequest::where('property_id', $this->property->id)
        ->whereNull('resolved_at')
        ->whereIn('status', ['open', 'in_progress'])
        ->where('opened_at', '<', now()->subMinutes($slaMinutes))
        ->get();

    expect($overdueList->pluck('id')->all())->toContain($overdue->id)
        ->not->toContain($fresh->id)
        ->not->toContain($done->id);
});
