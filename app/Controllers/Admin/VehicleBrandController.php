<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Request;
use App\Helpers\Csrf;
use App\Helpers\Flash;
use App\Helpers\Str;
use App\Models\VehicleBrand;
use App\Services\ActivityLogger;

final class VehicleBrandController extends Controller
{
    public function index(): void
    {
        $this->render('admin/layouts/app', 'admin/vehicle-brands/index', [
            'pageTitle' => 'Araç Markaları',
            'activeMenu' => 'vehicle_categories',
            'brands' => VehicleBrand::all(),
        ]);
    }

    public function store(): void
    {
        $request = new Request();

        if (!Csrf::verify($request->post('_csrf_token'))) {
            Flash::error('Oturum dogrulamasi basarisiz oldu.');
            $this->redirect(base_url('/admin/arac-markalari'));

            return;
        }

        $name = trim((string) $request->post('name', ''));
        if ($name === '') {
            Flash::error('Marka adı zorunludur.');
            $this->redirect(base_url('/admin/arac-markalari'));

            return;
        }

        $slug = Str::slug($name);
        if ($slug === '' || VehicleBrand::slugExists($slug)) {
            $slug .= '-' . substr(Str::randomToken(2), 0, 4);
        }

        $id = VehicleBrand::create(
            $name,
            $slug,
            (int) $request->post('sort_order', 0),
            $request->post('is_active') !== null
        );

        ActivityLogger::log((int) ($_SESSION['admin_id'] ?? 0), 'vehicle_brand_created', 'vehicle_brand', $id, $name);
        Flash::success('Marka eklendi.');
        $this->redirect(base_url('/admin/arac-markalari'));
    }

    public function update(int $id): void
    {
        $request = new Request();

        if (!Csrf::verify($request->post('_csrf_token'))) {
            Flash::error('Oturum dogrulamasi basarisiz oldu.');
            $this->redirect(base_url('/admin/arac-markalari'));

            return;
        }

        $brand = VehicleBrand::findById($id);
        if ($brand === null) {
            Flash::error('Marka bulunamadı.');
            $this->redirect(base_url('/admin/arac-markalari'));

            return;
        }

        $name = trim((string) $request->post('name', ''));
        if ($name === '') {
            Flash::error('Marka adı zorunludur.');
            $this->redirect(base_url('/admin/arac-markalari'));

            return;
        }

        VehicleBrand::update(
            $id,
            $name,
            $brand['slug'],
            (int) $request->post('sort_order', 0),
            $request->post('is_active') !== null
        );

        ActivityLogger::log((int) ($_SESSION['admin_id'] ?? 0), 'vehicle_brand_updated', 'vehicle_brand', $id, $name);
        Flash::success('Marka güncellendi.');
        $this->redirect(base_url('/admin/arac-markalari'));
    }

    public function destroy(int $id): void
    {
        $request = new Request();

        if (!Csrf::verify($request->post('_csrf_token'))) {
            Flash::error('Oturum dogrulamasi basarisiz oldu.');
            $this->redirect(base_url('/admin/arac-markalari'));

            return;
        }

        if (VehicleBrand::vehicleCount($id) > 0) {
            Flash::error('Bu markaya bağlı araçlar var, önce onları başka markaya taşıyın.');
            $this->redirect(base_url('/admin/arac-markalari'));

            return;
        }

        VehicleBrand::delete($id);
        ActivityLogger::log((int) ($_SESSION['admin_id'] ?? 0), 'vehicle_brand_deleted', 'vehicle_brand', $id, null);
        Flash::success('Marka silindi.');
        $this->redirect(base_url('/admin/arac-markalari'));
    }
}
