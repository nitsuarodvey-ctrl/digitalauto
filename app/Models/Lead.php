<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

final class Lead
{
    public const STATUSES = [
        'new' => 'Yeni Talep',
        'contacted' => 'İletişime Geçildi',
        'quoted' => 'Fiyat Verildi',
        'reserved' => 'Rezerve Edildi',
        'completed' => 'Kiralama Tamamlandı',
        'cancelled' => 'İptal Edildi',
        'unreachable' => 'Ulaşılamadı',
    ];

    /**
     * @param array<string, mixed> $data
     */
    public static function create(array $data): int
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO leads (
                vehicle_id, pickup_date, pickup_time, return_date, return_time,
                pickup_location, return_location, full_name, phone, email, note,
                kvkk_consent, source, ip_address, user_agent
            ) VALUES (
                :vehicle_id, :pickup_date, :pickup_time, :return_date, :return_time,
                :pickup_location, :return_location, :full_name, :phone, :email, :note,
                :kvkk_consent, :source, :ip_address, :user_agent
            )'
        );

        $stmt->execute([
            'vehicle_id' => $data['vehicle_id'],
            'pickup_date' => $data['pickup_date'],
            'pickup_time' => $data['pickup_time'],
            'return_date' => $data['return_date'],
            'return_time' => $data['return_time'],
            'pickup_location' => $data['pickup_location'],
            'return_location' => $data['return_location'],
            'full_name' => $data['full_name'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'note' => $data['note'],
            'kvkk_consent' => $data['kvkk_consent'] ? 1 : 0,
            'source' => $data['source'],
            'ip_address' => $data['ip_address'],
            'user_agent' => $data['user_agent'],
        ]);

        return (int) Database::connection()->lastInsertId();
    }

    public static function assignLeadNumber(int $id, string $prefix): string
    {
        $leadNumber = $prefix . str_pad((string) $id, 6, '0', STR_PAD_LEFT);

        $stmt = Database::connection()->prepare('UPDATE leads SET lead_number = :lead_number WHERE id = :id');
        $stmt->execute(['lead_number' => $leadNumber, 'id' => $id]);

        return $leadNumber;
    }

    /** @return array<string, mixed>|null */
    public static function findById(int $id): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT l.*, v.title AS vehicle_title FROM leads l
             LEFT JOIN vehicles v ON v.id = l.vehicle_id
             WHERE l.id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }

    public static function countRecentByIp(string $ipAddress, int $withinMinutes): int
    {
        $stmt = Database::connection()->prepare(
            'SELECT COUNT(*) FROM leads WHERE ip_address = :ip AND created_at >= (NOW() - INTERVAL :minutes MINUTE)'
        );
        $stmt->bindValue('ip', $ipAddress);
        $stmt->bindValue('minutes', $withinMinutes, PDO::PARAM_INT);
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    /**
     * @param array{search?: string, status?: string} $filters
     * @return array<int, array<string, mixed>>
     */
    public static function paginateForAdmin(array $filters, int $page, int $perPage): array
    {
        [$where, $params] = self::buildWhere($filters);
        $offset = max(0, ($page - 1) * $perPage);

        $sql = "SELECT l.*, v.title AS vehicle_title FROM leads l
                LEFT JOIN vehicles v ON v.id = l.vehicle_id
                WHERE {$where}
                ORDER BY l.created_at DESC
                LIMIT :limit OFFSET :offset";

        $stmt = Database::connection()->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue('limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue('offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /** @param array{search?: string, status?: string} $filters */
    public static function countForAdmin(array $filters): int
    {
        [$where, $params] = self::buildWhere($filters);

        $stmt = Database::connection()->prepare("SELECT COUNT(*) FROM leads l WHERE {$where}");
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    /** @param array{search?: string, status?: string} $filters */
    private static function buildWhere(array $filters): array
    {
        $conditions = ['1=1'];
        $params = [];

        if (!empty($filters['search'])) {
            $conditions[] = '(l.full_name LIKE :search OR l.phone LIKE :search OR l.lead_number LIKE :search)';
            $params['search'] = '%' . $filters['search'] . '%';
        }

        if (!empty($filters['status'])) {
            $conditions[] = 'l.status = :status';
            $params['status'] = $filters['status'];
        }

        return [implode(' AND ', $conditions), $params];
    }

    public static function updateStatus(int $id, string $status): void
    {
        $stmt = Database::connection()->prepare('UPDATE leads SET status = :status WHERE id = :id');
        $stmt->execute(['status' => $status, 'id' => $id]);
    }

    public static function updateAdminNotes(int $id, string $notes): void
    {
        $stmt = Database::connection()->prepare('UPDATE leads SET admin_notes = :notes WHERE id = :id');
        $stmt->execute(['notes' => $notes, 'id' => $id]);
    }

    public static function anonymize(int $id): void
    {
        $stmt = Database::connection()->prepare(
            "UPDATE leads SET full_name = 'Anonimleştirildi', phone = '000000000', email = NULL,
             note = NULL, admin_notes = NULL, ip_address = NULL, user_agent = NULL, anonymized_at = NOW()
             WHERE id = :id"
        );
        $stmt->execute(['id' => $id]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connection()->prepare('DELETE FROM leads WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    // ---- Kontrol paneli istatistikleri ----

    public static function countByStatus(string $status): int
    {
        $stmt = Database::connection()->prepare('SELECT COUNT(*) FROM leads WHERE status = :status');
        $stmt->execute(['status' => $status]);

        return (int) $stmt->fetchColumn();
    }

    public static function countTotal(): int
    {
        return (int) Database::connection()->query('SELECT COUNT(*) FROM leads')->fetchColumn();
    }

    public static function countSince(int $days): int
    {
        $stmt = Database::connection()->prepare(
            'SELECT COUNT(*) FROM leads WHERE created_at >= (NOW() - INTERVAL :days DAY)'
        );
        $stmt->bindValue('days', $days, PDO::PARAM_INT);
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    /** @return array<int, array<string, mixed>> */
    public static function recent(int $limit = 10): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT l.*, v.title AS vehicle_title FROM leads l
             LEFT JOIN vehicles v ON v.id = l.vehicle_id
             ORDER BY l.created_at DESC LIMIT :limit'
        );
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /** @return array<int, array<string, mixed>> */
    public static function topRequestedVehicles(int $limit = 5): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT v.id, v.title, COUNT(l.id) AS lead_count
             FROM leads l
             INNER JOIN vehicles v ON v.id = l.vehicle_id
             GROUP BY v.id, v.title
             ORDER BY lead_count DESC
             LIMIT :limit'
        );
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /** @return array<int, array<string, mixed>> */
    public static function countBySource(): array
    {
        $stmt = Database::connection()->query(
            'SELECT source, COUNT(*) AS total FROM leads GROUP BY source ORDER BY total DESC'
        );

        return $stmt->fetchAll();
    }
}
