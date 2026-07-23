<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Request;
use App\Helpers\Csrf;
use App\Helpers\Flash;
use App\Helpers\Str;
use App\Models\VehicleCategory;
use App\Services\ActivityLogger;

final class VehicleCategoryController extends Controller
{
    public function index(): void
    {
        $this->render('admin/layouts/app', 'admin/vehicle-categories/index', [
            'pageTitle' => 'Araç Kategorileri',
            'activeMenu' => 'vehicle_categories',
            'categories' => VehicleCategory::all(),
        ]);
    }

    public function store(): void
    {
        $request = new Request();

        if (!Csrf::verify($request->post('_csrf_token'))) {
            Flash::error('Oturum dogrulamasi basarisiz oldu.');
            $this->redirect(base_url('/admin/arac-kategorileri'));

            return;
        }

        $name = trim((string) $request->post('name', ''));
        if ($name === '') {
            Flash::error('Kategori adı zorunludur.');
            $this->redirect(base_url('/admin/arac-kategorileri'));

            return;
        }

        $slug = Str::slug($name);
        if ($slug === '' || VehicleCategory::slugExists($slug)) {
            $slug .= '-' . substr(Str::randomToken(2), 0, 4);
        }

        $id = VehicleCategory::create(
            $name,
            $slug,
            (int) $request->post('sort_order', 0),
            $request->post('is_active') !== null
        );

        ActivityLogger::log((int) ($_SESSION['admin_id'] ?? 0), 'vehicle_category_created', 'vehicle_category', $id, $name);
        Flash::success('Kategori eklendi.');
        $this->redirect(base_url('/admin/arac-kategorileri'));
    }

    public function update(int $id): void
    {
        $request = new Request();

        if (!Csrf::verify($request->post('_csrf_token'))) {
            Flash::error('Oturum dogrulamasi basarisiz oldu.');
            $this->redirect(base_url('/admin/arac-kategorileri'));

            return;
        }

        $category = VehicleCategory::findById($id);
        if ($category === null) {
            Flash::error('Kategori bulunamadı.');
            $this->redirect(base_url('/admin/arac-kategorileri'));

            return;
        }

        $name = trim((string) $request->post('name', ''));
        if ($name === '') {
            Flash::error('Kategori adı zorunludur.');
            $this->redirect(base_url('/admin/arac-kategorileri'));

            return;
        }

        VehicleCategory::update(
            $id,
            $name,
            $category['slug'],
            (int) $request->post('sort_order', 0),
            $request->post('is_active') !== null
        );

        ActivityLogger::log((int) ($_SESSION['admin_id'] ?? 0), 'vehicle_category_updated', 'vehicle_category', $id, $name);
        Flash::success('Kategori güncellendi.');
        $this->redirect(base_url('/admin/arac-kategorileri'));
    }

    public function destroy(int $id): void
    {
        $request = new Request();

        if (!Csrf::verify($request->post('_csrf_token'))) {
            Flash::error('Oturum dogrulamasi basarisiz oldu.');
            $this->redirect(base_url('/admin/arac-kategorileri'));

            return;
        }

        if (VehicleCategory::vehicleCount($id) > 0) {
            Flash::error('Bu kategoriye bağlı araçlar var, önce onları başka kategoriye taşıyın.');
            $this->redirect(base_url('/admin/arac-kategorileri'));

            return;
        }

        VehicleCategory::delete($id);
        ActivityLogger::log((int) ($_SESSION['admin_id'] ?? 0), 'vehicle_category_deleted', 'vehicle_category', $id, null);
        Flash::success('Kategori silindi.');
        $this->redirect(base_url('/admin/arac-kategorileri'));
    }
}
