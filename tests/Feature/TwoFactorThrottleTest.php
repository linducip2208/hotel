<?php

use App\Models\User;
use PragmaRX\Google2FA\Google2FA;

it('throttles two-factor challenge after 5 failed attempts', function () {
    $user = User::create([
        'name' => '2FA User', 'email' => 'tfa@example.com', 'password' => bcrypt('password'),
    ]);
    $secret = app(Google2FA::class)->generateSecretKey(32);
    $user->update(['two_factor_secret_encrypted' => encrypt($secret)]);
    $user->enableTwoFactor();

    // 5x kode salah -> redirect dengan error invalid.
    for ($i = 0; $i < 5; $i++) {
        $r = $this->withSession(['two_factor_pending' => true, 'two_factor_user_id' => $user->id])
            ->post('/two-factor', ['code' => '000000']);
        $r->assertStatus(302);
        $r->assertSessionHasErrors('code');
    }

    // Upaya ke-6 diblokir throttle -> redirect dengan pesan "Too many attempts".
    $r = $this->withSession(['two_factor_pending' => true, 'two_factor_user_id' => $user->id])
        ->post('/two-factor', ['code' => '000000']);
    $r->assertStatus(302);
    $r->assertSessionHasErrors('code');
    $messages = implode(' ', (array) session('errors')?->get('code', []));
    expect($messages)->toContain('Too many');
});
