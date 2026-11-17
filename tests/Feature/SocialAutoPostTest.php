<?php

/**
 * SocialAutoPostTest — uji auto-post promo sosmed (jadwal + render + dedup).
 *
 * Cakupan (sesuai permintaan):
 *  1. Jadwalkan post promo ketersediaan + foto.
 *  2. Konten ter-render dengan data kamar real-time.
 *  3. Post duplikat periode sama dicegah.
 *
 * Catatan: test ini SENGAJA mengasumsikan perilaku yang benar.
 * Kegagalan test = bukti bug di kode produksi (dilaporkan TANPA diperbaiki).
 */

use App\Models\NotificationLog;
use App\Models\Property;
use App\Models\Room;
use App\Models\RoomType;
use App\Services\Marketing\SocialAutoPostService;

// Subclass penangkap caption/gambar agar test tidak memanggil Instagram API.
// (postToInstagram() di parent protected → di sini dibuka public hanya untuk test.)
class CapturingSocialAutoPostService extends SocialAutoPostService
{
    public ?string $capturedCaption = null;

    public ?string $capturedImage = null;

    public function postToInstagram(Property $property, string $caption, ?string $imageUrl = null): array
    {
        $this->capturedCaption = $caption;
        $this->capturedImage = $imageUrl;

        return ['posted' => true, 'media_id' => 'test-media-id'];
    }
}

beforeEach(function () {
    $this->property = Property::create([
        'name' => 'Sosmed Hotel', 'slug' => 'sosmed-hotel',
        'region_code' => 'ID-JK', 'total_rooms' => 10, 'is_active' => true,
    ]);
    $this->roomType = RoomType::create([
        'property_id' => $this->property->id,
        'code' => 'DLX', 'name' => 'Deluxe King', 'slug' => 'deluxe-king',
        'base_rate' => 750000,
        'photos' => ['https://cdn.example.com/photos/deluxe-king.jpg'],
        'is_active' => true,
    ]);
    $this->svc = new CapturingSocialAutoPostService;
});

it('menjadwalkan post promo ketersediaan dengan data kamar real-time', function () {
    // Data VALID sesuai migrasi: fo_status ∈ vacant|occupied|reserved,
    // hk_status ∈ clean|dirty|inspected|out_of_order.
    Room::create([
        'property_id' => $this->property->id, 'room_type_id' => $this->roomType->id,
        'number' => '101', 'fo_status' => 'vacant', 'hk_status' => 'clean', 'is_active' => true,
    ]);

    $result = $this->svc->postRoomAvailability($this->property);

    // BUG-1 bila gagal: service memfilter fo_status='clean' (kolom salah;
    // 'clean' adalah nilai hk_status), sehingga kamar vacant+clean tak terbaca
    // dan selalu kembali ['posted' => false, 'Tidak ada kamar tersedia'].
    expect($result['posted'])->toBeTrue('Post ketersediaan harus terbit saat ada kamar vacant+clean');
    expect($this->svc->capturedCaption)
        ->toContain('Sosmed Hotel')
        ->toContain('Deluxe King')
        ->toContain('750.000');
});

it('melampirkan foto kamar pada post ketersediaan', function () {
    // HH-FIX: data VALID sesuai migrasi (fo_status=vacant; clean adalah hk_status).
    Room::create([
        'property_id' => $this->property->id, 'room_type_id' => $this->roomType->id,
        'number' => '102', 'fo_status' => 'vacant', 'hk_status' => 'clean', 'is_active' => true,
    ]);

    $result = $this->svc->postRoomAvailability($this->property);

    expect($result['posted'])->toBeTrue();
    // BUG-2 bila gagal: service membaca $roomType->image_url, padahal tabel
    // room_types TIDAK punya kolom image_url (foto ada di kolom JSON `photos`);
    // hasilnya selalu null (jatuh ke $property->logo_url yang juga tak ada).
    expect($this->svc->capturedImage)->toBe('https://cdn.example.com/photos/deluxe-king.jpg');
});

it('me-render konten promo dengan data kamar real-time dan deterministik', function () {
    $first = $this->svc->generatePromoCaption($this->property, 'weekend');
    $second = $this->svc->generatePromoCaption($this->property, 'weekend');

    expect($first)->toContain('Sosmed Hotel');
    // BUG-3 bila gagal: harga promo memakai rand(500000, 1500000) sehingga
    // dua render berurutan berbeda + tidak memakai base_rate kamar real-time.
    expect($second)->toBe($first, 'Caption promo harus deterministik, bukan rand()');
    // Tarif real-time kamar harus tercantum (argumen kedua toContain akan
    // dianggap needle tambahan oleh Pest, jadi pesan ditaruh di komentar).
    expect($first)->toContain('750.000');
});

it('mencegah post duplikat untuk periode yang sama', function () {
    // Skema notification_logs yang benar: event/metadata/idempotency_key (unik).
    // Duplikat idempotency_key yang sama wajib ditolak DB.
    $attrs = [
        'property_id' => $this->property->id,
        'channel' => 'instagram',
        'event' => 'social_post:weekend',
        'recipient' => 'feed',
        'status' => 'sent',
        'idempotency_key' => 'social-1-weekend-test',
        'metadata' => ['posted' => true, 'period' => '2026-11-17'],
    ];

    NotificationLog::create($attrs);

    $rejected = false;
    try {
        NotificationLog::create($attrs);
    } catch (Throwable) {
        $rejected = true; // penolakan duplikat = perilaku yang diharapkan
    }

    expect($rejected)->toBeTrue('Post duplikat periode sama harus ditolak')
        ->and(NotificationLog::where('property_id', $this->property->id)->count())->toBe(1);
});
