<?php

return [
    'merchant_id' => env('GOLOMT_MERCHANT_ID'),
    'terminal_id' => env('GOLOMT_TERMINAL_ID'),
    'pos_terminal_id' => env('GOLOMT_POS_TERMINAL_ID'),
    'secret_key' => env('GOLOMT_SECRET_KEY'),
    'token' => env('GOLOMT_TOKEN'),
    'base_url' => env('GOLOMT_BASE_URL', 'https://ecommerce.golomtbank.com'),
    'callback_url' => env('GOLOMT_CALLBACK_URL'),
    'return_url' => env('GOLOMT_RETURN_URL'),
    'timeout' => env('GOLOMT_TIMEOUT', 30),
    'verify_ssl' => env('GOLOMT_VERIFY_SSL', true),
    'debug' => env('GOLOMT_DEBUG', false),
    'checksum_method' => env('GOLOMT_CHECKSUM_METHOD', 'hmac_sha256'),
    'default_lang' => env('GOLOMT_DEFAULT_LANG', 'en'),
    'default_method' => env('GOLOMT_DEFAULT_METHOD', 'payment'),
];