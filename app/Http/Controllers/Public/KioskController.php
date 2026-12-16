<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\Reservation;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

final class KioskController extends Controller
{
    /** Kiosk home screen. */
    public function index()
    {
        return view('public.kiosk');
    }

    /** Look up reservation by reference or ID scan. */
    public function lookup(Request $request)
    {
        $data = $request->validate(['ref' => 'required|string|max:64']);
        $ref = trim($data['ref']);

        // SECURITY: 10 attempts/min per IP+ref to block ref enumeration.
        $key = 'kiosk-lookup:'.$request->ip().':'.sha1($ref);
        if (RateLimiter::tooManyAttempts($key, 10)) {
            return response()->json(['found' => false, 'message' => 'Terlalu banyak percobaan. Coba lagi sebentar.'], 429);
        }
        RateLimiter::hit($key, 60);

        $pid = $this->kioskPropertyId();
        if (! $pid) {
            return response()->json(['found' => false, 'message' => 'Reservation not found.']);
        }

        // Nested closure fixes orWhere precedence leak (previously the
        // orWhereHas could match reservations of ANY property).
        $reservation = Reservation::with(['primaryGuest', 'rooms.roomType'])
            ->where('property_id', $pid)
            ->where(function ($q) use ($ref) {
                $q->where('ref', $ref)
                    ->orWhereHas('primaryGuest', fn ($qq) => $qq->where('id_number', $ref));
            })
            ->first();

        if (! $reservation) {
            return response()->json(['found' => false, 'message' => 'Reservation not found.']);
        }

        return response()->json([
            'found' => true,
            // SECURITY: minimal fields only — never id_number; balance exposed
            // as boolean only (kiosk UI never displayed the amount).
            'reservation' => [
                'id' => $reservation->id,
                'ref' => $reservation->ref,
                'guest_name' => $reservation->primaryGuest?->full_name,
                'check_in' => $reservation->check_in?->toDateString(),
                'check_out' => $reservation->check_out?->toDateString(),
                'status' => $reservation->status,
                'rooms' => $reservation->rooms->map(fn ($rr) => $rr->room?->room_number),
                'has_outstanding_balance' => (float) $reservation->balance > 0,
            ],
        ]);
    }

    /** Self check-in flow. */
    public function checkin(Request $request)
    {
        $request->validate(['reservation_id' => 'required|integer']);

        $reservation = Reservation::findOrFail($request->input('reservation_id'));
        // HH-FIX: jangan andalkan current_property (route publik tanpa middleware
        // property) — pakai properti milik reservasi. Status kanonis: checked_in.
        $pid = $reservation->property_id;

        if (! in_array($reservation->status, ['confirmed', 'arrival'])) {
            return response()->json(['ok' => false, 'message' => 'Reservation not eligible for check-in.']);
        }

        $reservation->update([
            'status' => 'checked_in',
            'checked_in_at' => now(),
        ]);

        // Create folio if not exists
        if ($reservation->folios()->count() === 0) {
            $reservation->folios()->create([
                'property_id' => $pid,
                'folio_no' => 'FOL-'.now()->format('Ym').'-'.strtoupper(substr($reservation->ref, -6)),
                'guest_id' => $reservation->primary_guest_id,
                'balance' => 0,
            ]);
        }

        // Update room status (fo_status, bukan hk_status).
        foreach ($reservation->rooms as $rr) {
            if ($rr->room_id) {
                Room::where('id', $rr->room_id)->update(['fo_status' => 'occupied']);
            }
        }

        return response()->json(['ok' => true, 'message' => 'Check-in successful! Enjoy your stay.']);
    }

    /** Print registration receipt. */
    public function printReceipt(int $reservationId)
    {
        $pid = $this->kioskPropertyId();
        abort_unless($pid !== null, 404);

        $reservation = Reservation::where('property_id', $pid)->with('primaryGuest', 'rooms.roomType')->findOrFail($reservationId);

        return view('public.kiosk-receipt', compact('reservation'));
    }

    /**
     * Route kiosk publik tidak memakai middleware `property`, jadi jangan
     * bergantung pada app('current_property') yang bisa belum ter-bind.
     */
    private function kioskPropertyId(): ?int
    {
        if (app()->bound('current_property') && app('current_property')) {
            return (int) app('current_property')->id;
        }

        $id = Property::where('is_active', true)->orderBy('id')->value('id') ?? Property::orderBy('id')->value('id');

        return $id ? (int) $id : null;
    }
}
