<?php
declare(strict_types=1);

namespace FoxitiPortal\Models;

use FoxitiPortal\Core\Model;

final class Subscription extends Model
{
    public function getById(int $id): ?array
    {
        return $this->db->query("SELECT * FROM subscriptions WHERE id = ?", [$id])->fetch() ?: null;
    }

    public function getByUserId(int $userId): array
    {
        return $this->db->query("SELECT * FROM subscriptions WHERE user_id = ?", [$userId])->fetchAll();
    }

    public function create(int $userId, int $planId, string $status = 'active', string $gateway = 'stripe', string $gatewaySubscriptionId = '', string $currency = 'USD', ?string $currentPeriodEnd = null): int
    {
        $createdAt = date('Y-m-d H:i:s');
        $db->query(
            "INSERT INTO subscriptions (user_id, plan_id, status, gateway, gateway_subscription_id, currency, current_period_end, created_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
            [$userId, $planId, $status, $gateway, $gatewaySubscriptionId, $currency, $currentPeriodEnd, $createdAt]
        );
        return $db->lastInsertId();
    }

    public function updateStatus(int $id, string $status): bool
    {
        return $this->db->query("UPDATE subscriptions SET status = ? WHERE id = ?", [$status, $id])->rowCount() > 0;
    }

    public function cancel(int $id): bool
    {
        return $this->updateStatus($id, 'cancelled');
    }

    public function reactivate(int $id): bool
    {
        return $this->updateStatus($id, 'active');
    }
}