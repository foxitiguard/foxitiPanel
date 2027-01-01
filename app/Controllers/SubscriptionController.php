<?php
declare(strict_types=1);

namespace FoxitiPortal\Controllers;

use FoxitiPortal\Core\Database;
use FoxitiPortal\Core\View;
use FoxitiPortal\Models\Subscription;
use FoxitiPortal\Core\Container;

final class SubscriptionController
{
    private Container $container;

    public function __construct(Container $container)
    {
        $this->container = $container;
    }

    public function index(): void
    {
        $db = $this->container->get('db');
        $userId = $_SESSION['user_id'] ?? 1;
        $subscriptions = (new Subscription($db))->getByUserId($userId);
        View::render('client.subscriptions', ['subscriptions' => $subscriptions]);
    }

    public function create(int $planId): void
    {
        $db = $this->container->get('db');
        $userId = $_SESSION['user_id'] ?? 1;

        $dueDate = date('Y-m-d', strtotime('+7 days'));
        $subscriptionId = (new Subscription($db))->create(
            $userId,
            $planId,
            'active',
            'stripe',
            '',
            'USD',
            $dueDate
        );

        header("Location: /subscription/$subscriptionId");
        exit;
    }

    public function show(int $id): void
    {
        $db = $this->container->get('db');
        $subscription = (new Subscription($db))->getById($id);

        if (!$subscription) {
            http_response_code(404);
            echo "Subscription not found";
            return;
        }

        View::render('client.subscription-detail', ['subscription' => $subscription]);
    }

    public function cancel(int $id): void
    {
        $db = $this->container->get('db');
        (new Subscription($db))->cancel($id);

        header("Location: /subscriptions");
        exit;
    }

    public function reactivate(int $id): void
    {
        $db = $this->container->get('db');
        (new Subscription($db))->reactivate($id);

        header("Location: /subscriptions");
        exit;
    }
}