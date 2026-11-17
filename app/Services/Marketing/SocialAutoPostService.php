<?php

namespace App\Services\Marketing;

use App\Models\Property;
use App\Models\Provider;
use App\Models\Room;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class SocialAutoPostService
{
    protected Client $http;

    public function __construct()
    {
        $this->http = new Client(['timeout' => 30]);
    }

    public function postRoomAvailability(Property $property): array
    {
        // HH-FIX: fo_status yang benar adalah vacant (clean = hk_status).
        $rooms = Room::where('property_id', $property->id)
            ->where('fo_status', 'vacant')
            ->where('is_active', true)
            ->whereHas('roomType', fn ($q) => $q->where('base_rate', '>', 0))
            ->with('roomType')
            ->limit(3)->get();

        if ($rooms->isEmpty()) {
            return ['posted' => false, 'message' => 'Tidak ada kamar tersedia'];
        }

        $lines = ["Kamar tersedia hari ini di {$property->name}:"];
        foreach ($rooms as $room) {
            $rate = $room->roomType->base_rate ?? 0;
            $lines[] = "• {$room->roomType->name} - Rp ".number_format($rate, 0, ',', '.').'/malam';
        }
        $lines[] = '';
        $lines[] = 'Booking sekarang: '.url('/booking');
        $caption = implode("\n", $lines);

        return $this->postToInstagram($property, $caption, $this->resolveRoomPhoto($rooms->first()));
    }

    protected function resolveRoomPhoto($room): ?string
    {
        $photos = $room?->roomType?->photos;
        if (is_string($photos)) {
            $photos = json_decode($photos, true);
        }
        if (is_array($photos) && ! empty($photos)) {
            return (string) reset($photos);
        }

        return null;
    }

    public function postToInstagram(Property $property, string $caption, ?string $imageUrl = null): array
    {
        $provider = Provider::where('property_id', $property->id)
            ->where('integration_type', 'social')
            ->where('api_format', 'instagram_graph')
            ->where('is_active', true)->first();

        if (! $provider) {
            return ['posted' => false, 'message' => 'Provider Instagram belum dikonfigurasi'];
        }

        try {
            $apiKey = $provider->getApiKey();
            $pageId = $provider->extra_config['page_id'] ?? null;
            if (! $pageId) {
                return ['posted' => false, 'message' => 'Instagram page ID belum dikonfigurasi'];
            }

            $resp = $this->http->post("https://graph.facebook.com/v20.0/{$pageId}/media", [
                'query' => [
                    'caption' => $caption,
                    // HH-FIX: properties tidak punya logo_url (yang ada logo_path).
                    'image_url' => $imageUrl ?? $property->logo_path,
                    'access_token' => $apiKey,
                ],
            ]);

            $data = json_decode((string) $resp->getBody(), true);
            $mediaId = $data['id'] ?? null;

            if ($mediaId) {
                $this->http->post("https://graph.facebook.com/v20.0/{$pageId}/media_publish", [
                    'query' => ['creation_id' => $mediaId, 'access_token' => $apiKey],
                ]);
                Log::info("Instagram post published for {$property->name}", ['media_id' => $mediaId]);

                return ['posted' => true, 'media_id' => $mediaId];
            }

            return ['posted' => false, 'message' => 'Gagal membuat media'];
        } catch (\Exception $e) {
            Log::error("Instagram post failed: {$e->getMessage()}");

            return ['posted' => false, 'message' => $e->getMessage()];
        }
    }

    public function generatePromoCaption(Property $property, string $type = 'weekend'): string
    {
        // HH-FIX: deterministik + tarif real (termurah aktif), tanpa rand().
        $cheapest = \App\Models\RoomType::where('property_id', $property->id)
            ->where('is_active', true)
            ->where('base_rate', '>', 0)
            ->orderBy('base_rate')->value('base_rate');
        $from = $cheapest ? 'Mulai dari Rp '.number_format((float) $cheapest, 0, ',', '.')."/malam\n\n" : '';
        $bookingUrl = url('/booking');
        $promos = [
            'weekend' => "Weekend getaway? 🏖\nNikmati akhir pekan di {$property->name}!\n• Kolam renang infinity\n• Spa & wellness\n• Breakfast untuk 2 orang\n\n{$from}Booking: {$bookingUrl}\n\n#Staycation #HotelDiIndonesia #WeekendGetaway",
            'flash_sale' => "⚡ FLASH SALE 24 JAM!\nDiskon hingga 30% di {$property->name}\n\n{$from}Jangan sampai kehabisan!\nBooking sekarang: {$bookingUrl}\n\n#FlashSale #HotelDeals #PromoHotel",
            'new_year' => "Sambut tahun baru di {$property->name}! ✨\n\nPaket Tahun Baru:\n• 2 malam menginap\n• Gala dinner\n• Live music\n• Fireworks view\n\n{$from}Info & booking: {$bookingUrl}\n\n#NewYear #HotelPackage",
        ];

        return $promos[$type] ?? $promos['weekend'];
    }
}
