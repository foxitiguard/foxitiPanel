<?php
declare(strict_types=1);

namespace FoxitiPortal\Models;

use FoxitiPortal\Core\Database;

final class AuditLog
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function log(int $organizationId, ?int $userId, string $action, ?string $description = null, ?string $ipAddress = null): void
    {
        $this->db->query(
            "INSERT INTO audit_logs (organization_id, user_id, action, description, ip_address, created_at)
             VALUES (?, ?, ?, ?, ?, NOW())",
            [$organizationId, $userId, $action, $description, $ipAddress]
        );
    }

    public function getLogs(int $organizationId, int $limit = 100): array
    {
        return $this->db->query(
            "SELECT * FROM audit_logs WHERE organization_id = ? ORDER BY created_at DESC LIMIT ?",
            [$organizationId, $limit]
        )->fetchAll();
    }
}
