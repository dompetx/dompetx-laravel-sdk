<?php

return [
    'api_key' => env('DOMPETX_API_KEY'),
    'base_url' => env('DOMPETX_BASE_URL', 'https://api.dompetx.com/v1'),
    'timeout' => (int) env('DOMPETX_TIMEOUT', 30),
];

