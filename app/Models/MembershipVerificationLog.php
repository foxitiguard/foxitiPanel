<?php
declare(strict_types=1);

namespace FoxitiPortal\Models;

use FoxitiPortal\Core\Model;

final class MembershipVerificationLog extends Model
{
    public function log(
        int $organizationId,
        ?int $cardId,
        ?int $tokenId,
        ?int $memberId,
        string $status,
        ?string $verifiedBy = null,
        ?string $ipAddress = null,
        ?string $userAgent = null
    ): int {
        $this->db->query(
            "INSERT INTO membership_verification_logs
                (organization_id, card_id, token_id, member_id, status, verified_by, ip_address, user_agent)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
            [$organizationId, $cardId, $tokenId, $memberId, $status, $verifiedBy, $ipAddress, $userAgent]
        );
        return (int)$this->db->lastInsertId();
    }

    public function getRecent(int $organizationId, int $limit = 100): array
    {
        return $this->db->query(
            "SELECT v.*, m.member_id AS member_code, m.first_name, m.last_name, c.card_number
             FROM membership_verification_logs v
             LEFT JOIN membership_members m ON m.id = v.member_id
             LEFT JOIN membership_cards c ON c.id = v.card_id
             WHERE v.organization_id = ? ORDER BY v.verified_at DESC LIMIT ?",
            [$organizationId, $limit]
        )->fetchAll();
    }

    public function countByStatus(int $organizationId): array
    {
        $rows = $this->db->query(
            "SELECT status, COUNT(*) AS count FROM membership_verification_logs WHERE organization_id = ? GROUP BY status",
            [$organizationId]
        )->fetchAll();
        $out = ['active' => 0, 'expired' => 0, 'suspended' => 0, 'cancelled' => 0, 'not_found' => 0];
        foreach ($rows as $r) {
            $out[$r['status']] = (int)$r['count'];
        }
        return $out;
    }
}
