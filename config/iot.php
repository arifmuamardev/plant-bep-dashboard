<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Sensor Timestamp Timezones
    |--------------------------------------------------------------------------
    |
    | The ESP32 sketch currently sends logged_at as a local timestamp without a
    | timezone suffix. Keep the source timezone aligned with the device firmware,
    | then display it in the timezone used by the dashboard.
    |
    */

    'source_timezone' => env('IOT_SOURCE_TIMEZONE', 'Asia/Jakarta'),

    'display_timezone' => env('IOT_DISPLAY_TIMEZONE', env('APP_TIMEZONE', 'Asia/Tokyo')),

    'protocol_path' => env('BEP_PROTOCOL_PATH', storage_path('app/private/protocols')),
];

