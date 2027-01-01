<?php
declare(strict_types=1);

namespace FoxitiPortal\Models;

use FoxitiPortal\Core\Model;
use FoxitiPortal\Core\Database;

final class Cart extends Model
{
    private int $organizationId;

    public function __construct(Database $db, int $organizationId)
    {
        parent::__construct($db);
        $this->organizationId = $organizationId;
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function addItem(int $productId, int $pricingId, int $quantity = 1, ?string $domain = null): void
    {
        $key = $productId . '_' . $pricingId . '_' . ($domain ?? '');
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // Fetch product & pricing details
        $stmt = $this->db->query("SELECT p.name, pr.price FROM products p JOIN pricing pr ON pr.product_id = p.id WHERE p.id = ? AND pr.id = ?", [$productId, $pricingId]);
        $itemDetails = $stmt->fetch();

        if ($itemDetails) {
            $_SESSION['cart'][$key] = [
                'product_id' => $productId,
                'pricing_id' => $pricingId,
                'name' => $itemDetails['name'],
                'amount' => (float)$itemDetails['price'],
                'quantity' => $quantity,
                'domain' => $domain
            ];
        }
    }

    public function getItems(): array
    {
        return $_SESSION['cart'] ?? [];
    }

    public function calculateTotal(): float
    {
        $total = 0.00;
        foreach ($this->getItems() as $item) {
            $total += (float)$item['amount'] * (int)($item['quantity'] ?? 1);
        }
        return $total;
    }

    public function clear(): void
    {
        unset($_SESSION['cart']);
        unset($_SESSION['applied_coupon']);
    }
}
