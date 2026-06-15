<?php

declare(strict_types=1);

return [
    'api_token' => env('CLOUDFLARE_API_TOKEN'),

    'base_url' => env('CLOUDFLARE_API_BASE_URL', 'https://api.cloudflare.com/client/v4'),

    'timeout' => env('CLOUDFLARE_API_TIMEOUT', 10),

    'retry_times' => env('CLOUDFLARE_API_RETRY_TIMES', 3),

    'retry_sleep' => env('CLOUDFLARE_API_RETRY_SLEEP', 100),
];
