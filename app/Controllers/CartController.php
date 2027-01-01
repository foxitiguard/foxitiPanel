<?php
declare(strict_types=1);

namespace FoxitiPortal\Controllers;

use FoxitiPortal\Core\Database;
use FoxitiPortal\Core\View;
use FoxitiPortal\Security\Csrf;
use FoxitiPortal\Models\Cart;
use FoxitiPortal\Models\Product;
use FoxitiPortal\Core\Container;

final class CartController
{
    private Container $container;

    public function __construct(Container $container)
    {
        $this->container = $container;
    }

    public function index(): void
    {
        $db = $this->container->get('db');
        $organizationId = $_SESSION['organization_id'] ?? 1;
        $cart = new Cart($db, $organizationId);
        $products = (new Product($db))->getAll();
        View::render('cart.index', ['products' => $products, 'cart' => $cart]);
    }

    public function add(): void
    {
        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            http_response_code(419);
            echo 'CSRF token mismatch';
            exit;
        }
        $db = $this->container->get('db');
        $organizationId = $_SESSION['organization_id'] ?? 1;
        $cart = new Cart($db, $organizationId);
        $productId = (int)($_POST['product_id'] ?? 0);
        $pricingId = (int)($_POST['pricing_id'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 1);
        $domain = $_POST['domain'] ?? null;

        if ($productId > 0 && $pricingId > 0) {
            $cart->addItem($productId, $pricingId, $quantity, $domain);
        }

        header('Location: /cart');
        exit;
    }

    public function remove(): void
    {
        $db = $this->container->get('db');
        $organizationId = $_SESSION['organization_id'] ?? 1;
        $cart = new Cart($db, $organizationId);
        $cart->clear();

        header('Location: /cart');
        exit;
    }

    public function applyCoupon(): void
    {
        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            http_response_code(419);
            echo 'CSRF token mismatch';
            exit;
        }
        $db = $this->container->get('db');
        $code = trim($_POST['coupon_code'] ?? '');
        $couponModel = new \FoxitiPortal\Models\Coupon($db);
        $coupon = $couponModel->findByCode($code);

        if ($coupon) {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            $_SESSION['applied_coupon'] = $coupon;
        }

        header('Location: /cart');
        exit;
    }

    public function checkout(): void
    {
        $db = $this->container->get('db');
        $organizationId = $_SESSION['organization_id'] ?? 1;
        $cart = new Cart($db, $organizationId);

        $orderId = $this->createOrder($db, $organizationId, $cart);
        $cart->clear();

        header("Location: /invoice/$orderId");
        exit;
    }

    private function createOrder(Database $db, int $organizationId, Cart $cart): int
    {
        $clientId = $_SESSION['user_id'] ?? 1;

        $db->query(
            "INSERT INTO orders (organization_id, client_id, status, total, currency, notes)
             VALUES (?, ?, 'pending', 0.00, 'USD', 'Cart checkout')",
            [$organizationId, $clientId]
        );
        $orderId = $db->lastInsertId();

        $products = $cart->getItems();
        $total = 0.00;
        foreach ($products as $item) {
            $db->query(
                "INSERT INTO order_items (order_id, product_id, pricing_id, domain, amount)
                 VALUES (?, ?, ?, ?, ?)",
                [$orderId, $item['product_id'], $item['pricing_id'], $item['domain'] ?? '', $item['amount'] ?? 0.00]
            );
            $total += (float)$item['amount'];
        }

        $db->query("UPDATE orders SET total = ? WHERE id = ?", [$total, $orderId]);

        // Create Invoice
        $dueDate = date('Y-m-d', strtotime('+7 days'));
        $db->query(
            "INSERT INTO invoices (organization_id, client_id, order_id, status, subtotal, total, due_date)
             VALUES (?, ?, ?, 'unpaid', ?, ?, ?)",
            [$organizationId, $clientId, $orderId, $total, $total, $dueDate]
        );
        $invoiceId = $db->lastInsertId();

        foreach ($products as $item) {
            $db->query(
                "INSERT INTO invoice_items (invoice_id, description, amount)
                 VALUES (?, ?, ?)",
                [$invoiceId, 'Product Item', $item['amount'] ?? 0.00]
            );
        }

        return (int)$invoiceId;
    }
}
