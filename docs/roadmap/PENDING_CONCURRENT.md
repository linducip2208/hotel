# Pending Integration — perubahan di file milik agen concurrent

Status: **SELESAI (2026-12-16)** — 109 file dirty sudah di-merge ke `main`,
dan seluruh item yang sebelumnya tertunda sudah diterapkan + diuji.

## 1. BookingEngineController — fallback availability OOO
`app/Http/Controllers/Public/BookingEngineController.php` sudah memfilter
`fo_status != out_of_order` **dan** `hk_status != out_of_order` pada fallback
hitungan kamar. Diverifikasi lewat `BookingEngineFlowTest`.

## 2. KioskController publik — check-in, lookup, receipt
`app/Http/Controllers/Public/KioskController.php`:
- `checkin()` memakai `$reservation->property_id` (bukan `app('current_property')`),
  status kanonis `checked_in`, update kamar `fo_status = 'occupied'` dengan guard `room_id`.
- `lookup()` dan `printReceipt()` memakai resolver properti aman
  (`current_property` bila ter-bind, fallback properti aktif pertama) sehingga
  tidak 500 saat route publik tanpa middleware `property`.
- Diverifikasi lewat `KioskFlowTest` (termasuk test tanpa binding
  `current_property`).

## 3. ResolveCurrentProperty — property switch
`app/Http/Middleware/ResolveCurrentProperty.php` menghormati
`session('current_property_id')` untuk `super_owner`/`manager` (atau user tanpa
`property_id`), sementara user yang ter-scope tetap dipaksa ke propertinya.
`PropertySwitchTest`: 4 passed.

## 4. License host-spoof hardening
- Ditambahkan `app/Support/LocalDevBypass.php`: bypass host lokal
  (`localhost`, `127.0.0.1`, `*.test`, `*.localhost`) **hanya** di environment
  `local`/`testing`, tidak pernah di production/staging.
- `RequirePair`, `EnsureLicenseValid`, `InjectLicenseStatus` memakai helper ini.
- `WizardController` menolak seluruh aksi setup (`connection-check`, `pair`,
  `property`, `createAdmin`) setelah instalasi selesai (403) untuk mencegah
  pembuatan admin/properti liar.
- Diverifikasi lewat `LicenseHostSpoofTest` (5 passed).

## 5. Reservation — snapshot komisi travel agent
- Migration `2026_12_16_000001_add_commission_snapshot_to_reservations_table.php`
  menambah `commission_pct` dan `commission_amount` nullable.
- `Reservation` `$fillable` + casts ditambah; `ReservationService::create()`
  menyimpan snapshot dari `TravelAgent::default_commission_pct` saat booking dibuat.
- `TravelAgentService::commissionFor()` dan `productionReport()` memprioritaskan
  snapshot (fallback ke persentase agen saat ini untuk data lama).
- Diverifikasi lewat `TravelAgentCommissionTest` (termasuk perubahan persentase
  agen setelah booking).
