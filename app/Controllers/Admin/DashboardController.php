<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\ActivityLog;
use App\Models\Lead;
use App\Models\Vehicle;

final class DashboardController extends Controller
{
    public function index(): void
    {
        $stats = [
            'active_vehicles' => Vehicle::countActive(),
            'total_leads' => Lead::countTotal(),
            'new_leads' => Lead::countByStatus('new'),
            'contacted_leads' => Lead::countByStatus('contacted'),
            'reserved_leads' => Lead::countByStatus('reserved'),
            'completed_leads' => Lead::countByStatus('completed'),
            'leads_last_7_days' => Lead::countSince(7),
            'leads_last_30_days' => Lead::countSince(30),
        ];

        $this->render('admin/layouts/app', 'admin/dashboard/index', [
            'pageTitle' => 'Kontrol Paneli',
            'activeMenu' => 'dashboard',
            'stats' => $stats,
            'recentActivity' => ActivityLog::recent(10),
            'recentLeads' => Lead::recent(5),
            'topVehicles' => Lead::topRequestedVehicles(5),
            'leadSources' => Lead::countBySource(),
        ]);
    }
}
