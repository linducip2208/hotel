<?php

namespace App\Http\Controllers\Panel\Marketing;

use App\Http\Controllers\Controller;
use App\Models\NotificationLog;
use App\Models\Provider;
use App\Services\Marketing\SocialAutoPostService;
use Illuminate\Http\Request;

class SocialPostController extends Controller
{
    public function index()
    {
        $property = app('current_property');
        $connected = Provider::where('property_id', $property->id)
            ->where('integration_type', 'social')
            ->where('api_format', 'instagram_graph')
            ->where('is_active', true)
            ->exists();

        $templates = [
            'weekend' => 'Weekend Getaway',
            'flash_sale' => 'Flash Sale 24 Jam',
            'new_year' => 'Paket Tahun Baru',
        ];

        $service = app(SocialAutoPostService::class);
        $captions = [];
        foreach ($templates as $key => $label) {
            $captions[$key] = $service->generatePromoCaption($property, $key);
        }

        $history = NotificationLog::where('property_id', $property->id)
            ->where('event', 'like', 'social_post%')
            ->orderByDesc('created_at')
            ->limit(20)
            ->get();

        return view('panel.marketing.social-poster', compact('connected', 'templates', 'captions', 'history'));
    }

    public function postNow(Request $request)
    {
        $property = app('current_property');
        $data = $request->validate([
            // HH-FIX: 'availability' adalah cabang yang valid.
            'type' => 'required|string|in:weekend,flash_sale,new_year,custom,availability',
            'caption' => 'required_if:type,custom|string|max:2200',
        ]);

        $service = app(SocialAutoPostService::class);

        if ($data['type'] === 'availability') {
            $result = $service->postRoomAvailability($property);
        } elseif ($data['type'] === 'custom') {
            $result = $service->postToInstagram($property, $data['caption']);
        } else {
            $caption = $service->generatePromoCaption($property, $data['type']);
            $result = $service->postToInstagram($property, $caption);
        }

        // HH-FIX: kolom sesuai skema notification_logs (event/metadata/idempotency_key).
        NotificationLog::create([
            'property_id' => $property->id,
            'channel' => 'instagram',
            'event' => 'social_post:'.$data['type'],
            'recipient' => 'feed',
            'status' => $result['posted'] ? 'sent' : 'failed',
            'error' => $result['posted'] ? null : ($result['message'] ?? 'Unknown error'),
            'idempotency_key' => 'social-'.$property->id.'-'.$data['type'].'-'.now()->format('YmdHi'),
            'metadata' => array_merge($result, ['caption' => $data['caption'] ?? $caption ?? null]),
            'sent_at' => $result['posted'] ? now() : null,
        ]);

        if ($result['posted']) {
            return back()->with('success', 'Postingan berhasil dipublikasikan ke Instagram.');
        }

        return back()->with('error', 'Gagal posting: '.($result['message'] ?? 'Unknown error'));
    }

    public function schedule(Request $request)
    {
        $data = $request->validate([
            'type' => 'required|string|in:weekend,flash_sale,new_year,custom,availability',
            'caption' => 'required_if:type,custom|string|max:2200',
            'scheduled_at' => 'required|date|after:now',
        ]);

        $property = app('current_property');
        $slot = \Carbon\Carbon::parse($data['scheduled_at'])->format('YmdHi');

        // HH-FIX: jadwal tersimpan + cegah duplikat periode yang sama.
        $existing = NotificationLog::where('property_id', $property->id)
            ->where('channel', 'instagram')
            ->where('event', 'social_post:'.$data['type'])
            ->where('status', 'pending')
            ->where('idempotency_key', 'social-sched-'.$property->id.'-'.$data['type'].'-'.$slot)
            ->exists();
        if ($existing) {
            return back()->with('error', 'Jadwal postingan yang sama sudah ada.');
        }

        NotificationLog::create([
            'property_id' => $property->id,
            'channel' => 'instagram',
            'event' => 'social_post:'.$data['type'],
            'recipient' => 'feed',
            'status' => 'pending',
            'idempotency_key' => 'social-sched-'.$property->id.'-'.$data['type'].'-'.$slot,
            'metadata' => ['caption' => $data['caption'] ?? null, 'scheduled_at' => $data['scheduled_at']],
        ]);

        return back()->with('success', 'Postingan dijadwalkan untuk '.$data['scheduled_at'].'.');
    }
}
