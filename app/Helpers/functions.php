<?php

declare(strict_types=1);

use App\Services\SettingsService;

/**
 * HTML ciktilarinda XSS korumasi icin merkezi escape fonksiyonu.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function base_url(string $path = ''): string
{
    $base = rtrim(APP_URL, '/');
    $path = '/' . ltrim($path, '/');

    return $base . $path;
}

function asset(string $path): string
{
    return base_url('/assets/' . ltrim($path, '/'));
}

/**
 * Panelden yonetilen isletme ayarlarina kisayol.
 */
function setting(string $key, mixed $default = null): mixed
{
    return SettingsService::get($key, $default);
}

function old_input(string $key, string $default = ''): string
{
    return e($_SESSION['_old_input'][$key] ?? $default);
}
