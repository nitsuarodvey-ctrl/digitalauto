<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

final class LoginAttempt
{
    public static function record(string $identifier, string $ipAddress, bool $success): void
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO login_attempts (identifier, ip_address, success) VALUES (:identifier, :ip_address, :success)'
        );
        $stmt->execute([
            'identifier' => $identifier,
            'ip_address' => $ipAddress,
            'success' => $success ? 1 : 0,
        ]);
    }

    public static function recentFailureCount(string $identifier, string $ipAddress, int $withinMinutes): int
    {
        $stmt = Database::connection()->prepare(
            'SELECT COUNT(*) FROM login_attempts
             WHERE (identifier = :identifier OR ip_address = :ip_address)
               AND success = 0
               AND created_at >= (NOW() - INTERVAL :minutes MINUTE)'
        );
        $stmt->bindValue('identifier', $identifier);
        $stmt->bindValue('ip_address', $ipAddress);
        $stmt->bindValue('minutes', $withinMinutes, PDO::PARAM_INT);
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }
}
