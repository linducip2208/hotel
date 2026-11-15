<?php

use App\Models\DripQueue;
use App\Models\Guest;
use App\Models\Property;
use App\Models\Reservation;
use App\Services\Marketing\DripCampaignService;
use Illuminate\Support\Facades\Mail;

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Drip Hotel', 'slug' => 'drip-hotel-'.uniqid(), 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true,
    ]);
    app()->instance('current_property', $this->property);
    $this->svc = app(DripCampaignService::class);

    $this->guest = Guest::create([
        'property_id' => $this->property->id, 'first_name' => 'Drip', 'last_name' => 'Guest',
        'email' => 'drip-'.uniqid().'@example.com', 'phone' => '0812'.rand(10000000, 99999999),
    ]);
    $this->reservation = Reservation::create([
        'property_id' => $this->property->id, 'ref' => 'DRIP-'.uniqid(), 'primary_guest_id' => $this->guest->id,
        'source' => 'direct', 'check_in' => now()->addDays(7)->toDateString(),
        'check_out' => now()->addDays(9)->toDateString(), 'nights' => 2, 'status' => 'confirmed',
    ]);
});

function dripMakeCampaign(DripCampaignService $svc, string $event = 'booking_created', array $steps = []): \App\Models\DripCampaign
{
    return $svc->createCampaign(
        ['name' => 'Welcome Drip', 'trigger_event' => $event, 'is_active' => true],
        $steps ?: [
            ['delay_hours' => 0, 'channel' => 'email', 'message' => 'Halo {guest_name}, terima kasih! Ref {reservation_ref}'],
            ['delay_hours' => 24, 'channel' => 'email', 'message' => 'Jangan lupa check-in {check_in} di {property_name}'],
            ['delay_hours' => 48, 'channel' => 'email', 'message' => 'Sampai jumpa, {guest_first_name}!'],
        ]
    );
}

it('enrolls a contact into the drip when the trigger event fires', function () {
    dripMakeCampaign($this->svc);

    $this->svc->triggerCampaign('booking_created', $this->reservation);

    expect(DripQueue::where('guest_id', $this->guest->id)->count())->toBe(3)
        ->and(DripQueue::where('guest_id', $this->guest->id)->where('status', 'pending')->count())->toBe(3);
});

it('schedules one queue item per step with delay-based scheduled_at', function () {
    dripMakeCampaign($this->svc);
    $before = now();

    $this->svc->triggerCampaign('booking_created', $this->reservation);

    $items = DripQueue::where('guest_id', $this->guest->id)->with('dripStep')->orderBy('scheduled_at')->get();
    expect($items)->toHaveCount(3);
    expect($items[0]->scheduled_at->greaterThanOrEqualTo($before->copy()->subSeconds(5)))->toBeTrue();
    expect($items[0]->dripStep->delay_hours)->toBe(0);
    expect($items[1]->dripStep->delay_hours)->toBe(24);
    expect($items[2]->dripStep->delay_hours)->toBe(48);
    expect(abs($items[0]->scheduled_at->diffInSeconds($items[1]->scheduled_at) - 24 * 3600))->toBeLessThan(10);
    expect(abs($items[0]->scheduled_at->diffInSeconds($items[2]->scheduled_at) - 48 * 3600))->toBeLessThan(10);
});

it('processes only due steps and leaves future steps pending', function () {
    Mail::fake();
    dripMakeCampaign($this->svc);

    $this->svc->triggerCampaign('booking_created', $this->reservation);

    $result = $this->svc->processQueue();

    expect($result['sent'])->toBe(1)->and($result['failed'])->toBe(0);
    expect(DripQueue::where('guest_id', $this->guest->id)->where('status', 'sent')->count())->toBe(1);
    expect(DripQueue::where('guest_id', $this->guest->id)->where('status', 'pending')->count())->toBe(2);
});

it('advances due steps and completes the drip so the contact exits', function () {
    Mail::fake();
    dripMakeCampaign($this->svc);
    $this->svc->triggerCampaign('booking_created', $this->reservation);

    // Simulate time passing: every step becomes due.
    DripQueue::where('guest_id', $this->guest->id)->update(['scheduled_at' => now()->subHour()]);

    $result = $this->svc->processQueue();

    expect($result['sent'])->toBe(3);
    expect(DripQueue::where('guest_id', $this->guest->id)->where('status', 'pending')->count())->toBe(0);
    expect(DripQueue::where('guest_id', $this->guest->id)->whereNotNull('sent_at')->count())->toBe(3);

    $stats = $this->svc->getQueueStats($this->property->id);
    expect($stats['pending'])->toBe(0)->and($stats['sent'])->toBe(3)->and($stats['total'])->toBe(3);
});

it('processes due queue items via the drip:process schedule entry', function () {
    Mail::fake();
    dripMakeCampaign($this->svc);
    $this->svc->triggerCampaign('booking_created', $this->reservation);
    DripQueue::where('guest_id', $this->guest->id)->whereHas('dripStep', fn ($q) => $q->where('delay_hours', 0))
        ->update(['scheduled_at' => now()->subMinute()]);

    $this->artisan('drip:process')->assertSuccessful();

    expect(DripQueue::where('guest_id', $this->guest->id)->where('status', 'sent')->count())->toBe(1);
});

it('fails WhatsApp steps honestly when no provider is configured', function () {
    $this->svc->createCampaign(
        ['name' => 'WA Drip', 'trigger_event' => 'booking_created', 'is_active' => true],
        [['delay_hours' => 0, 'channel' => 'whatsapp', 'message' => 'Halo {guest_name}']]
    );
    $this->svc->triggerCampaign('booking_created', $this->reservation);

    $result = $this->svc->processQueue();

    // Tanpa provider wa_transactional: gagal tercatat, BUKAN diklaim terkirim.
    expect($result['sent'])->toBe(0)->and($result['failed'])->toBe(1);
    $item = DripQueue::where('guest_id', $this->guest->id)->first();
    expect($item->status)->toBe('failed')->and($item->error)->toContain('provider');
});
