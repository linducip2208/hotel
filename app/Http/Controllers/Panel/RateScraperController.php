<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\RateScraperAlert;
use App\Models\RateScraperTarget;
use App\Services\Rms\RateScraperService;
use Illuminate\Http\Request;

class RateScraperController extends Controller
{
    public function index()
    {
        $property = app('current_property');
        $targets = RateScraperTarget::where('property_id', $property->id)
            ->with(['logs' => fn ($q) => $q->latest()->limit(5)])
            ->get();
        $alerts = RateScraperAlert::where('property_id', $property->id)
            ->where('is_read', false)
            ->latest()
            ->take(20)
            ->get();

        return view('panel.rms.scraper.index', compact('property', 'targets', 'alerts'));
    }

    public function storeTarget(Request $request)
    {
        $property = app('current_property');
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'website_url' => 'nullable|url|max:500',
            'stars' => 'nullable|integer|min:1|max:5',
            'address' => 'nullable|string|max:500',
            'distance_km' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
            'ota_urls' => 'nullable|string',
            'room_type_mapping' => 'nullable|string',
        ]);
        $validated['property_id'] = $property->id;
        $validated['ota_urls'] = $this->safeJsonDecode($request->input('ota_urls'), []);
        $validated['room_type_mapping'] = $this->safeJsonDecode($request->input('room_type_mapping'), []);
        RateScraperTarget::create($validated);

        return back()->with('success', 'Kompetitor ditambahkan.');
    }

    protected function safeJsonDecode($value, $default = [])
    {
        if ($value === null || $value === '') {
            return $default;
        }
        if (is_array($value)) {
            return $value;
        }
        try {
            $decoded = json_decode($value, true, 512, JSON_THROW_ON_ERROR);

            return is_array($decoded) ? $decoded : $default;
        } catch (\Throwable) {
            return $default;
        }
    }

    public function updateTarget(Request $request, $id)
    {
        $property = app('current_property');
        $target = RateScraperTarget::where('property_id', $property->id)->findOrFail($id);
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'website_url' => 'nullable|url|max:500',
            'stars' => 'nullable|integer|min:1|max:5',
            'address' => 'nullable|string|max:500',
            'distance_km' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
            'ota_urls' => 'nullable|string',
            'room_type_mapping' => 'nullable|string',
        ]);
        unset($validated['ota_urls'], $validated['room_type_mapping']);
        $target->update($validated);
        if ($request->has('ota_urls')) {
            $target->ota_urls = $this->safeJsonDecode($request->input('ota_urls'), []);
        }
        if ($request->has('room_type_mapping')) {
            $target->room_type_mapping = $this->safeJsonDecode($request->input('room_type_mapping'), []);
        }
        $target->save();

        return back()->with('success', 'Target diupdate.');
    }

    public function destroyTarget($id)
    {
        $property = app('current_property');
        RateScraperTarget::where('property_id', $property->id)->findOrFail($id)->delete();

        return back()->with('success', 'Target dihapus.');
    }

    public function scrapeTarget(RateScraperService $service, $id)
    {
        $property = app('current_property');
        $target = RateScraperTarget::where('property_id', $property->id)->findOrFail($id);
        $results = $service->scrapeTarget($target);

        return back()->with('success', "Berhasil scrape {$target->name}.");
    }

    public function scrapeAll(RateScraperService $service)
    {
        $property = app('current_property');
        $results = $service->scrapeAll($property->id);

        return back()->with('success', 'Berhasil scrape '.count($results).' target.');
    }

    public function alerts()
    {
        $property = app('current_property');
        $alerts = RateScraperAlert::where('property_id', $property->id)
            ->latest()
            ->paginate(30);

        return view('panel.rms.scraper.alerts', compact('property', 'alerts'));
    }

    public function markAlertRead($id)
    {
        $property = app('current_property');
        $alert = RateScraperAlert::where('property_id', $property->id)->findOrFail($id);
        $alert->update(['is_read' => true, 'read_at' => now()]);

        return response()->json(['ok' => true]);
    }
}
