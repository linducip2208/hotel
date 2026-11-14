<?php

namespace App\Services\Accounting;

use App\Models\ArInvoice;
use App\Models\Property;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * AR aging: bucket piutang per umur keterlambatan + tandai overdue.
 * Bucket: current | 1-30 | 31-60 | 61-90 | 90+ (hari lewat jatuh tempo).
 */
class ArAgingService
{
    public function buckets(Property $property, ?Carbon $asOf = null): array
    {
        $asOf ??= Carbon::today();
        $out = [
            'current' => 0.0, 'd1_30' => 0.0, 'd31_60' => 0.0,
            'd61_90' => 0.0, 'd90_plus' => 0.0, 'total' => 0.0,
        ];

        $invoices = ArInvoice::where('property_id', $property->id)
            ->whereNotIn('status', ['paid', 'void'])
            ->where('balance', '>', 0)
            ->get(['due_at', 'balance']);

        foreach ($invoices as $inv) {
            $days = $asOf->diffInDays(Carbon::parse($inv->due_at), false);
            // diffInDays(..., false): negatif bila due_at < asOf (terlambat).
            $overdue = $days < 0 ? abs($days) : 0;
            $amount = (float) $inv->balance;
            $out['total'] += $amount;

            match (true) {
                $overdue === 0 => $out['current'] += $amount,
                $overdue <= 30 => $out['d1_30'] += $amount,
                $overdue <= 60 => $out['d31_60'] += $amount,
                $overdue <= 90 => $out['d61_90'] += $amount,
                default => $out['d90_plus'] += $amount,
            };
        }

        return array_map(fn ($v) => round($v, 2), $out);
    }

    /** Tandai open/partial yang lewat jatuh tempo menjadi overdue. */
    public function markOverdue(Property $property, ?Carbon $asOf = null): int
    {
        $asOf ??= Carbon::today();

        return ArInvoice::where('property_id', $property->id)
            ->whereIn('status', ['open', 'partial'])
            ->where('balance', '>', 0)
            ->whereDate('due_at', '<', $asOf->toDateString())
            ->update(['status' => 'overdue']);
    }

    public function perAccount(Property $property, ?Carbon $asOf = null): array
    {
        $asOf ??= Carbon::today();

        return ArInvoice::where('property_id', $property->id)
            ->whereNotIn('status', ['paid', 'void'])
            ->where('balance', '>', 0)
            ->select('ar_account_id', DB::raw('SUM(balance) as outstanding'), DB::raw('COUNT(*) as invoices'))
            ->groupBy('ar_account_id')
            ->get()
            ->map(fn ($r) => [
                'ar_account_id' => $r->ar_account_id,
                'outstanding' => (float) $r->outstanding,
                'invoices' => (int) $r->invoices,
            ])
            ->all();
    }
}
