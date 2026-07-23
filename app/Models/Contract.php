<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Contract
{
    public const TYPES = [
        'rental_agreement' => 'Araç Kiralama Sözleşmesi',
        'delivery_report' => 'Teslim Tutanağı',
        'damage_report' => 'Hasar Tespit Formu',
        'long_term_agreement' => 'Uzun Dönem Kiralama Sözleşmesi',
        'corporate_agreement' => 'Kurumsal Kiralama Sözleşmesi',
        'kvkk_notice' => 'KVKK Metni',
        'explicit_consent' => 'Açık Rıza Metni',
        'cancellation_policy' => 'İptal ve İade Koşulları',
        'other' => 'Diğer',
    ];

    /** @return array<int, array<string, mixed>> */
    public static function all(): array
    {
        return Database::connection()
            ->query('SELECT * FROM contracts ORDER BY created_at DESC')
            ->fetchAll();
    }

    /** @return array<int, array<string, mixed>> */
    public static function publicActive(): array
    {
        return Database::connection()
            ->query("SELECT * FROM contracts WHERE is_public = 1 AND is_active = 1 ORDER BY title ASC")
            ->fetchAll();
    }

    /** @return array<string, mixed>|null */
    public static function findById(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM contracts WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }

    /** @param array<string, mixed> $data */
    public static function create(array $data): int
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO contracts (title, type, description, version, file_path, is_public, is_active, admin_note)
             VALUES (:title, :type, :description, :version, :file_path, :is_public, :is_active, :admin_note)'
        );
        $stmt->execute($data);

        return (int) Database::connection()->lastInsertId();
    }

    /** @param array<string, mixed> $data */
    public static function update(int $id, array $data): void
    {
        $stmt = Database::connection()->prepare(
            'UPDATE contracts SET title = :title, type = :type, description = :description,
             version = :version, is_public = :is_public, is_active = :is_active, admin_note = :admin_note
             WHERE id = :id'
        );
        $stmt->execute($data + ['id' => $id]);
    }

    public static function updateFilePath(int $id, string $filePath): void
    {
        $stmt = Database::connection()->prepare('UPDATE contracts SET file_path = :file_path WHERE id = :id');
        $stmt->execute(['file_path' => $filePath, 'id' => $id]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connection()->prepare('DELETE FROM contracts WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}
