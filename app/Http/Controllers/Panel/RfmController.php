<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\GuestProfile;
use App\Models\RfmSegmentRule;
use App\Services\Guest\RfmSegmentationService;

class RfmController extends Controller
{
    public function index()
    {
        $property = app('current_property');
        $profiles = GuestProfile::whereHas('guest', function ($q) use ($property) {
            $q->whereHas('reservations', fn ($r) => $r->where('property_id', $property->id));
        })->with('guest')->orderBy('rfm_score', 'desc')->limit(50)->get();

        $segments = RfmSegmentRule::where('property_id', $property->id)->get();
        $distribution = GuestProfile::whereNotNull('rfm_segment')
            ->whereHas('guest', fn ($q) => $q->whereHas('reservations', fn ($r) => $r->where('property_id', $property->id)))
            ->selectRaw('rfm_segment, count(*) as total')
            ->groupBy('rfm_segment')
            ->pluck('total', 'rfm_segment')
            ->toArray();

        return view('panel.rfm.index', compact('property', 'profiles', 'segments', 'distribution'));
    }

    public function calculate(RfmSegmentationService $service)
    {
        $property = app('current_property');
        $count = $service->calculateAll($property->id);

        return back()->with('success', "{$count} guest profiles berhasil di-segmentasi.");
    }

    public function segments()
    {
        $property = app('current_property');
        $rules = RfmSegmentRule::where('property_id', $property->id)->get();

        return view('panel.rfm.segments', compact('property', 'rules'));
    }

    public function storeSegment(Request $request)
    {
        $property = app('current_property');
        $validated = $request->validate([
            'segment_name' => 'required|string|max:255',
            'recency_min' => 'nullable|integer|min:1|max:5',
            'frequency_min' => 'nullable|integer|min:1|max:5',
            'monetary_min' => 'nullable|integer|min:1|max:5',
            'color' => 'nullable|string|max:50',
            'description' => 'nullable|string|max:1000',
            'auto_actions' => 'nullable|string',
            'is_active' => 'boolean',
        ]);
        if (isset($validated['auto_actions']) && is_string($validated['auto_actions'])) {
            try {
                $validated['auto_actions'] = json_decode($validated['auto_actions'], true, 512, JSON_THROW_ON_ERROR);
            } catch (\Throwable) {
                $validated['auto_actions'] = [];
            }
        }
        RfmSegmentRule::create($validated + ['property_id' => $property->id]);

        return back()->with('success', 'Segment rule ditambahkan.');
    }

    public function updateSegment(Request $request, $id)
    {
        $property = app('current_property');
        $rule = RfmSegmentRule::where('property_id', $property->id)->findOrFail($id);
        $validated = $request->validate([
            'segment_name' => 'sometimes|required|string|max:255',
            'recency_min' => 'nullable|integer|min:1|max:5',
            'frequency_min' => 'nullable|integer|min:1|max:5',
            'monetary_min' => 'nullable|integer|min:1|max:5',
            'color' => 'nullable|string|max:50',
            'description' => 'nullable|string|max:1000',
            'auto_actions' => 'nullable|string',
            'is_active' => 'boolean',
        ]);
        if (isset($validated['auto_actions']) && is_string($validated['auto_actions'])) {
            try {
                $validated['auto_actions'] = json_decode($validated['auto_actions'], true, 512, JSON_THROW_ON_ERROR);
            } catch (\Throwable) {
                $validated['auto_actions'] = [];
            }
        }
        $rule->update($validated);

        return back()->with('success', 'Segment rule diupdate.');
    }

    public function guestDetail($id)
    {
        $property = app('current_property');
        $guest = Guest::with('profile', 'reservations')->findOrFail($id);
        $owns = $guest->property_id === $property->id
            || $guest->reservations->contains(fn ($r) => (int) $r->property_id === (int) $property->id);
        if (! $owns) {
            $hasReservation = $guest->reservations()->where('property_id', $property->id)->exists();
            if (! $hasReservation) {
                abort(404);
            }
        }

        return view('panel.rfm.guest', compact('property', 'guest'));
    }
}
