<?php
declare(strict_types=1);

namespace FoxitiPortal\Models;

use FoxitiPortal\Core\Database;

final class Marketplace
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function getAllModules(): array
    {
        return $this->db->query("SELECT * FROM marketplace_modules ORDER BY name ASC")->fetchAll();
    }

    public function getModuleBySlug(string $slug): ?array
    {
        $row = $this->db->query("SELECT * FROM marketplace_modules WHERE slug = ?", [$slug])->fetch();
        return $row ?: null;
    }

    public function installModule(int $organizationId, int $moduleId, float $price): bool
    {
        // রেকর্ড তৈরি
        $this->db->query(
            "INSERT INTO marketplace_orders (organization_id, module_id, price_paid, status, created_at)
             VALUES (?, ?, ?, 'completed', NOW())",
            [$organizationId, $moduleId, $price]
        );

        // ইন্সটলড ফ্ল্যাগ আপডেট
        $this->db->query("UPDATE marketplace_modules SET is_installed = 1 WHERE id = ?", [$moduleId]);

        return true;
    }
}
