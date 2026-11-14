# Master Feature Inventory — HotelHub (Audit 2026-11-14, branch audit/phase1-inventory)

Skala: 215 controllers, 232 models, 100 migrations, 396 Blade, 128 services, 13 jobs, 11 middleware, 1167 route matches, 45 test files.
Metode: 6 auditor paralel (FO, Finance, Channel/Revenue, Guest/Mktg/POS, Ops/IoT/HR, Security/SaaS). Klasifikasi A–G.

## A — Fully implemented + tested
- Reservasi end-to-end (ReservationController panel+API, ReservationService/Pricing/Availability, ReservationFlow/CheckInOut/Filter/BookingEngine tests)
- Night Audit (NightAuditController panel+API, NightAuditService+JournalPoster, NightAuditServiceTest)
- Cashier Shift (ShiftController, CashierShiftService, CashierShiftTest + ReportTest)
- Journal (JournalController, JournalPoster, JournalPosterTest + PanelHttpFlowsTest)
- Loyalty (LoyaltyController panel+API, LoyaltyServiceTest)
- Booking engine public (BookingEngineController + AvailabilityWidget + iCal, BookingEngineFlowTest)
- Payroll (PayrollService, PayrollServiceTest), Flash Report (DailyFlashService, ReportTest)

## B — Implemented, incomplete (no dedicated test / thin layer)
FO: Tape Chart (reuse calendar endpoint, no dedicated test), E-Registration (2 varian + public link, no test), Digital Key (PIN via LockService, no model/test sendiri), AI Room Assignment (service+test parsial), OOO (CRUD minimal), Kiosk (public+panel wired, no test).
Finance: COA, Coretax/e-Faktur (service lengkap, hanya PpnCalculatorTest), Bank Reco, Owner Portal, Deposit, Chargeback, FX (service ada, test G).
Channel/Revenue: channel dashboard, VCC, GDS, AI revenue agent, weather pricing, overbooking, competitor intel, RMS forecast, forecast accuracy.
Guest/Mktg/POS: cross-property (reuse Guest+Property), WA concierge, survey, social poster, hotel ads, metasearch, abandoned cart, multi-currency, KDS, QR menu.

## C — Implemented but not integrated / partial backend
- AR/AP/TB/P&L/Balance Sheet: controller+model+migration+Blade ada, tanpa service & test khusus (ReportController alias AccReportController).
- Budget: model+migration+Blade, tanpa service/test.
- HQ Dashboard: tanpa controller khusus (hanya Admin DashboardController).
- Channel Mix Report: tanpa report khusus (hanya ChannelController dashboard/parity).
- IndexNow: service-only. Robots: via pseo.php tanpa controller khusus.

## D — UI exists, backend thin
- PB1: via TaxConfigController + folio category, Pb1Rate model, Pb1Calculator — tanpa Blade khusus.
- Survey panel Blade tidak ditemukan di glob (cek manual).
- AbandonedCart: tanpa panel UI (recovery via public link).

## E — Documented but not implemented
- Tidak ditemukan klaim fiktif besar; docs/00-24 selaras dengan kode. Kandidat: sebagian klaim "AI Concierge + Review Reply" hanya satu Blade + service (perlu verifikasi depth).

## F — Broken / insecure (temuan audit keamanan, file:line)
1. InitializeTenancy.php:49-54 — X-Tenant-ID/session tanpa auth check + DB default diganti global (96) → risiko cross-tenant.
2. IdempotencyKey.php:23-40 — check-then-insert tanpa lock/unique, key global tanpa tenant scope.
3. TenantDatabaseManager.php:43,117 — CREATE/DROP DATABASE interpolasi → butuh whitelist /^[a-z0-9_]+$/.
4. Mass-assignment: mayoritas $guarded=['id'] → andalkan FormRequest authorize (audit Store/UpdateReservationRequest).
5. RequirePair 62-64 + EnsureLicenseValid 88-90 — localhost bypass + /setup /__pair /health exempt → pastikan Host spoof-proof di prod.
6. TwoFactorChallengeController.php:32 — tanpa rate-limit/lockout visible.
7. CSP img-src 'self' data: saja vs klaim Unsplash/Picsum → image break atau godaan longgarkan CSP.
8. Telemetry LicenseManager 126-131 kirim rooms/bookings/users → butuh consent doc.

## G — Missing enterprise capability (prioritas implementasi)
- Test khusus: AR/AP/TB/P&L/BS, Coretax e2e, Bank Reco, Owner, Deposit, Chargeback, FX, Parity/ARI/VCC/GDS/Upsell, Guest/Mktg/POS (selain Loyalty/BookingEngine).
- Policy classes: app/Policies kosong → otorisasi hanya middleware+FormRequest.
- Dashboard HQ multi-property, channel-mix report, currency-rate persistence, SocialPost/HotelAd/MetasearchPerformance model.
- ComfyUI/Wan image pipeline (diminta user): belum ada — direncanakan di OPS track (HH-1121..HH-1200).

## Lampiran bukti per domain
Lihat subagent reports (6 sesi): FO ses_e2598d4eeffe3, Finance ses_e2598d4d5ffe, Channel ses_e2598d4d4ffe, Guest/Mktg/POS ses_e2598d4caffei, Ops/IoT/HR ses_e2598d4c9ffe, Security ses_e2598d4c8ffe.
Counts: routes 1167, controllers 215, models 232, migrations 100, blade 396, tests 45, services 128, jobs 13, middleware 11.
