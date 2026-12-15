@extends('panel.layout')
@section('title', 'Dashboard')

@push('styles')
<style>
    :root {
        --d-ink: #131512; --d-ink-soft: #363b33; --d-muted: #6a6f66; --d-muted-2: #6f746b;
        --d-line: #d8d8d0; --d-line-soft: #e8e8e1; --d-bg: #f3f3ef; --d-paper: #fcfcfa;
        --d-accent: #de4a2c; --d-accent-dark: #b5381f; --d-accent-soft: #f9e7e1;
    }
    .dash-wrap { max-width: 1460px; margin: 0 auto; display: grid; gap: 22px; }
    .dash-display { font-family: 'Bricolage Grotesque', 'Instrument Sans', sans-serif; }

    /* Header */
    .dash-head { display: flex; flex-direction: column; gap: 16px; padding: 4px 2px 0; }
    @media (min-width: 1024px) { .dash-head { flex-direction: row; align-items: flex-end; justify-content: space-between; gap: 28px; } }
    .dash-head__date { display: flex; align-items: center; gap: 9px; font-size: 10.5px; font-weight: 600; letter-spacing: .1em; text-transform: uppercase; color: var(--d-muted-2); margin-bottom: 9px; }
    .dash-head__date::before { content: ''; width: 18px; height: 1px; background: var(--d-ink); }
    .dash-head h1 { font-family: 'Bricolage Grotesque', 'Instrument Sans', sans-serif; font-weight: 600; font-size: clamp(1.85rem, 2.9vw, 2.5rem); line-height: 1.02; letter-spacing: -.055em; color: var(--d-ink); margin: 0; }
    .dash-head__sub { margin: 8px 0 0; font-size: 13px; line-height: 1.6; color: var(--d-muted); }
    .dash-head__sub strong { color: var(--d-ink); font-weight: 600; }
    .dash-head__actions { display: flex; flex-wrap: wrap; gap: 8px; }
    .dash-btn { display: inline-flex; align-items: center; justify-content: center; gap: 7px; min-height: 38px; padding: 0 13px; border-radius: 8px; border: 1px solid var(--d-line); background: transparent; color: var(--d-ink); font-family: 'Instrument Sans', sans-serif; font-size: 12.5px; font-weight: 600; text-decoration: none; white-space: nowrap; transition: background-color .2s cubic-bezier(.32,.72,0,1), border-color .2s ease, color .2s ease; }
    .dash-btn:hover { background: rgba(19,21,18,.05); border-color: rgba(19,21,18,.32); color: var(--d-ink); }
    .dash-btn--primary { background: var(--d-ink); border-color: var(--d-ink); color: var(--d-bg); }
    .dash-btn--primary:hover { background: var(--d-accent); border-color: var(--d-accent); color: var(--d-ink); }

    /* KPI strip */
    .dash-kpis { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0; background: var(--d-paper); border: 1px solid var(--d-line); border-radius: 14px; overflow: hidden; }
    @media (min-width: 1160px) { .dash-kpis { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
    .kpi-card { display: flex; flex-direction: column; padding: 20px 22px 18px; border-right: 1px solid var(--d-line-soft); border-bottom: 1px solid var(--d-line-soft); background: transparent; color: inherit; text-decoration: none; min-width: 0; transition: background-color .2s ease; }
    .kpi-card:nth-child(2n) { border-right: 0; }
    .kpi-card:nth-last-child(-n+2) { border-bottom: 0; }
    @media (min-width: 1160px) {
        .kpi-card { border-bottom: 0; border-right: 1px solid var(--d-line-soft); }
        .kpi-card:nth-child(2n) { border-right: 1px solid var(--d-line-soft); }
        .kpi-card:nth-child(4) { border-right: 0; }
    }
    a.kpi-card:hover { background: rgba(243,243,239,.7); color: inherit; }
    .kpi-card__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 16px; }
    .kpi-card__icon { width: 30px; height: 30px; border-radius: 7px; display: grid; place-items: center; flex-shrink: 0; background: var(--d-bg); color: var(--d-ink); }
    .kpi-card__icon--green, .kpi-card__icon--blue, .kpi-card__icon--amber { background: var(--d-bg); color: var(--d-ink); }
    .kpi-card__icon--clay { background: var(--d-accent-soft); color: var(--d-accent-dark); }
    .kpi-card__tag { font-size: 10px; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; color: var(--d-muted-2); white-space: nowrap; }
    .kpi-card__value { font-family: 'Bricolage Grotesque', 'Instrument Sans', sans-serif; font-size: clamp(2.15rem, 2.9vw, 2.7rem); font-weight: 500; line-height: .95; color: var(--d-ink); letter-spacing: -.06em; font-variant-numeric: tabular-nums; }
    .kpi-card__label { font-size: 12px; color: var(--d-muted); margin-top: 7px; }
    .kpi-card__foot { display: inline-flex; align-items: center; gap: 5px; margin-top: 13px; font-size: 11.5px; font-weight: 600; color: var(--d-accent-dark); width: fit-content; border-bottom: 1px solid transparent; transition: border-color .2s ease; }
    a.kpi-card:hover .kpi-card__foot { border-color: var(--d-accent); }
    a.kpi-card .kpi-card__foot svg { transition: transform .25s cubic-bezier(.32,.72,0,1); }
    a.kpi-card:hover .kpi-card__foot svg { transform: translateX(2px); }

    /* Bento */
    .dash-bento { display: grid; grid-template-columns: 1fr; gap: 16px; }
    @media (min-width: 1180px) { .dash-bento { grid-template-columns: minmax(0, 1.62fr) minmax(320px, .82fr); gap: 18px; } }
    .dash-card { background: var(--d-paper); border: 1px solid var(--d-line); border-radius: 14px; overflow: hidden; box-shadow: none; }
    .dash-card__head { display: flex; flex-wrap: wrap; align-items: flex-start; justify-content: space-between; gap: 12px; padding: 20px 22px 0; }
    .dash-card__eyebrow { font-size: 10px; font-weight: 600; letter-spacing: .09em; text-transform: uppercase; color: var(--d-muted-2); margin-bottom: 6px; }
    .dash-card__title { font-family: 'Bricolage Grotesque', 'Instrument Sans', sans-serif; font-size: 21px; font-weight: 600; color: var(--d-ink); margin: 0; line-height: 1.1; letter-spacing: -.035em; }
    .dash-card__sub { margin: 5px 0 0; font-size: 11.5px; color: var(--d-muted-2); }
    .dash-link { display: inline-flex; align-items: center; gap: 4px; font-size: 11.5px; font-weight: 600; color: var(--d-ink); text-decoration: none; padding: 4px 0; border-bottom: 1px solid transparent; transition: border-color .2s ease, color .2s ease; white-space: nowrap; }
    .dash-link:hover { color: var(--d-accent-dark); border-color: var(--d-accent); }
    .trend-legend { display: flex; align-items: center; gap: 14px; font-size: 10.5px; color: var(--d-muted); }
    .trend-legend span { display: inline-flex; align-items: center; gap: 6px; }
    .trend-legend i { display: inline-block; }
    .trend-legend .swatch-occ { width: 9px; height: 9px; border-radius: 2px; background: var(--d-ink); }
    .trend-legend .swatch-rev { width: 14px; height: 2px; border-radius: 99px; background: var(--d-accent); }
    .trend-chart { padding: 8px 12px 0; }
    .trend-chart svg { display: block; width: 100%; height: auto; overflow: visible; }
    .trend-stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); border-top: 1px solid var(--d-line-soft); margin-top: 4px; }
    .trend-stat { padding: 14px 22px 16px; border-right: 1px solid var(--d-line-soft); }
    .trend-stat:last-child { border-right: 0; }
    .trend-stat__label { font-size: 10.5px; font-weight: 500; color: var(--d-muted-2); margin-bottom: 4px; }
    .trend-stat__value { font-family: 'Bricolage Grotesque', 'Instrument Sans', sans-serif; font-size: 18px; font-weight: 600; color: var(--d-ink); line-height: 1.15; letter-spacing: -.035em; font-variant-numeric: tabular-nums; }
    .trend-stat__hint { font-size: 10.5px; color: var(--d-muted-2); margin-top: 3px; }

    .occ-card { position: relative; display: flex; flex-direction: column; background: var(--d-ink); color: var(--d-bg); border-color: var(--d-ink); }
    .occ-card__inner { position: relative; z-index: 1; display: flex; flex-direction: column; height: 100%; padding: 20px 22px 20px; }
    .occ-card .dash-card__eyebrow { color: #f38d77; }
    .occ-card .dash-card__title { color: var(--d-bg); }
    .occ-card .dash-card__sub { color: rgba(243,243,239,.52); }
    .occ-card__live { display: inline-flex; align-items: center; gap: 6px; padding: 5px 8px; border-radius: 5px; border: 1px solid rgba(243,243,239,.18); background: transparent; color: var(--d-bg); font-size: 9.5px; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; }
    .occ-card__live i { width: 5px; height: 5px; border-radius: 99px; background: #f38d77; }
    .occ-gauge { display: flex; align-items: center; gap: 20px; padding: 22px 0 20px; }
    .occ-ring { width: 132px; height: 132px; flex-shrink: 0; }
    .occ-ring__track { fill: none; stroke: rgba(243,243,239,.14); stroke-width: 8; }
    .occ-ring__value { fill: none; stroke: var(--d-accent); stroke-width: 8; stroke-linecap: butt; transition: stroke-dashoffset .8s cubic-bezier(.32,.72,0,1); }
    .occ-gauge__pct { font-family: 'Bricolage Grotesque', 'Instrument Sans', sans-serif; font-size: 2.45rem; font-weight: 500; line-height: .95; color: var(--d-bg); letter-spacing: -.06em; font-variant-numeric: tabular-nums; }
    .occ-gauge__pct small { font-family: 'Instrument Sans', sans-serif; font-size: 12px; font-weight: 500; color: var(--d-accent); margin-left: 2px; }
    .occ-gauge__caption { margin-top: 8px; font-size: 11.5px; color: rgba(243,243,239,.58); line-height: 1.6; }
    .occ-gauge__caption strong { color: var(--d-bg); font-weight: 600; }
    .occ-revenue { display: flex; align-items: flex-end; justify-content: space-between; gap: 12px; padding-bottom: 14px; border-bottom: 1px solid rgba(243,243,239,.14); }
    .occ-revenue__label { font-size: 10px; font-weight: 500; color: rgba(243,243,239,.48); margin-bottom: 4px; }
    .occ-revenue__value { font-family: 'Bricolage Grotesque', 'Instrument Sans', sans-serif; font-size: 1.65rem; font-weight: 500; color: var(--d-bg); line-height: 1.05; letter-spacing: -.045em; font-variant-numeric: tabular-nums; }
    .occ-revenue__note { font-size: 10.5px; color: rgba(243,243,239,.42); white-space: nowrap; padding-bottom: 3px; }
    .occ-metrics { display: grid; grid-template-columns: 1fr 1fr; margin-top: auto; padding-top: 14px; }
    .occ-metric { padding: 0; }
    .occ-metric + .occ-metric { padding-left: 16px; border-left: 1px solid rgba(243,243,239,.14); }
    .occ-metric__label { font-size: 9.5px; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; color: rgba(243,243,239,.42); margin-bottom: 4px; }
    .occ-metric__value { font-family: 'Bricolage Grotesque', 'Instrument Sans', sans-serif; font-size: 17px; font-weight: 500; color: var(--d-bg); line-height: 1.15; letter-spacing: -.03em; font-variant-numeric: tabular-nums; }

    /* Team strip */
    .team-grid { display: grid; grid-template-columns: 1fr; gap: 0; background: var(--d-paper); border: 1px solid var(--d-line); border-radius: 14px; overflow: hidden; }
    @media (min-width: 640px) { .team-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (min-width: 1180px) { .team-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
    .team-card { display: flex; flex-direction: column; padding: 18px 20px 17px; background: transparent; border-right: 1px solid var(--d-line-soft); border-bottom: 1px solid var(--d-line-soft); border-radius: 0; box-shadow: none; text-decoration: none; color: inherit; min-width: 0; transition: background-color .2s ease; }
    .team-card:nth-child(2n) { border-right: 0; }
    .team-card:nth-last-child(-n+2) { border-bottom: 0; }
    @media (min-width: 1180px) {
        .team-card { border-bottom: 0; border-right: 1px solid var(--d-line-soft); }
        .team-card:nth-child(2n) { border-right: 1px solid var(--d-line-soft); }
        .team-card:nth-child(4) { border-right: 0; }
    }
    a.team-card:hover { background: rgba(243,243,239,.65); color: inherit; }
    .team-card__head { display: flex; align-items: center; gap: 10px; margin-bottom: 16px; }
    .team-card__icon { width: 30px; height: 30px; border-radius: 7px; display: grid; place-items: center; flex-shrink: 0; background: var(--d-bg); color: var(--d-ink); }
    .team-card:nth-child(even) .team-card__icon { background: var(--d-bg); color: var(--d-ink); }
    .team-card__name { font-family: 'Bricolage Grotesque', 'Instrument Sans', sans-serif; font-size: 14.5px; font-weight: 600; color: var(--d-ink); line-height: 1.2; letter-spacing: -.025em; }
    .team-card__sub { font-size: 10.5px; color: var(--d-muted-2); margin-top: 2px; }
    .team-card__metrics { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px; margin-top: auto; }
    .team-card__metrics--two { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .team-metric__value { font-family: 'Bricolage Grotesque', 'Instrument Sans', sans-serif; font-size: 19px; font-weight: 500; color: var(--d-ink); line-height: 1.1; letter-spacing: -.04em; font-variant-numeric: tabular-nums; overflow-wrap: anywhere; }
    .team-metric__value--money { font-size: 14.5px; }
    .team-metric__label { font-size: 10.5px; color: var(--d-muted-2); margin-top: 4px; line-height: 1.35; }

    /* Approvals */
    .approval-list { display: grid; gap: 10px; }
    .approval-item { display: flex; flex-direction: column; gap: 12px; padding: 14px 16px; border-radius: 8px; border: 1px solid var(--d-line); border-left: 2px solid var(--d-accent); background: var(--d-paper); }
    @media (min-width: 720px) { .approval-item { flex-direction: row; align-items: center; justify-content: space-between; } }
    .approval-item__title { font-size: 13px; font-weight: 600; color: var(--d-ink); margin: 0 0 3px; }
    .approval-item__meta { font-size: 10.5px; color: var(--d-muted-2); margin: 0; display: flex; align-items: center; gap: 5px; }
    .approval-item__actions { display: flex; gap: 7px; flex-shrink: 0; }
    .approval-btn { min-height: 34px; padding: 0 13px; border-radius: 7px; font-family: 'Instrument Sans', sans-serif; font-size: 11.5px; font-weight: 600; cursor: pointer; transition: background-color .18s ease, color .18s ease, border-color .18s ease; }
    .approval-btn--yes { background: var(--d-ink); border: 1px solid var(--d-ink); color: var(--d-bg); }
    .approval-btn--yes:hover { background: var(--d-accent); border-color: var(--d-accent); color: var(--d-ink); }
    .approval-btn--no { background: transparent; border: 1px solid var(--d-line); color: var(--d-muted); }
    .approval-btn--no:hover { border-color: var(--d-ink); color: var(--d-ink); }

    /* Movements */
    .movement-grid { display: grid; grid-template-columns: 1fr; gap: 16px; }
    @media (min-width: 1000px) { .movement-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; } }
    .movement-card { background: var(--d-paper); border: 1px solid var(--d-line); border-radius: 14px; overflow: hidden; display: flex; flex-direction: column; box-shadow: none; }
    .movement-card__head { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 16px 20px; border-bottom: 1px solid var(--d-line-soft); }
    .movement-card__title-wrap { display: flex; align-items: center; gap: 10px; min-width: 0; }
    .movement-card__icon { width: 30px; height: 30px; border-radius: 7px; display: grid; place-items: center; flex-shrink: 0; background: var(--d-bg); color: var(--d-ink); }
    .movement-card__icon--in, .movement-card__icon--out { background: var(--d-bg); color: var(--d-ink); }
    .movement-card__title { font-family: 'Bricolage Grotesque', 'Instrument Sans', sans-serif; font-size: 17px; font-weight: 600; color: var(--d-ink); margin: 0; line-height: 1.15; letter-spacing: -.03em; }
    .movement-card__count { display: inline-grid; place-items: center; min-width: 24px; height: 22px; padding: 0 7px; border-radius: 5px; background: var(--d-bg); color: var(--d-muted); font-size: 10.5px; font-weight: 600; font-variant-numeric: tabular-nums; }
    .movement-list { list-style: none; margin: 0; padding: 0; }
    .movement-row { display: flex; align-items: center; gap: 12px; padding: 12px 20px; border-bottom: 1px solid var(--d-line-soft); transition: background-color .18s ease; }
    .movement-row:last-child { border-bottom: 0; }
    .movement-row:hover { background: rgba(243,243,239,.65); }
    .movement-avatar { width: 34px; height: 34px; border-radius: 999px; display: grid; place-items: center; flex-shrink: 0; font-family: 'Bricolage Grotesque', sans-serif; font-size: 11.5px; font-weight: 600; color: var(--d-bg); background: var(--d-ink); }
    .movement-avatar--out { background: var(--d-bg); color: var(--d-ink); border: 1px solid var(--d-line); }
    .movement-info { flex: 1; min-width: 0; }
    .movement-name { font-size: 12.5px; font-weight: 600; color: var(--d-ink); margin: 0 0 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .movement-meta { display: flex; flex-wrap: wrap; align-items: center; gap: 4px 8px; font-size: 10.5px; color: var(--d-muted-2); margin: 0; }
    .movement-meta code { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: 10px; color: var(--d-muted); background: transparent; padding: 0; }
    .movement-balance { font-size: 11.5px; font-weight: 600; font-variant-numeric: tabular-nums; white-space: nowrap; }
    .movement-balance--due { color: var(--d-accent-dark); }
    .movement-balance--clear { color: var(--d-muted); }
    .movement-action { display: inline-flex; align-items: center; justify-content: center; min-height: 32px; padding: 0 11px; border-radius: 7px; border: 1px solid var(--d-line); background: transparent; font-size: 11px; font-weight: 600; color: var(--d-ink); text-decoration: none; white-space: nowrap; transition: background-color .18s ease, border-color .18s ease, color .18s ease; }
    .movement-action:hover { background: var(--d-ink); border-color: var(--d-ink); color: var(--d-bg); }
    .movement-card__foot { margin-top: auto; padding: 11px 20px; border-top: 1px solid var(--d-line-soft); display: flex; justify-content: flex-end; background: transparent; }
    .dash-empty { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 7px; padding: 34px 24px; text-align: center; }
    .dash-empty__icon { width: 42px; height: 42px; border-radius: 999px; display: grid; place-items: center; background: var(--d-bg); border: 1px solid var(--d-line); color: var(--d-muted-2); margin-bottom: 3px; }
    .dash-empty h3 { font-family: 'Bricolage Grotesque', 'Instrument Sans', sans-serif; font-size: 17px; font-weight: 600; color: var(--d-ink); margin: 0; letter-spacing: -.025em; }
    .dash-empty p { font-size: 11.5px; line-height: 1.6; color: var(--d-muted-2); margin: 0; max-width: 300px; }
    .dash-empty a { margin-top: 6px; }

    /* Module directory */
    .directory { background: var(--d-paper); border: 1px solid var(--d-line); border-radius: 14px; overflow: hidden; box-shadow: none; }
    .directory__head { display: flex; flex-direction: column; gap: 14px; padding: 22px 22px 18px; border-bottom: 1px solid var(--d-line-soft); }
    @media (min-width: 900px) { .directory__head { flex-direction: row; align-items: flex-end; justify-content: space-between; gap: 24px; } }
    .directory__search { position: relative; width: 100%; max-width: 320px; flex-shrink: 0; }
    .directory__search svg { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--d-muted-2); pointer-events: none; }
    .directory__search input { width: 100%; min-height: 38px; padding: 0 12px 0 35px; border-radius: 8px; border: 1px solid var(--d-line); background: var(--d-bg); font-family: 'Instrument Sans', sans-serif; font-size: 12.5px; color: var(--d-ink); transition: border-color .18s ease, background-color .18s ease; }
    .directory__search input::placeholder { color: var(--d-muted-2); }
    .directory__search input:focus { outline: none; border-color: rgba(19,21,18,.4); background: var(--d-paper); }
    .directory__filters { display: flex; gap: 22px; padding: 0 22px; overflow-x: auto; border-bottom: 1px solid var(--d-line-soft); scrollbar-width: none; background: transparent; }
    .directory__filters::-webkit-scrollbar { display: none; }
    .directory__filter { flex-shrink: 0; padding: 13px 0 11px; margin-bottom: -1px; border: 0; border-bottom: 2px solid transparent; border-radius: 0; background: transparent; font-family: 'Instrument Sans', sans-serif; font-size: 12px; font-weight: 500; color: var(--d-muted); cursor: pointer; white-space: nowrap; transition: color .18s ease, border-color .18s ease; }
    .directory__filter:hover { color: var(--d-ink); }
    .directory__filter.is-active { color: var(--d-ink); font-weight: 600; border-bottom-color: var(--d-accent); }
    .directory__body { padding: 4px 22px 20px; }
    .module-group { padding-top: 20px; }
    .module-group__head { display: flex; align-items: center; gap: 10px; margin-bottom: 10px; }
    .module-group__title { font-size: 10px; font-weight: 600; letter-spacing: .09em; text-transform: uppercase; color: var(--d-muted-2); margin: 0; white-space: nowrap; }
    .module-group__line { flex: 1; height: 1px; background: var(--d-line-soft); }
    .module-group__count { font-size: 10px; color: var(--d-muted-2); font-variant-numeric: tabular-nums; }
    .module-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
    @media (min-width: 720px) { .module-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
    @media (min-width: 1180px) { .module-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
    .module-tile { display: flex; align-items: flex-start; gap: 11px; padding: 12px 13px; border-radius: 9px; border: 1px solid var(--d-line-soft); background: var(--d-paper); text-decoration: none; color: inherit; transition: border-color .18s ease, background-color .18s ease; min-width: 0; }
    .module-tile:hover { border-color: var(--d-line); background: var(--d-bg); color: inherit; }
    .module-tile__icon { width: 32px; height: 32px; border-radius: 7px; display: grid; place-items: center; flex-shrink: 0; background: var(--d-bg); color: var(--d-ink); border: 1px solid var(--d-line-soft); }
    .module-tile:hover .module-tile__icon { background: var(--d-accent-soft); color: var(--d-accent-dark); border-color: transparent; }
    .module-tile__text { min-width: 0; }
    .module-tile__label { display: block; font-size: 12px; font-weight: 600; color: var(--d-ink); margin: 1px 0 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .module-tile__desc { display: -webkit-box; font-size: 10.5px; color: var(--d-muted-2); margin: 0; line-height: 1.4; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .directory__count { font-size: 10.5px; color: var(--d-muted-2); padding: 12px 22px 14px; border-top: 1px solid var(--d-line-soft); margin: 0; background: transparent; }

    @media (max-width: 640px) {
        .dash-wrap { gap: 16px; }
        .occ-gauge { gap: 14px; }
        .occ-ring { width: 108px; height: 108px; }
        .occ-gauge__pct { font-size: 2rem; }
        .kpi-card { padding: 16px 15px 14px; }
        .kpi-card__value { font-size: 2rem; }
        .dash-card__head, .movement-card__head { padding-left: 16px; padding-right: 16px; }
        .trend-stat { padding: 12px 14px 14px; }
        .movement-row { padding-left: 14px; padding-right: 14px; flex-wrap: wrap; }
        .movement-card__foot { padding-left: 14px; padding-right: 14px; }
        .directory__head, .directory__body { padding-left: 14px; padding-right: 14px; }
        .directory__filters { padding-left: 14px; padding-right: 14px; gap: 16px; }
        .directory { border-radius: 12px; }
    }
</style>
@endpush

@section('content')
@php
    $rt = function (string $name, ...$args) {
        try { return route($name, $args); } catch (\Throwable) { return '#'; }
    };

    $property = $property ?? (app()->bound('current_property') ? app('current_property') : null);
    $kpi = array_merge([
        'arrivals_today' => 0, 'departures_today' => 0, 'in_house' => 0, 'pending_payment' => 0,
        'occupancy_pct' => 0, 'total_rooms' => 0, 'occupied_rooms' => 0,
        'adr' => 0, 'revpar' => 0, 'total_rev_today' => 0,
        'arrivals_list' => collect(), 'departures_list' => collect(),
    ], $kpi ?? []);

    $trend = collect($trend ?? [])->values();
    $role = $role ?? null;
    $roleMetrics = $roleMetrics ?? [];
    $modules = $roleModules ?? [];
    $clusters = collect($modules)->groupBy('cluster');

    $user = auth()->user();
    $firstName = trim(strtok($user?->name ?? 'Tim', ' '));
    $hour = (int) now()->format('G');
    $greeting = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 19 ? 'Selamat sore' : 'Selamat malam'));
    $dateLabel = now()->locale('id')->isoFormat('dddd, D MMMM Y');

    $occ = max(0, min(100, (float) ($kpi['occupancy_pct'] ?? 0)));
    $totalRooms = max(0, (int) ($kpi['total_rooms'] ?? 0));
    $occupiedRooms = max(0, (int) ($kpi['occupied_rooms'] ?? 0));
    $availableRooms = max(0, $totalRooms - $occupiedRooms);
    $ringRadius = 54;
    $ringCircumference = 2 * M_PI * $ringRadius;
    $ringOffset = $ringCircumference * (1 - $occ / 100);

    // 7-day chart geometry
    $chartW = 660;
    $chartH = 216;
    $padL = 34;
    $padR = 12;
    $padT = 18;
    $padB = 34;
    $plotW = $chartW - $padL - $padR;
    $plotH = $chartH - $padT - $padB;
    $pointCount = max($trend->count(), 1);
    $step = $plotW / $pointCount;
    $maxRevenue = max(1.0, (float) $trend->max('revenue'));
    $chartPoints = [];
    $revenuePoints = [];
    foreach ($trend as $i => $point) {
        $centerX = $padL + ($step * $i) + ($step / 2);
        $barH = max(3.0, ($plotH * min(100, max(0, (float) ($point['occ'] ?? 0)))) / 100);
        $barY = $padT + $plotH - $barH;
        $revX = round($centerX, 2);
        $revY = round($padT + $plotH - (($plotH * max(0, (float) ($point['revenue'] ?? 0))) / $maxRevenue), 2);
        $chartPoints[] = [
            'date' => $point['date'] ?? '',
            'occ' => (float) ($point['occ'] ?? 0),
            'revenue' => (float) ($point['revenue'] ?? 0),
            'cx' => round($centerX, 2),
            'barX' => round($centerX - ($step * 0.2), 2),
            'barW' => round($step * 0.4, 2),
            'barY' => round($barY, 2),
            'barH' => round($barH, 2),
            'revX' => $revX,
            'revY' => $revY,
        ];
        $revenuePoints[] = $revX . ',' . $revY;
    }
    $revenuePolyline = implode(' ', $revenuePoints);
    $revenueArea = $trend->isNotEmpty()
        ? $padL . ',' . ($padT + $plotH) . ' ' . implode(' ', $revenuePoints) . ' ' . ($padL + $plotW) . ',' . ($padT + $plotH)
        : '';
    $weekRevenue = (float) $trend->sum('revenue');
    $avgOcc = round((float) ($trend->avg('occ') ?? 0), 1);
    $bestDay = $trend->sortByDesc('occ')->first();

    $pendingApprovals = collect();
    try {
        $pendingApprovals = \App\Models\ApprovalRequest::where('status', 'pending')
            ->where('property_id', $property?->id)
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
    } catch (\Throwable) {
    }

    $teamConfig = [
        'hk' => [
            'title' => 'Housekeeping', 'sub' => 'Kesiapan kamar hari ini', 'route' => 'panel.hk.board',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/>',
            'labels' => ['pending_tasks' => 'Tugas aktif', 'dirty_rooms' => 'Kamar kotor', 'clean_rooms' => 'Kamar bersih'],
        ],
        'fo' => [
            'title' => 'Front Office', 'sub' => 'Alur tamu hari ini', 'route' => 'panel.fo.arrivals',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>',
            'labels' => ['pending_check_ins' => 'Check-in tertunda', 'pending_check_outs' => 'Check-out tertunda', 'pending_payments' => 'Pembayaran tertunda'],
        ],
        'acc' => [
            'title' => 'Keuangan', 'sub' => 'Kinerja bulan berjalan', 'route' => 'panel.accounting.dashboard',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>',
            'labels' => ['revenue_mtd' => 'Pendapatan', 'expense_mtd' => 'Beban', 'net_income' => 'Laba bersih'],
        ],
        'kasir' => [
            'title' => 'POS & Kasir', 'sub' => 'Transaksi hari ini', 'route' => 'panel.pos.index',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>',
            'labels' => ['pos_orders_today' => 'Pesanan', 'pos_revenue_today' => 'Penjualan'],
        ],
    ];

    $formatMetric = function (string $key, $value) {
        $isMoney = str_contains($key, 'revenue') || str_contains($key, 'expense') || str_contains($key, 'income');
        if ($isMoney) {
            return 'Rp ' . number_format((float) $value, 0, ',', '.');
        }
        return is_numeric($value) ? number_format((float) $value, 0, ',', '.') : (string) $value;
    };
@endphp

<div class="dash-wrap">

    {{-- ═══════════════ HEADER ═══════════════ --}}
    <header class="dash-head">
        <div>
            <p class="dash-head__date">{{ $dateLabel }}</p>
            <h1>{{ $greeting }}, {{ $firstName }}.</h1>
            <p class="dash-head__sub">
                Ringkasan operasional <strong>{{ $property?->name ?? config('app.name') }}</strong>
                @if($totalRooms > 0)
                    · <strong>{{ $occupiedRooms }}</strong> dari <strong>{{ $totalRooms }}</strong> kamar terisi hari ini
                @endif
            </p>
        </div>
        <div class="dash-head__actions">
            <a href="{{ $rt('panel.fo.reservations.create') }}" class="dash-btn dash-btn--primary">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Reservasi Baru
            </a>
            <a href="{{ $rt('panel.fo.calendar') }}" class="dash-btn">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Tape Chart
            </a>
            <a href="{{ $rt('panel.fo.night-audit.index') }}" class="dash-btn">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                Night Audit
            </a>
        </div>
    </header>

    {{-- ═══════════════ KPI STRIP ═══════════════ --}}
    <section class="dash-kpis" aria-label="Indikator utama hari ini">
        <a href="{{ $rt('panel.fo.in-house') }}" class="kpi-card">
            <div class="kpi-card__top">
                <span class="kpi-card__icon kpi-card__icon--green" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                </span>
                <span class="kpi-card__tag">Live</span>
            </div>
            <div class="kpi-card__value">{{ number_format((int) ($kpi['in_house'] ?? 0), 0, ',', '.') }}</div>
            <div class="kpi-card__label">Tamu in-house</div>
            <span class="kpi-card__foot">Lihat daftar tamu <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg></span>
        </a>

        <a href="{{ $rt('panel.fo.arrivals') }}" class="kpi-card">
            <div class="kpi-card__top">
                <span class="kpi-card__icon kpi-card__icon--blue" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12h18M13 6l6 6-6 6"/></svg>
                </span>
                <span class="kpi-card__tag">Hari ini</span>
            </div>
            <div class="kpi-card__value">{{ number_format((int) ($kpi['arrivals_today'] ?? 0), 0, ',', '.') }}</div>
            <div class="kpi-card__label">Kedatangan tamu</div>
            <span class="kpi-card__foot">Siapkan check-in <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg></span>
        </a>

        <a href="{{ $rt('panel.fo.departures') }}" class="kpi-card">
            <div class="kpi-card__top">
                <span class="kpi-card__icon kpi-card__icon--amber" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12H3M11 18l-6-6 6-6"/></svg>
                </span>
                <span class="kpi-card__tag">Hari ini</span>
            </div>
            <div class="kpi-card__value">{{ number_format((int) ($kpi['departures_today'] ?? 0), 0, ',', '.') }}</div>
            <div class="kpi-card__label">Keberangkatan tamu</div>
            <span class="kpi-card__foot">Proses check-out <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg></span>
        </a>

        <a href="{{ $rt('panel.fo.reservations.index') }}" class="kpi-card">
            <div class="kpi-card__top">
                <span class="kpi-card__icon kpi-card__icon--clay" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
                <span class="kpi-card__tag">Tagihan</span>
            </div>
            <div class="kpi-card__value">{{ number_format((int) ($kpi['pending_payment'] ?? 0), 0, ',', '.') }}</div>
            <div class="kpi-card__label">Belum lunas</div>
            <span class="kpi-card__foot">Tindak lanjuti <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg></span>
        </a>
    </section>

    {{-- ═══════════════ TREND + OCCUPANCY ═══════════════ --}}
    <section class="dash-bento" aria-label="Tren dan okupansi">
        <div class="dash-card">
            <div class="dash-card__head">
                <div>
                    <p class="dash-card__eyebrow">Analitik 7 Hari</p>
                    <h2 class="dash-card__title">Okupansi &amp; pendapatan</h2>
                    <p class="dash-card__sub">Pergerakan harian selama sepekan terakhir</p>
                </div>
                <div class="trend-legend" aria-hidden="true">
                    <span><i class="swatch-occ"></i>Okupansi</span>
                    <span><i class="swatch-rev"></i>Pendapatan</span>
                </div>
            </div>

            <div class="trend-chart">
                @if($trend->isNotEmpty())
                    <svg viewBox="0 0 {{ $chartW }} {{ $chartH }}" role="img" aria-label="Grafik okupansi dan pendapatan tujuh hari terakhir">
                        <defs>
                            <linearGradient id="revArea" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0" stop-color="#de4a2c" stop-opacity=".32"/>
                                <stop offset="1" stop-color="#de4a2c" stop-opacity="0"/>
                            </linearGradient>
                        </defs>
                        @foreach([0, 25, 50, 75, 100] as $tick)
                            @php
                                $gridY = $padT + $plotH - (($plotH * $tick) / 100);
                            @endphp
                            <line x1="{{ $padL }}" y1="{{ $gridY }}" x2="{{ $chartW - $padR }}" y2="{{ $gridY }}" stroke="#e8e8e1" stroke-width="1" stroke-dasharray="{{ $tick === 0 ? '' : '3 5' }}"/>
                            <text x="{{ $padL - 8 }}" y="{{ $gridY + 3 }}" text-anchor="end" font-size="9" font-family="Instrument Sans, sans-serif" fill="#90958b">{{ $tick }}%</text>
                        @endforeach

                        @if($revenueArea)
                            <polygon points="{{ $revenueArea }}" fill="url(#revArea)"/>
                            <polyline points="{{ $revenuePolyline }}" fill="none" stroke="#de4a2c" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                        @endif

                        @foreach($chartPoints as $p)
                            <rect x="{{ $p['barX'] }}" y="{{ $p['barY'] }}" width="{{ $p['barW'] }}" height="{{ $p['barH'] }}" rx="{{ min(5, $p['barW'] / 2) }}" fill="{{ $p['occ'] >= 80 ? '#131512' : ($p['occ'] >= 50 ? '#6a6f66' : '#d8d8d0') }}">
                                <title>{{ $p['date'] }} · Okupansi {{ $p['occ'] }}% · Pendapatan Rp {{ number_format($p['revenue'], 0, ',', '.') }}</title>
                            </rect>
                            @if($p['revenue'] > 0)
                                <circle cx="{{ $p['revX'] }}" cy="{{ $p['revY'] }}" r="3.4" fill="#ffffff" stroke="#de4a2c" stroke-width="2">
                                    <title>{{ $p['date'] }} · Pendapatan Rp {{ number_format($p['revenue'], 0, ',', '.') }}</title>
                                </circle>
                            @endif
                            <text x="{{ $p['cx'] }}" y="{{ $chartH - 12 }}" text-anchor="middle" font-size="9.5" font-weight="600" font-family="Instrument Sans, sans-serif" fill="#90958b">{{ $p['date'] }}</text>
                        @endforeach
                    </svg>
                @else
                    <div class="dash-empty">
                        <p>Belum ada data tren untuk ditampilkan.</p>
                    </div>
                @endif
            </div>

            <div class="trend-stats">
                <div class="trend-stat">
                    <div class="trend-stat__label">Pendapatan 7 hari</div>
                    <div class="trend-stat__value">Rp {{ number_format($weekRevenue, 0, ',', '.') }}</div>
                    <div class="trend-stat__hint">Akumulasi seluruh pos</div>
                </div>
                <div class="trend-stat">
                    <div class="trend-stat__label">Rata-rata okupansi</div>
                    <div class="trend-stat__value">{{ number_format($avgOcc, 1, ',', '.') }}%</div>
                    <div class="trend-stat__hint">7 hari terakhir</div>
                </div>
                <div class="trend-stat">
                    <div class="trend-stat__label">Puncak okupansi</div>
                    <div class="trend-stat__value">{{ $bestDay ? number_format((float) $bestDay['occ'], 1, ',', '.') . '%' : '—' }}</div>
                    <div class="trend-stat__hint">{{ $bestDay['date'] ?? 'Belum ada data' }}</div>
                </div>
            </div>
        </div>

        <aside class="dash-card occ-card" aria-label="Okupansi dan pendapatan hari ini">
            <div class="occ-card__inner">
                <div class="dash-card__head" style="padding: 0; align-items: flex-start;">
                    <div>
                        <p class="dash-card__eyebrow">Hari Ini</p>
                        <h2 class="dash-card__title">Okupansi kamar</h2>
                    </div>
                    <span class="occ-card__live"><i></i>Live</span>
                </div>

                <div class="occ-gauge">
                    <svg class="occ-ring" viewBox="0 0 140 140" role="img" aria-label="Okupansi {{ $occ }}%">
                        <circle class="occ-ring__track" cx="70" cy="70" r="{{ $ringRadius }}"/>
                        <circle class="occ-ring__value" cx="70" cy="70" r="{{ $ringRadius }}"
                                stroke-dasharray="{{ number_format($ringCircumference, 2, '.', '') }}"
                                stroke-dashoffset="{{ number_format($ringOffset, 2, '.', '') }}"
                                transform="rotate(-90 70 70)"/>
                        <text x="70" y="68" text-anchor="middle" font-size="22" font-family="Bricolage Grotesque, Inter, sans-serif" font-weight="800" fill="#f3f3ef">{{ rtrim(rtrim(number_format($occ, 1, '.', ''), '0'), '.') }}%</text>
                        <text x="70" y="84" text-anchor="middle" font-size="8.5" font-family="Instrument Sans, sans-serif" font-weight="600" letter-spacing="1.4" fill="rgba(243,243,239,.55)">TERISI</text>
                    </svg>
                    <div>
                        <div class="occ-gauge__pct">{{ rtrim(rtrim(number_format($occ, 1, '.', ''), '0'), '.') }}<small>%</small></div>
                        <p class="occ-gauge__caption">
                            <strong>{{ $occupiedRooms }}</strong> dari <strong>{{ $totalRooms }}</strong> kamar terisi.<br>
                            {{ $availableRooms }} kamar masih tersedia.
                        </p>
                    </div>
                </div>

                <div class="occ-revenue">
                    <div>
                        <div class="occ-revenue__label">Pendapatan hari ini</div>
                        <div class="occ-revenue__value">Rp {{ number_format((float) ($kpi['total_rev_today'] ?? 0), 0, ',', '.') }}</div>
                    </div>
                    <span class="occ-revenue__note">Semua pos</span>
                </div>

                <div class="occ-metrics">
                    <div class="occ-metric">
                        <div class="occ-metric__label">ADR</div>
                        <div class="occ-metric__value">Rp {{ number_format((float) ($kpi['adr'] ?? 0), 0, ',', '.') }}</div>
                    </div>
                    <div class="occ-metric">
                        <div class="occ-metric__label">RevPAR</div>
                        <div class="occ-metric__value">Rp {{ number_format((float) ($kpi['revpar'] ?? 0), 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </aside>
    </section>

    {{-- ═══════════════ ROLE TEAM WIDGETS ═══════════════ --}}
    @if(!empty($roleMetrics))
        <section aria-label="Ringkasan tim operasional">
            <div class="team-grid">
                @foreach($roleMetrics as $roleKey => $cards)
                    @php
                        $cfg = $teamConfig[$roleKey] ?? [
                            'title' => ucfirst(str_replace('_', ' ', $roleKey)),
                            'sub' => 'Ringkasan operasional',
                            'route' => null,
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10"/>',
                            'labels' => [],
                        ];
                        $isMoneyCard = in_array($roleKey, ['acc'], true);
                        $metricCount = count($cards);
                    @endphp
                    @if($cfg['route'])
                        <a href="{{ $rt($cfg['route']) }}" class="team-card">
                    @else
                        <div class="team-card">
                    @endif
                        <div class="team-card__head">
                            <span class="team-card__icon" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">{!! $cfg['icon'] !!}</svg>
                            </span>
                            <div>
                                <div class="team-card__name">{{ $cfg['title'] }}</div>
                                <div class="team-card__sub">{{ $cfg['sub'] }}</div>
                            </div>
                        </div>
                        <div class="team-card__metrics {{ $metricCount <= 2 ? 'team-card__metrics--two' : '' }}">
                            @foreach($cards as $metricKey => $metricValue)
                                <div>
                                    <div class="team-metric__value {{ $isMoneyCard ? 'team-metric__value--money' : '' }}">{{ $formatMetric($metricKey, $metricValue) }}</div>
                                    <div class="team-metric__label">{{ $cfg['labels'][$metricKey] ?? ucfirst(str_replace('_', ' ', $metricKey)) }}</div>
                                </div>
                            @endforeach
                        </div>
                    @if($cfg['route'])
                        </a>
                    @else
                        </div>
                    @endif
                @endforeach
            </div>
        </section>
    @endif

    {{-- ═══════════════ PENDING APPROVALS ═══════════════ --}}
    @if($pendingApprovals->isNotEmpty())
        <section class="dash-card" aria-labelledby="approvals-title">
            <div class="dash-card__head" style="padding-bottom: 16px; align-items: center;">
                <div>
                    <p class="dash-card__eyebrow">Perlu Perhatian</p>
                    <h2 class="dash-card__title" id="approvals-title">Menunggu persetujuan</h2>
                </div>
                <span class="dash-card__sub" style="margin: 0;">{{ $pendingApprovals->count() }} permintaan</span>
            </div>
            <div style="padding: 0 24px 22px;">
                <div class="approval-list">
                    @foreach($pendingApprovals as $approval)
                        <div class="approval-item">
                            <div>
                                <p class="approval-item__title">{{ $approval->action_type ?? 'Permintaan persetujuan' }}</p>
                                <p class="approval-item__meta">
                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    Diajukan {{ $approval->created_at?->diffForHumans() }}
                                </p>
                            </div>
                            <div class="approval-item__actions">
                                <form method="POST" action="{{ route('panel.approvals.approve', $approval->id) }}">
                                    @csrf
                                    <button type="submit" class="approval-btn approval-btn--yes">Setujui</button>
                                </form>
                                <form method="POST" action="{{ route('panel.approvals.reject', $approval->id) }}">
                                    @csrf
                                    <button type="submit" class="approval-btn approval-btn--no">Tolak</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ═══════════════ TODAY'S MOVEMENTS ═══════════════ --}}
    @php
        $arrivals = collect($kpi['arrivals_list'] ?? []);
        $departures = collect($kpi['departures_list'] ?? []);
    @endphp
    <section class="movement-grid" aria-label="Pergerakan tamu hari ini">
        {{-- Arrivals --}}
        <div class="movement-card">
            <div class="movement-card__head">
                <div class="movement-card__title-wrap">
                    <span class="movement-card__icon movement-card__icon--in" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12h18M13 6l6 6-6 6"/></svg>
                    </span>
                    <h2 class="movement-card__title">Kedatangan hari ini</h2>
                    <span class="movement-card__count">{{ $arrivals->count() }}</span>
                </div>
                <a href="{{ $rt('panel.fo.arrivals') }}" class="dash-link">Lihat semua <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg></a>
            </div>

            @if($arrivals->isNotEmpty())
                <ul class="movement-list">
                    @foreach($arrivals->take(5) as $r)
                        @php
                            $guestName = $r->primaryGuest?->full_name ?? 'Tamu';
                            $initials = collect(explode(' ', $guestName))->filter()->take(2)->map(fn ($w) => strtoupper(mb_substr($w, 0, 1)))->implode('');
                            $initials = $initials ?: 'T';
                        @endphp
                        <li class="movement-row">
                            <span class="movement-avatar" aria-hidden="true">{{ $initials }}</span>
                            <div class="movement-info">
                                <p class="movement-name">{{ $guestName }}</p>
                                <p class="movement-meta"><code>{{ $r->ref }}</code><span>·</span><span>Menunggu check-in</span></p>
                            </div>
                            <a href="{{ route('panel.fo.reservations.show', $r->id) }}" class="movement-action">Buka</a>
                        </li>
                    @endforeach
                </ul>
                <div class="movement-card__foot">
                    <a href="{{ $rt('panel.fo.arrivals') }}" class="dash-link" style="padding: 0;">Kelola kedatangan <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg></a>
                </div>
            @else
                <div class="dash-empty">
                    <span class="dash-empty__icon" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </span>
                    <h3>Belum ada kedatangan</h3>
                    <p>Daftar tamu yang dijadwalkan check-in hari ini akan muncul di sini.</p>
                    <a href="{{ $rt('panel.fo.reservations.create') }}" class="dash-link">Buat reservasi baru</a>
                </div>
            @endif
        </div>

        {{-- Departures --}}
        <div class="movement-card">
            <div class="movement-card__head">
                <div class="movement-card__title-wrap">
                    <span class="movement-card__icon movement-card__icon--out" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12H3M11 18l-6-6 6-6"/></svg>
                    </span>
                    <h2 class="movement-card__title">Keberangkatan hari ini</h2>
                    <span class="movement-card__count">{{ $departures->count() }}</span>
                </div>
                <a href="{{ $rt('panel.fo.departures') }}" class="dash-link">Lihat semua <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg></a>
            </div>

            @if($departures->isNotEmpty())
                <ul class="movement-list">
                    @foreach($departures->take(5) as $r)
                        @php
                            $guestName = $r->primaryGuest?->full_name ?? 'Tamu';
                            $initials = collect(explode(' ', $guestName))->filter()->take(2)->map(fn ($w) => strtoupper(mb_substr($w, 0, 1)))->implode('');
                            $initials = $initials ?: 'T';
                            $balance = (float) $r->balance;
                        @endphp
                        <li class="movement-row">
                            <span class="movement-avatar movement-avatar--out" aria-hidden="true">{{ $initials }}</span>
                            <div class="movement-info">
                                <p class="movement-name">{{ $guestName }}</p>
                                <p class="movement-meta"><code>{{ $r->ref }}</code><span>·</span><span>{{ $balance > 0 ? 'Masih ada tagihan' : 'Siap check-out' }}</span></p>
                            </div>
                            <span class="movement-balance {{ $balance > 0 ? 'movement-balance--due' : 'movement-balance--clear' }}">Rp {{ number_format($balance, 0, ',', '.') }}</span>
                            <a href="{{ route('panel.fo.reservations.show', $r->id) }}" class="movement-action">Buka</a>
                        </li>
                    @endforeach
                </ul>
                <div class="movement-card__foot">
                    <a href="{{ $rt('panel.fo.departures') }}" class="dash-link" style="padding: 0;">Kelola keberangkatan <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg></a>
                </div>
            @else
                <div class="dash-empty">
                    <span class="dash-empty__icon" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                    <h3>Tidak ada keberangkatan</h3>
                    <p>Semua tamu yang dijadwalkan check-out hari ini akan tampil di daftar ini.</p>
                    <a href="{{ $rt('panel.fo.in-house') }}" class="dash-link">Lihat tamu in-house</a>
                </div>
            @endif
        </div>
    </section>

    {{-- ═══════════════ MODULE DIRECTORY ═══════════════ --}}
    @if(!empty($modules))
        <section class="directory" id="module-directory" aria-labelledby="directory-title">
            <div class="directory__head">
                <div>
                    <p class="dash-card__eyebrow">Akses Cepat</p>
                    <h2 class="dash-card__title" id="directory-title">Semua modul</h2>
                    <p class="dash-card__sub">{{ count($modules) }} fitur tersedia untuk peran Anda · cari atau pilih kategori</p>
                </div>
                <div class="directory__search">
                    <label for="moduleSearch" class="sr-only">Cari modul</label>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="search" id="moduleSearch" placeholder="Cari modul, mis. reservasi…" autocomplete="off" data-module-search>
                </div>
            </div>

            <div class="directory__filters" role="group" aria-label="Filter kategori modul">
                <button type="button" class="directory__filter is-active" data-module-filter="all" aria-pressed="true">Semua kategori</button>
                @foreach($clusters as $clusterName => $items)
                    <button type="button" class="directory__filter" data-module-filter="{{ $clusterName }}" aria-pressed="false">{{ $clusterName }}</button>
                @endforeach
            </div>

            <div class="directory__body">
                @foreach($clusters as $clusterName => $items)
                    <div class="module-group" data-module-group data-cluster="{{ $clusterName }}">
                        <div class="module-group__head">
                            <h3 class="module-group__title">{{ $clusterName }}</h3>
                            <span class="module-group__line" aria-hidden="true"></span>
                            <span class="module-group__count">{{ $items->count() }} modul</span>
                        </div>
                        <div class="module-grid">
                            @foreach($items as $m)
                                @php
                                    $labelText = html_entity_decode((string) $m['label'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
                                    $descText = html_entity_decode((string) ($m['desc'] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                                    $searchText = mb_strtolower($labelText . ' ' . $descText . ' ' . $clusterName);
                                    $color = $m['color'] ?? 'slate';
                                @endphp
                                <a href="{{ $rt($m['route']) }}" class="module-tile"
                                   data-module-card
                                   data-cluster="{{ $clusterName }}"
                                   data-search="{{ $searchText }}">
                                    <span class="module-tile__icon" aria-hidden="true">
                                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">{!! $m['icon'] !!}</svg>
                                    </span>
                                    <span class="module-tile__text">
                                        <span class="module-tile__label">{{ $labelText }}</span>
                                        <span class="module-tile__desc">{{ $descText }}</span>
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                <div class="dash-empty" id="moduleEmpty" hidden style="padding: 40px 16px 24px;">
                    <span class="dash-empty__icon" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </span>
                    <h3>Modul tidak ditemukan</h3>
                    <p>Coba kata kunci lain atau pilih kategori “Semua kategori”.</p>
                </div>
            </div>

            <p class="directory__count" id="moduleCount" aria-live="polite">Menampilkan {{ count($modules) }} modul</p>
        </section>
    @endif
</div>
@endsection

@push('scripts')
<script nonce="{{ $cspNonce ?? '' }}">
(function () {
    var root = document.getElementById('module-directory');
    if (!root) return;

    var cards = Array.prototype.slice.call(root.querySelectorAll('[data-module-card]'));
    var groups = Array.prototype.slice.call(root.querySelectorAll('[data-module-group]'));
    var filters = Array.prototype.slice.call(root.querySelectorAll('[data-module-filter]'));
    var search = root.querySelector('[data-module-search]');
    var empty = document.getElementById('moduleEmpty');
    var countEl = document.getElementById('moduleCount');
    var activeCluster = 'all';

    function applyModuleFilter() {
        var query = (search && search.value ? search.value : '').trim().toLowerCase();
        var visible = 0;

        groups.forEach(function (group) {
            var groupVisible = 0;
            var groupCards = Array.prototype.slice.call(group.querySelectorAll('[data-module-card]'));
            groupCards.forEach(function (card) {
                var clusterMatch = activeCluster === 'all' || card.getAttribute('data-cluster') === activeCluster;
                var text = card.getAttribute('data-search') || '';
                var searchMatch = !query || text.indexOf(query) !== -1;
                var show = clusterMatch && searchMatch;
                card.hidden = !show;
                if (show) {
                    groupVisible += 1;
                    visible += 1;
                }
            });
            group.hidden = groupVisible === 0;
        });

        if (empty) empty.hidden = visible !== 0;
        if (countEl) {
            countEl.textContent = visible === 0
                ? 'Tidak ada modul yang cocok'
                : 'Menampilkan ' + visible + ' dari ' + cards.length + ' modul';
        }
    }

    filters.forEach(function (button) {
        button.addEventListener('click', function () {
            activeCluster = button.getAttribute('data-module-filter') || 'all';
            filters.forEach(function (other) {
                var isActive = other === button;
                other.classList.toggle('is-active', isActive);
                other.setAttribute('aria-pressed', isActive ? 'true' : 'false');
            });
            applyModuleFilter();
        });
    });

    if (search) {
        search.addEventListener('input', applyModuleFilter);
    }
})();
</script>
@endpush
