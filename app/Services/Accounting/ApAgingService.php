<?php

namespace App\Services\Accounting;

use App\Models\ApBill;
use App\Models\Property;
use Carbon\Carbon;

/**
 * AP aging: mirror dari ArAgingService untuk utang supplier.
 * Bucket: current | 1-30 | 31-60 | 61-90 | 90+.
 */
class ApAgingService
{
    public function buckets(Property $property, ?Carbon $asOf = null): array
    {
        $asOf ??= Carbon::today();
        $out = [
            'current' => 0.0, 'd1_30' => 0.0, 'd31_60' => 0.0,
            'd61_90' => 0.0, 'd90_plus' => 0.0, 'total' => 0.0,
        ];

        $bills = ApBill::where('property_id', $property->id)
            ->whereNotIn('status', ['paid', 'void'])
            ->where('balance', '>', 0)
            ->get(['due_at', 'balance']);

        foreach ($bills as $bill) {
            $days = $asOf->diffInDays(Carbon::parse($bill->due_at), false);
            $overdue = $days < 0 ? abs($days) : 0;
            $amount = (float) $bill->balance;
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

    public function perSupplier(Property $property): array
    {
        return ApBill::where('property_id', $property->id)
            ->whereNotIn('status', ['paid', 'void'])
            ->where('balance', '>', 0)
            ->selectRaw('supplier_id, SUM(balance) as outstanding, COUNT(*) as bills')
            ->groupBy('supplier_id')
            ->get()
            ->map(fn ($r) => [
                'supplier_id' => $r->supplier_id,
                'outstanding' => (float) $r->outstanding,
                'bills' => (int) $r->bills,
            ])
            ->all();
    }
}
