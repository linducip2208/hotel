<?php

it('menyimpan preferensi bahasa ke cookie via endpoint', function () {
    $this->get('/locale/en')
        ->assertRedirect()
        ->assertCookie('app_locale', 'en');

    $this->get('/locale/id')
        ->assertRedirect()
        ->assertCookie('app_locale', 'id');
});

it('memakai locale ID pada halaman setelah ganti bahasa', function () {
    $this->withCookie('app_locale', 'id')->get('/docs');

    expect(app()->getLocale())->toBe('id')
        ->and(__('Reservations'))->toBe('Reservasi');
});

it('memakai locale EN pada halaman setelah ganti bahasa', function () {
    $this->withCookie('app_locale', 'en')->get('/docs');

    expect(app()->getLocale())->toBe('en')
        ->and(__('Reservations'))->toBe('Reservations');
});

it('fallback ke default untuk locale tak valid', function () {
    // Endpoint: locale tak valid dinormalisasi ke default (id).
    $this->get('/locale/xx')
        ->assertRedirect()
        ->assertCookie('app_locale', 'id');

    // Middleware: cookie tak valid dinormalisasi ke default (id).
    $this->withCookie('app_locale', 'xx')->get('/docs');

    expect(app()->getLocale())->toBe('id')
        ->and(__('Reservations'))->toBe('Reservasi');
});
