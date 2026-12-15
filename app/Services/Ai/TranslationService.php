<?php

namespace App\Services\Ai;

use App\Services\Integrations\ProviderRegistry;

class TranslationService
{
    public function __construct(protected ProviderRegistry $registry) {}

    /** ISO 639-1 codes didukung untuk terjemahan konten hotel. */
    public const SUPPORTED_LOCALES = ['id', 'en', 'ar', 'zh', 'ms', 'ja', 'ko', 'th', 'vi', 'fr', 'de', 'es', 'nl', 'ru', 'hi'];

    public function translate(int $propertyId, string $text, string $toLocale, ?string $fromLocale = null): array
    {
        // HH-FIX: validasi input sebelum memanggil provider (hemat token + jelas).
        if (trim($text) === '') {
            return ['ok' => false, 'error' => 'Teks kosong tidak bisa diterjemahkan.'];
        }
        $toLocale = strtolower(trim($toLocale));
        if (! in_array($toLocale, self::SUPPORTED_LOCALES, true)) {
            return ['ok' => false, 'error' => "Bahasa tujuan '{$toLocale}' tidak didukung."];
        }
        if ($fromLocale !== null) {
            $fromLocale = strtolower(trim($fromLocale));
            if (! in_array($fromLocale, self::SUPPORTED_LOCALES, true)) {
                return ['ok' => false, 'error' => "Bahasa sumber '{$fromLocale}' tidak didukung."];
            }
        }

        $adapter = $this->registry->forFeature($propertyId, 'ai_translate');
        if (! $adapter) {
            return ['ok' => false, 'error' => 'No AI provider configured for translation'];
        }

        $messages = [
            ['role' => 'system', 'content' => "You are a translator. Translate the user message to {$toLocale} (ISO 639-1 code). Output only the translation, no explanation."],
            ['role' => 'user', 'content' => $text],
        ];

        try {
            $r = $adapter->chat($messages, options: ['max_tokens' => 600, 'temperature' => 0.3]);

            return ['ok' => $r['ok'] ?? false, 'translation' => $r['content'] ?? null];
        } catch (\Throwable $e) {
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }
}
