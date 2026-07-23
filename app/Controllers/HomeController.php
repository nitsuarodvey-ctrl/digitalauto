<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Faq;
use App\Models\Vehicle;
use App\Models\VehicleCategory;
use App\Services\VehicleService;

final class HomeController extends Controller
{
    public function index(): void
    {
        $this->render('frontend/layouts/app', 'frontend/home', [
            'pageTitle' => 'İzmir Araç Kiralama',
            'metaDescription' => 'İzmir\'de günlük, haftalık ve uzun dönem araç kiralama. Aracınızı seçin, tarihlerinizi gönderin, güncel fiyat bilgisini WhatsApp üzerinden alın.',
            'canonicalPath' => '/',
            'featuredVehicles' => Vehicle::featured(6),
            'categories' => VehicleCategory::all(true),
            'faqs' => array_slice(Faq::active(), 0, 6),
            'deliveryOptions' => VehicleService::DELIVERY_OPTIONS,
        ]);
    }
}
