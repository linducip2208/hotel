@php
    $siteProperty = $property ?? (app()->bound('current_property') ? app('current_property') : null);
    $siteName = $siteProperty?->name ?? config('app.name');
    $siteCity = $siteProperty?->city ?? null;
    $siteLocale = app()->getLocale();
    try { $siteCurrency = app(\App\Services\CurrencyService::class); } catch (\Throwable) { $siteCurrency = null; }
@endphp
<!DOCTYPE html>
<html lang="{{ $siteLocale }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#f3f3ef">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="HotelHub">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <link rel="manifest" href="/manifest.json">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="apple-touch-icon" href="/brand/apple-touch-icon.png">
    <title>@yield('title', $siteName)</title>
    <meta name="description" content="@yield('description', $siteName . ' — Hotel di ' . ($siteCity ?? 'Indonesia') . '. Reservasi online, pengalaman menginap nyaman, fasilitas lengkap.')">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=bricolage-grotesque:400,500,600,700,800|instrument-sans:400,500,600,700&display=swap" rel="stylesheet">
    @stack('head')
    @vite(['resources/css/app.css','resources/js/app.js'])
    <style>
        :root {
            --ink: #131512;
            --ink-2: #24271f;
            --muted: #6a6f66;
            --muted-2: #6f746b;
            --line: #d8d8d0;
            --line-soft: #e8e8e1;
            --bg: #f3f3ef;
            --paper: #fcfcfa;
            --accent: #de4a2c;
            --accent-dark: #b5381f;
            --accent-soft: #f9e7e1;
            --font-display: 'Bricolage Grotesque', 'Instrument Sans', system-ui, sans-serif;
            --font-sans: 'Instrument Sans', system-ui, -apple-system, sans-serif;
            --header-h: 76px;
        }
        html { -webkit-text-size-adjust: 100%; }
        body.public-body {
            background: var(--bg);
            color: var(--ink);
            font-family: var(--font-sans);
            -webkit-font-smoothing: antialiased;
            text-rendering: optimizeLegibility;
        }
        .public-body .font-display { font-family: var(--font-display); }
        .public-body :focus-visible { outline: 2px solid var(--accent); outline-offset: 3px; border-radius: 4px; }
        .public-body .skip-link {
            position: fixed; top: -100px; left: 16px; z-index: 100;
            background: var(--ink); color: var(--bg); padding: 10px 16px; border-radius: 8px;
            font-size: 13px; font-weight: 600; transition: top .2s ease;
        }
        .public-body .skip-link:focus { top: 12px; }
        [x-cloak] { display: none !important; }
        [hidden] { display: none !important; }

        /* ── Header ─────────────────────────────────────── */
        .site-header {
            position: fixed; inset: 0 0 auto 0; z-index: 50;
            background: rgba(243, 243, 239, .93);
            -webkit-backdrop-filter: blur(16px); backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(19, 21, 18, .1);
            color: var(--ink);
            transition: background-color .25s ease;
        }
        .site-header.is-solid, .site-header.is-scrolled { background: rgba(243, 243, 239, .97); }
        .site-header__inner {
            max-width: 1320px; margin: 0 auto; padding: 0 20px;
            height: var(--header-h);
            display: flex; align-items: center; gap: 20px;
        }
        @media (min-width: 1024px) { .site-header__inner { padding: 0 40px; gap: 28px; } }
        .site-brand { display: inline-flex; align-items: center; gap: 11px; color: inherit; text-decoration: none; min-width: 0; }
        .site-brand__mark {
            width: 36px; height: 36px; flex-shrink: 0; display: grid; place-items: center;
            border-radius: 7px; color: var(--bg); background: var(--ink);
        }
        .site-brand__name {
            display: block; font-family: var(--font-display); font-weight: 700;
            font-size: 17px; line-height: 1.15; letter-spacing: -.035em; white-space: nowrap;
            color: var(--ink); max-width: 42vw; overflow: hidden; text-overflow: ellipsis;
        }
        .site-brand__loc {
            display: block; margin-top: 3px; font-size: 9.5px; font-weight: 600;
            letter-spacing: .12em; text-transform: uppercase; color: var(--muted);
            white-space: nowrap; max-width: 200px; overflow: hidden; text-overflow: ellipsis;
        }
        .site-nav { display: none; align-items: center; gap: 24px; margin-left: 18px; }
        @media (min-width: 1100px) { .site-nav { display: flex; } }
        .site-nav a {
            position: relative; padding: 6px 0; font-size: 13.5px; font-weight: 500;
            color: #454a42; text-decoration: none; white-space: nowrap; transition: color .18s ease;
        }
        .site-nav a::after {
            content: ''; position: absolute; left: 0; right: 0; bottom: 0; height: 2px;
            background: var(--accent); transform: scaleX(0); transform-origin: left;
            transition: transform .25s cubic-bezier(.32,.72,0,1);
        }
        .site-nav a:hover { color: var(--ink); }
        .site-nav a:hover::after, .site-nav a[aria-current="page"]::after { transform: scaleX(1); }
        .site-nav a[aria-current="page"] { color: var(--ink); font-weight: 600; }
        .site-actions { margin-left: auto; display: flex; align-items: center; gap: 4px; }
        @media (min-width: 1024px) { .site-actions { gap: 6px; } }

        .site-pop { position: relative; display: none; }
        @media (min-width: 768px) { .site-pop { display: block; } }
        .site-pop > summary {
            list-style: none; cursor: pointer; user-select: none;
            display: inline-flex; align-items: center; gap: 5px;
            min-height: 36px; padding: 0 9px; border-radius: 6px;
            font-size: 12px; font-weight: 600; letter-spacing: .04em; color: #4d5249;
            transition: color .18s ease, background-color .18s ease;
        }
        .site-pop > summary::-webkit-details-marker { display: none; }
        .site-pop > summary:hover, .site-pop[open] > summary { color: var(--ink); background: rgba(19, 21, 18, .06); }
        .site-pop__panel {
            position: absolute; right: 0; top: calc(100% + 8px); min-width: 190px;
            background: var(--paper); color: var(--ink); border: 1px solid var(--line);
            border-radius: 9px; padding: 5px;
            box-shadow: 0 18px 40px -24px rgba(19, 21, 18, .35); z-index: 60;
        }
        .site-pop__panel--compact { min-width: 132px; }
        .site-pop__panel a {
            display: flex; align-items: center; justify-content: space-between; gap: 10px;
            padding: 8px 10px; border-radius: 5px; font-size: 12.5px; font-weight: 500;
            color: #454a42; text-decoration: none; transition: background-color .15s ease;
        }
        .site-pop__panel a:hover { background: var(--bg); color: var(--ink); }
        .site-pop__panel a[aria-current="true"] { background: var(--ink); color: var(--bg); font-weight: 600; }
        .site-pop__code { font-size: 9.5px; font-weight: 700; letter-spacing: .08em; color: var(--accent-dark); }
        .site-pop__panel a[aria-current="true"] .site-pop__code { color: #f2a28e; }
        .site-login {
            display: none; align-items: center; gap: 6px; min-height: 38px; padding: 0 10px;
            font-size: 13px; font-weight: 500; color: #454a42; text-decoration: none;
            border-radius: 6px; transition: color .18s ease;
        }
        @media (min-width: 640px) { .site-login { display: inline-flex; } }
        .site-login:hover { color: var(--ink); }
        .site-cta {
            display: none; align-items: center; justify-content: center; gap: 10px;
            min-height: 40px; padding: 0 6px 0 16px; border-radius: 8px;
            background: var(--ink); color: var(--bg); font-size: 13px; font-weight: 600;
            text-decoration: none; white-space: nowrap;
            transition: background-color .22s cubic-bezier(.32,.72,0,1), color .22s ease;
        }
        @media (min-width: 640px) { .site-cta { display: inline-flex; } }
        .site-cta__icon {
            width: 28px; height: 28px; display: grid; place-items: center; border-radius: 5px;
            background: var(--accent); color: var(--ink); transition: transform .25s cubic-bezier(.32,.72,0,1);
        }
        .site-cta:hover { background: var(--ink-2); color: #fff; }
        .site-cta:hover .site-cta__icon { transform: translate(2px, -2px); }
        .site-install {
            display: inline-flex; align-items: center; justify-content: center; gap: 7px;
            min-height: 44px; padding: 0 10px; border: 1px solid var(--line); border-radius: 7px;
            background: transparent; color: var(--ink); font-family: var(--font-sans);
            font-size: 12px; font-weight: 600; cursor: pointer; white-space: nowrap;
            transition: background-color .18s ease, border-color .18s ease, color .18s ease;
        }
        .site-install:hover { background: var(--paper); border-color: var(--ink); }
        .site-install:active { transform: translateY(1px); }
        .site-install:disabled { cursor: wait; opacity: .65; }
        .site-install[hidden] { display: none !important; }
        .site-install__icon { display: grid; place-items: center; color: var(--accent-dark); }
        @media (max-width: 1099px) { .site-actions > .site-install { display: none; } }
        .site-burger {
            display: inline-grid; place-items: center; width: 40px; height: 40px;
            border: 1px solid var(--line); border-radius: 8px; background: transparent;
            color: var(--ink); cursor: pointer; margin-left: 2px;
        }
        @media (min-width: 1100px) { .site-burger { display: none; } }

        .site-mobile {
            position: fixed; inset: var(--header-h) 0 0 0; z-index: 45;
            background: var(--bg); color: var(--ink); overflow-y: auto;
            padding: 18px 20px 40px; border-top: 1px solid var(--line);
        }
        .site-mobile__nav { display: flex; flex-direction: column; }
        .site-mobile__nav a {
            display: flex; align-items: baseline; justify-content: space-between; gap: 16px;
            padding: 14px 0; border-bottom: 1px solid var(--line);
            font-family: var(--font-display); font-size: 1.75rem; font-weight: 600;
            letter-spacing: -.04em; line-height: 1.1; color: var(--ink); text-decoration: none;
        }
        .site-mobile__nav a span { font-family: var(--font-sans); font-size: 10px; font-weight: 600; letter-spacing: .1em; color: var(--muted-2); }
        .site-mobile__group { margin-top: 24px; }
        .site-mobile__label { font-size: 10.5px; font-weight: 600; letter-spacing: .12em; text-transform: uppercase; color: var(--muted-2); margin-bottom: 10px; }
        .site-mobile__chips { display: flex; flex-wrap: wrap; gap: 6px; }
        .site-mobile__chips a {
            display: inline-flex; align-items: center; min-height: 36px; padding: 0 12px;
            border: 1px solid var(--line); border-radius: 6px; background: transparent;
            font-size: 12px; font-weight: 600; color: #454a42; text-decoration: none;
        }
        .site-mobile__chips a[aria-current="true"] { background: var(--ink); color: var(--bg); border-color: var(--ink); }
        .site-mobile__foot { margin-top: 28px; display: grid; gap: 8px; }
        .site-mobile__foot .btn-primary, .site-mobile__foot .btn-ghost, .site-mobile__foot .site-install { width: 100%; min-height: 48px; }
        .site-mobile__foot .site-install { justify-content: center; }

        .pwa-dialog {
            width: min(440px, calc(100vw - 32px)); padding: 26px; border: 1px solid var(--line);
            border-radius: 12px; background: var(--paper); color: var(--ink);
            box-shadow: 0 28px 80px -30px rgba(19, 21, 18, .45);
        }
        .pwa-dialog::backdrop { background: rgba(19, 21, 18, .5); }
        .pwa-dialog__head { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; }
        .pwa-dialog__eyebrow { margin: 0 0 7px; color: var(--accent-dark); font-size: 10px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .pwa-dialog h2 { margin: 0; font-family: var(--font-display); font-size: 25px; line-height: 1.05; letter-spacing: -.04em; }
        .pwa-dialog p { margin: 14px 0; color: var(--muted); font-size: 13.5px; line-height: 1.6; }
        .pwa-dialog ol { margin: 0 0 20px; padding-left: 20px; color: var(--ink-2); font-size: 13px; line-height: 1.8; }
        .pwa-dialog__close { width: 44px; height: 44px; display: grid; place-items: center; border: 1px solid var(--line); border-radius: 7px; background: transparent; color: var(--ink); cursor: pointer; flex-shrink: 0; }
        .pwa-dialog__action { display: flex; justify-content: flex-end; }
        .pwa-dialog__action button { min-height: 44px; padding: 0 17px; border: 0; border-radius: 7px; background: var(--ink); color: var(--bg); font: 600 13px var(--font-sans); cursor: pointer; }

        /* Shared buttons (public) */
        .btn-primary, .btn-ghost, .btn-light, .btn-outline-light {
            display: inline-flex; align-items: center; justify-content: center; gap: 10px;
            min-height: 46px; padding: 0 8px 0 18px; border-radius: 8px; border: 1px solid transparent;
            font-family: var(--font-sans); font-size: 13.5px; font-weight: 600; line-height: 1;
            text-decoration: none; cursor: pointer; white-space: nowrap;
            transition: background-color .22s cubic-bezier(.32,.72,0,1), color .22s ease, border-color .22s ease, transform .2s ease;
        }
        .btn-primary { background: var(--ink); color: var(--bg); }
        .btn-primary:hover { background: var(--ink-2); color: #fff; }
        .btn-primary:active, .btn-ghost:active, .btn-light:active, .btn-outline-light:active { transform: translateY(1px); }
        .btn-ghost { background: transparent; color: var(--ink); border-color: rgba(19, 21, 18, .24); padding: 0 18px; }
        .btn-ghost:hover { border-color: var(--ink); background: rgba(19, 21, 18, .045); color: var(--ink); }
        .btn-light { background: var(--bg); color: var(--ink); }
        .btn-light:hover { background: #fff; color: var(--ink); }
        .btn-outline-light { background: transparent; color: var(--bg); border-color: rgba(243, 243, 239, .32); padding: 0 18px; }
        .btn-outline-light:hover { background: rgba(243, 243, 239, .1); color: #fff; border-color: rgba(243, 243, 239, .6); }
        .btn-icon {
            width: 28px; height: 28px; display: grid; place-items: center; border-radius: 5px;
            background: var(--accent); color: var(--ink); flex-shrink: 0;
            transition: transform .25s cubic-bezier(.32,.72,0,1);
        }
        .btn-primary:hover .btn-icon, .btn-light:hover .btn-icon { transform: translate(2px, -2px); }
        .btn-ghost .btn-icon { background: rgba(19, 21, 18, .08); color: var(--ink); }

        /* ── Footer ─────────────────────────────────────── */
        .site-footer { background: var(--ink); color: var(--bg); margin-top: 0; }
        .site-footer a { color: inherit; text-decoration: none; transition: color .18s ease; }
        .site-footer__inner { max-width: 1320px; margin: 0 auto; padding: 68px 20px 26px; }
        @media (min-width: 1024px) { .site-footer__inner { padding: 84px 40px 26px; } }
        .site-footer__top { display: grid; gap: 38px; padding-bottom: 48px; border-bottom: 1px solid rgba(243, 243, 239, .12); }
        @media (min-width: 900px) { .site-footer__top { grid-template-columns: 1.5fr .8fr .9fr 1.2fr; gap: 52px; } }
        .site-footer__brand { display: inline-flex; align-items: center; gap: 11px; margin-bottom: 18px; color: var(--bg); }
        .site-footer__brand .site-brand__mark { background: var(--accent); color: var(--ink); }
        .site-footer__brand .site-brand__name { font-size: 19px; color: var(--bg); }
        .site-footer__brand .site-brand__loc { color: rgba(243, 243, 239, .42); }
        .site-footer__desc { font-size: 13.5px; line-height: 1.7; color: rgba(243, 243, 239, .56); max-width: 360px; }
        .site-footer__stars { display: flex; gap: 3px; color: var(--accent); margin-top: 18px; }
        .site-footer__title { font-size: 10.5px; font-weight: 600; letter-spacing: .13em; text-transform: uppercase; color: rgba(243, 243, 239, .48); margin-bottom: 18px; }
        .site-footer__list { list-style: none; margin: 0; padding: 0; display: grid; gap: 10px; font-size: 13.5px; color: rgba(243, 243, 239, .68); }
        .site-footer__list a:hover { color: var(--accent); }
        .site-footer__contact li { display: flex; align-items: flex-start; gap: 10px; }
        .site-footer__contact svg { margin-top: 2px; color: var(--accent); }
        .site-footer__newsletter p { font-size: 13px; line-height: 1.65; color: rgba(243, 243, 239, .56); margin-bottom: 14px; }
        .site-footer__form { display: flex; gap: 8px; }
        .site-footer__form input {
            flex: 1; min-width: 0; min-height: 44px; border-radius: 8px; padding: 0 12px;
            background: transparent; border: 1px solid rgba(243, 243, 239, .2);
            color: var(--bg); font-size: 13px;
        }
        .site-footer__form input::placeholder { color: rgba(243, 243, 239, .38); }
        .site-footer__form input:focus { border-color: var(--accent); outline: none; box-shadow: 0 0 0 3px rgba(222, 74, 44, .2); }
        .site-footer__form button {
            min-height: 44px; padding: 0 16px; border: 0; border-radius: 8px;
            background: var(--accent); color: var(--ink); font-size: 13px; font-weight: 700; cursor: pointer;
            transition: background-color .2s ease;
        }
        .site-footer__form button:hover { background: #ef6448; }
        .site-footer__bottom {
            display: flex; flex-direction: column; gap: 10px; justify-content: space-between;
            padding-top: 24px; font-size: 11.5px; color: rgba(243, 243, 239, .48);
        }
        @media (min-width: 768px) { .site-footer__bottom { flex-direction: row; align-items: center; } }
        .site-footer__bottom-links { display: flex; flex-wrap: wrap; align-items: center; gap: 18px; }
        .site-footer__bottom a:hover { color: var(--bg); }

        /* Scroll reveal */
        html.reveal-ready .reveal { opacity: 0; transform: translateY(16px); transition: opacity .65s cubic-bezier(.32,.72,0,1), transform .65s cubic-bezier(.32,.72,0,1); }
        html.reveal-ready .reveal.is-visible { opacity: 1; transform: translateY(0); }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
                scroll-behavior: auto !important;
            }
            html.reveal-ready .reveal { opacity: 1; transform: none; }
        }
    </style>
    @stack('styles')
</head>
<body class="public-body antialiased" data-site-home="{{ request()->routeIs('home') ? '1' : '0' }}">
<a class="skip-link" href="#main-content">Langsung ke konten</a>

<header class="site-header" id="siteHeader" data-overlay="false">
    <div class="site-header__inner">
        <a href="{{ url('/') }}" class="site-brand" aria-label="{{ $siteName }} — Beranda">
            <span class="site-brand__mark" aria-hidden="true">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 21V8.5L12 4l8 4.5V21"/>
                    <path d="M8 21v-6.5a1 1 0 011-1h6a1 1 0 011 1V21"/>
                    <path d="M9.5 9.5h5"/>
                </svg>
            </span>
            <span class="min-w-0">
                <span class="site-brand__name">{{ $siteName }}</span>
                <span class="site-brand__loc">{{ $siteCity ?? 'Indonesia' }}</span>
            </span>
        </a>

        <nav class="site-nav" aria-label="Navigasi utama">
            <a href="{{ url('/') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Beranda</a>
            <a href="{{ url('/rooms') }}" @if(request()->routeIs('rooms.*')) aria-current="page" @endif>Kamar</a>
            <a href="{{ url('/#fasilitas') }}">Fasilitas</a>
            <a href="{{ url('/blog') }}" @if(request()->routeIs('blog.*')) aria-current="page" @endif>Jurnal</a>
            <a href="{{ url('/about') }}" @if(request()->routeIs('about')) aria-current="page" @endif>Tentang</a>
            <a href="{{ url('/contact') }}" @if(request()->routeIs('contact')) aria-current="page" @endif>Kontak</a>
        </nav>

        <div class="site-actions">
            <details class="site-pop" data-site-pop>
                <summary aria-label="Pilih bahasa">
                    {{ strtoupper($siteLocale) }}
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/></svg>
                </summary>
                <div class="site-pop__panel">
                    <a href="{{ route('locale.switch', 'id') }}" @if($siteLocale === 'id') aria-current="true" @endif>
                        <span>Bahasa Indonesia</span><span class="site-pop__code">ID</span>
                    </a>
                    <a href="{{ route('locale.switch', 'en') }}" @if($siteLocale === 'en') aria-current="true" @endif>
                        <span>English</span><span class="site-pop__code">EN</span>
                    </a>
                </div>
            </details>

            @if($siteCurrency)
            <details class="site-pop" data-site-pop>
                <summary aria-label="Pilih mata uang">
                    {{ $siteCurrency->selected() }}
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/></svg>
                </summary>
                <div class="site-pop__panel site-pop__panel--compact">
                    @foreach($siteCurrency->available() as $code)
                        <a href="{{ route('currency.switch', ['code' => $code]) }}" @if($siteCurrency->selected() === $code) aria-current="true" @endif>
                            <span>{{ $code }}</span>
                            @if($siteCurrency->selected() === $code)<span class="site-pop__code">Aktif</span>@endif
                        </a>
                    @endforeach
                </div>
            </details>
            @endif

            @auth
                <a href="{{ url('/panel') }}" class="site-login">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="site-login">
                    Masuk
                </a>
            @endauth

            <a href="{{ url('/booking') }}" class="site-cta">
                Reservasi
                <span class="site-cta__icon" aria-hidden="true">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7M8 7h9v9"/></svg>
                </span>
            </a>
            <button type="button" class="site-install" data-pwa-install hidden>
                <span class="site-install__icon" aria-hidden="true">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12m0 0l4-4m-4 4l-4-4"/><path d="M5 15v4a2 2 0 002 2h10a2 2 0 002-2v-4"/></svg>
                </span>
                <span data-pwa-install-label>Install</span>
            </button>

            <button type="button" class="site-burger" id="siteMenuToggle"
                    aria-controls="siteMobileMenu" aria-expanded="false" aria-label="Buka menu navigasi">
                <svg id="siteMenuIconOpen" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                <svg id="siteMenuIconClose" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true" hidden><path d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>
    </div>
</header>

<div class="site-mobile" id="siteMobileMenu" hidden>
    <nav class="site-mobile__nav" aria-label="Navigasi seluler">
        <a href="{{ url('/') }}">Beranda <span>01</span></a>
        <a href="{{ url('/rooms') }}">Kamar <span>02</span></a>
        <a href="{{ url('/#fasilitas') }}">Fasilitas <span>03</span></a>
        <a href="{{ url('/blog') }}">Jurnal <span>04</span></a>
        <a href="{{ url('/about') }}">Tentang <span>05</span></a>
        <a href="{{ url('/contact') }}">Kontak <span>06</span></a>
    </nav>

    <div class="site-mobile__group">
        <p class="site-mobile__label">Bahasa</p>
        <div class="site-mobile__chips">
            <a href="{{ route('locale.switch', 'id') }}" @if($siteLocale === 'id') aria-current="true" @endif>Bahasa Indonesia</a>
            <a href="{{ route('locale.switch', 'en') }}" @if($siteLocale === 'en') aria-current="true" @endif>English</a>
        </div>
    </div>

    @if($siteCurrency)
    <div class="site-mobile__group">
        <p class="site-mobile__label">Mata uang</p>
        <div class="site-mobile__chips">
            @foreach($siteCurrency->available() as $code)
                <a href="{{ route('currency.switch', ['code' => $code]) }}" @if($siteCurrency->selected() === $code) aria-current="true" @endif>{{ $code }}</a>
            @endforeach
        </div>
    </div>
    @endif

    <div class="site-mobile__foot">
        <button type="button" class="site-install" data-pwa-install hidden>
            <span class="site-install__icon" aria-hidden="true">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12m0 0l4-4m-4 4l-4-4"/><path d="M5 15v4a2 2 0 002 2h10a2 2 0 002-2v-4"/></svg>
            </span>
            <span data-pwa-install-label>Install HotelHub</span>
        </button>
        <a href="{{ url('/booking') }}" class="btn-primary">Pesan Kamar</a>
        @auth
            <a href="{{ url('/panel') }}" class="btn-ghost">Buka Dashboard</a>
        @else
            <a href="{{ route('login') }}" class="btn-ghost">Masuk ke Panel</a>
        @endauth
    </div>
</div>

<main id="main-content">
    @yield('content')
</main>

<footer class="site-footer">
    <div class="site-footer__inner">
        <div class="site-footer__top">
            <div>
                <a href="{{ url('/') }}" class="site-footer__brand">
                    <span class="site-brand__mark" aria-hidden="true">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 21V8.5L12 4l8 4.5V21"/>
                            <path d="M8 21v-6.5a1 1 0 011-1h6a1 1 0 011 1V21"/>
                            <path d="M9.5 9.5h5"/>
                        </svg>
                    </span>
                    <span>
                        <span class="site-brand__name">{{ $siteName }}</span>
                        <span class="site-brand__loc">{{ $siteCity ?? 'Indonesia' }}</span>
                    </span>
                </a>
                <p class="site-footer__desc">
                    @if($siteProperty?->description)
                        {{ $siteProperty->description }}
                    @else
                        Ruang istirahat yang tenang dengan pelayanan personal, dirancang untuk perjalanan yang berkesan di {{ $siteCity ?? 'Indonesia' }}.
                    @endif
                </p>
                @if($siteProperty?->star_rating)
                    <div class="site-footer__stars" aria-label="Rating {{ $siteProperty->star_rating }} bintang">
                        @for($i = 0; $i < $siteProperty->star_rating; $i++)
                            <svg width="13" height="13" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                    </div>
                @endif
            </div>

            <div>
                <p class="site-footer__title">Jelajahi</p>
                <ul class="site-footer__list">
                    <li><a href="{{ url('/rooms') }}">Kamar &amp; Tarif</a></li>
                    <li><a href="{{ url('/#fasilitas') }}">Fasilitas</a></li>
                    <li><a href="{{ url('/booking') }}">Reservasi</a></li>
                    <li><a href="{{ url('/blog') }}">Jurnal</a></li>
                    <li><a href="{{ url('/about') }}">Tentang Kami</a></li>
                    <li><a href="{{ url('/contact') }}">Kontak</a></li>
                    @php $footerPages = \App\Models\CmsPage::where('is_published', true)->where('show_in_footer', true)->orderBy('sort_order')->get(); @endphp
                    @foreach($footerPages as $footerPage)
                        <li><a href="{{ route('page.show', $footerPage->slug) }}">{{ $footerPage->title }}</a></li>
                    @endforeach
                    @auth
                        <li><a href="{{ url('/panel') }}">Dashboard</a></li>
                    @else
                        <li><a href="{{ route('login') }}">Login Staf</a></li>
                    @endauth
                </ul>
            </div>

            <div>
                <p class="site-footer__title">Kunjungi Kami</p>
                <ul class="site-footer__list site-footer__contact">
                    @if($siteProperty?->address_line1)
                        <li>
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>{{ $siteProperty->address_line1 }}{{ $siteCity ? ', ' . $siteCity : '' }}</span>
                        </li>
                    @endif
                    @if($siteProperty?->phone)
                        <li>
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <a href="tel:{{ $siteProperty->phone }}">{{ $siteProperty->phone }}</a>
                        </li>
                    @endif
                    @if($siteProperty?->email)
                        <li>
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <a href="mailto:{{ $siteProperty->email }}">{{ $siteProperty->email }}</a>
                        </li>
                    @endif
                </ul>
            </div>

            <div class="site-footer__newsletter">
                <p class="site-footer__title">Surat Kabar Tamu</p>
                <p>Penawaran langsung, musim terbaik untuk berkunjung, dan cerita dari {{ $siteCity ?? 'kota kami' }} — sesekali saja.</p>
                <form method="POST" action="{{ route('newsletter.subscribe') }}">
                    @csrf
                    <label for="footer-newsletter-email" class="sr-only">Alamat email</label>
                    <div class="site-footer__form">
                        <input id="footer-newsletter-email" type="email" name="email" required autocomplete="email" placeholder="nama@email.com">
                        <button type="submit">Daftar</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="site-footer__bottom">
            <p>&copy; {{ now()->year }} {{ $siteName }}. Seluruh hak cipta dilindungi.</p>
            <div class="site-footer__bottom-links">
                <a href="{{ url('/privacy') }}">Privasi</a>
                <a href="{{ url('/terms') }}">Ketentuan</a>
                <a href="{{ url('/docs') }}">Dokumentasi &amp; Source Code</a>
                <span>Powered by HotelHub HMS</span>
            </div>
        </div>
    </div>
</footer>

<dialog class="pwa-dialog" data-pwa-help aria-labelledby="pwa-help-title">
    <div class="pwa-dialog__head">
        <div>
            <p class="pwa-dialog__eyebrow">Install aplikasi</p>
            <h2 id="pwa-help-title">Tambah HotelHub ke layar utama</h2>
        </div>
        <button type="button" class="pwa-dialog__close" data-pwa-help-close aria-label="Tutup panduan install">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
        </button>
    </div>
    <p>Aplikasi web ini dapat dibuka dari layar utama iPhone tanpa melalui tab browser.</p>
    <ol>
        <li>Ketuk tombol <strong>Bagikan</strong> di Safari.</li>
        <li>Pilih <strong>Tambahkan ke Layar Utama</strong>.</li>
        <li>Ketuk <strong>Tambah</strong> untuk menyimpan.</li>
    </ol>
    <div class="pwa-dialog__action">
        <button type="button" data-pwa-help-close>Mengerti</button>
    </div>
</dialog>

<script nonce="{{ $cspNonce ?? '' }}">
(function () {
    var html = document.documentElement;
    var header = document.getElementById('siteHeader');
    var isOverlay = header && header.dataset.overlay === 'true';

    function updateHeader() {
        if (!header) return;
        if (!isOverlay || window.scrollY > 16) header.classList.add('is-solid');
        else header.classList.remove('is-solid');
        header.classList.toggle('is-scrolled', window.scrollY > 8);
    }
    updateHeader();
    window.addEventListener('scroll', updateHeader, { passive: true });

    var toggle = document.getElementById('siteMenuToggle');
    var menu = document.getElementById('siteMobileMenu');
    var iconOpen = document.getElementById('siteMenuIconOpen');
    var iconClose = document.getElementById('siteMenuIconClose');

    function setMenu(open) {
        if (!toggle || !menu) return;
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        toggle.setAttribute('aria-label', open ? 'Tutup menu navigasi' : 'Buka menu navigasi');
        menu.hidden = !open;
        document.body.style.overflow = open ? 'hidden' : '';
        if (iconOpen) iconOpen.hidden = open;
        if (iconClose) iconClose.hidden = !open;
    }
    if (toggle && menu) {
        toggle.addEventListener('click', function () { setMenu(menu.hidden); });
        menu.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () { setMenu(false); });
        });
        window.addEventListener('resize', function () {
            if (window.innerWidth >= 1100 && !menu.hidden) setMenu(false);
        });
    }

    var pops = Array.prototype.slice.call(document.querySelectorAll('[data-site-pop]'));
    pops.forEach(function (pop) {
        pop.addEventListener('toggle', function () {
            if (pop.open) pops.forEach(function (other) { if (other !== pop) other.open = false; });
        });
    });
    document.addEventListener('click', function (event) {
        pops.forEach(function (pop) {
            if (pop.open && !pop.contains(event.target)) pop.open = false;
        });
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            pops.forEach(function (pop) { pop.open = false; });
            if (menu && !menu.hidden) setMenu(false);
        }
    });

    var revealEls = Array.prototype.slice.call(document.querySelectorAll('.reveal'));
    if (revealEls.length && 'IntersectionObserver' in window) {
        html.classList.add('reveal-ready');
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08, rootMargin: '0px 0px -24px 0px' });
        revealEls.forEach(function (el) { observer.observe(el); });
    }
})();
</script>
@stack('scripts')
</body>
</html>
