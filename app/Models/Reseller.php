<?php
declare(strict_types=1);

namespace FoxitiPortal\Models;

use FoxitiPortal\Core\Model;

final class Reseller extends Model
{
    public function getByOrganization(int $organizationId): array
    {
        return $this->db->query(
            "SELECT * FROM reseller_plans WHERE organization_id = ? AND is_active = 1",
            [$organizationId]
        )->fetchAll();
    }

    public function getPlanById(int $planId): ?array
    {
        return $this->db->query("SELECT * FROM reseller_plans WHERE id = ?", [$planId])->fetch() ?: null;
    }

    public function createPlan(int $organizationId, string $name, string $description, float $price, float $commissionRate = 0.00): int
    {
        $db = $this->db;
        $db->query(
            "INSERT INTO reseller_plans (organization_id, name, description, price, commission_rate, is_active)
             VALUES (?, ?, ?, ?, 1, 1)",
            [$organizationId, $name, $description, $price]
        );
        return $db->lastInsertId();
    }

    public function updatePlan(int $planId, string $name, string $description, float $price, float $commissionRate, bool $isActive): bool
    {
        return $this->db->query(
            "UPDATE reseller_plans SET name = ?, description = ?, price = ?, commission_rate = ?, is_active = ? WHERE id = ?",
            [$name, $description, $price, $commissionRate, $isActive ? 1 : 0, $planId]
        )->rowCount() > 0;
    }

    public function createOrder(int $organizationId, int $userId, int $planId, float $pricePaid): int
    {
        $db = $this->db;
        $db->query(
            "INSERT INTO reseller_orders (organization_id, user_id, reseller_plan_id, status, price_paid, start_date)
             VALUES (?, ?, ?, 'pending', ?, CURDATE())",
            [$organizationId, $userId, $planId, $pricePaid]
        );
        return $db->lastInsertId();
    }

    public function getOrdersByUser(int $userId): array
    {
        return $this->db->query(
            "SELECT * FROM reseller_orders WHERE user_id = ? ORDER BY created_at DESC",
            [$userId]
        )->fetchAll();
    }

    public function getEarningsSummary(int $organizationId): array
    {
        $db = $this->db;
        $total = $db->query(
            "SELECT COALESCE(SUM(price_paid), 0) as total FROM reseller_orders WHERE organization_id = AND status = 'active'"
        )->fetch();

        $pending = $db->query(
            "SELECT COALESCE(SUM(price_paid), 0) as total FROM reseller_orders WHERE organization_id = AND status = 'pending'"
        )->fetch();

        return [
            'total_earnings' => (float)($total['total'] ?? 0),
            'pending_earnings' => (float)($pending['total'] ?? 0),
        ];
    }
}