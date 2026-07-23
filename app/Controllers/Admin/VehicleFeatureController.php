<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Request;
use App\Helpers\Csrf;
use App\Helpers\Flash;
use App\Helpers\Str;
use App\Models\VehicleFeature;
use App\Services\ActivityLogger;

final class VehicleFeatureController extends Controller
{
    public function index(): void
    {
        $this->render('admin/layouts/app', 'admin/vehicle-features/index', [
            'pageTitle' => 'Araç Özellikleri',
            'activeMenu' => 'vehicle_categories',
            'features' => VehicleFeature::all(),
        ]);
    }

    public function store(): void
    {
        $request = new Request();

        if (!Csrf::verify($request->post('_csrf_token'))) {
            Flash::error('Oturum dogrulamasi basarisiz oldu.');
            $this->redirect(base_url('/admin/arac-ozellikleri'));

            return;
        }

        $name = trim((string) $request->post('name', ''));
        if ($name === '') {
            Flash::error('Özellik adı zorunludur.');
            $this->redirect(base_url('/admin/arac-ozellikleri'));

            return;
        }

        $slug = Str::slug($name);
        if ($slug === '' || VehicleFeature::slugExists($slug)) {
            $slug .= '-' . substr(Str::randomToken(2), 0, 4);
        }

        $id = VehicleFeature::create($name, $slug, (int) $request->post('sort_order', 0));

        ActivityLogger::log((int) ($_SESSION['admin_id'] ?? 0), 'vehicle_feature_created', 'vehicle_feature', $id, $name);
        Flash::success('Özellik eklendi.');
        $this->redirect(base_url('/admin/arac-ozellikleri'));
    }

    public function update(int $id): void
    {
        $request = new Request();

        if (!Csrf::verify($request->post('_csrf_token'))) {
            Flash::error('Oturum dogrulamasi basarisiz oldu.');
            $this->redirect(base_url('/admin/arac-ozellikleri'));

            return;
        }

        $name = trim((string) $request->post('name', ''));
        if ($name === '') {
            Flash::error('Özellik adı zorunludur.');
            $this->redirect(base_url('/admin/arac-ozellikleri'));

            return;
        }

        VehicleFeature::update($id, $name, (int) $request->post('sort_order', 0), $request->post('is_active') !== null);

        ActivityLogger::log((int) ($_SESSION['admin_id'] ?? 0), 'vehicle_feature_updated', 'vehicle_feature', $id, $name);
        Flash::success('Özellik güncellendi.');
        $this->redirect(base_url('/admin/arac-ozellikleri'));
    }

    public function destroy(int $id): void
    {
        $request = new Request();

        if (!Csrf::verify($request->post('_csrf_token'))) {
            Flash::error('Oturum dogrulamasi basarisiz oldu.');
            $this->redirect(base_url('/admin/arac-ozellikleri'));

            return;
        }

        VehicleFeature::delete($id);
        ActivityLogger::log((int) ($_SESSION['admin_id'] ?? 0), 'vehicle_feature_deleted', 'vehicle_feature', $id, null);
        Flash::success('Özellik silindi.');
        $this->redirect(base_url('/admin/arac-ozellikleri'));
    }
}
