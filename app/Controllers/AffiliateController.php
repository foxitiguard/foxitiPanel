<?php
declare(strict_types=1);

namespace FoxitiPortal\Controllers;

use FoxitiPortal\Core\Database;
use FoxitiPortal\Core\View;
use FoxitiPortal\Security\Csrf;
use FoxitiPortal\Models\Affiliate;
use FoxitiPortal\Core\Container;

final class AffiliateController
{
    private Container $container;

    public function __construct(Container $container)
    {
        $this->container = $container;
    }

    public function dashboard(): void
    {
        $db = $this->container->get('db');
        $userId = $_SESSION['user_id'] ?? 1;
        $affiliateModel = new Affiliate($db);
        $affiliate = $affiliateModel->getOrCreateForUser((int)$userId);

        $referrals = $db->query(
            "SELECT r.*, u.email AS referred_email FROM referrals r JOIN users u ON u.id = r.referred_user_id WHERE r.affiliate_id = ? ORDER BY r.created_at DESC",
            [$affiliate['id']]
        )->fetchAll();

        View::render('client.affiliate', ['affiliate' => $affiliate, 'referrals' => $referrals]);
    }

    public function withdraw(): void
    {
        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            http_response_code(419);
            echo 'CSRF token mismatch';
            exit;
        }
        $db = $this->container->get('db');
        $userId = $_SESSION['user_id'] ?? 1;
        $affiliateModel = new Affiliate($db);
        $affiliate = $affiliateModel->getOrCreateForUser((int)$userId);

        $amount = (float)($_POST['amount'] ?? 0);
        if ($amount > 0 && $amount <= (float)$affiliate['balance']) {
            $db->query("UPDATE affiliates SET balance = balance - ? WHERE id = ?", [$amount, $affiliate['id']]);
            $db->query(
                "INSERT INTO referrals (affiliate_id, referred_user_id, commission_amount, status) VALUES (?, ?, ?, 'pending')",
                [$affiliate['id'], (int)$userId, -$amount]
            );
        }
        header('Location: /affiliate');
        exit;
    }
}
