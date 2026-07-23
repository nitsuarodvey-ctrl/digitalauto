<?php

declare(strict_types=1);

require_once __DIR__ . '/env.php';

define('BASE_PATH', dirname(__DIR__));

load_env(BASE_PATH . '/.env');

define('APP_NAME', env('APP_NAME', 'DigitalAuto'));
define('APP_ENV', env('APP_ENV', 'production'));
define('APP_DEBUG', env('APP_DEBUG', false) === true);
define('APP_URL', rtrim((string) env('APP_URL', ''), '/'));
define('APP_TIMEZONE', env('APP_TIMEZONE', 'Europe/Istanbul'));

date_default_timezone_set(APP_TIMEZONE);

if (APP_DEBUG) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(E_ALL);
}

ini_set('log_errors', '1');
ini_set('error_log', BASE_PATH . '/storage/logs/php-error.log');

return [
    'name' => APP_NAME,
    'env' => APP_ENV,
    'debug' => APP_DEBUG,
    'url' => APP_URL,
    'timezone' => APP_TIMEZONE,
    'business_mode' => env('BUSINESS_MODE', 'rental'),
    'session' => [
        'name' => env('SESSION_NAME', 'digitalauto_session'),
        'lifetime' => (int) env('SESSION_LIFETIME', 7200),
    ],
];
