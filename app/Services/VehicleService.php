<?php

declare(strict_types=1);

namespace App\Services;

use App\Helpers\Str;
use App\Models\Vehicle;
use App\Models\VehicleFeature;

/**
 * Arac kayitlariyla ilgili is kurallari: benzersiz slug uretimi,
 * teslimat secenekleri (JSON) donusumu ve ozellik atamasi koordinasyonu.
 */
final class VehicleService
{
    /**
     * Panelden secilebilecek teslimat secenekleri kataloğu.
     * Kod icinde sabit tutulur cunku bu, isletmenin sundugu hizmet turlerinin
     * (spec'te tanimli) sabit bir listesidir; veri girisi degil yapisal secimdir.
     */
    public const DELIVERY_OPTIONS = [
        'office' => 'Ofisten teslim',
        'city_address' => 'Şehir içi adrese teslim',
        'airport' => 'İzmir Adnan Menderes Havalimanı teslimatı',
        'bus_station' => 'Otogar teslimatı',
        'district' => 'İlçe teslimatı',
        'out_of_city' => 'Şehir dışı teslimat',
        'long_term' => 'Uzun dönem teslimat planlaması',
    ];

    public const FUEL_TYPES = ['Benzin', 'Dizel', 'LPG', 'Hibrit', 'Elektrik'];
    public const TRANSMISSIONS = ['Manuel', 'Otomatik'];
    public const BODY_TYPES = ['Sedan', 'Hatchback', 'SUV', 'Crossover', 'Station Wagon', 'Cabrio', 'Minivan', 'Panelvan'];

    public static function generateUniqueSlug(string $title, ?int $excludeId = null): string
    {
        $base = Str::slug($title);
        if ($base === '') {
            $base = 'arac';
        }

        $slug = $base;
        $suffix = 2;

        while (Vehicle::slugExists($slug, $excludeId)) {
            $slug = $base . '-' . $suffix;
            $suffix++;
        }

        return $slug;
    }

    /**
     * @param array<int, string> $selectedKeys
     */
    public static function encodeDeliveryOptions(array $selectedKeys): string
    {
        $valid = array_values(array_intersect($selectedKeys, array_keys(self::DELIVERY_OPTIONS)));

        return json_encode($valid, JSON_UNESCAPED_UNICODE) ?: '[]';
    }

    /** @return array<int, string> */
    public static function decodeDeliveryOptions(?string $json): array
    {
        if ($json === null || $json === '') {
            return [];
        }

        $decoded = json_decode($json, true);

        return is_array($decoded) ? $decoded : [];
    }

    /** @return array<int, array{key:string, label:string}> */
    public static function deliveryOptionLabels(?string $json): array
    {
        $keys = self::decodeDeliveryOptions($json);
        $result = [];

        foreach ($keys as $key) {
            if (isset(self::DELIVERY_OPTIONS[$key])) {
                $result[] = ['key' => $key, 'label' => self::DELIVERY_OPTIONS[$key]];
            }
        }

        return $result;
    }

    public static function youtubeEmbedUrl(string $url): ?string
    {
        if (preg_match('#(?:youtu\.be/|youtube\.com/(?:watch\?v=|embed/|shorts/))([a-zA-Z0-9_-]{6,})#', $url, $matches) === 1) {
            return 'https://www.youtube.com/embed/' . $matches[1];
        }

        return null;
    }

    /**
     * Yeni arac olusturur, ozellik atamalarini senkronlar.
     *
     * @param array<string, mixed> $data
     * @param array<int, int> $featureIds
     */
    public static function createVehicle(array $data, array $featureIds): int
    {
        $vehicleId = Vehicle::create($data);
        VehicleFeature::syncForVehicle($vehicleId, $featureIds);

        return $vehicleId;
    }

    /**
     * @param array<string, mixed> $data
     * @param array<int, int> $featureIds
     */
    public static function updateVehicle(int $id, array $data, array $featureIds): void
    {
        Vehicle::update($id, $data);
        VehicleFeature::syncForVehicle($id, $featureIds);
    }
}
