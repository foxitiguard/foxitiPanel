<?php
declare(strict_types=1);

namespace FoxitiPortal\Models;

use FoxitiPortal\Core\Model;

final class MembershipCategory extends Model
{
    public function getAll(int $organizationId): array
    {
        return $this->db->query(
            "SELECT * FROM membership_categories WHERE organization_id = ? AND deleted_at IS NULL ORDER BY name",
            [$organizationId]
        )->fetchAll();
    }

    public function find(int $organizationId, int $id): ?array
    {
        $stmt = $this->db->query(
            "SELECT * FROM membership_categories WHERE organization_id = ? AND id = ? AND deleted_at IS NULL",
            [$organizationId, $id]
        );
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function findBySlug(int $organizationId, string $slug): ?array
    {
        $stmt = $this->db->query(
            "SELECT * FROM membership_categories WHERE organization_id = ? AND slug = ? AND deleted_at IS NULL",
            [$organizationId, $slug]
        );
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function create(int $organizationId, array $data): int
    {
        $this->db->query(
            "INSERT INTO membership_categories
                (organization_id, name, slug, description, benefits, price, validity_months, color_code, is_active)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $organizationId,
                $data['name'],
                $data['slug'],
                $data['description'] ?? null,
                json_encode($data['benefits'] ?? []),
                $data['price'] ?? 0.00,
                $data['validity_months'] ?? 12,
                $data['color_code'] ?? '#dc2626',
                $data['is_active'] ?? 1,
            ]
        );
        return (int)$this->db->lastInsertId();
    }

    public function update(int $organizationId, int $id, array $data): void
    {
        $this->db->query(
            "UPDATE membership_categories SET name = ?, slug = ?, description = ?, benefits = ?, price = ?,
             validity_months = ?, color_code = ?, is_active = ?, updated_at = CURRENT_TIMESTAMP
             WHERE organization_id = ? AND id = ?",
            [
                $data['name'],
                $data['slug'],
                $data['description'] ?? null,
                json_encode($data['benefits'] ?? []),
                $data['price'] ?? 0.00,
                $data['validity_months'] ?? 12,
                $data['color_code'] ?? '#dc2626',
                $data['is_active'] ?? 1,
                $organizationId,
                $id,
            ]
        );
    }

    public function softDelete(int $organizationId, int $id): void
    {
        $this->db->query(
            "UPDATE membership_categories SET deleted_at = CURRENT_TIMESTAMP WHERE organization_id = ? AND id = ?",
            [$organizationId, $id]
        );
    }
}
