<?php

namespace App\Services\Ai;

use App\Models\AiUsageLog;
use App\Models\Property;
use Illuminate\Support\Facades\Log;

/**
 * Token budget + usage audit untuk semua pemanggilan AI (BYOK).
 * Budget 0 = unlimited. Pemblokiran tidak pernah melempar exception —
 * caller menerima ['allowed' => false] dan harus fallback non-AI.
 */
class AiUsageTracker
{
    public function allowed(Property $property, string $feature, int $estimateTokens = 1000): array
    {
        $budget = (int) ($property->ai_monthly_token_budget ?? 0);
        if ($budget <= 0) {
            return ['allowed' => true, 'used' => 0, 'budget' => 0];
        }

        $used = AiUsageLog::where('property_id', $property->id)
            ->where('feature', $feature)
            ->where('created_at', '>=', now()->startOfMonth())
            ->sum('prompt_tokens') + AiUsageLog::where('property_id', $property->id)
            ->where('feature', $feature)
            ->where('created_at', '>=', now()->startOfMonth())
            ->sum('completion_tokens');

        if ($used + $estimateTokens > $budget) {
            return ['allowed' => false, 'used' => (int) $used, 'budget' => $budget];
        }

        return ['allowed' => true, 'used' => (int) $used, 'budget' => $budget];
    }

    public function record(Property $property, string $feature, array $result, string $status = 'ok'): AiUsageLog
    {
        try {
            return AiUsageLog::create([
                'property_id' => $property->id,
                'feature' => $feature,
                'provider' => $result['provider'] ?? null,
                'model' => $result['model'] ?? null,
                'prompt_tokens' => (int) ($result['prompt_tokens'] ?? 0),
                'completion_tokens' => (int) ($result['completion_tokens'] ?? 0),
                'estimated_cost_idr' => (int) ($result['estimated_cost_idr'] ?? 0),
                'status' => $status,
            ]);
        } catch (\Throwable $e) {
            Log::warning('AiUsageTracker record failed', ['error' => $e->getMessage()]);
            $log = new AiUsageLog(['feature' => $feature, 'status' => 'error']);

            return $log;
        }
    }
}
