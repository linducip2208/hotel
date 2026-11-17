<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Services\IcalService;

class IcalController extends Controller
{
    public function download(string $ref, IcalService $ical)
    {
        // HH-FIX: reservasi cancelled tidak di-export (dulu 200 + CONFIRMED).
        $reservation = Reservation::where('ref', $ref)
            ->where('status', '!=', 'cancelled')->firstOrFail();

        $content = $ical->generate($reservation);

        return response($content, 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="'.$ical->filename($reservation).'"',
        ]);
    }
}
