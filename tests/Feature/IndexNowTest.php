<?php

use App\Services\Seo\IndexNowService;
use Illuminate\Support\Facades\Http;

it('submits batch urls successfully when api mock returns 200', function () {
    Http::fake(['*' => Http::response('', 200)]);

    $service = new IndexNowService;
    $urls = [
        config('app.url').'/rooms/deluxe',
        config('app.url').'/blog/promo-menginap',
    ];

    $result = $service->submit($urls);

    expect($result['success'])->toBeTrue()
        ->and($result['submitted'])->toBe(2);

    foreach ($result['engines'] as $engineResult) {
        expect($engineResult['success'])->toBeTrue()
            ->and($engineResult['status'])->toBe(200);
    }

    Http::assertSentCount(4);
    Http::assertSent(function ($request) use ($urls) {
        $payload = $request->data();

        return isset($payload['host'], $payload['key'], $payload['keyLocation'], $payload['urlList'])
            && $payload['urlList'] === $urls;
    });
});

it('returns empty error when no urls provided', function () {
    Http::fake(['*' => Http::response('', 200)]);

    $result = (new IndexNowService)->submit([]);

    expect($result['success'])->toBeFalse();
    Http::assertNothingSent();
});

it('records per-engine failure when api mock returns 500', function () {
    Http::fake(['*' => Http::response('error', 500)]);

    $result = (new IndexNowService)->submit([config('app.url').'/rooms/deluxe']);

    expect($result['engines'])->not->toBeEmpty();

    foreach ($result['engines'] as $engineResult) {
        expect($engineResult['success'])->toBeFalse()
            ->and($engineResult['status'])->toBe(500);
    }

    Http::assertSentCount(4);
});

it('uses an indexnow key matching the required format', function () {
    $raw = @file_get_contents(public_path('indexnow-key.txt'));
    expect($raw)->not->toBeFalse('indexnow-key.txt must exist in public/');

    // IndexNow keys: 8-128 chars, lowercase alphanumeric (hex-style).
    expect(trim((string) $raw))->toMatch('/^[a-z0-9]{8,128}$/i');

    $service = new IndexNowService;
    $key = (function () {
        $prop = new ReflectionProperty(IndexNowService::class, 'key');
        $prop->setAccessible(true);

        return $prop->getValue($this);
    })->call($service);

    expect(trim($key))->toMatch('/^[a-z0-9]{8,128}$/i');
});
