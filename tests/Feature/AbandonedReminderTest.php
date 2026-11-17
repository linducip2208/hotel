<?php

use App\Jobs\SendAbandonedCartReminderJob;
use App\Models\AbandonedCart;
use App\Models\NotificationLog;
use App\Models\Property;
use App\Services\Integrations\ProviderRegistry;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;

function makeAbandonedReminderCart(array $overrides = []): AbandonedCart
{
    $property = Property::firstOrCreate(
        ['slug' => 'reminder-hotel'],
        ['name' => 'Reminder Hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5, 'is_active' => true]
    );

    return AbandonedCart::create(array_merge([
        'property_id' => $property->id,
        'session_id' => 'sess-'.Str::random(12),
        'guest_email' => 'tamu-reminder@x.com',
        'guest_name' => 'Tamu Reminder',
        'cart_data' => ['items' => [['name' => 'Deluxe Room', 'price' => 750000]]],
        'recovery_token' => Str::random(64),
        'expires_at' => now()->addHours(24),
    ], $overrides));
}

function fakeReminderMailAdapter(): object
{
    return new class
    {
        public array $sent = [];

        public function send(string $to, string $subject, string $html): void
        {
            $this->sent[] = compact('to', 'subject', 'html');
        }
    };
}

function dispatchAbandonedReminder(AbandonedCart $cart): void
{
    Bus::dispatchSync(new SendAbandonedCartReminderJob(
        $cart->session_id,
        $cart->guest_email,
        $cart->guest_name ?? '',
        $cart->cart_data,
        $cart->recovery_token,
        $cart->property_id,
    ));
}

it('sends a reminder for a due pending cart, only once', function () {
    $cart = makeAbandonedReminderCart();
    $adapter = fakeReminderMailAdapter();

    // "Mail fake": job mengirim via ProviderRegistry adapter, bukan Mail facade.
    $this->mock(ProviderRegistry::class, function ($mock) use ($adapter, $cart) {
        $mock->shouldReceive('forFeature')->once()->with($cart->property_id, 'mail_transactional')->andReturn($adapter);
    });

    // Simulasi delay 1 jam sudah lewat: job dieksekusi untuk cart pending.
    dispatchAbandonedReminder($cart);

    expect($adapter->sent)->toHaveCount(1)
        ->and($adapter->sent[0]['to'])->toBe($cart->guest_email);

    $log = NotificationLog::where('idempotency_key', "abandon_{$cart->session_id}")->first();
    expect($log)->not->toBeNull()->and($log->status)->toBe('sent');

    // Deduplicate: eksekusi ulang untuk sesi yang sama tidak mengirim lagi.
    dispatchAbandonedReminder($cart);

    expect($adapter->sent)->toHaveCount(1)
        ->and(NotificationLog::where('idempotency_key', "abandon_{$cart->session_id}")->count())->toBe(1);
});

it('skips a cart that was already recovered', function () {
    $cart = makeAbandonedReminderCart(['recovered_at' => now()]);
    $adapter = fakeReminderMailAdapter();

    $this->mock(ProviderRegistry::class, function ($mock) use ($adapter) {
        $mock->shouldReceive('forFeature')->never();
    });

    dispatchAbandonedReminder($cart);

    expect($adapter->sent)->toHaveCount(0)
        ->and(NotificationLog::where('idempotency_key', "abandon_{$cart->session_id}")->count())->toBe(0);
});

it('does not send the reminder before it is due', function () {
    Queue::fake();

    $sessionId = 'sess-'.Str::random(12);
    $this->post(route('booking.cart.track'), [
        'email' => 'tamu-reminder@x.com',
        'guest_name' => 'Tamu Reminder',
        'session_id' => $sessionId,
        'cart_data' => json_encode(['items' => [['name' => 'Deluxe Room', 'price' => 750000]]]),
    ])->assertOk();

    // Pengingat dijadwalkan dengan delay 1 jam: belum jatuh tempo → belum ada mail keluar.
    Queue::assertPushed(SendAbandonedCartReminderJob::class);

    expect(NotificationLog::where('idempotency_key', "abandon_{$sessionId}")->count())->toBe(0)
        ->and(AbandonedCart::where('session_id', $sessionId)->first()->recovered_at)->toBeNull();
});
