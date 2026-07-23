<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Request;
use App\Helpers\Csrf;
use App\Helpers\Flash;
use App\Models\Vehicle;
use App\Models\VehicleBrand;
use App\Models\VehicleCategory;
use App\Models\VehicleFeature;
use App\Models\VehicleImage;
use App\Services\ActivityLogger;
use App\Services\VehicleService;

final class VehicleController extends Controller
{
    private const PER_PAGE = 15;

    public function index(): void
    {
        $request = new Request();
        $page = max(1, (int) $request->query('sayfa', 1));

        $filters = [
            'search' => trim((string) $request->query('q', '')),
            'category_id' => (int) $request->query('category_id', 0),
            'brand_id' => (int) $request->query('brand_id', 0),
            'publish_status' => (string) $request->query('publish_status', ''),
        ];

        $total = Vehicle::countForAdmin($filters);
        $vehicles = Vehicle::paginateForAdmin($filters, $page, self::PER_PAGE);

        $this->render('admin/layouts/app', 'admin/vehicles/index', [
            'pageTitle' => 'Araçlar',
            'activeMenu' => 'vehicles',
            'vehicles' => $vehicles,
            'categories' => VehicleCategory::all(),
            'brands' => VehicleBrand::all(),
            'filters' => $filters,
            'page' => $page,
            'totalPages' => (int) max(1, ceil($total / self::PER_PAGE)),
        ]);
    }

    public function create(): void
    {
        $this->render('admin/layouts/app', 'admin/vehicles/form', [
            'pageTitle' => 'Yeni Araç',
            'activeMenu' => 'vehicles',
            'vehicle' => null,
            'categories' => VehicleCategory::all(),
            'brands' => VehicleBrand::all(),
            'features' => VehicleFeature::all(),
            'selectedFeatureIds' => [],
            'selectedDeliveryOptions' => [],
            'images' => [],
        ]);
    }

    public function store(): void
    {
        $request = new Request();

        if (!Csrf::verify($request->post('_csrf_token'))) {
            Flash::error('Oturum dogrulamasi basarisiz oldu.');
            $this->redirect(base_url('/admin/araclar/yeni'));

            return;
        }

        [$data, $error] = $this->validate($request);
        if ($error !== null) {
            Flash::error($error);
            $this->redirect(base_url('/admin/araclar/yeni'));

            return;
        }

        $data['slug'] = VehicleService::generateUniqueSlug($data['title']);

        $featureIds = array_map('intval', (array) $request->post('feature_ids', []));
        $vehicleId = VehicleService::createVehicle($data, $featureIds);

        ActivityLogger::log((int) ($_SESSION['admin_id'] ?? 0), 'vehicle_created', 'vehicle', $vehicleId, $data['title']);
        Flash::success('Araç oluşturuldu. Şimdi fotoğraf ekleyebilirsiniz.');
        $this->redirect(base_url('/admin/araclar/' . $vehicleId . '/duzenle'));
    }

    public function edit(int $id): void
    {
        $vehicle = Vehicle::findById($id);
        if ($vehicle === null) {
            Flash::error('Araç bulunamadı.');
            $this->redirect(base_url('/admin/araclar'));

            return;
        }

        $this->render('admin/layouts/app', 'admin/vehicles/form', [
            'pageTitle' => 'Araç Düzenle: ' . $vehicle['title'],
            'activeMenu' => 'vehicles',
            'vehicle' => $vehicle,
            'categories' => VehicleCategory::all(),
            'brands' => VehicleBrand::all(),
            'features' => VehicleFeature::all(),
            'selectedFeatureIds' => VehicleFeature::idsForVehicle($id),
            'selectedDeliveryOptions' => VehicleService::decodeDeliveryOptions($vehicle['delivery_options']),
            'images' => VehicleImage::forVehicle($id),
        ]);
    }

    public function update(int $id): void
    {
        $request = new Request();

        if (!Csrf::verify($request->post('_csrf_token'))) {
            Flash::error('Oturum dogrulamasi basarisiz oldu.');
            $this->redirect(base_url('/admin/araclar/' . $id . '/duzenle'));

            return;
        }

        $vehicle = Vehicle::findById($id);
        if ($vehicle === null) {
            Flash::error('Araç bulunamadı.');
            $this->redirect(base_url('/admin/araclar'));

            return;
        }

        [$data, $error] = $this->validate($request);
        if ($error !== null) {
            Flash::error($error);
            $this->redirect(base_url('/admin/araclar/' . $id . '/duzenle'));

            return;
        }

        if ($data['title'] !== $vehicle['title']) {
            $data['slug'] = VehicleService::generateUniqueSlug($data['title'], $id);
        } else {
            $data['slug'] = $vehicle['slug'];
        }

        $featureIds = array_map('intval', (array) $request->post('feature_ids', []));
        VehicleService::updateVehicle($id, $data, $featureIds);

        ActivityLogger::log((int) ($_SESSION['admin_id'] ?? 0), 'vehicle_updated', 'vehicle', $id, $data['title']);
        Flash::success('Araç güncellendi.');
        $this->redirect(base_url('/admin/araclar/' . $id . '/duzenle'));
    }

    public function destroy(int $id): void
    {
        $request = new Request();

        if (!Csrf::verify($request->post('_csrf_token'))) {
            Flash::error('Oturum dogrulamasi basarisiz oldu.');
            $this->redirect(base_url('/admin/araclar'));

            return;
        }

        Vehicle::softDelete($id);
        ActivityLogger::log((int) ($_SESSION['admin_id'] ?? 0), 'vehicle_deleted', 'vehicle', $id, null);
        Flash::success('Araç silindi.');
        $this->redirect(base_url('/admin/araclar'));
    }

    /**
     * @return array{0: array<string, mixed>, 1: string|null}
     */
    private function validate(Request $request): array
    {
        $title = trim((string) $request->post('title', ''));
        $model = trim((string) $request->post('model', ''));

        if ($title === '' || $model === '') {
            return [[], 'Araç başlığı ve model alanları zorunludur.'];
        }

        $publishStatus = (string) $request->post('publish_status', 'draft');
        if (!in_array($publishStatus, ['draft', 'published'], true)) {
            $publishStatus = 'draft';
        }

        $operationalStatus = (string) $request->post('operational_status', 'active');
        if (!in_array($operationalStatus, ['active', 'rented', 'maintenance', 'inactive'], true)) {
            $operationalStatus = 'active';
        }

        $priceRaw = trim((string) $request->post('price_per_day', ''));
        $price = $priceRaw === '' ? null : (float) str_replace(',', '.', $priceRaw);

        $data = [
            'category_id' => $this->nullableInt($request->post('category_id')),
            'brand_id' => $this->nullableInt($request->post('brand_id')),
            'title' => $title,
            'model' => $model,
            'package' => $this->nullableString($request->post('package')),
            'model_year' => $this->nullableInt($request->post('model_year')),
            'body_type' => $this->nullableString($request->post('body_type')),
            'fuel_type' => $this->nullableString($request->post('fuel_type')),
            'transmission' => $this->nullableString($request->post('transmission')),
            'seats' => $this->nullableInt($request->post('seats')),
            'doors' => $this->nullableInt($request->post('doors')),
            'luggage_info' => $this->nullableString($request->post('luggage_info')),
            'air_conditioning' => $this->nullableString($request->post('air_conditioning')),
            'daily_km_limit' => $this->nullableString($request->post('daily_km_limit')),
            'min_driver_age' => $this->nullableInt($request->post('min_driver_age')),
            'min_license_years' => $this->nullableInt($request->post('min_license_years')),
            'deposit_info' => $this->nullableString($request->post('deposit_info')),
            'short_description' => $this->nullableString($request->post('short_description')),
            'full_description' => $this->nullableString($request->post('full_description')),
            'delivery_options' => VehicleService::encodeDeliveryOptions((array) $request->post('delivery_options', [])),
            'rental_terms_summary' => $this->nullableString($request->post('rental_terms_summary')),
            'price_per_day' => $price,
            'seo_title' => $this->nullableString($request->post('seo_title')),
            'seo_description' => $this->nullableString($request->post('seo_description')),
            'sort_order' => (int) $request->post('sort_order', 0),
            'is_featured' => $request->post('is_featured') !== null ? 1 : 0,
            'publish_status' => $publishStatus,
            'operational_status' => $operationalStatus,
        ];

        return [$data, null];
    }

    private function nullableString(mixed $value): ?string
    {
        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }

    private function nullableInt(mixed $value): ?int
    {
        $value = trim((string) $value);

        return $value === '' ? null : (int) $value;
    }
}
