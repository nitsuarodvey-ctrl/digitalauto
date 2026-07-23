<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

final class ContactController extends Controller
{
    public function index(): void
    {
        $this->render('frontend/layouts/app', 'frontend/contact', [
            'pageTitle' => 'İletişim',
            'metaDescription' => 'UMUT RENT A CAR ile iletişime geçin: telefon, WhatsApp ve adres bilgileri.',
            'canonicalPath' => '/iletisim',
            'breadcrumbs' => [['label' => 'İletişim', 'url' => null]],
        ]);
    }
}
