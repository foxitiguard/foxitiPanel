<?php
declare(strict_types=1);

namespace FoxitiPortal\Models;

use FoxitiPortal\Core\Model;

final class Affiliate extends Model
{
    public function getOrCreateForUser(int $userId): array
    {
        $stmt = $this->db->query("SELECT * FROM affiliates WHERE user_id = ?", [$userId]);
        $affiliate = $stmt->fetch();
        if (!$affiliate) {
            $code = 'REF' . strtoupper(substr(md5((string)$userId . time()), 0, 6));
            $this->db->query("INSERT INTO affiliates (user_id, referral_code, balance) VALUES (?, ?, 0.00)", [$userId, $code]);
            $stmt = $this->db->query("SELECT * FROM affiliates WHERE user_id = ?", [$userId]);
            $affiliate = $stmt->fetch();
        }
        return $affiliate;
    }

    public function recordReferral(int $affiliateId, int $referredUserId, float $amount): void
    {
        $commission = $amount * 0.10; // 10% commission
        $this->db->query(
            "INSERT INTO referrals (affiliate_id, referred_user_id, commission_amount, status) VALUES (?, ?, ?, 'approved')",
            [$affiliateId, $referredUserId, $commission]
        );
        $this->db->query("UPDATE affiliates SET balance = balance + ? WHERE id = ?", [$commission, $affiliateId]);
    }
}
