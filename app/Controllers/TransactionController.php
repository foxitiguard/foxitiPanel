<?php
declare(strict_types=1);

namespace FoxitiPortal\Controllers;

use FoxitiPortal\Core\Database;
use FoxitiPortal\Core\View;
use FoxitiPortal\Models\Transaction;
use FoxitiPortal\Core\Container;

final class TransactionController
{
    private Container $container;

    public function __construct(Container $container)
    {
        $this->container = $container;
    }

    public function show(int $id): void
    {
        $db = $this->container->get('db');
        $transaction = (new Transaction($db))->getById($id);

        if (!$transaction) {
            http_response_code(404);
            echo "Transaction not found";
            return;
        }

        View::render('client.transaction', ['transaction' => $transaction]);
    }

    public function process(int $invoiceId): void
    {
        $db = $this->container->get('db');
        $transaction = (new Transaction($db));

        // Simulate payment processing
        $gateway = 'stripe';
        $transactionId = 'tx_' . uniqid();
        $invoice = $db->query("SELECT * FROM invoices WHERE id = ?", [$invoiceId])->fetch();

        $amount = (float)($invoice['total'] ?? 0);
        $status = 'success';

        $transaction->create($invoiceId, $gateway, $transactionId, $amount, 'USD', $status);

        // Update invoice status
        $db->query("UPDATE invoices SET status = 'paid', paid_at = NOW() WHERE id = ?", [$invoiceId]);

        header("Location: /invoice/$invoiceId");
        exit;
    }
}
