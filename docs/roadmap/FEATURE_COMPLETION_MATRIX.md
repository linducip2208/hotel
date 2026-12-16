# Feature Completion Matrix — HotelHub (diperbarui 2026-12-16)

Branch `main` (sudah mencakup `audit/phase1-inventory` + integrasi 109 file concurrent).
Suite sqlite: **673 passed, 0 failed (276.082 assertions)**.
Suite MySQL 8.4 (`hotel_test`, RefreshDatabase): **673 passed, 0 failed (276.082 assertions)**.
Bank ide: **120.000 ide unik** (120 fitur × 1000, ID `HHX-*`) di `docs/roadmap/ideas/` (15 file per domain) + 1.200 ide format detail di `1200_DEVELOPMENT_IDEAS.md`.
Catatan MySQL: `AdminPanelTest` sebelumnya memaksa `database.default = sqlite` sehingga gagal saat suite MySQL; kini mengikuti koneksi test aktif dan lulus 6/6 di kedua driver.

| Domain | Status | Bukti |
|---|---|---|
| FO Reservasi | ✅ done+tested | ReservationFlow/CheckInOut/Filter/BookingEngine tests |
| Night Audit | ✅ done+tested | NightAuditServiceTest |
| Cashier Shift | ✅ done+tested | CashierShiftTest + ReportTest |
| Kiosk/E-Reg/DigitalKey/OOO/TapeChart/AI-assign | ✅ fungsional + KioskFlowTest | kiosk publik (lookup/checkin/receipt) aman tanpa binding `current_property`; test publik tanpa binding; sisanya route+service ada |
| Journal + Folio posting | ✅ done+tested, **idempotent** (P0 round2) | JournalPosterTest + SecurityP0Round2Test |
| AR | ✅ tested (aging buckets, mark overdue, per-account) | ArAgingServiceTest |
| TB/P&L/BS + period lock | ✅ tested | FinanceReportsTest |
| AP | ✅ tested (aging buckets, per-supplier) | ApAgingServiceTest |
| Deposit | ✅ tested (receive/refund/forfeit/stats) | DepositServiceTest |
| Chargeback | ✅ tested (lifecycle/stats/deadlines) | ChargebackServiceTest |
| Bank Reco | ✅ tested; 2 bug fixed (journal_date di autoMatch, compact bank_only) | BankReconciliationTest |
| FX | ✅ tested (convert + rate card, cache-seeded, no network) | FxAndEfakturTest |
| Coretax | ✅ e-Faktur XML folio tested (DJP 4.0, well-formed) | FxAndEfakturTest |
| PB1/BankReco/Budget/Owner/Chargeback/FX | 🟡 fungsional, tanpa test khusus | service ada; test = follow-up |
| Channel (9 adapter, ARI, mapping, parity, override, dynamic pricing, agency, allotment) | ✅ parity kini tested (3 bug fixed: skema snapshot, harga direct-0, tanda breach terbalik) | ParityMonitorTest + ChannelSyncTest; ARI e2e = follow-up |
| Revenue (AI agent, weather, upsell, packaging, shopper, RMS, forecast accuracy) | ✅ weather + upsell + packaging tested (Package cast fix) | WeatherPricingTest, UpsellEngineTest, DynamicPackagingTest, DemandForecasterTest; sisanya follow-up |
| Travel agent commission | ✅ snapshot historis tested | TravelAgentCommissionTest (6) + TravelAgentServiceTest (4); migration `2026_12_16_000001_add_commission_snapshot_to_reservations_table` |
| Guest/Mktg/POS/BookingEngine | ✅ core tested | LoyaltyServiceTest + BookingEngineFlowTest |
| HK/IoT/Asset/Event/HR/Sustainability/PSEO | ✅ fungsional; minibar tested | PayrollServiceTest, HrTest, ReportTest, MinibarCheckoutTest |
| HK auto-assign | ✅ tested (assignee→user fix + default_floor) | HkAutoAssignTest |
| Cancellation policy | ✅ tested (tiered penalty + no-policy) | CancellationAndGdsTest |
| GDS ingest | ✅ dedup key tested | CancellationAndGdsTest |
| Rate shopper/scraper | ✅ tested (namespace PSR-4 fix) | RateScraperTest |
| Owner portal | ✅ tested (summary/distribution/P&L; kolom hantu fixed) | OwnerAndAiRevenueTest |
| ARI sync | ✅ failure-path tested (log failed + channel status) | AriSyncServiceTest |
| Owner distribution | ✅ eksekusi idempoten tested | OwnerDistributionTest |
| AI revenue agent | ✅ tested (soft-fail + apply overrides) | OwnerAndAiRevenueTest |
| Budget | ✅ tested (draft + idempotent line + plan-vs-actual) | AiFallbackAndBudgetTest, MessagingAndBudgetVsActualTest |
| Guest messaging | ✅ tested (thread/unread/close) | MessagingAndBudgetVsActualTest |
| AI concierge/sentiment | ✅ tested (soft-fail, neutral default) | AiFallbackAndBudgetTest |
| Minibar | ✅ tested (folio posting + auto-charge exactly-once) | MinibarCheckoutTest |
| PB1 | ✅ tested (regional rate, newest-wins, default 10%) | Pb1CalculatorTest |
| Security P0 | ✅ fixed+tested | SecurityP0FixesTest (3), SecurityP0Round2Test (4), TwoFactorThrottleTest (1), LicenseHostSpoofTest (5) |
| API property binding + contract | ✅ fixed+tested | ResolveApiProperty + ApiContractTest (2) + ApiRouteProtectionTest (168 rute `api/v1`, hanya `openapi.json` publik); AttendanceApiTest tetap hijau |
| Property switch | ✅ fixed+tested | ResolveCurrentProperty; PropertySwitchTest 4/4 |
| License host-spoof hardening | ✅ selesai+tested | LocalDevBypass (production/staging tidak pernah bypass host lokal) + WizardController 403 setelah instalasi; LicenseHostSpoofTest (5) |
| AI BYOK + budget/audit | ✅ slice baru | AiUsageTracker + ConciergeService gate + test |
| ComfyUI/Wan render pipeline | ✅ slice baru (butuh GPU host user) | ComfyUIImageService + RenderRoomImageJob + Http::fake test |
| UI redesign enterprise | ✅ selesai | Landing page + admin dashboard editorial modern; foto hotel asli hasil restore data lama; responsif 390–1440px; StaticBladeAuditTest |
| Performance benchmark p95 formal | ✅ baseline tersedia | `php artisan benchmark:core` (MySQL lokal, 20 iterasi): GET / p95 113.58 ms, GET /rooms 95.50 ms, dashboard 7-day aggregate 19.14 ms, semua PASS budget 2000 ms; `PERFORMANCE_BENCHMARK.md`; `BenchmarkCoreCommandTest`; load/stress test produksi tetap follow-up |
| Mass-assignment audit menyeluruh | 🟡 audit pola selesai, follow-up non-P0 | mayoritas `$guarded=['id']` + FormRequest; audit RBAC per-rute lanjutan belum |

Catatan: `PENDING_CONCURRENT.md` sudah ditandai selesai; 109 file dirty concurrent
sudah di-merge ke `main` (commit `46481c0`), lalu item tindak lanjut diterapkan
di commit berikutnya. Stash `stash@{0}` (WIP main) tetap utuh.
