# Feature Dependency Map — HotelHub

```
SAAS/Tenant (TenantProvisioner, InitializeTenancy) + License v3 + Property scope
  └─> ALL domains (tenant_id / property_id guard)
  └─> Telemetry, Subscription/MRR, Audit chain

FO Reservasi ─┬─> Availability/Pricing ─> Rate Plans/Rates/Overrides ─> Channel ARI ─> OTA adapters
             ├─> Room/RoomType ─> HK Board/Task ─> Inspection/Minibar/Linen
             ├─> Folio/Journal (JournalPoster) ─> COA/TB/P&L/BS ─> Coretax/PB1
             ├─> Deposit/Chargeback/Bank Reco ─> Owner statements
             ├─> Digital Key/LockService, E-Reg, Kiosk, Cashier Shift, Night Audit
             └─> Guest 360/RFM/Loyalty/Preferences ─> WA Blast/Drip/Referral/Review

POS ─> Folio posting ─> Journal ─> Reports (Flash, Channel Mix)
Event/Banquet/Spa/Parking/Fleet ─> Reservation/Event linking ─> Folio
HR/Payroll/Asset/PM/WorkOrder/Vendor ─> AP Bills ─> Journal
IoT/Energy/Carbon ─> Sustainability dashboards (independen, read-only ke Room)
PSEO/Blog/BookingEngine ─> Reservasi (anti cross-property check BookingEngineController:161)
AI BYOK registry ─> Concierge/ReviewReply/Sentiment/RevenueAgent/Translate
ComfyUI/Wan (baru) ─> Storage S3 + Queue + Media Library ─> Blog/Marketing/Social Poster
```

## Critical paths (urutan implementasi aman)
1. Tenant/property guard + idempotency + license (SEC) — tanpa ini semua finansial berisiko.
2. Reservation concurrency (overlap lock) + folio double-post guard.
3. JournalPoster double-entry invariants + reconciliation tests.
4. ARI/parity/override correctness sebelum OTA scale.
5. Baru: AI, IoT actions, image-gen (butuh approval + audit).
