<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="h-full">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=5">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="#f3f3ef">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-title" content="HotelHub">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<title>@yield('title','Panel') — {{ config('app.name') }}</title>
<link rel="manifest" href="/manifest.json">
<link rel="icon" type="image/svg+xml" href="/favicon.svg">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="apple-touch-icon" href="/brand/apple-touch-icon.png">
<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=bricolage-grotesque:400,500,600,700|instrument-sans:400,500,600,700&display=swap" rel="stylesheet">
@vite(['resources/css/app.css','resources/js/app.js'])
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4/dist/chart.umd.min.js"></script>
<style>
    :root{--p-bg:#f3f3ef;--p-paper:#fcfcfa;--p-ink:#131512;--p-ink-2:#24271f;--p-muted:#6a6f66;--p-muted-2:#6f746b;--p-line:#d8d8d0;--p-line-soft:#e8e8e1;--p-accent:#de4a2c;--p-accent-dark:#b5381f;--p-accent-soft:#f9e7e1}
    [hidden]{display:none!important}
    .scrollbar-thin{scrollbar-width:thin;scrollbar-color:rgba(243,243,239,.2) transparent}
    .scrollbar-thin::-webkit-scrollbar{width:5px}
    .scrollbar-thin::-webkit-scrollbar-thumb{background:rgba(243,243,239,.18);border-radius:3px}
    .scrollbar-thin::-webkit-scrollbar-thumb:hover{background:rgba(243,243,239,.32)}
    .nav-chevron{transition:transform .2s cubic-bezier(.32,.72,0,1)}

    body.panel-body { background: var(--p-bg); color: var(--p-ink); font-family: 'Instrument Sans', system-ui, sans-serif; }
    .panel-sidebar { background: #131512; border-right: 1px solid rgba(243,243,239,.08); transform: translateX(-100%); transition: transform .3s cubic-bezier(.32,.72,0,1); }
    .panel-sidebar.is-open { transform: translateX(0); }
    @media (min-width: 1024px) { .panel-sidebar { transform: none !important; transition: none; } }
    .panel-brand-mark { background: var(--p-accent); color: var(--p-ink); border-radius: 7px !important; }
    .panel-brand-name { font-family: 'Bricolage Grotesque', 'Instrument Sans', sans-serif; letter-spacing: -.035em; font-size: .92rem; font-weight: 700; }
    .panel-sidebar .nav-summary { color: rgba(243,243,239,.62); list-style: none; cursor: pointer; user-select: none; }
    .panel-sidebar .nav-summary::-webkit-details-marker { display: none; }
    .panel-sidebar .nav-summary:hover { background: rgba(243,243,239,.05); color: #f3f3ef; }
    .panel-sidebar .nav-group[open] > .nav-summary { color: #f3f3ef; background: rgba(243,243,239,.06); }
    .panel-sidebar .nav-group[open] > .nav-summary .nav-chevron { transform: rotate(90deg); }
    .panel-sidebar .nav-cluster { color: rgba(243,243,239,.3) !important; }
    .panel-sidebar .nav-group > .ml-4 { margin-top: 2px; margin-bottom: 6px; border-left-color: rgba(243,243,239,.1) !important; }
    .panel-sidebar .nav-link { position: relative; color: rgba(243,243,239,.58); transition: background-color .16s ease, color .16s ease; }
    .panel-sidebar .nav-link:hover { background: rgba(243,243,239,.05); color: #f3f3ef; }
    .panel-sidebar .nav-link--active { background: rgba(243,243,239,.08) !important; color: #f3f3ef !important; box-shadow: none !important; font-weight: 600 !important; }
    .panel-sidebar .nav-link--active::before { content: ''; position: absolute; left: 0; top: 7px; bottom: 7px; width: 2px; border-radius: 99px; background: var(--p-accent); }
    #panelPropertySwitch { background: rgba(243,243,239,.05); color: #f3f3ef; border-color: rgba(243,243,239,.12); }
    #panelPropertySwitch:focus { outline: none; border-color: rgba(243,243,239,.35); box-shadow: 0 0 0 3px rgba(222,74,44,.18); }
    #panelPropertySwitch option { color: #131512; }

    .panel-topbar { background: rgba(243,243,239,.92); border-bottom: 1px solid rgba(19,21,18,.1); -webkit-backdrop-filter: blur(16px); backdrop-filter: blur(16px); box-shadow: none; }
    .panel-topbar__crumb { color: var(--p-muted-2); }
    .panel-search-chip { display: none; align-items: center; gap: 8px; min-height: 36px; padding: 0 8px 0 11px; border-radius: 8px; background: transparent; border: 1px solid var(--p-line); color: var(--p-muted); font-size: 12px; text-decoration: none; transition: border-color .18s ease, color .18s ease, background-color .18s ease; }
    @media (min-width: 640px) { .panel-search-chip { display: inline-flex; } }
    .panel-search-chip:hover { background: rgba(19,21,18,.035); border-color: rgba(19,21,18,.3); color: var(--p-ink); }
    .panel-search-chip kbd { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: 9.5px; background: var(--p-paper); border: 1px solid var(--p-line); border-radius: 4px; padding: 1px 5px; color: var(--p-muted); }
    .panel-top-btn { display: inline-flex; align-items: center; gap: 6px; min-height: 38px; padding: 0 12px; border-radius: 8px; border: 1px solid var(--p-line); background: transparent; color: var(--p-ink); font-size: 12.5px; font-weight: 600; text-decoration: none; transition: background-color .2s cubic-bezier(.32,.72,0,1), border-color .2s ease, color .2s ease; }
    .panel-top-btn:hover { background: rgba(19,21,18,.05); border-color: rgba(19,21,18,.3); color: var(--p-ink); }
    .panel-top-btn--primary { background: var(--p-ink); border-color: var(--p-ink); color: var(--p-bg); }
    .panel-top-btn--primary:hover { background: var(--p-accent); border-color: var(--p-accent); color: var(--p-ink); }
    .panel-top-btn--walkin { background: transparent; border-color: var(--p-line); color: var(--p-ink); }
    .panel-top-btn--walkin:hover { background: rgba(19,21,18,.04); border-color: var(--p-ink); color: var(--p-ink); }
    .panel-install {
        display: inline-flex; align-items: center; justify-content: center; gap: 7px;
        min-height: 44px; padding: 0 10px; border: 1px solid var(--p-line); border-radius: 8px;
        background: transparent; color: var(--p-ink); font-family: 'Instrument Sans', sans-serif;
        font-size: 12px; font-weight: 600; cursor: pointer; white-space: nowrap;
    }
    .panel-install:hover { background: rgba(19,21,18,.05); border-color: rgba(19,21,18,.3); }
    .panel-install:active { transform: translateY(1px); }
    .panel-install:disabled { cursor: wait; opacity: .65; }
    .panel-install[hidden] { display: none !important; }
    .panel-install svg { color: var(--p-accent-dark); }
    .panel-pop > summary { list-style: none; cursor: pointer; }
    .panel-pop > summary::-webkit-details-marker { display: none; }
    .panel-pop__panel { position: absolute; right: 0; top: calc(100% + 8px); min-width: 176px; z-index: 60; background: var(--p-paper); border: 1px solid var(--p-line); border-radius: 9px; padding: 5px; box-shadow: 0 18px 40px -24px rgba(19,21,18,.35); }
    .panel-pop__panel a { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 8px 10px; border-radius: 5px; font-size: 12px; font-weight: 500; color: #454a42; text-decoration: none; }
    .panel-pop__panel a:hover { background: var(--p-bg); color: var(--p-ink); }
    .panel-pop__panel a[aria-current="true"] { background: var(--p-ink); color: var(--p-bg); font-weight: 600; }
    .panel-pwa-dialog {
        width: min(440px, calc(100vw - 32px)); padding: 26px; border: 1px solid var(--p-line);
        border-radius: 12px; background: var(--p-paper); color: var(--p-ink);
        box-shadow: 0 28px 80px -30px rgba(19, 21, 18, .45);
    }
    .panel-pwa-dialog::backdrop { background: rgba(19, 21, 18, .5); }
    .panel-pwa-dialog__head { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; }
    .panel-pwa-dialog__eyebrow { margin: 0 0 7px; color: var(--p-accent-dark); font-size: 10px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
    .panel-pwa-dialog h2 { margin: 0; font-family: 'Bricolage Grotesque', sans-serif; font-size: 25px; line-height: 1.05; letter-spacing: -.04em; }
    .panel-pwa-dialog p { margin: 14px 0; color: var(--p-muted); font-size: 13.5px; line-height: 1.6; }
    .panel-pwa-dialog ol { margin: 0 0 20px; padding-left: 20px; color: var(--p-ink-2); font-size: 13px; line-height: 1.8; }
    .panel-pwa-dialog__close { width: 44px; height: 44px; display: grid; place-items: center; border: 1px solid var(--p-line); border-radius: 7px; background: transparent; color: var(--p-ink); cursor: pointer; flex-shrink: 0; }
    .panel-pwa-dialog__action { display: flex; justify-content: flex-end; }
    .panel-pwa-dialog__action button { min-height: 44px; padding: 0 17px; border: 0; border-radius: 7px; background: var(--p-ink); color: var(--p-bg); font: 600 13px 'Instrument Sans', sans-serif; cursor: pointer; }
    .panel-install:focus-visible, .panel-pwa-dialog button:focus-visible { outline: 2px solid var(--p-accent-dark); outline-offset: 3px; }

    @media print {
        aside, header, .fi-topbar, nav, button, .no-print { display: none !important; }
        .lg\:pl-72, main { padding-left: 0 !important; margin-left: 0 !important; }
        body { background: white !important; font-size: 12px; }
        .shadow, .shadow-*, .border { box-shadow: none !important; border: 1px solid #e2e8f0 !important; }
        a { text-decoration: none; color: inherit; }
        .print\:hidden { display: none !important; }
    }
    @media (max-width: 640px) { h1 { font-size: 1.25rem; } h2 { font-size: 1.125rem; } }
    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after { animation-duration: .01ms !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; }
    }
</style>
@stack('styles')
</head>
<body class="panel-body h-full font-sans antialiased text-slate-800">

{{-- Mobile overlay --}}
<div id="panelBackdrop" data-sidebar-close
     class="fixed inset-0 z-20 bg-slate-900/60 backdrop-blur-sm lg:hidden hidden"></div>

{{-- ══════════════════════════════════════════════════════════ SIDEBAR --}}
<aside id="panelSidebar"
       class="panel-sidebar fixed inset-y-0 left-0 z-30 w-72 flex flex-col"
       aria-label="Navigasi panel">

  {{-- Brand --}}
  <div class="flex items-center gap-3 px-5 py-5 border-b border-white/10">
    <div class="panel-brand-mark w-10 h-10 rounded-xl flex items-center justify-center shrink-0">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M4 21V8.5L12 4l8 4.5V21"/>
        <path stroke-linecap="round" stroke-linejoin="round" d="M8 21v-6.5a1 1 0 011-1h6a1 1 0 011 1V21"/>
        <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 9.5h5"/>
      </svg>
    </div>
    <div class="min-w-0 flex-1">
      @php $currentProperty = app()->bound('current_property') ? app('current_property') : null; @endphp
      <p class="panel-brand-name text-white leading-tight truncate">{{ $currentProperty?->name ?? config('app.name') }}</p>
      <p class="text-white/40 text-[10px] tracking-[0.08em] font-medium mt-0.5">Hotel Management</p>
    </div>
    <button type="button" data-sidebar-close class="lg:hidden text-white/50 hover:text-white p-2 -mr-1 rounded-lg hover:bg-white/5" aria-label="Tutup navigasi">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>
  </div>

  {{-- Property switcher --}}
  @php $allProps = \App\Models\Property::where('is_active',true)->get(); @endphp
  @if($allProps->count() > 1)
  <form method="POST" action="/panel/property-switch" class="px-4 py-2.5 border-b border-white/10">
    @csrf
    <label for="panelPropertySwitch" class="sr-only">Pilih properti</label>
    <select id="panelPropertySwitch" name="property_id" data-property-switch
            data-base-action="/panel/property-switch/"
            class="w-full text-xs border rounded-lg py-2 px-2.5">
      @foreach($allProps as $p)
        <option value="{{ $p->id }}" class="text-slate-900" {{ ($currentProperty?->id===$p->id) ? 'selected' : '' }}>{{ $p->name }}</option>
      @endforeach
    </select>
  </form>
  @endif

  {{-- Nav — 10 Group IA Redesign --}}
  <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-px scrollbar-thin">

    @php
        $safeRoute = function (string $name) {
            try { return route($name); } catch (\Throwable) { return '#'; }
        };
        $isActive = function (string $name) {
            return request()->routeIs($name) || request()->routeIs($name.'.*');
        };
        $groupActive = function (array $names) {
            foreach ($names as $n) if (request()->routeIs($n.'.*') || request()->routeIs($n)) return true;
            return false;
        };

        $renderItem = function (string $icon, string $label, string $route, ?string $badge = null) use ($safeRoute, $isActive) {
            $href = $safeRoute($route);
            $active = $isActive($route);
            $cls = $active
                ? 'nav-link nav-link--active flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium'
                : 'nav-link flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors';
            $badgeHtml = $badge
                ? "<span class=\"ml-auto bg-rose-500/90 text-white text-[10px] px-1.5 py-0.5 rounded-full font-semibold\">$badge</span>"
                : '';
            return "<a href=\"$href\" class=\"$cls\"".($active ? ' aria-current="page"' : '').">$icon<span class=\"flex-1 truncate\">$label</span>$badgeHtml</a>";
        };

        $cluster = function (string $label) {
            return "<p class=\"px-3 pt-5 pb-2 text-[10px] uppercase tracking-[0.14em] font-semibold nav-cluster\">$label</p>";
        };

        // Role helper — match DB role names (snake_case)
        // Default: show everything. Specific roles get restricted nav.
        $roleName = auth()->user()?->roles->first()?->name ?? 'super_owner';
        $isAdmin   = !in_array($roleName, ['housekeeping', 'pos_server', 'pos_cashier']);
        $isFO      = !in_array($roleName, ['accountant', 'auditor', 'housekeeping', 'pos_server']);
        $isHK      = !in_array($roleName, ['cashier', 'pos_cashier', 'pos_server', 'accountant', 'auditor', 'sales_marketing']);
        $isFinance = !in_array($roleName, ['front_office', 'cashier', 'housekeeping', 'pos_server', 'pos_cashier']);
        $isRevenue = !in_array($roleName, ['housekeeping', 'pos_server', 'pos_cashier']);
        $isMarketing = $isRevenue;
        $isSistem  = in_array($roleName, ['super_owner', 'it_admin', 'manager']);
    @endphp

    {{-- ═══ 1. 🏠 Beranda ═══ --}}
    {!! $renderItem(
      '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>',
      'Ikhtisar', 'panel.dashboard'
    ) !!}

    {!! $renderItem(
      '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>',
      'Pencarian Cepat ⌘K', 'panel.search'
    ) !!}

    @if($allProps->count() > 1)
    {!! $renderItem(
      '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>',
      'Multi-Properti', 'panel.multi-property'
    ) !!}
    @endif

    @if($isFO)
    {{-- ═══ 2. 🛎️ Front Office & F&B ═══ --}}
    {!! $cluster('Front Office & F&B') !!}

    @php $foOpen = $groupActive(['panel.fo']); @endphp
    <details class="nav-group" {{ $foOpen ? 'open' : '' }}>
  <summary
              class="nav-summary w-full flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        <span class="flex-1 text-left">Front Office</span>
        <svg class="nav-chevron w-3.5 h-3.5 text-white/35" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
      </summary>
  <div class="ml-4 pl-3 border-l border-white/10 space-y-px">
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>', 'Reservasi',         'panel.fo.reservations.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 5l7 7-7 7M5 5l7 7-7 7"/></svg>', 'Walk-in',           'panel.fo.walkin') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7"/></svg>', 'Tape Chart',        'panel.fo.calendar') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>', 'Kedatangan',        'panel.fo.arrivals') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>', 'Keberangkatan',     'panel.fo.departures') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>', 'In-House',          'panel.fo.in-house') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>', 'Micro-stay',        'panel.microstay.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>', 'Night Audit',       'panel.fo.night-audit.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0"/></svg>', 'E-Registration',    'panel.fo.e-registration.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>', 'Registrasi Digital','panel.fo.digital-registrations.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>', 'Kunci Digital',     'panel.fo.digital-keys') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>', 'Key Card',          'panel.fo.keycards') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>', 'Kiosk Check-in',   'panel.kiosk.sessions') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>', 'AI Assign Kamar',  'panel.fo.room-assignment.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>', 'Out of Order',      'panel.fo.ooo.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/></svg>', 'Group Block',       'panel.fo.group-blocks.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>', 'Shift Kasir',       'panel.fo.shifts.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 4H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-2m-4-1v8m0 0l3-3m-3 3L9 8m-5 5h2.586a1 1 0 01.707.293l2.414 2.414a1 1 0 00.707.293h3.172a1 1 0 00.707-.293l2.414-2.414a1 1 0 01.707-.293H20"/></svg>', 'Parkir',            'panel.fo.parking') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 10H6m12 2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4a2 2 0 012-2zM12 14v.01M15 14v.01M9 14v.01M6 10V7a3 3 0 013-3h6a3 3 0 013 3v3"/></svg>', 'Fleet & Shuttle',  'panel.fo.fleet.dashboard') !!}
      </div>
</details>

    @php $posOpen = $groupActive(['panel.pos']); @endphp
    <details class="nav-group" {{ $posOpen ? 'open' : '' }}>
  <summary
              class="nav-summary w-full flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
        <span class="flex-1 text-left">F&B / POS</span>
        <svg class="nav-chevron w-3.5 h-3.5 text-white/35" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
      </summary>
  <div class="ml-4 pl-3 border-l border-white/10 space-y-px">
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 4H5a2 2 0 00-2 2v12a2 2 0 002 2h14a2 2 0 002-2V6a2 2 0 00-2-2zm-7 11a2 2 0 110-4 2 2 0 010 4z"/></svg>', 'POS',               'panel.pos.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/></svg>', 'Kitchen Display',   'panel.pos.kds') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M3 14h18M10 4v16M14 4v16M3 6h18M3 10v8a2 2 0 002 2h14a2 2 0 002-2v-8"/></svg>', 'Reservasi Meja',    'panel.pos.tables.floorplan') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>', 'Menu Engineering',  'panel.pos.menu-engineering.matrix') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>', 'Laundry POS',       'panel.pos.laundry.index') !!}
      </div>
</details>
    @endif

    @if($isFO || $isHK)
    {{-- ═══ 3. 🧹 Operasional ═══ --}}
    {!! $cluster('Operasional') !!}

    @if($isHK)
    @php $hkOpen = $groupActive(['panel.hk']); @endphp
    <details class="nav-group" {{ $hkOpen ? 'open' : '' }}>
  <summary
              class="nav-summary w-full flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/></svg>
        <span class="flex-1 text-left">Housekeeping</span>
        <svg class="nav-chevron w-3.5 h-3.5 text-white/35" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
      </summary>
  <div class="ml-4 pl-3 border-l border-white/10 space-y-px">
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/></svg>', 'Papan HK',          'panel.hk.board') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>', 'Beban Kerja',       'panel.hk.workload.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>', 'Auto Assign',       'panel.hk.auto-assign') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>', 'Inspeksi',          'panel.hk.inspection.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>', 'Laporan Inspeksi',  'panel.hk.inspection.report') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>', 'Linen & Laundry',   'panel.hk.linen') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>', 'Minibar',           'panel.hk.minibar.rooms') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>', 'Barang Hilang',     'panel.hk.lost-found.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>', 'Kamar (Status)',    'panel.hk.rooms') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>', 'Tugas',             'panel.hk.tasks') !!}
      </div>
</details>
    @endif

    @if($isFO || $isAdmin)
    @php $asOpen = $groupActive(['panel.asset']); @endphp
    <details class="nav-group" {{ $asOpen ? 'open' : '' }}>
  <summary
              class="nav-summary w-full flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/></svg>
        <span class="flex-1 text-left">Manajemen Aset</span>
        <svg class="nav-chevron w-3.5 h-3.5 text-white/35" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
      </summary>
  <div class="ml-4 pl-3 border-l border-white/10 space-y-px">
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>', 'Aset',              'panel.asset.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>', 'Jadwal PPM',        'panel.asset.ppm') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/></svg>', 'Perintah Kerja',    'panel.asset.work-orders') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>', 'P.M. Scheduler',    'panel.asset.pm') !!}
      </div>
</details>

    @php $invOpen = $groupActive(['panel.inventory']); @endphp
    <details class="nav-group" {{ $invOpen ? 'open' : '' }}>
  <summary
              class="nav-summary w-full flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
        <span class="flex-1 text-left">Inventaris & Procurement</span>
        <svg class="nav-chevron w-3.5 h-3.5 text-white/35" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
      </summary>
  <div class="ml-4 pl-3 border-l border-white/10 space-y-px">
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>', 'Barang',            'panel.inventory.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>', 'Permintaan Beli',   'panel.inventory.pr.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>', 'Pesanan Pembelian', 'panel.inventory.po.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>', 'Penerimaan Barang', 'panel.inventory.gr.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>', 'Vendor',            'panel.inventory.vendors.index') !!}
      </div>
</details>

    @php $spOpen = $groupActive(['panel.spa','panel.banquet','panel.kids-club']); @endphp
    <details class="nav-group" {{ $spOpen ? 'open' : '' }}>
  <summary
              class="nav-summary w-full flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
        <span class="flex-1 text-left">Fasilitas Tambahan</span>
        <svg class="nav-chevron w-3.5 h-3.5 text-white/35" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
      </summary>
  <div class="ml-4 pl-3 border-l border-white/10 space-y-px">
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>', 'Kids Club',         'panel.kids-club.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>', 'Spa — Ikhtisar',   'panel.spa.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>', 'Spa — Janji',       'panel.spa.appointments') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 15.546c-.523 0-1.046.151-1.5.454a2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.701 2.701 0 00-1.5-.454M9 6v2m3-2v2m3-2v2M9 3h.01M12 3h.01M15 3h.01M21 21v-7a2 2 0 00-2-2H5a2 2 0 00-2 2v7h18zm-3-9v-2a2 2 0 00-2-2H8a2 2 0 00-2 2v2h12z"/></svg>', 'Banquet — Ikhtisar','panel.banquet.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>', 'Banquet — Acara',   'panel.banquet.events.index') !!}
      </div>
</details>
    @endif
    @endif

    @if($isFO || $isFinance || $isAdmin)
    {{-- ═══ 4. 💰 Keuangan & Akuntansi ═══ --}}
    {!! $cluster('Keuangan & Akuntansi') !!}

    @php $acOpen = $groupActive(['panel.accounting']); @endphp
    <details class="nav-group" {{ $acOpen ? 'open' : '' }}>
  <summary
              class="nav-summary w-full flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
        <span class="flex-1 text-left">Akuntansi</span>
        <svg class="nav-chevron w-3.5 h-3.5 text-white/35" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
      </summary>
  <div class="ml-4 pl-3 border-l border-white/10 space-y-px">
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066"/></svg>', 'Ikhtisar',          'panel.accounting.dashboard') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>', 'Bagan Akun',        'panel.accounting.coa.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>', 'Jurnal',            'panel.accounting.journal.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>', 'Piutang (AR)',      'panel.accounting.ar.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 15l-3-3m0 0l3-3m-3 3h8M3 12a9 9 0 1118 0 9 9 0 01-18 0z"/></svg>', 'Utang (AP)',        'panel.accounting.ap.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>', 'L/R',               'panel.accounting.reports.pl') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/></svg>', 'Neraca Saldo',      'panel.accounting.reports.tb') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>', 'Neraca',            'panel.accounting.reports.balance-sheet') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>', 'Laporan Harian',    'panel.accounting.reports.daily') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/></svg>', '🧾 Coretax DJP',   'panel.accounting.coretax.index') !!}
      </div>
</details>

    @php $fnOpen = $groupActive(['panel.finance']); @endphp
    <details class="nav-group" {{ $fnOpen ? 'open' : '' }}>
  <summary
              class="nav-summary w-full flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span class="flex-1 text-left">Treasury</span>
        <svg class="nav-chevron w-3.5 h-3.5 text-white/35" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
      </summary>
  <div class="ml-4 pl-3 border-l border-white/10 space-y-px">
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>', 'Rekening Bank',     'panel.finance.bank-accounts') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>', 'Rekonsiliasi Bank', 'panel.finance.bank-recon') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/></svg>', 'Anggaran',          'panel.finance.budget') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064"/></svg>', 'Kurs Valas',        'panel.finance.fx-rates') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>', 'Deposit',           'panel.finance.deposits.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>', 'Chargeback',        'panel.finance.chargebacks.index') !!}
      </div>
</details>

    @php $owOpen = $groupActive(['panel.finance']); @endphp
    <details class="nav-group" {{ $owOpen ? 'open' : '' }}>
  <summary
              class="nav-summary w-full flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        <span class="flex-1 text-left">Owner Relations</span>
        <svg class="nav-chevron w-3.5 h-3.5 text-white/35" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
      </summary>
  <div class="ml-4 pl-3 border-l border-white/10 space-y-px">
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>', 'Laporan Pemilik',   'panel.finance.owner-statements') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>', 'Portal Owner',      'panel.finance.owners.index') !!}
      </div>
</details>
    @endif

    @if($isFO || $isAdmin)
    {{-- ═══ 5. 👥 SDM & Penggajian ═══ --}}
    {!! $cluster('SDM & Penggajian') !!}

    @php $hrOpen = $groupActive(['panel.hr']); @endphp
    <details class="nav-group" {{ $hrOpen ? 'open' : '' }}>
  <summary
              class="nav-summary w-full flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        <span class="flex-1 text-left">SDM & Penggajian</span>
        <svg class="nav-chevron w-3.5 h-3.5 text-white/35" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
      </summary>
  <div class="ml-4 pl-3 border-l border-white/10 space-y-px">
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>', 'Ikhtisar',          'panel.hr.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>', 'Karyawan',          'panel.hr.employees') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>', 'Absensi',           'panel.hr.attendance') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>', 'Cuti',              'panel.hr.leave.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>', 'Jadwal',            'panel.hr.schedule.calendar') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>', 'Penggajian',        'panel.hr.payroll') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>', 'Kinerja',           'panel.hr.performance.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/></svg>', 'Service Charge',    'panel.hr.service-charge') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>', 'Gamifikasi',        'panel.hr.gamification') !!}
      </div>
</details>
    @endif

    @if($isFO || $isRevenue || $isAdmin)
    {{-- ═══ 6. 📈 Revenue Management ═══ --}}
    {!! $cluster('Revenue Management') !!}

    @php $prOpen = $groupActive(['panel.pricing']); @endphp
    <details class="nav-group" {{ $prOpen ? 'open' : '' }}>
  <summary
              class="nav-summary w-full flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/></svg>
        <span class="flex-1 text-left">Pricing</span>
        <svg class="nav-chevron w-3.5 h-3.5 text-white/35" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
      </summary>
  <div class="ml-4 pl-3 border-l border-white/10 space-y-px">
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>', 'Kalender Tarif',    'panel.pricing.calendar') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>', 'Aturan Dinamis',    'panel.pricing.rules') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>', 'Group Pricing',     'panel.pricing.group-discounts.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>', 'Peringatan Paritas','panel.pricing.parity') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>', 'Paket & Bundle',    'panel.packages.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066"/></svg>', 'Dynamic Packages', 'panel.packages.builder') !!}
      </div>
</details>

    @php $rmOpen = $groupActive(['panel.rms']); @endphp
    <details class="nav-group" {{ $rmOpen ? 'open' : '' }}>
  <summary
              class="nav-summary w-full flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
        <span class="flex-1 text-left">Forecasting & Yield</span>
        <svg class="nav-chevron w-3.5 h-3.5 text-white/35" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
      </summary>
  <div class="ml-4 pl-3 border-l border-white/10 space-y-px">
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/></svg>', 'Ikhtisar RMS',      'panel.rms.dashboard') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>', 'Perkiraan',          'panel.rms.forecast') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>', 'Yield',              'panel.rms.yield') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>', 'Akurasi Forecast',  'panel.rms.forecast-accuracy') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>', 'Intelijen Kompetitor', 'panel.rms.competitor-intelligence') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>', 'Rate Shopper',      'panel.rms.rate-shopper') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>', 'Rate Scraper',      'panel.rms.scraper.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>', 'Log Harga Dinamis', 'panel.rms.pricing-log') !!}
      </div>
</details>

    @php $rvOpen = $groupActive(['panel.revenue','panel.upsell']); @endphp
    <details class="nav-group" {{ $rvOpen ? 'open' : '' }}>
  <summary
              class="nav-summary w-full flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
        <span class="flex-1 text-left">Automation</span>
        <svg class="nav-chevron w-3.5 h-3.5 text-white/35" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
      </summary>
  <div class="ml-4 pl-3 border-l border-white/10 space-y-px">
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>', 'Upsell Engine',     'panel.revenue.upsells.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>', 'Upsell Campaigns',  'panel.upsell.campaigns.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>', 'AI Revenue Agent',  'panel.revenue.ai-revenue') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"/></svg>', 'Harga Cuaca',       'panel.revenue.weather-pricing') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>', 'Overbooking',       'panel.revenue.overbooking') !!}
      </div>
</details>
    @endif

    @if($isFO || $isRevenue || $isAdmin)
    {{-- ═══ 7. 🌐 Distribusi & Channel Manager ═══ --}}
    {!! $cluster('Distribusi & Channel Manager') !!}

    @php $chOpen = $groupActive(['panel.channel','panel.sales']); @endphp
    <details class="nav-group" {{ $chOpen ? 'open' : '' }}>
  <summary
              class="nav-summary w-full flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064"/></svg>
        <span class="flex-1 text-left">Channel Manager</span>
        <span class="text-[9px] font-bold bg-rose-500/90 text-white px-1.5 py-0.5 rounded">OTA</span>
        <svg class="nav-chevron w-3.5 h-3.5 text-white/35" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
      </summary>
  <div class="ml-4 pl-3 border-l border-white/10 space-y-px">
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>', 'Semua Channel',     'panel.channel.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066"/></svg>', 'Provider OTA',      'panel.channel.providers') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>', 'Mapping Kamar',     'panel.channel.mapping') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>', 'Tarif Channel',     'panel.channel.rates') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>', 'Restriksi',         'panel.channel.restrictions') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>', 'Konflik',           'panel.channel.conflicts') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>', 'Log Sinkronisasi',  'panel.channel.sync-log') !!}
      </div>
</details>

    @php $slOpen = $groupActive(['panel.sales','panel.channel']); @endphp
    <details class="nav-group" {{ $slOpen ? 'open' : '' }}>
  <summary
              class="nav-summary w-full flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        <span class="flex-1 text-left">Sales & Group Business</span>
        <svg class="nav-chevron w-3.5 h-3.5 text-white/35" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
      </summary>
  <div class="ml-4 pl-3 border-l border-white/10 space-y-px">
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064"/></svg>', 'GDS Booking',       'panel.channel.gds') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>', 'Virtual Card',      'panel.channel.virtual-cards') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>', 'Agen Travel',       'panel.sales.travel-agents.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7v10c0 2 1 3 3 3h10c2 0 3-1 3-3V7M4 7c0-2 1-3 3-3h10c2 0 3 1 3 3M4 7h16M9 20v-3m3 3v-3m3 3v-3"/></svg>', 'Alotmen',           'panel.sales.allotments.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>', 'Corporate',          'panel.sales.corporate.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>', 'Event & Wedding',   'panel.sales.events.index') !!}
      </div>
</details>
    @endif

    @if($isFO || $isMarketing || $isAdmin)
    {{-- ═══ 8. 📢 Pemasaran & Tamu ═══ --}}
    {!! $cluster('Pemasaran & Tamu') !!}

    @php $guOpen = $groupActive(['panel.guests','panel.rfm','panel.guests']); @endphp
    <details class="nav-group" {{ $guOpen ? 'open' : '' }}>
  <summary
              class="nav-summary w-full flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        <span class="flex-1 text-left">Guest Management</span>
        <svg class="nav-chevron w-3.5 h-3.5 text-white/35" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
      </summary>
  <div class="ml-4 pl-3 border-l border-white/10 space-y-px">
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>', 'Tamu',              'panel.guests.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>', 'Guest LTV',         'panel.guests.ltv') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>', 'Cross Property',    'panel.guests.cross-property') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10l-4 4-4-4m8 6l-4 4-4-4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/></svg>', 'Guest Journey',     'panel.analytics.guest-journey') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>', 'RFM Segmentation',  'panel.rfm.index') !!}
      </div>
</details>

    @php $loyOpen = $groupActive(['panel.loyalty']); @endphp
    <details class="nav-group" {{ $loyOpen ? 'open' : '' }}>
  <summary
              class="nav-summary w-full flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
        <span class="flex-1 text-left">Loyalitas</span>
        <svg class="nav-chevron w-3.5 h-3.5 text-white/35" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
      </summary>
  <div class="ml-4 pl-3 border-l border-white/10 space-y-px">
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>', 'Anggota',           'panel.loyalty.members') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>', 'Tingkat',           'panel.loyalty.tiers') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>', 'Voucher',           'panel.loyalty.vouchers') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>', 'Referral',          'panel.marketing.referrals') !!}
      </div>
</details>

    @php $coOpen = $groupActive(['panel.comm','panel.messages']); @endphp
    <details class="nav-group" {{ $coOpen ? 'open' : '' }}>
  <summary
              class="nav-summary w-full flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
        <span class="flex-1 text-left">Komunikasi & Campaign</span>
        <svg class="nav-chevron w-3.5 h-3.5 text-white/35" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
      </summary>
  <div class="ml-4 pl-3 border-l border-white/10 space-y-px">
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>', 'Kotak Masuk',       'panel.comm.inbox') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>', 'Guest Messaging',   'panel.messages.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>', 'Kampanye',          'panel.comm.campaigns') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>', 'Template',          'panel.comm.templates') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>', 'Auto Poster',       'panel.marketing.social-poster') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>', 'Drip Campaign',      'panel.marketing.drip-campaigns.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>', 'WhatsApp Blast',    'panel.marketing.whatsapp-blast') !!}
      </div>
</details>

    {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>', 'Blog', 'panel.blog.index') !!}

    {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>', 'Agregator Ulasan',  'panel.marketing.review-aggregator') !!}

    {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>', 'Newsletter',        'panel.marketing.newsletter.index') !!}

    {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>', 'Testimonial',       'panel.marketing.testimonials.index') !!}

    {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>', 'Kata Kunci Pencarian', 'panel.marketing.search-keywords.index') !!}

    {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>', 'Widget Embed',      'panel.marketing.widgets') !!}

    @php $cgOpen = $groupActive(['panel.concierge','panel.survey']); @endphp
    <details class="nav-group" {{ $cgOpen ? 'open' : '' }}>
  <summary
              class="nav-summary w-full flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        <span class="flex-1 text-left">Konsierge & Survei</span>
        <svg class="nav-chevron w-3.5 h-3.5 text-white/35" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
      </summary>
  <div class="ml-4 pl-3 border-l border-white/10 space-y-px">
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>', 'Permintaan Tamu',   'panel.concierge.requests.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>', 'Titik Menarik',     'panel.concierge.pois.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>', 'Survei',            'panel.survey.index') !!}
      </div>
</details>

    {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>', 'Google Hotel Ads',  'panel.marketing.google-hotel-ads') !!}
    @endif

    @if($isFO || $isRevenue || $isAdmin)
    {{-- ═══ 9. 📊 Laporan & Analitik ═══ --}}
    {!! $cluster('Laporan & Analitik') !!}

    {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>', 'Okupansi',          'panel.reports.occupancy') !!}
    {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>', 'Shift Kasir',       'panel.reports.cashier') !!}
    {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>', 'Bauran Channel',    'panel.reports.channel') !!}
    {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>', 'Laporan Kilat',     'panel.reports.flash') !!}
    {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>', 'Sumber Bisnis',     'panel.reports.source') !!}
    {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/></svg>', 'Demografi Tamu',    'panel.reports.demographics') !!}
    {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>', 'SIPGAR (BPS)',      'panel.reports.sipgar') !!}
    {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066"/></svg>', 'Report Builder',    'panel.reports.custom-reports.index') !!}
    {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10l-4 4-4-4m8 6l-4 4-4-4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/></svg>', 'Guest Journey',     'panel.analytics.guest-journey') !!}
    {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>', 'Siklus Tamu',       'panel.reports.guest-cycle') !!}
    @endif

    @if($isSistem)
    {{-- ═══ 10. ⚙️ Sistem & Tata Kelola ═══ --}}
    {!! $cluster('Sistem & Tata Kelola') !!}

    @php $syOpen = $groupActive(['panel.settings','panel.audit']); @endphp
    <details class="nav-group" {{ $syOpen ? 'open' : '' }}>
  <summary
              class="nav-summary w-full flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065zM15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        <span class="flex-1 text-left">Pengaturan Properti</span>
        <svg class="nav-chevron w-3.5 h-3.5 text-white/35" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
      </summary>
  <div class="ml-4 pl-3 border-l border-white/10 space-y-px">
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>', 'Properti',          'panel.settings.property') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3c-1.1 0-2 .9-2 2v1H7a2 2 0 00-2 2v2a2 2 0 002 2h10a2 2 0 002-2V8a2 2 0 00-2-2h-3V5c0-1.1-.9-2-2-2zM5 14h3v4H5v-4zm5 0h4v4h-4v-4zm6 0h3v4h-3v-4z"/></svg>', 'Tipe Kamar',        'panel.settings.room-types.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21v-4a1 1 0 011-1h4a1 1 0 011 1v4M3 21h18M3 21H1m20 0h-2M10 7V3m0 4H7m3 0h3m-3 7v4m0-4H7m3 0h3m6-3V3m0 4h-3m3 0h3m-3 7v4m0-4h-3m3 0h3M7 10h10v4H7v-4z"/></svg>', 'Kamar',             'panel.settings.rooms.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/></svg>', 'Pajak',             'panel.settings.tax') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>', 'Kebijakan Pembatalan','panel.settings.cancellation-policies') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>', 'Template Dokumen',  'panel.settings.doc-templates') !!}
      </div>
</details>

    {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>', 'Pengguna & Peran', 'panel.settings.users') !!}

    {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>', 'Manajemen Role',   'panel.settings.roles.index') !!}

    {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>', 'Keamanan 2FA',     'panel.settings.two-factor') !!}

    {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>', 'Log Audit',        'panel.audit.index') !!}

    @php $cpOpen = $groupActive(['panel.compliance','panel.security']); @endphp
    <details class="nav-group" {{ $cpOpen ? 'open' : '' }}>
  <summary
              class="nav-summary w-full flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 018.618 3.04A12.02 12.02 0 0121 9c0 5.591-3.824 10.29-9 11.622-5.176-1.332-9-6.03-9-11.622 0-1.042.133-2.052.382-3.016z"/></svg>
        <span class="flex-1 text-left">Kepatuhan & Keamanan</span>
        <svg class="nav-chevron w-3.5 h-3.5 text-white/35" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
      </summary>
  <div class="ml-4 pl-3 border-l border-white/10 space-y-px">
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>', 'Izin & Lisensi',   'panel.compliance.licenses.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>', 'Privasi Data',     'panel.compliance.privacy.index') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>', 'Insiden',          'panel.security.incidents.index') !!}
      </div>
</details>

    @php $aiOpen = $groupActive(['panel.ai']); @endphp
    <details class="nav-group" {{ $aiOpen ? 'open' : '' }}>
  <summary
              class="nav-summary w-full flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
        <span class="flex-1 text-left">AI & Automation Config</span>
        <span class="text-[9px] font-bold bg-gradient-to-br from-violet-500 to-fuchsia-500 text-white px-1.5 py-0.5 rounded">AI</span>
        <svg class="nav-chevron w-3.5 h-3.5 text-white/35" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
      </summary>
  <div class="ml-4 pl-3 border-l border-white/10 space-y-px">
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066"/></svg>', 'AI Providers',      'panel.ai.providers') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>', 'AI Hub',            'panel.ai.hub') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>', 'AI Concierge',      'panel.ai.concierge') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/></svg>', 'Auto-Translate',    'panel.ai.translate') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>', 'Perkiraan Permintaan','panel.ai.forecast') !!}
        {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>', 'Balasan Ulasan',    'panel.ai.review-replies') !!}
      </div>
</details>

    {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>', 'Payment Gateway',  'panel.settings.payments.index') !!}

    {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>', 'Smart Locks',      'panel.settings.locks.index') !!}

    {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>', 'Printer Thermal',  'panel.settings.printer') !!}

    {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"/></svg>', 'Integrasi (SMS/WA/Email)', 'panel.settings.integrations') !!}

    {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>', 'Dashboard IoT',     'panel.iot.dashboard') !!}

    {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/></svg>', 'Keberlanjutan',    'panel.sustainability.dashboard') !!}

    {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>', 'Lisensi Aplikasi',  'panel.settings.license') !!}

    {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>', 'Basis Pengetahuan', 'panel.kb.index') !!}

    {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>', 'Halaman CMS',       'panel.cms.index') !!}

    {!! $renderItem('<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>', 'Cron Task Manager', 'panel.system.cron.index') !!}
    @endif

  </nav>


  {{-- User footer --}}
  <div class="border-t border-white/10 px-4 py-3.5 flex items-center gap-3">
    <div class="w-9 h-9 rounded-full bg-white/10 border border-white/15 flex items-center justify-center text-white font-bold text-xs shrink-0" style="font-family: 'Bricolage Grotesque', sans-serif;">
      {{ strtoupper(substr(auth()->user()?->name ?? 'U', 0, 1)) }}
    </div>
    <div class="flex-1 min-w-0">
      <p class="text-white text-xs font-semibold truncate">{{ auth()->user()?->name }}</p>
      <p class="text-white/40 text-[10px] truncate">{{ auth()->user()?->roles->first()?->name ?? auth()->user()?->email }}</p>
    </div>
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit" title="Logout" aria-label="Keluar dari panel" class="text-white/40 hover:text-[#f38d77] transition-colors p-2 rounded-lg hover:bg-white/5">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
      </button>
    </form>
  </div>
</aside>

{{-- ══════════════════════════════════════════════════════ MAIN WRAPPER --}}
<div class="lg:pl-72 flex flex-col min-h-full transition-all duration-300">

  {{-- Top bar --}}
  <header class="panel-topbar sticky top-0 z-10">
    <div class="flex items-center gap-2.5 px-4 lg:px-6 py-2.5">
      <button type="button" data-sidebar-toggle aria-controls="panelSidebar" aria-expanded="false"
              class="lg:hidden inline-grid place-items-center w-10 h-10 rounded-xl text-slate-600 hover:bg-slate-900/5 transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
        <span class="sr-only">Buka navigasi</span>
      </button>

      <div class="hidden lg:flex items-center gap-2 text-[12.5px]">
        <span class="panel-topbar__crumb">Panel</span>
        <svg class="w-3 h-3 text-slate-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        <span class="font-semibold text-[#131512]">@yield('title', 'Dashboard')</span>
      </div>

      <div class="flex-1"></div>

      <details class="panel-pop relative">
          <summary class="flex items-center gap-1.5 px-2.5 py-2 text-[12.5px] font-medium text-slate-500 hover:text-[#131512] rounded-lg hover:bg-slate-900/5 transition-colors" aria-label="Pilih bahasa">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
              <span>{{ strtoupper(app()->getLocale()) }}</span>
              <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/></svg>
          </summary>
          <div class="panel-pop__panel">
              <a href="{{ route('locale.switch', 'id') }}" @if(app()->getLocale() === 'id') aria-current="true" @endif>
                  <span>Bahasa Indonesia</span><span class="text-[9.5px] font-bold tracking-[0.12em] text-[#de4a2c]">ID</span>
              </a>
              <a href="{{ route('locale.switch', 'en') }}" @if(app()->getLocale() === 'en') aria-current="true" @endif>
                  <span>English</span><span class="text-[9.5px] font-bold tracking-[0.12em] text-[#de4a2c]">EN</span>
              </a>
          </div>
      </details>

      <button type="button" class="panel-install" data-pwa-install hidden aria-label="Install HotelHub">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v12m0 0l4-4m-4 4l-4-4"/><path d="M5 15v4a2 2 0 002 2h10a2 2 0 002-2v-4"/></svg>
        <span class="hidden sm:inline" data-pwa-install-label>Install</span>
      </button>

      <a href="{{ route('panel.search') }}" class="panel-search-chip" aria-label="Cari di panel (Ctrl K)">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        <span>Cari cepat</span>
        <kbd>Ctrl K</kbd>
      </a>

      <a href="{{ route('panel.fo.walkin') }}" class="panel-top-btn panel-top-btn--walkin">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13 5l7 7-7 7M5 5l7 7-7 7"/></svg>
        <span class="hidden sm:inline">Walk-in</span>
      </a>

      <a href="{{ route('panel.fo.reservations.create') }}" class="panel-top-btn panel-top-btn--primary">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        <span class="hidden sm:inline">Reservasi</span>
      </a>
    </div>

    @isset($licenseStatus)
      @if(!($licenseStatus['paired'] ?? false))
        <div class="bg-amber-50 border-t border-amber-200 text-amber-800 text-xs px-4 py-1.5 flex items-center gap-2">
          <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495zM10 5a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 5zm0 9a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/></svg>
          License belum terpasang. <a href="/setup/wizard" class="underline font-medium">Setup wizard →</a>
        </div>
      @elseif(($licenseStatus['mode'] ?? '') === 'grace')
        <div class="bg-amber-50 border-t border-amber-200 text-amber-800 text-xs px-4 py-1.5">Grace mode — heartbeat tertunda. Auto-recover saat sinkron berhasil.</div>
      @endif
    @endisset
  </header>

  {{-- Flash --}}
  @if(session('success'))
  <div data-flash-autohide class="mx-4 lg:mx-6 mt-4 flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl px-4 py-3 text-sm shadow-sm">
    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/></svg>
    {{ session('success') }}
    <button type="button" data-flash-close class="ml-auto text-emerald-600 hover:text-emerald-800 p-1" aria-label="Tutup notifikasi">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18"/></svg>
    </button>
  </div>
  @endif
  @if(session('error') || (isset($errors) && $errors->any()))
  <div class="mx-4 lg:mx-6 mt-4 flex items-start gap-3 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl px-4 py-3 text-sm shadow-sm">
    <svg class="w-4 h-4 text-rose-500 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd"/></svg>
    <div>
      @if(session('error'))<p>{{ session('error') }}</p>@endif
      @if(isset($errors)) @foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach @endif
    </div>
  </div>
  @endif

  {{-- Page content --}}
  <main class="flex-1 p-4 lg:p-6 lg:pt-5">
    @yield('content')
  </main>

  <footer class="border-t border-slate-200 bg-white px-6 py-3 text-[11px] text-slate-400 flex items-center justify-between">
    <span>{{ config('app.name') }} &copy; {{ date('Y') }}</span>
    <span>v{{ config('app.version', '1.0') }}</span>
  </footer>
</div>

<dialog class="panel-pwa-dialog" data-pwa-help aria-labelledby="panel-pwa-help-title">
  <div class="panel-pwa-dialog__head">
    <div>
      <p class="panel-pwa-dialog__eyebrow">Install aplikasi</p>
      <h2 id="panel-pwa-help-title">Tambah HotelHub ke layar utama</h2>
    </div>
    <button type="button" class="panel-pwa-dialog__close" data-pwa-help-close aria-label="Tutup panduan install">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
    </button>
  </div>
  <p>Aplikasi web ini dapat dibuka dari layar utama iPhone tanpa melalui tab browser.</p>
  <ol>
    <li>Ketuk tombol <strong>Bagikan</strong> di Safari.</li>
    <li>Pilih <strong>Tambahkan ke Layar Utama</strong>.</li>
    <li>Ketuk <strong>Tambah</strong> untuk menyimpan.</li>
  </ol>
  <div class="panel-pwa-dialog__action">
    <button type="button" data-pwa-help-close>Mengerti</button>
  </div>
</dialog>

<script nonce="{{ $cspNonce ?? '' }}">
(function () {
    var sidebar = document.getElementById('panelSidebar');
    var backdrop = document.getElementById('panelBackdrop');
    var toggles = Array.prototype.slice.call(document.querySelectorAll('[data-sidebar-toggle]'));

    function setSidebar(open) {
        if (!sidebar) return;
        sidebar.classList.toggle('is-open', open);
        if (backdrop) backdrop.classList.toggle('hidden', !open);
        if (backdrop) backdrop.classList.toggle('is-open', open);
        document.body.style.overflow = open ? 'hidden' : '';
        toggles.forEach(function (button) {
            button.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    toggles.forEach(function (button) {
        button.addEventListener('click', function () {
            setSidebar(!sidebar.classList.contains('is-open'));
        });
    });
    Array.prototype.slice.call(document.querySelectorAll('[data-sidebar-close]')).forEach(function (button) {
        button.addEventListener('click', function () { setSidebar(false); });
    });

    var pops = Array.prototype.slice.call(document.querySelectorAll('.panel-pop'));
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
            if (sidebar && sidebar.classList.contains('is-open')) setSidebar(false);
        }
    });
    window.addEventListener('resize', function () {
        if (window.innerWidth >= 1024 && sidebar && sidebar.classList.contains('is-open')) setSidebar(false);
    });

    Array.prototype.slice.call(document.querySelectorAll('[data-property-switch]')).forEach(function (select) {
        select.addEventListener('change', function () {
            var form = select.form;
            if (!form) return;
            form.action = (select.getAttribute('data-base-action') || '/panel/property-switch/') + select.value;
            form.submit();
        });
    });

    Array.prototype.slice.call(document.querySelectorAll('[data-flash-autohide]')).forEach(function (flash) {
        var remove = function () { if (flash.parentNode) flash.parentNode.removeChild(flash); };
        Array.prototype.slice.call(flash.querySelectorAll('[data-flash-close]')).forEach(function (button) {
            button.addEventListener('click', remove);
        });
        window.setTimeout(remove, 4500);
    });
})();

// Auto-logout on session expiry — intercept 419 before user sees it
let __csrfToken = null;
document.addEventListener('DOMContentLoaded', function() {
    var csrfMeta = document.querySelector('meta[name="csrf-token"]');
    if (csrfMeta) {
        __csrfToken = csrfMeta.content;
        setInterval(function() {
            var current = csrfMeta.getAttribute('content');
            if (current !== __csrfToken) {
                __csrfToken = current;
            }
        }, 30000);
    }

    var origOpen = XMLHttpRequest.prototype.open;
    XMLHttpRequest.prototype.open = function() {
        this.addEventListener('load', function() {
            if (this.status === 419) {
                window.location.href = '/login?expired=1';
            }
        });
        origOpen.apply(this, arguments);
    };
});
</script>
@stack('scripts')
</body>
</html>
