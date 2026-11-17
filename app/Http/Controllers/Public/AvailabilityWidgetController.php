<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Services\AvailabilityService;
use Illuminate\Http\Request;

class AvailabilityWidgetController extends Controller
{
    public function show(Request $request, AvailabilityService $service)
    {
        // HH-FIX: validasi format bulan; invalid → fallback bulan berjalan (bukan 500).
        $month = $request->query('month');
        if (! is_string($month) || ! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) {
            $month = now()->format('Y-m');
        }
        $calendar = $service->calendar(null, $month);

        return view('public.widgets.availability', [
            'calendar' => $calendar,
            'property' => app()->bound('current_property') ? app('current_property') : Property::orderBy('id')->first(),
        ]);
    }
}
