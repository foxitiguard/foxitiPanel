<?php
declare(strict_types=1);

namespace FoxitiPortal\Models;

use FoxitiPortal\Core\Model;

final class Coupon extends Model
{
    public function findByCode(string $code): ?array
    {
        $stmt = $this->db->query(
            "SELECT * FROM coupons WHERE code = ? AND uses_left > 0 AND (expires_at IS NULL OR expires_at >= CURDATE())",
            [$code]
        );
        $coupon = $stmt->fetch();
        return $coupon ?: null;
    }

    public function decrementUse(int $id): void
    {
        $this->db->query("UPDATE coupons SET uses_left = uses_left - 1 WHERE id = ?", [$id]);
    }

    public function createCoupon(string $code, string $type, float $value, int $uses, ?string $expires): int
    {
        $this->db->query(
            "INSERT INTO coupons (code, discount_type, discount_value, uses_left, expires_at) VALUES (?, ?, ?, ?, ?)",
            [$code, $type, $value, $uses, $expires]
        );
        return (int)$this->db->lastInsertId();
    }
}
