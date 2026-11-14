<?php

namespace App\Services\Channel;

use App\Models\Channel;
use App\Models\ChannelParityAlert;
use App\Models\Property;
use App\Models\RateShopperSnapshot;
use App\Services\Pricing\OpenPricingService;
use Carbon\Carbon;

/**
 * Channel Parity Monitor: compares direct booking rate vs OTA rate from
 * RateShopperSnapshot and creates ChannelParityAlert when a breach is found.
 * gap_pct = (direct - channel) / direct * 100 — POSITIF berarti OTA menjual
 * lebih murah dari direct (breach). Severity rules (HH-FIX: tanda diperbaiki,
 * sebelumnya terbalik sehingga breach nyata tidak pernah alert):
 *   - gap >= 2%  : breach (di luar toleransi)
 *   - gap < 5%   : low
 *   - gap < 10%  : medium
 *   - gap < 20%  : high
 *   - gap >= 20% : critical
 */
class ParityMonitorService
{
    public function __construct(private OpenPricingService $pricing) {}

    public function checkAndAlert(Property $property): array
    {
        $alerts = [];
        $today = Carbon::today()->toDateString();
        $window = Carbon::today()->addDays(30)->toDateString();

        // HH-FIX: rate_shopper_snapshots menyimpan kompetitor di kolom JSON
        // competitor_set (bukan kolom competitor_rate/source/room_type_id yang
        // tidak ada di migrasi). Iterasi set tersebut per OTA.
        $snapshots = RateShopperSnapshot::where('property_id', $property->id)
            ->whereBetween('shopped_for_date', [$today, $window])
            ->get();

        $fallbackRoomTypeId = $property->roomTypes()->value('id');

        foreach ($snapshots as $snap) {
            $stayDate = $snap->shopped_for_date->toDateString();
            $roomTypeId = $snap->room_type_id ?? $fallbackRoomTypeId;
            if (! $roomTypeId) {
                continue;
            }

            $directPricing = $this->pricing->effectivePrice(
                $property->id,
                $roomTypeId,
                null, // direct = no channel
                $stayDate
            );

            $directRate = (float) ($directPricing['price'] ?? 0);
            if ($directRate <= 0) {
                continue;
            }

            foreach ((array) ($snap->competitor_set ?? []) as $comp) {
                $channelRate = (float) ($comp['rate'] ?? 0);
                if ($channelRate <= 0) {
                    continue;
                }

                $gapAmount = $directRate - $channelRate;
                $gapPct = ($gapAmount / $directRate) * 100;

                // Alert ketika OTA lebih murah dari direct di luar toleransi.
                if ($gapPct < 2) {
                    continue; // within tolerance (atau OTA lebih mahal)
                }

                $severity = match (true) {
                    $gapPct < 5 => 'low',
                    $gapPct < 10 => 'medium',
                    $gapPct < 20 => 'high',
                    default => 'critical',
                };

                $source = $comp['ota_source'] ?? $comp['name'] ?? null;
                $channel = $source ? Channel::where('property_id', $property->id)
                    ->where('code', $source)
                    ->first() : null;

                // HH-FIX: whereDate agar cocok di sqlite (menyimpan datetime
                // lengkap) maupun MySQL DATE.
                $existing = ChannelParityAlert::where('property_id', $property->id)
                    ->where('channel_id', $channel?->id)
                    ->whereDate('check_date', $stayDate)
                    ->where('status', 'open')
                    ->first();

                if (! $existing) {
                    $alert = ChannelParityAlert::create([
                        'property_id' => $property->id,
                        'room_type_id' => $roomTypeId,
                        'channel_id' => $channel?->id,
                        'check_date' => $stayDate,
                        'direct_rate' => $directRate,
                        'channel_rate' => $channelRate,
                        'gap_amount' => $gapAmount,
                        'gap_pct' => $gapPct,
                        'severity' => $severity,
                        'status' => 'open',
                    ]);
                    $alerts[] = $alert;
                }
            }
        }

        return $alerts;
    }

    public function acknowledge(ChannelParityAlert $alert, int $userId, ?string $notes = null): void
    {
        $alert->update([
            'status' => 'acknowledged',
            'resolved_by_user_id' => $userId,
            'notes' => $notes,
        ]);
    }

    public function resolve(ChannelParityAlert $alert, int $userId, string $action, ?string $notes = null): void
    {
        $alert->update([
            'status' => 'resolved',
            'action_taken' => $action,
            'resolved_by_user_id' => $userId,
            'resolved_at' => now(),
            'notes' => $notes,
        ]);
    }
}
