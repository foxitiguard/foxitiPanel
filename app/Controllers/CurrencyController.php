<?php
declare(strict_types=1);

namespace FoxitiPortal\Controllers;

use FoxitiPortal\Core\Database;
use FoxitiPortal\Core\View;
use FoxitiPortal\Security\Csrf;
use FoxitiPortal\Models\Currency;

final class CurrencyController
{
    private Database $db;

    public function __construct()
    {
        $this->db = new Database(require dirname(__DIR__, 2) . '/config/database.php');
    }

    public function adminIndex(): void
    {
        $currencies = Currency::all($this->db);
        View::render('admin.currencies', ['currencies' => $currencies]);
    }

    public function store(): void
    {
        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            http_response_code(419);
            echo 'CSRF token mismatch';
            exit;
        }

        $currency = new Currency($this->db);
        $currency->create(
            $_POST['code'],
            $_POST['name'],
            $_POST['symbol'],
            (float)($_POST['exchange_rate'] ?? 1.00)
        );

        header('Location: /admin/currencies');
        exit;
    }

    public function updateRate(string $id): void
    {
        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            http_response_code(419);
            echo 'CSRF token mismatch';
            exit;
        }

        $currency = new Currency($this->db);
        $currency->updateRate((int)$id, (float)($_POST['exchange_rate'] ?? 1.00));

        header('Location: /admin/currencies');
        exit;
    }

    public function setDefault(string $id): void
    {
        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            http_response_code(419);
            echo 'CSRF token mismatch';
            exit;
        }

        $currency = new Currency($this->db);
        $currency->setDefault((int)$id);

        header('Location: /admin/currencies');
        exit;
    }

    public function delete(string $id): void
    {
        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            http_response_code(419);
            echo 'CSRF token mismatch';
            exit;
        }

        $currency = new Currency($this->db);
        $currency->delete((int)$id);

        header('Location: /admin/currencies');
        exit;
    }
}
