<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

final class Vehicle
{
    /**
     * Formdan/servisten gelip dogrudan yazilabilecek kolonlar.
     * Beyaz liste kullanmak, beklenmeyen alanlarin sorguya sizmasini engeller.
     */
    public const FILLABLE = [
        'category_id', 'brand_id', 'title', 'model', 'package', 'model_year',
        'body_type', 'fuel_type', 'transmission', 'seats', 'doors', 'luggage_info',
        'air_conditioning', 'daily_km_limit', 'min_driver_age', 'min_license_years',
        'deposit_info', 'short_description', 'full_description', 'delivery_options',
        'rental_terms_summary', 'price_per_day', 'seo_title', 'seo_description',
        'slug', 'sort_order', 'is_featured', 'publish_status', 'operational_status',
    ];

    /** @return array<string, mixed>|null */
    public static function findById(int $id, bool $includeTrashed = false): ?array
    {
        $sql = 'SELECT * FROM vehicles WHERE id = :id';
        if (!$includeTrashed) {
            $sql .= ' AND deleted_at IS NULL';
        }

        $stmt = Database::connection()->prepare($sql . ' LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }

    /** @return array<string, mixed>|null */
    public static function findPublishedBySlug(string $slug): ?array
    {
        $stmt = Database::connection()->prepare(
            "SELECT * FROM vehicles WHERE slug = :slug AND publish_status = 'published' AND deleted_at IS NULL LIMIT 1"
        );
        $stmt->execute(['slug' => $slug]);
        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }

    public static function slugExists(string $slug, ?int $excludeId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM vehicles WHERE slug = :slug';
        $params = ['slug' => $slug];

        if ($excludeId !== null) {
            $sql .= ' AND id != :id';
            $params['id'] = $excludeId;
        }

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);

        return ((int) $stmt->fetchColumn()) > 0;
    }

    /**
     * Yonetim paneli listesi icin basit filtreleme.
     *
     * @param array{search?: string, category_id?: int, brand_id?: int, publish_status?: string} $filters
     * @return array<int, array<string, mixed>>
     */
    public static function paginateForAdmin(array $filters, int $page, int $perPage): array
    {
        [$where, $params] = self::buildAdminWhere($filters);

        $offset = max(0, ($page - 1) * $perPage);

        $sql = "SELECT v.*, vc.name AS category_name, vb.name AS brand_name
                FROM vehicles v
                LEFT JOIN vehicle_categories vc ON vc.id = v.category_id
                LEFT JOIN vehicle_brands vb ON vb.id = v.brand_id
                WHERE {$where}
                ORDER BY v.sort_order ASC, v.created_at DESC
                LIMIT :limit OFFSET :offset";

        $stmt = Database::connection()->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue('limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue('offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /** @param array{search?: string, category_id?: int, brand_id?: int, publish_status?: string} $filters */
    public static function countForAdmin(array $filters): int
    {
        [$where, $params] = self::buildAdminWhere($filters);

        $stmt = Database::connection()->prepare("SELECT COUNT(*) FROM vehicles v WHERE {$where}");
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    /**
     * @param array{search?: string, category_id?: int, brand_id?: int, publish_status?: string} $filters
     * @return array{0: string, 1: array<string, mixed>}
     */
    private static function buildAdminWhere(array $filters): array
    {
        $conditions = ['v.deleted_at IS NULL'];
        $params = [];

        if (!empty($filters['search'])) {
            $conditions[] = '(v.title LIKE :search OR v.model LIKE :search)';
            $params['search'] = '%' . $filters['search'] . '%';
        }

        if (!empty($filters['category_id'])) {
            $conditions[] = 'v.category_id = :category_id';
            $params['category_id'] = (int) $filters['category_id'];
        }

        if (!empty($filters['brand_id'])) {
            $conditions[] = 'v.brand_id = :brand_id';
            $params['brand_id'] = (int) $filters['brand_id'];
        }

        if (!empty($filters['publish_status'])) {
            $conditions[] = 'v.publish_status = :publish_status';
            $params['publish_status'] = $filters['publish_status'];
        }

        return [implode(' AND ', $conditions), $params];
    }

    /**
     * Halka acik listeleme (yalnizca yayinda olanlar).
     *
     * @param array{search?: string, category_id?: int, brand_id?: int, transmission?: string,
     *              fuel_type?: string, body_type?: string, seats?: int, featured_only?: bool,
     *              sort?: string} $filters
     * @return array<int, array<string, mixed>>
     */
    public static function paginateForFrontend(array $filters, int $page, int $perPage): array
    {
        [$where, $params] = self::buildFrontendWhere($filters);
        $orderBy = self::resolveFrontendSort($filters['sort'] ?? '');
        $offset = max(0, ($page - 1) * $perPage);

        $sql = "SELECT v.*, vc.name AS category_name, vb.name AS brand_name
                FROM vehicles v
                LEFT JOIN vehicle_categories vc ON vc.id = v.category_id
                LEFT JOIN vehicle_brands vb ON vb.id = v.brand_id
                WHERE {$where}
                ORDER BY {$orderBy}
                LIMIT :limit OFFSET :offset";

        $stmt = Database::connection()->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue('limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue('offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /** @param array<string, mixed> $filters */
    public static function countForFrontend(array $filters): int
    {
        [$where, $params] = self::buildFrontendWhere($filters);

        $stmt = Database::connection()->prepare("SELECT COUNT(*) FROM vehicles v WHERE {$where}");
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    /** @return array<int, array<string, mixed>> */
    public static function featured(int $limit = 6): array
    {
        $stmt = Database::connection()->prepare(
            "SELECT v.*, vc.name AS category_name, vb.name AS brand_name
             FROM vehicles v
             LEFT JOIN vehicle_categories vc ON vc.id = v.category_id
             LEFT JOIN vehicle_brands vb ON vb.id = v.brand_id
             WHERE v.publish_status = 'published' AND v.deleted_at IS NULL AND v.is_featured = 1
             ORDER BY v.sort_order ASC, v.created_at DESC
             LIMIT :limit"
        );
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /** @return array<int, array<string, mixed>> */
    public static function similarTo(array $vehicle, int $limit = 4): array
    {
        $stmt = Database::connection()->prepare(
            "SELECT v.*, vc.name AS category_name, vb.name AS brand_name
             FROM vehicles v
             LEFT JOIN vehicle_categories vc ON vc.id = v.category_id
             LEFT JOIN vehicle_brands vb ON vb.id = v.brand_id
             WHERE v.publish_status = 'published' AND v.deleted_at IS NULL
               AND v.id != :id AND v.category_id <=> :category_id
             ORDER BY v.sort_order ASC, v.created_at DESC
             LIMIT :limit"
        );
        $stmt->bindValue('id', (int) $vehicle['id'], PDO::PARAM_INT);
        if ($vehicle['category_id'] === null) {
            $stmt->bindValue('category_id', null, PDO::PARAM_NULL);
        } else {
            $stmt->bindValue('category_id', (int) $vehicle['category_id'], PDO::PARAM_INT);
        }
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /** @param array<string, mixed> $filters */
    private static function buildFrontendWhere(array $filters): array
    {
        $conditions = ["v.publish_status = 'published'", 'v.deleted_at IS NULL'];
        $params = [];

        if (!empty($filters['search'])) {
            $conditions[] = '(v.title LIKE :search OR v.model LIKE :search)';
            $params['search'] = '%' . $filters['search'] . '%';
        }

        foreach (['category_id', 'brand_id', 'seats'] as $intField) {
            if (!empty($filters[$intField])) {
                $conditions[] = "v.{$intField} = :{$intField}";
                $params[$intField] = (int) $filters[$intField];
            }
        }

        foreach (['transmission', 'fuel_type', 'body_type'] as $stringField) {
            if (!empty($filters[$stringField])) {
                $conditions[] = "v.{$stringField} = :{$stringField}";
                $params[$stringField] = $filters[$stringField];
            }
        }

        if (!empty($filters['featured_only'])) {
            $conditions[] = 'v.is_featured = 1';
        }

        return [implode(' AND ', $conditions), $params];
    }

    private static function resolveFrontendSort(string $sort): string
    {
        return match ($sort) {
            'price_asc' => 'v.price_per_day IS NULL, v.price_per_day ASC',
            'price_desc' => 'v.price_per_day IS NULL, v.price_per_day DESC',
            'newest' => 'v.created_at DESC',
            default => 'v.sort_order ASC, v.created_at DESC',
        };
    }

    /** @param array<string, mixed> $data */
    public static function create(array $data): int
    {
        $columns = array_intersect_key($data, array_flip(self::FILLABLE));
        $fields = array_keys($columns);

        $sql = sprintf(
            'INSERT INTO vehicles (%s) VALUES (%s)',
            implode(', ', $fields),
            implode(', ', array_map(static fn (string $f): string => ':' . $f, $fields))
        );

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($columns);

        return (int) Database::connection()->lastInsertId();
    }

    /** @param array<string, mixed> $data */
    public static function update(int $id, array $data): void
    {
        $columns = array_intersect_key($data, array_flip(self::FILLABLE));
        $assignments = implode(', ', array_map(static fn (string $f): string => "{$f} = :{$f}", array_keys($columns)));

        $stmt = Database::connection()->prepare("UPDATE vehicles SET {$assignments} WHERE id = :id");
        $stmt->execute($columns + ['id' => $id]);
    }

    public static function softDelete(int $id): void
    {
        $stmt = Database::connection()->prepare('UPDATE vehicles SET deleted_at = NOW() WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public static function countActive(): int
    {
        $stmt = Database::connection()->query(
            "SELECT COUNT(*) FROM vehicles WHERE deleted_at IS NULL AND operational_status = 'active'"
        );

        return (int) $stmt->fetchColumn();
    }
}
