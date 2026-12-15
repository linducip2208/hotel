@extends('public.layout')

@push('styles')
<style>
    .home-wrap { width: 100%; max-width: 1320px; margin: 0 auto; padding: 0 20px; }
    @media (min-width: 1024px) { .home-wrap { padding: 0 40px; } }
    .accent-word { color: var(--accent); }
    .section-head { display: flex; flex-direction: column; gap: 22px; margin-bottom: 44px; }
    @media (min-width: 960px) {
        .section-head { flex-direction: row; align-items: flex-end; justify-content: space-between; gap: 48px; margin-bottom: 52px; }
        .section-head > div { max-width: 760px; }
    }
    .section-title {
        font-family: var(--font-display); font-weight: 600; color: var(--ink);
        font-size: clamp(2.1rem, 4.2vw, 3.35rem); line-height: 1.04; letter-spacing: -.05em; margin: 0;
        text-wrap: balance;
    }
    .section-sub { margin: 16px 0 0; font-size: 15px; line-height: 1.68; color: var(--muted); max-width: 540px; }
    .link-arrow {
        display: inline-flex; align-items: center; gap: 8px; flex-shrink: 0; padding-bottom: 5px;
        font-size: 13.5px; font-weight: 600; color: var(--ink); text-decoration: none;
        border-bottom: 1px solid rgba(19, 21, 18, .28); transition: color .2s ease, border-color .2s ease, gap .25s cubic-bezier(.32,.72,0,1);
    }
    .link-arrow:hover { color: var(--accent-dark); border-color: var(--accent); gap: 12px; }
    .link-arrow svg { transition: transform .25s cubic-bezier(.32,.72,0,1); }
    .link-arrow:hover svg { transform: translate(2px, -2px); }

    /* ── Hero ─────────────────────────────────────────────────────── */
    .hero { padding: calc(var(--header-h) + 40px) 0 42px; background: var(--bg); }
    .hero__grid { display: grid; gap: 36px; align-items: center; }
    @media (min-width: 1024px) { .hero__grid { grid-template-columns: minmax(0, .9fr) minmax(0, 1.1fr); gap: 56px; } }
    .hero__meta {
        display: flex; flex-wrap: wrap; align-items: center; gap: 8px 12px; margin-bottom: 24px;
        font-size: 11.5px; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; color: var(--muted);
    }
    .hero__meta-stars { display: inline-flex; align-items: center; gap: 3px; color: var(--accent); }
    .hero__meta-sep { width: 18px; height: 1px; background: var(--line); }
    .hero h1 {
        font-family: var(--font-display); font-weight: 600; color: var(--ink);
        font-size: clamp(3rem, 6.6vw, 5.35rem); line-height: .94; letter-spacing: -.06em;
        margin: 0 0 24px;
    }
    .hero__lead { margin: 0 0 30px; max-width: 470px; font-size: 16.5px; line-height: 1.65; color: #4c5148; }
    .hero__actions { display: flex; flex-wrap: wrap; align-items: center; gap: 14px 22px; }
    .hero__more { display: inline-flex; align-items: center; gap: 7px; font-size: 13.5px; font-weight: 600; color: var(--ink); text-decoration: none; padding-bottom: 3px; border-bottom: 1px solid rgba(19, 21, 18, .3); transition: color .2s ease, border-color .2s ease; }
    .hero__more:hover { color: var(--accent-dark); border-color: var(--accent); }
    .hero__media { min-width: 0; }
    .hero__photo { position: relative; margin: 0; overflow: hidden; border-radius: 14px; background: #dcdcd5; aspect-ratio: 4 / 3; }
    .hero__photo img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .hero__photo::after { content: ''; position: absolute; inset: auto 0 0 0; height: 34%; background: linear-gradient(0deg, rgba(19, 21, 18, .62), transparent); pointer-events: none; }
    .hero__caption {
        position: absolute; z-index: 1; left: 18px; right: 18px; bottom: 16px;
        display: flex; align-items: center; justify-content: space-between; gap: 16px;
        color: var(--bg); font-size: 11.5px; font-weight: 500; letter-spacing: .02em;
    }
    .hero__caption strong { font-weight: 600; }
    .hero__caption-index { display: inline-flex; align-items: center; gap: 8px; }
    .hero__caption-index::before { content: '01'; display: inline-grid; place-items: center; min-width: 26px; height: 20px; padding: 0 5px; border-radius: 4px; background: var(--accent); color: var(--ink); font-size: 10px; font-weight: 700; }
    @media (max-width: 1023px) { .hero__photo { aspect-ratio: 16 / 10; } }

    /* Booking bar */
    .booking-bar {
        display: grid; grid-template-columns: 1fr; margin-top: 38px; background: var(--paper);
        border: 1px solid var(--line); border-radius: 12px; overflow: hidden;
    }
    @media (min-width: 880px) { .booking-bar { grid-template-columns: 1.05fr 1.05fr .9fr auto; } }
    .booking-field { padding: 15px 20px; border-bottom: 1px solid var(--line-soft); }
    @media (min-width: 880px) {
        .booking-field { border-bottom: 0; border-right: 1px solid var(--line-soft); }
        .booking-field:nth-of-type(3) { border-right: 0; }
    }
    .booking-field label {
        display: flex; align-items: center; gap: 6px; margin-bottom: 5px;
        font-size: 10px; font-weight: 600; letter-spacing: .1em; text-transform: uppercase; color: var(--muted);
    }
    .booking-field label svg { color: var(--accent-dark); }
    .booking-field input, .booking-field select {
        width: 100%; border: 0; background: transparent; padding: 0; box-shadow: none !important;
        font-family: var(--font-sans); font-size: 15px; font-weight: 600; color: var(--ink); line-height: 1.4;
    }
    .booking-field input:focus, .booking-field select:focus { outline: none; }
    .booking-field input::-webkit-calendar-picker-indicator { opacity: .5; cursor: pointer; }
    .booking-submit {
        display: inline-flex; align-items: center; justify-content: center; gap: 12px;
        min-height: 58px; margin: 6px; padding: 0 8px 0 22px; border: 0; border-radius: 8px;
        background: var(--ink); color: var(--bg); font-family: var(--font-sans); font-size: 13.5px; font-weight: 600;
        cursor: pointer; white-space: nowrap; transition: background-color .22s cubic-bezier(.32,.72,0,1), color .22s ease;
    }
    .booking-submit:hover { background: var(--ink-2); color: #fff; }
    .booking-submit:hover .booking-submit__icon { transform: translate(2px, -2px); }
    .booking-submit__icon {
        width: 30px; height: 30px; display: grid; place-items: center; border-radius: 5px; flex-shrink: 0;
        background: var(--accent); color: var(--ink); transition: transform .25s cubic-bezier(.32,.72,0,1);
    }
    @media (max-width: 879px) { .booking-submit { margin: 8px; min-height: 52px; } .booking-field:last-of-type { border-bottom: 0; } }
    .booking-meta { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 8px 24px; margin-top: 14px; padding: 0 2px; font-size: 12px; color: var(--muted); }
    .booking-meta strong { color: var(--ink); font-weight: 600; }

    /* ── Intro / stats ────────────────────────────────────────────── */
    .intro { background: var(--bg); padding: 68px 0 92px; }
    .intro__grid { display: grid; gap: 40px; align-items: start; }
    @media (min-width: 980px) { .intro__grid { grid-template-columns: minmax(0, .92fr) minmax(0, 1.08fr); gap: 88px; } }
    .intro__copy .section-title { font-size: clamp(2rem, 3.6vw, 2.95rem); }
    .intro__copy .section-sub { max-width: 430px; }
    .stats { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0 40px; }
    .stat { padding: 22px 0 24px; border-top: 1px solid var(--ink); }
    .stat__value { display: flex; align-items: baseline; gap: 5px; font-family: var(--font-display); font-size: clamp(2.6rem, 4.6vw, 3.6rem); font-weight: 500; line-height: .95; letter-spacing: -.055em; color: var(--ink); }
    .stat__value small { font-family: var(--font-sans); font-size: 12px; font-weight: 500; letter-spacing: 0; color: var(--muted); }
    .stat:nth-child(2) .stat__value small { color: var(--accent-dark); }
    .stat__label { margin-top: 10px; font-size: 12.5px; color: var(--muted); }

    /* ── Rooms ────────────────────────────────────────────────────── */
    .rooms { background: var(--paper); padding: 84px 0 96px; }
    .rooms__layout { display: grid; gap: 32px; }
    @media (min-width: 1020px) { .rooms__layout { grid-template-columns: minmax(0, 1.16fr) minmax(0, .84fr); gap: 44px; align-items: stretch; } }
    .feature-room { display: flex; flex-direction: column; text-decoration: none; color: inherit; min-width: 0; }
    .feature-room__media { position: relative; margin: 0; overflow: hidden; border-radius: 14px; aspect-ratio: 16 / 10; background: #deded7; }
    .feature-room__media img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform .8s cubic-bezier(.32,.72,0,1); }
    .feature-room:hover .feature-room__media img { transform: scale(1.035); }
    .photo-tag { position: absolute; top: 14px; left: 14px; z-index: 1; display: inline-flex; align-items: center; gap: 7px; padding: 5px 9px; border-radius: 5px; background: var(--paper); color: var(--ink); font-size: 10px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
    .photo-tag i { width: 5px; height: 5px; border-radius: 99px; background: var(--accent); }
    .feature-room__body { display: flex; flex-direction: column; gap: 20px; padding-top: 22px; }
    @media (min-width: 720px) { .feature-room__body { flex-direction: row; justify-content: space-between; align-items: flex-start; gap: 32px; } }
    .feature-room__main { max-width: 480px; }
    .feature-room__main h3 { margin: 0 0 8px; font-family: var(--font-display); font-size: 30px; font-weight: 600; letter-spacing: -.04em; line-height: 1.08; color: var(--ink); }
    .feature-room__main p { margin: 0 0 14px; font-size: 13.5px; line-height: 1.65; color: var(--muted); }
    .spec-row { display: flex; flex-wrap: wrap; align-items: center; gap: 6px 14px; font-size: 11.5px; color: var(--muted); }
    .spec-row span { display: inline-flex; align-items: center; gap: 5px; }
    .spec-row span + span::before { content: ''; width: 3px; height: 3px; border-radius: 99px; background: var(--line); margin-right: 8px; }
    .feature-room__side { display: flex; flex-wrap: wrap; align-items: center; gap: 12px; flex-shrink: 0; }
    .price-block { margin-right: 4px; }
    .price-block span { display: block; font-size: 10px; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; color: var(--muted-2); margin-bottom: 3px; }
    .price-block strong { font-family: var(--font-display); font-size: 22px; font-weight: 600; letter-spacing: -.04em; color: var(--ink); white-space: nowrap; }
    .price-block small { font-family: var(--font-sans); font-size: 11px; font-weight: 400; color: var(--muted); letter-spacing: 0; }
    .round-arrow { width: 42px; height: 42px; display: grid; place-items: center; border-radius: 8px; border: 1px solid rgba(19, 21, 18, .22); color: var(--ink); transition: background-color .22s ease, color .22s ease, border-color .22s ease, transform .25s cubic-bezier(.32,.72,0,1); }
    .feature-room:hover .round-arrow, .side-room:hover .round-arrow { background: var(--ink); border-color: var(--ink); color: var(--bg); transform: translate(2px, -2px); }
    .side-rooms { display: flex; flex-direction: column; min-width: 0; }
    .side-room { display: grid; grid-template-columns: 180px minmax(0, 1fr); gap: 20px; align-items: center; padding: 22px 0; text-decoration: none; color: inherit; border-top: 1px solid var(--line); flex: 1; }
    .side-room:first-child { border-top: 0; padding-top: 0; }
    .side-room:last-child { padding-bottom: 0; }
    @media (min-width: 1020px) { .side-room:first-child { border-top: 1px solid var(--line); padding-top: 22px; } }
    .side-room__media { margin: 0; overflow: hidden; border-radius: 10px; aspect-ratio: 4 / 3; background: #deded7; }
    .side-room__media img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform .7s cubic-bezier(.32,.72,0,1); }
    .side-room:hover .side-room__media img { transform: scale(1.04); }
    .side-room__top { display: flex; align-items: center; gap: 8px; margin-bottom: 7px; font-size: 10.5px; font-weight: 600; letter-spacing: .06em; color: var(--muted-2); text-transform: uppercase; }
    .side-room__top b { color: var(--accent-dark); font-weight: 700; }
    .side-room h3 { margin: 0 0 5px; font-family: var(--font-display); font-size: 22px; font-weight: 600; letter-spacing: -.035em; line-height: 1.12; color: var(--ink); }
    .side-room__meta { margin: 0 0 12px; font-size: 12px; color: var(--muted); }
    .side-room__foot { display: flex; align-items: center; justify-content: space-between; gap: 10px; font-family: var(--font-display); font-size: 16px; font-weight: 600; letter-spacing: -.02em; color: var(--ink); }
    .side-room__foot small { font-family: var(--font-sans); font-size: 10.5px; font-weight: 400; color: var(--muted); letter-spacing: 0; }
    .side-room__foot .round-arrow { width: 34px; height: 34px; }
    @media (max-width: 560px) {
        .side-room { grid-template-columns: 116px minmax(0, 1fr); gap: 14px; }
        .side-room h3 { font-size: 19px; }
    }
    .home-empty { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 10px; padding: 52px 24px; border: 1px dashed var(--line); border-radius: 14px; background: var(--paper); text-align: center; color: var(--muted); }
    .home-empty h3 { font-family: var(--font-display); font-size: 20px; font-weight: 600; color: var(--ink); margin: 0; letter-spacing: -.02em; }
    .home-empty p { margin: 0; font-size: 13px; max-width: 420px; line-height: 1.6; }
    .home-empty a { margin-top: 8px; }

    /* ── Directory ────────────────────────────────────────────────── */
    .directory { background: var(--bg); padding: 84px 0 92px; }
    .directory__toolbar { display: flex; flex-direction: column; gap: 12px; margin-bottom: 30px; }
    @media (min-width: 760px) { .directory__toolbar { flex-direction: row; align-items: flex-end; justify-content: space-between; gap: 24px; } }
    .dir-tabs { display: flex; gap: 4px 22px; overflow-x: auto; border-bottom: 1px solid var(--line); scrollbar-width: none; }
    .dir-tabs::-webkit-scrollbar { display: none; }
    .dir-tab {
        flex-shrink: 0; display: inline-flex; align-items: baseline; gap: 5px; padding: 0 0 12px; margin-bottom: -1px;
        border: 0; border-bottom: 2px solid transparent; background: transparent; cursor: pointer;
        font-family: var(--font-sans); font-size: 13px; font-weight: 500; color: var(--muted);
        transition: color .18s ease, border-color .18s ease; white-space: nowrap;
    }
    .dir-tab small { font-size: 10px; font-weight: 500; color: var(--muted-2); }
    .dir-tab:hover { color: var(--ink); }
    .dir-tab.is-active { color: var(--ink); font-weight: 600; border-bottom-color: var(--accent); }
    .dir-tab.is-active small { color: var(--accent-dark); }
    .dir-status { flex-shrink: 0; padding-bottom: 12px; font-size: 11.5px; color: var(--muted); }
    .directory-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 28px 14px; }
    @media (min-width: 640px) { .directory-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 30px 18px; } }
    @media (min-width: 1100px) { .directory-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 34px 22px; } }
    .room-tile { display: block; text-decoration: none; color: inherit; min-width: 0; }
    .room-tile__media { position: relative; margin: 0; overflow: hidden; border-radius: 10px; aspect-ratio: 4 / 3; background: #deded7; }
    .room-tile__media img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform .7s cubic-bezier(.32,.72,0,1); }
    .room-tile:hover .room-tile__media img { transform: scale(1.045); }
    .room-tile__num { position: absolute; top: 10px; left: 10px; z-index: 1; padding: 4px 7px; border-radius: 4px; background: var(--paper); color: var(--ink); font-size: 10px; font-weight: 700; letter-spacing: .04em; }
    .room-tile__body { padding-top: 11px; }
    .room-tile__top { display: flex; align-items: baseline; justify-content: space-between; gap: 8px; }
    .room-tile__type { font-family: var(--font-display); font-size: 17px; font-weight: 600; letter-spacing: -.03em; line-height: 1.2; color: var(--ink); }
    .room-tile__floor { flex-shrink: 0; font-size: 10.5px; color: var(--muted-2); }
    .room-tile__bottom { display: flex; align-items: baseline; justify-content: space-between; gap: 8px; margin-top: 5px; }
    .room-tile__meta { font-size: 11.5px; color: var(--muted); }
    .room-tile__price { font-size: 12.5px; font-weight: 600; color: var(--ink); white-space: nowrap; font-variant-numeric: tabular-nums; }
    .room-tile__price small { font-size: 10px; font-weight: 400; color: var(--muted); }
    .room-tile:hover .room-tile__type { color: var(--accent-dark); }
    @media (max-width: 520px) {
        .room-tile__price small { display: none; }
        .room-tile__meta { font-size: 10.5px; }
    }
    .dir-foot { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 18px; margin-top: 40px; padding-top: 24px; border-top: 1px solid var(--line); }
    .dir-toggle { padding: 0 0 4px; border: 0; border-bottom: 1px solid rgba(19, 21, 18, .3); background: transparent; cursor: pointer; font-family: var(--font-sans); font-size: 13px; font-weight: 600; color: var(--ink); transition: color .2s ease, border-color .2s ease; }
    .dir-toggle:hover { color: var(--accent-dark); border-color: var(--accent); }

    /* ── Facilities (ink block) ───────────────────────────────────── */
    .facilities { background: var(--ink); color: var(--bg); padding: 88px 0; }
    @media (min-width: 1024px) { .facilities { padding: 108px 0; } }
    .facilities__grid { display: grid; gap: 48px; }
    @media (min-width: 1000px) { .facilities__grid { grid-template-columns: minmax(0, .86fr) minmax(0, 1.14fr); gap: 76px; align-items: start; } }
    .facilities__left .section-title { color: var(--bg); }
    .facilities__left .section-title .accent-word { color: #f38d77; }
    .facilities__left .section-sub { color: rgba(243, 243, 239, .6); max-width: 430px; }
    .facilities__photo { margin: 32px 0 0; overflow: hidden; border-radius: 14px; background: #24271f; }
    .facilities__photo img { width: 100%; aspect-ratio: 16 / 10; object-fit: cover; display: block; }
    .facilities__photo figcaption { padding: 12px 2px 0; font-size: 11.5px; color: rgba(243, 243, 239, .42); }
    .amenities { display: grid; grid-template-columns: 1fr; gap: 0 44px; }
    @media (min-width: 620px) { .amenities { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    .amenity { padding: 24px 0 26px; border-top: 1px solid rgba(243, 243, 239, .16); }
    .amenity__top { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 18px; }
    .amenity__num { font-size: 11px; font-weight: 600; letter-spacing: .06em; color: #f38d77; }
    .amenity__icon { color: rgba(243, 243, 239, .64); display: grid; place-items: center; }
    .amenity h3 { margin: 0 0 7px; font-family: var(--font-display); font-size: 21px; font-weight: 500; letter-spacing: -.03em; line-height: 1.15; color: var(--bg); }
    .amenity p { margin: 0; font-size: 13px; line-height: 1.65; color: rgba(243, 243, 239, .54); }

    /* ── Platform ─────────────────────────────────────────────────── */
    .platform { background: var(--paper); padding: 84px 0 92px; }
    .platform__grid { display: grid; gap: 40px; align-items: start; }
    @media (min-width: 1000px) { .platform__grid { grid-template-columns: minmax(0, .82fr) minmax(0, 1.18fr); gap: 80px; } }
    .platform__intro { position: relative; }
    @media (min-width: 1000px) { .platform__intro { position: sticky; top: 106px; } }
    .platform__intro .link-arrow { margin-top: 26px; }
    .compare-list--before { padding-bottom: 28px; border-bottom: 1px solid var(--line); }
    .compare-list__head { margin-bottom: 18px; }
    .compare-list__tag { display: inline-block; margin-bottom: 8px; font-size: 10.5px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: var(--muted-2); }
    .compare-list__tag--accent { color: #f38d77; }
    .compare-list__head h3 { margin: 0; font-family: var(--font-display); font-size: 25px; font-weight: 600; letter-spacing: -.035em; line-height: 1.15; color: var(--ink); }
    .compare-list ul { list-style: none; margin: 0; padding: 0; }
    .compare-list li { display: flex; align-items: flex-start; gap: 12px; padding: 11px 0; border-top: 1px solid var(--line-soft); font-size: 13.5px; line-height: 1.55; color: var(--muted); }
    .compare-list li:first-child { border-top: 0; }
    .compare-list li strong { color: var(--ink); font-weight: 600; }
    .compare-list__mark { flex-shrink: 0; width: 16px; height: 16px; margin-top: 2px; display: grid; place-items: center; color: var(--muted-2); }
    .compare-list--after { margin-top: 30px; padding: 30px; border-radius: 14px; background: var(--ink); color: var(--bg); }
    .compare-list--after .compare-list__head h3 { color: var(--bg); }
    .compare-list--after li { border-color: rgba(243, 243, 239, .12); color: rgba(243, 243, 239, .62); }
    .compare-list--after li strong { color: var(--bg); }
    .compare-list--after .compare-list__mark { color: #f38d77; }
    .compare-list__foot { display: flex; flex-wrap: wrap; gap: 20px; margin-top: 20px; padding-top: 18px; border-top: 1px solid rgba(243, 243, 239, .14); }
    .link-light { display: inline-flex; align-items: center; gap: 7px; font-size: 13px; font-weight: 600; color: var(--bg); text-decoration: none; transition: color .2s ease, gap .25s cubic-bezier(.32,.72,0,1); }
    .link-light:hover { color: #f38d77; gap: 11px; }

    /* ── Use cases ────────────────────────────────────────────────── */
    .usecases { background: var(--bg); padding: 84px 0 88px; }
    .usecase-grid { display: grid; grid-template-columns: 1fr; gap: 0 48px; }
    @media (min-width: 700px) { .usecase-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    .usecase { padding: 22px 0 30px; border-top: 1px solid var(--ink); }
    .usecase__top { display: flex; align-items: center; justify-content: space-between; margin-bottom: 22px; }
    .usecase__num { font-size: 11px; font-weight: 600; letter-spacing: .06em; color: var(--accent-dark); }
    .usecase__icon { color: var(--ink); opacity: .75; display: grid; place-items: center; }
    .usecase h3 { margin: 0 0 8px; font-family: var(--font-display); font-size: 23px; font-weight: 600; letter-spacing: -.035em; line-height: 1.15; color: var(--ink); }
    .usecase p { margin: 0; max-width: 430px; font-size: 13.5px; line-height: 1.65; color: var(--muted); }

    /* ── Comparison ───────────────────────────────────────────────── */
    .comparison { background: var(--paper); padding: 84px 0 88px; }
    .comparison__head { max-width: 720px; margin-bottom: 40px; }
    .comparison__scroll { overflow-x: auto; -webkit-overflow-scrolling: touch; }
    .comparison table { width: 100%; min-width: 820px; border-collapse: collapse; font-size: 13px; }
    .comparison thead th { padding: 14px 16px; text-align: center; font-size: 10.5px; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; color: var(--muted); border-top: 1px solid var(--ink); border-bottom: 1px solid var(--line); white-space: nowrap; }
    .comparison thead th:first-child { text-align: left; padding-left: 0; width: 36%; color: var(--muted-2); }
    .comparison thead th.is-own { color: var(--ink); font-weight: 700; box-shadow: inset 0 2px 0 var(--accent); }
    .comparison tbody td { padding: 13px 16px; text-align: center; border-bottom: 1px solid var(--line-soft); }
    .comparison tbody td:first-child { text-align: left; padding-left: 0; font-weight: 500; color: #363b33; }
    .comparison tbody td.is-own { background: rgba(249, 231, 225, .65); }
    .comparison tbody tr:last-child td { border-bottom: 1px solid var(--line); }
    .comparison tbody tr:hover td { background: rgba(243, 243, 239, .7); }
    .comparison tbody tr:hover td.is-own { background: var(--accent-soft); }
    .comparison .mark { display: inline-grid; place-items: center; width: 20px; height: 20px; }
    .comparison .mark--yes { color: var(--ink); }
    .comparison .mark--own { color: var(--accent-dark); }
    .comparison .mark--no { color: #c5c5bc; }
    .comparison tfoot td { padding: 15px 16px; text-align: center; border-bottom: 1px solid var(--ink); font-family: var(--font-display); font-size: 17px; font-weight: 600; letter-spacing: -.02em; color: var(--ink); }
    .comparison tfoot td:first-child { text-align: left; padding-left: 0; font-family: var(--font-sans); font-size: 10.5px; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; color: var(--muted); }
    .comparison tfoot td.is-own { background: var(--accent-soft); color: var(--accent-dark); }
    .comparison__note { margin: 22px 0 0; text-align: left; }

    /* ── Pricing ──────────────────────────────────────────────────── */
    .pricing { background: var(--bg); padding: 84px 0 92px; }
    .price-table { display: grid; grid-template-columns: 1fr; border: 1px solid var(--line); border-radius: 14px; overflow: hidden; background: var(--paper); }
    @media (min-width: 920px) { .price-table { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
    .price-col { display: flex; flex-direction: column; padding: 30px 26px 28px; border-bottom: 1px solid var(--line); }
    .price-col:last-child { border-bottom: 0; }
    @media (min-width: 920px) {
        .price-col { border-bottom: 0; border-right: 1px solid var(--line); padding: 34px 30px 30px; }
        .price-col:last-child { border-right: 0; }
    }
    .price-col--featured { background: var(--ink); color: var(--bg); }
    .price-flag { display: inline-flex; align-items: center; gap: 7px; margin-bottom: 14px; font-size: 10.5px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: #f38d77; }
    .price-flag::before { content: ''; width: 14px; height: 2px; background: #f38d77; }
    .price-plan { font-family: var(--font-display); font-size: 22px; font-weight: 600; letter-spacing: -.03em; line-height: 1.1; color: var(--ink); }
    .price-col--featured .price-plan { color: var(--bg); }
    .price-desc { margin: 7px 0 0; font-size: 12.5px; line-height: 1.55; color: var(--muted); }
    .price-col--featured .price-desc { color: rgba(243, 243, 239, .58); }
    .price-amount { margin: 24px 0 22px; padding-bottom: 22px; border-bottom: 1px solid var(--line-soft); font-family: var(--font-display); font-size: clamp(2.3rem, 3.5vw, 2.9rem); font-weight: 500; line-height: 1; letter-spacing: -.055em; color: var(--ink); white-space: nowrap; }
    .price-amount small { font-family: var(--font-sans); font-size: 11.5px; font-weight: 400; letter-spacing: 0; color: var(--muted); margin-left: 4px; }
    .price-col--featured .price-amount { border-color: rgba(243, 243, 239, .13); color: var(--bg); }
    .price-col--featured .price-amount small { color: rgba(243, 243, 239, .5); }
    .price-features { list-style: none; margin: 0 0 28px; padding: 0; display: grid; gap: 11px; flex: 1; align-content: start; }
    .price-features li { display: flex; align-items: flex-start; gap: 9px; font-size: 13px; line-height: 1.5; color: #4a4f46; }
    .price-features svg { flex-shrink: 0; margin-top: 2px; color: var(--accent-dark); }
    .price-col--featured .price-features li { color: rgba(243, 243, 239, .78); }
    .price-col--featured .price-features svg { color: #f38d77; }
    .price-col .btn-primary, .price-col .btn-ghost, .price-col .btn-light { width: 100%; min-height: 46px; padding: 0 16px; }
    .price-col .btn-ghost { border-color: rgba(19, 21, 18, .24); }
    .price-col--featured .btn-light { background: var(--accent); color: var(--ink); }
    .price-col--featured .btn-light:hover { background: #f16a4f; color: var(--ink); }

    /* ── Testimonials ─────────────────────────────────────────────── */
    .testimonials { background: var(--paper); padding: 84px 0 92px; }
    .testimonials__grid { display: grid; gap: 40px; }
    @media (min-width: 1000px) { .testimonials__grid { grid-template-columns: minmax(0, .78fr) minmax(0, 1.22fr); gap: 84px; align-items: start; } }
    .rating-block { display: flex; align-items: center; gap: 16px; margin-top: 32px; }
    .rating-block strong { font-family: var(--font-display); font-size: 68px; font-weight: 500; line-height: .85; letter-spacing: -.065em; color: var(--ink); }
    .rating-block__meta { display: grid; gap: 5px; }
    .rating-stars { display: inline-flex; gap: 2px; color: var(--accent); }
    .rating-block__meta span:last-child { font-size: 12px; color: var(--muted); }
    .rating-note { margin: 18px 0 0; font-size: 12.5px; color: var(--muted); }
    .quote-feature { margin: 0; padding-top: 22px; border-top: 1px solid var(--ink); }
    .quote-feature blockquote { margin: 16px 0 24px; font-family: var(--font-display); font-size: clamp(1.45rem, 2.4vw, 2rem); font-weight: 500; line-height: 1.3; letter-spacing: -.03em; color: var(--ink); }
    .quote-person { display: flex; align-items: center; gap: 10px; }
    .quote-avatar { width: 34px; height: 34px; border-radius: 999px; display: grid; place-items: center; background: var(--ink); color: var(--bg); font-family: var(--font-display); font-size: 12px; font-weight: 600; flex-shrink: 0; }
    .quote-person div strong { display: block; font-size: 12.5px; font-weight: 600; color: var(--ink); line-height: 1.3; }
    .quote-person div span { display: block; margin-top: 2px; font-size: 10.5px; font-weight: 500; letter-spacing: .06em; text-transform: uppercase; color: var(--muted-2); }
    .quote-pair { display: grid; grid-template-columns: 1fr; gap: 24px 36px; margin-top: 32px; padding-top: 26px; border-top: 1px solid var(--line); }
    @media (min-width: 680px) { .quote-pair { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    .quote-small { margin: 0; }
    .quote-small blockquote { margin: 11px 0 16px; font-size: 14px; line-height: 1.65; color: #454a42; }
    .quote-small .quote-avatar { width: 28px; height: 28px; background: var(--accent-soft); color: var(--accent-dark); font-size: 11px; }

    /* ── Demo accounts ────────────────────────────────────────────── */
    .demo { background: var(--bg); padding: 84px 0 92px; }
    .demo__grid { display: grid; gap: 40px; align-items: start; }
    @media (min-width: 980px) { .demo__grid { grid-template-columns: minmax(0, .78fr) minmax(0, 1.22fr); gap: 80px; } }
    .demo__intro .btn-primary { margin-top: 26px; }
    .demo__note { margin: 14px 0 0; font-size: 12px; color: var(--muted); }
    .demo__panel { background: var(--paper); border: 1px solid var(--line); border-radius: 14px; overflow: hidden; }
    .demo-row { display: grid; grid-template-columns: 1fr auto; gap: 6px 12px; padding: 15px 18px; border-bottom: 1px solid var(--line-soft); align-items: center; }
    @media (min-width: 700px) { .demo-row { grid-template-columns: 118px minmax(0, 1fr) auto; gap: 8px 16px; padding: 15px 20px; } }
    .demo-row:last-child { border-bottom: 0; }
    .demo-row__role { display: flex; align-items: center; gap: 8px; font-size: 12.5px; font-weight: 600; color: var(--ink); }
    .demo-row__role::before { content: ''; width: 5px; height: 5px; border-radius: 99px; background: var(--accent); flex-shrink: 0; }
    .demo-row__value { grid-column: 1 / -1; grid-row: 2; font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: 11px; color: var(--muted); overflow-wrap: anywhere; }
    @media (min-width: 700px) { .demo-row__value { grid-column: 2; grid-row: 1; } }
    .demo-row__copy { justify-self: end; grid-column: 2; grid-row: 1; padding: 3px 0; border: 0; background: transparent; cursor: pointer; font-family: var(--font-sans); font-size: 11.5px; font-weight: 600; color: var(--accent-dark); text-decoration: underline; text-underline-offset: 3px; transition: color .18s ease; }
    @media (min-width: 700px) { .demo-row__copy { grid-column: 3; } }
    .demo-row__copy:hover { color: var(--ink); }
    .demo-row__desc { grid-column: 1 / -1; font-size: 11.5px; line-height: 1.55; color: var(--muted-2); }
    @media (min-width: 700px) { .demo-row__desc { grid-column: 2 / -1; } }

    /* ── CTA (accent block) ───────────────────────────────────────── */
    .cta { background: var(--accent); color: var(--ink); padding: 72px 0 68px; }
    @media (min-width: 1024px) { .cta { padding: 88px 0 80px; } }
    .cta__grid { display: grid; gap: 30px; align-items: end; }
    @media (min-width: 960px) { .cta__grid { grid-template-columns: minmax(0, 1.2fr) minmax(0, .8fr); gap: 56px; } }
    .cta h2 { margin: 0; font-family: var(--font-display); font-weight: 600; font-size: clamp(2.5rem, 5.2vw, 4.4rem); line-height: .98; letter-spacing: -.055em; color: var(--ink); }
    .cta h2 span { display: block; color: var(--ink); font-weight: 500; }
    .cta__side p { margin: 0 0 22px; max-width: 360px; font-size: 14.5px; line-height: 1.65; color: rgba(19, 21, 18, .88); }
    .cta__actions { display: flex; flex-wrap: wrap; gap: 10px; }
    .cta-btn { display: inline-flex; align-items: center; justify-content: center; gap: 10px; min-height: 48px; padding: 0 8px 0 20px; border-radius: 8px; font-size: 13.5px; font-weight: 600; text-decoration: none; border: 1px solid transparent; transition: background-color .22s cubic-bezier(.32,.72,0,1), border-color .2s ease, color .2s ease; }
    .cta-btn--ink { background: var(--ink); color: var(--bg); }
    .cta-btn--ink:hover { background: var(--ink-2); color: #fff; }
    .cta-btn--ink .btn-icon { background: rgba(243, 243, 239, .15); color: var(--bg); }
    .cta-btn--ink:hover .btn-icon { transform: translate(2px, -2px); }
    .cta-btn--outline { padding: 0 20px; border-color: rgba(19, 21, 18, .45); color: var(--ink); }
    .cta-btn--outline:hover { background: rgba(19, 21, 18, .1); border-color: var(--ink); }
    .cta__meta { grid-column: 1 / -1; display: flex; flex-wrap: wrap; justify-content: space-between; gap: 8px 24px; margin-top: 6px; padding-top: 18px; border-top: 1px solid rgba(19, 21, 18, .28); font-size: 12px; font-weight: 500; color: rgba(19, 21, 18, .86); }
    .cta__meta strong { font-weight: 700; color: var(--ink); }

    @media (max-width: 560px) {
        .hero__meta-sep { display: none; }
    }
    @media (max-width: 639px) {
        .hero { padding-top: calc(var(--header-h) + 28px); }
        .hero__lead { font-size: 15.5px; }
        .intro, .rooms, .directory, .facilities, .platform, .usecases, .comparison, .pricing, .testimonials, .demo { padding-top: 64px; padding-bottom: 68px; }
        .cta { padding: 60px 0 56px; }
    }
</style>
@endpush

@php
    $property = $property ?? (app()->bound('current_property') ? app('current_property') : null);

    $roomTypes = \App\Models\RoomType::where('is_active', true)
        ->when($property, fn ($q) => $q->where('property_id', $property->id))
        ->orderBy('display_order')
        ->orderBy('base_rate')
        ->take(3)
        ->get();

    $allRoomTypes = \App\Models\RoomType::where('is_active', true)
        ->when($property, fn ($q) => $q->where('property_id', $property->id))
        ->orderBy('display_order')
        ->orderBy('base_rate')
        ->get();

    $allRooms = \App\Models\Room::where('is_active', true)
        ->when($property, fn ($q) => $q->where('property_id', $property->id))
        ->with('roomType')
        ->orderBy('floor')
        ->orderBy('number')
        ->get();

    $totalRooms = $allRooms->count() ?: ($property?->total_rooms ?? 0);
    $minRate = (int) ($roomTypes->min('base_rate') ?? 0);
    $stars = (int) ($property?->star_rating ?? 0);
    $displayName = $property?->name ?? config('app.name');
    $nameParts = preg_split('/\s+/', trim($displayName));
    $lastWord = count($nameParts) > 1 ? array_pop($nameParts) : '';
    $firstWords = count($nameParts) > 1 ? implode(' ', $nameParts) : $displayName;

    $heroSlogans = [
        'Pengalaman menginap yang tak terlupakan',
        'Kenyamanan dengan sentuhan personal',
        'Tempat sempurna untuk istirahat sejenak',
    ];
    $slogan = $heroSlogans[date('z') % count($heroSlogans)];

    $localRoomPools = [
        'SUP' => ['/images/hotel/superior-1.jpg', '/images/hotel/superior-2.jpg', '/images/hotel/superior-3.jpg', '/images/hotel/superior-4.jpg'],
        'DLX' => ['/images/hotel/deluxe-1.jpg', '/images/hotel/deluxe-2.jpg', '/images/hotel/deluxe-3.jpg', '/images/hotel/deluxe-4.jpg'],
        'STE' => ['/images/hotel/suite-1.jpg', '/images/hotel/suite-2.jpg', '/images/hotel/suite-3.jpg', '/images/hotel/suite-4.jpg'],
    ];

    $heroPhoto = is_file(public_path('images/hotel/hero.jpg')) ? '/images/hotel/hero.jpg' : '/images/hotel/deluxe-1.jpg';
    $poolPhoto = is_file(public_path('images/hotel/pool.jpg')) ? '/images/hotel/pool.jpg' : '/images/hotel/hero.jpg';

    $resolveTypeImage = function ($roomType, int $index = 0) use ($localRoomPools) {
        $code = strtoupper((string) ($roomType->code ?? ''));
        $photos = $roomType->photos ?? [];
        if (is_string($photos)) {
            $decoded = json_decode($photos, true);
            $photos = is_array($decoded) ? $decoded : [];
        }
        if (is_array($photos) && count($photos) > 0) {
            $candidate = $photos[$index % count($photos)] ?? null;
            if ($candidate && is_file(public_path(ltrim($candidate, '/')))) {
                return $candidate;
            }
        }
        if (isset($localRoomPools[$code])) {
            $pool = $localRoomPools[$code];
            return $pool[$index % count($pool)];
        }
        return '/images/hotel/hero.jpg';
    };

    $resolveRoomImage = function ($room) use ($resolveTypeImage) {
        $candidate = \App\Support\RoomPhotos::forRoom($room);
        if ($candidate && is_file(public_path(ltrim($candidate, '/')))) {
            return $candidate;
        }
        return $resolveTypeImage($room->roomType, (int) $room->id);
    };

    $featuredRoom = $roomTypes->firstWhere('code', 'DLX') ?? $roomTypes->first();
    $sideRooms = $featuredRoom ? $roomTypes->filter(fn ($rt) => $rt->id !== $featuredRoom->id)->values() : collect();

    $amenityLabels = [
        'wifi' => 'Wi-Fi', 'ac' => 'AC', 'tv' => 'Smart TV', 'minibar' => 'Minibar',
        'safe' => 'Brankas', 'balcony' => 'Balkon', 'living_room' => 'Ruang Tamu',
        'bathtub' => 'Bathtub', 'breakfast' => 'Sarapan', 'parking' => 'Parkir',
    ];

    $features = [
        ['icon' => 'M5.636 5.636a9 9 0 0112.728 0M8.464 8.464a5 5 0 017.072 0M12 12.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z', 'title' => 'Wi-Fi Cepat', 'desc' => 'Internet fiber 100 Mbps di seluruh area hotel, gratis untuk semua tamu.'],
        ['icon' => 'M12 8v8m-4-4h8M3 12a9 9 0 1118 0 9 9 0 01-18 0z', 'title' => 'AC Modern', 'desc' => 'Pendingin ruangan inverter di setiap kamar untuk kenyamanan optimal.'],
        ['icon' => 'M19 13l-2 8h-10L5 13M3 13h18M3 13a4 4 0 014-4h10a4 4 0 014 4M9 9V5a3 3 0 016 0v4', 'title' => 'Sarapan Lokal', 'desc' => 'Sarapan tradisional Indonesia dengan menu yang berganti setiap hari.'],
        ['icon' => 'M9 8h6a3 3 0 010 6H9V8zm0 0v12M5 4h14a2 2 0 012 2v14H3V6a2 2 0 012-2z', 'title' => 'Parkir Gratis', 'desc' => 'Area parkir luas dan aman dengan CCTV 24 jam, tanpa biaya tambahan.'],
        ['icon' => 'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z', 'title' => 'Layanan 24/7', 'desc' => 'Resepsionis dan room service siap melayani sepanjang hari.'],
        ['icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6', 'title' => 'Lokasi Strategis', 'desc' => 'Dekat pusat kota, akses mudah ke wisata kuliner dan transportasi.'],
    ];

    $useCases = [
        ['title' => 'Hotel Butik', 'desc' => '5–30 kamar. Pemilik butuh laporan simpel, okupansi real-time, dan booking engine langsung.', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>'],
        ['title' => 'Villa & Guesthouse', 'desc' => '1–10 unit. Butuh channel manager, booking engine, dan integrasi OTA.', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><path stroke-linecap="round" stroke-linejoin="round" d="M9 22V12h6v10"/>'],
        ['title' => 'Hotel Bintang 2–3', 'desc' => '30–100 kamar. Butuh POS, accounting, HR lengkap, dan manajemen multi-departemen.', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M19 21v-2a4 4 0 00-4-4H9a4 4 0 00-4 4v2"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0l-4-4m4 4l4-4"/>'],
        ['title' => 'Serviced Apartment', 'desc' => 'Long-stay. Butuh folio tamu, deposit management, AR/AP, dan recurring billing.', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>'],
    ];

    $comparisonRows = [
        ['PMS Lengkap (FO + HK + Night Audit)', false, false, false],
        ['Channel Manager (Booking.com, Agoda, Traveloka)', false, false, false],
        ['Accounting GL/AR/AP + Trial Balance', false, false, false],
        ['Restaurant POS + Kitchen Display', false, true, false],
        ['PB1 + PPN + e-Faktur Coretax', false, false, false],
        ['Lapor WNA Imigrasi + KTP OCR', false, false, false],
        ['Revenue Management (Dynamic + AI)', false, false, false],
        ['AI Tools BYOK (Translate, Concierge)', false, false, false],
        ['HR + Payroll + BPJS/PPh21', false, false, false],
        ['White-Label + Standalone Install', true, true, false],
        ['Programmatic SEO Built-in', false, false, false],
        ['Mobile Responsive + PWA', true, false, true],
    ];
    $qloScore = count(array_filter(array_column($comparisonRows, 1)));
    $hdruidScore = count(array_filter(array_column($comparisonRows, 2)));
    $fewohScore = count(array_filter(array_column($comparisonRows, 3)));

    $fallbackReviews = [
        ['name' => 'Maria K.', 'role' => 'Family Trip', 'text' => 'Pelayanannya luar biasa! Staf sangat ramah dan kamar bersih. Anak-anak juga senang dengan sarapannya.', 'rating' => 5],
        ['name' => 'Andi S.', 'role' => 'Business', 'text' => 'Lokasi strategis untuk meeting. Wi-Fi cepat dan kamar tenang — produktivitas saya meningkat selama menginap di sini.', 'rating' => 5],
        ['name' => 'Linda W.', 'role' => 'Honeymoon', 'text' => 'Suasananya romantis, dekorasi kamar elegan. Akan kembali untuk anniversary tahun depan!', 'rating' => 5],
    ];

    try {
        $dbTestimonials = \App\Models\Testimonial::where('is_active', true)->orderBy('sort_order')->limit(3)->get();
    } catch (\Throwable) {
        $dbTestimonials = collect();
    }

    $reviews = $dbTestimonials->isNotEmpty()
        ? $dbTestimonials->map(fn ($t) => [
            'name' => $t->guest_name,
            'role' => $t->guest_title ?: ($t->origin_city ?: 'Guest'),
            'text' => $t->quote,
            'rating' => (int) $t->rating,
        ])->all()
        : $fallbackReviews;

    $featuredReview = $reviews[0] ?? null;
    $moreReviews = array_slice($reviews, 1, 2);

    $demoAccounts = [
        ['role' => 'Admin', 'email' => 'admin@hotel.test', 'password' => 'password', 'desc' => 'Akses penuh semua fitur, manajemen user, dan konfigurasi sistem.'],
        ['role' => 'Front Office', 'email' => 'fo@hotel.test', 'password' => 'password', 'desc' => 'Check-in/out, manajemen reservasi, room assignment, dan folio tamu.'],
        ['role' => 'Housekeeping', 'email' => 'hk@hotel.test', 'password' => 'password', 'desc' => 'Status kamar, task cleaning, inventaris linen, dan laporan kerusakan.'],
        ['role' => 'Accounting', 'email' => 'accounting@hotel.test', 'password' => 'password', 'desc' => 'Invoice, payment, journal entry, AR/AP, dan laporan keuangan.'],
        ['role' => 'Manager', 'email' => 'manager@hotel.test', 'password' => 'password', 'desc' => 'Dashboard overview, laporan revenue, okupansi, dan approval transaksi.'],
    ];
@endphp

@section('title', $property?->name ?? config('app.name') . ' — Pesan Kamar Online')
@section('description', 'Reservasi langsung di ' . ($property?->name ?? 'hotel kami') . ' di ' . ($property?->city ?? 'Indonesia') . '. ' . $totalRooms . ' kamar, ' . $roomTypes->count() . ' tipe, mulai Rp ' . number_format($minRate, 0, ',', '.') . '/malam.')

@section('content')

{{-- ════════════════════════ HERO ════════════════════════ --}}
<section class="hero" aria-labelledby="hero-title">
    <div class="home-wrap">
        <div class="hero__grid">
            <div class="hero__copy">
                <div class="hero__meta reveal">
                    @if($stars > 0)
                        <span class="hero__meta-stars" aria-label="Hotel bintang {{ $stars }}">
                            @for($i = 0; $i < $stars; $i++)
                                <svg width="11" height="11" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            @endfor
                        </span>
                    @endif
                    <span>{{ $property?->city ?? 'Indonesia' }}{{ $property?->province ? ', ' . $property->province : '' }}</span>
                    <span class="hero__meta-sep" aria-hidden="true"></span>
                    <span>4.8 &middot; 200+ ulasan</span>
                </div>

                <h1 id="hero-title" class="reveal">{{ $firstWords }} @if($lastWord)<span class="accent-word">{{ $lastWord }}</span>@endif</h1>
                <p class="hero__lead reveal">
                    {{ $slogan }}. {{ $totalRooms }} kamar yang tenang, sentuhan lokal yang autentik, dan pelayanan hangat sepanjang hari.
                </p>
                <div class="hero__actions reveal">
                    <a href="{{ url('/booking') }}" class="btn-primary">
                        Pesan Kamar
                        <span class="btn-icon" aria-hidden="true">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M8 7h9v9"/></svg>
                        </span>
                    </a>
                    <a href="#kamar" class="hero__more">
                        Lihat kamar &amp; tarif
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m0 0l-6-6m6 6l6-6"/></svg>
                    </a>
                </div>
            </div>

            <div class="hero__media reveal">
                <figure class="hero__photo">
                    <img src="{{ $heroPhoto }}" alt="Suasana {{ $displayName }} di {{ $property?->city ?? 'Indonesia' }}" width="1600" height="1067" fetchpriority="high">
                    <figcaption class="hero__caption">
                        <span class="hero__caption-index">Kolam renang &amp; sayap utama</span>
                        <span>Senja di {{ $property?->city ?? 'Indonesia' }}</span>
                    </figcaption>
                </figure>
            </div>
        </div>

        <form action="{{ route('booking.results') }}" method="POST" class="booking-bar reveal" aria-label="Cari ketersediaan kamar">
            @csrf
            <div class="booking-field">
                <label for="hero-checkin">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Check-in
                </label>
                <input id="hero-checkin" type="date" name="check_in" value="{{ now()->toDateString() }}" required data-booking-checkin>
            </div>
            <div class="booking-field">
                <label for="hero-checkout">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/><path stroke-linecap="round" stroke-linejoin="round" d="M9 16l2 2 4-4"/></svg>
                    Check-out
                </label>
                <input id="hero-checkout" type="date" name="check_out" value="{{ now()->addDay()->toDateString() }}" required data-booking-checkout>
            </div>
            <div class="booking-field">
                <label for="hero-guests">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Tamu
                </label>
                <select id="hero-guests" name="adults">
                    @foreach([1, 2, 3, 4] as $n)
                        <option value="{{ $n }}" @selected($n === 2)>{{ $n }} dewasa</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="booking-submit">
                Cek Ketersediaan
                <span class="booking-submit__icon" aria-hidden="true">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
                </span>
            </button>
        </form>
        <div class="booking-meta reveal">
            <span>Mulai dari <strong>Rp {{ number_format($minRate, 0, ',', '.') }} / malam</strong></span>
            <span>Harga terbaik langsung dari hotel &middot; Pembatalan H-1 &middot; Konfirmasi instan</span>
        </div>
    </div>
</section>

{{-- ════════════════════════ INTRO / STATS ════════════════════════ --}}
<section class="intro" aria-label="Tentang hotel">
    <div class="home-wrap intro__grid">
        <div class="intro__copy reveal">
            <h2 class="section-title">Ruang yang tenang, <span class="accent-word">dirancang untuk kembali.</span></h2>
            <p class="section-sub">
                {{ $displayName }} menghadirkan kenyamanan yang terasa personal &mdash; dari kamar yang dirancang dengan cermat hingga tim yang siap membantu kapan pun Anda membutuhkan.
            </p>
        </div>
        <div class="stats reveal" aria-label="Ringkasan hotel">
            <div class="stat">
                <div class="stat__value">{{ $totalRooms }}<small>unit</small></div>
                <div class="stat__label">Kamar</div>
            </div>
            <div class="stat">
                <div class="stat__value">{{ $allRoomTypes->count() }}<small>tipe</small></div>
                <div class="stat__label">Pilihan kamar</div>
            </div>
            <div class="stat">
                <div class="stat__value">24/7</div>
                <div class="stat__label">Layanan tamu</div>
            </div>
            <div class="stat">
                <div class="stat__value">4.8<small>/5</small></div>
                <div class="stat__label">Rating tamu</div>
            </div>
        </div>
    </div>
</section>

{{-- ════════════════════════ ROOMS ════════════════════════ --}}
<section id="kamar" class="rooms" aria-labelledby="rooms-title">
    <div class="home-wrap">
        <div class="section-head reveal">
            <div>
                <h2 id="rooms-title" class="section-title">Pilih ruang untuk <span class="accent-word">istirahat.</span></h2>
                <p class="section-sub">Tiga tipe kamar dengan karakter berbeda. Semua sudah termasuk pajak dan fasilitas dasar.</p>
            </div>
            <a href="{{ url('/rooms') }}" class="link-arrow">
                Semua tipe kamar
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M8 7h9v9"/></svg>
            </a>
        </div>

        @if($roomTypes->isEmpty())
            <div class="home-empty reveal">
                <h3>Kamar belum dipublikasikan</h3>
                <p>Tim kami sedang menyiapkan pilihan kamar terbaik. Silakan kembali lagi atau hubungi resepsionis untuk ketersediaan.</p>
                <a href="{{ url('/contact') }}" class="btn-ghost">Hubungi Kami</a>
            </div>
        @else
            <div class="rooms__layout">
                @if($featuredRoom)
                    @php
                        $amenList = is_string($featuredRoom->amenities) ? json_decode($featuredRoom->amenities, true) : ($featuredRoom->amenities ?? []);
                        $amenList = is_array($amenList) ? $amenList : [];
                        $coverPhoto = $resolveTypeImage($featuredRoom, 0);
                    @endphp
                    <a href="{{ route('rooms.show', $featuredRoom->slug ?? $featuredRoom->id) }}" class="feature-room reveal">
                        <figure class="feature-room__media">
                            <img src="{{ $coverPhoto }}" alt="Kamar {{ $featuredRoom->name }} di {{ $displayName }}" loading="lazy">
                            <span class="photo-tag"><i></i>Paling dicari</span>
                        </figure>
                        <div class="feature-room__body">
                            <div class="feature-room__main">
                                <h3>{{ $featuredRoom->name }}</h3>
                                <p>{{ $featuredRoom->description ?? 'Kamar nyaman dengan fasilitas modern untuk istirahat yang tenang.' }}</p>
                                <div class="spec-row">
                                    <span>{{ $featuredRoom->size_sqm ? $featuredRoom->size_sqm . ' m²' : 'Kamar' }}</span>
                                    <span>{{ $featuredRoom->bed_config ?: 'Queen' }}</span>
                                    <span>{{ $featuredRoom->max_occupancy }} tamu</span>
                                    @foreach(array_slice($amenList, 0, 2) as $am)
                                        <span>{{ $amenityLabels[$am] ?? ucfirst(str_replace('_', ' ', $am)) }}</span>
                                    @endforeach
                                </div>
                            </div>
                            <div class="feature-room__side">
                                <div class="price-block">
                                    <span>Mulai dari</span>
                                    <strong>Rp {{ number_format($featuredRoom->base_rate, 0, ',', '.') }} <small>/ malam</small></strong>
                                </div>
                                <span class="round-arrow" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M8 7h9v9"/></svg>
                                </span>
                            </div>
                        </div>
                    </a>
                @endif

                <div class="side-rooms">
                    @foreach($sideRooms as $j => $rt)
                        <a href="{{ route('rooms.show', $rt->slug ?? $rt->id) }}" class="side-room reveal">
                            <figure class="side-room__media">
                                <img src="{{ $resolveTypeImage($rt, 0) }}" alt="Kamar {{ $rt->name }} di {{ $displayName }}" loading="lazy">
                            </figure>
                            <div>
                                <div class="side-room__top"><b>0{{ $j + 2 }}</b><span>{{ $rt->code }}</span></div>
                                <h3>{{ $rt->name }}</h3>
                                <p class="side-room__meta">{{ $rt->size_sqm ? $rt->size_sqm . ' m²' : '' }}{{ $rt->max_occupancy ? ' · ' . $rt->max_occupancy . ' tamu' : '' }}{{ $rt->bed_config ? ' · ' . $rt->bed_config : '' }}</p>
                                <div class="side-room__foot">
                                    <span>Rp {{ number_format($rt->base_rate, 0, ',', '.') }} <small>/ malam</small></span>
                                    <span class="round-arrow" aria-hidden="true">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M8 7h9v9"/></svg>
                                    </span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>

{{-- ════════════════════════ DIRECTORY ════════════════════════ --}}
<section class="directory" id="room-directory" aria-labelledby="directory-title">
    <div class="home-wrap">
        <div class="section-head reveal">
            <div>
                <h2 id="directory-title" class="section-title">Direktori <span class="accent-word">{{ $totalRooms }} kamar.</span></h2>
                <p class="section-sub">Telusuri setiap kamar berdasarkan tipe dan lantai. Daftar diperbarui otomatis setiap kali terdapat unit baru.</p>
            </div>
        </div>

        @if($allRooms->isEmpty())
            <div class="home-empty reveal">
                <h3>Belum ada kamar yang dipublikasikan</h3>
                <p>Kamar baru akan segera tampil di sini. Sementara itu, Anda dapat menghubungi resepsionis untuk informasi ketersediaan.</p>
            </div>
        @else
            <div class="directory__toolbar reveal">
                <div class="dir-tabs" role="group" aria-label="Filter tipe kamar">
                    <button type="button" class="dir-tab is-active" data-room-filter="all" aria-pressed="true">Semua <small>{{ $allRooms->count() }}</small></button>
                    @foreach($allRoomTypes as $rt)
                        @php $count = $allRooms->where('room_type_id', $rt->id)->count(); @endphp
                        <button type="button" class="dir-tab" data-room-filter="{{ $rt->code }}" aria-pressed="false">{{ $rt->name }} <small>{{ $count }}</small></button>
                    @endforeach
                </div>
                <span class="dir-status" id="roomVisibleCount" aria-live="polite"></span>
            </div>

            <div class="directory-grid">
                @foreach($allRooms as $i => $room)
                    @php
                        $rt = $room->roomType;
                        if (! $rt) { continue; }
                        $rtCode = $rt->code ?? 'XXX';
                        $photo = $resolveRoomImage($room);
                    @endphp
                    <a href="{{ route('rooms.show', $rt->slug ?? $rt->id) }}"
                       class="room-tile reveal"
                       data-room-card
                       data-room-type="{{ $rtCode }}"
                       @if($i >= 12) hidden @endif>
                        <figure class="room-tile__media">
                            <img src="{{ $photo }}" alt="Kamar {{ $room->number }} &mdash; {{ $rt->name }}" loading="lazy">
                            <span class="room-tile__num">{{ $room->number }}</span>
                        </figure>
                        <div class="room-tile__body">
                            <div class="room-tile__top">
                                <span class="room-tile__type">{{ $rt->name }}</span>
                                <span class="room-tile__floor">Lt. {{ $room->floor }}</span>
                            </div>
                            <div class="room-tile__bottom">
                                <span class="room-tile__meta">{{ $rt->size_sqm ? $rt->size_sqm . ' m²' : '' }}{{ $rt->max_occupancy ? ' · ' . $rt->max_occupancy . ' tamu' : '' }}</span>
                                <span class="room-tile__price">Rp {{ number_format($rt->base_rate, 0, ',', '.') }} <small>/malam</small></span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="home-empty" id="roomEmpty" hidden>
                <h3>Tidak ada kamar pada kategori ini</h3>
                <p>Silakan pilih tipe kamar lain untuk melihat unit yang tersedia.</p>
            </div>

            <div class="dir-foot reveal">
                <button type="button" class="dir-toggle" id="roomToggleAll" aria-expanded="false">Tampilkan semua kamar</button>
                <a href="{{ url('/booking') }}" class="btn-primary">
                    Pesan kamar
                    <span class="btn-icon" aria-hidden="true">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M8 7h9v9"/></svg>
                    </span>
                </a>
            </div>
        @endif
    </div>
</section>

{{-- ════════════════════════ FACILITIES ════════════════════════ --}}
<section id="fasilitas" class="facilities" aria-labelledby="facilities-title">
    <div class="home-wrap facilities__grid">
        <div class="facilities__left reveal">
            <h2 id="facilities-title" class="section-title">Fasilitas yang <span class="accent-word">terasa berguna.</span></h2>
            <p class="section-sub">Setiap fasilitas kami siapkan untuk membuat masa menginap Anda terasa mudah, tenang, dan berkesan.</p>
            <figure class="facilities__photo">
                <img src="{{ $poolPhoto }}" alt="Kolam renang {{ $displayName }}" loading="lazy">
                <figcaption>Kolam renang &amp; dek santai &mdash; {{ $property?->city ?? 'Indonesia' }}</figcaption>
            </figure>
        </div>

        <div class="amenities">
            @foreach($features as $i => $f)
                <article class="amenity reveal">
                    <div class="amenity__top">
                        <span class="amenity__num">0{{ $i + 1 }}</span>
                        <span class="amenity__icon" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $f['icon'] }}"/></svg>
                        </span>
                    </div>
                    <h3>{{ $f['title'] }}</h3>
                    <p>{{ $f['desc'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- ════════════════════════ PLATFORM ════════════════════════ --}}
<section class="platform" aria-labelledby="platform-title">
    <div class="home-wrap platform__grid">
        <div class="platform__intro reveal">
            <h2 id="platform-title" class="section-title">Operasional rapi, <span class="accent-word">pengalaman tenang.</span></h2>
            <p class="section-sub">Hotel yang dikelola dengan baik dimulai dari sistem yang terhubung. HotelHub HMS menyatukan seluruh operasi dalam satu dashboard.</p>
            <a href="{{ url('/docs') }}" class="link-arrow">
                Pelajari platform
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M8 7h9v9"/></svg>
            </a>
        </div>

        <div class="platform__content">
            <div class="compare-list compare-list--before reveal">
                <div class="compare-list__head">
                    <span class="compare-list__tag">Tanpa sistem terpadu</span>
                    <h3>Excel &amp; catatan manual</h3>
                </div>
                <ul>
                    <li>
                        <span class="compare-list__mark" aria-hidden="true"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></span>
                        <span><strong>Reservasi double-booking</strong> karena catatan booking tersebar di kertas dan spreadsheet.</span>
                    </li>
                    <li>
                        <span class="compare-list__mark" aria-hidden="true"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></span>
                        <span><strong>Laporan butuh 3 jam</strong> untuk rekonsiliasi manual pendapatan harian, okupansi, dan AR/AP.</span>
                    </li>
                    <li>
                        <span class="compare-list__mark" aria-hidden="true"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></span>
                        <span><strong>Stok kamar tidak real-time</strong> &mdash; front office tidak tahu kamar mana yang siap sebelum tamu tiba.</span>
                    </li>
                    <li>
                        <span class="compare-list__mark" aria-hidden="true"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></span>
                        <span><strong>Tidak terintegrasi OTA</strong> &mdash; pembaruan manual ke Traveloka, Booking.com, dan Agoda satu per satu.</span>
                    </li>
                </ul>
            </div>

            <div class="compare-list compare-list--after reveal">
                <div class="compare-list__head">
                    <span class="compare-list__tag compare-list__tag--accent">Solusi terpadu</span>
                    <h3>HotelHub HMS</h3>
                </div>
                <ul>
                    <li>
                        <span class="compare-list__mark" aria-hidden="true"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg></span>
                        <span><strong>Satu dashboard, semua otomatis.</strong> Booking real-time dengan ketersediaan kamar live.</span>
                    </li>
                    <li>
                        <span class="compare-list__mark" aria-hidden="true"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg></span>
                        <span><strong>Laporan 1 klik</strong> &mdash; revenue, okupansi, AR/AP otomatis tanpa rekonsiliasi manual.</span>
                    </li>
                    <li>
                        <span class="compare-list__mark" aria-hidden="true"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg></span>
                        <span><strong>Terintegrasi OTA &amp; channel manager</strong> &mdash; pembaruan otomatis ke semua platform booking.</span>
                    </li>
                    <li>
                        <span class="compare-list__mark" aria-hidden="true"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg></span>
                        <span><strong>Front Office, POS, Accounting, HR</strong> &mdash; semuanya dalam satu sistem terpadu.</span>
                    </li>
                </ul>
                <div class="compare-list__foot">
                    <a href="{{ url('/docs') }}" class="link-light">
                        Dokumentasi platform
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M8 7h9v9"/></svg>
                    </a>
                    <a href="{{ url('/panel') }}" class="link-light">
                        Lihat demo panel
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M8 7h9v9"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ════════════════════════ USE CASES ════════════════════════ --}}
<section class="usecases" aria-labelledby="usecases-title">
    <div class="home-wrap">
        <div class="section-head reveal">
            <div>
                <h2 id="usecases-title" class="section-title">Dibangun untuk <span class="accent-word">berbagai properti.</span></h2>
                <p class="section-sub">Dari guesthouse keluarga hingga hotel kota, HotelHub HMS menyesuaikan skala dan alur kerja properti Anda.</p>
            </div>
        </div>

        <div class="usecase-grid">
            @foreach($useCases as $i => $uc)
                <article class="usecase reveal">
                    <div class="usecase__top">
                        <span class="usecase__num">0{{ $i + 1 }}</span>
                        <span class="usecase__icon" aria-hidden="true">
                            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">{!! $uc['icon'] !!}</svg>
                        </span>
                    </div>
                    <h3>{{ $uc['title'] }}</h3>
                    <p>{{ $uc['desc'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- ════════════════════════ COMPARISON ════════════════════════ --}}
<section class="comparison" aria-labelledby="comparison-title">
    <div class="home-wrap">
        <div class="comparison__head reveal">
            <h2 id="comparison-title" class="section-title">Satu sistem untuk <span class="accent-word">semua kebutuhan.</span></h2>
            <p class="section-sub">Dibandingkan solusi open-source hotel lainnya, HotelHub HMS menggabungkan PMS, Channel Manager, Accounting, POS, dan kepatuhan Indonesia dalam satu platform terpadu.</p>
        </div>

        <div class="comparison__scroll reveal">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Fitur utama</th>
                        <th scope="col" class="is-own">HotelHub HMS</th>
                        <th scope="col">QloApps</th>
                        <th scope="col">HotelDruid</th>
                        <th scope="col">FewohBee</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($comparisonRows as $row)
                        <tr>
                            <td>{{ $row[0] }}</td>
                            <td class="is-own">
                                <span class="mark mark--own" aria-label="Tersedia">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </span>
                            </td>
                            @for($j = 1; $j <= 3; $j++)
                                <td>
                                    @if($row[$j])
                                        <span class="mark mark--yes" aria-label="Tersedia">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        </span>
                                    @else
                                        <span class="mark mark--no" aria-label="Tidak tersedia">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                        </span>
                                    @endif
                                </td>
                            @endfor
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td>Total dari 12 fitur</td>
                        <td class="is-own">12/12</td>
                        <td>{{ $qloScore }}/12</td>
                        <td>{{ $hdruidScore }}/12</td>
                        <td>{{ $fewohScore }}/12</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <p class="comparison__note">
            <a href="{{ url('/docs#perbandingan-kompetitor') }}" class="link-arrow" style="font-size: 12.5px;">
                Lihat perbandingan lengkap 54 fitur
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M8 7h9v9"/></svg>
            </a>
        </p>
    </div>
</section>

{{-- ════════════════════════ PRICING ════════════════════════ --}}
<section class="pricing" aria-labelledby="pricing-title">
    <div class="home-wrap">
        <div class="section-head reveal">
            <div>
                <h2 id="pricing-title" class="section-title">Paket yang tumbuh <span class="accent-word">bersama properti.</span></h2>
                <p class="section-sub">Mulai gratis untuk satu properti, lalu tingkatkan sesuai skala bisnis Anda.</p>
            </div>
        </div>

        <div class="price-table reveal">
            <div class="price-col">
                <span class="price-plan">Starter</span>
                <p class="price-desc">Untuk properti kecil yang baru memulai.</p>
                <div class="price-amount">Rp 0<small>/ bulan</small></div>
                <ul class="price-features">
                    <li><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>1 properti</li>
                    <li><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>Front Office dasar</li>
                    <li><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>Maks. 200 booking per bulan</li>
                    <li><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>Laporan dasar</li>
                </ul>
                <a href="{{ url('/register') }}" class="btn-ghost">Mulai gratis</a>
            </div>

            <div class="price-col price-col--featured">
                <span class="price-flag">Paling populer</span>
                <span class="price-plan">Growth</span>
                <p class="price-desc">Untuk hotel berkembang yang butuh semua modul.</p>
                <div class="price-amount">Rp 499rb<small>/ bulan</small></div>
                <ul class="price-features">
                    <li><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>3 properti</li>
                    <li><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>Semua modul (FO, POS, Accounting, HR)</li>
                    <li><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>Unlimited booking</li>
                    <li><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>Laporan lengkap + export</li>
                    <li><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>Channel manager</li>
                </ul>
                <a href="{{ url('/register') }}" class="btn-light">Coba gratis 14 hari</a>
            </div>

            <div class="price-col">
                <span class="price-plan">Enterprise</span>
                <p class="price-desc">Untuk grup hotel dan kebutuhan khusus.</p>
                <div class="price-amount">Rp 1,5jt<small>/ bulan</small></div>
                <ul class="price-features">
                    <li><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>Unlimited properti</li>
                    <li><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>Whitelabel branding</li>
                    <li><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>Akses API penuh</li>
                    <li><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>Priority support 24/7</li>
                    <li><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>Custom development</li>
                </ul>
                <a href="{{ url('/contact') }}" class="btn-primary">
                    Hubungi sales
                    <span class="btn-icon" aria-hidden="true">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M8 7h9v9"/></svg>
                    </span>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ════════════════════════ TESTIMONIALS ════════════════════════ --}}
<section class="testimonials" aria-labelledby="reviews-title">
    <div class="home-wrap testimonials__grid">
        <div class="testimonials__summary reveal">
            <h2 id="reviews-title" class="section-title">Kata tamu kami, <span class="accent-word">apa adanya.</span></h2>
            <div class="rating-block">
                <strong>4.8</strong>
                <div class="rating-block__meta">
                    <span class="rating-stars" aria-label="Rating 4.8 dari 5">
                        @for($s = 0; $s < 5; $s++)
                            <svg width="13" height="13" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                    </span>
                    <span>200+ ulasan tamu</span>
                </div>
            </div>
            <p class="rating-note">95% tamu merekomendasikan kami kepada keluarga dan rekan.</p>
        </div>

        <div class="quotes">
            @if($featuredReview)
                <figure class="quote-feature reveal">
                    <div class="rating-stars" aria-label="Rating {{ $featuredReview['rating'] }} dari 5">
                        @for($i = 0; $i < (int) $featuredReview['rating']; $i++)
                            <svg width="13" height="13" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                    </div>
                    <blockquote>&ldquo;{{ $featuredReview['text'] }}&rdquo;</blockquote>
                    <figcaption class="quote-person">
                        <span class="quote-avatar" aria-hidden="true">{{ strtoupper(substr($featuredReview['name'], 0, 1)) }}</span>
                        <div>
                            <strong>{{ $featuredReview['name'] }}</strong>
                            <span>{{ $featuredReview['role'] }}</span>
                        </div>
                    </figcaption>
                </figure>
            @endif

            @if(!empty($moreReviews))
                <div class="quote-pair">
                    @foreach($moreReviews as $rv)
                        <figure class="quote-small reveal">
                            <div class="rating-stars" aria-label="Rating {{ $rv['rating'] }} dari 5">
                                @for($i = 0; $i < (int) $rv['rating']; $i++)
                                    <svg width="11" height="11" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                @endfor
                            </div>
                            <blockquote>&ldquo;{{ $rv['text'] }}&rdquo;</blockquote>
                            <figcaption class="quote-person">
                                <span class="quote-avatar" aria-hidden="true">{{ strtoupper(substr($rv['name'], 0, 1)) }}</span>
                                <div>
                                    <strong>{{ $rv['name'] }}</strong>
                                    <span>{{ $rv['role'] }}</span>
                                </div>
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>

{{-- ════════════════════════ DEMO ACCOUNTS ════════════════════════ --}}
<section id="demo" class="demo" aria-labelledby="demo-title">
    <div class="home-wrap demo__grid">
        <div class="demo__intro reveal">
            <h2 id="demo-title" class="section-title">Coba panel admin <span class="accent-word">tanpa daftar.</span></h2>
            <p class="section-sub">Gunakan akun demo berikut untuk melihat bagaimana HotelHub HMS membantu tim Anda bekerja. Semua data adalah data demo.</p>
            <a href="{{ route('login') }}" class="btn-primary">
                Masuk ke panel demo
                <span class="btn-icon" aria-hidden="true">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M8 7h9v9"/></svg>
                </span>
            </a>
            <p class="demo__note">Data demo dapat direset kapan saja.</p>
        </div>

        <div class="demo__panel reveal">
            @foreach($demoAccounts as $acc)
                <div class="demo-row">
                    <span class="demo-row__role">{{ $acc['role'] }}</span>
                    <span class="demo-row__value">{{ $acc['email'] }} &middot; {{ $acc['password'] }}</span>
                    <button type="button" class="demo-row__copy" data-copy="{{ $acc['email'] }} / {{ $acc['password'] }}">Salin</button>
                    <span class="demo-row__desc">{{ $acc['desc'] }}</span>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ════════════════════════ CTA ════════════════════════ --}}
<section class="cta" aria-labelledby="cta-title">
    <div class="home-wrap cta__grid">
        <div class="reveal">
            <h2 id="cta-title">Siap menginap?<span>{{ $displayName }}, {{ $property?->city ?? 'Indonesia' }}.</span></h2>
        </div>
        <div class="cta__side reveal">
            <p>Pesan langsung melalui situs ini untuk harga terbaik, tanpa biaya perantara, dengan konfirmasi instan.</p>
            <div class="cta__actions">
                <a href="{{ url('/booking') }}" class="cta-btn cta-btn--ink">
                    Pesan sekarang
                    <span class="btn-icon" aria-hidden="true">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M8 7h9v9"/></svg>
                    </span>
                </a>
                <a href="{{ url('/rooms') }}" class="cta-btn cta-btn--outline">Lihat kamar</a>
            </div>
        </div>
        <div class="cta__meta reveal">
            <span>Mulai dari <strong>Rp {{ number_format($minRate, 0, ',', '.') }} / malam</strong></span>
            <span>Konfirmasi instan &middot; Pembatalan H-1 &middot; Pembayaran aman</span>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script nonce="{{ $cspNonce ?? '' }}">
(function () {
    var checkIn = document.querySelector('[data-booking-checkin]');
    var checkOut = document.querySelector('[data-booking-checkout]');
    function localIso(date) {
        var y = date.getFullYear();
        var m = String(date.getMonth() + 1).padStart(2, '0');
        var d = String(date.getDate()).padStart(2, '0');
        return y + '-' + m + '-' + d;
    }
    function syncDates() {
        if (!checkIn || !checkOut) return;
        var today = new Date();
        checkIn.min = localIso(today);
        if (checkIn.value) {
            var selected = new Date(checkIn.value + 'T00:00:00');
            if (!isNaN(selected.getTime())) {
                var next = new Date(selected.getTime());
                next.setDate(next.getDate() + 1);
                checkOut.min = localIso(next);
                if (!checkOut.value || checkOut.value <= checkIn.value) {
                    checkOut.value = localIso(next);
                }
            }
        }
    }
    if (checkIn && checkOut) {
        checkIn.addEventListener('change', syncDates);
        syncDates();
    }

    var root = document.getElementById('room-directory');
    if (root) {
        var cards = Array.prototype.slice.call(root.querySelectorAll('[data-room-card]'));
        var filters = Array.prototype.slice.call(root.querySelectorAll('[data-room-filter]'));
        var toggle = document.getElementById('roomToggleAll');
        var countEl = document.getElementById('roomVisibleCount');
        var empty = document.getElementById('roomEmpty');
        var LIMIT = 12;
        var active = 'all';
        var expanded = false;

        var applyFilter = function () {
            var matching = 0;
            var shown = 0;
            cards.forEach(function (card) {
                var matches = active === 'all' || card.getAttribute('data-room-type') === active;
                if (!matches) {
                    card.hidden = true;
                    return;
                }
                var index = matching;
                matching += 1;
                var visible = expanded || index < LIMIT;
                card.hidden = !visible;
                if (visible) {
                    shown += 1;
                    card.classList.add('is-visible');
                }
            });

            if (countEl) {
                countEl.textContent = matching === 0
                    ? 'Tidak ada kamar pada kategori ini.'
                    : 'Menampilkan ' + shown + ' dari ' + matching + ' kamar';
            }
            if (toggle) {
                toggle.hidden = matching <= LIMIT;
                toggle.textContent = expanded ? 'Tampilkan lebih sedikit' : 'Tampilkan semua (' + matching + ')';
                toggle.setAttribute('aria-expanded', expanded ? 'true' : 'false');
            }
            if (empty) empty.hidden = matching !== 0;
        };

        filters.forEach(function (button) {
            button.addEventListener('click', function () {
                active = button.getAttribute('data-room-filter') || 'all';
                expanded = false;
                filters.forEach(function (other) {
                    var isActive = other === button;
                    other.classList.toggle('is-active', isActive);
                    other.setAttribute('aria-pressed', isActive ? 'true' : 'false');
                });
                applyFilter();
            });
        });

        if (toggle) {
            toggle.addEventListener('click', function () {
                expanded = !expanded;
                applyFilter();
                if (!expanded && root) root.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        }

        applyFilter();
    }

    function fallbackCopy(value) {
        var area = document.createElement('textarea');
        area.value = value;
        area.setAttribute('readonly', '');
        area.style.position = 'fixed';
        area.style.opacity = '0';
        document.body.appendChild(area);
        area.select();
        var ok = false;
        try { ok = document.execCommand('copy'); } catch (e) { ok = false; }
        document.body.removeChild(area);
        return ok;
    }
    Array.prototype.slice.call(document.querySelectorAll('[data-copy]')).forEach(function (button) {
        button.addEventListener('click', function () {
            var value = button.getAttribute('data-copy') || '';
            var original = button.getAttribute('data-label') || button.textContent;
            button.setAttribute('data-label', original);
            var feedback = function (ok) {
                button.textContent = ok ? 'Tersalin' : 'Gagal';
                window.setTimeout(function () { button.textContent = original; }, 1800);
            };
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(value).then(function () { feedback(true); }).catch(function () { feedback(fallbackCopy(value)); });
            } else {
                feedback(fallbackCopy(value));
            }
        });
    });
})();
</script>
@endpush
