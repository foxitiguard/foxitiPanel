<?php
declare(strict_types=1);

namespace FoxitiPortal\Services;

use FoxitiPortal\Models\Transaction;

final class PaymentService
{
    private Transaction $transactionModel;

    public function __construct(Transaction $transactionModel)
    {
        $this->transactionModel = $transactionModel;
    }

    public function processTransaction(int $invoiceId, string $gateway, string $transactionId, float $amount, string $currency = 'USD', string $status = 'pending'): Transaction
    {
        return $this->transactionModel->create($invoiceId, $gateway, $transactionId, $amount, $currency, $status);
    }

    public function getTransactionHistory(int $invoiceId): array
    {
        return $this->transactionModel->getByInvoiceId($invoiceId);
    }
}
