<?php

namespace App\Services\Media;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

/**
 * Render gambar marketing/kamar via ComfyUI self-host (atau Wan bila
 * COMFYUI_BASE_URL menunjuk ke endpoint kompatibel). Workflow JSON
 * berversi agar hasil reproducible. Setiap render butuh approval
 * sebelum dipakai publik — lihat docs/roadmap/1200_DEVELOPMENT_IDEAS.md.
 */
class ComfyUIImageService
{
    public function render(string $prompt, array $options = []): array
    {
        $base = rtrim((string) config('services.comfyui.base_url'), '/');
        $workflow = $options['workflow'] ?? config('services.comfyui.workflow');
        $negative = $options['negative_prompt'] ?? 'blurry, watermark, distorted, low quality';
        $seed = $options['seed'] ?? random_int(1, 2_147_483_647);

        try {
            $submit = Http::timeout((int) config('services.comfyui.timeout', 120))
                ->post($base.'/prompt', [
                    'prompt' => $this->buildGraph($prompt, $negative, $workflow, $seed, $options),
                ]);

            if (! $submit->successful()) {
                return ['ok' => false, 'error' => 'ComfyUI submit failed: '.$submit->status()];
            }

            $promptId = $submit->json('prompt_id');
            $image = $this->waitForResult($base, (string) $promptId);
            if (! $image) {
                return ['ok' => false, 'error' => 'ComfyUI render timeout'];
            }

            $path = 'renders/'.now()->format('Y/m/d').'/'.$promptId.'.png';
            Storage::disk('public')->put($path, $image);

            return ['ok' => true, 'path' => $path, 'prompt_id' => $promptId, 'seed' => $seed, 'workflow' => $workflow];
        } catch (\Throwable $e) {
            Log::warning('ComfyUIImageService render failed', ['error' => $e->getMessage()]);

            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    protected function buildGraph(string $prompt, string $negative, string $workflow, int $seed, array $options): array
    {
        // Graph minimal text-to-image; node IDs mengikuti konvensi default ComfyUI.
        return [
            'workflow' => $workflow,
            'positive' => $prompt,
            'negative' => $negative,
            'seed' => $seed,
            'width' => (int) ($options['width'] ?? 1024),
            'height' => (int) ($options['height'] ?? 768),
            'steps' => (int) ($options['steps'] ?? 24),
        ];
    }

    protected function waitForResult(string $base, string $promptId): ?string
    {
        $deadline = now()->addSeconds((int) config('services.comfyui.timeout', 120));
        while (now()->lt($deadline)) {
            try {
                $history = Http::timeout(10)->get($base.'/history/'.$promptId);
                $outputs = $history->json($promptId.'.outputs', []);
                foreach ((array) $outputs as $node) {
                    foreach ((array) ($node['images'] ?? []) as $img) {
                        $file = Http::timeout(30)->get($base.'/view', [
                            'filename' => $img['filename'] ?? null,
                            'subfolder' => $img['subfolder'] ?? '',
                            'type' => $img['type'] ?? 'output',
                        ]);
                        if ($file->successful()) {
                            return $file->body();
                        }
                    }
                }
            } catch (\Throwable) {
            }
            sleep(3);
        }

        return null;
    }
}
