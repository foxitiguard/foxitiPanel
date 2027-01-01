<?php
declare(strict_types=1);

namespace FoxitiPortal\Controllers;

use FoxitiPortal\Core\View;
use FoxitiPortal\Core\Database;

final class AnalyticsController
{
    private Database $db;

    public function __construct()
    {
        $this->db = new Database(require dirname(__DIR__, 2) . '/config/database.php');
    }

    public function adminDashboard(): void
    {
        $stats = [
            'revenue_monthly' => $this->db->query("SELECT SUM(total) FROM invoices WHERE status = 'paid' AND created_at >= DATE_SUB(NOW(), INTERVAL 1 MONTH)")->fetchColumn(),
            'total_clients' => $this->db->query("SELECT COUNT(*) FROM users")->fetchColumn(),
            'active_services' => $this->db->query("SELECT COUNT(*) FROM subscriptions WHERE status = 'active'")->fetchColumn(),
            'pending_tickets' => $this->db->query("SELECT COUNT(*) FROM support_tickets WHERE status = 'open'")->fetchColumn()
        ];
        View::render('admin.analytics_dashboard', ['stats' => $stats]);
    }
}
