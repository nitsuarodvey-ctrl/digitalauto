<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Schema.org yapilandirilmis veri (JSON-LD) uretimi.
 * Isletme bilgileri her zaman merkezi ayarlardan (settings) okunur.
 */
final class SeoService
{
    /**
     * @param array<int, array<string, mixed>> $extraEntities Sayfaya ozel ek varliklar (Vehicle, FAQPage, BreadcrumbList...)
     */
    public static function renderJsonLd(array $extraEntities = []): string
    {
        $graph = array_merge(
            [self::organizationSchema(), self::localBusinessSchema(), self::websiteSchema()],
            $extraEntities
        );

        $payload = ['@context' => 'https://schema.org', '@graph' => $graph];

        return (string) json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    /** @return array<string, mixed> */
    public static function organizationSchema(): array
    {
        $logo = setting('logo_path') ? ImageUploadService::url((string) setting('logo_path'), 'medium') : null;

        return array_filter([
            '@type' => 'Organization',
            '@id' => base_url('/#organization'),
            'name' => setting('business_name'),
            'url' => base_url('/'),
            'logo' => $logo,
            'telephone' => setting('phone'),
            'sameAs' => array_values(array_filter([
                setting('social_instagram'),
                setting('social_facebook'),
                setting('social_youtube'),
                setting('social_tiktok'),
            ])),
        ], static fn ($value) => $value !== null && $value !== '' && $value !== []);
    }

    /** @return array<string, mixed> */
    public static function localBusinessSchema(): array
    {
        return array_filter([
            '@type' => ['LocalBusiness', 'AutoRental'],
            '@id' => base_url('/#business'),
            'name' => setting('business_name'),
            'url' => base_url('/'),
            'telephone' => setting('phone'),
            'priceRange' => '$$',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => setting('address'),
                'addressLocality' => setting('city'),
                'addressCountry' => setting('country', 'TR'),
            ],
            'areaServed' => setting('city'),
        ], static fn ($value) => $value !== null && $value !== '' && $value !== []);
    }

    /** @return array<string, mixed> */
    public static function websiteSchema(): array
    {
        return [
            '@type' => 'WebSite',
            '@id' => base_url('/#website'),
            'url' => base_url('/'),
            'name' => setting('business_name'),
            'inLanguage' => 'tr-TR',
        ];
    }

    /**
     * @param array<int, array{label:string, url:?string}> $breadcrumbs
     * @return array<string, mixed>
     */
    public static function breadcrumbSchema(array $breadcrumbs): array
    {
        $items = [[
            '@type' => 'ListItem',
            'position' => 1,
            'name' => 'Ana Sayfa',
            'item' => base_url('/'),
        ]];

        $position = 2;
        foreach ($breadcrumbs as $crumb) {
            $items[] = array_filter([
                '@type' => 'ListItem',
                'position' => $position,
                'name' => $crumb['label'],
                'item' => $crumb['url'] ? base_url($crumb['url']) : null,
            ], static fn ($value) => $value !== null);
            $position++;
        }

        return [
            '@type' => 'BreadcrumbList',
            'itemListElement' => $items,
        ];
    }

    /**
     * @param array<string, mixed> $vehicle
     * @param array<int, string> $imageUrls
     * @return array<string, mixed>
     */
    public static function vehicleSchema(array $vehicle, array $imageUrls): array
    {
        $schema = array_filter([
            '@type' => 'Vehicle',
            '@id' => base_url('/araclarimiz/' . $vehicle['slug'] . '#vehicle'),
            'name' => $vehicle['title'],
            'brand' => !empty($vehicle['brand_name']) ? ['@type' => 'Brand', 'name' => $vehicle['brand_name']] : null,
            'model' => $vehicle['model'],
            'vehicleModelDate' => $vehicle['model_year'] ? (string) $vehicle['model_year'] : null,
            'fuelType' => $vehicle['fuel_type'],
            'vehicleTransmission' => $vehicle['transmission'],
            'numberOfDoors' => $vehicle['doors'],
            'seatingCapacity' => $vehicle['seats'],
            'image' => $imageUrls,
            'description' => $vehicle['short_description'],
        ], static fn ($value) => $value !== null && $value !== '' && $value !== []);

        if (!empty($vehicle['price_per_day'])) {
            $schema['offers'] = [
                '@type' => 'Offer',
                'priceCurrency' => 'TRY',
                'price' => (string) $vehicle['price_per_day'],
                'availability' => 'https://schema.org/InStock',
                'url' => base_url('/araclarimiz/' . $vehicle['slug']),
            ];
        }

        return $schema;
    }

    /**
     * @param array<int, array<string, mixed>> $faqs
     * @return array<string, mixed>
     */
    public static function faqPageSchema(array $faqs): array
    {
        return [
            '@type' => 'FAQPage',
            'mainEntity' => array_map(static fn (array $faq): array => [
                '@type' => 'Question',
                'name' => $faq['question'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['answer'],
                ],
            ], $faqs),
        ];
    }
}
