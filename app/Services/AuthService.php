<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Admin;
use App\Models\LoginAttempt;

/**
 * Panel giris/cikis is kurallari: kimlik dogrulama, kaba kuvvet kilidi,
 * session sabitleme (fixation) korumasi ve denetim kaydi.
 */
final class AuthService
{
    private const MAX_ATTEMPTS = 5;
    private const LOCKOUT_WINDOW_MINUTES = 15;

    /**
     * @return array{success: bool, message: string}
     */
    public static function attempt(string $email, string $password, string $ipAddress): array
    {
        $email = mb_strtolower(trim($email));

        $recentFailures = LoginAttempt::recentFailureCount($email, $ipAddress, self::LOCKOUT_WINDOW_MINUTES);
        if ($recentFailures >= self::MAX_ATTEMPTS) {
            return [
                'success' => false,
                'message' => 'Cok fazla basarisiz giris denemesi yapildi. Lutfen ' . self::LOCKOUT_WINDOW_MINUTES . ' dakika sonra tekrar deneyin.',
            ];
        }

        $admin = Admin::findActiveByEmail($email);

        if ($admin === null || !password_verify($password, $admin['password_hash'])) {
            LoginAttempt::record($email, $ipAddress, false);

            ActivityLogger::log(null, 'login_failed', 'admin', null, "Basarisiz giris denemesi: {$email}");

            return [
                'success' => false,
                'message' => 'E-posta veya sifre hatali.',
            ];
        }

        LoginAttempt::record($email, $ipAddress, true);
        Admin::touchLastLogin((int) $admin['id']);

        self::establishSession($admin);

        ActivityLogger::log((int) $admin['id'], 'login_success', 'admin', (int) $admin['id'], 'Panel girisi yapildi');

        return ['success' => true, 'message' => 'Giris basarili.'];
    }

    /**
     * Session fixation saldirilarina karsi giris sonrasi session ID yenilenir.
     *
     * @param array<string, mixed> $admin
     */
    private static function establishSession(array $admin): void
    {
        session_regenerate_id(true);

        $_SESSION['admin_id'] = (int) $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];
        $_SESSION['admin_role'] = $admin['role'];
    }

    public static function logout(): void
    {
        $adminId = $_SESSION['admin_id'] ?? null;

        if ($adminId !== null) {
            ActivityLogger::log((int) $adminId, 'logout', 'admin', (int) $adminId, 'Panelden cikis yapildi');
        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }

        session_destroy();
    }
}
