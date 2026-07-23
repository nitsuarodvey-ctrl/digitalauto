<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Models\Vehicle;
use App\Models\VehicleBrand;
use App\Models\VehicleCategory;
use App\Models\VehicleFeature;
use App\Models\VehicleImage;
use App\Services\ImageUploadService;
use App\Services\SeoService;
use App\Services\VehicleService;

final class VehicleController extends Controller
{
    private const PER_PAGE = 12;

    public function index(): void
    {
        $request = new Request();
        $page = max(1, (int) $request->query('sayfa', 1));

        $filters = [
            'search' => trim((string) $request->query('q', '')),
            'category_id' => (int) $request->query('category_id', 0),
            'brand_id' => (int) $request->query('brand_id', 0),
            'transmission' => (string) $request->query('transmission', ''),
            'fuel_type' => (string) $request->query('fuel_type', ''),
            'body_type' => (string) $request->query('body_type', ''),
            'seats' => (int) $request->query('seats', 0),
            'featured_only' => $request->query('featured') === '1',
            'sort' => (string) $request->query('sort', ''),
        ];

        $total = Vehicle::countForFrontend($filters);
        $vehicles = Vehicle::paginateForFrontend($filters, $page, self::PER_PAGE);
        $hasActiveFilters = array_filter($filters, static fn ($value) => $value !== '' && $value !== 0 && $value !== false) !== [];

        $this->render('frontend/layouts/app', 'frontend/vehicles/index', [
            'pageTitle' => 'Araçlarımız',
            'metaDescription' => 'İzmir araç kiralama filomuzu inceleyin: ekonomik, orta sınıf, üst sınıf, SUV, ticari ve VIP araç seçenekleri.',
            'canonicalPath' => '/araclarimiz',
            'robots' => $hasActiveFilters ? 'noindex, follow' : 'index, follow',
            'breadcrumbs' => [['label' => 'Araçlarımız', 'url' => null]],
            'vehicles' => $vehicles,
            'categories' => VehicleCategory::all(true),
            'brands' => VehicleBrand::all(true),
            'filters' => $filters,
            'page' => $page,
            'totalPages' => (int) max(1, ceil($total / self::PER_PAGE)),
            'bodyTypes' => VehicleService::BODY_TYPES,
            'fuelTypes' => VehicleService::FUEL_TYPES,
            'transmissions' => VehicleService::TRANSMISSIONS,
        ]);
    }

    public function show(string $slug): void
    {
        $vehicle = Vehicle::findPublishedBySlug($slug);

        if ($vehicle === null) {
            http_response_code(404);
            require BASE_PATH . '/resources/views/frontend/404.php';

            return;
        }

        $images = VehicleImage::forVehicle((int) $vehicle['id']);
        $imageUrls = array_values(array_filter(array_map(
            static fn (array $img): ?string => $img['type'] === 'photo' ? ImageUploadService::url($img['file_path'], 'large') : null,
            $images
        )));

        $this->render('frontend/layouts/app', 'frontend/vehicles/show', [
            'pageTitle' => $vehicle['seo_title'] ?: $vehicle['title'],
            'metaDescription' => $vehicle['seo_description'] ?: $vehicle['short_description'] ?: '',
            'canonicalPath' => '/araclarimiz/' . $vehicle['slug'],
            'breadcrumbs' => [
                ['label' => 'Araçlarımız', 'url' => '/araclarimiz'],
                ['label' => $vehicle['title'], 'url' => null],
            ],
            'jsonLd' => [SeoService::vehicleSchema($vehicle, $imageUrls)],
            'vehicle' => $vehicle,
            'images' => $images,
            'features' => VehicleFeature::forVehicle((int) $vehicle['id']),
            'deliveryOptions' => VehicleService::deliveryOptionLabels($vehicle['delivery_options']),
            'similarVehicles' => Vehicle::similarTo($vehicle, 4),
        ]);
    }
}
