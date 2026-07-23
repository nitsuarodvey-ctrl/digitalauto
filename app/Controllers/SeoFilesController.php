<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Page;
use App\Models\Vehicle;

/**
 * sitemap.xml, robots.txt ve manifest.webmanifest gibi teknik SEO
 * dosyalarini APP_URL ve isletme ayarlarina gore dinamik olarak uretir.
 */
final class SeoFilesController extends Controller
{
    public function sitemap(): void
    {
        header('Content-Type: application/xml; charset=utf-8');

        $urls = [
            ['loc' => base_url('/'), 'priority' => '1.0'],
            ['loc' => base_url('/araclarimiz'), 'priority' => '0.9'],
            ['loc' => base_url('/sss'), 'priority' => '0.5'],
            ['loc' => base_url('/iletisim'), 'priority' => '0.5'],
        ];

        foreach (Vehicle::paginateForFrontend([], 1, 500) as $vehicle) {
            $urls[] = [
                'loc' => base_url('/araclarimiz/' . $vehicle['slug']),
                'lastmod' => substr((string) $vehicle['updated_at'], 0, 10),
                'priority' => '0.8',
            ];
        }

        foreach (Page::all() as $page) {
            if (!$page['is_published']) {
                continue;
            }
            $urls[] = [
                'loc' => base_url('/' . $page['slug']),
                'lastmod' => substr((string) $page['updated_at'], 0, 10),
                'priority' => '0.4',
            ];
        }

        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $url) {
            echo "  <url>\n";
            echo '    <loc>' . e($url['loc']) . "</loc>\n";
            if (!empty($url['lastmod'])) {
                echo '    <lastmod>' . e($url['lastmod']) . "</lastmod>\n";
            }
            echo '    <priority>' . e($url['priority']) . "</priority>\n";
            echo "  </url>\n";
        }
        echo '</urlset>';
    }

    public function robots(): void
    {
        header('Content-Type: text/plain; charset=utf-8');

        echo "User-agent: *\n";
        echo "Allow: /\n";
        echo "Disallow: /admin\n";
        echo "Disallow: /talep-olustur\n";
        echo "Sitemap: " . base_url('/sitemap.xml') . "\n";
    }

    public function manifest(): void
    {
        header('Content-Type: application/manifest+json; charset=utf-8');

        $data = [
            'name' => (string) setting('business_name', 'DigitalAuto'),
            'short_name' => mb_substr((string) setting('business_name', 'DigitalAuto'), 0, 12),
            'start_url' => base_url('/'),
            'display' => 'standalone',
            'background_color' => (string) setting('color_background', '#f4f5f7'),
            'theme_color' => (string) setting('color_accent', '#ff6a00'),
            'icons' => [
                [
                    'src' => asset('images/favicon.svg'),
                    'sizes' => 'any',
                    'type' => 'image/svg+xml',
                ],
            ],
        ];

        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    }
}
