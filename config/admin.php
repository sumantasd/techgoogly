<?php

$rawPath = ltrim((string) env('ADMIN_LOGIN_PATH', ''), '/');
$pattern = '/^adm-[a-f0-9]{32}$/';

return [
    /*
    |--------------------------------------------------------------------------
    | Secret Admin Login Path
    |--------------------------------------------------------------------------
    |
    | Loaded from ADMIN_LOGIN_PATH in .env. Must match `adm-{32 hex chars}`.
    | Generated via `php artisan admin:login-path`. Never hardcode a secret
    | fallback in source control.
    |
    */
    'login_path' => preg_match($pattern, $rawPath) ? $rawPath : null,

    'login_path_pattern' => $pattern,
];
