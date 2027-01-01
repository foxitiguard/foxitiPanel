<?php
declare(strict_types=1);

namespace FoxitiPortal\Models;

use FoxitiPortal\Core\Model;

final class MembershipNfcDevice extends Model
{
    public function findByUid(string $uid): ?array
    {
        $stmt = $this->db->query(
            "SELECT n.*, m.member_id, m.first_name, m.last_name, m.email, m.phone, m.status AS member_status, m.expires_at,
                    c.card_number, c.status AS card_status, cat.name AS category_name
             FROM membership_nfc_devices n
             JOIN membership_members m ON m.id = n.member_id
             LEFT JOIN membership_cards c ON c.member_id = m.id AND c.deleted_at IS NULL
             LEFT JOIN membership_categories cat ON cat.id = m.category_id
             WHERE n.nfc_uid = ? AND n.is_active = 1",
            [$uid]
        );
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function getForMember(int $organizationId, int $memberId): array
    {
        return $this->db->query(
            "SELECT * FROM membership_nfc_devices WHERE organization_id = ? AND member_id = ? ORDER BY id DESC",
            [$organizationId, $memberId]
        )->fetchAll();
    }

    public function register(int $organizationId, int $memberId, string $uid, ?string $deviceName = null): int
    {
        $this->db->query(
            "INSERT INTO membership_nfc_devices (organization_id, member_id, nfc_uid, device_name, is_active) VALUES (?, ?, ?, ?, 1)",
            [$organizationId, $memberId, $uid, $deviceName]
        );
        return (int)$this->db->lastInsertId();
    }

    public function disable(int $organizationId, int $id): void
    {
        $this->db->query(
            "UPDATE membership_nfc_devices SET is_active = 0 WHERE organization_id = ? AND id = ?",
            [$organizationId, $id]
        );
    }

    public function touchLastSeen(int $id): void
    {
        $this->db->query("UPDATE membership_nfc_devices SET last_seen_at = CURRENT_TIMESTAMP WHERE id = ?", [$id]);
    }

    public function getAll(int $organizationId): array
    {
        return $this->db->query(
            "SELECT n.*, m.member_id, m.first_name, m.last_name FROM membership_nfc_devices n
             JOIN membership_members m ON m.id = n.member_id
             WHERE n.organization_id = ? ORDER BY n.id DESC",
            [$organizationId]
        )->fetchAll();
    }
}
