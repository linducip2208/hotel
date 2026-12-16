<?php

namespace App\Services\Sales;

use App\Models\Property;
use App\Models\Reservation;
use App\Models\TravelAgent;
use Carbon\Carbon;

class TravelAgentService
{
    public function commissionFor(Reservation $reservation): float
    {
        // Prioritaskan snapshot komisi yang tersimpan saat booking dibuat.
        if ($reservation->commission_amount !== null) {
            return (float) $reservation->commission_amount;
        }

        $reservation->loadMissing('travelAgent');

        $agent = $reservation->travelAgent;

        if (! $agent) {
            return 0.0;
        }

        $pct = (float) $agent->default_commission_pct;

        if ($pct <= 0) {
            return 0.0;
        }

        return round((float) $reservation->total_room * $pct / 100, 2);
    }

    /**
     * Agregat produksi per agen dalam rentang check_in [from, to].
     * Exclude reservasi cancelled / no_show.
     *
     * @return array<int, array{agent_id:int, agent_name:string, commission_pct:float, bookings:int, nights:int, revenue:float, commission:float}>
     */
    public function productionReport(Property $property, string|Carbon $from, string|Carbon $to): array
    {
        $fromDate = $from instanceof Carbon ? $from->toDateString() : Carbon::parse($from)->toDateString();
        $toDate = $to instanceof Carbon ? $to->toDateString() : Carbon::parse($to)->toDateString();

        $agents = TravelAgent::where('property_id', $property->id)->orderBy('name')->get();

        $report = [];

        foreach ($agents as $agent) {
            $rows = Reservation::where('property_id', $property->id)
                ->where('travel_agent_id', $agent->id)
                ->whereNotIn('status', ['cancelled', 'no_show'])
                ->whereDate('check_in', '>=', $fromDate)
                ->whereDate('check_in', '<=', $toDate)
                ->get();

            $revenue = (float) $rows->sum('total_room');
            $nights = 0;
            $pct = (float) $agent->default_commission_pct;
            $commission = 0.0;
            foreach ($rows as $row) {
                $nights += (int) Carbon::parse($row->check_in)->diffInDays(Carbon::parse($row->check_out));
                $commission += $row->commission_amount !== null
                    ? (float) $row->commission_amount
                    : ((float) $row->total_room * $pct / 100);
            }

            $report[] = [
                'agent_id' => $agent->id,
                'agent_name' => $agent->name,
                'commission_pct' => $pct,
                'bookings' => $rows->count(),
                'nights' => $nights,
                'revenue' => $revenue,
                'commission' => round($commission, 2),
            ];
        }

        return $report;
    }
}
