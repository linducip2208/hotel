<?php

namespace App\Jobs;

use App\Services\Media\ComfyUIImageService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class RenderRoomImageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 2;

    public int $timeout = 300;

    public int $backoff = 60;

    public function __construct(
        public int $roomId,
        public string $prompt,
        public array $options = []
    ) {}

    public function handle(ComfyUIImageService $svc): void
    {
        $result = $svc->render($this->prompt, array_merge($this->options, ['room_id' => $this->roomId]));

        Log::info('RenderRoomImageJob finished', [
            'room_id' => $this->roomId,
            'ok' => $result['ok'] ?? false,
            'path' => $result['path'] ?? null,
            'error' => $result['error'] ?? null,
        ]);

        if (! ($result['ok'] ?? false)) {
            $this->fail(new \RuntimeException($result['error'] ?? 'Render failed'));
        }
    }
}
