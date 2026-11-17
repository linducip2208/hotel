# Pending Integration — perubahan di file milik agen concurrent

File-file ini sedang dimodifikasi agen lain (109 file dirty). Perbaikan di bawah
sudah diterapkan di worktree TAPI SENGAJA TIDAK DI-COMMIT untuk menghindari
konflik. Terapkan ulang setelah integrasi branch concurrent selesai.

## 1. app/Http/Controllers/Public/BookingEngineController.php (~baris 316)
Fungsi: hitung ketersediaan fallback saat baris inventory belum ada.
Tambahkan filter hk_status (OOO tercatat di hk_status, bukan fo_status):

```php
return (int) Room::where('property_id', $propertyId)
    ->where('room_type_id', $roomTypeId)
    ->where('is_active', true)
    ->where('fo_status', '!=', 'out_of_order')
    ->where('hk_status', '!=', 'out_of_order')   // <-- TAMBAHKAN
    ->count();
```

## 2. app/Http/Controllers/Public/KioskController.php — checkin()
- Ganti `app('current_property')->id` dengan `$reservation->property_id`
  (route /kiosk/* tanpa middleware property → 500 bila belum ter-bind).
- Status `in_house` → `checked_in` (kanonis).
- Update kamar: `fo_status = 'occupied'` (bukan `hk_status = 'occupied'`),
  dengan guard `if ($rr->room_id)`.

## 3. app/Http/Middleware/ResolveCurrentProperty.php (DIBLOKIR — jangan sentuh)
PropertySwitchTest 2 gagal karena middleware memaksa user ber-property_id
kembali ke propertinya sendiri, mengabaikan session switch yang sah untuk
role super_owner/manager. Perbaikan (oleh pemilik file):
```php
$user = $request->user();
if ($user && session()->has('current_property_id')) {
    $target = Property::find(session('current_property_id'));
    if ($target && ($user->property_id === null
        || $user->hasAnyRole(['super_owner', 'manager'])
        || $target->id === $user->property_id)) {
        // hormati session switch
    }
}
```
Detail ekspektasi lihat tests/Feature/PropertySwitchTest.php.

## 4. app/Http/Controllers/Panel/Compliance/LicenseController.php (DIBLOKIR)
Host-spoof hardening untuk bypass localhost + exempt path — menunggu pemilik file.

## 5. app/Models/Reservation.php (DIBLOKIR — $fillable & komisi snapshot)
- Tambah `commission_pct`, `commission_amount` + simpan snapshot saat
  TravelAgentService::productionReport dipakai (hindari retroaktivitas).
- Catatan: mass-assignment audit sudah membuktikan pola aman; hanya tambah kolom.
