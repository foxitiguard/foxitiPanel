<?php
declare(strict_types=1);

namespace FoxitiPortal\Models;

use FoxitiPortal\Core\Model;

final class MembershipCard extends Model
{
    public function getAll(int $organizationId): array
    {
        return $this->db->query(
            "SELECT c.*, m.member_id, m.first_name, m.last_name, cat.name AS category_name
             FROM membership_cards c
             JOIN membership_members m ON m.id = c.member_id
             LEFT JOIN membership_categories cat ON cat.id = m.category_id
             WHERE c.organization_id = ? AND c.deleted_at IS NULL ORDER BY c.id DESC",
            [$organizationId]
        )->fetchAll();
    }

    public function find(int $organizationId, int $id): ?array
    {
        $stmt = $this->db->query(
            "SELECT c.*, m.member_id, m.first_name, m.last_name, m.email, m.phone, m.gender,
                    m.date_of_birth, m.address, m.city, m.country, m.photo_path, m.joined_at, m.expires_at, m.status AS member_status,
                    cat.name AS category_name, cat.color_code AS category_color, cat.benefits AS category_benefits
             FROM membership_cards c
             JOIN membership_members m ON m.id = c.member_id
             LEFT JOIN membership_categories cat ON cat.id = m.category_id
             WHERE c.organization_id = ? AND c.id = ? AND c.deleted_at IS NULL",
            [$organizationId, $id]
        );
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function findByNumber(string $cardNumber): ?array
    {
        $stmt = $this->db->query(
            "SELECT c.*, m.member_id, m.first_name, m.last_name, m.email, m.phone, m.status AS member_status, m.joined_at, m.expires_at,
                    cat.name AS category_name, cat.color_code AS category_color, cat.benefits AS category_benefits
             FROM membership_cards c
             JOIN membership_members m ON m.id = c.member_id
             LEFT JOIN membership_categories cat ON cat.id = m.category_id
             WHERE c.card_number = ?",
            [$cardNumber]
        );
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function create(int $organizationId, array $data): int
    {
        $this->db->query(
            "INSERT INTO membership_cards
                (organization_id, member_id, card_number, front_pdf_path, back_pdf_path, qr_code_path, status, issued_at, renewed_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $organizationId,
                $data['member_id'],
                $data['card_number'],
                $data['front_pdf_path'] ?? null,
                $data['back_pdf_path'] ?? null,
                $data['qr_code_path'] ?? null,
                $data['status'] ?? 'active',
                $data['issued_at'] ?? date('Y-m-d'),
                $data['renewed_at'] ?? null,
            ]
        );
        return (int)$this->db->lastInsertId();
    }

    public function updatePaths(int $organizationId, int $id, array $paths): void
    {
        $this->db->query(
            "UPDATE membership_cards SET front_pdf_path = ?, back_pdf_path = ?, qr_code_path = ?, updated_at = CURRENT_TIMESTAMP
             WHERE organization_id = ? AND id = ?",
            [$paths['front_pdf_path'] ?? null, $paths['back_pdf_path'] ?? null, $paths['qr_code_path'] ?? null, $organizationId, $id]
        );
    }

    public function updateStatus(int $organizationId, int $id, string $status): void
    {
        $this->db->query(
            "UPDATE membership_cards SET status = ?, updated_at = CURRENT_TIMESTAMP WHERE organization_id = ? AND id = ?",
            [$status, $organizationId, $id]
        );
    }

    public function softDelete(int $organizationId, int $id): void
    {
        $this->db->query("UPDATE membership_cards SET deleted_at = CURRENT_TIMESTAMP, status='cancelled' WHERE organization_id = ? AND id = ?", [$organizationId, $id]);
    }

    public function findByMember(int $organizationId, int $memberId): ?array
    {
        $stmt = $this->db->query(
            "SELECT * FROM membership_cards WHERE organization_id = ? AND member_id = ? AND deleted_at IS NULL ORDER BY id DESC LIMIT 1",
            [$organizationId, $memberId]
        );
        $result = $stmt->fetch();
        return $result ?: null;
    }
}
