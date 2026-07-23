<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Helpers\Flash;

/**
 * Kullanici yonetimi gibi hassas islemleri yalnizca 'owner' rolundeki
 * yoneticilerle sinirlar. AuthMiddleware'den SONRA calistirilmalidir.
 */
final class OwnerMiddleware
{
    public function handle(): bool
    {
        if (($_SESSION['admin_role'] ?? null) !== 'owner') {
            Flash::error('Bu işlem için yetkiniz yok.');
            header('Location: ' . base_url('/admin/panel'));

            return false;
        }

        return true;
    }
}
