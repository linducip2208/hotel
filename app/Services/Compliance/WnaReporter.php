<?php

namespace App\Services\Compliance;

use App\Models\Property;
use App\Models\Reservation;
use App\Models\WnaLog;

class WnaReporter
{
    /** Capture WNA arrival saat check-in. */
    public function captureFromReservation(Reservation $reservation): void
    {
        $guest = $reservation->primaryGuest;
        // HH-FIX: patokan kebangsaan (nationality, fallback country); KITAS
        // ikut tercatat sebagai WNA. Guard null agar job/export tidak fatal.
        $nationality = $guest?->nationality ?: $guest?->country;
        if (! $guest || ! $guest->id_number || $nationality === 'ID'
            || ! in_array($guest->id_type, ['passport', 'kitas'], true)) {
            return;
        }

        WnaLog::firstOrCreate(
            ['reservation_id' => $reservation->id, 'guest_id' => $guest->id],
            [
                'property_id' => $reservation->property_id,
                'check_in_date' => $reservation->check_in,
                'check_out_date' => $reservation->check_out,
                'passport_no' => $guest->id_number,
                'nationality' => $nationality,
                'passport_expires_at' => $guest->id_expires_at,
            ]
        );
    }

    /** Generate monthly WNA report (CSV format) for upload to imigrasi portal. */
    public function exportMonth(Property $property, int $year, int $month): string
    {
        $rows = WnaLog::where('property_id', $property->id)
            ->whereYear('check_in_date', $year)
            ->whereMonth('check_in_date', $month)
            ->with('guest')->get();

        $out = ['passport_no,nationality,name,check_in,check_out,property'];
        foreach ($rows as $r) {
            $g = $r->guest;
            // HH-FIX: guest bisa soft-deleted — jangan fatal.
            $name = $g ? trim(($g->first_name ?? '').' '.($g->last_name ?? '')) : '-';
            $out[] = sprintf('%s,%s,"%s",%s,%s,"%s"',
                $r->passport_no, $r->nationality,
                $name,
                $r->check_in_date->toDateString(), $r->check_out_date->toDateString(),
                $property->name
            );
        }

        return implode("\n", $out);
    }
}
