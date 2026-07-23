<?php

declare(strict_types=1);

namespace App\Middleware;

/**
 * Panel rotalarini oturum acilmis admin ile sinirlar.
 * handle() false dondurdugunde Router islemi durdurur (yonlendirme zaten yapilmis olur).
 */
final class AuthMiddleware
{
    public function handle(): bool
    {
        if (empty($_SESSION['admin_id'])) {
            header('Location: ' . base_url('/admin/giris'));

            return false;
        }

        return true;
    }
}
