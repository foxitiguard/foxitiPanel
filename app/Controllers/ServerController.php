<?php
declare(strict_types=1);

namespace FoxitiPortal\Controllers;

use FoxitiPortal\Core\Database;
use FoxitiPortal\Core\View;
use FoxitiPortal\Security\Csrf;
use FoxitiPortal\Models\Server;

final class ServerController
{
    private Database $db;

    public function __construct()
 {
        $this->db = new Database(require dirname(__DIR__, 2) . '/config/database.php');
    }

    public function adminIndex(): void
    {
        $orgId = $_SESSION['org_id'] ?? 1;
        $servers = Server::all($this->db, (int)$orgId);
        View::render('admin.servers', ['servers' => $servers]);
    }

    public function store(): void
    {
        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            http_response_code(419);
            echo 'CSRF token mismatch';
            exit;
        }

        $orgId = $_SESSION['org_id'] ?? 1;
        $server = new Server($this->db);
        $server->create(
            (int)$orgId,
            $_POST['name'],
            $_POST['ip_address'],
            $_POST['type'],
            $_POST['status'] ?? 'active'
        );

        header('Location: /admin/servers');
        exit;
    }

    public function updateStatus(string $id): void
    {
        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            http_response_code(419);
            echo 'CSRF token mismatch';
            exit;
        }

        $server = new Server($this->db);
        $server->updateStatus((int)$id, $_POST['status']);

        header('Location: /admin/servers');
        exit;
    }

    public function delete(string $id): void
    {
        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            http_response_code(419);
            echo 'CSRF token mismatch';
            exit;
        }

        $orgId = $_SESSION['org_id'] ?? 1;
        $server = new Server($this->db);
        $server->delete((int)$id, (int)$orgId);

        header('Location: /admin/servers');
        exit;
    }
}
