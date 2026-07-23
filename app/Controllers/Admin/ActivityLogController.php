<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Request;
use App\Models\ActivityLog;

final class ActivityLogController extends Controller
{
    private const PER_PAGE = 30;

    public function index(): void
    {
        $request = new Request();
        $page = max(1, (int) $request->query('sayfa', 1));

        $total = ActivityLog::countAll();

        $this->render('admin/layouts/app', 'admin/activity-logs/index', [
            'pageTitle' => 'İşlem Kayıtları',
            'activeMenu' => 'activity_logs',
            'logs' => ActivityLog::paginate($page, self::PER_PAGE),
            'page' => $page,
            'totalPages' => (int) max(1, ceil($total / self::PER_PAGE)),
        ]);
    }
}
