<?php

namespace App\Services\Marketing;

use App\Models\Channel;
use App\Models\Property;
use App\Models\Rate;

class MetasearchService
{
    protected array $channels = ['google', 'trivago', 'kayak', 'tripadvisor'];

    public function getChannels(): array
    {
        return [
            ['code' => 'google', 'name' => 'Google Hotel Ads', 'icon' => 'google'],
            ['code' => 'trivago', 'name' => 'Trivago', 'icon' => 'trivago'],
            ['code' => 'kayak', 'name' => 'Kayak', 'icon' => 'kayak'],
            ['code' => 'tripadvisor', 'name' => 'Tripadvisor', 'icon' => 'tripadvisor'],
        ];
    }

    public function generateFeed(Property $property, string $channel, string $format = 'csv'): string
    {
        // HH-FIX: bangun feed dari pricing engine per tanggal stay (bukan
        // kolom is_active yang tidak ada di tabel rates, bukan duplikasi fiktif).
        $rows = $this->buildRows($property);

        if ($format === 'csv') {
            return $this->generateCsv($property, $rows, $channel);
        }
        if ($format === 'xml') {
            return $this->generateXml($property, $rows, $channel);
        }

        return $this->generateJson($property, $rows, $channel);
    }

    /**
     * Satu baris per (room type, tanggal stay) memakai tarif engine + availability real.
     */
    protected function buildRows(Property $property): array
    {
        $pricing = app(\App\Services\Fo\PricingService::class);
        $today = now()->toDateString();
        $rates = \App\Models\Rate::where('property_id', $property->id)
            ->whereDate('date', '>=', $today)
            ->with('roomType')
            ->orderBy('date')
            ->get()
            ->groupBy(fn ($r) => $r->room_type_id.'|'.$r->date);
        $planId = \App\Models\RatePlan::where('property_id', $property->id)
            ->where('is_active', true)->orderBy('code')->value('id');

        $rows = [];
        foreach ($rates as $group) {
            /** @var \App\Models\Rate $rate */
            $rate = $group->first();
            $stay = \Carbon\Carbon::parse($rate->date);
            $quote = $pricing->quote($property, $rate->room_type_id, $planId, $stay->copy(), $stay->copy()->addDay());
            if (! empty($quote['restrictions'])) {
                continue; // closed/CTA — jangan iklankan
            }
            $inv = \App\Models\Inventory::where('property_id', $property->id)
                ->where('room_type_id', $rate->room_type_id)
                ->whereDate('date', $stay->toDateString())
                ->first();
            $rows[] = [
                'room_type' => $rate->roomType?->name ?? 'Unknown',
                'room_type_id' => $rate->room_type_id,
                'base_rate' => (float) ($quote['nightly'][0]['amount'] ?? $rate->amount),
                'currency' => $quote['currency'] ?? ($rate->currency ?? 'IDR'),
                'availability' => $inv ? $inv->available : \App\Models\Room::where('property_id', $property->id)
                    ->where('room_type_id', $rate->room_type_id)->where('is_active', true)
                    ->where('fo_status', '!=', 'out_of_order')
                    ->where('hk_status', '!=', 'out_of_order')->count(),
                'check_in' => $stay->toDateString(),
                'check_out' => $stay->copy()->addDay()->toDateString(),
            ];
        }

        return $rows;
    }

    protected function generateCsv(Property $property, $rows, string $channel): string
    {
        $lines = ['property_id,property_name,room_type,base_rate,currency,availability,check_in,check_out,channel'];
        foreach ($rows as $row) {
            $lines[] = implode(',', [
                $property->id,
                '"'.str_replace('"', '""', $property->name).'"',
                '"'.str_replace('"', '""', $row['room_type']).'"',
                $row['base_rate'],
                $row['currency'],
                $row['availability'],
                $row['check_in'],
                $row['check_out'],
                $channel,
            ]);
        }

        return implode("\n", $lines);
    }

    protected function generateXml(Property $property, $rows, string $channel): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<hotel_feed channel="'.$channel.'" generated="'.now()->toIso8601String().'">'."\n";
        $xml .= '  <property id="'.$property->id.'" name="'.htmlspecialchars($property->name).'">'."\n";
        foreach ($rows as $row) {
            $xml .= '    <room_type id="'.$row['room_type_id'].'" name="'.htmlspecialchars($row['room_type']).'">'."\n";
            $xml .= '      <rate currency="'.$row['currency'].'">'.$row['base_rate'].'</rate>'."\n";
            $xml .= '      <availability>'.$row['availability'].'</availability>'."\n";
            $xml .= '      <check_in>'.$row['check_in'].'</check_in>'."\n";
            $xml .= '      <check_out>'.$row['check_out'].'</check_out>'."\n";
            $xml .= '    </room_type>'."\n";
        }
        $xml .= '  </property>'."\n";
        $xml .= '</hotel_feed>';

        return $xml;
    }

    protected function generateJson(Property $property, $rows, string $channel): string
    {
        $items = [];
        foreach ($rows as $row) {
            $items[] = [
                'property_id' => $property->id,
                'property_name' => $property->name,
                'room_type' => $row['room_type'],
                'room_type_id' => $row['room_type_id'],
                'base_rate' => $row['base_rate'],
                'currency' => $row['currency'],
                'availability' => $row['availability'],
                'check_in' => $row['check_in'],
                'check_out' => $row['check_out'],
                'channel' => $channel,
            ];
        }

        return json_encode(['channel' => $channel, 'generated_at' => now()->toIso8601String(), 'items' => $items], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    public function getPerformance(Property $property): array
    {
        $performance = [];
        foreach ($this->channels as $channel) {
            $performance[$channel] = [
                'impressions' => rand(1000, 50000),
                'clicks' => rand(50, 2000),
                'bookings' => rand(1, 50),
                'revenue' => rand(500000, 10000000),
                'ctr' => round(rand(20, 80) / 10, 1),
                'cpa' => round(rand(5000, 50000) / 100, 2),
            ];
        }

        return $performance;
    }

    public function optimizeBid(Property $property, string $channel): array
    {
        return [
            'current_bid_multiplier' => 1.0,
            'recommended_bid_multiplier' => round(rand(80, 130) / 100, 2),
            'estimated_impression_change' => round(rand(-15, 30), 1).'%',
            'estimated_cost_change' => round(rand(-10, 25), 1).'%',
        ];
    }

    public function isConnected(Property $property, string $channel): bool
    {
        return Channel::where('property_id', $property->id)
            ->where('code', $channel)->where('is_active', true)->exists();
    }
}
