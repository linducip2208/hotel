# Implementation Priority — HotelHub (P0 → P3)

## P0 — Security & financial integrity (kerjakan dulu, blokir rilis bila gagal)
1. Tenant isolation: perbaiki InitializeTenancy (auth check + tanpa global DB swap di job) + test cross-tenant.
2. IdempotencyKey: unique constraint + lock + scope tenant/user + test replay.
3. TenantDatabaseManager: whitelist nama DB `/^[a-z0-9_]+$/` + test SQLi.
4. License bypass review: Host-spoof guard untuk /setup /__pair /health + test.
5. Reservation overlap: SELECT ... FOR UPDATE / exclusion + concurrent test.
6. JournalPoster: balance check debit=kredit, double-post guard + reconciliation test.
7. Webhook HMAC: verifikasi signature + replay window (sudah ada, tambah regression test).
8. 2FA throttle/lockout.

## P1 — Core PMS & revenue correctness
- Night Audit rollover, Cashier Shift close, OOO blocking availability, E-Reg signature flow.
- ARI sync conflict resolution, parity alert → auto-suggest, override/stop-sell.
- Dynamic pricing rules audit, forecast accuracy MAPE tracking.
- AR/AP aging, TB/P&L/BS quarter-close, bank auto-match precision.

## P2 — Ops excellence + AI + image-gen
- HK auto-assign tuning, inspection scoring, minibar auto-charge on checkout.
- Concierge WA + review reply (BYOK budget + approval), revenue agent 7-day batch.
- ComfyUI/Wan pipeline: queue render, approval, media library, cost tracking (butuh GPU host user).
- Report builder, guest journey funnel, SIPGAR export, flash report scheduler.

## P3 — Scale & delight
- PWA mobile HK/maintenance, offline queue, push.
- PSEO 1M pages sharding, IndexNow batching, schema coverage.
- Gamification, kids club, fleet tracking deluxe.

## Aturan integrasi (7 agen integrasi)
- Satu fitur = satu branch `feat/HH-xxxx-*` dari `audit/phase1-inventory`.
- File ownership eksplisit per agen; tidak ada 2 agen menyentuh file sama tanpa koordinasi.
- Setiap slice: DB->Model->Service->Policy->Controller/API->UI->Test->Docs. Tanpa placeholder.
- Dilarang melemahkan/menyembunyikan test gagal. Jalankan suite sebelum & sesudah.
