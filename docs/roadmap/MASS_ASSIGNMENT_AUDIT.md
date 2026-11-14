# Mass-Assignment & Authorization Audit (2026-11-14)

## Temuan
- 35 FormRequest di `app/Http/Requests/**` semuanya `authorize(): return true`.
- Mayoritas model memakai `protected $guarded = ['id']` (tanpa `$fillable` eksplisit).

## Verdict: pola by-design, BUKAN kerentanan aktif
1. Otorisasi ditegakkan di **route middleware**, bukan Request:
   - `routes/portal.php:148` — grup `panel`: `['license','auth','property']`.
   - `routes/api.php:42` — grup `v1`: `['license','auth:sanctum','throttle:api']`.
   - + middleware `role`/`permission` (Spatie) per rute sensitif.
2. `FormRequest::authorize() = true` + `rules()` untuk validasi adalah pola Laravel standar
   ketika auth sudah di middleware. Mengubah 35 Request sekaligus tanpa cakupan test
   per-rute justru berisiko memblokir alur operasional yang sah — TIDAK dilakukan.
3. `$guarded = ['id']` aman selama input selalu melalui `$request->validated()`.
   Risiko sisa hanya bila ada controller memakai `$request->all()` langsung ke `::create()`.

## Perintah verifikasi (dijalankan)
- `grep ::create($request->all / ->fill($request->all) app/Http/Controllers -r` → **no match**.
- Sampel jalur finansial `JournalController@store:void` → memakai `$request->validate([...])`
  + Deskripsi/akun dilewatkan eksplisit ke `JournalPoster::post()` (bukan mass-create dari input),
  + `void()` memakai `$request->user()->can('acc.journal.void')` + scope `current_property`,
  + jurnal posted immutable (void via status, bukan edit lines).

## Follow-up (HH, bukan P0)
- Audit per-rute: pastikan setiap rute POST/PUT/DELETE sensitif punya middleware `role`/`permission` eksplisit.
- Pertimbangkan `$fillable` eksplisit pada model finansial (JournalEntry, FolioPayment, Deposit) sebagai hardening.
