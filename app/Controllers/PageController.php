<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Page;

final class PageController extends Controller
{
    public function show(string $slug): void
    {
        $page = Page::findPublishedBySlug($slug);

        if ($page === null) {
            http_response_code(404);
            require BASE_PATH . '/resources/views/frontend/404.php';

            return;
        }

        $this->render('frontend/layouts/app', 'frontend/pages/show', [
            'pageTitle' => $page['seo_title'] ?: $page['title'],
            'metaDescription' => $page['seo_description'] ?: '',
            'canonicalPath' => '/' . $page['slug'],
            'breadcrumbs' => [['label' => $page['title'], 'url' => null]],
            'page' => $page,
        ]);
    }
}
