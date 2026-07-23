<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class LeadStatusHistory
{
    public static function record(int $leadId, string $status, ?string $note, ?int $changedBy): void
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO lead_status_history (lead_id, status, note, changed_by) VALUES (:lead_id, :status, :note, :changed_by)'
        );
        $stmt->execute([
            'lead_id' => $leadId,
            'status' => $status,
            'note' => $note,
            'changed_by' => $changedBy,
        ]);
    }

    /** @return array<int, array<string, mixed>> */
    public static function forLead(int $leadId): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT h.*, a.name AS admin_name FROM lead_status_history h
             LEFT JOIN admins a ON a.id = h.changed_by
             WHERE h.lead_id = :lead_id
             ORDER BY h.created_at ASC'
        );
        $stmt->execute(['lead_id' => $leadId]);

        return $stmt->fetchAll();
    }
}
