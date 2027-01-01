<?php
declare(strict_types=1);

namespace FoxitiPortal\Models;

use FoxitiPortal\Core\Model;

final class MembershipOffer extends Model
{
    public function getAll(int $organizationId): array
    {
        return $this->db->query(
            "SELECT o.*, p.name AS partner_name FROM membership_offers o
             JOIN membership_partners p ON p.id = o.partner_id
             WHERE o.organization_id = ? AND o.deleted_at IS NULL ORDER BY o.id DESC",
            [$organizationId]
        )->fetchAll();
    }

    public function getActive(int $organizationId): array
    {
        return $this->db->query(
            "SELECT o.*, p.name AS partner_name, p.logo_path AS partner_logo FROM membership_offers o
             JOIN membership_partners p ON p.id = o.partner_id
             WHERE o.organization_id = ? AND o.deleted_at IS NULL AND o.is_active = 1
               AND o.valid_from <= CURDATE() AND o.valid_to >= CURDATE()
             ORDER BY o.valid_to ASC",
            [$organizationId]
        )->fetchAll();
    }

    public function find(int $organizationId, int $id): ?array
    {
        $stmt = $this->db->query(
            "SELECT o.*, p.name AS partner_name FROM membership_offers o
             JOIN membership_partners p ON p.id = o.partner_id
             WHERE o.organization_id = ? AND o.id = ? AND o.deleted_at IS NULL",
            [$organizationId, $id]
        );
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function create(int $organizationId, array $data): int
    {
        $this->db->query(
            "INSERT INTO membership_offers
                (organization_id, partner_id, title, description, discount_type, discount_value, min_spend, max_discount, valid_from, valid_to, terms, is_active)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $organizationId,
                $data['partner_id'],
                $data['title'],
                $data['description'] ?? null,
                $data['discount_type'] ?? 'percent',
                $data['discount_value'] ?? 0.00,
                $data['min_spend'] ?? null,
                $data['max_discount'] ?? null,
                $data['valid_from'],
                $data['valid_to'],
                $data['terms'] ?? null,
                $data['is_active'] ?? 1,
            ]
        );
        return (int)$this->db->lastInsertId();
    }

    public function update(int $organizationId, int $id, array $data): void
    {
        $this->db->query(
            "UPDATE membership_offers SET partner_id = ?, title = ?, description = ?, discount_type = ?,
             discount_value = ?, min_spend = ?, max_discount = ?, valid_from = ?, valid_to = ?, terms = ?,
             is_active = ?, updated_at = CURRENT_TIMESTAMP
             WHERE organization_id = ? AND id = ?",
            [
                $data['partner_id'],
                $data['title'],
                $data['description'] ?? null,
                $data['discount_type'] ?? 'percent',
                $data['discount_value'] ?? 0.00,
                $data['min_spend'] ?? null,
                $data['max_discount'] ?? null,
                $data['valid_from'],
                $data['valid_to'],
                $data['terms'] ?? null,
                $data['is_active'] ?? 1,
                $organizationId,
                $id,
            ]
        );
    }

    public function softDelete(int $organizationId, int $id): void
    {
        $this->db->query(
            "UPDATE membership_offers SET deleted_at = CURRENT_TIMESTAMP WHERE organization_id = ? AND id = ?",
            [$organizationId, $id]
        );
    }
}
