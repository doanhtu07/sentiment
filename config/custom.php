<?php

return [
    'services' => [
        'gemini' => [
            'api_key' => env('GEMINI_API_KEY'),
            'cooldown_seconds' => env('GEMINI_COOLDOWN_SECONDS'),
        ],
        'reddit' => [
            'api_key' => env('REDDIT_API_KEY'),
            'cooldown_seconds' => env('REDDIT_COOLDOWN_SECONDS'),
        ],
        'x' => [
            'api_key' => env('X_API_KEY'),
            'cooldown_seconds' => env('X_COOLDOWN_SECONDS'),
        ],
    ],
];