<?php
declare(strict_types=1);

namespace FoxitiPortal\Controllers;

use FoxitiPortal\Core\Database;
use FoxitiPortal\Core\View;
use FoxitiPortal\Models\Invoice;
use FoxitiPortal\Core\Container;

final class InvoiceController
{
    private Container $container;

    public function __construct(Container $container)
    {
        $this->container = $container;
    }

    public function show(int $id): void
    {
        $db = $this->container->get('db');
        $invoiceModel = new Invoice($db);
        $invoice = $invoiceModel->getById($id);

        if (!$invoice) {
            http_response_code(404);
            echo "Invoice not found";
            return;
        }

        $items = $invoiceModel->getItems($id);
        View::render('client.invoice', ['invoice' => $invoice, 'items' => $items]);
    }
}
