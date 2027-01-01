<?php
declare(strict_types=1);

namespace FoxitiPortal\Models;

use FoxitiPortal\Core\Model;

final class MembershipCardToken extends Model
{
    public function findByToken(string $token): ?array
    {
        $stmt = $this->db->query(
            "SELECT t.*, c.member_id, c.card_number, c.status AS card_status, c.front_pdf_path, c.back_pdf_path,
                    m.status AS member_status, m.first_name, m.last_name, m.email, m.phone, m.gender, m.date_of_birth,
                    m.address, m.city, m.country, m.joined_at, m.expires_at, m.photo_path, m.category_id,
                    cat.name AS category_name, cat.color_code AS category_color, cat.benefits AS category_benefits,
                    cat.validity_months, cat.price
             FROM membership_card_tokens t
             JOIN membership_cards c ON c.id = t.card_id
             JOIN membership_members m ON m.id = c.member_id
             LEFT JOIN membership_categories cat ON cat.id = m.category_id
             WHERE t.token = ? AND t.revoked_at IS NULL AND (t.expires_at IS NULL OR t.expires_at > NOW())",
            [$token]
        );
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function create(int $organizationId, int $cardId, string $token, string $verificationUrl, ?string $expiresAt = null): int
    {
        $this->db->query(
            "INSERT INTO membership_card_tokens (organization_id, card_id, token, verification_url, expires_at) VALUES (?, ?, ?, ?, ?)",
            [$organizationId, $cardId, $token, $verificationUrl, $expiresAt]
        );
        return (int)$this->db->lastInsertId();
    }

    public function revokeByCard(int $organizationId, int $cardId): void
    {
        $this->db->query(
            "UPDATE membership_card_tokens SET revoked_at = CURRENT_TIMESTAMP WHERE organization_id = ? AND card_id = ? AND revoked_at IS NULL",
            [$organizationId, $cardId]
        );
    }

    public function listForCard(int $organizationId, int $cardId): array
    {
        return $this->db->query(
            "SELECT * FROM membership_card_tokens WHERE organization_id = ? AND card_id = ? ORDER BY created_at DESC LIMIT 20",
            [$organizationId, $cardId]
        )->fetchAll();
    }
}
