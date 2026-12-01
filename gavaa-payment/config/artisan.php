<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Artisan Runner Token
    |--------------------------------------------------------------------------
    |
    | Shared secret required by the /artisan/run route. Leave it empty to
    | disable the route completely. Generate one with:
    |
    |   php artisan tinker --execute="echo bin2hex(random_bytes(32));"
    |
    */

    'run_token' => env('ARTISAN_RUN_TOKEN', ''),

    /*
    |--------------------------------------------------------------------------
    | Artisan Runner Rate Limit
    |--------------------------------------------------------------------------
    |
    | Maximum number of calls allowed per minute, applied on top of the
    | token check so a leaked token cannot be abused.
    |
    */

    'rate_limit' => (int) env('ARTISAN_RUN_RATE_LIMIT', 10),

];
