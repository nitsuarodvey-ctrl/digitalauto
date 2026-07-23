<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Setting;

/**
 * Isletme adi, telefon, adres, renkler, sosyal medya ve isletme modu gibi
 * tum kurumsal ayarlar buradan okunur/yazilir. Kod icinde hardcode edilmez.
 */
final class SettingsService
{
    /** @var array<string, mixed>|null */
    private static ?array $cache = null;

    public static function get(string $key, mixed $default = null): mixed
    {
        self::loadIfNeeded();

        return self::$cache[$key] ?? $default;
    }

    public static function set(string $key, mixed $value, string $type = 'string', string $group = 'general'): void
    {
        Setting::upsert($key, $value === null ? null : (string) $value, $type, $group);

        self::loadIfNeeded();
        self::$cache[$key] = self::castValue((string) $value, $type);
    }

    /**
     * @return array<string, mixed>
     */
    public static function all(): array
    {
        self::loadIfNeeded();

        return self::$cache ?? [];
    }

    private static function loadIfNeeded(): void
    {
        if (self::$cache !== null) {
            return;
        }

        self::$cache = [];

        foreach (Setting::all() as $row) {
            self::$cache[$row['key_name']] = self::castValue($row['value'], $row['type']);
        }
    }

    private static function castValue(?string $value, string $type): mixed
    {
        return match ($type) {
            'bool' => $value === '1' || $value === 'true',
            'int' => (int) $value,
            'json' => json_decode((string) $value, true),
            default => $value,
        };
    }
}
