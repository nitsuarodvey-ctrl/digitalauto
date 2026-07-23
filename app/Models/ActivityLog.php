<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class ActivityLog
{
    public static function create(
        ?int $adminId,
        string $action,
        ?string $entityType,
        ?int $entityId,
        ?string $description,
        string $ipAddress,
        string $userAgent
    ): void {
        $stmt = Database::connection()->prepare(
            'INSERT INTO activity_logs (admin_id, action, entity_type, entity_id, description, ip_address, user_agent)
             VALUES (:admin_id, :action, :entity_type, :entity_id, :description, :ip_address, :user_agent)'
        );

        $stmt->execute([
            'admin_id' => $adminId,
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'description' => $description,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
        ]);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function recent(int $limit = 10): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT al.*, a.name AS admin_name
             FROM activity_logs al
             LEFT JOIN admins a ON a.id = al.admin_id
             ORDER BY al.created_at DESC
             LIMIT :limit'
        );
        $stmt->bindValue('limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /** @return array<int, array<string, mixed>> */
    public static function paginate(int $page, int $perPage): array
    {
        $offset = max(0, ($page - 1) * $perPage);

        $stmt = Database::connection()->prepare(
            'SELECT al.*, a.name AS admin_name
             FROM activity_logs al
             LEFT JOIN admins a ON a.id = al.admin_id
             ORDER BY al.created_at DESC
             LIMIT :limit OFFSET :offset'
        );
        $stmt->bindValue('limit', $perPage, \PDO::PARAM_INT);
        $stmt->bindValue('offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public static function countAll(): int
    {
        return (int) Database::connection()->query('SELECT COUNT(*) FROM activity_logs')->fetchColumn();
    }
}
