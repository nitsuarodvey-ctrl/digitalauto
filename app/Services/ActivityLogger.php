<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Request;
use App\Models\ActivityLog;

final class ActivityLogger
{
    public static function log(
        ?int $adminId,
        string $action,
        ?string $entityType = null,
        ?int $entityId = null,
        ?string $description = null
    ): void {
        $request = new Request();

        ActivityLog::create(
            $adminId,
            $action,
            $entityType,
            $entityId,
            $description,
            $request->ip(),
            $request->userAgent()
        );
    }
}
