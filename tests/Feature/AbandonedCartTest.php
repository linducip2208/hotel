<?php

use App\Jobs\SendAbandonedCartReminderJob;
use App\Models\AbandonedCart;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

beforeEach(function () {
    Queue::fake();
});

it('records an abandoned cart when a guest leaves it behind', function () {
    $payload = [
        'email' => 'tamu-cart@x.com',
        'guest_name' => 'Tamu Cart',
        'session_id' => 'sess-'.Str::random(12),
        'cart_data' => json_encode([
            'check_in' => now()->addWeek()->toDateString(),
            'check_out' => now()->addWeek()->addDays(2)->toDateString(),
            'room_type_id' => 1,
            'rate_plan_id' => 2,
            'adults' => 2,
        ]),
    ];

    $r = $this->post(route('booking.cart.track'), $payload);

    $r->assertOk()->assertJson(['ok' => true, 'session_id' => $payload['session_id']]);

    $cart = AbandonedCart::where('session_id', $payload['session_id'])->first();
    expect($cart)->not->toBeNull()
        ->and($cart->guest_email)->toBe('tamu-cart@x.com')
        ->and($cart->cart_data['adults'])->toBe(2)
        ->and(strlen($cart->recovery_token))->toBe(64)
        ->and($cart->expires_at->isFuture())->toBeTrue();

    Queue::assertPushed(SendAbandonedCartReminderJob::class);
});

it('reopens the cart from a valid recovery link', function () {
    $sessionId = 'sess-'.Str::random(12);
    $this->post(route('booking.cart.track'), [
        'email' => 'tamu-cart@x.com',
        'guest_name' => 'Tamu Cart',
        'session_id' => $sessionId,
        'cart_data' => json_encode([
            'check_in' => now()->addWeek()->toDateString(),
            'check_out' => now()->addWeek()->addDays(2)->toDateString(),
            'room_type_id' => 1,
            'rate_plan_id' => 2,
            'adults' => 2,
        ]),
    ])->assertOk();

    $cart = AbandonedCart::where('session_id', $sessionId)->first();
    expect($cart)->not->toBeNull();

    $r = $this->get(route('booking.cart.recover', ['token' => $cart->recovery_token]));

    $r->assertRedirect();
    expect($r->headers->get('Location'))->toContain('/booking/checkout');
    $r->assertSessionHas('booking_cart', $cart->cart_data);
    expect($cart->fresh()->recovered_at)->not->toBeNull();
});

it('rejects an invalid recovery token', function () {
    $this->get(route('booking.cart.recover', ['token' => Str::random(64)]))->assertNotFound();
});

it('refuses an expired recovery link', function () {
    $cart = AbandonedCart::create([
        'session_id' => 'sess-'.Str::random(12),
        'guest_email' => 'tamu-cart@x.com',
        'guest_name' => 'Tamu Cart',
        'cart_data' => ['adults' => 2],
        'recovery_token' => Str::random(64),
        'expires_at' => now()->subHour(),
    ]);

    $this->get(route('booking.cart.recover', ['token' => $cart->recovery_token]))->assertGone();
});

it('refuses to recover a cart that was already checked out', function () {
    // recovered_at marks a consumed/converted cart: replaying its link must fail.
    $cart = AbandonedCart::create([
        'session_id' => 'sess-'.Str::random(12),
        'guest_email' => 'tamu-cart@x.com',
        'guest_name' => 'Tamu Cart',
        'cart_data' => ['adults' => 2],
        'recovery_token' => Str::random(64),
        'recovered_at' => now(),
        'expires_at' => now()->addHours(24),
    ]);

    $this->get(route('booking.cart.recover', ['token' => $cart->recovery_token]))->assertGone();
});
