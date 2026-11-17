<?php

use App\Models\User;
use PragmaRX\Google2FA\Google2FA;

function makeTwoFactorUser(string $email, string $password = 'password'): User
{
    return User::create([
        'name' => '2FA Setup User',
        'email' => $email,
        'password' => bcrypt($password),
    ]);
}

it('generates a secret and QR code on setup', function () {
    $this->withoutVite();
    $user = makeTwoFactorUser('tfa-setup@example.com');

    $response = $this->actingAs($user)->get('/two-factor/setup');

    $response->assertOk();
    $response->assertViewHasAll(['secret', 'qrCodeUrl']);

    $secret = session('two_factor_setup_secret');
    expect($secret)->toBeString()->not->toBeEmpty();
    expect($response->viewData('secret'))->toBe($secret);
    expect($response->viewData('qrCodeUrl'))->toContain($secret);
});

it('enables 2FA with a valid OTP', function () {
    $this->withoutVite();
    $user = makeTwoFactorUser('tfa-enable-ok@example.com');

    $this->actingAs($user)->get('/two-factor/setup')->assertOk();

    $secret = session('two_factor_setup_secret');
    expect($secret)->toBeString()->not->toBeEmpty();

    $otp = app(Google2FA::class)->getCurrentOtp($secret);

    $response = $this->actingAs($user)
        ->withSession(['two_factor_setup_secret' => $secret])
        ->post('/two-factor/enable', ['code' => $otp]);

    $response->assertRedirect(route('two-factor.recovery'));

    expect($user->fresh()->two_factor_enabled)->toBeTrue();
});

it('rejects enabling 2FA with a wrong OTP', function () {
    $this->withoutVite();
    $user = makeTwoFactorUser('tfa-enable-bad@example.com');

    $this->actingAs($user)->get('/two-factor/setup')->assertOk();

    $secret = session('two_factor_setup_secret');
    expect($secret)->toBeString()->not->toBeEmpty();

    $google2fa = app(Google2FA::class);
    $wrong = '000000';
    if ($google2fa->verifyKey($secret, $wrong, 2)) {
        $wrong = '111111';
    }

    $response = $this->actingAs($user)
        ->withSession(['two_factor_setup_secret' => $secret])
        ->post('/two-factor/enable', ['code' => $wrong]);

    $response->assertStatus(302);
    $response->assertSessionHasErrors('code');

    expect($user->fresh()->two_factor_enabled)->toBeFalse();
});

it('disables 2FA with the correct password', function () {
    $user = makeTwoFactorUser('tfa-disable@example.com');
    $secret = app(Google2FA::class)->generateSecretKey(32);
    $user->update(['two_factor_secret_encrypted' => encrypt($secret)]);
    $user->enableTwoFactor();
    expect($user->fresh()->two_factor_enabled)->toBeTrue();

    $response = $this->actingAs($user)
        ->post('/two-factor/disable', ['password' => 'password']);

    $response->assertRedirect(route('panel.dashboard'));

    $fresh = $user->fresh();
    expect($fresh->two_factor_enabled)->toBeFalse();
    expect($fresh->two_factor_secret_encrypted)->toBeNull();
});
