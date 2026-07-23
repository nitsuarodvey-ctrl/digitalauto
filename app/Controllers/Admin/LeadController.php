<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Request;
use App\Helpers\Csrf;
use App\Helpers\Flash;
use App\Models\Lead;
use App\Models\LeadStatusHistory;
use App\Services\ActivityLogger;

final class LeadController extends Controller
{
    private const PER_PAGE = 20;

    public function index(): void
    {
        $request = new Request();
        $page = max(1, (int) $request->query('sayfa', 1));

        $filters = [
            'search' => trim((string) $request->query('q', '')),
            'status' => (string) $request->query('status', ''),
        ];

        $total = Lead::countForAdmin($filters);
        $leads = Lead::paginateForAdmin($filters, $page, self::PER_PAGE);

        $this->render('admin/layouts/app', 'admin/leads/index', [
            'pageTitle' => 'Talepler',
            'activeMenu' => 'leads',
            'leads' => $leads,
            'filters' => $filters,
            'statuses' => Lead::STATUSES,
            'page' => $page,
            'totalPages' => (int) max(1, ceil($total / self::PER_PAGE)),
        ]);
    }

    public function show(int $id): void
    {
        $lead = Lead::findById($id);
        if ($lead === null) {
            Flash::error('Talep bulunamadı.');
            $this->redirect(base_url('/admin/talepler'));

            return;
        }

        $this->render('admin/layouts/app', 'admin/leads/show', [
            'pageTitle' => 'Talep: ' . ($lead['lead_number'] ?? ('#' . $lead['id'])),
            'activeMenu' => 'leads',
            'lead' => $lead,
            'statuses' => Lead::STATUSES,
            'history' => LeadStatusHistory::forLead($id),
        ]);
    }

    public function updateStatus(int $id): void
    {
        $request = new Request();

        if (!Csrf::verify($request->post('_csrf_token'))) {
            Flash::error('Oturum dogrulamasi basarisiz oldu.');
            $this->redirect(base_url('/admin/talepler/' . $id));

            return;
        }

        $status = (string) $request->post('status', '');
        if (!array_key_exists($status, Lead::STATUSES)) {
            Flash::error('Geçersiz durum.');
            $this->redirect(base_url('/admin/talepler/' . $id));

            return;
        }

        $note = trim((string) $request->post('note', ''));

        Lead::updateStatus($id, $status);
        LeadStatusHistory::record($id, $status, $note !== '' ? $note : null, (int) ($_SESSION['admin_id'] ?? 0));

        ActivityLogger::log((int) ($_SESSION['admin_id'] ?? 0), 'lead_status_updated', 'lead', $id, Lead::STATUSES[$status]);
        Flash::success('Talep durumu güncellendi.');
        $this->redirect(base_url('/admin/talepler/' . $id));
    }

    public function updateNotes(int $id): void
    {
        $request = new Request();

        if (!Csrf::verify($request->post('_csrf_token'))) {
            Flash::error('Oturum dogrulamasi basarisiz oldu.');
            $this->redirect(base_url('/admin/talepler/' . $id));

            return;
        }

        Lead::updateAdminNotes($id, trim((string) $request->post('admin_notes', '')));

        ActivityLogger::log((int) ($_SESSION['admin_id'] ?? 0), 'lead_notes_updated', 'lead', $id, null);
        Flash::success('Not kaydedildi.');
        $this->redirect(base_url('/admin/talepler/' . $id));
    }

    public function anonymize(int $id): void
    {
        $request = new Request();

        if (!Csrf::verify($request->post('_csrf_token'))) {
            Flash::error('Oturum dogrulamasi basarisiz oldu.');
            $this->redirect(base_url('/admin/talepler/' . $id));

            return;
        }

        Lead::anonymize($id);
        ActivityLogger::log((int) ($_SESSION['admin_id'] ?? 0), 'lead_anonymized', 'lead', $id, null);
        Flash::success('Talep kişisel verileri anonimleştirildi.');
        $this->redirect(base_url('/admin/talepler/' . $id));
    }

    public function destroy(int $id): void
    {
        $request = new Request();

        if (!Csrf::verify($request->post('_csrf_token'))) {
            Flash::error('Oturum dogrulamasi basarisiz oldu.');
            $this->redirect(base_url('/admin/talepler'));

            return;
        }

        Lead::delete($id);
        ActivityLogger::log((int) ($_SESSION['admin_id'] ?? 0), 'lead_deleted', 'lead', $id, null);
        Flash::success('Talep silindi.');
        $this->redirect(base_url('/admin/talepler'));
    }
}
