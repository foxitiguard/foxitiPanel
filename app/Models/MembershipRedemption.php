<?php
declare(strict_types=1);

namespace FoxitiPortal\Models;

use FoxitiPortal\Core\Model;

final class MembershipRedemption extends Model
{
    public function record(int $organizationId, int $memberId, int $offerId, ?string $notes = null, ?string $ipAddress = null): int
    {
        $this->db->query(
            "INSERT INTO membership_redemptions (organization_id, member_id, offer_id, notes, ip_address) VALUES (?, ?, ?, ?, ?)",
            [$organizationId, $memberId, $offerId, $notes, $ipAddress]
        );
        return (int)$this->db->lastInsertId();
    }

    public function getAll(int $organizationId, int $limit = 100): array
    {
        return $this->db->query(
            "SELECT r.*, m.member_id AS member_code, m.first_name, m.last_name, o.title AS offer_title, p.name AS partner_name
             FROM membership_redemptions r
             JOIN membership_members m ON m.id = r.member_id
             JOIN membership_offers o ON o.id = r.offer_id
             JOIN membership_partners p ON p.id = o.partner_id
             WHERE r.organization_id = ? ORDER BY r.redeemed_at DESC LIMIT ?",
            [$organizationId, $limit]
        )->fetchAll();
    }

    public function countByMember(int $organizationId, int $memberId): int
    {
        $stmt = $this->db->query(
            "SELECT COUNT(*) c FROM membership_redemptions WHERE organization_id = ? AND member_id = ?",
            [$organizationId, $memberId]
        );
        return (int)$stmt->fetch()['c'];
    }

    public function countByOffer(int $organizationId, int $offerId): int
    {
        $stmt = $this->db->query(
            "SELECT COUNT(*) c FROM membership_redemptions WHERE organization_id = ? AND offer_id = ?",
            [$organizationId, $offerId]
        );
        return (int)$stmt->fetch()['c'];
    }
}
