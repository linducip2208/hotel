<?php

namespace App\Support;

use Illuminate\Http\Request;

/**
 * Bypass lisensi hanya untuk host pengembangan lokal.
 *
 * Host header dapat dipalsukan klien, jadi bypass ini TIDAK boleh aktif di
 * production/staging. Hanya environment local/testing yang boleh memakai
 * host localhost / *.test / *.localhost.
 */
class LocalDevBypass
{
    public static function isDevHost(string $host): bool
    {
        if (app()->isProduction() || ! app()->environment(['local', 'testing'])) {
            return false;
        }

        $host = strtolower(trim($host));

        return in_array($host, ['localhost', '127.0.0.1', '::1', '[::1]'], true)
            || str_ends_with($host, '.test')
            || str_ends_with($host, '.localhost');
    }

    public static function allowed(Request $request): bool
    {
        return self::isDevHost($request->getHost());
    }
}
