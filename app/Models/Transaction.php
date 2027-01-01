<?php
declare(strict_types=1);

namespace FoxitiPortal\Models;

use FoxitiPortal\Core\Model;

final class Transaction extends Model
{
    public function getById(int $id): ?array
    {
        return $this->db->query("SELECT * FROM transactions WHERE id = ?", [$id])->fetch() ?: null;
    }

    public function getByInvoiceId(int $invoiceId): array
    {
        return $this->db->query("SELECT * FROM transactions WHERE invoice_id = ?", [$invoiceId])->fetchAll();
    }

    public function create(int $invoiceId, string $gateway, string $transactionId, float $amount, string $currency = 'USD', string $status = 'pending'): int
    {
        $due = date('Y-m-d H:i:s');
        $db->query(
            "INSERT INTO transactions (invoice_id, gateway, transaction_id, amount, currency, status, created_at)
             VALUES (?, ?, ?, ?, ?, ?, ?)",
            [$invoiceId, $gateway, $transactionId, $amount, $currency, $status, $due]
        );
        return $db->lastInsertId();
    }
}
