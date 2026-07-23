<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

final class Admin
{
    /**
     * @return array<string, mixed>|null
     */
    public static function findActiveByEmail(string $email): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT * FROM admins WHERE email = :email AND is_active = 1 AND deleted_at IS NULL LIMIT 1'
        );
        $stmt->execute(['email' => $email]);

        $admin = $stmt->fetch();

        return $admin === false ? null : $admin;
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function findById(int $id): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT * FROM admins WHERE id = :id AND deleted_at IS NULL LIMIT 1'
        );
        $stmt->execute(['id' => $id]);

        $admin = $stmt->fetch();

        return $admin === false ? null : $admin;
    }

    public static function create(string $name, string $email, string $passwordHash, string $role = 'admin'): int
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO admins (name, email, password_hash, role) VALUES (:name, :email, :password_hash, :role)'
        );
        $stmt->execute([
            'name' => $name,
            'email' => $email,
            'password_hash' => $passwordHash,
            'role' => $role,
        ]);

        return (int) Database::connection()->lastInsertId();
    }

    public static function touchLastLogin(int $id): void
    {
        $stmt = Database::connection()->prepare(
            'UPDATE admins SET last_login_at = NOW() WHERE id = :id'
        );
        $stmt->execute(['id' => $id]);
    }

    /** @return array<int, array<string, mixed>> */
    public static function all(): array
    {
        return Database::connection()
            ->query('SELECT * FROM admins WHERE deleted_at IS NULL ORDER BY created_at ASC')
            ->fetchAll();
    }

    public static function emailExists(string $email): bool
    {
        $stmt = Database::connection()->prepare(
            'SELECT COUNT(*) FROM admins WHERE email = :email AND deleted_at IS NULL'
        );
        $stmt->execute(['email' => $email]);

        return ((int) $stmt->fetchColumn()) > 0;
    }

    public static function updateRoleAndStatus(int $id, string $role, bool $isActive): void
    {
        $stmt = Database::connection()->prepare(
            'UPDATE admins SET role = :role, is_active = :is_active WHERE id = :id'
        );
        $stmt->execute(['role' => $role, 'is_active' => $isActive ? 1 : 0, 'id' => $id]);
    }

    public static function updatePassword(int $id, string $passwordHash): void
    {
        $stmt = Database::connection()->prepare('UPDATE admins SET password_hash = :hash WHERE id = :id');
        $stmt->execute(['hash' => $passwordHash, 'id' => $id]);
    }

    public static function softDelete(int $id): void
    {
        $stmt = Database::connection()->prepare('UPDATE admins SET deleted_at = NOW() WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public static function countOwners(): int
    {
        return (int) Database::connection()
            ->query("SELECT COUNT(*) FROM admins WHERE role = 'owner' AND is_active = 1 AND deleted_at IS NULL")
            ->fetchColumn();
    }
}
