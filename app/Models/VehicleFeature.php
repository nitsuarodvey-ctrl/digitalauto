<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class VehicleFeature
{
    /** @return array<int, array<string, mixed>> */
    public static function all(bool $onlyActive = false): array
    {
        $sql = 'SELECT * FROM vehicle_features';
        if ($onlyActive) {
            $sql .= ' WHERE is_active = 1';
        }
        $sql .= ' ORDER BY sort_order ASC, name ASC';

        return Database::connection()->query($sql)->fetchAll();
    }

    public static function create(string $name, string $slug, int $sortOrder = 0): int
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO vehicle_features (name, slug, sort_order) VALUES (:name, :slug, :sort_order)'
        );
        $stmt->execute(['name' => $name, 'slug' => $slug, 'sort_order' => $sortOrder]);

        return (int) Database::connection()->lastInsertId();
    }

    public static function update(int $id, string $name, int $sortOrder, bool $isActive): void
    {
        $stmt = Database::connection()->prepare(
            'UPDATE vehicle_features SET name = :name, sort_order = :sort_order, is_active = :is_active WHERE id = :id'
        );
        $stmt->execute([
            'name' => $name,
            'sort_order' => $sortOrder,
            'is_active' => $isActive ? 1 : 0,
            'id' => $id,
        ]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connection()->prepare('DELETE FROM vehicle_features WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public static function slugExists(string $slug): bool
    {
        $stmt = Database::connection()->prepare('SELECT COUNT(*) FROM vehicle_features WHERE slug = :slug');
        $stmt->execute(['slug' => $slug]);

        return ((int) $stmt->fetchColumn()) > 0;
    }

    /** @return array<int, int> Aracin sahip oldugu ozellik id'leri */
    public static function idsForVehicle(int $vehicleId): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT feature_id FROM vehicle_feature_values WHERE vehicle_id = :vehicle_id'
        );
        $stmt->execute(['vehicle_id' => $vehicleId]);

        return array_map('intval', $stmt->fetchAll(\PDO::FETCH_COLUMN));
    }

    /** @return array<int, array<string, mixed>> Aracin sahip oldugu ozelliklerin tam bilgisi */
    public static function forVehicle(int $vehicleId): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT vf.* FROM vehicle_features vf
             INNER JOIN vehicle_feature_values vfv ON vfv.feature_id = vf.id
             WHERE vfv.vehicle_id = :vehicle_id AND vf.is_active = 1
             ORDER BY vf.sort_order ASC, vf.name ASC'
        );
        $stmt->execute(['vehicle_id' => $vehicleId]);

        return $stmt->fetchAll();
    }

    /** @param array<int, int> $featureIds */
    public static function syncForVehicle(int $vehicleId, array $featureIds): void
    {
        $pdo = Database::connection();

        $delete = $pdo->prepare('DELETE FROM vehicle_feature_values WHERE vehicle_id = :vehicle_id');
        $delete->execute(['vehicle_id' => $vehicleId]);

        if ($featureIds === []) {
            return;
        }

        $insert = $pdo->prepare(
            'INSERT INTO vehicle_feature_values (vehicle_id, feature_id) VALUES (:vehicle_id, :feature_id)'
        );

        foreach (array_unique($featureIds) as $featureId) {
            $insert->execute(['vehicle_id' => $vehicleId, 'feature_id' => (int) $featureId]);
        }
    }
}
