# 1200 Development Ideas — HotelHub

> Generated 2026-11-14. 15 domain x 80 ide = 1200. Setiap ide unik (ID HH-0001..HH-1200).
> Format per ide: domain, feature, deskripsi, business value, technical, dependencies, complexity, priority, acceptance, test.

## Ringkasan per domain

- **FO Front Office / PMS**: 80 ide (HH-0001..HH-0080) — fitur: Reservasi, Tape Chart, Night Audit, E-Registration, Digital Key, AI Room Assignment, Cashier Shift, OOO, Kiosk
- **HK Housekeeping**: 80 ide (HH-0081..HH-0160) — fitur: HK Board, Auto-Assign, Inspection, Minibar, Lost & Found, Linen, Keycard
- **CH Channel Manager & OTA**: 80 ide (HH-0161..HH-0240) — fitur: Adapters, ARI Sync, Rate Mapping, Channel Dashboard, VCC, GDS, Parity Monitor, Rate Override, Dynamic Pricing, Agency, Allotment
- **RV Revenue Management**: 80 ide (HH-0241..HH-0320) — fitur: AI Revenue Agent, Weather Pricing, Pricing Calendar, Upsell, Overbooking, Packaging, Rate Shopper, Competitor Intel, RMS Forecast, Forecast Accuracy
- **BE Booking Engine & Web**: 80 ide (HH-0321..HH-0400) — fitur: Public Website, Abandoned Cart, Multi-Currency, Widgets, iCal
- **POS POS & F&B**: 80 ide (HH-0401..HH-0480) — fitur: Multi-Outlet, KDS, QR Menu, Table Reservation, Menu Engineering, Laundry POS
- **FIN Finance & Accounting**: 80 ide (HH-0481..HH-0560) — fitur: COA, Journal, AR, AP, TB, P&L, Balance Sheet, Coretax, PB1, Bank Reco, Budget, Owner Portal, Deposit, Chargeback, FX
- **GR Guest & CRM**: 80 ide (HH-0561..HH-0640) — fitur: Guest 360, LTV/RFM, Loyalty, Preference Learning, Cross-Property, Portal, Concierge WA, Survey
- **MKT Marketing**: 80 ide (HH-0641..HH-0720) — fitur: WA Blast, Drip, Referral, Review Aggregator, Social Poster, Hotel Ads, Metasearch, Blog
- **IOT IoT & Smart Room**: 80 ide (HH-0721..HH-0800) — fitur: Devices, Device Control, Energy Monitoring, Energy Saving, Auto Welcome, Carbon
- **AM Asset & Maintenance**: 80 ide (HH-0801..HH-0880) — fitur: Asset Registry, PM Scheduler, Work Orders, Vendor
- **EV Event & Facility**: 80 ide (HH-0881..HH-0960) — fitur: Wedding/Event, Banquet, Kids Club, Spa, Parking, Fleet
- **HR HR & Staff**: 80 ide (HH-0961..HH-1040) — fitur: Directory, Attendance, Payroll, Leave, Performance, Shift, Gamification
- **SEC Security & Compliance**: 80 ide (HH-1041..HH-1120) — fitur: Incident, License Permit, Privacy, Audit Log, WNA, RBAC, 2FA, Webhooks, Idempotency
- **OPS SaaS & Platform**: 80 ide (HH-1121..HH-1200) — fitur: Multi-Tenant, Subscription, License v3, Telemetry, AI BYOK, Reporting, PSEO, i18n, Image Gen (ComfyUI/Wan)

## Legenda complexity: XS=<0.5d, S=1-2d, M=3-5d, L=1-2w, XL=3w+ | Priority: P0 security/financial-critical, P1 revenue/core-PMS, P2 ops/AI, P3 nice-to-have


## FO — Front Office / PMS (80 ide)

### HH-0001 [FO • Reservasi • Automation] (complexity S, P1-high)
- **Deskripsi:** Reservasi — Automation #1: Otomatisasi workflow + scheduler + queue job diterapkan pada Reservasi (Front Office / PMS).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0002 [FO • Tape Chart • AI Intelligence] (complexity M, P1-high)
- **Deskripsi:** Tape Chart — AI Intelligence #1: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Tape Chart (Front Office / PMS).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0003 [FO • Night Audit • Predictive Analytics] (complexity L, P1-high)
- **Deskripsi:** Night Audit — Predictive Analytics #1: Model forecast (MAPE/bias tracking) diterapkan pada Night Audit (Front Office / PMS).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0004 [FO • E-Registration • BI Dashboard] (complexity XL, P1-high)
- **Deskripsi:** E-Registration — BI Dashboard #1: Agregat read-model + cache diterapkan pada E-Registration (Front Office / PMS).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0005 [FO • Digital Key • UX Improvement] (complexity XS, P1-high)
- **Deskripsi:** Digital Key — UX Improvement #1: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Digital Key (Front Office / PMS).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0006 [FO • AI Room Assignment • Integration] (complexity S, P1-high)
- **Deskripsi:** AI Room Assignment — Integration #1: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada AI Room Assignment (Front Office / PMS).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0007 [FO • Cashier Shift • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Cashier Shift — Security Hardening #1: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Cashier Shift (Front Office / PMS).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0008 [FO • OOO • Performance] (complexity L, P1-high)
- **Deskripsi:** OOO — Performance #1: Index DB + eager loading + cache + queue diterapkan pada OOO (Front Office / PMS).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0009 [FO • Kiosk • Mobile] (complexity XL, P1-high)
- **Deskripsi:** Kiosk — Mobile #1: API Sanctum + responsive Blade / PWA diterapkan pada Kiosk (Front Office / PMS).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0010 [FO • Reservasi • Monetization] (complexity XS, P1-high)
- **Deskripsi:** Reservasi — Monetization #2: Pricing/upsell baru diterapkan pada Reservasi (Front Office / PMS).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0011 [FO • Tape Chart • Automation] (complexity S, P1-high)
- **Deskripsi:** Tape Chart — Automation #2: Otomatisasi workflow + scheduler + queue job diterapkan pada Tape Chart (Front Office / PMS).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0012 [FO • Night Audit • AI Intelligence] (complexity M, P1-high)
- **Deskripsi:** Night Audit — AI Intelligence #2: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Night Audit (Front Office / PMS).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0013 [FO • E-Registration • Predictive Analytics] (complexity L, P1-high)
- **Deskripsi:** E-Registration — Predictive Analytics #2: Model forecast (MAPE/bias tracking) diterapkan pada E-Registration (Front Office / PMS).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0014 [FO • Digital Key • BI Dashboard] (complexity XL, P1-high)
- **Deskripsi:** Digital Key — BI Dashboard #2: Agregat read-model + cache diterapkan pada Digital Key (Front Office / PMS).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0015 [FO • AI Room Assignment • UX Improvement] (complexity XS, P1-high)
- **Deskripsi:** AI Room Assignment — UX Improvement #2: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada AI Room Assignment (Front Office / PMS).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0016 [FO • Cashier Shift • Integration] (complexity S, P1-high)
- **Deskripsi:** Cashier Shift — Integration #2: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Cashier Shift (Front Office / PMS).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0017 [FO • OOO • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** OOO — Security Hardening #2: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada OOO (Front Office / PMS).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0018 [FO • Kiosk • Performance] (complexity L, P1-high)
- **Deskripsi:** Kiosk — Performance #2: Index DB + eager loading + cache + queue diterapkan pada Kiosk (Front Office / PMS).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0019 [FO • Reservasi • Mobile] (complexity XL, P1-high)
- **Deskripsi:** Reservasi — Mobile #3: API Sanctum + responsive Blade / PWA diterapkan pada Reservasi (Front Office / PMS).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0020 [FO • Tape Chart • Monetization] (complexity XS, P1-high)
- **Deskripsi:** Tape Chart — Monetization #3: Pricing/upsell baru diterapkan pada Tape Chart (Front Office / PMS).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0021 [FO • Night Audit • Automation] (complexity S, P2-medium)
- **Deskripsi:** Night Audit — Automation #3: Otomatisasi workflow + scheduler + queue job diterapkan pada Night Audit (Front Office / PMS).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0022 [FO • E-Registration • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** E-Registration — AI Intelligence #3: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada E-Registration (Front Office / PMS).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0023 [FO • Digital Key • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Digital Key — Predictive Analytics #3: Model forecast (MAPE/bias tracking) diterapkan pada Digital Key (Front Office / PMS).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0024 [FO • AI Room Assignment • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** AI Room Assignment — BI Dashboard #3: Agregat read-model + cache diterapkan pada AI Room Assignment (Front Office / PMS).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0025 [FO • Cashier Shift • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Cashier Shift — UX Improvement #3: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Cashier Shift (Front Office / PMS).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0026 [FO • OOO • Integration] (complexity S, P2-medium)
- **Deskripsi:** OOO — Integration #3: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada OOO (Front Office / PMS).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0027 [FO • Kiosk • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Kiosk — Security Hardening #3: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Kiosk (Front Office / PMS).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0028 [FO • Reservasi • Performance] (complexity L, P2-medium)
- **Deskripsi:** Reservasi — Performance #4: Index DB + eager loading + cache + queue diterapkan pada Reservasi (Front Office / PMS).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0029 [FO • Tape Chart • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** Tape Chart — Mobile #4: API Sanctum + responsive Blade / PWA diterapkan pada Tape Chart (Front Office / PMS).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0030 [FO • Night Audit • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** Night Audit — Monetization #4: Pricing/upsell baru diterapkan pada Night Audit (Front Office / PMS).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0031 [FO • E-Registration • Automation] (complexity S, P2-medium)
- **Deskripsi:** E-Registration — Automation #4: Otomatisasi workflow + scheduler + queue job diterapkan pada E-Registration (Front Office / PMS).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0032 [FO • Digital Key • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** Digital Key — AI Intelligence #4: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Digital Key (Front Office / PMS).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0033 [FO • AI Room Assignment • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** AI Room Assignment — Predictive Analytics #4: Model forecast (MAPE/bias tracking) diterapkan pada AI Room Assignment (Front Office / PMS).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0034 [FO • Cashier Shift • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** Cashier Shift — BI Dashboard #4: Agregat read-model + cache diterapkan pada Cashier Shift (Front Office / PMS).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0035 [FO • OOO • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** OOO — UX Improvement #4: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada OOO (Front Office / PMS).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0036 [FO • Kiosk • Integration] (complexity S, P2-medium)
- **Deskripsi:** Kiosk — Integration #4: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Kiosk (Front Office / PMS).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0037 [FO • Reservasi • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Reservasi — Security Hardening #5: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Reservasi (Front Office / PMS).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0038 [FO • Tape Chart • Performance] (complexity L, P2-medium)
- **Deskripsi:** Tape Chart — Performance #5: Index DB + eager loading + cache + queue diterapkan pada Tape Chart (Front Office / PMS).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0039 [FO • Night Audit • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** Night Audit — Mobile #5: API Sanctum + responsive Blade / PWA diterapkan pada Night Audit (Front Office / PMS).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0040 [FO • E-Registration • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** E-Registration — Monetization #5: Pricing/upsell baru diterapkan pada E-Registration (Front Office / PMS).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0041 [FO • Digital Key • Automation] (complexity S, P2-medium)
- **Deskripsi:** Digital Key — Automation #5: Otomatisasi workflow + scheduler + queue job diterapkan pada Digital Key (Front Office / PMS).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0042 [FO • AI Room Assignment • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** AI Room Assignment — AI Intelligence #5: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada AI Room Assignment (Front Office / PMS).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0043 [FO • Cashier Shift • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Cashier Shift — Predictive Analytics #5: Model forecast (MAPE/bias tracking) diterapkan pada Cashier Shift (Front Office / PMS).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0044 [FO • OOO • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** OOO — BI Dashboard #5: Agregat read-model + cache diterapkan pada OOO (Front Office / PMS).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0045 [FO • Kiosk • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Kiosk — UX Improvement #5: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Kiosk (Front Office / PMS).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0046 [FO • Reservasi • Integration] (complexity S, P2-medium)
- **Deskripsi:** Reservasi — Integration #6: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Reservasi (Front Office / PMS).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0047 [FO • Tape Chart • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Tape Chart — Security Hardening #6: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Tape Chart (Front Office / PMS).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0048 [FO • Night Audit • Performance] (complexity L, P2-medium)
- **Deskripsi:** Night Audit — Performance #6: Index DB + eager loading + cache + queue diterapkan pada Night Audit (Front Office / PMS).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0049 [FO • E-Registration • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** E-Registration — Mobile #6: API Sanctum + responsive Blade / PWA diterapkan pada E-Registration (Front Office / PMS).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0050 [FO • Digital Key • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** Digital Key — Monetization #6: Pricing/upsell baru diterapkan pada Digital Key (Front Office / PMS).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0051 [FO • AI Room Assignment • Automation] (complexity S, P2-medium)
- **Deskripsi:** AI Room Assignment — Automation #6: Otomatisasi workflow + scheduler + queue job diterapkan pada AI Room Assignment (Front Office / PMS).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0052 [FO • Cashier Shift • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** Cashier Shift — AI Intelligence #6: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Cashier Shift (Front Office / PMS).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0053 [FO • OOO • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** OOO — Predictive Analytics #6: Model forecast (MAPE/bias tracking) diterapkan pada OOO (Front Office / PMS).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0054 [FO • Kiosk • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** Kiosk — BI Dashboard #6: Agregat read-model + cache diterapkan pada Kiosk (Front Office / PMS).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0055 [FO • Reservasi • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Reservasi — UX Improvement #7: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Reservasi (Front Office / PMS).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0056 [FO • Tape Chart • Integration] (complexity S, P3-low)
- **Deskripsi:** Tape Chart — Integration #7: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Tape Chart (Front Office / PMS).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0057 [FO • Night Audit • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Night Audit — Security Hardening #7: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Night Audit (Front Office / PMS).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0058 [FO • E-Registration • Performance] (complexity L, P3-low)
- **Deskripsi:** E-Registration — Performance #7: Index DB + eager loading + cache + queue diterapkan pada E-Registration (Front Office / PMS).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0059 [FO • Digital Key • Mobile] (complexity XL, P3-low)
- **Deskripsi:** Digital Key — Mobile #7: API Sanctum + responsive Blade / PWA diterapkan pada Digital Key (Front Office / PMS).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0060 [FO • AI Room Assignment • Monetization] (complexity XS, P3-low)
- **Deskripsi:** AI Room Assignment — Monetization #7: Pricing/upsell baru diterapkan pada AI Room Assignment (Front Office / PMS).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0061 [FO • Cashier Shift • Automation] (complexity S, P3-low)
- **Deskripsi:** Cashier Shift — Automation #7: Otomatisasi workflow + scheduler + queue job diterapkan pada Cashier Shift (Front Office / PMS).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0062 [FO • OOO • AI Intelligence] (complexity M, P3-low)
- **Deskripsi:** OOO — AI Intelligence #7: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada OOO (Front Office / PMS).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0063 [FO • Kiosk • Predictive Analytics] (complexity L, P3-low)
- **Deskripsi:** Kiosk — Predictive Analytics #7: Model forecast (MAPE/bias tracking) diterapkan pada Kiosk (Front Office / PMS).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0064 [FO • Reservasi • BI Dashboard] (complexity XL, P3-low)
- **Deskripsi:** Reservasi — BI Dashboard #8: Agregat read-model + cache diterapkan pada Reservasi (Front Office / PMS).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0065 [FO • Tape Chart • UX Improvement] (complexity XS, P3-low)
- **Deskripsi:** Tape Chart — UX Improvement #8: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Tape Chart (Front Office / PMS).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0066 [FO • Night Audit • Integration] (complexity S, P3-low)
- **Deskripsi:** Night Audit — Integration #8: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Night Audit (Front Office / PMS).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0067 [FO • E-Registration • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** E-Registration — Security Hardening #8: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada E-Registration (Front Office / PMS).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0068 [FO • Digital Key • Performance] (complexity L, P3-low)
- **Deskripsi:** Digital Key — Performance #8: Index DB + eager loading + cache + queue diterapkan pada Digital Key (Front Office / PMS).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0069 [FO • AI Room Assignment • Mobile] (complexity XL, P3-low)
- **Deskripsi:** AI Room Assignment — Mobile #8: API Sanctum + responsive Blade / PWA diterapkan pada AI Room Assignment (Front Office / PMS).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0070 [FO • Cashier Shift • Monetization] (complexity XS, P3-low)
- **Deskripsi:** Cashier Shift — Monetization #8: Pricing/upsell baru diterapkan pada Cashier Shift (Front Office / PMS).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0071 [FO • OOO • Automation] (complexity S, P3-low)
- **Deskripsi:** OOO — Automation #8: Otomatisasi workflow + scheduler + queue job diterapkan pada OOO (Front Office / PMS).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0072 [FO • Kiosk • AI Intelligence] (complexity M, P3-low)
- **Deskripsi:** Kiosk — AI Intelligence #8: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Kiosk (Front Office / PMS).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0073 [FO • Reservasi • Predictive Analytics] (complexity L, P3-low)
- **Deskripsi:** Reservasi — Predictive Analytics #9: Model forecast (MAPE/bias tracking) diterapkan pada Reservasi (Front Office / PMS).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0074 [FO • Tape Chart • BI Dashboard] (complexity XL, P3-low)
- **Deskripsi:** Tape Chart — BI Dashboard #9: Agregat read-model + cache diterapkan pada Tape Chart (Front Office / PMS).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0075 [FO • Night Audit • UX Improvement] (complexity XS, P3-low)
- **Deskripsi:** Night Audit — UX Improvement #9: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Night Audit (Front Office / PMS).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0076 [FO • E-Registration • Integration] (complexity S, P3-low)
- **Deskripsi:** E-Registration — Integration #9: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada E-Registration (Front Office / PMS).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0077 [FO • Digital Key • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Digital Key — Security Hardening #9: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Digital Key (Front Office / PMS).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0078 [FO • AI Room Assignment • Performance] (complexity L, P3-low)
- **Deskripsi:** AI Room Assignment — Performance #9: Index DB + eager loading + cache + queue diterapkan pada AI Room Assignment (Front Office / PMS).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0079 [FO • Cashier Shift • Mobile] (complexity XL, P3-low)
- **Deskripsi:** Cashier Shift — Mobile #9: API Sanctum + responsive Blade / PWA diterapkan pada Cashier Shift (Front Office / PMS).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0080 [FO • OOO • Monetization] (complexity XS, P3-low)
- **Deskripsi:** OOO — Monetization #9: Pricing/upsell baru diterapkan pada OOO (Front Office / PMS).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.


## HK — Housekeeping (80 ide)

### HH-0081 [HK • HK Board • AI Intelligence] (complexity M, P1-high)
- **Deskripsi:** HK Board — AI Intelligence #1: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada HK Board (Housekeeping).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0082 [HK • Auto-Assign • Predictive Analytics] (complexity L, P1-high)
- **Deskripsi:** Auto-Assign — Predictive Analytics #1: Model forecast (MAPE/bias tracking) diterapkan pada Auto-Assign (Housekeeping).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0083 [HK • Inspection • BI Dashboard] (complexity XL, P1-high)
- **Deskripsi:** Inspection — BI Dashboard #1: Agregat read-model + cache diterapkan pada Inspection (Housekeeping).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0084 [HK • Minibar • UX Improvement] (complexity XS, P1-high)
- **Deskripsi:** Minibar — UX Improvement #1: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Minibar (Housekeeping).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0085 [HK • Lost & Found • Integration] (complexity S, P1-high)
- **Deskripsi:** Lost & Found — Integration #1: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Lost & Found (Housekeeping).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0086 [HK • Linen • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Linen — Security Hardening #1: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Linen (Housekeeping).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0087 [HK • Keycard • Performance] (complexity L, P1-high)
- **Deskripsi:** Keycard — Performance #1: Index DB + eager loading + cache + queue diterapkan pada Keycard (Housekeeping).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0088 [HK • HK Board • Mobile] (complexity XL, P1-high)
- **Deskripsi:** HK Board — Mobile #2: API Sanctum + responsive Blade / PWA diterapkan pada HK Board (Housekeeping).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0089 [HK • Auto-Assign • Monetization] (complexity XS, P1-high)
- **Deskripsi:** Auto-Assign — Monetization #2: Pricing/upsell baru diterapkan pada Auto-Assign (Housekeeping).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0090 [HK • Inspection • Automation] (complexity S, P1-high)
- **Deskripsi:** Inspection — Automation #2: Otomatisasi workflow + scheduler + queue job diterapkan pada Inspection (Housekeeping).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0091 [HK • Minibar • AI Intelligence] (complexity M, P1-high)
- **Deskripsi:** Minibar — AI Intelligence #2: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Minibar (Housekeeping).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0092 [HK • Lost & Found • Predictive Analytics] (complexity L, P1-high)
- **Deskripsi:** Lost & Found — Predictive Analytics #2: Model forecast (MAPE/bias tracking) diterapkan pada Lost & Found (Housekeeping).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0093 [HK • Linen • BI Dashboard] (complexity XL, P1-high)
- **Deskripsi:** Linen — BI Dashboard #2: Agregat read-model + cache diterapkan pada Linen (Housekeeping).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0094 [HK • Keycard • UX Improvement] (complexity XS, P1-high)
- **Deskripsi:** Keycard — UX Improvement #2: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Keycard (Housekeeping).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0095 [HK • HK Board • Integration] (complexity S, P1-high)
- **Deskripsi:** HK Board — Integration #3: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada HK Board (Housekeeping).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0096 [HK • Auto-Assign • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Auto-Assign — Security Hardening #3: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Auto-Assign (Housekeeping).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0097 [HK • Inspection • Performance] (complexity L, P1-high)
- **Deskripsi:** Inspection — Performance #3: Index DB + eager loading + cache + queue diterapkan pada Inspection (Housekeeping).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0098 [HK • Minibar • Mobile] (complexity XL, P1-high)
- **Deskripsi:** Minibar — Mobile #3: API Sanctum + responsive Blade / PWA diterapkan pada Minibar (Housekeeping).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0099 [HK • Lost & Found • Monetization] (complexity XS, P1-high)
- **Deskripsi:** Lost & Found — Monetization #3: Pricing/upsell baru diterapkan pada Lost & Found (Housekeeping).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0100 [HK • Linen • Automation] (complexity S, P1-high)
- **Deskripsi:** Linen — Automation #3: Otomatisasi workflow + scheduler + queue job diterapkan pada Linen (Housekeeping).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0101 [HK • Keycard • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** Keycard — AI Intelligence #3: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Keycard (Housekeeping).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0102 [HK • HK Board • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** HK Board — Predictive Analytics #4: Model forecast (MAPE/bias tracking) diterapkan pada HK Board (Housekeeping).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0103 [HK • Auto-Assign • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** Auto-Assign — BI Dashboard #4: Agregat read-model + cache diterapkan pada Auto-Assign (Housekeeping).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0104 [HK • Inspection • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Inspection — UX Improvement #4: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Inspection (Housekeeping).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0105 [HK • Minibar • Integration] (complexity S, P2-medium)
- **Deskripsi:** Minibar — Integration #4: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Minibar (Housekeeping).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0106 [HK • Lost & Found • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Lost & Found — Security Hardening #4: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Lost & Found (Housekeeping).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0107 [HK • Linen • Performance] (complexity L, P2-medium)
- **Deskripsi:** Linen — Performance #4: Index DB + eager loading + cache + queue diterapkan pada Linen (Housekeeping).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0108 [HK • Keycard • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** Keycard — Mobile #4: API Sanctum + responsive Blade / PWA diterapkan pada Keycard (Housekeeping).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0109 [HK • HK Board • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** HK Board — Monetization #5: Pricing/upsell baru diterapkan pada HK Board (Housekeeping).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0110 [HK • Auto-Assign • Automation] (complexity S, P2-medium)
- **Deskripsi:** Auto-Assign — Automation #5: Otomatisasi workflow + scheduler + queue job diterapkan pada Auto-Assign (Housekeeping).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0111 [HK • Inspection • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** Inspection — AI Intelligence #5: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Inspection (Housekeeping).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0112 [HK • Minibar • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Minibar — Predictive Analytics #5: Model forecast (MAPE/bias tracking) diterapkan pada Minibar (Housekeeping).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0113 [HK • Lost & Found • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** Lost & Found — BI Dashboard #5: Agregat read-model + cache diterapkan pada Lost & Found (Housekeeping).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0114 [HK • Linen • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Linen — UX Improvement #5: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Linen (Housekeeping).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0115 [HK • Keycard • Integration] (complexity S, P2-medium)
- **Deskripsi:** Keycard — Integration #5: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Keycard (Housekeeping).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0116 [HK • HK Board • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** HK Board — Security Hardening #6: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada HK Board (Housekeeping).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0117 [HK • Auto-Assign • Performance] (complexity L, P2-medium)
- **Deskripsi:** Auto-Assign — Performance #6: Index DB + eager loading + cache + queue diterapkan pada Auto-Assign (Housekeeping).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0118 [HK • Inspection • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** Inspection — Mobile #6: API Sanctum + responsive Blade / PWA diterapkan pada Inspection (Housekeeping).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0119 [HK • Minibar • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** Minibar — Monetization #6: Pricing/upsell baru diterapkan pada Minibar (Housekeeping).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0120 [HK • Lost & Found • Automation] (complexity S, P2-medium)
- **Deskripsi:** Lost & Found — Automation #6: Otomatisasi workflow + scheduler + queue job diterapkan pada Lost & Found (Housekeeping).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0121 [HK • Linen • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** Linen — AI Intelligence #6: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Linen (Housekeeping).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0122 [HK • Keycard • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Keycard — Predictive Analytics #6: Model forecast (MAPE/bias tracking) diterapkan pada Keycard (Housekeeping).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0123 [HK • HK Board • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** HK Board — BI Dashboard #7: Agregat read-model + cache diterapkan pada HK Board (Housekeeping).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0124 [HK • Auto-Assign • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Auto-Assign — UX Improvement #7: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Auto-Assign (Housekeeping).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0125 [HK • Inspection • Integration] (complexity S, P2-medium)
- **Deskripsi:** Inspection — Integration #7: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Inspection (Housekeeping).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0126 [HK • Minibar • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Minibar — Security Hardening #7: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Minibar (Housekeeping).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0127 [HK • Lost & Found • Performance] (complexity L, P2-medium)
- **Deskripsi:** Lost & Found — Performance #7: Index DB + eager loading + cache + queue diterapkan pada Lost & Found (Housekeeping).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0128 [HK • Linen • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** Linen — Mobile #7: API Sanctum + responsive Blade / PWA diterapkan pada Linen (Housekeeping).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0129 [HK • Keycard • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** Keycard — Monetization #7: Pricing/upsell baru diterapkan pada Keycard (Housekeeping).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0130 [HK • HK Board • Automation] (complexity S, P2-medium)
- **Deskripsi:** HK Board — Automation #8: Otomatisasi workflow + scheduler + queue job diterapkan pada HK Board (Housekeeping).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0131 [HK • Auto-Assign • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** Auto-Assign — AI Intelligence #8: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Auto-Assign (Housekeeping).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0132 [HK • Inspection • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Inspection — Predictive Analytics #8: Model forecast (MAPE/bias tracking) diterapkan pada Inspection (Housekeeping).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0133 [HK • Minibar • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** Minibar — BI Dashboard #8: Agregat read-model + cache diterapkan pada Minibar (Housekeeping).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0134 [HK • Lost & Found • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Lost & Found — UX Improvement #8: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Lost & Found (Housekeeping).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0135 [HK • Linen • Integration] (complexity S, P2-medium)
- **Deskripsi:** Linen — Integration #8: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Linen (Housekeeping).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0136 [HK • Keycard • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Keycard — Security Hardening #8: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Keycard (Housekeeping).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0137 [HK • HK Board • Performance] (complexity L, P3-low)
- **Deskripsi:** HK Board — Performance #9: Index DB + eager loading + cache + queue diterapkan pada HK Board (Housekeeping).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0138 [HK • Auto-Assign • Mobile] (complexity XL, P3-low)
- **Deskripsi:** Auto-Assign — Mobile #9: API Sanctum + responsive Blade / PWA diterapkan pada Auto-Assign (Housekeeping).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0139 [HK • Inspection • Monetization] (complexity XS, P3-low)
- **Deskripsi:** Inspection — Monetization #9: Pricing/upsell baru diterapkan pada Inspection (Housekeeping).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0140 [HK • Minibar • Automation] (complexity S, P3-low)
- **Deskripsi:** Minibar — Automation #9: Otomatisasi workflow + scheduler + queue job diterapkan pada Minibar (Housekeeping).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0141 [HK • Lost & Found • AI Intelligence] (complexity M, P3-low)
- **Deskripsi:** Lost & Found — AI Intelligence #9: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Lost & Found (Housekeeping).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0142 [HK • Linen • Predictive Analytics] (complexity L, P3-low)
- **Deskripsi:** Linen — Predictive Analytics #9: Model forecast (MAPE/bias tracking) diterapkan pada Linen (Housekeeping).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0143 [HK • Keycard • BI Dashboard] (complexity XL, P3-low)
- **Deskripsi:** Keycard — BI Dashboard #9: Agregat read-model + cache diterapkan pada Keycard (Housekeeping).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0144 [HK • HK Board • UX Improvement] (complexity XS, P3-low)
- **Deskripsi:** HK Board — UX Improvement #10: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada HK Board (Housekeeping).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0145 [HK • Auto-Assign • Integration] (complexity S, P3-low)
- **Deskripsi:** Auto-Assign — Integration #10: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Auto-Assign (Housekeeping).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0146 [HK • Inspection • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Inspection — Security Hardening #10: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Inspection (Housekeeping).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0147 [HK • Minibar • Performance] (complexity L, P3-low)
- **Deskripsi:** Minibar — Performance #10: Index DB + eager loading + cache + queue diterapkan pada Minibar (Housekeeping).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0148 [HK • Lost & Found • Mobile] (complexity XL, P3-low)
- **Deskripsi:** Lost & Found — Mobile #10: API Sanctum + responsive Blade / PWA diterapkan pada Lost & Found (Housekeeping).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0149 [HK • Linen • Monetization] (complexity XS, P3-low)
- **Deskripsi:** Linen — Monetization #10: Pricing/upsell baru diterapkan pada Linen (Housekeeping).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0150 [HK • Keycard • Automation] (complexity S, P3-low)
- **Deskripsi:** Keycard — Automation #10: Otomatisasi workflow + scheduler + queue job diterapkan pada Keycard (Housekeeping).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0151 [HK • HK Board • AI Intelligence] (complexity M, P3-low)
- **Deskripsi:** HK Board — AI Intelligence #11: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada HK Board (Housekeeping).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0152 [HK • Auto-Assign • Predictive Analytics] (complexity L, P3-low)
- **Deskripsi:** Auto-Assign — Predictive Analytics #11: Model forecast (MAPE/bias tracking) diterapkan pada Auto-Assign (Housekeeping).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0153 [HK • Inspection • BI Dashboard] (complexity XL, P3-low)
- **Deskripsi:** Inspection — BI Dashboard #11: Agregat read-model + cache diterapkan pada Inspection (Housekeeping).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0154 [HK • Minibar • UX Improvement] (complexity XS, P3-low)
- **Deskripsi:** Minibar — UX Improvement #11: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Minibar (Housekeeping).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0155 [HK • Lost & Found • Integration] (complexity S, P3-low)
- **Deskripsi:** Lost & Found — Integration #11: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Lost & Found (Housekeeping).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0156 [HK • Linen • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Linen — Security Hardening #11: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Linen (Housekeeping).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0157 [HK • Keycard • Performance] (complexity L, P3-low)
- **Deskripsi:** Keycard — Performance #11: Index DB + eager loading + cache + queue diterapkan pada Keycard (Housekeeping).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0158 [HK • HK Board • Mobile] (complexity XL, P3-low)
- **Deskripsi:** HK Board — Mobile #12: API Sanctum + responsive Blade / PWA diterapkan pada HK Board (Housekeeping).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0159 [HK • Auto-Assign • Monetization] (complexity XS, P3-low)
- **Deskripsi:** Auto-Assign — Monetization #12: Pricing/upsell baru diterapkan pada Auto-Assign (Housekeeping).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0160 [HK • Inspection • Automation] (complexity S, P3-low)
- **Deskripsi:** Inspection — Automation #12: Otomatisasi workflow + scheduler + queue job diterapkan pada Inspection (Housekeeping).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.


## CH — Channel Manager & OTA (80 ide)

### HH-0161 [CH • Adapters • Predictive Analytics] (complexity L, P1-high)
- **Deskripsi:** Adapters — Predictive Analytics #1: Model forecast (MAPE/bias tracking) diterapkan pada Adapters (Channel Manager & OTA).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0162 [CH • ARI Sync • BI Dashboard] (complexity XL, P1-high)
- **Deskripsi:** ARI Sync — BI Dashboard #1: Agregat read-model + cache diterapkan pada ARI Sync (Channel Manager & OTA).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0163 [CH • Rate Mapping • UX Improvement] (complexity XS, P1-high)
- **Deskripsi:** Rate Mapping — UX Improvement #1: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Rate Mapping (Channel Manager & OTA).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0164 [CH • Channel Dashboard • Integration] (complexity S, P1-high)
- **Deskripsi:** Channel Dashboard — Integration #1: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Channel Dashboard (Channel Manager & OTA).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0165 [CH • VCC • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** VCC — Security Hardening #1: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada VCC (Channel Manager & OTA).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0166 [CH • GDS • Performance] (complexity L, P1-high)
- **Deskripsi:** GDS — Performance #1: Index DB + eager loading + cache + queue diterapkan pada GDS (Channel Manager & OTA).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0167 [CH • Parity Monitor • Mobile] (complexity XL, P1-high)
- **Deskripsi:** Parity Monitor — Mobile #1: API Sanctum + responsive Blade / PWA diterapkan pada Parity Monitor (Channel Manager & OTA).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0168 [CH • Rate Override • Monetization] (complexity XS, P1-high)
- **Deskripsi:** Rate Override — Monetization #1: Pricing/upsell baru diterapkan pada Rate Override (Channel Manager & OTA).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0169 [CH • Dynamic Pricing • Automation] (complexity S, P1-high)
- **Deskripsi:** Dynamic Pricing — Automation #1: Otomatisasi workflow + scheduler + queue job diterapkan pada Dynamic Pricing (Channel Manager & OTA).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0170 [CH • Agency • AI Intelligence] (complexity M, P1-high)
- **Deskripsi:** Agency — AI Intelligence #1: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Agency (Channel Manager & OTA).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0171 [CH • Allotment • Predictive Analytics] (complexity L, P1-high)
- **Deskripsi:** Allotment — Predictive Analytics #1: Model forecast (MAPE/bias tracking) diterapkan pada Allotment (Channel Manager & OTA).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0172 [CH • Adapters • BI Dashboard] (complexity XL, P1-high)
- **Deskripsi:** Adapters — BI Dashboard #2: Agregat read-model + cache diterapkan pada Adapters (Channel Manager & OTA).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0173 [CH • ARI Sync • UX Improvement] (complexity XS, P1-high)
- **Deskripsi:** ARI Sync — UX Improvement #2: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada ARI Sync (Channel Manager & OTA).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0174 [CH • Rate Mapping • Integration] (complexity S, P1-high)
- **Deskripsi:** Rate Mapping — Integration #2: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Rate Mapping (Channel Manager & OTA).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0175 [CH • Channel Dashboard • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Channel Dashboard — Security Hardening #2: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Channel Dashboard (Channel Manager & OTA).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0176 [CH • VCC • Performance] (complexity L, P1-high)
- **Deskripsi:** VCC — Performance #2: Index DB + eager loading + cache + queue diterapkan pada VCC (Channel Manager & OTA).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0177 [CH • GDS • Mobile] (complexity XL, P1-high)
- **Deskripsi:** GDS — Mobile #2: API Sanctum + responsive Blade / PWA diterapkan pada GDS (Channel Manager & OTA).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0178 [CH • Parity Monitor • Monetization] (complexity XS, P1-high)
- **Deskripsi:** Parity Monitor — Monetization #2: Pricing/upsell baru diterapkan pada Parity Monitor (Channel Manager & OTA).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0179 [CH • Rate Override • Automation] (complexity S, P1-high)
- **Deskripsi:** Rate Override — Automation #2: Otomatisasi workflow + scheduler + queue job diterapkan pada Rate Override (Channel Manager & OTA).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0180 [CH • Dynamic Pricing • AI Intelligence] (complexity M, P1-high)
- **Deskripsi:** Dynamic Pricing — AI Intelligence #2: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Dynamic Pricing (Channel Manager & OTA).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0181 [CH • Agency • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Agency — Predictive Analytics #2: Model forecast (MAPE/bias tracking) diterapkan pada Agency (Channel Manager & OTA).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0182 [CH • Allotment • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** Allotment — BI Dashboard #2: Agregat read-model + cache diterapkan pada Allotment (Channel Manager & OTA).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0183 [CH • Adapters • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Adapters — UX Improvement #3: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Adapters (Channel Manager & OTA).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0184 [CH • ARI Sync • Integration] (complexity S, P2-medium)
- **Deskripsi:** ARI Sync — Integration #3: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada ARI Sync (Channel Manager & OTA).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0185 [CH • Rate Mapping • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Rate Mapping — Security Hardening #3: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Rate Mapping (Channel Manager & OTA).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0186 [CH • Channel Dashboard • Performance] (complexity L, P2-medium)
- **Deskripsi:** Channel Dashboard — Performance #3: Index DB + eager loading + cache + queue diterapkan pada Channel Dashboard (Channel Manager & OTA).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0187 [CH • VCC • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** VCC — Mobile #3: API Sanctum + responsive Blade / PWA diterapkan pada VCC (Channel Manager & OTA).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0188 [CH • GDS • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** GDS — Monetization #3: Pricing/upsell baru diterapkan pada GDS (Channel Manager & OTA).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0189 [CH • Parity Monitor • Automation] (complexity S, P2-medium)
- **Deskripsi:** Parity Monitor — Automation #3: Otomatisasi workflow + scheduler + queue job diterapkan pada Parity Monitor (Channel Manager & OTA).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0190 [CH • Rate Override • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** Rate Override — AI Intelligence #3: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Rate Override (Channel Manager & OTA).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0191 [CH • Dynamic Pricing • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Dynamic Pricing — Predictive Analytics #3: Model forecast (MAPE/bias tracking) diterapkan pada Dynamic Pricing (Channel Manager & OTA).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0192 [CH • Agency • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** Agency — BI Dashboard #3: Agregat read-model + cache diterapkan pada Agency (Channel Manager & OTA).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0193 [CH • Allotment • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Allotment — UX Improvement #3: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Allotment (Channel Manager & OTA).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0194 [CH • Adapters • Integration] (complexity S, P2-medium)
- **Deskripsi:** Adapters — Integration #4: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Adapters (Channel Manager & OTA).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0195 [CH • ARI Sync • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** ARI Sync — Security Hardening #4: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada ARI Sync (Channel Manager & OTA).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0196 [CH • Rate Mapping • Performance] (complexity L, P2-medium)
- **Deskripsi:** Rate Mapping — Performance #4: Index DB + eager loading + cache + queue diterapkan pada Rate Mapping (Channel Manager & OTA).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0197 [CH • Channel Dashboard • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** Channel Dashboard — Mobile #4: API Sanctum + responsive Blade / PWA diterapkan pada Channel Dashboard (Channel Manager & OTA).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0198 [CH • VCC • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** VCC — Monetization #4: Pricing/upsell baru diterapkan pada VCC (Channel Manager & OTA).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0199 [CH • GDS • Automation] (complexity S, P2-medium)
- **Deskripsi:** GDS — Automation #4: Otomatisasi workflow + scheduler + queue job diterapkan pada GDS (Channel Manager & OTA).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0200 [CH • Parity Monitor • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** Parity Monitor — AI Intelligence #4: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Parity Monitor (Channel Manager & OTA).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0201 [CH • Rate Override • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Rate Override — Predictive Analytics #4: Model forecast (MAPE/bias tracking) diterapkan pada Rate Override (Channel Manager & OTA).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0202 [CH • Dynamic Pricing • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** Dynamic Pricing — BI Dashboard #4: Agregat read-model + cache diterapkan pada Dynamic Pricing (Channel Manager & OTA).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0203 [CH • Agency • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Agency — UX Improvement #4: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Agency (Channel Manager & OTA).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0204 [CH • Allotment • Integration] (complexity S, P2-medium)
- **Deskripsi:** Allotment — Integration #4: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Allotment (Channel Manager & OTA).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0205 [CH • Adapters • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Adapters — Security Hardening #5: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Adapters (Channel Manager & OTA).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0206 [CH • ARI Sync • Performance] (complexity L, P2-medium)
- **Deskripsi:** ARI Sync — Performance #5: Index DB + eager loading + cache + queue diterapkan pada ARI Sync (Channel Manager & OTA).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0207 [CH • Rate Mapping • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** Rate Mapping — Mobile #5: API Sanctum + responsive Blade / PWA diterapkan pada Rate Mapping (Channel Manager & OTA).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0208 [CH • Channel Dashboard • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** Channel Dashboard — Monetization #5: Pricing/upsell baru diterapkan pada Channel Dashboard (Channel Manager & OTA).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0209 [CH • VCC • Automation] (complexity S, P2-medium)
- **Deskripsi:** VCC — Automation #5: Otomatisasi workflow + scheduler + queue job diterapkan pada VCC (Channel Manager & OTA).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0210 [CH • GDS • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** GDS — AI Intelligence #5: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada GDS (Channel Manager & OTA).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0211 [CH • Parity Monitor • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Parity Monitor — Predictive Analytics #5: Model forecast (MAPE/bias tracking) diterapkan pada Parity Monitor (Channel Manager & OTA).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0212 [CH • Rate Override • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** Rate Override — BI Dashboard #5: Agregat read-model + cache diterapkan pada Rate Override (Channel Manager & OTA).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0213 [CH • Dynamic Pricing • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Dynamic Pricing — UX Improvement #5: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Dynamic Pricing (Channel Manager & OTA).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0214 [CH • Agency • Integration] (complexity S, P2-medium)
- **Deskripsi:** Agency — Integration #5: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Agency (Channel Manager & OTA).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0215 [CH • Allotment • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Allotment — Security Hardening #5: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Allotment (Channel Manager & OTA).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0216 [CH • Adapters • Performance] (complexity L, P3-low)
- **Deskripsi:** Adapters — Performance #6: Index DB + eager loading + cache + queue diterapkan pada Adapters (Channel Manager & OTA).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0217 [CH • ARI Sync • Mobile] (complexity XL, P3-low)
- **Deskripsi:** ARI Sync — Mobile #6: API Sanctum + responsive Blade / PWA diterapkan pada ARI Sync (Channel Manager & OTA).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0218 [CH • Rate Mapping • Monetization] (complexity XS, P3-low)
- **Deskripsi:** Rate Mapping — Monetization #6: Pricing/upsell baru diterapkan pada Rate Mapping (Channel Manager & OTA).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0219 [CH • Channel Dashboard • Automation] (complexity S, P3-low)
- **Deskripsi:** Channel Dashboard — Automation #6: Otomatisasi workflow + scheduler + queue job diterapkan pada Channel Dashboard (Channel Manager & OTA).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0220 [CH • VCC • AI Intelligence] (complexity M, P3-low)
- **Deskripsi:** VCC — AI Intelligence #6: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada VCC (Channel Manager & OTA).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0221 [CH • GDS • Predictive Analytics] (complexity L, P3-low)
- **Deskripsi:** GDS — Predictive Analytics #6: Model forecast (MAPE/bias tracking) diterapkan pada GDS (Channel Manager & OTA).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0222 [CH • Parity Monitor • BI Dashboard] (complexity XL, P3-low)
- **Deskripsi:** Parity Monitor — BI Dashboard #6: Agregat read-model + cache diterapkan pada Parity Monitor (Channel Manager & OTA).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0223 [CH • Rate Override • UX Improvement] (complexity XS, P3-low)
- **Deskripsi:** Rate Override — UX Improvement #6: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Rate Override (Channel Manager & OTA).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0224 [CH • Dynamic Pricing • Integration] (complexity S, P3-low)
- **Deskripsi:** Dynamic Pricing — Integration #6: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Dynamic Pricing (Channel Manager & OTA).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0225 [CH • Agency • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Agency — Security Hardening #6: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Agency (Channel Manager & OTA).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0226 [CH • Allotment • Performance] (complexity L, P3-low)
- **Deskripsi:** Allotment — Performance #6: Index DB + eager loading + cache + queue diterapkan pada Allotment (Channel Manager & OTA).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0227 [CH • Adapters • Mobile] (complexity XL, P3-low)
- **Deskripsi:** Adapters — Mobile #7: API Sanctum + responsive Blade / PWA diterapkan pada Adapters (Channel Manager & OTA).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0228 [CH • ARI Sync • Monetization] (complexity XS, P3-low)
- **Deskripsi:** ARI Sync — Monetization #7: Pricing/upsell baru diterapkan pada ARI Sync (Channel Manager & OTA).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0229 [CH • Rate Mapping • Automation] (complexity S, P3-low)
- **Deskripsi:** Rate Mapping — Automation #7: Otomatisasi workflow + scheduler + queue job diterapkan pada Rate Mapping (Channel Manager & OTA).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0230 [CH • Channel Dashboard • AI Intelligence] (complexity M, P3-low)
- **Deskripsi:** Channel Dashboard — AI Intelligence #7: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Channel Dashboard (Channel Manager & OTA).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0231 [CH • VCC • Predictive Analytics] (complexity L, P3-low)
- **Deskripsi:** VCC — Predictive Analytics #7: Model forecast (MAPE/bias tracking) diterapkan pada VCC (Channel Manager & OTA).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0232 [CH • GDS • BI Dashboard] (complexity XL, P3-low)
- **Deskripsi:** GDS — BI Dashboard #7: Agregat read-model + cache diterapkan pada GDS (Channel Manager & OTA).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0233 [CH • Parity Monitor • UX Improvement] (complexity XS, P3-low)
- **Deskripsi:** Parity Monitor — UX Improvement #7: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Parity Monitor (Channel Manager & OTA).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0234 [CH • Rate Override • Integration] (complexity S, P3-low)
- **Deskripsi:** Rate Override — Integration #7: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Rate Override (Channel Manager & OTA).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0235 [CH • Dynamic Pricing • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Dynamic Pricing — Security Hardening #7: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Dynamic Pricing (Channel Manager & OTA).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0236 [CH • Agency • Performance] (complexity L, P3-low)
- **Deskripsi:** Agency — Performance #7: Index DB + eager loading + cache + queue diterapkan pada Agency (Channel Manager & OTA).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0237 [CH • Allotment • Mobile] (complexity XL, P3-low)
- **Deskripsi:** Allotment — Mobile #7: API Sanctum + responsive Blade / PWA diterapkan pada Allotment (Channel Manager & OTA).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0238 [CH • Adapters • Monetization] (complexity XS, P3-low)
- **Deskripsi:** Adapters — Monetization #8: Pricing/upsell baru diterapkan pada Adapters (Channel Manager & OTA).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0239 [CH • ARI Sync • Automation] (complexity S, P3-low)
- **Deskripsi:** ARI Sync — Automation #8: Otomatisasi workflow + scheduler + queue job diterapkan pada ARI Sync (Channel Manager & OTA).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0240 [CH • Rate Mapping • AI Intelligence] (complexity M, P3-low)
- **Deskripsi:** Rate Mapping — AI Intelligence #8: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Rate Mapping (Channel Manager & OTA).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.


## RV — Revenue Management (80 ide)

### HH-0241 [RV • AI Revenue Agent • BI Dashboard] (complexity XL, P1-high)
- **Deskripsi:** AI Revenue Agent — BI Dashboard #1: Agregat read-model + cache diterapkan pada AI Revenue Agent (Revenue Management).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0242 [RV • Weather Pricing • UX Improvement] (complexity XS, P1-high)
- **Deskripsi:** Weather Pricing — UX Improvement #1: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Weather Pricing (Revenue Management).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0243 [RV • Pricing Calendar • Integration] (complexity S, P1-high)
- **Deskripsi:** Pricing Calendar — Integration #1: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Pricing Calendar (Revenue Management).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0244 [RV • Upsell • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Upsell — Security Hardening #1: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Upsell (Revenue Management).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0245 [RV • Overbooking • Performance] (complexity L, P1-high)
- **Deskripsi:** Overbooking — Performance #1: Index DB + eager loading + cache + queue diterapkan pada Overbooking (Revenue Management).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0246 [RV • Packaging • Mobile] (complexity XL, P1-high)
- **Deskripsi:** Packaging — Mobile #1: API Sanctum + responsive Blade / PWA diterapkan pada Packaging (Revenue Management).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0247 [RV • Rate Shopper • Monetization] (complexity XS, P1-high)
- **Deskripsi:** Rate Shopper — Monetization #1: Pricing/upsell baru diterapkan pada Rate Shopper (Revenue Management).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0248 [RV • Competitor Intel • Automation] (complexity S, P1-high)
- **Deskripsi:** Competitor Intel — Automation #1: Otomatisasi workflow + scheduler + queue job diterapkan pada Competitor Intel (Revenue Management).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0249 [RV • RMS Forecast • AI Intelligence] (complexity M, P1-high)
- **Deskripsi:** RMS Forecast — AI Intelligence #1: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada RMS Forecast (Revenue Management).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0250 [RV • Forecast Accuracy • Predictive Analytics] (complexity L, P1-high)
- **Deskripsi:** Forecast Accuracy — Predictive Analytics #1: Model forecast (MAPE/bias tracking) diterapkan pada Forecast Accuracy (Revenue Management).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0251 [RV • AI Revenue Agent • BI Dashboard] (complexity XL, P1-high)
- **Deskripsi:** AI Revenue Agent — BI Dashboard #2: Agregat read-model + cache diterapkan pada AI Revenue Agent (Revenue Management).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0252 [RV • Weather Pricing • UX Improvement] (complexity XS, P1-high)
- **Deskripsi:** Weather Pricing — UX Improvement #2: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Weather Pricing (Revenue Management).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0253 [RV • Pricing Calendar • Integration] (complexity S, P1-high)
- **Deskripsi:** Pricing Calendar — Integration #2: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Pricing Calendar (Revenue Management).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0254 [RV • Upsell • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Upsell — Security Hardening #2: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Upsell (Revenue Management).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0255 [RV • Overbooking • Performance] (complexity L, P1-high)
- **Deskripsi:** Overbooking — Performance #2: Index DB + eager loading + cache + queue diterapkan pada Overbooking (Revenue Management).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0256 [RV • Packaging • Mobile] (complexity XL, P1-high)
- **Deskripsi:** Packaging — Mobile #2: API Sanctum + responsive Blade / PWA diterapkan pada Packaging (Revenue Management).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0257 [RV • Rate Shopper • Monetization] (complexity XS, P1-high)
- **Deskripsi:** Rate Shopper — Monetization #2: Pricing/upsell baru diterapkan pada Rate Shopper (Revenue Management).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0258 [RV • Competitor Intel • Automation] (complexity S, P1-high)
- **Deskripsi:** Competitor Intel — Automation #2: Otomatisasi workflow + scheduler + queue job diterapkan pada Competitor Intel (Revenue Management).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0259 [RV • RMS Forecast • AI Intelligence] (complexity M, P1-high)
- **Deskripsi:** RMS Forecast — AI Intelligence #2: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada RMS Forecast (Revenue Management).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0260 [RV • Forecast Accuracy • Predictive Analytics] (complexity L, P1-high)
- **Deskripsi:** Forecast Accuracy — Predictive Analytics #2: Model forecast (MAPE/bias tracking) diterapkan pada Forecast Accuracy (Revenue Management).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0261 [RV • AI Revenue Agent • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** AI Revenue Agent — BI Dashboard #3: Agregat read-model + cache diterapkan pada AI Revenue Agent (Revenue Management).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0262 [RV • Weather Pricing • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Weather Pricing — UX Improvement #3: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Weather Pricing (Revenue Management).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0263 [RV • Pricing Calendar • Integration] (complexity S, P2-medium)
- **Deskripsi:** Pricing Calendar — Integration #3: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Pricing Calendar (Revenue Management).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0264 [RV • Upsell • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Upsell — Security Hardening #3: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Upsell (Revenue Management).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0265 [RV • Overbooking • Performance] (complexity L, P2-medium)
- **Deskripsi:** Overbooking — Performance #3: Index DB + eager loading + cache + queue diterapkan pada Overbooking (Revenue Management).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0266 [RV • Packaging • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** Packaging — Mobile #3: API Sanctum + responsive Blade / PWA diterapkan pada Packaging (Revenue Management).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0267 [RV • Rate Shopper • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** Rate Shopper — Monetization #3: Pricing/upsell baru diterapkan pada Rate Shopper (Revenue Management).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0268 [RV • Competitor Intel • Automation] (complexity S, P2-medium)
- **Deskripsi:** Competitor Intel — Automation #3: Otomatisasi workflow + scheduler + queue job diterapkan pada Competitor Intel (Revenue Management).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0269 [RV • RMS Forecast • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** RMS Forecast — AI Intelligence #3: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada RMS Forecast (Revenue Management).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0270 [RV • Forecast Accuracy • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Forecast Accuracy — Predictive Analytics #3: Model forecast (MAPE/bias tracking) diterapkan pada Forecast Accuracy (Revenue Management).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0271 [RV • AI Revenue Agent • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** AI Revenue Agent — BI Dashboard #4: Agregat read-model + cache diterapkan pada AI Revenue Agent (Revenue Management).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0272 [RV • Weather Pricing • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Weather Pricing — UX Improvement #4: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Weather Pricing (Revenue Management).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0273 [RV • Pricing Calendar • Integration] (complexity S, P2-medium)
- **Deskripsi:** Pricing Calendar — Integration #4: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Pricing Calendar (Revenue Management).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0274 [RV • Upsell • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Upsell — Security Hardening #4: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Upsell (Revenue Management).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0275 [RV • Overbooking • Performance] (complexity L, P2-medium)
- **Deskripsi:** Overbooking — Performance #4: Index DB + eager loading + cache + queue diterapkan pada Overbooking (Revenue Management).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0276 [RV • Packaging • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** Packaging — Mobile #4: API Sanctum + responsive Blade / PWA diterapkan pada Packaging (Revenue Management).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0277 [RV • Rate Shopper • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** Rate Shopper — Monetization #4: Pricing/upsell baru diterapkan pada Rate Shopper (Revenue Management).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0278 [RV • Competitor Intel • Automation] (complexity S, P2-medium)
- **Deskripsi:** Competitor Intel — Automation #4: Otomatisasi workflow + scheduler + queue job diterapkan pada Competitor Intel (Revenue Management).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0279 [RV • RMS Forecast • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** RMS Forecast — AI Intelligence #4: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada RMS Forecast (Revenue Management).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0280 [RV • Forecast Accuracy • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Forecast Accuracy — Predictive Analytics #4: Model forecast (MAPE/bias tracking) diterapkan pada Forecast Accuracy (Revenue Management).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0281 [RV • AI Revenue Agent • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** AI Revenue Agent — BI Dashboard #5: Agregat read-model + cache diterapkan pada AI Revenue Agent (Revenue Management).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0282 [RV • Weather Pricing • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Weather Pricing — UX Improvement #5: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Weather Pricing (Revenue Management).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0283 [RV • Pricing Calendar • Integration] (complexity S, P2-medium)
- **Deskripsi:** Pricing Calendar — Integration #5: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Pricing Calendar (Revenue Management).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0284 [RV • Upsell • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Upsell — Security Hardening #5: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Upsell (Revenue Management).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0285 [RV • Overbooking • Performance] (complexity L, P2-medium)
- **Deskripsi:** Overbooking — Performance #5: Index DB + eager loading + cache + queue diterapkan pada Overbooking (Revenue Management).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0286 [RV • Packaging • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** Packaging — Mobile #5: API Sanctum + responsive Blade / PWA diterapkan pada Packaging (Revenue Management).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0287 [RV • Rate Shopper • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** Rate Shopper — Monetization #5: Pricing/upsell baru diterapkan pada Rate Shopper (Revenue Management).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0288 [RV • Competitor Intel • Automation] (complexity S, P2-medium)
- **Deskripsi:** Competitor Intel — Automation #5: Otomatisasi workflow + scheduler + queue job diterapkan pada Competitor Intel (Revenue Management).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0289 [RV • RMS Forecast • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** RMS Forecast — AI Intelligence #5: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada RMS Forecast (Revenue Management).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0290 [RV • Forecast Accuracy • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Forecast Accuracy — Predictive Analytics #5: Model forecast (MAPE/bias tracking) diterapkan pada Forecast Accuracy (Revenue Management).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0291 [RV • AI Revenue Agent • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** AI Revenue Agent — BI Dashboard #6: Agregat read-model + cache diterapkan pada AI Revenue Agent (Revenue Management).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0292 [RV • Weather Pricing • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Weather Pricing — UX Improvement #6: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Weather Pricing (Revenue Management).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0293 [RV • Pricing Calendar • Integration] (complexity S, P2-medium)
- **Deskripsi:** Pricing Calendar — Integration #6: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Pricing Calendar (Revenue Management).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0294 [RV • Upsell • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Upsell — Security Hardening #6: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Upsell (Revenue Management).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0295 [RV • Overbooking • Performance] (complexity L, P2-medium)
- **Deskripsi:** Overbooking — Performance #6: Index DB + eager loading + cache + queue diterapkan pada Overbooking (Revenue Management).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0296 [RV • Packaging • Mobile] (complexity XL, P3-low)
- **Deskripsi:** Packaging — Mobile #6: API Sanctum + responsive Blade / PWA diterapkan pada Packaging (Revenue Management).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0297 [RV • Rate Shopper • Monetization] (complexity XS, P3-low)
- **Deskripsi:** Rate Shopper — Monetization #6: Pricing/upsell baru diterapkan pada Rate Shopper (Revenue Management).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0298 [RV • Competitor Intel • Automation] (complexity S, P3-low)
- **Deskripsi:** Competitor Intel — Automation #6: Otomatisasi workflow + scheduler + queue job diterapkan pada Competitor Intel (Revenue Management).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0299 [RV • RMS Forecast • AI Intelligence] (complexity M, P3-low)
- **Deskripsi:** RMS Forecast — AI Intelligence #6: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada RMS Forecast (Revenue Management).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0300 [RV • Forecast Accuracy • Predictive Analytics] (complexity L, P3-low)
- **Deskripsi:** Forecast Accuracy — Predictive Analytics #6: Model forecast (MAPE/bias tracking) diterapkan pada Forecast Accuracy (Revenue Management).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0301 [RV • AI Revenue Agent • BI Dashboard] (complexity XL, P3-low)
- **Deskripsi:** AI Revenue Agent — BI Dashboard #7: Agregat read-model + cache diterapkan pada AI Revenue Agent (Revenue Management).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0302 [RV • Weather Pricing • UX Improvement] (complexity XS, P3-low)
- **Deskripsi:** Weather Pricing — UX Improvement #7: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Weather Pricing (Revenue Management).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0303 [RV • Pricing Calendar • Integration] (complexity S, P3-low)
- **Deskripsi:** Pricing Calendar — Integration #7: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Pricing Calendar (Revenue Management).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0304 [RV • Upsell • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Upsell — Security Hardening #7: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Upsell (Revenue Management).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0305 [RV • Overbooking • Performance] (complexity L, P3-low)
- **Deskripsi:** Overbooking — Performance #7: Index DB + eager loading + cache + queue diterapkan pada Overbooking (Revenue Management).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0306 [RV • Packaging • Mobile] (complexity XL, P3-low)
- **Deskripsi:** Packaging — Mobile #7: API Sanctum + responsive Blade / PWA diterapkan pada Packaging (Revenue Management).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0307 [RV • Rate Shopper • Monetization] (complexity XS, P3-low)
- **Deskripsi:** Rate Shopper — Monetization #7: Pricing/upsell baru diterapkan pada Rate Shopper (Revenue Management).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0308 [RV • Competitor Intel • Automation] (complexity S, P3-low)
- **Deskripsi:** Competitor Intel — Automation #7: Otomatisasi workflow + scheduler + queue job diterapkan pada Competitor Intel (Revenue Management).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0309 [RV • RMS Forecast • AI Intelligence] (complexity M, P3-low)
- **Deskripsi:** RMS Forecast — AI Intelligence #7: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada RMS Forecast (Revenue Management).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0310 [RV • Forecast Accuracy • Predictive Analytics] (complexity L, P3-low)
- **Deskripsi:** Forecast Accuracy — Predictive Analytics #7: Model forecast (MAPE/bias tracking) diterapkan pada Forecast Accuracy (Revenue Management).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0311 [RV • AI Revenue Agent • BI Dashboard] (complexity XL, P3-low)
- **Deskripsi:** AI Revenue Agent — BI Dashboard #8: Agregat read-model + cache diterapkan pada AI Revenue Agent (Revenue Management).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0312 [RV • Weather Pricing • UX Improvement] (complexity XS, P3-low)
- **Deskripsi:** Weather Pricing — UX Improvement #8: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Weather Pricing (Revenue Management).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0313 [RV • Pricing Calendar • Integration] (complexity S, P3-low)
- **Deskripsi:** Pricing Calendar — Integration #8: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Pricing Calendar (Revenue Management).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0314 [RV • Upsell • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Upsell — Security Hardening #8: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Upsell (Revenue Management).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0315 [RV • Overbooking • Performance] (complexity L, P3-low)
- **Deskripsi:** Overbooking — Performance #8: Index DB + eager loading + cache + queue diterapkan pada Overbooking (Revenue Management).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0316 [RV • Packaging • Mobile] (complexity XL, P3-low)
- **Deskripsi:** Packaging — Mobile #8: API Sanctum + responsive Blade / PWA diterapkan pada Packaging (Revenue Management).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0317 [RV • Rate Shopper • Monetization] (complexity XS, P3-low)
- **Deskripsi:** Rate Shopper — Monetization #8: Pricing/upsell baru diterapkan pada Rate Shopper (Revenue Management).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0318 [RV • Competitor Intel • Automation] (complexity S, P3-low)
- **Deskripsi:** Competitor Intel — Automation #8: Otomatisasi workflow + scheduler + queue job diterapkan pada Competitor Intel (Revenue Management).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0319 [RV • RMS Forecast • AI Intelligence] (complexity M, P3-low)
- **Deskripsi:** RMS Forecast — AI Intelligence #8: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada RMS Forecast (Revenue Management).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0320 [RV • Forecast Accuracy • Predictive Analytics] (complexity L, P3-low)
- **Deskripsi:** Forecast Accuracy — Predictive Analytics #8: Model forecast (MAPE/bias tracking) diterapkan pada Forecast Accuracy (Revenue Management).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.


## BE — Booking Engine & Web (80 ide)

### HH-0321 [BE • Public Website • UX Improvement] (complexity XS, P1-high)
- **Deskripsi:** Public Website — UX Improvement #1: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Public Website (Booking Engine & Web).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0322 [BE • Abandoned Cart • Integration] (complexity S, P1-high)
- **Deskripsi:** Abandoned Cart — Integration #1: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Abandoned Cart (Booking Engine & Web).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0323 [BE • Multi-Currency • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Multi-Currency — Security Hardening #1: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Multi-Currency (Booking Engine & Web).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0324 [BE • Widgets • Performance] (complexity L, P1-high)
- **Deskripsi:** Widgets — Performance #1: Index DB + eager loading + cache + queue diterapkan pada Widgets (Booking Engine & Web).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0325 [BE • iCal • Mobile] (complexity XL, P1-high)
- **Deskripsi:** iCal — Mobile #1: API Sanctum + responsive Blade / PWA diterapkan pada iCal (Booking Engine & Web).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0326 [BE • Public Website • Monetization] (complexity XS, P1-high)
- **Deskripsi:** Public Website — Monetization #2: Pricing/upsell baru diterapkan pada Public Website (Booking Engine & Web).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0327 [BE • Abandoned Cart • Automation] (complexity S, P1-high)
- **Deskripsi:** Abandoned Cart — Automation #2: Otomatisasi workflow + scheduler + queue job diterapkan pada Abandoned Cart (Booking Engine & Web).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0328 [BE • Multi-Currency • AI Intelligence] (complexity M, P1-high)
- **Deskripsi:** Multi-Currency — AI Intelligence #2: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Multi-Currency (Booking Engine & Web).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0329 [BE • Widgets • Predictive Analytics] (complexity L, P1-high)
- **Deskripsi:** Widgets — Predictive Analytics #2: Model forecast (MAPE/bias tracking) diterapkan pada Widgets (Booking Engine & Web).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0330 [BE • iCal • BI Dashboard] (complexity XL, P1-high)
- **Deskripsi:** iCal — BI Dashboard #2: Agregat read-model + cache diterapkan pada iCal (Booking Engine & Web).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0331 [BE • Public Website • UX Improvement] (complexity XS, P1-high)
- **Deskripsi:** Public Website — UX Improvement #3: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Public Website (Booking Engine & Web).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0332 [BE • Abandoned Cart • Integration] (complexity S, P1-high)
- **Deskripsi:** Abandoned Cart — Integration #3: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Abandoned Cart (Booking Engine & Web).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0333 [BE • Multi-Currency • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Multi-Currency — Security Hardening #3: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Multi-Currency (Booking Engine & Web).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0334 [BE • Widgets • Performance] (complexity L, P1-high)
- **Deskripsi:** Widgets — Performance #3: Index DB + eager loading + cache + queue diterapkan pada Widgets (Booking Engine & Web).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0335 [BE • iCal • Mobile] (complexity XL, P1-high)
- **Deskripsi:** iCal — Mobile #3: API Sanctum + responsive Blade / PWA diterapkan pada iCal (Booking Engine & Web).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0336 [BE • Public Website • Monetization] (complexity XS, P1-high)
- **Deskripsi:** Public Website — Monetization #4: Pricing/upsell baru diterapkan pada Public Website (Booking Engine & Web).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0337 [BE • Abandoned Cart • Automation] (complexity S, P1-high)
- **Deskripsi:** Abandoned Cart — Automation #4: Otomatisasi workflow + scheduler + queue job diterapkan pada Abandoned Cart (Booking Engine & Web).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0338 [BE • Multi-Currency • AI Intelligence] (complexity M, P1-high)
- **Deskripsi:** Multi-Currency — AI Intelligence #4: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Multi-Currency (Booking Engine & Web).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0339 [BE • Widgets • Predictive Analytics] (complexity L, P1-high)
- **Deskripsi:** Widgets — Predictive Analytics #4: Model forecast (MAPE/bias tracking) diterapkan pada Widgets (Booking Engine & Web).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0340 [BE • iCal • BI Dashboard] (complexity XL, P1-high)
- **Deskripsi:** iCal — BI Dashboard #4: Agregat read-model + cache diterapkan pada iCal (Booking Engine & Web).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0341 [BE • Public Website • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Public Website — UX Improvement #5: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Public Website (Booking Engine & Web).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0342 [BE • Abandoned Cart • Integration] (complexity S, P2-medium)
- **Deskripsi:** Abandoned Cart — Integration #5: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Abandoned Cart (Booking Engine & Web).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0343 [BE • Multi-Currency • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Multi-Currency — Security Hardening #5: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Multi-Currency (Booking Engine & Web).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0344 [BE • Widgets • Performance] (complexity L, P2-medium)
- **Deskripsi:** Widgets — Performance #5: Index DB + eager loading + cache + queue diterapkan pada Widgets (Booking Engine & Web).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0345 [BE • iCal • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** iCal — Mobile #5: API Sanctum + responsive Blade / PWA diterapkan pada iCal (Booking Engine & Web).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0346 [BE • Public Website • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** Public Website — Monetization #6: Pricing/upsell baru diterapkan pada Public Website (Booking Engine & Web).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0347 [BE • Abandoned Cart • Automation] (complexity S, P2-medium)
- **Deskripsi:** Abandoned Cart — Automation #6: Otomatisasi workflow + scheduler + queue job diterapkan pada Abandoned Cart (Booking Engine & Web).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0348 [BE • Multi-Currency • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** Multi-Currency — AI Intelligence #6: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Multi-Currency (Booking Engine & Web).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0349 [BE • Widgets • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Widgets — Predictive Analytics #6: Model forecast (MAPE/bias tracking) diterapkan pada Widgets (Booking Engine & Web).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0350 [BE • iCal • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** iCal — BI Dashboard #6: Agregat read-model + cache diterapkan pada iCal (Booking Engine & Web).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0351 [BE • Public Website • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Public Website — UX Improvement #7: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Public Website (Booking Engine & Web).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0352 [BE • Abandoned Cart • Integration] (complexity S, P2-medium)
- **Deskripsi:** Abandoned Cart — Integration #7: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Abandoned Cart (Booking Engine & Web).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0353 [BE • Multi-Currency • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Multi-Currency — Security Hardening #7: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Multi-Currency (Booking Engine & Web).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0354 [BE • Widgets • Performance] (complexity L, P2-medium)
- **Deskripsi:** Widgets — Performance #7: Index DB + eager loading + cache + queue diterapkan pada Widgets (Booking Engine & Web).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0355 [BE • iCal • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** iCal — Mobile #7: API Sanctum + responsive Blade / PWA diterapkan pada iCal (Booking Engine & Web).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0356 [BE • Public Website • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** Public Website — Monetization #8: Pricing/upsell baru diterapkan pada Public Website (Booking Engine & Web).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0357 [BE • Abandoned Cart • Automation] (complexity S, P2-medium)
- **Deskripsi:** Abandoned Cart — Automation #8: Otomatisasi workflow + scheduler + queue job diterapkan pada Abandoned Cart (Booking Engine & Web).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0358 [BE • Multi-Currency • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** Multi-Currency — AI Intelligence #8: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Multi-Currency (Booking Engine & Web).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0359 [BE • Widgets • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Widgets — Predictive Analytics #8: Model forecast (MAPE/bias tracking) diterapkan pada Widgets (Booking Engine & Web).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0360 [BE • iCal • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** iCal — BI Dashboard #8: Agregat read-model + cache diterapkan pada iCal (Booking Engine & Web).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0361 [BE • Public Website • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Public Website — UX Improvement #9: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Public Website (Booking Engine & Web).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0362 [BE • Abandoned Cart • Integration] (complexity S, P2-medium)
- **Deskripsi:** Abandoned Cart — Integration #9: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Abandoned Cart (Booking Engine & Web).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0363 [BE • Multi-Currency • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Multi-Currency — Security Hardening #9: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Multi-Currency (Booking Engine & Web).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0364 [BE • Widgets • Performance] (complexity L, P2-medium)
- **Deskripsi:** Widgets — Performance #9: Index DB + eager loading + cache + queue diterapkan pada Widgets (Booking Engine & Web).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0365 [BE • iCal • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** iCal — Mobile #9: API Sanctum + responsive Blade / PWA diterapkan pada iCal (Booking Engine & Web).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0366 [BE • Public Website • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** Public Website — Monetization #10: Pricing/upsell baru diterapkan pada Public Website (Booking Engine & Web).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0367 [BE • Abandoned Cart • Automation] (complexity S, P2-medium)
- **Deskripsi:** Abandoned Cart — Automation #10: Otomatisasi workflow + scheduler + queue job diterapkan pada Abandoned Cart (Booking Engine & Web).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0368 [BE • Multi-Currency • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** Multi-Currency — AI Intelligence #10: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Multi-Currency (Booking Engine & Web).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0369 [BE • Widgets • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Widgets — Predictive Analytics #10: Model forecast (MAPE/bias tracking) diterapkan pada Widgets (Booking Engine & Web).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0370 [BE • iCal • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** iCal — BI Dashboard #10: Agregat read-model + cache diterapkan pada iCal (Booking Engine & Web).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0371 [BE • Public Website • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Public Website — UX Improvement #11: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Public Website (Booking Engine & Web).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0372 [BE • Abandoned Cart • Integration] (complexity S, P2-medium)
- **Deskripsi:** Abandoned Cart — Integration #11: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Abandoned Cart (Booking Engine & Web).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0373 [BE • Multi-Currency • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Multi-Currency — Security Hardening #11: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Multi-Currency (Booking Engine & Web).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0374 [BE • Widgets • Performance] (complexity L, P2-medium)
- **Deskripsi:** Widgets — Performance #11: Index DB + eager loading + cache + queue diterapkan pada Widgets (Booking Engine & Web).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0375 [BE • iCal • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** iCal — Mobile #11: API Sanctum + responsive Blade / PWA diterapkan pada iCal (Booking Engine & Web).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0376 [BE • Public Website • Monetization] (complexity XS, P3-low)
- **Deskripsi:** Public Website — Monetization #12: Pricing/upsell baru diterapkan pada Public Website (Booking Engine & Web).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0377 [BE • Abandoned Cart • Automation] (complexity S, P3-low)
- **Deskripsi:** Abandoned Cart — Automation #12: Otomatisasi workflow + scheduler + queue job diterapkan pada Abandoned Cart (Booking Engine & Web).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0378 [BE • Multi-Currency • AI Intelligence] (complexity M, P3-low)
- **Deskripsi:** Multi-Currency — AI Intelligence #12: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Multi-Currency (Booking Engine & Web).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0379 [BE • Widgets • Predictive Analytics] (complexity L, P3-low)
- **Deskripsi:** Widgets — Predictive Analytics #12: Model forecast (MAPE/bias tracking) diterapkan pada Widgets (Booking Engine & Web).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0380 [BE • iCal • BI Dashboard] (complexity XL, P3-low)
- **Deskripsi:** iCal — BI Dashboard #12: Agregat read-model + cache diterapkan pada iCal (Booking Engine & Web).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0381 [BE • Public Website • UX Improvement] (complexity XS, P3-low)
- **Deskripsi:** Public Website — UX Improvement #13: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Public Website (Booking Engine & Web).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0382 [BE • Abandoned Cart • Integration] (complexity S, P3-low)
- **Deskripsi:** Abandoned Cart — Integration #13: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Abandoned Cart (Booking Engine & Web).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0383 [BE • Multi-Currency • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Multi-Currency — Security Hardening #13: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Multi-Currency (Booking Engine & Web).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0384 [BE • Widgets • Performance] (complexity L, P3-low)
- **Deskripsi:** Widgets — Performance #13: Index DB + eager loading + cache + queue diterapkan pada Widgets (Booking Engine & Web).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0385 [BE • iCal • Mobile] (complexity XL, P3-low)
- **Deskripsi:** iCal — Mobile #13: API Sanctum + responsive Blade / PWA diterapkan pada iCal (Booking Engine & Web).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0386 [BE • Public Website • Monetization] (complexity XS, P3-low)
- **Deskripsi:** Public Website — Monetization #14: Pricing/upsell baru diterapkan pada Public Website (Booking Engine & Web).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0387 [BE • Abandoned Cart • Automation] (complexity S, P3-low)
- **Deskripsi:** Abandoned Cart — Automation #14: Otomatisasi workflow + scheduler + queue job diterapkan pada Abandoned Cart (Booking Engine & Web).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0388 [BE • Multi-Currency • AI Intelligence] (complexity M, P3-low)
- **Deskripsi:** Multi-Currency — AI Intelligence #14: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Multi-Currency (Booking Engine & Web).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0389 [BE • Widgets • Predictive Analytics] (complexity L, P3-low)
- **Deskripsi:** Widgets — Predictive Analytics #14: Model forecast (MAPE/bias tracking) diterapkan pada Widgets (Booking Engine & Web).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0390 [BE • iCal • BI Dashboard] (complexity XL, P3-low)
- **Deskripsi:** iCal — BI Dashboard #14: Agregat read-model + cache diterapkan pada iCal (Booking Engine & Web).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0391 [BE • Public Website • UX Improvement] (complexity XS, P3-low)
- **Deskripsi:** Public Website — UX Improvement #15: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Public Website (Booking Engine & Web).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0392 [BE • Abandoned Cart • Integration] (complexity S, P3-low)
- **Deskripsi:** Abandoned Cart — Integration #15: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Abandoned Cart (Booking Engine & Web).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0393 [BE • Multi-Currency • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Multi-Currency — Security Hardening #15: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Multi-Currency (Booking Engine & Web).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0394 [BE • Widgets • Performance] (complexity L, P3-low)
- **Deskripsi:** Widgets — Performance #15: Index DB + eager loading + cache + queue diterapkan pada Widgets (Booking Engine & Web).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0395 [BE • iCal • Mobile] (complexity XL, P3-low)
- **Deskripsi:** iCal — Mobile #15: API Sanctum + responsive Blade / PWA diterapkan pada iCal (Booking Engine & Web).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0396 [BE • Public Website • Monetization] (complexity XS, P3-low)
- **Deskripsi:** Public Website — Monetization #16: Pricing/upsell baru diterapkan pada Public Website (Booking Engine & Web).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0397 [BE • Abandoned Cart • Automation] (complexity S, P3-low)
- **Deskripsi:** Abandoned Cart — Automation #16: Otomatisasi workflow + scheduler + queue job diterapkan pada Abandoned Cart (Booking Engine & Web).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0398 [BE • Multi-Currency • AI Intelligence] (complexity M, P3-low)
- **Deskripsi:** Multi-Currency — AI Intelligence #16: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Multi-Currency (Booking Engine & Web).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0399 [BE • Widgets • Predictive Analytics] (complexity L, P3-low)
- **Deskripsi:** Widgets — Predictive Analytics #16: Model forecast (MAPE/bias tracking) diterapkan pada Widgets (Booking Engine & Web).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0400 [BE • iCal • BI Dashboard] (complexity XL, P3-low)
- **Deskripsi:** iCal — BI Dashboard #16: Agregat read-model + cache diterapkan pada iCal (Booking Engine & Web).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.


## POS — POS & F&B (80 ide)

### HH-0401 [POS • Multi-Outlet • Integration] (complexity S, P1-high)
- **Deskripsi:** Multi-Outlet — Integration #1: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Multi-Outlet (POS & F&B).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0402 [POS • KDS • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** KDS — Security Hardening #1: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada KDS (POS & F&B).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0403 [POS • QR Menu • Performance] (complexity L, P1-high)
- **Deskripsi:** QR Menu — Performance #1: Index DB + eager loading + cache + queue diterapkan pada QR Menu (POS & F&B).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0404 [POS • Table Reservation • Mobile] (complexity XL, P1-high)
- **Deskripsi:** Table Reservation — Mobile #1: API Sanctum + responsive Blade / PWA diterapkan pada Table Reservation (POS & F&B).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0405 [POS • Menu Engineering • Monetization] (complexity XS, P1-high)
- **Deskripsi:** Menu Engineering — Monetization #1: Pricing/upsell baru diterapkan pada Menu Engineering (POS & F&B).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0406 [POS • Laundry POS • Automation] (complexity S, P1-high)
- **Deskripsi:** Laundry POS — Automation #1: Otomatisasi workflow + scheduler + queue job diterapkan pada Laundry POS (POS & F&B).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0407 [POS • Multi-Outlet • AI Intelligence] (complexity M, P1-high)
- **Deskripsi:** Multi-Outlet — AI Intelligence #2: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Multi-Outlet (POS & F&B).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0408 [POS • KDS • Predictive Analytics] (complexity L, P1-high)
- **Deskripsi:** KDS — Predictive Analytics #2: Model forecast (MAPE/bias tracking) diterapkan pada KDS (POS & F&B).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0409 [POS • QR Menu • BI Dashboard] (complexity XL, P1-high)
- **Deskripsi:** QR Menu — BI Dashboard #2: Agregat read-model + cache diterapkan pada QR Menu (POS & F&B).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0410 [POS • Table Reservation • UX Improvement] (complexity XS, P1-high)
- **Deskripsi:** Table Reservation — UX Improvement #2: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Table Reservation (POS & F&B).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0411 [POS • Menu Engineering • Integration] (complexity S, P1-high)
- **Deskripsi:** Menu Engineering — Integration #2: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Menu Engineering (POS & F&B).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0412 [POS • Laundry POS • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Laundry POS — Security Hardening #2: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Laundry POS (POS & F&B).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0413 [POS • Multi-Outlet • Performance] (complexity L, P1-high)
- **Deskripsi:** Multi-Outlet — Performance #3: Index DB + eager loading + cache + queue diterapkan pada Multi-Outlet (POS & F&B).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0414 [POS • KDS • Mobile] (complexity XL, P1-high)
- **Deskripsi:** KDS — Mobile #3: API Sanctum + responsive Blade / PWA diterapkan pada KDS (POS & F&B).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0415 [POS • QR Menu • Monetization] (complexity XS, P1-high)
- **Deskripsi:** QR Menu — Monetization #3: Pricing/upsell baru diterapkan pada QR Menu (POS & F&B).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0416 [POS • Table Reservation • Automation] (complexity S, P1-high)
- **Deskripsi:** Table Reservation — Automation #3: Otomatisasi workflow + scheduler + queue job diterapkan pada Table Reservation (POS & F&B).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0417 [POS • Menu Engineering • AI Intelligence] (complexity M, P1-high)
- **Deskripsi:** Menu Engineering — AI Intelligence #3: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Menu Engineering (POS & F&B).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0418 [POS • Laundry POS • Predictive Analytics] (complexity L, P1-high)
- **Deskripsi:** Laundry POS — Predictive Analytics #3: Model forecast (MAPE/bias tracking) diterapkan pada Laundry POS (POS & F&B).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0419 [POS • Multi-Outlet • BI Dashboard] (complexity XL, P1-high)
- **Deskripsi:** Multi-Outlet — BI Dashboard #4: Agregat read-model + cache diterapkan pada Multi-Outlet (POS & F&B).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0420 [POS • KDS • UX Improvement] (complexity XS, P1-high)
- **Deskripsi:** KDS — UX Improvement #4: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada KDS (POS & F&B).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0421 [POS • QR Menu • Integration] (complexity S, P2-medium)
- **Deskripsi:** QR Menu — Integration #4: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada QR Menu (POS & F&B).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0422 [POS • Table Reservation • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Table Reservation — Security Hardening #4: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Table Reservation (POS & F&B).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0423 [POS • Menu Engineering • Performance] (complexity L, P2-medium)
- **Deskripsi:** Menu Engineering — Performance #4: Index DB + eager loading + cache + queue diterapkan pada Menu Engineering (POS & F&B).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0424 [POS • Laundry POS • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** Laundry POS — Mobile #4: API Sanctum + responsive Blade / PWA diterapkan pada Laundry POS (POS & F&B).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0425 [POS • Multi-Outlet • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** Multi-Outlet — Monetization #5: Pricing/upsell baru diterapkan pada Multi-Outlet (POS & F&B).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0426 [POS • KDS • Automation] (complexity S, P2-medium)
- **Deskripsi:** KDS — Automation #5: Otomatisasi workflow + scheduler + queue job diterapkan pada KDS (POS & F&B).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0427 [POS • QR Menu • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** QR Menu — AI Intelligence #5: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada QR Menu (POS & F&B).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0428 [POS • Table Reservation • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Table Reservation — Predictive Analytics #5: Model forecast (MAPE/bias tracking) diterapkan pada Table Reservation (POS & F&B).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0429 [POS • Menu Engineering • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** Menu Engineering — BI Dashboard #5: Agregat read-model + cache diterapkan pada Menu Engineering (POS & F&B).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0430 [POS • Laundry POS • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Laundry POS — UX Improvement #5: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Laundry POS (POS & F&B).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0431 [POS • Multi-Outlet • Integration] (complexity S, P2-medium)
- **Deskripsi:** Multi-Outlet — Integration #6: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Multi-Outlet (POS & F&B).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0432 [POS • KDS • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** KDS — Security Hardening #6: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada KDS (POS & F&B).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0433 [POS • QR Menu • Performance] (complexity L, P2-medium)
- **Deskripsi:** QR Menu — Performance #6: Index DB + eager loading + cache + queue diterapkan pada QR Menu (POS & F&B).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0434 [POS • Table Reservation • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** Table Reservation — Mobile #6: API Sanctum + responsive Blade / PWA diterapkan pada Table Reservation (POS & F&B).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0435 [POS • Menu Engineering • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** Menu Engineering — Monetization #6: Pricing/upsell baru diterapkan pada Menu Engineering (POS & F&B).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0436 [POS • Laundry POS • Automation] (complexity S, P2-medium)
- **Deskripsi:** Laundry POS — Automation #6: Otomatisasi workflow + scheduler + queue job diterapkan pada Laundry POS (POS & F&B).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0437 [POS • Multi-Outlet • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** Multi-Outlet — AI Intelligence #7: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Multi-Outlet (POS & F&B).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0438 [POS • KDS • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** KDS — Predictive Analytics #7: Model forecast (MAPE/bias tracking) diterapkan pada KDS (POS & F&B).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0439 [POS • QR Menu • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** QR Menu — BI Dashboard #7: Agregat read-model + cache diterapkan pada QR Menu (POS & F&B).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0440 [POS • Table Reservation • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Table Reservation — UX Improvement #7: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Table Reservation (POS & F&B).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0441 [POS • Menu Engineering • Integration] (complexity S, P2-medium)
- **Deskripsi:** Menu Engineering — Integration #7: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Menu Engineering (POS & F&B).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0442 [POS • Laundry POS • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Laundry POS — Security Hardening #7: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Laundry POS (POS & F&B).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0443 [POS • Multi-Outlet • Performance] (complexity L, P2-medium)
- **Deskripsi:** Multi-Outlet — Performance #8: Index DB + eager loading + cache + queue diterapkan pada Multi-Outlet (POS & F&B).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0444 [POS • KDS • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** KDS — Mobile #8: API Sanctum + responsive Blade / PWA diterapkan pada KDS (POS & F&B).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0445 [POS • QR Menu • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** QR Menu — Monetization #8: Pricing/upsell baru diterapkan pada QR Menu (POS & F&B).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0446 [POS • Table Reservation • Automation] (complexity S, P2-medium)
- **Deskripsi:** Table Reservation — Automation #8: Otomatisasi workflow + scheduler + queue job diterapkan pada Table Reservation (POS & F&B).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0447 [POS • Menu Engineering • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** Menu Engineering — AI Intelligence #8: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Menu Engineering (POS & F&B).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0448 [POS • Laundry POS • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Laundry POS — Predictive Analytics #8: Model forecast (MAPE/bias tracking) diterapkan pada Laundry POS (POS & F&B).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0449 [POS • Multi-Outlet • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** Multi-Outlet — BI Dashboard #9: Agregat read-model + cache diterapkan pada Multi-Outlet (POS & F&B).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0450 [POS • KDS • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** KDS — UX Improvement #9: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada KDS (POS & F&B).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0451 [POS • QR Menu • Integration] (complexity S, P2-medium)
- **Deskripsi:** QR Menu — Integration #9: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada QR Menu (POS & F&B).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0452 [POS • Table Reservation • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Table Reservation — Security Hardening #9: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Table Reservation (POS & F&B).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0453 [POS • Menu Engineering • Performance] (complexity L, P2-medium)
- **Deskripsi:** Menu Engineering — Performance #9: Index DB + eager loading + cache + queue diterapkan pada Menu Engineering (POS & F&B).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0454 [POS • Laundry POS • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** Laundry POS — Mobile #9: API Sanctum + responsive Blade / PWA diterapkan pada Laundry POS (POS & F&B).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0455 [POS • Multi-Outlet • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** Multi-Outlet — Monetization #10: Pricing/upsell baru diterapkan pada Multi-Outlet (POS & F&B).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0456 [POS • KDS • Automation] (complexity S, P3-low)
- **Deskripsi:** KDS — Automation #10: Otomatisasi workflow + scheduler + queue job diterapkan pada KDS (POS & F&B).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0457 [POS • QR Menu • AI Intelligence] (complexity M, P3-low)
- **Deskripsi:** QR Menu — AI Intelligence #10: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada QR Menu (POS & F&B).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0458 [POS • Table Reservation • Predictive Analytics] (complexity L, P3-low)
- **Deskripsi:** Table Reservation — Predictive Analytics #10: Model forecast (MAPE/bias tracking) diterapkan pada Table Reservation (POS & F&B).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0459 [POS • Menu Engineering • BI Dashboard] (complexity XL, P3-low)
- **Deskripsi:** Menu Engineering — BI Dashboard #10: Agregat read-model + cache diterapkan pada Menu Engineering (POS & F&B).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0460 [POS • Laundry POS • UX Improvement] (complexity XS, P3-low)
- **Deskripsi:** Laundry POS — UX Improvement #10: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Laundry POS (POS & F&B).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0461 [POS • Multi-Outlet • Integration] (complexity S, P3-low)
- **Deskripsi:** Multi-Outlet — Integration #11: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Multi-Outlet (POS & F&B).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0462 [POS • KDS • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** KDS — Security Hardening #11: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada KDS (POS & F&B).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0463 [POS • QR Menu • Performance] (complexity L, P3-low)
- **Deskripsi:** QR Menu — Performance #11: Index DB + eager loading + cache + queue diterapkan pada QR Menu (POS & F&B).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0464 [POS • Table Reservation • Mobile] (complexity XL, P3-low)
- **Deskripsi:** Table Reservation — Mobile #11: API Sanctum + responsive Blade / PWA diterapkan pada Table Reservation (POS & F&B).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0465 [POS • Menu Engineering • Monetization] (complexity XS, P3-low)
- **Deskripsi:** Menu Engineering — Monetization #11: Pricing/upsell baru diterapkan pada Menu Engineering (POS & F&B).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0466 [POS • Laundry POS • Automation] (complexity S, P3-low)
- **Deskripsi:** Laundry POS — Automation #11: Otomatisasi workflow + scheduler + queue job diterapkan pada Laundry POS (POS & F&B).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0467 [POS • Multi-Outlet • AI Intelligence] (complexity M, P3-low)
- **Deskripsi:** Multi-Outlet — AI Intelligence #12: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Multi-Outlet (POS & F&B).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0468 [POS • KDS • Predictive Analytics] (complexity L, P3-low)
- **Deskripsi:** KDS — Predictive Analytics #12: Model forecast (MAPE/bias tracking) diterapkan pada KDS (POS & F&B).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0469 [POS • QR Menu • BI Dashboard] (complexity XL, P3-low)
- **Deskripsi:** QR Menu — BI Dashboard #12: Agregat read-model + cache diterapkan pada QR Menu (POS & F&B).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0470 [POS • Table Reservation • UX Improvement] (complexity XS, P3-low)
- **Deskripsi:** Table Reservation — UX Improvement #12: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Table Reservation (POS & F&B).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0471 [POS • Menu Engineering • Integration] (complexity S, P3-low)
- **Deskripsi:** Menu Engineering — Integration #12: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Menu Engineering (POS & F&B).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0472 [POS • Laundry POS • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Laundry POS — Security Hardening #12: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Laundry POS (POS & F&B).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0473 [POS • Multi-Outlet • Performance] (complexity L, P3-low)
- **Deskripsi:** Multi-Outlet — Performance #13: Index DB + eager loading + cache + queue diterapkan pada Multi-Outlet (POS & F&B).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0474 [POS • KDS • Mobile] (complexity XL, P3-low)
- **Deskripsi:** KDS — Mobile #13: API Sanctum + responsive Blade / PWA diterapkan pada KDS (POS & F&B).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0475 [POS • QR Menu • Monetization] (complexity XS, P3-low)
- **Deskripsi:** QR Menu — Monetization #13: Pricing/upsell baru diterapkan pada QR Menu (POS & F&B).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0476 [POS • Table Reservation • Automation] (complexity S, P3-low)
- **Deskripsi:** Table Reservation — Automation #13: Otomatisasi workflow + scheduler + queue job diterapkan pada Table Reservation (POS & F&B).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0477 [POS • Menu Engineering • AI Intelligence] (complexity M, P3-low)
- **Deskripsi:** Menu Engineering — AI Intelligence #13: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Menu Engineering (POS & F&B).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0478 [POS • Laundry POS • Predictive Analytics] (complexity L, P3-low)
- **Deskripsi:** Laundry POS — Predictive Analytics #13: Model forecast (MAPE/bias tracking) diterapkan pada Laundry POS (POS & F&B).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0479 [POS • Multi-Outlet • BI Dashboard] (complexity XL, P3-low)
- **Deskripsi:** Multi-Outlet — BI Dashboard #14: Agregat read-model + cache diterapkan pada Multi-Outlet (POS & F&B).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0480 [POS • KDS • UX Improvement] (complexity XS, P3-low)
- **Deskripsi:** KDS — UX Improvement #14: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada KDS (POS & F&B).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.


## FIN — Finance & Accounting (80 ide)

### HH-0481 [FIN • COA • Security Hardening] (complexity M, P0-critical)
- **Deskripsi:** COA — Security Hardening #1: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada COA (Finance & Accounting).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0482 [FIN • Journal • Performance] (complexity L, P0-critical)
- **Deskripsi:** Journal — Performance #1: Index DB + eager loading + cache + queue diterapkan pada Journal (Finance & Accounting).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0483 [FIN • AR • Mobile] (complexity XL, P0-critical)
- **Deskripsi:** AR — Mobile #1: API Sanctum + responsive Blade / PWA diterapkan pada AR (Finance & Accounting).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0484 [FIN • AP • Monetization] (complexity XS, P0-critical)
- **Deskripsi:** AP — Monetization #1: Pricing/upsell baru diterapkan pada AP (Finance & Accounting).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0485 [FIN • TB • Automation] (complexity S, P0-critical)
- **Deskripsi:** TB — Automation #1: Otomatisasi workflow + scheduler + queue job diterapkan pada TB (Finance & Accounting).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0486 [FIN • P&L • AI Intelligence] (complexity M, P0-critical)
- **Deskripsi:** P&L — AI Intelligence #1: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada P&L (Finance & Accounting).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0487 [FIN • Balance Sheet • Predictive Analytics] (complexity L, P0-critical)
- **Deskripsi:** Balance Sheet — Predictive Analytics #1: Model forecast (MAPE/bias tracking) diterapkan pada Balance Sheet (Finance & Accounting).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0488 [FIN • Coretax • BI Dashboard] (complexity XL, P0-critical)
- **Deskripsi:** Coretax — BI Dashboard #1: Agregat read-model + cache diterapkan pada Coretax (Finance & Accounting).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0489 [FIN • PB1 • UX Improvement] (complexity XS, P0-critical)
- **Deskripsi:** PB1 — UX Improvement #1: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada PB1 (Finance & Accounting).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0490 [FIN • Bank Reco • Integration] (complexity S, P0-critical)
- **Deskripsi:** Bank Reco — Integration #1: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Bank Reco (Finance & Accounting).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0491 [FIN • Budget • Security Hardening] (complexity M, P0-critical)
- **Deskripsi:** Budget — Security Hardening #1: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Budget (Finance & Accounting).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0492 [FIN • Owner Portal • Performance] (complexity L, P0-critical)
- **Deskripsi:** Owner Portal — Performance #1: Index DB + eager loading + cache + queue diterapkan pada Owner Portal (Finance & Accounting).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0493 [FIN • Deposit • Mobile] (complexity XL, P0-critical)
- **Deskripsi:** Deposit — Mobile #1: API Sanctum + responsive Blade / PWA diterapkan pada Deposit (Finance & Accounting).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0494 [FIN • Chargeback • Monetization] (complexity XS, P0-critical)
- **Deskripsi:** Chargeback — Monetization #1: Pricing/upsell baru diterapkan pada Chargeback (Finance & Accounting).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0495 [FIN • FX • Automation] (complexity S, P0-critical)
- **Deskripsi:** FX — Automation #1: Otomatisasi workflow + scheduler + queue job diterapkan pada FX (Finance & Accounting).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0496 [FIN • COA • AI Intelligence] (complexity M, P0-critical)
- **Deskripsi:** COA — AI Intelligence #2: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada COA (Finance & Accounting).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0497 [FIN • Journal • Predictive Analytics] (complexity L, P1-high)
- **Deskripsi:** Journal — Predictive Analytics #2: Model forecast (MAPE/bias tracking) diterapkan pada Journal (Finance & Accounting).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0498 [FIN • AR • BI Dashboard] (complexity XL, P1-high)
- **Deskripsi:** AR — BI Dashboard #2: Agregat read-model + cache diterapkan pada AR (Finance & Accounting).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0499 [FIN • AP • UX Improvement] (complexity XS, P1-high)
- **Deskripsi:** AP — UX Improvement #2: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada AP (Finance & Accounting).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0500 [FIN • TB • Integration] (complexity S, P1-high)
- **Deskripsi:** TB — Integration #2: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada TB (Finance & Accounting).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0501 [FIN • P&L • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** P&L — Security Hardening #2: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada P&L (Finance & Accounting).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0502 [FIN • Balance Sheet • Performance] (complexity L, P2-medium)
- **Deskripsi:** Balance Sheet — Performance #2: Index DB + eager loading + cache + queue diterapkan pada Balance Sheet (Finance & Accounting).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0503 [FIN • Coretax • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** Coretax — Mobile #2: API Sanctum + responsive Blade / PWA diterapkan pada Coretax (Finance & Accounting).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0504 [FIN • PB1 • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** PB1 — Monetization #2: Pricing/upsell baru diterapkan pada PB1 (Finance & Accounting).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0505 [FIN • Bank Reco • Automation] (complexity S, P2-medium)
- **Deskripsi:** Bank Reco — Automation #2: Otomatisasi workflow + scheduler + queue job diterapkan pada Bank Reco (Finance & Accounting).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0506 [FIN • Budget • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** Budget — AI Intelligence #2: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Budget (Finance & Accounting).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0507 [FIN • Owner Portal • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Owner Portal — Predictive Analytics #2: Model forecast (MAPE/bias tracking) diterapkan pada Owner Portal (Finance & Accounting).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0508 [FIN • Deposit • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** Deposit — BI Dashboard #2: Agregat read-model + cache diterapkan pada Deposit (Finance & Accounting).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0509 [FIN • Chargeback • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Chargeback — UX Improvement #2: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Chargeback (Finance & Accounting).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0510 [FIN • FX • Integration] (complexity S, P2-medium)
- **Deskripsi:** FX — Integration #2: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada FX (Finance & Accounting).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0511 [FIN • COA • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** COA — Security Hardening #3: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada COA (Finance & Accounting).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0512 [FIN • Journal • Performance] (complexity L, P2-medium)
- **Deskripsi:** Journal — Performance #3: Index DB + eager loading + cache + queue diterapkan pada Journal (Finance & Accounting).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0513 [FIN • AR • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** AR — Mobile #3: API Sanctum + responsive Blade / PWA diterapkan pada AR (Finance & Accounting).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0514 [FIN • AP • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** AP — Monetization #3: Pricing/upsell baru diterapkan pada AP (Finance & Accounting).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0515 [FIN • TB • Automation] (complexity S, P2-medium)
- **Deskripsi:** TB — Automation #3: Otomatisasi workflow + scheduler + queue job diterapkan pada TB (Finance & Accounting).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0516 [FIN • P&L • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** P&L — AI Intelligence #3: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada P&L (Finance & Accounting).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0517 [FIN • Balance Sheet • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Balance Sheet — Predictive Analytics #3: Model forecast (MAPE/bias tracking) diterapkan pada Balance Sheet (Finance & Accounting).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0518 [FIN • Coretax • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** Coretax — BI Dashboard #3: Agregat read-model + cache diterapkan pada Coretax (Finance & Accounting).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0519 [FIN • PB1 • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** PB1 — UX Improvement #3: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada PB1 (Finance & Accounting).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0520 [FIN • Bank Reco • Integration] (complexity S, P2-medium)
- **Deskripsi:** Bank Reco — Integration #3: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Bank Reco (Finance & Accounting).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0521 [FIN • Budget • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Budget — Security Hardening #3: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Budget (Finance & Accounting).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0522 [FIN • Owner Portal • Performance] (complexity L, P2-medium)
- **Deskripsi:** Owner Portal — Performance #3: Index DB + eager loading + cache + queue diterapkan pada Owner Portal (Finance & Accounting).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0523 [FIN • Deposit • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** Deposit — Mobile #3: API Sanctum + responsive Blade / PWA diterapkan pada Deposit (Finance & Accounting).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0524 [FIN • Chargeback • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** Chargeback — Monetization #3: Pricing/upsell baru diterapkan pada Chargeback (Finance & Accounting).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0525 [FIN • FX • Automation] (complexity S, P2-medium)
- **Deskripsi:** FX — Automation #3: Otomatisasi workflow + scheduler + queue job diterapkan pada FX (Finance & Accounting).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0526 [FIN • COA • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** COA — AI Intelligence #4: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada COA (Finance & Accounting).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0527 [FIN • Journal • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Journal — Predictive Analytics #4: Model forecast (MAPE/bias tracking) diterapkan pada Journal (Finance & Accounting).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0528 [FIN • AR • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** AR — BI Dashboard #4: Agregat read-model + cache diterapkan pada AR (Finance & Accounting).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0529 [FIN • AP • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** AP — UX Improvement #4: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada AP (Finance & Accounting).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0530 [FIN • TB • Integration] (complexity S, P2-medium)
- **Deskripsi:** TB — Integration #4: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada TB (Finance & Accounting).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0531 [FIN • P&L • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** P&L — Security Hardening #4: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada P&L (Finance & Accounting).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0532 [FIN • Balance Sheet • Performance] (complexity L, P2-medium)
- **Deskripsi:** Balance Sheet — Performance #4: Index DB + eager loading + cache + queue diterapkan pada Balance Sheet (Finance & Accounting).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0533 [FIN • Coretax • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** Coretax — Mobile #4: API Sanctum + responsive Blade / PWA diterapkan pada Coretax (Finance & Accounting).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0534 [FIN • PB1 • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** PB1 — Monetization #4: Pricing/upsell baru diterapkan pada PB1 (Finance & Accounting).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0535 [FIN • Bank Reco • Automation] (complexity S, P2-medium)
- **Deskripsi:** Bank Reco — Automation #4: Otomatisasi workflow + scheduler + queue job diterapkan pada Bank Reco (Finance & Accounting).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0536 [FIN • Budget • AI Intelligence] (complexity M, P3-low)
- **Deskripsi:** Budget — AI Intelligence #4: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Budget (Finance & Accounting).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0537 [FIN • Owner Portal • Predictive Analytics] (complexity L, P3-low)
- **Deskripsi:** Owner Portal — Predictive Analytics #4: Model forecast (MAPE/bias tracking) diterapkan pada Owner Portal (Finance & Accounting).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0538 [FIN • Deposit • BI Dashboard] (complexity XL, P3-low)
- **Deskripsi:** Deposit — BI Dashboard #4: Agregat read-model + cache diterapkan pada Deposit (Finance & Accounting).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0539 [FIN • Chargeback • UX Improvement] (complexity XS, P3-low)
- **Deskripsi:** Chargeback — UX Improvement #4: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Chargeback (Finance & Accounting).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0540 [FIN • FX • Integration] (complexity S, P3-low)
- **Deskripsi:** FX — Integration #4: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada FX (Finance & Accounting).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0541 [FIN • COA • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** COA — Security Hardening #5: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada COA (Finance & Accounting).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0542 [FIN • Journal • Performance] (complexity L, P3-low)
- **Deskripsi:** Journal — Performance #5: Index DB + eager loading + cache + queue diterapkan pada Journal (Finance & Accounting).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0543 [FIN • AR • Mobile] (complexity XL, P3-low)
- **Deskripsi:** AR — Mobile #5: API Sanctum + responsive Blade / PWA diterapkan pada AR (Finance & Accounting).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0544 [FIN • AP • Monetization] (complexity XS, P3-low)
- **Deskripsi:** AP — Monetization #5: Pricing/upsell baru diterapkan pada AP (Finance & Accounting).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0545 [FIN • TB • Automation] (complexity S, P3-low)
- **Deskripsi:** TB — Automation #5: Otomatisasi workflow + scheduler + queue job diterapkan pada TB (Finance & Accounting).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0546 [FIN • P&L • AI Intelligence] (complexity M, P3-low)
- **Deskripsi:** P&L — AI Intelligence #5: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada P&L (Finance & Accounting).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0547 [FIN • Balance Sheet • Predictive Analytics] (complexity L, P3-low)
- **Deskripsi:** Balance Sheet — Predictive Analytics #5: Model forecast (MAPE/bias tracking) diterapkan pada Balance Sheet (Finance & Accounting).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0548 [FIN • Coretax • BI Dashboard] (complexity XL, P3-low)
- **Deskripsi:** Coretax — BI Dashboard #5: Agregat read-model + cache diterapkan pada Coretax (Finance & Accounting).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0549 [FIN • PB1 • UX Improvement] (complexity XS, P3-low)
- **Deskripsi:** PB1 — UX Improvement #5: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada PB1 (Finance & Accounting).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0550 [FIN • Bank Reco • Integration] (complexity S, P3-low)
- **Deskripsi:** Bank Reco — Integration #5: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Bank Reco (Finance & Accounting).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0551 [FIN • Budget • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Budget — Security Hardening #5: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Budget (Finance & Accounting).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0552 [FIN • Owner Portal • Performance] (complexity L, P3-low)
- **Deskripsi:** Owner Portal — Performance #5: Index DB + eager loading + cache + queue diterapkan pada Owner Portal (Finance & Accounting).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0553 [FIN • Deposit • Mobile] (complexity XL, P3-low)
- **Deskripsi:** Deposit — Mobile #5: API Sanctum + responsive Blade / PWA diterapkan pada Deposit (Finance & Accounting).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0554 [FIN • Chargeback • Monetization] (complexity XS, P3-low)
- **Deskripsi:** Chargeback — Monetization #5: Pricing/upsell baru diterapkan pada Chargeback (Finance & Accounting).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0555 [FIN • FX • Automation] (complexity S, P3-low)
- **Deskripsi:** FX — Automation #5: Otomatisasi workflow + scheduler + queue job diterapkan pada FX (Finance & Accounting).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0556 [FIN • COA • AI Intelligence] (complexity M, P3-low)
- **Deskripsi:** COA — AI Intelligence #6: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada COA (Finance & Accounting).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0557 [FIN • Journal • Predictive Analytics] (complexity L, P3-low)
- **Deskripsi:** Journal — Predictive Analytics #6: Model forecast (MAPE/bias tracking) diterapkan pada Journal (Finance & Accounting).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0558 [FIN • AR • BI Dashboard] (complexity XL, P3-low)
- **Deskripsi:** AR — BI Dashboard #6: Agregat read-model + cache diterapkan pada AR (Finance & Accounting).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0559 [FIN • AP • UX Improvement] (complexity XS, P3-low)
- **Deskripsi:** AP — UX Improvement #6: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada AP (Finance & Accounting).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0560 [FIN • TB • Integration] (complexity S, P3-low)
- **Deskripsi:** TB — Integration #6: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada TB (Finance & Accounting).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.


## GR — Guest & CRM (80 ide)

### HH-0561 [GR • Guest 360 • Performance] (complexity L, P1-high)
- **Deskripsi:** Guest 360 — Performance #1: Index DB + eager loading + cache + queue diterapkan pada Guest 360 (Guest & CRM).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0562 [GR • LTV/RFM • Mobile] (complexity XL, P1-high)
- **Deskripsi:** LTV/RFM — Mobile #1: API Sanctum + responsive Blade / PWA diterapkan pada LTV/RFM (Guest & CRM).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0563 [GR • Loyalty • Monetization] (complexity XS, P1-high)
- **Deskripsi:** Loyalty — Monetization #1: Pricing/upsell baru diterapkan pada Loyalty (Guest & CRM).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0564 [GR • Preference Learning • Automation] (complexity S, P1-high)
- **Deskripsi:** Preference Learning — Automation #1: Otomatisasi workflow + scheduler + queue job diterapkan pada Preference Learning (Guest & CRM).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0565 [GR • Cross-Property • AI Intelligence] (complexity M, P1-high)
- **Deskripsi:** Cross-Property — AI Intelligence #1: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Cross-Property (Guest & CRM).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0566 [GR • Portal • Predictive Analytics] (complexity L, P1-high)
- **Deskripsi:** Portal — Predictive Analytics #1: Model forecast (MAPE/bias tracking) diterapkan pada Portal (Guest & CRM).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0567 [GR • Concierge WA • BI Dashboard] (complexity XL, P1-high)
- **Deskripsi:** Concierge WA — BI Dashboard #1: Agregat read-model + cache diterapkan pada Concierge WA (Guest & CRM).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0568 [GR • Survey • UX Improvement] (complexity XS, P1-high)
- **Deskripsi:** Survey — UX Improvement #1: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Survey (Guest & CRM).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0569 [GR • Guest 360 • Integration] (complexity S, P1-high)
- **Deskripsi:** Guest 360 — Integration #2: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Guest 360 (Guest & CRM).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0570 [GR • LTV/RFM • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** LTV/RFM — Security Hardening #2: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada LTV/RFM (Guest & CRM).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0571 [GR • Loyalty • Performance] (complexity L, P1-high)
- **Deskripsi:** Loyalty — Performance #2: Index DB + eager loading + cache + queue diterapkan pada Loyalty (Guest & CRM).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0572 [GR • Preference Learning • Mobile] (complexity XL, P1-high)
- **Deskripsi:** Preference Learning — Mobile #2: API Sanctum + responsive Blade / PWA diterapkan pada Preference Learning (Guest & CRM).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0573 [GR • Cross-Property • Monetization] (complexity XS, P1-high)
- **Deskripsi:** Cross-Property — Monetization #2: Pricing/upsell baru diterapkan pada Cross-Property (Guest & CRM).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0574 [GR • Portal • Automation] (complexity S, P1-high)
- **Deskripsi:** Portal — Automation #2: Otomatisasi workflow + scheduler + queue job diterapkan pada Portal (Guest & CRM).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0575 [GR • Concierge WA • AI Intelligence] (complexity M, P1-high)
- **Deskripsi:** Concierge WA — AI Intelligence #2: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Concierge WA (Guest & CRM).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0576 [GR • Survey • Predictive Analytics] (complexity L, P1-high)
- **Deskripsi:** Survey — Predictive Analytics #2: Model forecast (MAPE/bias tracking) diterapkan pada Survey (Guest & CRM).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0577 [GR • Guest 360 • BI Dashboard] (complexity XL, P1-high)
- **Deskripsi:** Guest 360 — BI Dashboard #3: Agregat read-model + cache diterapkan pada Guest 360 (Guest & CRM).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0578 [GR • LTV/RFM • UX Improvement] (complexity XS, P1-high)
- **Deskripsi:** LTV/RFM — UX Improvement #3: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada LTV/RFM (Guest & CRM).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0579 [GR • Loyalty • Integration] (complexity S, P1-high)
- **Deskripsi:** Loyalty — Integration #3: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Loyalty (Guest & CRM).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0580 [GR • Preference Learning • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Preference Learning — Security Hardening #3: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Preference Learning (Guest & CRM).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0581 [GR • Cross-Property • Performance] (complexity L, P2-medium)
- **Deskripsi:** Cross-Property — Performance #3: Index DB + eager loading + cache + queue diterapkan pada Cross-Property (Guest & CRM).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0582 [GR • Portal • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** Portal — Mobile #3: API Sanctum + responsive Blade / PWA diterapkan pada Portal (Guest & CRM).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0583 [GR • Concierge WA • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** Concierge WA — Monetization #3: Pricing/upsell baru diterapkan pada Concierge WA (Guest & CRM).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0584 [GR • Survey • Automation] (complexity S, P2-medium)
- **Deskripsi:** Survey — Automation #3: Otomatisasi workflow + scheduler + queue job diterapkan pada Survey (Guest & CRM).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0585 [GR • Guest 360 • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** Guest 360 — AI Intelligence #4: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Guest 360 (Guest & CRM).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0586 [GR • LTV/RFM • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** LTV/RFM — Predictive Analytics #4: Model forecast (MAPE/bias tracking) diterapkan pada LTV/RFM (Guest & CRM).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0587 [GR • Loyalty • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** Loyalty — BI Dashboard #4: Agregat read-model + cache diterapkan pada Loyalty (Guest & CRM).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0588 [GR • Preference Learning • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Preference Learning — UX Improvement #4: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Preference Learning (Guest & CRM).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0589 [GR • Cross-Property • Integration] (complexity S, P2-medium)
- **Deskripsi:** Cross-Property — Integration #4: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Cross-Property (Guest & CRM).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0590 [GR • Portal • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Portal — Security Hardening #4: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Portal (Guest & CRM).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0591 [GR • Concierge WA • Performance] (complexity L, P2-medium)
- **Deskripsi:** Concierge WA — Performance #4: Index DB + eager loading + cache + queue diterapkan pada Concierge WA (Guest & CRM).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0592 [GR • Survey • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** Survey — Mobile #4: API Sanctum + responsive Blade / PWA diterapkan pada Survey (Guest & CRM).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0593 [GR • Guest 360 • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** Guest 360 — Monetization #5: Pricing/upsell baru diterapkan pada Guest 360 (Guest & CRM).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0594 [GR • LTV/RFM • Automation] (complexity S, P2-medium)
- **Deskripsi:** LTV/RFM — Automation #5: Otomatisasi workflow + scheduler + queue job diterapkan pada LTV/RFM (Guest & CRM).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0595 [GR • Loyalty • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** Loyalty — AI Intelligence #5: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Loyalty (Guest & CRM).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0596 [GR • Preference Learning • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Preference Learning — Predictive Analytics #5: Model forecast (MAPE/bias tracking) diterapkan pada Preference Learning (Guest & CRM).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0597 [GR • Cross-Property • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** Cross-Property — BI Dashboard #5: Agregat read-model + cache diterapkan pada Cross-Property (Guest & CRM).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0598 [GR • Portal • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Portal — UX Improvement #5: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Portal (Guest & CRM).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0599 [GR • Concierge WA • Integration] (complexity S, P2-medium)
- **Deskripsi:** Concierge WA — Integration #5: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Concierge WA (Guest & CRM).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0600 [GR • Survey • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Survey — Security Hardening #5: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Survey (Guest & CRM).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0601 [GR • Guest 360 • Performance] (complexity L, P2-medium)
- **Deskripsi:** Guest 360 — Performance #6: Index DB + eager loading + cache + queue diterapkan pada Guest 360 (Guest & CRM).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0602 [GR • LTV/RFM • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** LTV/RFM — Mobile #6: API Sanctum + responsive Blade / PWA diterapkan pada LTV/RFM (Guest & CRM).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0603 [GR • Loyalty • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** Loyalty — Monetization #6: Pricing/upsell baru diterapkan pada Loyalty (Guest & CRM).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0604 [GR • Preference Learning • Automation] (complexity S, P2-medium)
- **Deskripsi:** Preference Learning — Automation #6: Otomatisasi workflow + scheduler + queue job diterapkan pada Preference Learning (Guest & CRM).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0605 [GR • Cross-Property • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** Cross-Property — AI Intelligence #6: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Cross-Property (Guest & CRM).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0606 [GR • Portal • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Portal — Predictive Analytics #6: Model forecast (MAPE/bias tracking) diterapkan pada Portal (Guest & CRM).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0607 [GR • Concierge WA • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** Concierge WA — BI Dashboard #6: Agregat read-model + cache diterapkan pada Concierge WA (Guest & CRM).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0608 [GR • Survey • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Survey — UX Improvement #6: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Survey (Guest & CRM).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0609 [GR • Guest 360 • Integration] (complexity S, P2-medium)
- **Deskripsi:** Guest 360 — Integration #7: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Guest 360 (Guest & CRM).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0610 [GR • LTV/RFM • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** LTV/RFM — Security Hardening #7: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada LTV/RFM (Guest & CRM).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0611 [GR • Loyalty • Performance] (complexity L, P2-medium)
- **Deskripsi:** Loyalty — Performance #7: Index DB + eager loading + cache + queue diterapkan pada Loyalty (Guest & CRM).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0612 [GR • Preference Learning • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** Preference Learning — Mobile #7: API Sanctum + responsive Blade / PWA diterapkan pada Preference Learning (Guest & CRM).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0613 [GR • Cross-Property • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** Cross-Property — Monetization #7: Pricing/upsell baru diterapkan pada Cross-Property (Guest & CRM).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0614 [GR • Portal • Automation] (complexity S, P2-medium)
- **Deskripsi:** Portal — Automation #7: Otomatisasi workflow + scheduler + queue job diterapkan pada Portal (Guest & CRM).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0615 [GR • Concierge WA • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** Concierge WA — AI Intelligence #7: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Concierge WA (Guest & CRM).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0616 [GR • Survey • Predictive Analytics] (complexity L, P3-low)
- **Deskripsi:** Survey — Predictive Analytics #7: Model forecast (MAPE/bias tracking) diterapkan pada Survey (Guest & CRM).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0617 [GR • Guest 360 • BI Dashboard] (complexity XL, P3-low)
- **Deskripsi:** Guest 360 — BI Dashboard #8: Agregat read-model + cache diterapkan pada Guest 360 (Guest & CRM).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0618 [GR • LTV/RFM • UX Improvement] (complexity XS, P3-low)
- **Deskripsi:** LTV/RFM — UX Improvement #8: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada LTV/RFM (Guest & CRM).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0619 [GR • Loyalty • Integration] (complexity S, P3-low)
- **Deskripsi:** Loyalty — Integration #8: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Loyalty (Guest & CRM).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0620 [GR • Preference Learning • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Preference Learning — Security Hardening #8: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Preference Learning (Guest & CRM).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0621 [GR • Cross-Property • Performance] (complexity L, P3-low)
- **Deskripsi:** Cross-Property — Performance #8: Index DB + eager loading + cache + queue diterapkan pada Cross-Property (Guest & CRM).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0622 [GR • Portal • Mobile] (complexity XL, P3-low)
- **Deskripsi:** Portal — Mobile #8: API Sanctum + responsive Blade / PWA diterapkan pada Portal (Guest & CRM).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0623 [GR • Concierge WA • Monetization] (complexity XS, P3-low)
- **Deskripsi:** Concierge WA — Monetization #8: Pricing/upsell baru diterapkan pada Concierge WA (Guest & CRM).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0624 [GR • Survey • Automation] (complexity S, P3-low)
- **Deskripsi:** Survey — Automation #8: Otomatisasi workflow + scheduler + queue job diterapkan pada Survey (Guest & CRM).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0625 [GR • Guest 360 • AI Intelligence] (complexity M, P3-low)
- **Deskripsi:** Guest 360 — AI Intelligence #9: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Guest 360 (Guest & CRM).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0626 [GR • LTV/RFM • Predictive Analytics] (complexity L, P3-low)
- **Deskripsi:** LTV/RFM — Predictive Analytics #9: Model forecast (MAPE/bias tracking) diterapkan pada LTV/RFM (Guest & CRM).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0627 [GR • Loyalty • BI Dashboard] (complexity XL, P3-low)
- **Deskripsi:** Loyalty — BI Dashboard #9: Agregat read-model + cache diterapkan pada Loyalty (Guest & CRM).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0628 [GR • Preference Learning • UX Improvement] (complexity XS, P3-low)
- **Deskripsi:** Preference Learning — UX Improvement #9: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Preference Learning (Guest & CRM).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0629 [GR • Cross-Property • Integration] (complexity S, P3-low)
- **Deskripsi:** Cross-Property — Integration #9: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Cross-Property (Guest & CRM).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0630 [GR • Portal • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Portal — Security Hardening #9: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Portal (Guest & CRM).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0631 [GR • Concierge WA • Performance] (complexity L, P3-low)
- **Deskripsi:** Concierge WA — Performance #9: Index DB + eager loading + cache + queue diterapkan pada Concierge WA (Guest & CRM).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0632 [GR • Survey • Mobile] (complexity XL, P3-low)
- **Deskripsi:** Survey — Mobile #9: API Sanctum + responsive Blade / PWA diterapkan pada Survey (Guest & CRM).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0633 [GR • Guest 360 • Monetization] (complexity XS, P3-low)
- **Deskripsi:** Guest 360 — Monetization #10: Pricing/upsell baru diterapkan pada Guest 360 (Guest & CRM).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0634 [GR • LTV/RFM • Automation] (complexity S, P3-low)
- **Deskripsi:** LTV/RFM — Automation #10: Otomatisasi workflow + scheduler + queue job diterapkan pada LTV/RFM (Guest & CRM).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0635 [GR • Loyalty • AI Intelligence] (complexity M, P3-low)
- **Deskripsi:** Loyalty — AI Intelligence #10: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Loyalty (Guest & CRM).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0636 [GR • Preference Learning • Predictive Analytics] (complexity L, P3-low)
- **Deskripsi:** Preference Learning — Predictive Analytics #10: Model forecast (MAPE/bias tracking) diterapkan pada Preference Learning (Guest & CRM).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0637 [GR • Cross-Property • BI Dashboard] (complexity XL, P3-low)
- **Deskripsi:** Cross-Property — BI Dashboard #10: Agregat read-model + cache diterapkan pada Cross-Property (Guest & CRM).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0638 [GR • Portal • UX Improvement] (complexity XS, P3-low)
- **Deskripsi:** Portal — UX Improvement #10: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Portal (Guest & CRM).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0639 [GR • Concierge WA • Integration] (complexity S, P3-low)
- **Deskripsi:** Concierge WA — Integration #10: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Concierge WA (Guest & CRM).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0640 [GR • Survey • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Survey — Security Hardening #10: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Survey (Guest & CRM).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.


## MKT — Marketing (80 ide)

### HH-0641 [MKT • WA Blast • Mobile] (complexity XL, P1-high)
- **Deskripsi:** WA Blast — Mobile #1: API Sanctum + responsive Blade / PWA diterapkan pada WA Blast (Marketing).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0642 [MKT • Drip • Monetization] (complexity XS, P1-high)
- **Deskripsi:** Drip — Monetization #1: Pricing/upsell baru diterapkan pada Drip (Marketing).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0643 [MKT • Referral • Automation] (complexity S, P1-high)
- **Deskripsi:** Referral — Automation #1: Otomatisasi workflow + scheduler + queue job diterapkan pada Referral (Marketing).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0644 [MKT • Review Aggregator • AI Intelligence] (complexity M, P1-high)
- **Deskripsi:** Review Aggregator — AI Intelligence #1: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Review Aggregator (Marketing).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0645 [MKT • Social Poster • Predictive Analytics] (complexity L, P1-high)
- **Deskripsi:** Social Poster — Predictive Analytics #1: Model forecast (MAPE/bias tracking) diterapkan pada Social Poster (Marketing).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0646 [MKT • Hotel Ads • BI Dashboard] (complexity XL, P1-high)
- **Deskripsi:** Hotel Ads — BI Dashboard #1: Agregat read-model + cache diterapkan pada Hotel Ads (Marketing).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0647 [MKT • Metasearch • UX Improvement] (complexity XS, P1-high)
- **Deskripsi:** Metasearch — UX Improvement #1: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Metasearch (Marketing).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0648 [MKT • Blog • Integration] (complexity S, P1-high)
- **Deskripsi:** Blog — Integration #1: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Blog (Marketing).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0649 [MKT • WA Blast • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** WA Blast — Security Hardening #2: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada WA Blast (Marketing).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0650 [MKT • Drip • Performance] (complexity L, P1-high)
- **Deskripsi:** Drip — Performance #2: Index DB + eager loading + cache + queue diterapkan pada Drip (Marketing).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0651 [MKT • Referral • Mobile] (complexity XL, P1-high)
- **Deskripsi:** Referral — Mobile #2: API Sanctum + responsive Blade / PWA diterapkan pada Referral (Marketing).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0652 [MKT • Review Aggregator • Monetization] (complexity XS, P1-high)
- **Deskripsi:** Review Aggregator — Monetization #2: Pricing/upsell baru diterapkan pada Review Aggregator (Marketing).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0653 [MKT • Social Poster • Automation] (complexity S, P1-high)
- **Deskripsi:** Social Poster — Automation #2: Otomatisasi workflow + scheduler + queue job diterapkan pada Social Poster (Marketing).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0654 [MKT • Hotel Ads • AI Intelligence] (complexity M, P1-high)
- **Deskripsi:** Hotel Ads — AI Intelligence #2: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Hotel Ads (Marketing).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0655 [MKT • Metasearch • Predictive Analytics] (complexity L, P1-high)
- **Deskripsi:** Metasearch — Predictive Analytics #2: Model forecast (MAPE/bias tracking) diterapkan pada Metasearch (Marketing).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0656 [MKT • Blog • BI Dashboard] (complexity XL, P1-high)
- **Deskripsi:** Blog — BI Dashboard #2: Agregat read-model + cache diterapkan pada Blog (Marketing).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0657 [MKT • WA Blast • UX Improvement] (complexity XS, P1-high)
- **Deskripsi:** WA Blast — UX Improvement #3: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada WA Blast (Marketing).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0658 [MKT • Drip • Integration] (complexity S, P1-high)
- **Deskripsi:** Drip — Integration #3: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Drip (Marketing).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0659 [MKT • Referral • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Referral — Security Hardening #3: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Referral (Marketing).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0660 [MKT • Review Aggregator • Performance] (complexity L, P1-high)
- **Deskripsi:** Review Aggregator — Performance #3: Index DB + eager loading + cache + queue diterapkan pada Review Aggregator (Marketing).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0661 [MKT • Social Poster • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** Social Poster — Mobile #3: API Sanctum + responsive Blade / PWA diterapkan pada Social Poster (Marketing).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0662 [MKT • Hotel Ads • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** Hotel Ads — Monetization #3: Pricing/upsell baru diterapkan pada Hotel Ads (Marketing).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0663 [MKT • Metasearch • Automation] (complexity S, P2-medium)
- **Deskripsi:** Metasearch — Automation #3: Otomatisasi workflow + scheduler + queue job diterapkan pada Metasearch (Marketing).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0664 [MKT • Blog • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** Blog — AI Intelligence #3: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Blog (Marketing).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0665 [MKT • WA Blast • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** WA Blast — Predictive Analytics #4: Model forecast (MAPE/bias tracking) diterapkan pada WA Blast (Marketing).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0666 [MKT • Drip • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** Drip — BI Dashboard #4: Agregat read-model + cache diterapkan pada Drip (Marketing).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0667 [MKT • Referral • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Referral — UX Improvement #4: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Referral (Marketing).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0668 [MKT • Review Aggregator • Integration] (complexity S, P2-medium)
- **Deskripsi:** Review Aggregator — Integration #4: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Review Aggregator (Marketing).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0669 [MKT • Social Poster • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Social Poster — Security Hardening #4: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Social Poster (Marketing).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0670 [MKT • Hotel Ads • Performance] (complexity L, P2-medium)
- **Deskripsi:** Hotel Ads — Performance #4: Index DB + eager loading + cache + queue diterapkan pada Hotel Ads (Marketing).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0671 [MKT • Metasearch • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** Metasearch — Mobile #4: API Sanctum + responsive Blade / PWA diterapkan pada Metasearch (Marketing).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0672 [MKT • Blog • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** Blog — Monetization #4: Pricing/upsell baru diterapkan pada Blog (Marketing).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0673 [MKT • WA Blast • Automation] (complexity S, P2-medium)
- **Deskripsi:** WA Blast — Automation #5: Otomatisasi workflow + scheduler + queue job diterapkan pada WA Blast (Marketing).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0674 [MKT • Drip • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** Drip — AI Intelligence #5: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Drip (Marketing).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0675 [MKT • Referral • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Referral — Predictive Analytics #5: Model forecast (MAPE/bias tracking) diterapkan pada Referral (Marketing).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0676 [MKT • Review Aggregator • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** Review Aggregator — BI Dashboard #5: Agregat read-model + cache diterapkan pada Review Aggregator (Marketing).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0677 [MKT • Social Poster • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Social Poster — UX Improvement #5: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Social Poster (Marketing).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0678 [MKT • Hotel Ads • Integration] (complexity S, P2-medium)
- **Deskripsi:** Hotel Ads — Integration #5: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Hotel Ads (Marketing).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0679 [MKT • Metasearch • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Metasearch — Security Hardening #5: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Metasearch (Marketing).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0680 [MKT • Blog • Performance] (complexity L, P2-medium)
- **Deskripsi:** Blog — Performance #5: Index DB + eager loading + cache + queue diterapkan pada Blog (Marketing).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0681 [MKT • WA Blast • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** WA Blast — Mobile #6: API Sanctum + responsive Blade / PWA diterapkan pada WA Blast (Marketing).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0682 [MKT • Drip • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** Drip — Monetization #6: Pricing/upsell baru diterapkan pada Drip (Marketing).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0683 [MKT • Referral • Automation] (complexity S, P2-medium)
- **Deskripsi:** Referral — Automation #6: Otomatisasi workflow + scheduler + queue job diterapkan pada Referral (Marketing).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0684 [MKT • Review Aggregator • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** Review Aggregator — AI Intelligence #6: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Review Aggregator (Marketing).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0685 [MKT • Social Poster • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Social Poster — Predictive Analytics #6: Model forecast (MAPE/bias tracking) diterapkan pada Social Poster (Marketing).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0686 [MKT • Hotel Ads • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** Hotel Ads — BI Dashboard #6: Agregat read-model + cache diterapkan pada Hotel Ads (Marketing).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0687 [MKT • Metasearch • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Metasearch — UX Improvement #6: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Metasearch (Marketing).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0688 [MKT • Blog • Integration] (complexity S, P2-medium)
- **Deskripsi:** Blog — Integration #6: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Blog (Marketing).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0689 [MKT • WA Blast • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** WA Blast — Security Hardening #7: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada WA Blast (Marketing).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0690 [MKT • Drip • Performance] (complexity L, P2-medium)
- **Deskripsi:** Drip — Performance #7: Index DB + eager loading + cache + queue diterapkan pada Drip (Marketing).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0691 [MKT • Referral • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** Referral — Mobile #7: API Sanctum + responsive Blade / PWA diterapkan pada Referral (Marketing).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0692 [MKT • Review Aggregator • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** Review Aggregator — Monetization #7: Pricing/upsell baru diterapkan pada Review Aggregator (Marketing).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0693 [MKT • Social Poster • Automation] (complexity S, P2-medium)
- **Deskripsi:** Social Poster — Automation #7: Otomatisasi workflow + scheduler + queue job diterapkan pada Social Poster (Marketing).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0694 [MKT • Hotel Ads • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** Hotel Ads — AI Intelligence #7: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Hotel Ads (Marketing).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0695 [MKT • Metasearch • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Metasearch — Predictive Analytics #7: Model forecast (MAPE/bias tracking) diterapkan pada Metasearch (Marketing).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0696 [MKT • Blog • BI Dashboard] (complexity XL, P3-low)
- **Deskripsi:** Blog — BI Dashboard #7: Agregat read-model + cache diterapkan pada Blog (Marketing).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0697 [MKT • WA Blast • UX Improvement] (complexity XS, P3-low)
- **Deskripsi:** WA Blast — UX Improvement #8: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada WA Blast (Marketing).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0698 [MKT • Drip • Integration] (complexity S, P3-low)
- **Deskripsi:** Drip — Integration #8: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Drip (Marketing).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0699 [MKT • Referral • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Referral — Security Hardening #8: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Referral (Marketing).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0700 [MKT • Review Aggregator • Performance] (complexity L, P3-low)
- **Deskripsi:** Review Aggregator — Performance #8: Index DB + eager loading + cache + queue diterapkan pada Review Aggregator (Marketing).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0701 [MKT • Social Poster • Mobile] (complexity XL, P3-low)
- **Deskripsi:** Social Poster — Mobile #8: API Sanctum + responsive Blade / PWA diterapkan pada Social Poster (Marketing).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0702 [MKT • Hotel Ads • Monetization] (complexity XS, P3-low)
- **Deskripsi:** Hotel Ads — Monetization #8: Pricing/upsell baru diterapkan pada Hotel Ads (Marketing).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0703 [MKT • Metasearch • Automation] (complexity S, P3-low)
- **Deskripsi:** Metasearch — Automation #8: Otomatisasi workflow + scheduler + queue job diterapkan pada Metasearch (Marketing).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0704 [MKT • Blog • AI Intelligence] (complexity M, P3-low)
- **Deskripsi:** Blog — AI Intelligence #8: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Blog (Marketing).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0705 [MKT • WA Blast • Predictive Analytics] (complexity L, P3-low)
- **Deskripsi:** WA Blast — Predictive Analytics #9: Model forecast (MAPE/bias tracking) diterapkan pada WA Blast (Marketing).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0706 [MKT • Drip • BI Dashboard] (complexity XL, P3-low)
- **Deskripsi:** Drip — BI Dashboard #9: Agregat read-model + cache diterapkan pada Drip (Marketing).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0707 [MKT • Referral • UX Improvement] (complexity XS, P3-low)
- **Deskripsi:** Referral — UX Improvement #9: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Referral (Marketing).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0708 [MKT • Review Aggregator • Integration] (complexity S, P3-low)
- **Deskripsi:** Review Aggregator — Integration #9: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Review Aggregator (Marketing).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0709 [MKT • Social Poster • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Social Poster — Security Hardening #9: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Social Poster (Marketing).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0710 [MKT • Hotel Ads • Performance] (complexity L, P3-low)
- **Deskripsi:** Hotel Ads — Performance #9: Index DB + eager loading + cache + queue diterapkan pada Hotel Ads (Marketing).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0711 [MKT • Metasearch • Mobile] (complexity XL, P3-low)
- **Deskripsi:** Metasearch — Mobile #9: API Sanctum + responsive Blade / PWA diterapkan pada Metasearch (Marketing).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0712 [MKT • Blog • Monetization] (complexity XS, P3-low)
- **Deskripsi:** Blog — Monetization #9: Pricing/upsell baru diterapkan pada Blog (Marketing).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0713 [MKT • WA Blast • Automation] (complexity S, P3-low)
- **Deskripsi:** WA Blast — Automation #10: Otomatisasi workflow + scheduler + queue job diterapkan pada WA Blast (Marketing).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0714 [MKT • Drip • AI Intelligence] (complexity M, P3-low)
- **Deskripsi:** Drip — AI Intelligence #10: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Drip (Marketing).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0715 [MKT • Referral • Predictive Analytics] (complexity L, P3-low)
- **Deskripsi:** Referral — Predictive Analytics #10: Model forecast (MAPE/bias tracking) diterapkan pada Referral (Marketing).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0716 [MKT • Review Aggregator • BI Dashboard] (complexity XL, P3-low)
- **Deskripsi:** Review Aggregator — BI Dashboard #10: Agregat read-model + cache diterapkan pada Review Aggregator (Marketing).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0717 [MKT • Social Poster • UX Improvement] (complexity XS, P3-low)
- **Deskripsi:** Social Poster — UX Improvement #10: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Social Poster (Marketing).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0718 [MKT • Hotel Ads • Integration] (complexity S, P3-low)
- **Deskripsi:** Hotel Ads — Integration #10: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Hotel Ads (Marketing).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0719 [MKT • Metasearch • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Metasearch — Security Hardening #10: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Metasearch (Marketing).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0720 [MKT • Blog • Performance] (complexity L, P3-low)
- **Deskripsi:** Blog — Performance #10: Index DB + eager loading + cache + queue diterapkan pada Blog (Marketing).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.


## IOT — IoT & Smart Room (80 ide)

### HH-0721 [IOT • Devices • Monetization] (complexity XS, P1-high)
- **Deskripsi:** Devices — Monetization #1: Pricing/upsell baru diterapkan pada Devices (IoT & Smart Room).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0722 [IOT • Device Control • Automation] (complexity S, P1-high)
- **Deskripsi:** Device Control — Automation #1: Otomatisasi workflow + scheduler + queue job diterapkan pada Device Control (IoT & Smart Room).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0723 [IOT • Energy Monitoring • AI Intelligence] (complexity M, P1-high)
- **Deskripsi:** Energy Monitoring — AI Intelligence #1: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Energy Monitoring (IoT & Smart Room).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0724 [IOT • Energy Saving • Predictive Analytics] (complexity L, P1-high)
- **Deskripsi:** Energy Saving — Predictive Analytics #1: Model forecast (MAPE/bias tracking) diterapkan pada Energy Saving (IoT & Smart Room).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0725 [IOT • Auto Welcome • BI Dashboard] (complexity XL, P1-high)
- **Deskripsi:** Auto Welcome — BI Dashboard #1: Agregat read-model + cache diterapkan pada Auto Welcome (IoT & Smart Room).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0726 [IOT • Carbon • UX Improvement] (complexity XS, P1-high)
- **Deskripsi:** Carbon — UX Improvement #1: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Carbon (IoT & Smart Room).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0727 [IOT • Devices • Integration] (complexity S, P1-high)
- **Deskripsi:** Devices — Integration #2: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Devices (IoT & Smart Room).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0728 [IOT • Device Control • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Device Control — Security Hardening #2: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Device Control (IoT & Smart Room).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0729 [IOT • Energy Monitoring • Performance] (complexity L, P1-high)
- **Deskripsi:** Energy Monitoring — Performance #2: Index DB + eager loading + cache + queue diterapkan pada Energy Monitoring (IoT & Smart Room).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0730 [IOT • Energy Saving • Mobile] (complexity XL, P1-high)
- **Deskripsi:** Energy Saving — Mobile #2: API Sanctum + responsive Blade / PWA diterapkan pada Energy Saving (IoT & Smart Room).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0731 [IOT • Auto Welcome • Monetization] (complexity XS, P1-high)
- **Deskripsi:** Auto Welcome — Monetization #2: Pricing/upsell baru diterapkan pada Auto Welcome (IoT & Smart Room).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0732 [IOT • Carbon • Automation] (complexity S, P1-high)
- **Deskripsi:** Carbon — Automation #2: Otomatisasi workflow + scheduler + queue job diterapkan pada Carbon (IoT & Smart Room).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0733 [IOT • Devices • AI Intelligence] (complexity M, P1-high)
- **Deskripsi:** Devices — AI Intelligence #3: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Devices (IoT & Smart Room).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0734 [IOT • Device Control • Predictive Analytics] (complexity L, P1-high)
- **Deskripsi:** Device Control — Predictive Analytics #3: Model forecast (MAPE/bias tracking) diterapkan pada Device Control (IoT & Smart Room).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0735 [IOT • Energy Monitoring • BI Dashboard] (complexity XL, P1-high)
- **Deskripsi:** Energy Monitoring — BI Dashboard #3: Agregat read-model + cache diterapkan pada Energy Monitoring (IoT & Smart Room).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0736 [IOT • Energy Saving • UX Improvement] (complexity XS, P1-high)
- **Deskripsi:** Energy Saving — UX Improvement #3: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Energy Saving (IoT & Smart Room).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0737 [IOT • Auto Welcome • Integration] (complexity S, P1-high)
- **Deskripsi:** Auto Welcome — Integration #3: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Auto Welcome (IoT & Smart Room).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0738 [IOT • Carbon • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Carbon — Security Hardening #3: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Carbon (IoT & Smart Room).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0739 [IOT • Devices • Performance] (complexity L, P1-high)
- **Deskripsi:** Devices — Performance #4: Index DB + eager loading + cache + queue diterapkan pada Devices (IoT & Smart Room).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0740 [IOT • Device Control • Mobile] (complexity XL, P1-high)
- **Deskripsi:** Device Control — Mobile #4: API Sanctum + responsive Blade / PWA diterapkan pada Device Control (IoT & Smart Room).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0741 [IOT • Energy Monitoring • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** Energy Monitoring — Monetization #4: Pricing/upsell baru diterapkan pada Energy Monitoring (IoT & Smart Room).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0742 [IOT • Energy Saving • Automation] (complexity S, P2-medium)
- **Deskripsi:** Energy Saving — Automation #4: Otomatisasi workflow + scheduler + queue job diterapkan pada Energy Saving (IoT & Smart Room).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0743 [IOT • Auto Welcome • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** Auto Welcome — AI Intelligence #4: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Auto Welcome (IoT & Smart Room).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0744 [IOT • Carbon • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Carbon — Predictive Analytics #4: Model forecast (MAPE/bias tracking) diterapkan pada Carbon (IoT & Smart Room).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0745 [IOT • Devices • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** Devices — BI Dashboard #5: Agregat read-model + cache diterapkan pada Devices (IoT & Smart Room).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0746 [IOT • Device Control • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Device Control — UX Improvement #5: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Device Control (IoT & Smart Room).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0747 [IOT • Energy Monitoring • Integration] (complexity S, P2-medium)
- **Deskripsi:** Energy Monitoring — Integration #5: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Energy Monitoring (IoT & Smart Room).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0748 [IOT • Energy Saving • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Energy Saving — Security Hardening #5: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Energy Saving (IoT & Smart Room).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0749 [IOT • Auto Welcome • Performance] (complexity L, P2-medium)
- **Deskripsi:** Auto Welcome — Performance #5: Index DB + eager loading + cache + queue diterapkan pada Auto Welcome (IoT & Smart Room).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0750 [IOT • Carbon • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** Carbon — Mobile #5: API Sanctum + responsive Blade / PWA diterapkan pada Carbon (IoT & Smart Room).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0751 [IOT • Devices • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** Devices — Monetization #6: Pricing/upsell baru diterapkan pada Devices (IoT & Smart Room).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0752 [IOT • Device Control • Automation] (complexity S, P2-medium)
- **Deskripsi:** Device Control — Automation #6: Otomatisasi workflow + scheduler + queue job diterapkan pada Device Control (IoT & Smart Room).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0753 [IOT • Energy Monitoring • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** Energy Monitoring — AI Intelligence #6: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Energy Monitoring (IoT & Smart Room).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0754 [IOT • Energy Saving • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Energy Saving — Predictive Analytics #6: Model forecast (MAPE/bias tracking) diterapkan pada Energy Saving (IoT & Smart Room).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0755 [IOT • Auto Welcome • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** Auto Welcome — BI Dashboard #6: Agregat read-model + cache diterapkan pada Auto Welcome (IoT & Smart Room).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0756 [IOT • Carbon • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Carbon — UX Improvement #6: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Carbon (IoT & Smart Room).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0757 [IOT • Devices • Integration] (complexity S, P2-medium)
- **Deskripsi:** Devices — Integration #7: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Devices (IoT & Smart Room).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0758 [IOT • Device Control • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Device Control — Security Hardening #7: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Device Control (IoT & Smart Room).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0759 [IOT • Energy Monitoring • Performance] (complexity L, P2-medium)
- **Deskripsi:** Energy Monitoring — Performance #7: Index DB + eager loading + cache + queue diterapkan pada Energy Monitoring (IoT & Smart Room).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0760 [IOT • Energy Saving • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** Energy Saving — Mobile #7: API Sanctum + responsive Blade / PWA diterapkan pada Energy Saving (IoT & Smart Room).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0761 [IOT • Auto Welcome • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** Auto Welcome — Monetization #7: Pricing/upsell baru diterapkan pada Auto Welcome (IoT & Smart Room).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0762 [IOT • Carbon • Automation] (complexity S, P2-medium)
- **Deskripsi:** Carbon — Automation #7: Otomatisasi workflow + scheduler + queue job diterapkan pada Carbon (IoT & Smart Room).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0763 [IOT • Devices • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** Devices — AI Intelligence #8: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Devices (IoT & Smart Room).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0764 [IOT • Device Control • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Device Control — Predictive Analytics #8: Model forecast (MAPE/bias tracking) diterapkan pada Device Control (IoT & Smart Room).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0765 [IOT • Energy Monitoring • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** Energy Monitoring — BI Dashboard #8: Agregat read-model + cache diterapkan pada Energy Monitoring (IoT & Smart Room).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0766 [IOT • Energy Saving • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Energy Saving — UX Improvement #8: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Energy Saving (IoT & Smart Room).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0767 [IOT • Auto Welcome • Integration] (complexity S, P2-medium)
- **Deskripsi:** Auto Welcome — Integration #8: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Auto Welcome (IoT & Smart Room).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0768 [IOT • Carbon • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Carbon — Security Hardening #8: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Carbon (IoT & Smart Room).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0769 [IOT • Devices • Performance] (complexity L, P2-medium)
- **Deskripsi:** Devices — Performance #9: Index DB + eager loading + cache + queue diterapkan pada Devices (IoT & Smart Room).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0770 [IOT • Device Control • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** Device Control — Mobile #9: API Sanctum + responsive Blade / PWA diterapkan pada Device Control (IoT & Smart Room).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0771 [IOT • Energy Monitoring • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** Energy Monitoring — Monetization #9: Pricing/upsell baru diterapkan pada Energy Monitoring (IoT & Smart Room).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0772 [IOT • Energy Saving • Automation] (complexity S, P2-medium)
- **Deskripsi:** Energy Saving — Automation #9: Otomatisasi workflow + scheduler + queue job diterapkan pada Energy Saving (IoT & Smart Room).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0773 [IOT • Auto Welcome • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** Auto Welcome — AI Intelligence #9: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Auto Welcome (IoT & Smart Room).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0774 [IOT • Carbon • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Carbon — Predictive Analytics #9: Model forecast (MAPE/bias tracking) diterapkan pada Carbon (IoT & Smart Room).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0775 [IOT • Devices • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** Devices — BI Dashboard #10: Agregat read-model + cache diterapkan pada Devices (IoT & Smart Room).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0776 [IOT • Device Control • UX Improvement] (complexity XS, P3-low)
- **Deskripsi:** Device Control — UX Improvement #10: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Device Control (IoT & Smart Room).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0777 [IOT • Energy Monitoring • Integration] (complexity S, P3-low)
- **Deskripsi:** Energy Monitoring — Integration #10: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Energy Monitoring (IoT & Smart Room).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0778 [IOT • Energy Saving • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Energy Saving — Security Hardening #10: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Energy Saving (IoT & Smart Room).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0779 [IOT • Auto Welcome • Performance] (complexity L, P3-low)
- **Deskripsi:** Auto Welcome — Performance #10: Index DB + eager loading + cache + queue diterapkan pada Auto Welcome (IoT & Smart Room).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0780 [IOT • Carbon • Mobile] (complexity XL, P3-low)
- **Deskripsi:** Carbon — Mobile #10: API Sanctum + responsive Blade / PWA diterapkan pada Carbon (IoT & Smart Room).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0781 [IOT • Devices • Monetization] (complexity XS, P3-low)
- **Deskripsi:** Devices — Monetization #11: Pricing/upsell baru diterapkan pada Devices (IoT & Smart Room).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0782 [IOT • Device Control • Automation] (complexity S, P3-low)
- **Deskripsi:** Device Control — Automation #11: Otomatisasi workflow + scheduler + queue job diterapkan pada Device Control (IoT & Smart Room).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0783 [IOT • Energy Monitoring • AI Intelligence] (complexity M, P3-low)
- **Deskripsi:** Energy Monitoring — AI Intelligence #11: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Energy Monitoring (IoT & Smart Room).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0784 [IOT • Energy Saving • Predictive Analytics] (complexity L, P3-low)
- **Deskripsi:** Energy Saving — Predictive Analytics #11: Model forecast (MAPE/bias tracking) diterapkan pada Energy Saving (IoT & Smart Room).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0785 [IOT • Auto Welcome • BI Dashboard] (complexity XL, P3-low)
- **Deskripsi:** Auto Welcome — BI Dashboard #11: Agregat read-model + cache diterapkan pada Auto Welcome (IoT & Smart Room).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0786 [IOT • Carbon • UX Improvement] (complexity XS, P3-low)
- **Deskripsi:** Carbon — UX Improvement #11: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Carbon (IoT & Smart Room).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0787 [IOT • Devices • Integration] (complexity S, P3-low)
- **Deskripsi:** Devices — Integration #12: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Devices (IoT & Smart Room).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0788 [IOT • Device Control • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Device Control — Security Hardening #12: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Device Control (IoT & Smart Room).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0789 [IOT • Energy Monitoring • Performance] (complexity L, P3-low)
- **Deskripsi:** Energy Monitoring — Performance #12: Index DB + eager loading + cache + queue diterapkan pada Energy Monitoring (IoT & Smart Room).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0790 [IOT • Energy Saving • Mobile] (complexity XL, P3-low)
- **Deskripsi:** Energy Saving — Mobile #12: API Sanctum + responsive Blade / PWA diterapkan pada Energy Saving (IoT & Smart Room).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0791 [IOT • Auto Welcome • Monetization] (complexity XS, P3-low)
- **Deskripsi:** Auto Welcome — Monetization #12: Pricing/upsell baru diterapkan pada Auto Welcome (IoT & Smart Room).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0792 [IOT • Carbon • Automation] (complexity S, P3-low)
- **Deskripsi:** Carbon — Automation #12: Otomatisasi workflow + scheduler + queue job diterapkan pada Carbon (IoT & Smart Room).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0793 [IOT • Devices • AI Intelligence] (complexity M, P3-low)
- **Deskripsi:** Devices — AI Intelligence #13: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Devices (IoT & Smart Room).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0794 [IOT • Device Control • Predictive Analytics] (complexity L, P3-low)
- **Deskripsi:** Device Control — Predictive Analytics #13: Model forecast (MAPE/bias tracking) diterapkan pada Device Control (IoT & Smart Room).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0795 [IOT • Energy Monitoring • BI Dashboard] (complexity XL, P3-low)
- **Deskripsi:** Energy Monitoring — BI Dashboard #13: Agregat read-model + cache diterapkan pada Energy Monitoring (IoT & Smart Room).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0796 [IOT • Energy Saving • UX Improvement] (complexity XS, P3-low)
- **Deskripsi:** Energy Saving — UX Improvement #13: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Energy Saving (IoT & Smart Room).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0797 [IOT • Auto Welcome • Integration] (complexity S, P3-low)
- **Deskripsi:** Auto Welcome — Integration #13: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Auto Welcome (IoT & Smart Room).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0798 [IOT • Carbon • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Carbon — Security Hardening #13: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Carbon (IoT & Smart Room).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0799 [IOT • Devices • Performance] (complexity L, P3-low)
- **Deskripsi:** Devices — Performance #14: Index DB + eager loading + cache + queue diterapkan pada Devices (IoT & Smart Room).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0800 [IOT • Device Control • Mobile] (complexity XL, P3-low)
- **Deskripsi:** Device Control — Mobile #14: API Sanctum + responsive Blade / PWA diterapkan pada Device Control (IoT & Smart Room).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.


## AM — Asset & Maintenance (80 ide)

### HH-0801 [AM • Asset Registry • Automation] (complexity S, P1-high)
- **Deskripsi:** Asset Registry — Automation #1: Otomatisasi workflow + scheduler + queue job diterapkan pada Asset Registry (Asset & Maintenance).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0802 [AM • PM Scheduler • AI Intelligence] (complexity M, P1-high)
- **Deskripsi:** PM Scheduler — AI Intelligence #1: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada PM Scheduler (Asset & Maintenance).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0803 [AM • Work Orders • Predictive Analytics] (complexity L, P1-high)
- **Deskripsi:** Work Orders — Predictive Analytics #1: Model forecast (MAPE/bias tracking) diterapkan pada Work Orders (Asset & Maintenance).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0804 [AM • Vendor • BI Dashboard] (complexity XL, P1-high)
- **Deskripsi:** Vendor — BI Dashboard #1: Agregat read-model + cache diterapkan pada Vendor (Asset & Maintenance).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0805 [AM • Asset Registry • UX Improvement] (complexity XS, P1-high)
- **Deskripsi:** Asset Registry — UX Improvement #2: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Asset Registry (Asset & Maintenance).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0806 [AM • PM Scheduler • Integration] (complexity S, P1-high)
- **Deskripsi:** PM Scheduler — Integration #2: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada PM Scheduler (Asset & Maintenance).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0807 [AM • Work Orders • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Work Orders — Security Hardening #2: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Work Orders (Asset & Maintenance).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0808 [AM • Vendor • Performance] (complexity L, P1-high)
- **Deskripsi:** Vendor — Performance #2: Index DB + eager loading + cache + queue diterapkan pada Vendor (Asset & Maintenance).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0809 [AM • Asset Registry • Mobile] (complexity XL, P1-high)
- **Deskripsi:** Asset Registry — Mobile #3: API Sanctum + responsive Blade / PWA diterapkan pada Asset Registry (Asset & Maintenance).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0810 [AM • PM Scheduler • Monetization] (complexity XS, P1-high)
- **Deskripsi:** PM Scheduler — Monetization #3: Pricing/upsell baru diterapkan pada PM Scheduler (Asset & Maintenance).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0811 [AM • Work Orders • Automation] (complexity S, P1-high)
- **Deskripsi:** Work Orders — Automation #3: Otomatisasi workflow + scheduler + queue job diterapkan pada Work Orders (Asset & Maintenance).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0812 [AM • Vendor • AI Intelligence] (complexity M, P1-high)
- **Deskripsi:** Vendor — AI Intelligence #3: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Vendor (Asset & Maintenance).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0813 [AM • Asset Registry • Predictive Analytics] (complexity L, P1-high)
- **Deskripsi:** Asset Registry — Predictive Analytics #4: Model forecast (MAPE/bias tracking) diterapkan pada Asset Registry (Asset & Maintenance).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0814 [AM • PM Scheduler • BI Dashboard] (complexity XL, P1-high)
- **Deskripsi:** PM Scheduler — BI Dashboard #4: Agregat read-model + cache diterapkan pada PM Scheduler (Asset & Maintenance).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0815 [AM • Work Orders • UX Improvement] (complexity XS, P1-high)
- **Deskripsi:** Work Orders — UX Improvement #4: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Work Orders (Asset & Maintenance).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0816 [AM • Vendor • Integration] (complexity S, P1-high)
- **Deskripsi:** Vendor — Integration #4: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Vendor (Asset & Maintenance).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0817 [AM • Asset Registry • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Asset Registry — Security Hardening #5: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Asset Registry (Asset & Maintenance).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0818 [AM • PM Scheduler • Performance] (complexity L, P1-high)
- **Deskripsi:** PM Scheduler — Performance #5: Index DB + eager loading + cache + queue diterapkan pada PM Scheduler (Asset & Maintenance).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0819 [AM • Work Orders • Mobile] (complexity XL, P1-high)
- **Deskripsi:** Work Orders — Mobile #5: API Sanctum + responsive Blade / PWA diterapkan pada Work Orders (Asset & Maintenance).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0820 [AM • Vendor • Monetization] (complexity XS, P1-high)
- **Deskripsi:** Vendor — Monetization #5: Pricing/upsell baru diterapkan pada Vendor (Asset & Maintenance).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0821 [AM • Asset Registry • Automation] (complexity S, P2-medium)
- **Deskripsi:** Asset Registry — Automation #6: Otomatisasi workflow + scheduler + queue job diterapkan pada Asset Registry (Asset & Maintenance).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0822 [AM • PM Scheduler • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** PM Scheduler — AI Intelligence #6: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada PM Scheduler (Asset & Maintenance).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0823 [AM • Work Orders • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Work Orders — Predictive Analytics #6: Model forecast (MAPE/bias tracking) diterapkan pada Work Orders (Asset & Maintenance).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0824 [AM • Vendor • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** Vendor — BI Dashboard #6: Agregat read-model + cache diterapkan pada Vendor (Asset & Maintenance).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0825 [AM • Asset Registry • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Asset Registry — UX Improvement #7: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Asset Registry (Asset & Maintenance).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0826 [AM • PM Scheduler • Integration] (complexity S, P2-medium)
- **Deskripsi:** PM Scheduler — Integration #7: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada PM Scheduler (Asset & Maintenance).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0827 [AM • Work Orders • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Work Orders — Security Hardening #7: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Work Orders (Asset & Maintenance).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0828 [AM • Vendor • Performance] (complexity L, P2-medium)
- **Deskripsi:** Vendor — Performance #7: Index DB + eager loading + cache + queue diterapkan pada Vendor (Asset & Maintenance).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0829 [AM • Asset Registry • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** Asset Registry — Mobile #8: API Sanctum + responsive Blade / PWA diterapkan pada Asset Registry (Asset & Maintenance).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0830 [AM • PM Scheduler • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** PM Scheduler — Monetization #8: Pricing/upsell baru diterapkan pada PM Scheduler (Asset & Maintenance).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0831 [AM • Work Orders • Automation] (complexity S, P2-medium)
- **Deskripsi:** Work Orders — Automation #8: Otomatisasi workflow + scheduler + queue job diterapkan pada Work Orders (Asset & Maintenance).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0832 [AM • Vendor • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** Vendor — AI Intelligence #8: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Vendor (Asset & Maintenance).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0833 [AM • Asset Registry • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Asset Registry — Predictive Analytics #9: Model forecast (MAPE/bias tracking) diterapkan pada Asset Registry (Asset & Maintenance).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0834 [AM • PM Scheduler • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** PM Scheduler — BI Dashboard #9: Agregat read-model + cache diterapkan pada PM Scheduler (Asset & Maintenance).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0835 [AM • Work Orders • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Work Orders — UX Improvement #9: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Work Orders (Asset & Maintenance).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0836 [AM • Vendor • Integration] (complexity S, P2-medium)
- **Deskripsi:** Vendor — Integration #9: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Vendor (Asset & Maintenance).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0837 [AM • Asset Registry • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Asset Registry — Security Hardening #10: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Asset Registry (Asset & Maintenance).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0838 [AM • PM Scheduler • Performance] (complexity L, P2-medium)
- **Deskripsi:** PM Scheduler — Performance #10: Index DB + eager loading + cache + queue diterapkan pada PM Scheduler (Asset & Maintenance).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0839 [AM • Work Orders • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** Work Orders — Mobile #10: API Sanctum + responsive Blade / PWA diterapkan pada Work Orders (Asset & Maintenance).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0840 [AM • Vendor • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** Vendor — Monetization #10: Pricing/upsell baru diterapkan pada Vendor (Asset & Maintenance).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0841 [AM • Asset Registry • Automation] (complexity S, P2-medium)
- **Deskripsi:** Asset Registry — Automation #11: Otomatisasi workflow + scheduler + queue job diterapkan pada Asset Registry (Asset & Maintenance).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0842 [AM • PM Scheduler • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** PM Scheduler — AI Intelligence #11: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada PM Scheduler (Asset & Maintenance).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0843 [AM • Work Orders • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Work Orders — Predictive Analytics #11: Model forecast (MAPE/bias tracking) diterapkan pada Work Orders (Asset & Maintenance).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0844 [AM • Vendor • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** Vendor — BI Dashboard #11: Agregat read-model + cache diterapkan pada Vendor (Asset & Maintenance).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0845 [AM • Asset Registry • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Asset Registry — UX Improvement #12: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Asset Registry (Asset & Maintenance).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0846 [AM • PM Scheduler • Integration] (complexity S, P2-medium)
- **Deskripsi:** PM Scheduler — Integration #12: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada PM Scheduler (Asset & Maintenance).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0847 [AM • Work Orders • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Work Orders — Security Hardening #12: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Work Orders (Asset & Maintenance).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0848 [AM • Vendor • Performance] (complexity L, P2-medium)
- **Deskripsi:** Vendor — Performance #12: Index DB + eager loading + cache + queue diterapkan pada Vendor (Asset & Maintenance).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0849 [AM • Asset Registry • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** Asset Registry — Mobile #13: API Sanctum + responsive Blade / PWA diterapkan pada Asset Registry (Asset & Maintenance).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0850 [AM • PM Scheduler • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** PM Scheduler — Monetization #13: Pricing/upsell baru diterapkan pada PM Scheduler (Asset & Maintenance).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0851 [AM • Work Orders • Automation] (complexity S, P2-medium)
- **Deskripsi:** Work Orders — Automation #13: Otomatisasi workflow + scheduler + queue job diterapkan pada Work Orders (Asset & Maintenance).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0852 [AM • Vendor • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** Vendor — AI Intelligence #13: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Vendor (Asset & Maintenance).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0853 [AM • Asset Registry • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Asset Registry — Predictive Analytics #14: Model forecast (MAPE/bias tracking) diterapkan pada Asset Registry (Asset & Maintenance).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0854 [AM • PM Scheduler • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** PM Scheduler — BI Dashboard #14: Agregat read-model + cache diterapkan pada PM Scheduler (Asset & Maintenance).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0855 [AM • Work Orders • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Work Orders — UX Improvement #14: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Work Orders (Asset & Maintenance).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0856 [AM • Vendor • Integration] (complexity S, P3-low)
- **Deskripsi:** Vendor — Integration #14: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Vendor (Asset & Maintenance).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0857 [AM • Asset Registry • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Asset Registry — Security Hardening #15: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Asset Registry (Asset & Maintenance).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0858 [AM • PM Scheduler • Performance] (complexity L, P3-low)
- **Deskripsi:** PM Scheduler — Performance #15: Index DB + eager loading + cache + queue diterapkan pada PM Scheduler (Asset & Maintenance).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0859 [AM • Work Orders • Mobile] (complexity XL, P3-low)
- **Deskripsi:** Work Orders — Mobile #15: API Sanctum + responsive Blade / PWA diterapkan pada Work Orders (Asset & Maintenance).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0860 [AM • Vendor • Monetization] (complexity XS, P3-low)
- **Deskripsi:** Vendor — Monetization #15: Pricing/upsell baru diterapkan pada Vendor (Asset & Maintenance).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0861 [AM • Asset Registry • Automation] (complexity S, P3-low)
- **Deskripsi:** Asset Registry — Automation #16: Otomatisasi workflow + scheduler + queue job diterapkan pada Asset Registry (Asset & Maintenance).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0862 [AM • PM Scheduler • AI Intelligence] (complexity M, P3-low)
- **Deskripsi:** PM Scheduler — AI Intelligence #16: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada PM Scheduler (Asset & Maintenance).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0863 [AM • Work Orders • Predictive Analytics] (complexity L, P3-low)
- **Deskripsi:** Work Orders — Predictive Analytics #16: Model forecast (MAPE/bias tracking) diterapkan pada Work Orders (Asset & Maintenance).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0864 [AM • Vendor • BI Dashboard] (complexity XL, P3-low)
- **Deskripsi:** Vendor — BI Dashboard #16: Agregat read-model + cache diterapkan pada Vendor (Asset & Maintenance).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0865 [AM • Asset Registry • UX Improvement] (complexity XS, P3-low)
- **Deskripsi:** Asset Registry — UX Improvement #17: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Asset Registry (Asset & Maintenance).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0866 [AM • PM Scheduler • Integration] (complexity S, P3-low)
- **Deskripsi:** PM Scheduler — Integration #17: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada PM Scheduler (Asset & Maintenance).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0867 [AM • Work Orders • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Work Orders — Security Hardening #17: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Work Orders (Asset & Maintenance).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0868 [AM • Vendor • Performance] (complexity L, P3-low)
- **Deskripsi:** Vendor — Performance #17: Index DB + eager loading + cache + queue diterapkan pada Vendor (Asset & Maintenance).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0869 [AM • Asset Registry • Mobile] (complexity XL, P3-low)
- **Deskripsi:** Asset Registry — Mobile #18: API Sanctum + responsive Blade / PWA diterapkan pada Asset Registry (Asset & Maintenance).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0870 [AM • PM Scheduler • Monetization] (complexity XS, P3-low)
- **Deskripsi:** PM Scheduler — Monetization #18: Pricing/upsell baru diterapkan pada PM Scheduler (Asset & Maintenance).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0871 [AM • Work Orders • Automation] (complexity S, P3-low)
- **Deskripsi:** Work Orders — Automation #18: Otomatisasi workflow + scheduler + queue job diterapkan pada Work Orders (Asset & Maintenance).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0872 [AM • Vendor • AI Intelligence] (complexity M, P3-low)
- **Deskripsi:** Vendor — AI Intelligence #18: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Vendor (Asset & Maintenance).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0873 [AM • Asset Registry • Predictive Analytics] (complexity L, P3-low)
- **Deskripsi:** Asset Registry — Predictive Analytics #19: Model forecast (MAPE/bias tracking) diterapkan pada Asset Registry (Asset & Maintenance).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0874 [AM • PM Scheduler • BI Dashboard] (complexity XL, P3-low)
- **Deskripsi:** PM Scheduler — BI Dashboard #19: Agregat read-model + cache diterapkan pada PM Scheduler (Asset & Maintenance).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0875 [AM • Work Orders • UX Improvement] (complexity XS, P3-low)
- **Deskripsi:** Work Orders — UX Improvement #19: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Work Orders (Asset & Maintenance).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0876 [AM • Vendor • Integration] (complexity S, P3-low)
- **Deskripsi:** Vendor — Integration #19: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Vendor (Asset & Maintenance).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0877 [AM • Asset Registry • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Asset Registry — Security Hardening #20: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Asset Registry (Asset & Maintenance).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0878 [AM • PM Scheduler • Performance] (complexity L, P3-low)
- **Deskripsi:** PM Scheduler — Performance #20: Index DB + eager loading + cache + queue diterapkan pada PM Scheduler (Asset & Maintenance).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0879 [AM • Work Orders • Mobile] (complexity XL, P3-low)
- **Deskripsi:** Work Orders — Mobile #20: API Sanctum + responsive Blade / PWA diterapkan pada Work Orders (Asset & Maintenance).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0880 [AM • Vendor • Monetization] (complexity XS, P3-low)
- **Deskripsi:** Vendor — Monetization #20: Pricing/upsell baru diterapkan pada Vendor (Asset & Maintenance).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.


## EV — Event & Facility (80 ide)

### HH-0881 [EV • Wedding/Event • AI Intelligence] (complexity M, P1-high)
- **Deskripsi:** Wedding/Event — AI Intelligence #1: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Wedding/Event (Event & Facility).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0882 [EV • Banquet • Predictive Analytics] (complexity L, P1-high)
- **Deskripsi:** Banquet — Predictive Analytics #1: Model forecast (MAPE/bias tracking) diterapkan pada Banquet (Event & Facility).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0883 [EV • Kids Club • BI Dashboard] (complexity XL, P1-high)
- **Deskripsi:** Kids Club — BI Dashboard #1: Agregat read-model + cache diterapkan pada Kids Club (Event & Facility).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0884 [EV • Spa • UX Improvement] (complexity XS, P1-high)
- **Deskripsi:** Spa — UX Improvement #1: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Spa (Event & Facility).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0885 [EV • Parking • Integration] (complexity S, P1-high)
- **Deskripsi:** Parking — Integration #1: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Parking (Event & Facility).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0886 [EV • Fleet • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Fleet — Security Hardening #1: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Fleet (Event & Facility).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0887 [EV • Wedding/Event • Performance] (complexity L, P1-high)
- **Deskripsi:** Wedding/Event — Performance #2: Index DB + eager loading + cache + queue diterapkan pada Wedding/Event (Event & Facility).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0888 [EV • Banquet • Mobile] (complexity XL, P1-high)
- **Deskripsi:** Banquet — Mobile #2: API Sanctum + responsive Blade / PWA diterapkan pada Banquet (Event & Facility).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0889 [EV • Kids Club • Monetization] (complexity XS, P1-high)
- **Deskripsi:** Kids Club — Monetization #2: Pricing/upsell baru diterapkan pada Kids Club (Event & Facility).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0890 [EV • Spa • Automation] (complexity S, P1-high)
- **Deskripsi:** Spa — Automation #2: Otomatisasi workflow + scheduler + queue job diterapkan pada Spa (Event & Facility).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0891 [EV • Parking • AI Intelligence] (complexity M, P1-high)
- **Deskripsi:** Parking — AI Intelligence #2: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Parking (Event & Facility).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0892 [EV • Fleet • Predictive Analytics] (complexity L, P1-high)
- **Deskripsi:** Fleet — Predictive Analytics #2: Model forecast (MAPE/bias tracking) diterapkan pada Fleet (Event & Facility).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0893 [EV • Wedding/Event • BI Dashboard] (complexity XL, P1-high)
- **Deskripsi:** Wedding/Event — BI Dashboard #3: Agregat read-model + cache diterapkan pada Wedding/Event (Event & Facility).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0894 [EV • Banquet • UX Improvement] (complexity XS, P1-high)
- **Deskripsi:** Banquet — UX Improvement #3: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Banquet (Event & Facility).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0895 [EV • Kids Club • Integration] (complexity S, P1-high)
- **Deskripsi:** Kids Club — Integration #3: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Kids Club (Event & Facility).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0896 [EV • Spa • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Spa — Security Hardening #3: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Spa (Event & Facility).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0897 [EV • Parking • Performance] (complexity L, P1-high)
- **Deskripsi:** Parking — Performance #3: Index DB + eager loading + cache + queue diterapkan pada Parking (Event & Facility).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0898 [EV • Fleet • Mobile] (complexity XL, P1-high)
- **Deskripsi:** Fleet — Mobile #3: API Sanctum + responsive Blade / PWA diterapkan pada Fleet (Event & Facility).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0899 [EV • Wedding/Event • Monetization] (complexity XS, P1-high)
- **Deskripsi:** Wedding/Event — Monetization #4: Pricing/upsell baru diterapkan pada Wedding/Event (Event & Facility).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0900 [EV • Banquet • Automation] (complexity S, P1-high)
- **Deskripsi:** Banquet — Automation #4: Otomatisasi workflow + scheduler + queue job diterapkan pada Banquet (Event & Facility).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0901 [EV • Kids Club • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** Kids Club — AI Intelligence #4: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Kids Club (Event & Facility).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0902 [EV • Spa • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Spa — Predictive Analytics #4: Model forecast (MAPE/bias tracking) diterapkan pada Spa (Event & Facility).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0903 [EV • Parking • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** Parking — BI Dashboard #4: Agregat read-model + cache diterapkan pada Parking (Event & Facility).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0904 [EV • Fleet • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Fleet — UX Improvement #4: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Fleet (Event & Facility).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0905 [EV • Wedding/Event • Integration] (complexity S, P2-medium)
- **Deskripsi:** Wedding/Event — Integration #5: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Wedding/Event (Event & Facility).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0906 [EV • Banquet • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Banquet — Security Hardening #5: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Banquet (Event & Facility).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0907 [EV • Kids Club • Performance] (complexity L, P2-medium)
- **Deskripsi:** Kids Club — Performance #5: Index DB + eager loading + cache + queue diterapkan pada Kids Club (Event & Facility).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0908 [EV • Spa • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** Spa — Mobile #5: API Sanctum + responsive Blade / PWA diterapkan pada Spa (Event & Facility).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0909 [EV • Parking • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** Parking — Monetization #5: Pricing/upsell baru diterapkan pada Parking (Event & Facility).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0910 [EV • Fleet • Automation] (complexity S, P2-medium)
- **Deskripsi:** Fleet — Automation #5: Otomatisasi workflow + scheduler + queue job diterapkan pada Fleet (Event & Facility).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0911 [EV • Wedding/Event • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** Wedding/Event — AI Intelligence #6: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Wedding/Event (Event & Facility).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0912 [EV • Banquet • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Banquet — Predictive Analytics #6: Model forecast (MAPE/bias tracking) diterapkan pada Banquet (Event & Facility).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0913 [EV • Kids Club • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** Kids Club — BI Dashboard #6: Agregat read-model + cache diterapkan pada Kids Club (Event & Facility).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0914 [EV • Spa • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Spa — UX Improvement #6: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Spa (Event & Facility).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0915 [EV • Parking • Integration] (complexity S, P2-medium)
- **Deskripsi:** Parking — Integration #6: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Parking (Event & Facility).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0916 [EV • Fleet • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Fleet — Security Hardening #6: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Fleet (Event & Facility).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0917 [EV • Wedding/Event • Performance] (complexity L, P2-medium)
- **Deskripsi:** Wedding/Event — Performance #7: Index DB + eager loading + cache + queue diterapkan pada Wedding/Event (Event & Facility).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0918 [EV • Banquet • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** Banquet — Mobile #7: API Sanctum + responsive Blade / PWA diterapkan pada Banquet (Event & Facility).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0919 [EV • Kids Club • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** Kids Club — Monetization #7: Pricing/upsell baru diterapkan pada Kids Club (Event & Facility).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0920 [EV • Spa • Automation] (complexity S, P2-medium)
- **Deskripsi:** Spa — Automation #7: Otomatisasi workflow + scheduler + queue job diterapkan pada Spa (Event & Facility).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0921 [EV • Parking • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** Parking — AI Intelligence #7: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Parking (Event & Facility).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0922 [EV • Fleet • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Fleet — Predictive Analytics #7: Model forecast (MAPE/bias tracking) diterapkan pada Fleet (Event & Facility).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0923 [EV • Wedding/Event • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** Wedding/Event — BI Dashboard #8: Agregat read-model + cache diterapkan pada Wedding/Event (Event & Facility).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0924 [EV • Banquet • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Banquet — UX Improvement #8: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Banquet (Event & Facility).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0925 [EV • Kids Club • Integration] (complexity S, P2-medium)
- **Deskripsi:** Kids Club — Integration #8: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Kids Club (Event & Facility).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0926 [EV • Spa • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Spa — Security Hardening #8: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Spa (Event & Facility).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0927 [EV • Parking • Performance] (complexity L, P2-medium)
- **Deskripsi:** Parking — Performance #8: Index DB + eager loading + cache + queue diterapkan pada Parking (Event & Facility).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0928 [EV • Fleet • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** Fleet — Mobile #8: API Sanctum + responsive Blade / PWA diterapkan pada Fleet (Event & Facility).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0929 [EV • Wedding/Event • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** Wedding/Event — Monetization #9: Pricing/upsell baru diterapkan pada Wedding/Event (Event & Facility).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0930 [EV • Banquet • Automation] (complexity S, P2-medium)
- **Deskripsi:** Banquet — Automation #9: Otomatisasi workflow + scheduler + queue job diterapkan pada Banquet (Event & Facility).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0931 [EV • Kids Club • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** Kids Club — AI Intelligence #9: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Kids Club (Event & Facility).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0932 [EV • Spa • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Spa — Predictive Analytics #9: Model forecast (MAPE/bias tracking) diterapkan pada Spa (Event & Facility).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0933 [EV • Parking • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** Parking — BI Dashboard #9: Agregat read-model + cache diterapkan pada Parking (Event & Facility).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0934 [EV • Fleet • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Fleet — UX Improvement #9: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Fleet (Event & Facility).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0935 [EV • Wedding/Event • Integration] (complexity S, P2-medium)
- **Deskripsi:** Wedding/Event — Integration #10: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Wedding/Event (Event & Facility).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0936 [EV • Banquet • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Banquet — Security Hardening #10: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Banquet (Event & Facility).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0937 [EV • Kids Club • Performance] (complexity L, P3-low)
- **Deskripsi:** Kids Club — Performance #10: Index DB + eager loading + cache + queue diterapkan pada Kids Club (Event & Facility).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0938 [EV • Spa • Mobile] (complexity XL, P3-low)
- **Deskripsi:** Spa — Mobile #10: API Sanctum + responsive Blade / PWA diterapkan pada Spa (Event & Facility).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0939 [EV • Parking • Monetization] (complexity XS, P3-low)
- **Deskripsi:** Parking — Monetization #10: Pricing/upsell baru diterapkan pada Parking (Event & Facility).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0940 [EV • Fleet • Automation] (complexity S, P3-low)
- **Deskripsi:** Fleet — Automation #10: Otomatisasi workflow + scheduler + queue job diterapkan pada Fleet (Event & Facility).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0941 [EV • Wedding/Event • AI Intelligence] (complexity M, P3-low)
- **Deskripsi:** Wedding/Event — AI Intelligence #11: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Wedding/Event (Event & Facility).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0942 [EV • Banquet • Predictive Analytics] (complexity L, P3-low)
- **Deskripsi:** Banquet — Predictive Analytics #11: Model forecast (MAPE/bias tracking) diterapkan pada Banquet (Event & Facility).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0943 [EV • Kids Club • BI Dashboard] (complexity XL, P3-low)
- **Deskripsi:** Kids Club — BI Dashboard #11: Agregat read-model + cache diterapkan pada Kids Club (Event & Facility).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0944 [EV • Spa • UX Improvement] (complexity XS, P3-low)
- **Deskripsi:** Spa — UX Improvement #11: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Spa (Event & Facility).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0945 [EV • Parking • Integration] (complexity S, P3-low)
- **Deskripsi:** Parking — Integration #11: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Parking (Event & Facility).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0946 [EV • Fleet • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Fleet — Security Hardening #11: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Fleet (Event & Facility).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0947 [EV • Wedding/Event • Performance] (complexity L, P3-low)
- **Deskripsi:** Wedding/Event — Performance #12: Index DB + eager loading + cache + queue diterapkan pada Wedding/Event (Event & Facility).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0948 [EV • Banquet • Mobile] (complexity XL, P3-low)
- **Deskripsi:** Banquet — Mobile #12: API Sanctum + responsive Blade / PWA diterapkan pada Banquet (Event & Facility).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0949 [EV • Kids Club • Monetization] (complexity XS, P3-low)
- **Deskripsi:** Kids Club — Monetization #12: Pricing/upsell baru diterapkan pada Kids Club (Event & Facility).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0950 [EV • Spa • Automation] (complexity S, P3-low)
- **Deskripsi:** Spa — Automation #12: Otomatisasi workflow + scheduler + queue job diterapkan pada Spa (Event & Facility).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0951 [EV • Parking • AI Intelligence] (complexity M, P3-low)
- **Deskripsi:** Parking — AI Intelligence #12: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Parking (Event & Facility).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0952 [EV • Fleet • Predictive Analytics] (complexity L, P3-low)
- **Deskripsi:** Fleet — Predictive Analytics #12: Model forecast (MAPE/bias tracking) diterapkan pada Fleet (Event & Facility).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0953 [EV • Wedding/Event • BI Dashboard] (complexity XL, P3-low)
- **Deskripsi:** Wedding/Event — BI Dashboard #13: Agregat read-model + cache diterapkan pada Wedding/Event (Event & Facility).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0954 [EV • Banquet • UX Improvement] (complexity XS, P3-low)
- **Deskripsi:** Banquet — UX Improvement #13: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Banquet (Event & Facility).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0955 [EV • Kids Club • Integration] (complexity S, P3-low)
- **Deskripsi:** Kids Club — Integration #13: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Kids Club (Event & Facility).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0956 [EV • Spa • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Spa — Security Hardening #13: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Spa (Event & Facility).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0957 [EV • Parking • Performance] (complexity L, P3-low)
- **Deskripsi:** Parking — Performance #13: Index DB + eager loading + cache + queue diterapkan pada Parking (Event & Facility).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0958 [EV • Fleet • Mobile] (complexity XL, P3-low)
- **Deskripsi:** Fleet — Mobile #13: API Sanctum + responsive Blade / PWA diterapkan pada Fleet (Event & Facility).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0959 [EV • Wedding/Event • Monetization] (complexity XS, P3-low)
- **Deskripsi:** Wedding/Event — Monetization #14: Pricing/upsell baru diterapkan pada Wedding/Event (Event & Facility).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0960 [EV • Banquet • Automation] (complexity S, P3-low)
- **Deskripsi:** Banquet — Automation #14: Otomatisasi workflow + scheduler + queue job diterapkan pada Banquet (Event & Facility).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.


## HR — HR & Staff (80 ide)

### HH-0961 [HR • Directory • Predictive Analytics] (complexity L, P1-high)
- **Deskripsi:** Directory — Predictive Analytics #1: Model forecast (MAPE/bias tracking) diterapkan pada Directory (HR & Staff).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0962 [HR • Attendance • BI Dashboard] (complexity XL, P1-high)
- **Deskripsi:** Attendance — BI Dashboard #1: Agregat read-model + cache diterapkan pada Attendance (HR & Staff).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0963 [HR • Payroll • UX Improvement] (complexity XS, P1-high)
- **Deskripsi:** Payroll — UX Improvement #1: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Payroll (HR & Staff).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0964 [HR • Leave • Integration] (complexity S, P1-high)
- **Deskripsi:** Leave — Integration #1: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Leave (HR & Staff).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0965 [HR • Performance • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Performance — Security Hardening #1: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Performance (HR & Staff).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0966 [HR • Shift • Performance] (complexity L, P1-high)
- **Deskripsi:** Shift — Performance #1: Index DB + eager loading + cache + queue diterapkan pada Shift (HR & Staff).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0967 [HR • Gamification • Mobile] (complexity XL, P1-high)
- **Deskripsi:** Gamification — Mobile #1: API Sanctum + responsive Blade / PWA diterapkan pada Gamification (HR & Staff).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0968 [HR • Directory • Monetization] (complexity XS, P1-high)
- **Deskripsi:** Directory — Monetization #2: Pricing/upsell baru diterapkan pada Directory (HR & Staff).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0969 [HR • Attendance • Automation] (complexity S, P1-high)
- **Deskripsi:** Attendance — Automation #2: Otomatisasi workflow + scheduler + queue job diterapkan pada Attendance (HR & Staff).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0970 [HR • Payroll • AI Intelligence] (complexity M, P1-high)
- **Deskripsi:** Payroll — AI Intelligence #2: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Payroll (HR & Staff).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0971 [HR • Leave • Predictive Analytics] (complexity L, P1-high)
- **Deskripsi:** Leave — Predictive Analytics #2: Model forecast (MAPE/bias tracking) diterapkan pada Leave (HR & Staff).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0972 [HR • Performance • BI Dashboard] (complexity XL, P1-high)
- **Deskripsi:** Performance — BI Dashboard #2: Agregat read-model + cache diterapkan pada Performance (HR & Staff).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0973 [HR • Shift • UX Improvement] (complexity XS, P1-high)
- **Deskripsi:** Shift — UX Improvement #2: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Shift (HR & Staff).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0974 [HR • Gamification • Integration] (complexity S, P1-high)
- **Deskripsi:** Gamification — Integration #2: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Gamification (HR & Staff).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0975 [HR • Directory • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Directory — Security Hardening #3: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Directory (HR & Staff).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0976 [HR • Attendance • Performance] (complexity L, P1-high)
- **Deskripsi:** Attendance — Performance #3: Index DB + eager loading + cache + queue diterapkan pada Attendance (HR & Staff).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0977 [HR • Payroll • Mobile] (complexity XL, P1-high)
- **Deskripsi:** Payroll — Mobile #3: API Sanctum + responsive Blade / PWA diterapkan pada Payroll (HR & Staff).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0978 [HR • Leave • Monetization] (complexity XS, P1-high)
- **Deskripsi:** Leave — Monetization #3: Pricing/upsell baru diterapkan pada Leave (HR & Staff).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0979 [HR • Performance • Automation] (complexity S, P1-high)
- **Deskripsi:** Performance — Automation #3: Otomatisasi workflow + scheduler + queue job diterapkan pada Performance (HR & Staff).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0980 [HR • Shift • AI Intelligence] (complexity M, P1-high)
- **Deskripsi:** Shift — AI Intelligence #3: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Shift (HR & Staff).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0981 [HR • Gamification • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Gamification — Predictive Analytics #3: Model forecast (MAPE/bias tracking) diterapkan pada Gamification (HR & Staff).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0982 [HR • Directory • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** Directory — BI Dashboard #4: Agregat read-model + cache diterapkan pada Directory (HR & Staff).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0983 [HR • Attendance • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Attendance — UX Improvement #4: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Attendance (HR & Staff).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0984 [HR • Payroll • Integration] (complexity S, P2-medium)
- **Deskripsi:** Payroll — Integration #4: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Payroll (HR & Staff).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0985 [HR • Leave • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Leave — Security Hardening #4: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Leave (HR & Staff).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0986 [HR • Performance • Performance] (complexity L, P2-medium)
- **Deskripsi:** Performance — Performance #4: Index DB + eager loading + cache + queue diterapkan pada Performance (HR & Staff).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0987 [HR • Shift • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** Shift — Mobile #4: API Sanctum + responsive Blade / PWA diterapkan pada Shift (HR & Staff).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0988 [HR • Gamification • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** Gamification — Monetization #4: Pricing/upsell baru diterapkan pada Gamification (HR & Staff).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0989 [HR • Directory • Automation] (complexity S, P2-medium)
- **Deskripsi:** Directory — Automation #5: Otomatisasi workflow + scheduler + queue job diterapkan pada Directory (HR & Staff).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0990 [HR • Attendance • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** Attendance — AI Intelligence #5: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Attendance (HR & Staff).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0991 [HR • Payroll • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Payroll — Predictive Analytics #5: Model forecast (MAPE/bias tracking) diterapkan pada Payroll (HR & Staff).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0992 [HR • Leave • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** Leave — BI Dashboard #5: Agregat read-model + cache diterapkan pada Leave (HR & Staff).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0993 [HR • Performance • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Performance — UX Improvement #5: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Performance (HR & Staff).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0994 [HR • Shift • Integration] (complexity S, P2-medium)
- **Deskripsi:** Shift — Integration #5: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Shift (HR & Staff).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0995 [HR • Gamification • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Gamification — Security Hardening #5: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Gamification (HR & Staff).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0996 [HR • Directory • Performance] (complexity L, P2-medium)
- **Deskripsi:** Directory — Performance #6: Index DB + eager loading + cache + queue diterapkan pada Directory (HR & Staff).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0997 [HR • Attendance • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** Attendance — Mobile #6: API Sanctum + responsive Blade / PWA diterapkan pada Attendance (HR & Staff).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0998 [HR • Payroll • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** Payroll — Monetization #6: Pricing/upsell baru diterapkan pada Payroll (HR & Staff).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-0999 [HR • Leave • Automation] (complexity S, P2-medium)
- **Deskripsi:** Leave — Automation #6: Otomatisasi workflow + scheduler + queue job diterapkan pada Leave (HR & Staff).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1000 [HR • Performance • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** Performance — AI Intelligence #6: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Performance (HR & Staff).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1001 [HR • Shift • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Shift — Predictive Analytics #6: Model forecast (MAPE/bias tracking) diterapkan pada Shift (HR & Staff).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1002 [HR • Gamification • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** Gamification — BI Dashboard #6: Agregat read-model + cache diterapkan pada Gamification (HR & Staff).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1003 [HR • Directory • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Directory — UX Improvement #7: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Directory (HR & Staff).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1004 [HR • Attendance • Integration] (complexity S, P2-medium)
- **Deskripsi:** Attendance — Integration #7: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Attendance (HR & Staff).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1005 [HR • Payroll • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Payroll — Security Hardening #7: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Payroll (HR & Staff).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1006 [HR • Leave • Performance] (complexity L, P2-medium)
- **Deskripsi:** Leave — Performance #7: Index DB + eager loading + cache + queue diterapkan pada Leave (HR & Staff).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1007 [HR • Performance • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** Performance — Mobile #7: API Sanctum + responsive Blade / PWA diterapkan pada Performance (HR & Staff).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1008 [HR • Shift • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** Shift — Monetization #7: Pricing/upsell baru diterapkan pada Shift (HR & Staff).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1009 [HR • Gamification • Automation] (complexity S, P2-medium)
- **Deskripsi:** Gamification — Automation #7: Otomatisasi workflow + scheduler + queue job diterapkan pada Gamification (HR & Staff).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1010 [HR • Directory • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** Directory — AI Intelligence #8: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Directory (HR & Staff).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1011 [HR • Attendance • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Attendance — Predictive Analytics #8: Model forecast (MAPE/bias tracking) diterapkan pada Attendance (HR & Staff).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1012 [HR • Payroll • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** Payroll — BI Dashboard #8: Agregat read-model + cache diterapkan pada Payroll (HR & Staff).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1013 [HR • Leave • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Leave — UX Improvement #8: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Leave (HR & Staff).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1014 [HR • Performance • Integration] (complexity S, P2-medium)
- **Deskripsi:** Performance — Integration #8: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Performance (HR & Staff).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1015 [HR • Shift • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Shift — Security Hardening #8: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Shift (HR & Staff).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1016 [HR • Gamification • Performance] (complexity L, P3-low)
- **Deskripsi:** Gamification — Performance #8: Index DB + eager loading + cache + queue diterapkan pada Gamification (HR & Staff).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1017 [HR • Directory • Mobile] (complexity XL, P3-low)
- **Deskripsi:** Directory — Mobile #9: API Sanctum + responsive Blade / PWA diterapkan pada Directory (HR & Staff).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1018 [HR • Attendance • Monetization] (complexity XS, P3-low)
- **Deskripsi:** Attendance — Monetization #9: Pricing/upsell baru diterapkan pada Attendance (HR & Staff).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1019 [HR • Payroll • Automation] (complexity S, P3-low)
- **Deskripsi:** Payroll — Automation #9: Otomatisasi workflow + scheduler + queue job diterapkan pada Payroll (HR & Staff).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1020 [HR • Leave • AI Intelligence] (complexity M, P3-low)
- **Deskripsi:** Leave — AI Intelligence #9: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Leave (HR & Staff).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1021 [HR • Performance • Predictive Analytics] (complexity L, P3-low)
- **Deskripsi:** Performance — Predictive Analytics #9: Model forecast (MAPE/bias tracking) diterapkan pada Performance (HR & Staff).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1022 [HR • Shift • BI Dashboard] (complexity XL, P3-low)
- **Deskripsi:** Shift — BI Dashboard #9: Agregat read-model + cache diterapkan pada Shift (HR & Staff).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1023 [HR • Gamification • UX Improvement] (complexity XS, P3-low)
- **Deskripsi:** Gamification — UX Improvement #9: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Gamification (HR & Staff).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1024 [HR • Directory • Integration] (complexity S, P3-low)
- **Deskripsi:** Directory — Integration #10: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Directory (HR & Staff).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1025 [HR • Attendance • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Attendance — Security Hardening #10: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Attendance (HR & Staff).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1026 [HR • Payroll • Performance] (complexity L, P3-low)
- **Deskripsi:** Payroll — Performance #10: Index DB + eager loading + cache + queue diterapkan pada Payroll (HR & Staff).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1027 [HR • Leave • Mobile] (complexity XL, P3-low)
- **Deskripsi:** Leave — Mobile #10: API Sanctum + responsive Blade / PWA diterapkan pada Leave (HR & Staff).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1028 [HR • Performance • Monetization] (complexity XS, P3-low)
- **Deskripsi:** Performance — Monetization #10: Pricing/upsell baru diterapkan pada Performance (HR & Staff).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1029 [HR • Shift • Automation] (complexity S, P3-low)
- **Deskripsi:** Shift — Automation #10: Otomatisasi workflow + scheduler + queue job diterapkan pada Shift (HR & Staff).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1030 [HR • Gamification • AI Intelligence] (complexity M, P3-low)
- **Deskripsi:** Gamification — AI Intelligence #10: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Gamification (HR & Staff).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1031 [HR • Directory • Predictive Analytics] (complexity L, P3-low)
- **Deskripsi:** Directory — Predictive Analytics #11: Model forecast (MAPE/bias tracking) diterapkan pada Directory (HR & Staff).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1032 [HR • Attendance • BI Dashboard] (complexity XL, P3-low)
- **Deskripsi:** Attendance — BI Dashboard #11: Agregat read-model + cache diterapkan pada Attendance (HR & Staff).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1033 [HR • Payroll • UX Improvement] (complexity XS, P3-low)
- **Deskripsi:** Payroll — UX Improvement #11: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Payroll (HR & Staff).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1034 [HR • Leave • Integration] (complexity S, P3-low)
- **Deskripsi:** Leave — Integration #11: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Leave (HR & Staff).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1035 [HR • Performance • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Performance — Security Hardening #11: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Performance (HR & Staff).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1036 [HR • Shift • Performance] (complexity L, P3-low)
- **Deskripsi:** Shift — Performance #11: Index DB + eager loading + cache + queue diterapkan pada Shift (HR & Staff).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1037 [HR • Gamification • Mobile] (complexity XL, P3-low)
- **Deskripsi:** Gamification — Mobile #11: API Sanctum + responsive Blade / PWA diterapkan pada Gamification (HR & Staff).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1038 [HR • Directory • Monetization] (complexity XS, P3-low)
- **Deskripsi:** Directory — Monetization #12: Pricing/upsell baru diterapkan pada Directory (HR & Staff).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1039 [HR • Attendance • Automation] (complexity S, P3-low)
- **Deskripsi:** Attendance — Automation #12: Otomatisasi workflow + scheduler + queue job diterapkan pada Attendance (HR & Staff).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1040 [HR • Payroll • AI Intelligence] (complexity M, P3-low)
- **Deskripsi:** Payroll — AI Intelligence #12: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Payroll (HR & Staff).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.


## SEC — Security & Compliance (80 ide)

### HH-1041 [SEC • Incident • BI Dashboard] (complexity XL, P0-critical)
- **Deskripsi:** Incident — BI Dashboard #1: Agregat read-model + cache diterapkan pada Incident (Security & Compliance).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1042 [SEC • License Permit • UX Improvement] (complexity XS, P0-critical)
- **Deskripsi:** License Permit — UX Improvement #1: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada License Permit (Security & Compliance).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1043 [SEC • Privacy • Integration] (complexity S, P0-critical)
- **Deskripsi:** Privacy — Integration #1: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Privacy (Security & Compliance).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1044 [SEC • Audit Log • Security Hardening] (complexity M, P0-critical)
- **Deskripsi:** Audit Log — Security Hardening #1: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Audit Log (Security & Compliance).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1045 [SEC • WNA • Performance] (complexity L, P0-critical)
- **Deskripsi:** WNA — Performance #1: Index DB + eager loading + cache + queue diterapkan pada WNA (Security & Compliance).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1046 [SEC • RBAC • Mobile] (complexity XL, P0-critical)
- **Deskripsi:** RBAC — Mobile #1: API Sanctum + responsive Blade / PWA diterapkan pada RBAC (Security & Compliance).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1047 [SEC • 2FA • Monetization] (complexity XS, P0-critical)
- **Deskripsi:** 2FA — Monetization #1: Pricing/upsell baru diterapkan pada 2FA (Security & Compliance).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1048 [SEC • Webhooks • Automation] (complexity S, P0-critical)
- **Deskripsi:** Webhooks — Automation #1: Otomatisasi workflow + scheduler + queue job diterapkan pada Webhooks (Security & Compliance).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1049 [SEC • Idempotency • AI Intelligence] (complexity M, P0-critical)
- **Deskripsi:** Idempotency — AI Intelligence #1: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Idempotency (Security & Compliance).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1050 [SEC • Incident • Predictive Analytics] (complexity L, P0-critical)
- **Deskripsi:** Incident — Predictive Analytics #2: Model forecast (MAPE/bias tracking) diterapkan pada Incident (Security & Compliance).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1051 [SEC • License Permit • BI Dashboard] (complexity XL, P0-critical)
- **Deskripsi:** License Permit — BI Dashboard #2: Agregat read-model + cache diterapkan pada License Permit (Security & Compliance).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1052 [SEC • Privacy • UX Improvement] (complexity XS, P0-critical)
- **Deskripsi:** Privacy — UX Improvement #2: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Privacy (Security & Compliance).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1053 [SEC • Audit Log • Integration] (complexity S, P0-critical)
- **Deskripsi:** Audit Log — Integration #2: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Audit Log (Security & Compliance).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1054 [SEC • WNA • Security Hardening] (complexity M, P0-critical)
- **Deskripsi:** WNA — Security Hardening #2: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada WNA (Security & Compliance).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1055 [SEC • RBAC • Performance] (complexity L, P0-critical)
- **Deskripsi:** RBAC — Performance #2: Index DB + eager loading + cache + queue diterapkan pada RBAC (Security & Compliance).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1056 [SEC • 2FA • Mobile] (complexity XL, P0-critical)
- **Deskripsi:** 2FA — Mobile #2: API Sanctum + responsive Blade / PWA diterapkan pada 2FA (Security & Compliance).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1057 [SEC • Webhooks • Monetization] (complexity XS, P1-high)
- **Deskripsi:** Webhooks — Monetization #2: Pricing/upsell baru diterapkan pada Webhooks (Security & Compliance).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1058 [SEC • Idempotency • Automation] (complexity S, P1-high)
- **Deskripsi:** Idempotency — Automation #2: Otomatisasi workflow + scheduler + queue job diterapkan pada Idempotency (Security & Compliance).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1059 [SEC • Incident • AI Intelligence] (complexity M, P1-high)
- **Deskripsi:** Incident — AI Intelligence #3: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Incident (Security & Compliance).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1060 [SEC • License Permit • Predictive Analytics] (complexity L, P1-high)
- **Deskripsi:** License Permit — Predictive Analytics #3: Model forecast (MAPE/bias tracking) diterapkan pada License Permit (Security & Compliance).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1061 [SEC • Privacy • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** Privacy — BI Dashboard #3: Agregat read-model + cache diterapkan pada Privacy (Security & Compliance).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1062 [SEC • Audit Log • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Audit Log — UX Improvement #3: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Audit Log (Security & Compliance).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1063 [SEC • WNA • Integration] (complexity S, P2-medium)
- **Deskripsi:** WNA — Integration #3: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada WNA (Security & Compliance).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1064 [SEC • RBAC • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** RBAC — Security Hardening #3: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada RBAC (Security & Compliance).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1065 [SEC • 2FA • Performance] (complexity L, P2-medium)
- **Deskripsi:** 2FA — Performance #3: Index DB + eager loading + cache + queue diterapkan pada 2FA (Security & Compliance).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1066 [SEC • Webhooks • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** Webhooks — Mobile #3: API Sanctum + responsive Blade / PWA diterapkan pada Webhooks (Security & Compliance).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1067 [SEC • Idempotency • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** Idempotency — Monetization #3: Pricing/upsell baru diterapkan pada Idempotency (Security & Compliance).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1068 [SEC • Incident • Automation] (complexity S, P2-medium)
- **Deskripsi:** Incident — Automation #4: Otomatisasi workflow + scheduler + queue job diterapkan pada Incident (Security & Compliance).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1069 [SEC • License Permit • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** License Permit — AI Intelligence #4: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada License Permit (Security & Compliance).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1070 [SEC • Privacy • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Privacy — Predictive Analytics #4: Model forecast (MAPE/bias tracking) diterapkan pada Privacy (Security & Compliance).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1071 [SEC • Audit Log • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** Audit Log — BI Dashboard #4: Agregat read-model + cache diterapkan pada Audit Log (Security & Compliance).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1072 [SEC • WNA • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** WNA — UX Improvement #4: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada WNA (Security & Compliance).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1073 [SEC • RBAC • Integration] (complexity S, P2-medium)
- **Deskripsi:** RBAC — Integration #4: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada RBAC (Security & Compliance).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1074 [SEC • 2FA • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** 2FA — Security Hardening #4: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada 2FA (Security & Compliance).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1075 [SEC • Webhooks • Performance] (complexity L, P2-medium)
- **Deskripsi:** Webhooks — Performance #4: Index DB + eager loading + cache + queue diterapkan pada Webhooks (Security & Compliance).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1076 [SEC • Idempotency • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** Idempotency — Mobile #4: API Sanctum + responsive Blade / PWA diterapkan pada Idempotency (Security & Compliance).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1077 [SEC • Incident • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** Incident — Monetization #5: Pricing/upsell baru diterapkan pada Incident (Security & Compliance).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1078 [SEC • License Permit • Automation] (complexity S, P2-medium)
- **Deskripsi:** License Permit — Automation #5: Otomatisasi workflow + scheduler + queue job diterapkan pada License Permit (Security & Compliance).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1079 [SEC • Privacy • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** Privacy — AI Intelligence #5: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Privacy (Security & Compliance).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1080 [SEC • Audit Log • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Audit Log — Predictive Analytics #5: Model forecast (MAPE/bias tracking) diterapkan pada Audit Log (Security & Compliance).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1081 [SEC • WNA • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** WNA — BI Dashboard #5: Agregat read-model + cache diterapkan pada WNA (Security & Compliance).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1082 [SEC • RBAC • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** RBAC — UX Improvement #5: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada RBAC (Security & Compliance).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1083 [SEC • 2FA • Integration] (complexity S, P2-medium)
- **Deskripsi:** 2FA — Integration #5: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada 2FA (Security & Compliance).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1084 [SEC • Webhooks • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Webhooks — Security Hardening #5: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Webhooks (Security & Compliance).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1085 [SEC • Idempotency • Performance] (complexity L, P2-medium)
- **Deskripsi:** Idempotency — Performance #5: Index DB + eager loading + cache + queue diterapkan pada Idempotency (Security & Compliance).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1086 [SEC • Incident • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** Incident — Mobile #6: API Sanctum + responsive Blade / PWA diterapkan pada Incident (Security & Compliance).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1087 [SEC • License Permit • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** License Permit — Monetization #6: Pricing/upsell baru diterapkan pada License Permit (Security & Compliance).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1088 [SEC • Privacy • Automation] (complexity S, P2-medium)
- **Deskripsi:** Privacy — Automation #6: Otomatisasi workflow + scheduler + queue job diterapkan pada Privacy (Security & Compliance).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1089 [SEC • Audit Log • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** Audit Log — AI Intelligence #6: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Audit Log (Security & Compliance).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1090 [SEC • WNA • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** WNA — Predictive Analytics #6: Model forecast (MAPE/bias tracking) diterapkan pada WNA (Security & Compliance).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1091 [SEC • RBAC • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** RBAC — BI Dashboard #6: Agregat read-model + cache diterapkan pada RBAC (Security & Compliance).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1092 [SEC • 2FA • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** 2FA — UX Improvement #6: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada 2FA (Security & Compliance).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1093 [SEC • Webhooks • Integration] (complexity S, P2-medium)
- **Deskripsi:** Webhooks — Integration #6: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Webhooks (Security & Compliance).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1094 [SEC • Idempotency • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Idempotency — Security Hardening #6: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Idempotency (Security & Compliance).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1095 [SEC • Incident • Performance] (complexity L, P2-medium)
- **Deskripsi:** Incident — Performance #7: Index DB + eager loading + cache + queue diterapkan pada Incident (Security & Compliance).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1096 [SEC • License Permit • Mobile] (complexity XL, P3-low)
- **Deskripsi:** License Permit — Mobile #7: API Sanctum + responsive Blade / PWA diterapkan pada License Permit (Security & Compliance).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1097 [SEC • Privacy • Monetization] (complexity XS, P3-low)
- **Deskripsi:** Privacy — Monetization #7: Pricing/upsell baru diterapkan pada Privacy (Security & Compliance).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1098 [SEC • Audit Log • Automation] (complexity S, P3-low)
- **Deskripsi:** Audit Log — Automation #7: Otomatisasi workflow + scheduler + queue job diterapkan pada Audit Log (Security & Compliance).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1099 [SEC • WNA • AI Intelligence] (complexity M, P3-low)
- **Deskripsi:** WNA — AI Intelligence #7: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada WNA (Security & Compliance).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1100 [SEC • RBAC • Predictive Analytics] (complexity L, P3-low)
- **Deskripsi:** RBAC — Predictive Analytics #7: Model forecast (MAPE/bias tracking) diterapkan pada RBAC (Security & Compliance).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1101 [SEC • 2FA • BI Dashboard] (complexity XL, P3-low)
- **Deskripsi:** 2FA — BI Dashboard #7: Agregat read-model + cache diterapkan pada 2FA (Security & Compliance).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1102 [SEC • Webhooks • UX Improvement] (complexity XS, P3-low)
- **Deskripsi:** Webhooks — UX Improvement #7: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Webhooks (Security & Compliance).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1103 [SEC • Idempotency • Integration] (complexity S, P3-low)
- **Deskripsi:** Idempotency — Integration #7: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Idempotency (Security & Compliance).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1104 [SEC • Incident • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** Incident — Security Hardening #8: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Incident (Security & Compliance).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1105 [SEC • License Permit • Performance] (complexity L, P3-low)
- **Deskripsi:** License Permit — Performance #8: Index DB + eager loading + cache + queue diterapkan pada License Permit (Security & Compliance).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1106 [SEC • Privacy • Mobile] (complexity XL, P3-low)
- **Deskripsi:** Privacy — Mobile #8: API Sanctum + responsive Blade / PWA diterapkan pada Privacy (Security & Compliance).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1107 [SEC • Audit Log • Monetization] (complexity XS, P3-low)
- **Deskripsi:** Audit Log — Monetization #8: Pricing/upsell baru diterapkan pada Audit Log (Security & Compliance).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1108 [SEC • WNA • Automation] (complexity S, P3-low)
- **Deskripsi:** WNA — Automation #8: Otomatisasi workflow + scheduler + queue job diterapkan pada WNA (Security & Compliance).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1109 [SEC • RBAC • AI Intelligence] (complexity M, P3-low)
- **Deskripsi:** RBAC — AI Intelligence #8: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada RBAC (Security & Compliance).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1110 [SEC • 2FA • Predictive Analytics] (complexity L, P3-low)
- **Deskripsi:** 2FA — Predictive Analytics #8: Model forecast (MAPE/bias tracking) diterapkan pada 2FA (Security & Compliance).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1111 [SEC • Webhooks • BI Dashboard] (complexity XL, P3-low)
- **Deskripsi:** Webhooks — BI Dashboard #8: Agregat read-model + cache diterapkan pada Webhooks (Security & Compliance).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1112 [SEC • Idempotency • UX Improvement] (complexity XS, P3-low)
- **Deskripsi:** Idempotency — UX Improvement #8: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Idempotency (Security & Compliance).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1113 [SEC • Incident • Integration] (complexity S, P3-low)
- **Deskripsi:** Incident — Integration #9: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Incident (Security & Compliance).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1114 [SEC • License Permit • Security Hardening] (complexity M, P3-low)
- **Deskripsi:** License Permit — Security Hardening #9: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada License Permit (Security & Compliance).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1115 [SEC • Privacy • Performance] (complexity L, P3-low)
- **Deskripsi:** Privacy — Performance #9: Index DB + eager loading + cache + queue diterapkan pada Privacy (Security & Compliance).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1116 [SEC • Audit Log • Mobile] (complexity XL, P3-low)
- **Deskripsi:** Audit Log — Mobile #9: API Sanctum + responsive Blade / PWA diterapkan pada Audit Log (Security & Compliance).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1117 [SEC • WNA • Monetization] (complexity XS, P3-low)
- **Deskripsi:** WNA — Monetization #9: Pricing/upsell baru diterapkan pada WNA (Security & Compliance).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1118 [SEC • RBAC • Automation] (complexity S, P3-low)
- **Deskripsi:** RBAC — Automation #9: Otomatisasi workflow + scheduler + queue job diterapkan pada RBAC (Security & Compliance).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1119 [SEC • 2FA • AI Intelligence] (complexity M, P3-low)
- **Deskripsi:** 2FA — AI Intelligence #9: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada 2FA (Security & Compliance).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1120 [SEC • Webhooks • Predictive Analytics] (complexity L, P3-low)
- **Deskripsi:** Webhooks — Predictive Analytics #9: Model forecast (MAPE/bias tracking) diterapkan pada Webhooks (Security & Compliance).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.


## OPS — SaaS & Platform (80 ide)

### HH-1121 [OPS • Multi-Tenant • UX Improvement] (complexity XS, P1-high)
- **Deskripsi:** Multi-Tenant — UX Improvement #1: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Multi-Tenant (SaaS & Platform).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1122 [OPS • Subscription • Integration] (complexity S, P1-high)
- **Deskripsi:** Subscription — Integration #1: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Subscription (SaaS & Platform).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1123 [OPS • License v3 • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** License v3 — Security Hardening #1: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada License v3 (SaaS & Platform).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1124 [OPS • Telemetry • Performance] (complexity L, P1-high)
- **Deskripsi:** Telemetry — Performance #1: Index DB + eager loading + cache + queue diterapkan pada Telemetry (SaaS & Platform).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1125 [OPS • AI BYOK • Mobile] (complexity XL, P1-high)
- **Deskripsi:** AI BYOK — Mobile #1: API Sanctum + responsive Blade / PWA diterapkan pada AI BYOK (SaaS & Platform).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1126 [OPS • Reporting • Monetization] (complexity XS, P1-high)
- **Deskripsi:** Reporting — Monetization #1: Pricing/upsell baru diterapkan pada Reporting (SaaS & Platform).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1127 [OPS • PSEO • Automation] (complexity S, P1-high)
- **Deskripsi:** PSEO — Automation #1: Otomatisasi workflow + scheduler + queue job diterapkan pada PSEO (SaaS & Platform).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1128 [OPS • i18n • AI Intelligence] (complexity M, P1-high)
- **Deskripsi:** i18n — AI Intelligence #1: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada i18n (SaaS & Platform).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1129 [OPS • Image Gen (ComfyUI/Wan) • Predictive Analytics] (complexity L, P1-high)
- **Deskripsi:** Image Gen (ComfyUI/Wan): integrasi ComfyUI/Wan self-host untuk generate foto kamar/marketing asset (room restyle, seasonal banner, menu foto) via queue + approval + cost tracking per render.
- **Business value:** Hemat photoshoot; konten marketing segar; konsistensi brand visual.
- **Technical:** ComfyUI API client + workflow JSON versioned; Wan fallback; S3 storage; job RenderRoomImage (retry, timeout); NSFW/brand guard; audit log.
- **Dependencies:** Storage S3, Queue, AI BYOK budget
- **Acceptance:** Render <120s p95; tersimpan di media library; approval sebelum publish.
- **Test:** Feature: queue fake + assert file ada; contract: mock ComfyUI 200/500.

### HH-1130 [OPS • Multi-Tenant • BI Dashboard] (complexity XL, P1-high)
- **Deskripsi:** Multi-Tenant — BI Dashboard #2: Agregat read-model + cache diterapkan pada Multi-Tenant (SaaS & Platform).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1131 [OPS • Subscription • UX Improvement] (complexity XS, P1-high)
- **Deskripsi:** Subscription — UX Improvement #2: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Subscription (SaaS & Platform).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1132 [OPS • License v3 • Integration] (complexity S, P1-high)
- **Deskripsi:** License v3 — Integration #2: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada License v3 (SaaS & Platform).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1133 [OPS • Telemetry • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Telemetry — Security Hardening #2: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Telemetry (SaaS & Platform).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1134 [OPS • AI BYOK • Performance] (complexity L, P1-high)
- **Deskripsi:** AI BYOK — Performance #2: Index DB + eager loading + cache + queue diterapkan pada AI BYOK (SaaS & Platform).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1135 [OPS • Reporting • Mobile] (complexity XL, P1-high)
- **Deskripsi:** Reporting — Mobile #2: API Sanctum + responsive Blade / PWA diterapkan pada Reporting (SaaS & Platform).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1136 [OPS • PSEO • Monetization] (complexity XS, P1-high)
- **Deskripsi:** PSEO — Monetization #2: Pricing/upsell baru diterapkan pada PSEO (SaaS & Platform).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1137 [OPS • i18n • Automation] (complexity S, P1-high)
- **Deskripsi:** i18n — Automation #2: Otomatisasi workflow + scheduler + queue job diterapkan pada i18n (SaaS & Platform).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1138 [OPS • Image Gen (ComfyUI/Wan) • AI Intelligence] (complexity M, P1-high)
- **Deskripsi:** Image Gen (ComfyUI/Wan): integrasi ComfyUI/Wan self-host untuk generate foto kamar/marketing asset (room restyle, seasonal banner, menu foto) via queue + approval + cost tracking per render.
- **Business value:** Hemat photoshoot; konten marketing segar; konsistensi brand visual.
- **Technical:** ComfyUI API client + workflow JSON versioned; Wan fallback; S3 storage; job RenderRoomImage (retry, timeout); NSFW/brand guard; audit log.
- **Dependencies:** Storage S3, Queue, AI BYOK budget
- **Acceptance:** Render <120s p95; tersimpan di media library; approval sebelum publish.
- **Test:** Feature: queue fake + assert file ada; contract: mock ComfyUI 200/500.

### HH-1139 [OPS • Multi-Tenant • Predictive Analytics] (complexity L, P1-high)
- **Deskripsi:** Multi-Tenant — Predictive Analytics #3: Model forecast (MAPE/bias tracking) diterapkan pada Multi-Tenant (SaaS & Platform).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1140 [OPS • Subscription • BI Dashboard] (complexity XL, P1-high)
- **Deskripsi:** Subscription — BI Dashboard #3: Agregat read-model + cache diterapkan pada Subscription (SaaS & Platform).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1141 [OPS • License v3 • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** License v3 — UX Improvement #3: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada License v3 (SaaS & Platform).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1142 [OPS • Telemetry • Integration] (complexity S, P2-medium)
- **Deskripsi:** Telemetry — Integration #3: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Telemetry (SaaS & Platform).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1143 [OPS • AI BYOK • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** AI BYOK — Security Hardening #3: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada AI BYOK (SaaS & Platform).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1144 [OPS • Reporting • Performance] (complexity L, P2-medium)
- **Deskripsi:** Reporting — Performance #3: Index DB + eager loading + cache + queue diterapkan pada Reporting (SaaS & Platform).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1145 [OPS • PSEO • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** PSEO — Mobile #3: API Sanctum + responsive Blade / PWA diterapkan pada PSEO (SaaS & Platform).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1146 [OPS • i18n • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** i18n — Monetization #3: Pricing/upsell baru diterapkan pada i18n (SaaS & Platform).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1147 [OPS • Image Gen (ComfyUI/Wan) • Automation] (complexity S, P2-medium)
- **Deskripsi:** Image Gen (ComfyUI/Wan): integrasi ComfyUI/Wan self-host untuk generate foto kamar/marketing asset (room restyle, seasonal banner, menu foto) via queue + approval + cost tracking per render.
- **Business value:** Hemat photoshoot; konten marketing segar; konsistensi brand visual.
- **Technical:** ComfyUI API client + workflow JSON versioned; Wan fallback; S3 storage; job RenderRoomImage (retry, timeout); NSFW/brand guard; audit log.
- **Dependencies:** Storage S3, Queue, AI BYOK budget
- **Acceptance:** Render <120s p95; tersimpan di media library; approval sebelum publish.
- **Test:** Feature: queue fake + assert file ada; contract: mock ComfyUI 200/500.

### HH-1148 [OPS • Multi-Tenant • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** Multi-Tenant — AI Intelligence #4: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Multi-Tenant (SaaS & Platform).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1149 [OPS • Subscription • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Subscription — Predictive Analytics #4: Model forecast (MAPE/bias tracking) diterapkan pada Subscription (SaaS & Platform).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1150 [OPS • License v3 • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** License v3 — BI Dashboard #4: Agregat read-model + cache diterapkan pada License v3 (SaaS & Platform).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1151 [OPS • Telemetry • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Telemetry — UX Improvement #4: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Telemetry (SaaS & Platform).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1152 [OPS • AI BYOK • Integration] (complexity S, P2-medium)
- **Deskripsi:** AI BYOK — Integration #4: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada AI BYOK (SaaS & Platform).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1153 [OPS • Reporting • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Reporting — Security Hardening #4: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Reporting (SaaS & Platform).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1154 [OPS • PSEO • Performance] (complexity L, P2-medium)
- **Deskripsi:** PSEO — Performance #4: Index DB + eager loading + cache + queue diterapkan pada PSEO (SaaS & Platform).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1155 [OPS • i18n • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** i18n — Mobile #4: API Sanctum + responsive Blade / PWA diterapkan pada i18n (SaaS & Platform).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1156 [OPS • Image Gen (ComfyUI/Wan) • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** Image Gen (ComfyUI/Wan): integrasi ComfyUI/Wan self-host untuk generate foto kamar/marketing asset (room restyle, seasonal banner, menu foto) via queue + approval + cost tracking per render.
- **Business value:** Hemat photoshoot; konten marketing segar; konsistensi brand visual.
- **Technical:** ComfyUI API client + workflow JSON versioned; Wan fallback; S3 storage; job RenderRoomImage (retry, timeout); NSFW/brand guard; audit log.
- **Dependencies:** Storage S3, Queue, AI BYOK budget
- **Acceptance:** Render <120s p95; tersimpan di media library; approval sebelum publish.
- **Test:** Feature: queue fake + assert file ada; contract: mock ComfyUI 200/500.

### HH-1157 [OPS • Multi-Tenant • Automation] (complexity S, P2-medium)
- **Deskripsi:** Multi-Tenant — Automation #5: Otomatisasi workflow + scheduler + queue job diterapkan pada Multi-Tenant (SaaS & Platform).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1158 [OPS • Subscription • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** Subscription — AI Intelligence #5: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Subscription (SaaS & Platform).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1159 [OPS • License v3 • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** License v3 — Predictive Analytics #5: Model forecast (MAPE/bias tracking) diterapkan pada License v3 (SaaS & Platform).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1160 [OPS • Telemetry • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** Telemetry — BI Dashboard #5: Agregat read-model + cache diterapkan pada Telemetry (SaaS & Platform).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1161 [OPS • AI BYOK • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** AI BYOK — UX Improvement #5: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada AI BYOK (SaaS & Platform).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1162 [OPS • Reporting • Integration] (complexity S, P2-medium)
- **Deskripsi:** Reporting — Integration #5: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada Reporting (SaaS & Platform).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1163 [OPS • PSEO • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** PSEO — Security Hardening #5: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada PSEO (SaaS & Platform).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1164 [OPS • i18n • Performance] (complexity L, P2-medium)
- **Deskripsi:** i18n — Performance #5: Index DB + eager loading + cache + queue diterapkan pada i18n (SaaS & Platform).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1165 [OPS • Image Gen (ComfyUI/Wan) • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** Image Gen (ComfyUI/Wan): integrasi ComfyUI/Wan self-host untuk generate foto kamar/marketing asset (room restyle, seasonal banner, menu foto) via queue + approval + cost tracking per render.
- **Business value:** Hemat photoshoot; konten marketing segar; konsistensi brand visual.
- **Technical:** ComfyUI API client + workflow JSON versioned; Wan fallback; S3 storage; job RenderRoomImage (retry, timeout); NSFW/brand guard; audit log.
- **Dependencies:** Storage S3, Queue, AI BYOK budget
- **Acceptance:** Render <120s p95; tersimpan di media library; approval sebelum publish.
- **Test:** Feature: queue fake + assert file ada; contract: mock ComfyUI 200/500.

### HH-1166 [OPS • Multi-Tenant • Monetization] (complexity XS, P2-medium)
- **Deskripsi:** Multi-Tenant — Monetization #6: Pricing/upsell baru diterapkan pada Multi-Tenant (SaaS & Platform).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1167 [OPS • Subscription • Automation] (complexity S, P2-medium)
- **Deskripsi:** Subscription — Automation #6: Otomatisasi workflow + scheduler + queue job diterapkan pada Subscription (SaaS & Platform).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1168 [OPS • License v3 • AI Intelligence] (complexity M, P2-medium)
- **Deskripsi:** License v3 — AI Intelligence #6: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada License v3 (SaaS & Platform).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1169 [OPS • Telemetry • Predictive Analytics] (complexity L, P2-medium)
- **Deskripsi:** Telemetry — Predictive Analytics #6: Model forecast (MAPE/bias tracking) diterapkan pada Telemetry (SaaS & Platform).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1170 [OPS • AI BYOK • BI Dashboard] (complexity XL, P2-medium)
- **Deskripsi:** AI BYOK — BI Dashboard #6: Agregat read-model + cache diterapkan pada AI BYOK (SaaS & Platform).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1171 [OPS • Reporting • UX Improvement] (complexity XS, P2-medium)
- **Deskripsi:** Reporting — UX Improvement #6: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada Reporting (SaaS & Platform).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1172 [OPS • PSEO • Integration] (complexity S, P2-medium)
- **Deskripsi:** PSEO — Integration #6: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada PSEO (SaaS & Platform).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1173 [OPS • i18n • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** i18n — Security Hardening #6: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada i18n (SaaS & Platform).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1174 [OPS • Image Gen (ComfyUI/Wan) • Performance] (complexity L, P2-medium)
- **Deskripsi:** Image Gen (ComfyUI/Wan): integrasi ComfyUI/Wan self-host untuk generate foto kamar/marketing asset (room restyle, seasonal banner, menu foto) via queue + approval + cost tracking per render.
- **Business value:** Hemat photoshoot; konten marketing segar; konsistensi brand visual.
- **Technical:** ComfyUI API client + workflow JSON versioned; Wan fallback; S3 storage; job RenderRoomImage (retry, timeout); NSFW/brand guard; audit log.
- **Dependencies:** Storage S3, Queue, AI BYOK budget
- **Acceptance:** Render <120s p95; tersimpan di media library; approval sebelum publish.
- **Test:** Feature: queue fake + assert file ada; contract: mock ComfyUI 200/500.

### HH-1175 [OPS • Multi-Tenant • Mobile] (complexity XL, P2-medium)
- **Deskripsi:** Multi-Tenant — Mobile #7: API Sanctum + responsive Blade / PWA diterapkan pada Multi-Tenant (SaaS & Platform).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1176 [OPS • Subscription • Monetization] (complexity XS, P3-low)
- **Deskripsi:** Subscription — Monetization #7: Pricing/upsell baru diterapkan pada Subscription (SaaS & Platform).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1177 [OPS • License v3 • Automation] (complexity S, P3-low)
- **Deskripsi:** License v3 — Automation #7: Otomatisasi workflow + scheduler + queue job diterapkan pada License v3 (SaaS & Platform).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1178 [OPS • Telemetry • AI Intelligence] (complexity M, P3-low)
- **Deskripsi:** Telemetry — AI Intelligence #7: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Telemetry (SaaS & Platform).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1179 [OPS • AI BYOK • Predictive Analytics] (complexity L, P3-low)
- **Deskripsi:** AI BYOK — Predictive Analytics #7: Model forecast (MAPE/bias tracking) diterapkan pada AI BYOK (SaaS & Platform).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1180 [OPS • Reporting • BI Dashboard] (complexity XL, P3-low)
- **Deskripsi:** Reporting — BI Dashboard #7: Agregat read-model + cache diterapkan pada Reporting (SaaS & Platform).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1181 [OPS • PSEO • UX Improvement] (complexity XS, P3-low)
- **Deskripsi:** PSEO — UX Improvement #7: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada PSEO (SaaS & Platform).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1182 [OPS • i18n • Integration] (complexity S, P3-low)
- **Deskripsi:** i18n — Integration #7: Adapter + webhook HMAC + replay protection + contract test + sandbox. diterapkan pada i18n (SaaS & Platform).
- **Business value:** Eliminasi kerja manual, sinkronisasi akurat antar sistem.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Adapter + webhook HMAC + replay protection + contract test + sandbox.
- **Dependencies:** Webhook HMAC + adapter
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1183 [OPS • Image Gen (ComfyUI/Wan) • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Image Gen (ComfyUI/Wan): integrasi ComfyUI/Wan self-host untuk generate foto kamar/marketing asset (room restyle, seasonal banner, menu foto) via queue + approval + cost tracking per render.
- **Business value:** Hemat photoshoot; konten marketing segar; konsistensi brand visual.
- **Technical:** ComfyUI API client + workflow JSON versioned; Wan fallback; S3 storage; job RenderRoomImage (retry, timeout); NSFW/brand guard; audit log.
- **Dependencies:** Storage S3, Queue, AI BYOK budget
- **Acceptance:** Render <120s p95; tersimpan di media library; approval sebelum publish.
- **Test:** Feature: queue fake + assert file ada; contract: mock ComfyUI 200/500.

### HH-1184 [OPS • Multi-Tenant • Performance] (complexity L, P3-low)
- **Deskripsi:** Multi-Tenant — Performance #8: Index DB + eager loading + cache + queue diterapkan pada Multi-Tenant (SaaS & Platform).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1185 [OPS • Subscription • Mobile] (complexity XL, P3-low)
- **Deskripsi:** Subscription — Mobile #8: API Sanctum + responsive Blade / PWA diterapkan pada Subscription (SaaS & Platform).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1186 [OPS • License v3 • Monetization] (complexity XS, P3-low)
- **Deskripsi:** License v3 — Monetization #8: Pricing/upsell baru diterapkan pada License v3 (SaaS & Platform).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1187 [OPS • Telemetry • Automation] (complexity S, P3-low)
- **Deskripsi:** Telemetry — Automation #8: Otomatisasi workflow + scheduler + queue job diterapkan pada Telemetry (SaaS & Platform).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1188 [OPS • AI BYOK • AI Intelligence] (complexity M, P3-low)
- **Deskripsi:** AI BYOK — AI Intelligence #8: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada AI BYOK (SaaS & Platform).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1189 [OPS • Reporting • Predictive Analytics] (complexity L, P3-low)
- **Deskripsi:** Reporting — Predictive Analytics #8: Model forecast (MAPE/bias tracking) diterapkan pada Reporting (SaaS & Platform).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1190 [OPS • PSEO • BI Dashboard] (complexity XL, P3-low)
- **Deskripsi:** PSEO — BI Dashboard #8: Agregat read-model + cache diterapkan pada PSEO (SaaS & Platform).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1191 [OPS • i18n • UX Improvement] (complexity XS, P3-low)
- **Deskripsi:** i18n — UX Improvement #8: Blade + Alpine + Tailwind: empty/loading/error states diterapkan pada i18n (SaaS & Platform).
- **Business value:** Adopsi + retensi + fewer support ticket; mobile-first.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Blade + Alpine + Tailwind: empty/loading/error states, responsive mobile, keyboard nav, aksesibilitas.
- **Dependencies:** Design system Blade
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1192 [OPS • Image Gen (ComfyUI/Wan) • Integration] (complexity S, P3-low)
- **Deskripsi:** Image Gen (ComfyUI/Wan): integrasi ComfyUI/Wan self-host untuk generate foto kamar/marketing asset (room restyle, seasonal banner, menu foto) via queue + approval + cost tracking per render.
- **Business value:** Hemat photoshoot; konten marketing segar; konsistensi brand visual.
- **Technical:** ComfyUI API client + workflow JSON versioned; Wan fallback; S3 storage; job RenderRoomImage (retry, timeout); NSFW/brand guard; audit log.
- **Dependencies:** Storage S3, Queue, AI BYOK budget
- **Acceptance:** Render <120s p95; tersimpan di media library; approval sebelum publish.
- **Test:** Feature: queue fake + assert file ada; contract: mock ComfyUI 200/500.

### HH-1193 [OPS • Multi-Tenant • Security Hardening] (complexity M, P1-high)
- **Deskripsi:** Multi-Tenant — Security Hardening #9: Policy + tenant/property scope + rate-limit + audit trail diterapkan pada Multi-Tenant (SaaS & Platform).
- **Business value:** Cegah fraud/kebocoran; compliance; kepercayaan enterprise.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Policy + tenant/property scope + rate-limit + audit trail, test isolasi + IDOR.
- **Dependencies:** RBAC + tenant scope
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1194 [OPS • Subscription • Performance] (complexity L, P3-low)
- **Deskripsi:** Subscription — Performance #9: Index DB + eager loading + cache + queue diterapkan pada Subscription (SaaS & Platform).
- **Business value:** Skala ke 1000+ kamar & multi-property tanpa degradasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Index DB + eager loading + cache + queue, benchmark p95 + N+1 guard.
- **Dependencies:** DB index + cache
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1195 [OPS • License v3 • Mobile] (complexity XL, P3-low)
- **Deskripsi:** License v3 — Mobile #9: API Sanctum + responsive Blade / PWA diterapkan pada License v3 (SaaS & Platform).
- **Business value:** Operasional lapangan (HK/maintenance/valet) real-time.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. API Sanctum + responsive Blade / PWA, offline-tolerant, push notif.
- **Dependencies:** Sanctum API
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1196 [OPS • Telemetry • Monetization] (complexity XS, P3-low)
- **Deskripsi:** Telemetry — Monetization #9: Pricing/upsell baru diterapkan pada Telemetry (SaaS & Platform).
- **Business value:** Revenue baru terukur (upsell/fee/occupancy lift).
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Pricing/upsell baru, tracking konversi, eksperimen harga, laporan revenue impact.
- **Dependencies:** Pricing engine
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1197 [OPS • AI BYOK • Automation] (complexity S, P3-low)
- **Deskripsi:** AI BYOK — Automation #9: Otomatisasi workflow + scheduler + queue job diterapkan pada AI BYOK (SaaS & Platform).
- **Business value:** Hemat jam kerja, kurangi human error, SLA operasional terjaga.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Otomatisasi workflow + scheduler + queue job, idempotent, retry dengan backoff.
- **Dependencies:** Queue + Scheduler
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1198 [OPS • Reporting • AI Intelligence] (complexity M, P3-low)
- **Deskripsi:** Reporting — AI Intelligence #9: Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini) diterapkan pada Reporting (SaaS & Platform).
- **Business value:** Keputusan lebih cepat & personal; dopamine revenue via rekomendasi.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Modul AI via BYOK provider registry (OpenAI/Anthropic/Gemini), token budget + audit log, human approval untuk finansial.
- **Dependencies:** AI BYOK registry + budget
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1199 [OPS • PSEO • Predictive Analytics] (complexity L, P3-low)
- **Deskripsi:** PSEO — Predictive Analytics #9: Model forecast (MAPE/bias tracking) diterapkan pada PSEO (SaaS & Platform).
- **Business value:** Antisipasi demand/no-show/maintenance; optimasi harga & staffing.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Model forecast (MAPE/bias tracking), training pipeline + evaluasi berkala.
- **Dependencies:** RMS snapshots
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.

### HH-1200 [OPS • i18n • BI Dashboard] (complexity XL, P3-low)
- **Deskripsi:** i18n — BI Dashboard #9: Agregat read-model + cache diterapkan pada i18n (SaaS & Platform).
- **Business value:** Visibilitas KPI real-time untuk GM/owner/investor.
- **Technical:** Laravel 11: Model/Service/Policy/Request/Controller/API/Blade/Test vertical slice. Agregat read-model + cache, chart Chart.js, export XLS/PDF, drill-down.
- **Dependencies:** Journal/Reservation read-model
- **Acceptance:** Slice lengkap DB->Model->Service->Policy->Controller/API->UI->Test->Docs; tidak ada dead button; empty/loading/error state ada.
- **Test:** Unit + Feature + tenant-isolation; concurrency test bila menyentuh booking/folio.
