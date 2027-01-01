<?php
declare(strict_types=1);

namespace FoxitiPortal\Models;

use FoxitiPortal\Core\Database;

final class Setting
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function set(int $organizationId, string $key, string $value): void
    {
        $this->db->query(
            "INSERT INTO system_settings (organization_id, setting_key, setting_value)
             VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), updated_at = NOW()",
            [$organizationId, $key, $value]
        );
    }

    public function get(int $organizationId, string $key, $default = null): ?string
    {
        $row = $this->db->query(
            "SELECT setting_value FROM system_settings WHERE organization_id = ? AND setting_key = ?",
            [$organizationId, $key]
        )->fetch();

        return $row ? (string) $row['setting_value'] : $default;
    }

    public function getAll(int $organizationId): array
    {
        $rows = $this->db->query(
            "SELECT setting_key, setting_value FROM system_settings WHERE organization_id = ?",
            [$organizationId]
        )->fetchAll();

        $settings = [];
        foreach ($rows as $row) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        return $settings;
    }
}
