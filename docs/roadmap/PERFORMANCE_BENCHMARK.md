# Performance Benchmark Core — HotelHub (2026-12-16)

Benchmark p50/p95/p99 formal untuk halaman publik inti dan agregasi dashboard
7 hari. Dijalankan di MySQL lokal (`hotel_main`, environment `local`), 20 iterasi
terukur + 3 pemanasan per skenario, budget p95 2000 ms.

Perintah:

```bash
php artisan benchmark:core --iterations=20 --warmup=3 --budget=2000
# atau output mesin:
php artisan benchmark:core --iterations=20 --warmup=3 --budget=2000 --json
```

Hasil (2026-12-16, driver: mysql, env: local):

| Skenario | p50 (ms) | p95 (ms) | p99 (ms) | min (ms) | max (ms) | Status |
|---|---:|---:|---:|---:|---:|---|
| GET / | 94.16 | 113.58 | 114.66 | 79.93 | 114.66 | PASS |
| GET /rooms | 76.40 | 95.50 | 102.12 | 60.26 | 102.12 | PASS |
| dashboard 7-day aggregate | 14.13 | 19.14 | 21.07 | 12.50 | 21.07 | PASS |

Catatan:
- Angka ini adalah baseline lokal (single-node MySQL di mesin pengembang), bukan
  jaminan SLA produksi; jalankan ulang di host target sebelum go-live.
- Budget default 2000 ms sengaja longgar agar tidak flaky di CI; command
  mengembalikan exit code failure bila ada skenario `ok=false` atau p95 > budget.
- Test regresi `BenchmarkCoreCommandTest` memastikan command berjalan di CI
  (1 iterasi, budget longgar) tanpa menjadikan timing sebagai test flaky.
