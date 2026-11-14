<?php

use App\Http\Middleware\IdempotencyKey;
use App\Services\Tenancy\TenantDatabaseManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

it('rejects invalid idempotency key format', function () {
    $mw = new IdempotencyKey;
    $req = Request::create('/api/test', 'POST', [], [], [], [], '{}');
    $req->headers->set('Idempotency-Key', 'bad key with spaces !!!');
    $res = $mw->handle($req, fn () => response()->json(['ok' => true]));
    expect($res->getStatusCode())->toBe(422);
});

it('returns 409 when duplicate arrives while first in progress', function () {
    DB::table('api_idempotency_keys')->insert([
        'key' => 'test-inprogress-123',
        'hash' => hash('sha256', 'POST|api/test|{}'),
        'response' => null,
        'http_status' => null,
        'expires_at' => now()->addHours(24),
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $mw = new IdempotencyKey;
    $req = Request::create('/api/test', 'POST', [], [], [], [], '{}');
    $req->headers->set('Idempotency-Key', 'test-inprogress-123');
    $res = $mw->handle($req, fn () => response()->json(['ok' => true]));
    expect($res->getStatusCode())->toBe(409);
});

it('rejects malicious database names', function () {
    $mgr = new TenantDatabaseManager;
    $m = new ReflectionMethod($mgr, 'validateDatabaseName');
    $m->setAccessible(true);
    expect(fn () => $m->invoke($mgr, 'tenant_abc123'))->not->toThrow(Exception::class);
    expect(fn () => $m->invoke($mgr, 'x`; DROP DATABASE hotel; --'))->toThrow(InvalidArgumentException::class);
});
