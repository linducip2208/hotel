<?php

return [
    'meilisearch' => [
        'host' => env('MEILISEARCH_HOST', 'http://localhost:7700'),
        'key' => env('MEILISEARCH_KEY'),
    ],
    'comfyui' => [
        'base_url' => env('COMFYUI_BASE_URL', 'http://127.0.0.1:8188'),
        'timeout' => (int) env('COMFYUI_TIMEOUT', 120),
        'workflow' => env('COMFYUI_WORKFLOW', 'hotel_room_restlyle_v1'),
    ],
];
