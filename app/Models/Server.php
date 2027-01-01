<?php
declare(strict_types=1);

namespace FoxitiPortal\Models;

use FoxitiPortal\Core\Model;
use FoxitiPortal\Core\Database;

final class Server extends Model
{
    public function __construct(Database $db)
    {
        parent::__construct($db);
    }

    public static function all(Database $db, int $orgId): array
    {
        return $db->query("SELECT * FROM servers WHERE organization_id = ? ORDER BY id DESC", [$orgId])->fetchAll();
    }

    public function create(int $orgId, string $name, string $ip, string $type, string $status = 'active'): int
    {
        $this->db->query(
            "INSERT INTO servers (organization_id, name, ip_address, type, status) VALUES (?, ?, ?, ?, ?)",
            [$orgId, $name, $ip, $type, $status]
        );
        return (int)$this->db->lastInsertId();
    }

    public function updateStatus(int $id, string $status): void
    {
        $this->db->query("UPDATE servers SET status = ? WHERE id = ?", [$status, $id]);
    }

    public function delete(int $id, int $orgId): void
    {
        $this->db->query("DELETE FROM servers WHERE id = ? AND organization_id = ?", [$id, $orgId]);
    }
}
