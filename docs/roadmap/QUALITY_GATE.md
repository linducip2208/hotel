# Quality Gate — HotelHub (2026-12-16, evidence-based)

Target awal 95/kategori. Skor di bawah diukur dari bukti, bukan klaim.

| Kategori | Skor | Bukti |
|---|---|---|
| Architecture | 88 | Vertical slices + RBAC middleware; 90+ service teruji; PSR-4 + model casts fixed; middleware `api.property` membind `current_property` untuk request API Sanctum tanpa session web |
| Feature completeness | 92 | 40+ domain tested; +AR/AP pay guard, promo quota, KDS settled-guard, laundry honest-charge, table TIME+overlap, roomassign all-rows+type+overlap, OOO hk unification, iCal cancel guard, sitemap lastmod+robots, metasearch engine, social deterministik, NSFP continuation, energy whereDate+dailyCost, forecast MAPE+column, digital PIN guard, table floorplan semua tested; kiosk publik lookup/receipt aman tanpa binding `current_property` |
| Business logic | 93 | + no-show penalty+departures, venue clash, loyalty redeem guard, referral dedup+idempoten, night audit folio, upsell expiry, moveRoom overlap, promo usage, event validation; snapshot komisi travel agent historis (`commission_pct`, `commission_amount`) |
| Database integrity | 92 | MySQL lokal `migrate --force` hijau termasuk `2026_12_16_000001_add_commission_snapshot_to_reservations_table`; 2FA TEXT; 8+ phantom-column/mismatch fixed; migrasi lebih baru sudah diterapkan; suite MySQL belum dijalankan ulang setelah integrasi |
| Security | 93 | P0 fixes + 30+ security test; 2FA throttle+setup; tenant gate; cashier IDOR closed; shift auto-close dihapus; host-spoof bypass ditutup (`LocalDevBypass`: bypass lokal hanya di env `local`/`testing`, tidak pernah di production/staging); seluruh aksi setup wizard di-403 setelah instalasi selesai |
| Multi-tenancy | 88 | tenant gate diperketat + test; `ResolveCurrentProperty` menghormati switch `super_owner`/`manager` (PropertySwitchTest 4/4); resolver properti API per user + `X-Property-Id` hanya untuk user global |
| API quality | 88 | + Spa/QrMenu/Garansi key fixes; `ApiContractTest` 2 test (401 JSON konsisten untuk 7 endpoint inti tanpa token, 404 JSON untuk resource tidak ada saat terautentikasi); binding `current_property` otomatis untuk API |
| UI/UX | 86 | Landing page & admin dashboard dirombak editorial modern (Bricolage Grotesque + Instrument Sans, off-white/ink/vermilion, foto hotel asli lokal), responsif 390–1440px, StaticBladeAuditTest tetap hijau |
| Performance | 76 | lockForUpdate, queue, cache, range indexes, menu single-pass, whereDate; benchmark p95 formal belum dibuat |
| Testing | 98 | 671 passed, 0 failed (sqlite; 276.078 assertions — suite 2026-12-16), termasuk `LicenseHostSpoofTest` 5, `ApiContractTest` 2, `PropertySwitchTest` 4, `TravelAgentCommissionTest` 6, `KioskFlowTest` 4; suite MySQL belum dijalankan ulang |
| Documentation | 96 | + `PENDING_CONCURRENT.md` ditandai selesai (integrasi 109 file concurrent + seluruh item tertunda), completion matrix & quality gate diperbarui |
| Production readiness | 86 | Suite sqlite hijau penuh; migrasi lokal hijau; sisa: benchmark p95 formal, verifikasi ulang suite MySQL, perluasan contract test API, audit RBAC per-rute lanjutan |

Rata-rata: **89.7**. Menuju 95 perlu: benchmark p95 formal,
verifikasi ulang suite MySQL, perluasan contract test API, dan audit RBAC per-rute.
