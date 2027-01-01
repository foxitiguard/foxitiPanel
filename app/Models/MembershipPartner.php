<?php
declare(strict_types=1);

namespace FoxitiPortal\Models;

use FoxitiPortal\Core\Model;

final class MembershipPartner extends Model
{
    public function getAll(int $organizationId): array
    {
        return $this->db->query(
            "SELECT * FROM membership_partners WHERE organization_id = ? AND deleted_at IS NULL ORDER BY name",
            [$organizationId]
        )->fetchAll();
    }

    public function find(int $organizationId, int $id): ?array
    {
        $stmt = $this->db->query(
            "SELECT * FROM membership_partners WHERE organization_id = ? AND id = ? AND deleted_at IS NULL",
            [$organizationId, $id]
        );
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function create(int $organizationId, array $data): int
    {
        $this->db->query(
            "INSERT INTO membership_partners
                (organization_id, name, slug, logo_path, website, contact_email, contact_phone, address, is_active)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $organizationId,
                $data['name'],
                $data['slug'],
                $data['logo_path'] ?? null,
                $data['website'] ?? null,
                $data['contact_email'] ?? null,
                $data['contact_phone'] ?? null,
                $data['address'] ?? null,
                $data['is_active'] ?? 1,
            ]
        );
        return (int)$this->db->lastInsertId();
    }

    public function update(int $organizationId, int $id, array $data): void
    {
        $this->db->query(
            "UPDATE membership_partners SET name = ?, slug = ?, logo_path = ?, website = ?, contact_email = ?,
             contact_phone = ?, address = ?, is_active = ?, updated_at = CURRENT_TIMESTAMP
             WHERE organization_id = ? AND id = ?",
            [
                $data['name'],
                $data['slug'],
                $data['logo_path'] ?? null,
                $data['website'] ?? null,
                $data['contact_email'] ?? null,
                $data['contact_phone'] ?? null,
                $data['address'] ?? null,
                $data['is_active'] ?? 1,
                $organizationId,
                $id,
            ]
        );
    }

    public function softDelete(int $organizationId, int $id): void
    {
        $this->db->query(
            "UPDATE membership_partners SET deleted_at = CURRENT_TIMESTAMP WHERE organization_id = ? AND id = ?",
            [$organizationId, $id]
        );
    }
}
