# Feature Completion Matrix — HotelHub (2026-11-14)

Branch `audit/phase1-inventory`, suite sqlite: **614 passed, 2 failed (PropertySwitch — middleware file milik agen concurrent, tidak boleh disentuh), 1 skipped, 275831 assertions**.
Bank ide: **120.000 ide unik** (120 fitur × 1000, ID `HHX-*`) di `docs/roadmap/ideas/` (15 file per domain) + 1.200 ide format detail di `1200_DEVELOPMENT_IDEAS.md`.
MySQL 8.4 (`hotel_test`): **608 passed, 8 failed (6 AdminPanel pra-ada + 2 PropertySwitch terblokir)**.

| Domain | Status | Bukti |
|---|---|---|
| FO Reservasi | ✅ done+tested | ReservationFlow/CheckInOut/Filter/BookingEngine tests |
| Night Audit | ✅ done+tested | NightAuditServiceTest |
| Cashier Shift | ✅ done+tested | CashierShiftTest + ReportTest |
| Kiosk/E-Reg/DigitalKey/OOO/TapeChart/AI-assign | 🟡 fungsional, tanpa test khusus | route+service ada; test = follow-up HH |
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
| Security P0 | ✅ fixed+tested | SecurityP0FixesTest (3), SecurityP0Round2Test (4), TwoFactorThrottleTest (1) |
| AI BYOK + budget/audit | ✅ slice baru | AiUsageTracker + ConciergeService gate + test |
| ComfyUI/Wan render pipeline | ✅ slice baru (butuh GPU host user) | ComfyUIImageService + RenderRoomImageJob + Http::fake test |
| UI redesign enterprise | ⏳ belum mulai | diblokir: 109 file view dirty milik agen concurrent; StaticBladeAuditTest menjaga no-placeholder |
| Mass-assignment audit menyeluruh | ⏳ terjadwal | pola $guarded=['id'] + FormRequest; butuh audit per-Request |
| License Host-spoof hardening | ⏳ terjadwal | file terkait dirty milik agen concurrent — tidak disentuh |

Catatan: file dirty agen concurrent (109 file, `git status`) tidak disentuh sama sekali.
Stash `stash@{0}` (WIP main) tetap utuh.
