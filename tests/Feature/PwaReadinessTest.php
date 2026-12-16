<?php

use App\Models\Property;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('serves an installable manifest with valid png icons and app shortcuts', function () {
    $manifest = json_decode(
        file_get_contents(public_path('manifest.json')),
        true,
        flags: JSON_THROW_ON_ERROR
    );

    expect($manifest['name'])->toBe('HotelHub HMS')
        ->and($manifest['start_url'])->toBe('/panel')
        ->and($manifest['scope'])->toBe('/')
        ->and($manifest['display'])->toBe('standalone')
        ->and($manifest['shortcuts'])->toHaveCount(3);

    foreach ($manifest['icons'] as $icon) {
        $path = public_path(ltrim($icon['src'], '/'));
        expect(is_file($path))->toBeTrue();

        $image = getimagesize($path);
        expect($image)->not->toBeFalse()
            ->and($image[0])->toBe($image[1])
            ->and($image[0])->toBe((int) explode('x', $icon['sizes'])[0]);
    }
});

it('provides a safe offline shell and a worker that never caches private pages or api responses', function () {
    $offline = file_get_contents(public_path('offline.html'));
    expect($offline)
        ->toContain('Koneksi sedang terputus.')
        ->toContain('Coba lagi');

    $worker = file_get_contents(public_path('sw.js'));

    $navigationHandler = substr($worker, strpos($worker, 'async function networkNavigation'));

    expect($worker)
        ->toContain("request.mode === 'navigate'")
        ->toContain("caches.match('/offline.html')")
        ->toContain("'/images/hotel/'")
        ->toContain('Never cache HTML documents')
        ->not->toContain('DYNAMIC_CACHE')
        ->not->toContain('API_CACHE')
        ->and($navigationHandler)->not->toContain('cache.put');
});

it('exposes install affordance in both public and authenticated panel layouts', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('rel="manifest" href="/manifest.json"', false)
        ->assertSee('data-pwa-install', false)
        ->assertSee('data-pwa-help', false);

    $property = Property::create([
        'name' => 'PWA Test Hotel', 'slug' => 'pwa-test-hotel', 'region_code' => 'ID-JK',
        'total_rooms' => 5, 'is_active' => true,
    ]);

    $this->seed(RolesAndPermissionsSeeder::class);
    $user = User::create([
        'name' => 'PWA Test Admin',
        'email' => 'pwa-test-admin@example.test',
        'password' => bcrypt('password-password'),
        'property_id' => $property->id,
    ]);
    $user->assignRole('super_owner');

    $this->actingAs($user)
        ->get(route('panel.dashboard'))
        ->assertOk()
        ->assertSee('rel="manifest" href="/manifest.json"', false)
        ->assertSee('data-pwa-install', false)
        ->assertSee('data-pwa-help', false);
});
