<?php

namespace App\Services\Reports;

use App\Models\BudgetLine;
use App\Models\BudgetPeriod;
use App\Models\ChartOfAccount;
use App\Models\JournalLine;
use App\Models\Property;

/**
 * Perbandingan anggaran vs realisasi per akun per bulan.
 * Realisasi dibaca dari journal lines posted (sumber kebenaran tunggal).
 */
class BudgetVsActualService
{
    public function report(Property $property, int $year, ?int $month = null): array
    {
        $period = BudgetPeriod::where('property_id', $property->id)->where('year', $year)->first();
        $lines = $period ? BudgetLine::where('budget_period_id', $period->id)
            ->when($month, fn ($q) => $q->where('month', $month))
            ->with('account')->get() : collect();

        // Realisasi per akun dari jurnal posted.
        $actuals = JournalLine::whereHas('entry', fn ($q) => $q
            ->where('property_id', $property->id)
            ->where('period_year', $year)
            ->when($month, fn ($qq) => $qq->where('period_month', $month))
            ->where('status', 'posted'))
            ->selectRaw('account_id, SUM(debit) as d, SUM(credit) as c')
            ->groupBy('account_id')
            ->get()->keyBy('account_id');

        $rows = [];
        foreach ($lines as $line) {
            $acc = $line->account;
            $a = $actuals->get($line->account_id);
            $actual = $a ? ((float) $a->d - (float) $a->c) * ($acc && $acc->normal_balance === 'credit' ? -1 : 1) : 0.0;
            $budget = (float) $line->amount;
            $rows[] = [
                'account_id' => $line->account_id,
                'account_code' => $acc?->code,
                'account_name' => $acc?->name,
                'month' => $line->month,
                'budget' => $budget,
                'actual' => round($actual, 2),
                'variance' => round($actual - $budget, 2),
                'variance_pct' => $budget != 0 ? round((($actual - $budget) / $budget) * 100, 1) : null,
            ];
        }

        return [
            'year' => $year,
            'month' => $month,
            'rows' => $rows,
            'total_budget' => round(collect($rows)->sum('budget'), 2),
            'total_actual' => round(collect($rows)->sum('actual'), 2),
        ];
    }
}
