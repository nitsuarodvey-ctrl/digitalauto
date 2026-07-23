<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Setting
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public static function all(): array
    {
        return Database::connection()->query('SELECT key_name, value, type, group_name FROM settings')->fetchAll();
    }

    public static function upsert(string $key, ?string $value, string $type = 'string', string $group = 'general'): void
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO settings (key_name, value, type, group_name)
             VALUES (:key_name, :value, :type, :group_name)
             ON DUPLICATE KEY UPDATE value = VALUES(value), type = VALUES(type), group_name = VALUES(group_name)'
        );

        $stmt->execute([
            'key_name' => $key,
            'value' => $value,
            'type' => $type,
            'group_name' => $group,
        ]);
    }
}
