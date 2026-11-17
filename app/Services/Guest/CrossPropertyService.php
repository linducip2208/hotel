<?php

namespace App\Services\Guest;

use App\Models\Guest;
use App\Models\Reservation;
use App\Models\ReservationGuest;
use App\Models\Review;

class CrossPropertyService
{
    /**
     * @param int[]|null $allowedPropertyIds batasi ke properti yang boleh
     * diakses pemanggil (null = semua; panggil dengan scope eksplisit).
     */
    public function searchAcrossProperties(string $search, ?array $allowedPropertyIds = null): array
    {
        $query = Guest::where(function ($q) use ($search) {
            $q->where('first_name', 'like', "%{$search}%")
                ->orWhere('last_name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%");
        })
            ->where('is_blacklisted', false);

        if ($allowedPropertyIds !== null) {
            $query->whereIn('property_id', $allowedPropertyIds);
        }

        return $query
            ->with('property')
            ->orderBy('first_name')
            ->limit(50)
            ->get()
            ->groupBy(fn ($guest) => $guest->first_name.' '.($guest->last_name ?? '').' | '.($guest->email ?? $guest->phone ?? ''))
            ->map(function ($group) {
                $first = $group->first();

                return [
                    'name' => $first->first_name.' '.($first->last_name ?? ''),
                    'email' => $first->email,
                    'phone' => $first->phone,
                    'properties' => $group->pluck('property.name')->unique()->values()->toArray(),
                    'total_stays' => $group->sum(fn ($g) => $g->reservations()->where('status', 'checked_out')->count()),
                    'last_visit' => $group->map(fn ($g) => $g->reservations()->where('status', 'checked_out')->max('check_out'))->filter()->max(),
                    'guest_ids' => $group->pluck('id')->toArray(),
                ];
            })->values()->toArray();
    }

    public function getUnifiedProfile(array $guestIds, ?array $allowedPropertyIds = null): array
    {
        $guestsQuery = Guest::whereIn('id', $guestIds)->with('property');
        if ($allowedPropertyIds !== null) {
            $guestsQuery->whereIn('property_id', $allowedPropertyIds);
        }
        $guests = $guestsQuery->get();
        if ($guests->isEmpty()) {
            return [];
        }

        $first = $guests->first();

        // HH-FIX: pivot memakai reservation_room_id (bukan reservation_id),
        // plus sertakan reservasi primary_guest; jumlahkan grand_total.
        $roomReservationIds = \App\Models\ReservationRoom::whereHas('guests', fn ($q) => $q->whereIn('guest_id', $guestIds))
            ->pluck('reservation_id');
        $reservations = Reservation::where(function ($q) use ($guestIds, $roomReservationIds) {
            $q->whereIn('id', $roomReservationIds->all())
                ->orWhereIn('primary_guest_id', $guestIds);
        })
            ->where('status', 'checked_out')
            ->with('property')
            ->orderBy('check_out', 'desc')
            ->get();

        $totalSpent = $reservations->sum('grand_total');
        $avgRating = Review::whereIn('reservation_id', $reservations->pluck('id'))->avg('rating');

        $byProperty = $reservations->groupBy('property.name')->map(fn ($rs) => [
            'stays' => $rs->count(),
            'total_spent' => (float) $rs->sum('grand_total'),
            'last_visit' => $rs->max('check_out'),
        ]);

        return [
            'name' => $first->first_name.' '.($first->last_name ?? ''),
            'email' => $first->email,
            'phone' => $first->phone,
            'total_stays' => $reservations->count(),
            'total_spent' => (float) $totalSpent,
            'avg_rating' => $avgRating ? round((float) $avgRating, 1) : null,
            'last_visit' => $reservations->first()?->check_out,
            'by_property' => $byProperty->toArray(),
            'preferences' => $first->preferences,
            'is_vip' => $guests->contains('is_vip', true),
            'is_blacklisted' => $guests->contains('is_blacklisted', true),
        ];
    }

    public function getCrossPropertyHistory(array $guestIds): array
    {
        return $this->getUnifiedProfile($guestIds);
    }
}
