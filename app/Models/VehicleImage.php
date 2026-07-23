<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class VehicleImage
{
    /** @return array<int, array<string, mixed>> */
    public static function forVehicle(int $vehicleId): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT * FROM vehicle_images WHERE vehicle_id = :vehicle_id ORDER BY sort_order ASC, id ASC'
        );
        $stmt->execute(['vehicle_id' => $vehicleId]);

        return $stmt->fetchAll();
    }

    /** @return array<string, mixed>|null */
    public static function coverForVehicle(int $vehicleId): ?array
    {
        $stmt = Database::connection()->prepare(
            "SELECT * FROM vehicle_images
             WHERE vehicle_id = :vehicle_id AND type = 'photo'
             ORDER BY is_cover DESC, sort_order ASC, id ASC
             LIMIT 1"
        );
        $stmt->execute(['vehicle_id' => $vehicleId]);
        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }

    /** @return array<string, mixed>|null */
    public static function findById(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM vehicle_images WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }

    public static function create(
        int $vehicleId,
        string $type,
        ?string $filePath,
        ?string $videoUrl,
        ?string $videoSource,
        ?string $altText,
        int $sortOrder
    ): int {
        $stmt = Database::connection()->prepare(
            'INSERT INTO vehicle_images (vehicle_id, type, file_path, video_url, video_source, alt_text, sort_order)
             VALUES (:vehicle_id, :type, :file_path, :video_url, :video_source, :alt_text, :sort_order)'
        );
        $stmt->execute([
            'vehicle_id' => $vehicleId,
            'type' => $type,
            'file_path' => $filePath,
            'video_url' => $videoUrl,
            'video_source' => $videoSource,
            'alt_text' => $altText,
            'sort_order' => $sortOrder,
        ]);

        return (int) Database::connection()->lastInsertId();
    }

    public static function updateAlt(int $id, string $altText): void
    {
        $stmt = Database::connection()->prepare('UPDATE vehicle_images SET alt_text = :alt WHERE id = :id');
        $stmt->execute(['alt' => $altText, 'id' => $id]);
    }

    public static function setCover(int $vehicleId, int $imageId): void
    {
        $pdo = Database::connection();
        $pdo->prepare('UPDATE vehicle_images SET is_cover = 0 WHERE vehicle_id = :vehicle_id')
            ->execute(['vehicle_id' => $vehicleId]);
        $pdo->prepare('UPDATE vehicle_images SET is_cover = 1 WHERE id = :id AND vehicle_id = :vehicle_id')
            ->execute(['id' => $imageId, 'vehicle_id' => $vehicleId]);
    }

    /** @param array<int, int> $orderedIds */
    public static function reorder(int $vehicleId, array $orderedIds): void
    {
        $stmt = Database::connection()->prepare(
            'UPDATE vehicle_images SET sort_order = :sort_order WHERE id = :id AND vehicle_id = :vehicle_id'
        );

        foreach ($orderedIds as $position => $imageId) {
            $stmt->execute(['sort_order' => $position, 'id' => (int) $imageId, 'vehicle_id' => $vehicleId]);
        }
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connection()->prepare('DELETE FROM vehicle_images WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public static function maxSortOrder(int $vehicleId): int
    {
        $stmt = Database::connection()->prepare(
            'SELECT COALESCE(MAX(sort_order), -1) FROM vehicle_images WHERE vehicle_id = :vehicle_id'
        );
        $stmt->execute(['vehicle_id' => $vehicleId]);

        return (int) $stmt->fetchColumn();
    }
}
