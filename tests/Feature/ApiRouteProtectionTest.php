<?php

/**
 * Audit kontrak rute API v1:
 * - semua rute operasional wajib melewati auth:sanctum
 * - semua rute operasional wajib melewati api.property (kecuali spec publik)
 * - hanya openapi.json yang boleh publik tanpa auth di bawah prefix api/v1
 */
it('memastikan seluruh rute api/v1 operasional terlindungi auth dan property resolver', function () {
    $routes = app('router')->getRoutes();
    $publicAllowed = ['api/v1/openapi.json'];
    $missingAuth = [];
    $missingProperty = [];
    $checked = 0;

    foreach ($routes as $route) {
        $uri = $route->uri();
        if (! str_starts_with($uri, 'api/v1') || in_array($uri, $publicAllowed, true)) {
            continue;
        }

        $checked++;
        $middleware = $route->gatherMiddleware();

        if (! in_array('auth:sanctum', $middleware, true)) {
            $missingAuth[] = implode('|', $route->methods()).' '.$uri;
        }

        if (! in_array('api.property', $middleware, true)) {
            $missingProperty[] = implode('|', $route->methods()).' '.$uri;
        }
    }

    expect($checked)->toBeGreaterThan(100)
        ->and($missingAuth)->toBe([])
        ->and($missingProperty)->toBe([]);
});
