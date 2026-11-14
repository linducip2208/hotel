<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class IdempotencyKey
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! in_array($request->method(), ['POST', 'PUT', 'PATCH'])) {
            return $next($request);
        }
        $key = (string) $request->header('Idempotency-Key', '');
        if ($key === '') {
            return $next($request);
        }
        // HH-P0: batasi format key (UUID/nano-id aman) agar tidak jadi vector DoS / collision.
        if (! preg_match('/^[A-Za-z0-9\-_:.]{8,80}$/', $key)) {
            return response()->json(['error' => 'Invalid Idempotency-Key format'], 422);
        }

        $hash = hash('sha256', $request->method().'|'.$request->path().'|'.$request->getContent());
        $now = now();

        try {
            DB::table('api_idempotency_keys')->insert([
                'key' => $key,
                'hash' => $hash,
                'expires_at' => $now->copy()->addHours(24),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        } catch (\Illuminate\Database\QueryException $e) {
            // Race: key sudah ada (unique). Baca ulang secara atomik.
            $existing = DB::table('api_idempotency_keys')->where('key', $key)->first();
            if (! $existing) {
                return $next($request);
            }
            if ($existing->hash !== $hash) {
                return response()->json(['error' => 'Idempotency key reused with different payload'], 422);
            }
            if ($existing->expires_at && $now->gt($existing->expires_at)) {
                DB::table('api_idempotency_keys')->where('key', $key)->update([
                    'hash' => $hash,
                    'response' => null,
                    'http_status' => null,
                    'expires_at' => $now->copy()->addHours(24),
                    'updated_at' => $now,
                ]);
            } elseif ($existing->response) {
                return response()->json(json_decode((string) $existing->response, true), (int) ($existing->http_status ?? 200));
            } else {
                // Request pertama masih diproses (thundering herd) -> tolak duplikat.
                return response()->json(['error' => 'Request already in progress'], 409);
            }
        }

        /** @var \Symfony\Component\HttpFoundation\Response $response */
        $response = $next($request);

        $contentType = $response->headers->get('Content-Type', '');
        $body = null;
        if (str_contains($contentType, 'json') || str_starts_with(trim((string) $response->getContent()), '{') || str_starts_with(trim((string) $response->getContent()), '[')) {
            $body = mb_substr((string) $response->getContent(), 0, 65535);
        }

        DB::table('api_idempotency_keys')->where('key', $key)->where('hash', $hash)->update([
            'response' => $body,
            'http_status' => method_exists($response, 'getStatusCode') ? $response->getStatusCode() : 200,
            'updated_at' => now(),
        ]);

        return $response;
    }
}
