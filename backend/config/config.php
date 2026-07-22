<?php
// Central config loader. Reads backend/config/.env when present.

$envPath = __DIR__ . '/.env';
$env = [];
if (file_exists($envPath)) {
    $env = parse_ini_file($envPath, false, INI_SCANNER_TYPED) ?: [];
}

if (!function_exists('env_value')) {
    function env_value($key, $default = null) {
        global $env;
        if (array_key_exists($key, $env)) {
            return $env[$key];
        }
        return $default;
    }
}

return [
    'db' => [
        'host' => env_value('DB_HOST', 'localhost'),
        'name' => env_value('DB_NAME', 'gharride_db'),
        'user' => env_value('DB_USER', 'root'),
        'pass' => env_value('DB_PASS', ''),
        'charset' => env_value('DB_CHARSET', 'utf8mb4'),
    ],
    'app' => [
        'base_url' => env_value('APP_BASE_URL', 'http://localhost/GharRide'),
        'session_name' => env_value('SESSION_NAME', 'ghr_session'),
        'session_ttl' => (int) env_value('SESSION_TTL', 1800),
    ],
    'smtp' => [
        'host' => env_value('SMTP_HOST', ''),
        'port' => (int) env_value('SMTP_PORT', 587),
        'user' => env_value('SMTP_USER', ''),
        'pass' => env_value('SMTP_PASS', ''),
        'secure' => env_value('SMTP_SECURE', 'tls'),
        'from_email' => env_value('SMTP_FROM_EMAIL', 'no-reply@gharride.com'),
        'from_name' => env_value('SMTP_FROM_NAME', 'GharRide'),
    ],
    'razorpay' => [
        'key_id' => env_value('RAZORPAY_KEY_ID', ''),
        'key_secret' => env_value('RAZORPAY_KEY_SECRET', ''),
        'webhook_secret' => env_value('RAZORPAY_WEBHOOK_SECRET', ''),
        'currency' => env_value('RAZORPAY_CURRENCY', 'INR'),
    ],
];
