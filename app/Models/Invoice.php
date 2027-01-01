<?php
declare(strict_types=1);

namespace FoxitiPortal\Models;

use FoxitiPortal\Core\Model;

final class Invoice extends Model
{
    public function getById(int $id): ?array
    {
        return $this->db->query("SELECT * FROM invoices WHERE id = ?", [$id])->fetch() ?: null;
    }

    public function getItems(int $invoiceId): array
    {
        return $this->db->query("SELECT * FROM invoice_items WHERE invoice_id = ?", [$invoiceId])->fetchAll();
    }
}
