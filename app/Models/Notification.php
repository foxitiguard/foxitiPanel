<?php
declare(strict_types=1);

namespace FoxitiPortal\Models;

use FoxitiPortal\Core\Database;

final class Notification
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function create(int $organizationId, ?int $userId, string $title, string $message, string $type = 'info'): int
    {
        $this->db->query(
            "INSERT INTO system_notifications (organization_id, user_id, title, message, type, created_at)
             VALUES (?, ?, ?, ?, ?, NOW())",
            [$organizationId, $userId, $title, $message, $type]
        );
        return (int) $this->db->lastInsertId();
    }

    public function getForUser(int $organizationId, int $userId, int $limit = 50): array
    {
        return $this->db->query(
            "SELECT * FROM system_notifications
             WHERE organization_id = ? AND (user_id = ? OR user_id IS NULL)
             ORDER BY created_at DESC LIMIT ?",
            [$organizationId, $userId, $limit]
        )->fetchAll();
    }

    public function markAsRead(int $id, int $organizationId): void
    {
        $this->db->query(
            "UPDATE system_notifications SET is_read = 1 WHERE id = ? AND organization_id = ?",
            [$id, $organizationId]
        );
    }
}
