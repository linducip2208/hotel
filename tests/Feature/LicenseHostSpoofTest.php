<?php

use App\Http\Middleware\EnsureLicenseValid;
use App\Http\Middleware\RequirePair;
use App\Models\Property;
use App\Models\User;
use App\Services\License\LicenseManager;
use App\Services\LicenseClient;
use App\Support\LocalDevBypass;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;

uses(RefreshDatabase::class);

function runInAppEnv(string $env, Closure $callback)
{
    $app = app();
    $previous = $app['env'];
    $app['env'] = $env;

    try {
        return $callback();
    } finally {
        $app['env'] = $previous;
    }
}

function fakeUnpairedLicenseClient(): LicenseClient
{
    return new class extends LicenseClient
    {
        public function verify(string $domain): ?array
        {
            return null;
        }

        public function isPaired(string $domain): bool
        {
            return false;
        }
    };
}

it('tidak mem-bypass lisensi lewat host localhost di production', function () {
    $client = fakeUnpairedLicenseClient();
    $mw = new RequirePair($client);
    $request = Request::create('http://localhost/', 'GET');
    $request->headers->set('Host', 'localhost');

    $response = runInAppEnv('production', fn () => $mw->handle($request, fn () => response('ok')));

    expect($response->getStatusCode())->toBe(302)
        ->and($response->headers->get('Location'))->toContain('/__pair');
});

it('tidak mem-bypass lisensi lewat host .test di production', function () {
    $client = fakeUnpairedLicenseClient();
    $mw = new RequirePair($client);
    $request = Request::create('http://hotel.test/', 'GET');

    $response = runInAppEnv('production', fn () => $mw->handle($request, fn () => response('ok')));

    expect($response->getStatusCode())->toBe(302)
        ->and($response->headers->get('Location'))->toContain('/__pair');
});

it('tetap mengizinkan bypass host lokal di environment testing/local', function () {
    $client = fakeUnpairedLicenseClient();
    $mw = new RequirePair($client);
    $request = Request::create('http://localhost/', 'GET');

    $response = $mw->handle($request, fn () => response('ok'));

    expect($response->getStatusCode())->toBe(200)
        ->and(LocalDevBypass::isDevHost('localhost'))->toBeTrue()
        ->and(LocalDevBypass::isDevHost('hotel.test'))->toBeTrue();
});

it('EnsureLicenseValid tidak menganggap localhost sebagai dev bypass di production', function () {
    $client = fakeUnpairedLicenseClient();
    $manager = Mockery::mock(LicenseManager::class);
    $mw = new EnsureLicenseValid($manager, $client);
    $request = Request::create('http://localhost/', 'GET');

    $response = runInAppEnv('production', fn () => $mw->handle($request, fn () => response('ok')));

    expect($response->getStatusCode())->toBe(302)
        ->and($response->headers->get('Location'))->toContain('/setup/wizard');
});

it('menolak semua aksi setup wizard setelah instalasi selesai', function () {
    $property = Property::create([
        'name' => 'Installed Hotel', 'slug' => 'installed-hotel', 'region_code' => 'ID-JK',
        'total_rooms' => 10, 'is_active' => true,
    ]);
    User::create([
        'name' => 'Existing Admin', 'email' => 'existing-admin@example.test',
        'password' => bcrypt('password-password'), 'property_id' => $property->id,
    ]);

    $userCount = User::count();
    $propertyCount = Property::count();

    $this->post(route('setup.wizard.check'))->assertForbidden();
    $this->post(route('setup.wizard.pair'), ['license_key' => 'HMS-AAAAA-BBBBB-CCCCC-DDDDD'])->assertForbidden();
    $this->post(route('setup.wizard.property'), [
        'name' => 'Rogue Hotel', 'region_code' => 'ID-JK', 'total_rooms' => 5,
    ])->assertForbidden();
    $this->post(route('setup.wizard.admin'), [
        'name' => 'Rogue Owner', 'email' => 'rogue-owner@example.test',
        'password' => 'password-password', 'password_confirmation' => 'password-password',
    ])->assertForbidden();

    expect(User::count())->toBe($userCount)
        ->and(Property::count())->toBe($propertyCount)
        ->and(User::where('email', 'rogue-owner@example.test')->exists())->toBeFalse();
});
