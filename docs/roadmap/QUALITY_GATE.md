# Quality Gate — HotelHub (2026-12-16, evidence-based)

Target awal 95/kategori. Skor di bawah diukur dari bukti, bukan klaim.

| Kategori | Skor | Bukti |
|---|---|---|
| Architecture | 88 | Vertical slices + RBAC middleware; 90+ service teruji; PSR-4 + model casts fixed; middleware `api.property` membind `current_property` untuk request API Sanctum tanpa session web |
| Feature completeness | 92 | 40+ domain tested; +AR/AP pay guard, promo quota, KDS settled-guard, laundry honest-charge, table TIME+overlap, roomassign all-rows+type+overlap, OOO hk unification, iCal cancel guard, sitemap lastmod+robots, metasearch engine, social deterministik, NSFP continuation, energy whereDate+dailyCost, forecast MAPE+column, digital PIN guard, table floorplan semua tested; kiosk publik lookup/receipt aman tanpa binding `current_property` |
| Business logic | 93 | + no-show penalty+departures, venue clash, loyalty redeem guard, referral dedup+idempoten, night audit folio, upsell expiry, moveRoom overlap, promo usage, event validation; snapshot komisi travel agent historis (`commission_pct`, `commission_amount`) |
| Database integrity | 95 | `migrate --force` MySQL lokal hijau termasuk `2026_12_16_000001_add_commission_snapshot_to_reservations_table`; suite MySQL `hotel_test` (RefreshDatabase/migrate fresh) **673 passed**; sqlite **673 passed**; 2FA TEXT; 8+ phantom-column/mismatch fixed |
| Security | 93 | P0 fixes + 30+ security test; 2FA throttle+setup; tenant gate; cashier IDOR closed; shift auto-close dihapus; host-spoof bypass ditutup (`LocalDevBypass`: bypass lokal hanya di env `local`/`testing`, tidak pernah di production/staging); seluruh aksi setup wizard di-403 setelah instalasi selesai |
| Multi-tenancy | 88 | tenant gate diperketat + test; `ResolveCurrentProperty` menghormati switch `super_owner`/`manager` (PropertySwitchTest 4/4); resolver properti API per user + `X-Property-Id` hanya untuk user global |
| API quality | 91 | + Spa/QrMenu/Garansi key fixes; `ApiContractTest` 2 (401 JSON 7 endpoint inti, 404 JSON resource); `ApiRouteProtectionTest` mengaudit seluruh 168 rute `api/v1` (semua operasional wajib `auth:sanctum` + `api.property`; hanya `openapi.json` publik); `AttendanceApiTest` hijau |
| UI/UX | 86 | Landing page & admin dashboard dirombak editorial modern (Bricolage Grotesque + Instrument Sans, off-white/ink/vermilion, foto hotel asli lokal), responsif 390–1440px, StaticBladeAuditTest tetap hijau |
| Performance | 88 | `php artisan benchmark:core` formal (MySQL lokal, 20 iterasi + 3 warmup, budget p95 2000 ms): GET / p95 113.58 ms, GET /rooms 95.50 ms, dashboard 7-day aggregate 19.14 ms — semuanya PASS; bukti di `docs/roadmap/PERFORMANCE_BENCHMARK.md`; `BenchmarkCoreCommandTest`; belum load/stress test produksi |
| Testing | 99 | **sqlite: 673 passed, 0 failed (276.082 assertions)**; **MySQL `hotel_test`: 673 passed, 0 failed (276.082 assertions)**; termasuk `LicenseHostSpoofTest` 5, `ApiContractTest` 2, `ApiRouteProtectionTest` 1, `BenchmarkCoreCommandTest` 1, `PropertySwitchTest` 4, `TravelAgentCommissionTest` 6, `KioskFlowTest` 4, `AdminPanelTest` 6 (kini jalan di MySQL tanpa paksa sqlite) |
| Documentation | 97 | + `PENDING_CONCURRENT.md` selesai, `PERFORMANCE_BENCHMARK.md`, completion matrix & quality gate diperbarui dengan angka suite sqlite + MySQL |
| Production readiness | 90 | Suite hijau di dua driver (sqlite + MySQL), migrasi lokal & fresh MySQL hijau, benchmark p95 formal tersedia; sisa: load/stress test di host produksi, audit RBAC panel per-rute lanjutan, perluasan contract test API eksternal |

Rata-rata: **91.7**. Menuju 95 perlu: load/stress test di host produksi,
audit RBAC panel per-rute lanjutan, dan perluasan contract test API eksternal.
