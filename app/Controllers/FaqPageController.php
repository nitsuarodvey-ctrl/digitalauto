<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Faq;
use App\Services\SeoService;

final class FaqPageController extends Controller
{
    public function index(): void
    {
        $faqs = Faq::active();

        $this->render('frontend/layouts/app', 'frontend/faqs/index', [
            'pageTitle' => 'Sık Sorulan Sorular',
            'metaDescription' => 'Araç kiralama hakkında sık sorulan sorular ve cevapları.',
            'canonicalPath' => '/sss',
            'breadcrumbs' => [['label' => 'Sık Sorulan Sorular', 'url' => null]],
            'jsonLd' => $faqs !== [] ? [SeoService::faqPageSchema($faqs)] : [],
            'faqs' => $faqs,
        ]);
    }
}
