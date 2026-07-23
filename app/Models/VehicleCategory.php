<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class VehicleCategory
{
    /** @return array<int, array<string, mixed>> */
    public static function all(bool $onlyActive = false): array
    {
        $sql = 'SELECT * FROM vehicle_categories';
        if ($onlyActive) {
            $sql .= ' WHERE is_active = 1';
        }
        $sql .= ' ORDER BY sort_order ASC, name ASC';

        return Database::connection()->query($sql)->fetchAll();
    }

    /** @return array<string, mixed>|null */
    public static function findById(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM vehicle_categories WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }

    /** @return array<string, mixed>|null */
    public static function findBySlug(string $slug): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM vehicle_categories WHERE slug = :slug LIMIT 1');
        $stmt->execute(['slug' => $slug]);
        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }

    public static function slugExists(string $slug, ?int $excludeId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM vehicle_categories WHERE slug = :slug';
        $params = ['slug' => $slug];

        if ($excludeId !== null) {
            $sql .= ' AND id != :id';
            $params['id'] = $excludeId;
        }

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);

        return ((int) $stmt->fetchColumn()) > 0;
    }

    public static function create(string $name, string $slug, int $sortOrder, bool $isActive): int
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO vehicle_categories (name, slug, sort_order, is_active) VALUES (:name, :slug, :sort_order, :is_active)'
        );
        $stmt->execute([
            'name' => $name,
            'slug' => $slug,
            'sort_order' => $sortOrder,
            'is_active' => $isActive ? 1 : 0,
        ]);

        return (int) Database::connection()->lastInsertId();
    }

    public static function update(int $id, string $name, string $slug, int $sortOrder, bool $isActive): void
    {
        $stmt = Database::connection()->prepare(
            'UPDATE vehicle_categories SET name = :name, slug = :slug, sort_order = :sort_order, is_active = :is_active WHERE id = :id'
        );
        $stmt->execute([
            'name' => $name,
            'slug' => $slug,
            'sort_order' => $sortOrder,
            'is_active' => $isActive ? 1 : 0,
            'id' => $id,
        ]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connection()->prepare('DELETE FROM vehicle_categories WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public static function vehicleCount(int $id): int
    {
        $stmt = Database::connection()->prepare(
            'SELECT COUNT(*) FROM vehicles WHERE category_id = :id AND deleted_at IS NULL'
        );
        $stmt->execute(['id' => $id]);

        return (int) $stmt->fetchColumn();
    }
}
