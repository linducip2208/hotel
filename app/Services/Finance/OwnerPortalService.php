<?php

namespace App\Services\Finance;

use App\Models\ApBill;
use App\Models\FolioCharge;
use App\Models\OwnerDistribution;
use App\Models\OwnerDocument;
use App\Models\Property;
use App\Models\PropertyOwner;
use App\Models\Reservation;
use App\Models\User;
use Carbon\Carbon;

class OwnerPortalService
{
    public function getFinancialSummary(Property $property, string $period): array
    {
        $date = Carbon::parse($period);
        $start = $date->copy()->startOfMonth();
        $end = $date->copy()->endOfMonth();

        $revenue = FolioCharge::where('property_id', $property->id)
            ->whereBetween('charge_date', [$start, $end])
            ->where('is_void', false)
            ->sum('amount');

        // HH-FIX: ap_bills tidak punya kolom bill_date/total —
        // pakai issued_at + grand_total yang nyata di migrasi.
        $expense = ApBill::where('property_id', $property->id)
            ->whereBetween('issued_at', [$start, $end])
            ->sum('grand_total');

        $gop = $revenue - $expense;

        $nights = Reservation::where('property_id', $property->id)
            ->where('status', 'checked_out')
            ->whereBetween('check_out', [$start, $end])
            ->sum('nights');

        $totalRooms = $property->rooms()->count();
        $daysInMonth = $start->daysInMonth;
        $availableRoomNights = $totalRooms * $daysInMonth;
        $occupancy = $availableRoomNights > 0 ? round(($nights / $availableRoomNights) * 100, 1) : 0;

        $adr = $nights > 0 ? round($revenue / $nights, 2) : 0;
        $revpar = $availableRoomNights > 0 ? round($revenue / $availableRoomNights, 2) : 0;

        return [
            'month' => $date->isoFormat('MMMM Y'),
            'period_start' => $start->toDateString(),
            'period_end' => $end->toDateString(),
            'total_revenue' => $revenue,
            'total_expense' => $expense,
            'gop' => $gop,
            'nop' => $gop,
            'occupancy' => $occupancy,
            'adr' => $adr,
            'revpar' => $revpar,
            'total_rooms' => $totalRooms,
            'available_room_nights' => $availableRoomNights,
            'sold_room_nights' => $nights,
        ];
    }

    public function calculateDistribution(Property $property, string $period): array
    {
        $summary = $this->getFinancialSummary($property, $period);

        $owners = PropertyOwner::where('property_id', $property->id)
            ->where('is_active', true)
            ->get();

        $distributions = [];
        foreach ($owners as $owner) {
            $share = $summary['nop'] * ($owner->ownership_pct / 100);
            $distributions[] = [
                'owner_user_id' => $owner->user_id,
                'owner_name' => $owner->user->name,
                'ownership_pct' => (float) $owner->ownership_pct,
                'distribution_amount' => round($share, 2),
            ];
        }

        return [
            'summary' => $summary,
            'distributions' => $distributions,
        ];
    }

    /**
     * Persist distributions computed by calculateDistribution() as pending
     * OwnerDistribution rows. Idempotent per property+period: existing pending
     * rows for the period are reused, never duplicated.
     *
     * @return OwnerDistribution[]
     */
    public function recordDistribution(Property $property, string $period, ?int $createdByUserId = null): array
    {
        $calc = $this->calculateDistribution($property, $period);
        $date = Carbon::parse($period);
        $start = $date->copy()->startOfMonth()->toDateString();
        $end = $date->copy()->endOfMonth()->toDateString();

        $rows = [];
        foreach ($calc['distributions'] as $d) {
            // HH: whereDate agar cocok di sqlite maupun MySQL.
            $existing = OwnerDistribution::where('property_id', $property->id)
                ->where('owner_user_id', $d['owner_user_id'])
                ->whereDate('period_start', $start)
                ->whereDate('period_end', $end)
                ->where('status', 'pending')
                ->first();
            $rows[] = $existing ?? OwnerDistribution::create([
                'property_id' => $property->id,
                'owner_user_id' => $d['owner_user_id'],
                'period_start' => $start,
                'period_end' => $end,
                'status' => 'pending',
                'total_revenue' => $calc['summary']['total_revenue'] ?? 0,
                'total_expense' => $calc['summary']['total_expense'] ?? 0,
                'net_profit' => $calc['summary']['nop'] ?? 0,
                'distribution_amount' => $d['distribution_amount'],
                'distribution_pct' => $d['ownership_pct'],
                'created_by_user_id' => $createdByUserId,
            ]);
        }

        return $rows;
    }

    public function getOwnerDashboard(User $user, Property $property): array
    {
        $owner = PropertyOwner::where('property_id', $property->id)
            ->where('user_id', $user->id)
            ->first();

        if (! $owner) {
            return [
                'owner' => null,
                'ownership_pct' => 0.0,
                'summary' => null,
                'distributions' => collect(),
                'monthly_trend' => [],
                'documents' => collect(),
            ];
        }

        $summary = $this->getFinancialSummary($property, now()->startOfMonth()->toDateString());

        $distributions = OwnerDistribution::where('property_id', $property->id)
            ->where('owner_user_id', $user->id)
            ->orderByDesc('period_start')
            ->take(12)
            ->get();

        $trend = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = now()->subMonths($i);
            $s = $this->getFinancialSummary($property, $m->startOfMonth()->toDateString());
            $trend[] = [
                'month' => $m->isoFormat('MMM Y'),
                'revenue' => $s['total_revenue'],
                'expense' => $s['total_expense'],
                'nop' => $s['nop'],
                'share' => round($s['nop'] * ($owner->ownership_pct / 100), 2),
            ];
        }

        $documents = OwnerDocument::where('property_id', $property->id)
            ->where('owner_user_id', $user->id)
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        return [
            'owner' => $owner,
            'ownership_pct' => (float) $owner->ownership_pct,
            'summary' => $summary,
            'distributions' => $distributions,
            'monthly_trend' => $trend,
            'documents' => $documents,
        ];
    }

    public function getMonthlyPnl(Property $property, string $period): array
    {
        $summary = $this->getFinancialSummary($property, $period);

        $start = Carbon::parse($period)->startOfMonth();
        $end = Carbon::parse($period)->endOfMonth();

        // HH-FIX: folio_charges memakai `category` (bukan `charge_type`) dengan
        // nilai room|fnb|minibar|laundry|spa|service_charge|pb1|ppn|addon|other|discount|package.
        $base = fn () => FolioCharge::where('property_id', $property->id)
            ->whereBetween('charge_date', [$start, $end])
            ->where('is_void', false);

        $roomRevenue = (clone $base())->where('category', 'room')->sum('amount');
        $fnbRevenue = (clone $base())->whereIn('category', ['fnb', 'restaurant'])->sum('amount');
        $taxCollected = (clone $base())->whereIn('category', ['tax', 'pb1', 'ppn'])->sum('amount');
        $discounts = (clone $base())->where('category', 'discount')->sum('amount');
        $otherRevenue = (clone $base())
            ->whereNotIn('category', ['room', 'fnb', 'restaurant', 'tax', 'pb1', 'ppn', 'discount'])
            ->sum('amount');

        // HH-NOTE: ap_bills tidak punya kolom `category`, sehingga split
        // payroll/utility/maintenance belum dimungkinkan — seluruh beban
        // masuk other_expense (follow-up: tambah kolom category nullable).
        $otherExpense = ApBill::where('property_id', $property->id)
            ->whereBetween('issued_at', [$start, $end])
            ->sum('grand_total');

        $grossRevenue = $roomRevenue + $fnbRevenue + $otherRevenue;
        $totalExpenses = (float) $otherExpense;
        $noi = $grossRevenue - $totalExpenses - abs($discounts);

        return array_merge($summary, [
            'room_revenue' => $roomRevenue,
            'fnb_revenue' => $fnbRevenue,
            'other_revenue' => $otherRevenue,
            'gross_revenue' => $grossRevenue,
            'discounts' => $discounts,
            'tax_collected' => $taxCollected,
            'payroll_expense' => 0.0,
            'utility_expense' => 0.0,
            'maintenance_expense' => 0.0,
            'other_expense' => $otherExpense,
            'total_expenses' => $totalExpenses,
            'noi' => $noi,
        ]);
    }
}
