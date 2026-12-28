<?php

return [
    'enabled' => filter_var(env('ZOHO_CPAAS_ENABLED', false), FILTER_VALIDATE_BOOLEAN),
    'api_url' => env('ZOHO_CPAAS_API_URL', ''),
    'api_token' => env('ZOHO_CPAAS_API_TOKEN', ''),
    'from_email' => env('ZOHO_CPAAS_FROM_EMAIL', 'notifications@techgoogly.com'),
    'from_name' => env('ZOHO_CPAAS_FROM_NAME', 'Tech Googly Notifications'),
    'reply_to' => env('ZOHO_CPAAS_REPLY_TO', 'info@techgoogly.com'),
    'admin_alert_email' => env('ZOHO_CPAAS_ADMIN_ALERT_EMAIL', 'info@techgoogly.com'),
    'webhook_key' => env('ZOHO_CPAAS_WEBHOOK_KEY', ''),
    'timeout' => (int) env('ZOHO_CPAAS_TIMEOUT', 30),
];
