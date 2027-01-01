<?php
declare(strict_types=1);

namespace FoxitiPortal\Models;

use FoxitiPortal\Core\Model;

final class MembershipMember extends Model
{
    public function getAll(int $organizationId, int $limit = 200): array
    {
        return $this->db->query(
            "SELECT m.*, c.name AS category_name FROM membership_members m
             LEFT JOIN membership_categories c ON c.id = m.category_id
             WHERE m.organization_id = ? AND m.deleted_at IS NULL ORDER BY m.id DESC LIMIT ?",
            [$organizationId, $limit]
        )->fetchAll();
    }

    public function find(int $organizationId, int $id): ?array
    {
        $stmt = $this->db->query(
            "SELECT m.*, c.name AS category_name, c.color_code AS category_color FROM membership_members m
             LEFT JOIN membership_categories c ON c.id = m.category_id
             WHERE m.organization_id = ? AND m.id = ? AND m.deleted_at IS NULL",
            [$organizationId, $id]
        );
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function findByMemberId(int $organizationId, string $memberId): ?array
    {
        $stmt = $this->db->query(
            "SELECT * FROM membership_members WHERE organization_id = ? AND member_id = ? AND deleted_at IS NULL",
            [$organizationId, $memberId]
        );
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function create(int $organizationId, array $data): int
    {
        $this->db->query(
            "INSERT INTO membership_members
                (organization_id, member_id, category_id, first_name, last_name, email, phone, gender, date_of_birth, address, city, postal_code, country, photo_path, status, joined_at, expires_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $organizationId,
                $data['member_id'],
                $data['category_id'],
                $data['first_name'],
                $data['last_name'],
                $data['email'] ?? null,
                $data['phone'] ?? null,
                $data['gender'] ?? null,
                $data['date_of_birth'] ?? null,
                $data['address'] ?? null,
                $data['city'] ?? null,
                $data['postal_code'] ?? null,
                $data['country'] ?? 'Bangladesh',
                $data['photo_path'] ?? null,
                $data['status'] ?? 'active',
                $data['joined_at'],
                $data['expires_at'],
            ]
        );
        return (int)$this->db->lastInsertId();
    }

    public function update(int $organizationId, int $id, array $data): void
    {
        $this->db->query(
            "UPDATE membership_members SET category_id = ?, first_name = ?, last_name = ?, email = ?, phone = ?,
             gender = ?, date_of_birth = ?, address = ?, city = ?, postal_code = ?, country = ?, photo_path = ?,
             status = ?, joined_at = ?, expires_at = ?, updated_at = CURRENT_TIMESTAMP
             WHERE organization_id = ? AND id = ?",
            [
                $data['category_id'],
                $data['first_name'],
                $data['last_name'],
                $data['email'] ?? null,
                $data['phone'] ?? null,
                $data['gender'] ?? null,
                $data['date_of_birth'] ?? null,
                $data['address'] ?? null,
                $data['city'] ?? null,
                $data['postal_code'] ?? null,
                $data['country'] ?? 'Bangladesh',
                $data['photo_path'] ?? null,
                $data['status'] ?? 'active',
                $data['joined_at'],
                $data['expires_at'],
                $organizationId,
                $id,
            ]
        );
    }

    public function softDelete(int $organizationId, int $id): void
    {
        $this->db->query(
            "UPDATE membership_members SET deleted_at = CURRENT_TIMESTAMP, status = 'cancelled' WHERE organization_id = ? AND id = ?",
            [$organizationId, $id]
        );
    }

    public function stats(int $organizationId): array
    {
        $total = (int)$this->db->query("SELECT COUNT(*) c FROM membership_members WHERE organization_id = ? AND deleted_at IS NULL", [$organizationId])->fetch()['c'];
        $active = (int)$this->db->query("SELECT COUNT(*) c FROM membership_members WHERE organization_id = ? AND deleted_at IS NULL AND status='active' AND expires_at >= CURDATE()", [$organizationId])->fetch()['c'];
        $expired = (int)$this->db->query("SELECT COUNT(*) c FROM membership_members WHERE organization_id = ? AND deleted_at IS NULL AND (status='expired' OR expires_at < CURDATE())", [$organizationId])->fetch()['c'];
        $suspended = (int)$this->db->query("SELECT COUNT(*) c FROM membership_members WHERE organization_id = ? AND deleted_at IS NULL AND status='suspended'", [$organizationId])->fetch()['c'];
        $cards = (int)$this->db->query("SELECT COUNT(*) c FROM membership_cards WHERE organization_id = ?", [$organizationId])->fetch()['c'];
        return ['total' => $total, 'active' => $active, 'expired' => $expired, 'suspended' => $suspended, 'cards' => $cards];
    }
}
