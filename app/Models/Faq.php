<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Faq
{
    /** @return array<int, array<string, mixed>> */
    public static function all(): array
    {
        return Database::connection()
            ->query('SELECT * FROM faqs ORDER BY sort_order ASC, id ASC')
            ->fetchAll();
    }

    /** @return array<int, array<string, mixed>> */
    public static function active(): array
    {
        return Database::connection()
            ->query('SELECT * FROM faqs WHERE is_active = 1 ORDER BY sort_order ASC, id ASC')
            ->fetchAll();
    }

    /** @return array<string, mixed>|null */
    public static function findById(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM faqs WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }

    public static function create(string $question, string $answer, int $sortOrder, bool $isActive): int
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO faqs (question, answer, sort_order, is_active) VALUES (:question, :answer, :sort_order, :is_active)'
        );
        $stmt->execute([
            'question' => $question,
            'answer' => $answer,
            'sort_order' => $sortOrder,
            'is_active' => $isActive ? 1 : 0,
        ]);

        return (int) Database::connection()->lastInsertId();
    }

    public static function update(int $id, string $question, string $answer, int $sortOrder, bool $isActive): void
    {
        $stmt = Database::connection()->prepare(
            'UPDATE faqs SET question = :question, answer = :answer, sort_order = :sort_order, is_active = :is_active WHERE id = :id'
        );
        $stmt->execute([
            'question' => $question,
            'answer' => $answer,
            'sort_order' => $sortOrder,
            'is_active' => $isActive ? 1 : 0,
            'id' => $id,
        ]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connection()->prepare('DELETE FROM faqs WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}
