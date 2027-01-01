<?php
declare(strict_types=1);

namespace FoxitiPortal\Controllers;

use FoxitiPortal\Core\Database;
use FoxitiPortal\Core\View;
use FoxitiPortal\Security\Csrf;
use FoxitiPortal\Security\RateLimiter;
use FoxitiPortal\Models\Reseller;
use FoxitiPortal\Models\FusionPBX;
use FoxitiPortal\Models\SmsProvider;
use FoxitiPortal\Models\SmsMessage;
use FoxitiPortal\Models\Notification;
use FoxitiPortal\Models\AuditLog;
use FoxitiPortal\Models\Setting;
use FoxitiPortal\Models\Marketplace;

final class ClientPortalController
{
    private Database $db;

    public function __construct()
    {
        $this->db = new Database(require dirname(__DIR__, 2) . '/config/database.php');
    }

    private function requireCsrf(): void
    {
        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            http_response_code(419);
            echo 'CSRF token mismatch';
            exit;
        }
    }

    // Client Portal pages
    public function dashboard(): void
    {
        View::render('client.dashboard');
    }

    public function profile(): void
    {
        View::render('client.profile');
    }

    public function organization(): void
    {
        View::render('client.organization');
    }

    // Admin Panel pages
    public function adminDashboard(): void
    {
        View::render('admin.dashboard');
    }

    public function adminOrganizations(): void
    {
        View::render('admin.organizations');
    }

    public function adminClients(): void
    {
        View::render('admin.clients');
    }

    public function adminProducts(): void
    {
        View::render('admin.products');
    }

    public function adminOrders(): void
    {
        View::render('admin.orders');
    }

    public function adminInvoices(): void
    {
        View::render('admin.invoices');
    }

    public function adminTickets(): void
    {
        View::render('admin.tickets');
    }

    // API-style endpoints (AJAX-ready)
    public function getAccountBalance(): void
    {
        echo json_encode(['balance' => 100.00, 'currency' => 'USD']);
    }

    public function getLoginHistory(): void
    {
        echo json_encode(['history' => []]);
    }

    public function getServiceHistory(): void
    {
        echo json_encode(['services' => []]);
    }

    public function checkProvisioningStatus(): void
    {
        echo json_encode(['status' => 'active']);
    }

    public function getOrders(): void
    {
        echo json_encode(['orders' => []]);
    }

    public function getInvoices(): void
    {
        echo json_encode(['invoices' => []]);
    }

    public function getTickets(): void
    {
        echo json_encode(['tickets' => []]);
    }

    public function getProducts(): void
    {
        echo json_encode(['products' => []]);
    }

    // Phase 6: Hosting, VPS, Domain & DNS

    public function adminHosting(): void
    {
        View::render('admin.hosting');
    }

    public function adminHostingPlans(): void
    {
        View::render('admin.hosting_plans');
    }

    public function createHostingOrder(): void
    {
        $this->requireCsrf();
        $db = new Database(require dirname(__DIR__, 2) . '/config/database.php');
        $organizationId = $_SESSION['organization_id'] ?? 1;
        $userId = $_SESSION['user_id'] ?? 1;

        $db->query(
            "INSERT INTO hosting_orders (organization_id, user_id, hosting_plan_id, status, price_paid, start_date)
             VALUES (?, ?, ?, 'pending', 0, CURDATE())",
            [$organizationId, $userId, (int)($_POST['plan_id'] ?? 1)]
        );

        header("Location: /hosting");
        exit;
    }

    public function adminVPS(): void
    {
        View::render('admin.vps');
    }

    public function adminVPSPlans(): void
    {
        View::render('admin.vps_plans');
    }

    public function createVPSOrder(): void
    {
        $this->requireCsrf();
        $db = new Database(require dirname(__DIR__, 2) . '/config/database.php');
        $organizationId = $_SESSION['organization_id'] ?? 1;
        $userId = $_SESSION['user_id'] ?? 1;

        $db->query(
            "INSERT INTO vps_orders (organization_id, user_id, vps_plan_id, status, price_paid, start_date)
             VALUES (?, ?, ?, 'pending', 0, CURDATE())",
            [$organizationId, $userId, (int)($_POST['plan_id'] ?? 1)]
        );

        header("Location: /vps");
        exit;
    }

    public function adminDomains(): void
    {
        View::render('admin.domains');
    }

    public function registerDomain(): void
    {
        $this->requireCsrf();
        $db = new Database(require dirname(__DIR__, 2) . '/config/database.php');
        $organizationId = $_SESSION['organization_id'] ?? 1;

        $domainName = $_POST['domain_name'] ?? '';
        if (!preg_match('#^[a-z0-9]([a-z0-9-]{0,61}[a-z0-9])?$#i', $domainName)) {
            http_response_code(400);
            echo 'Invalid domain name';
            return;
        }

        $db->query(
            "INSERT INTO domains (organization_id, name, tld, status)
             VALUES (?, ?, 'com', 'pending')",
            [$organizationId, $domainName]
        );

        header("Location: /domains");
        exit;
    }

    public function getDNSRecords(int $domain_id): void
    {
        $db = new Database(require dirname(__DIR__, 2) . '/config/database.php');
        $records = $db->query("SELECT * FROM dns_records WHERE domain_id = ?", [$domain_id])->fetchAll();

        echo json_encode(['records' => $records]);
    }

    public function createDNSRecord(): void
    {
        $this->requireCsrf();
        $db = new Database(require dirname(__DIR__, 2) . '/config/database.php');
        $domainId = (int)($_POST['domain_id'] ?? 0);

        $db->query(
            "INSERT INTO dns_records (domain_id, type, name, value, priority, ttl)
             VALUES (?, 'A', ?, '', NULL, 3600)",
            [$domainId, $_POST['record_name'] ?? '']
        );

        header("Location: /dns-records/$domainId");
        exit;
    }

    // Phase 7: Reseller & Partner Program

    public function adminReseller(): void
    {
        View::render('admin.reseller');
    }

    public function adminResellerPlans(): void
    {
        $db = new Database(require dirname(__DIR__, 2) . '/config/database.php');
        $organizationId = $_SESSION['organization_id'] ?? 1;
        $reseller = new Reseller($db);
        $plans = $reseller->getByOrganization($organizationId);
        View::render('admin.reseller_plans', ['plans' => $plans]);
    }

    public function createResellerOrder(): void
    {
        $this->requireCsrf();
        $db = new Database(require dirname(__DIR__, 2) . '/config/database.php');
        $organizationId = $_SESSION['organization_id'] ?? 1;
        $userId = $_SESSION['user_id'] ?? 1;

        $planId = (int)($_POST['plan_id'] ?? 0);
        $pricePaid = (float)($_POST['price_paid'] ?? 0);

        $reseller = new Reseller($db);
        $orderId = $reseller->createOrder($organizationId, $userId, $planId, $pricePaid);

        header("Location: /reseller");
        exit;
    }

    public function getResellerEarnings(): void
    {
        $db = new Database(require dirname(__DIR__, 2) . '/config/database.php');
        $organizationId = $_SESSION['organization_id'] ?? 1;
        $reseller = new Reseller($db);
        $earnings = $reseller->getEarningsSummary($organizationId);

        echo json_encode($earnings);
    }

    // Phase 8: FusionPBX Integration

    public function pbxDashboard(): void
    {
        View::render('admin.pbx_dashboard');
    }

    public function pbxExtensions(): void
    {
        $db = new Database(require dirname(__DIR__, 2) . '/config/database.php');
        $organizationId = $_SESSION['organization_id'] ?? 1;
        $pbx = new FusionPBX($db);
        $extensions = $pbx->getExtensions($organizationId);
        View::render('admin.pbx_extensions', ['extensions' => $extensions]);
    }

    public function createPbxExtension(): void
    {
        $this->requireCsrf();
        $db = new Database(require dirname(__DIR__, 2) . '/config/database.php');
        $organizationId = $_SESSION['organization_id'] ?? 1;
        $pbx = new FusionPBX($db);

        $pbx->createExtension(
            $organizationId,
            $_POST['extension'] ?? '1000',
            $_POST['password'] ?? 'secret',
            $_POST['display_name'] ?? 'Extension',
            $_POST['email'] ?? null
        );

        header("Location: /pbx/extensions");
        exit;
    }

    public function pbxTrunks(): void
    {
        $db = new Database(require dirname(__DIR__, 2) . '/config/database.php');
        $organizationId = $_SESSION['organization_id'] ?? 1;
        $pbx = new FusionPBX($db);
        $trunks = $pbx->getTrunks($organizationId);
        View::render('admin.pbx_trunks', ['trunks' => $trunks]);
    }

    public function createPbxTrunk(): void
    {
        $this->requireCsrf();
        $db = new Database(require dirname(__DIR__, 2) . '/config/database.php');
        $organizationId = $_SESSION['organization_id'] ?? 1;
        $pbx = new FusionPBX($db);

        $pbx->createTrunk(
            $organizationId,
            $_POST['name'] ?? 'SIP Trunk',
            $_POST['host'] ?? 'sip.example.com',
            (int)($_POST['port'] ?? 5060),
            $_POST['username'] ?? null,
            $_POST['password'] ?? null
        );

        header("Location: /pbx/trunks");
        exit;
    }

    public function pbxCallLogs(): void
    {
        $db = new Database(require dirname(__DIR__, 2) . '/config/database.php');
        $organizationId = $_SESSION['organization_id'] ?? 1;
        $pbx = new FusionPBX($db);
        $logs = $pbx->getCallLogs($organizationId);
        View::render('admin.pbx_call_logs', ['logs' => $logs]);
    }

    // Phase 9: Domain Registrars

    public function adminDomainRegistrars(): void
    {
        View::render('admin.domain_registrars');
    }

    public function viewDomainRegistrar(int $id): void
    {
        $db = new Database(require dirname(__DIR__, 2) . '/config/database.php');
        $domainRegistrar = $db->query("SELECT * FROM domain_registrars WHERE id = ?", [$id])->fetchObject('FoxitiPortal\Models\DomainRegistrar');
        View::render('admin.view_domain_registrar', ['domainRegistrar' => $domainRegistrar]);
    }

    public function createDomainRegistrar(): void
    {
        $this->requireCsrf();
        $db = new Database(require dirname(__DIR__, 2) . '/config/database.php');
        $organizationId = $_SESSION['organization_id'] ?? 1;

        $domainRegistrar = new DomainRegistrar($db);
        $domainRegistrar->setName($_POST['name'] ?? '');
        $domainRegistrar->setApiEndpoint($_POST['api_endpoint'] ?? '');
        $domainRegistrar->setApiKey($_POST['api_key'] ?? null);
        $domainRegistrar->setApiSecret($_POST['api_secret'] ?? null);
        $domainRegistrar->setStatus($_POST['status'] ?? 'active');
        $domainRegistrar->setTimeoutSeconds((int)($_POST['timeout_seconds'] ?? 30));

        $domainRegistrar->save();

        header("Location: /domains/registrars");
        exit;
    }

    public function registerDomainOrder(): void
    {
        $this->requireCsrf();
        $db = new Database(require dirname(__DIR__, 2) . '/config/database.php');
        $organizationId = $_SESSION['organization_id'] ?? 1;

        $domainName = $_POST['domain_name'] ?? '';
        if (!preg_match('#^[a-z0-9]([a-z0-9-]{0,61}[a-z0-9])?$#i', $domainName)) {
            http_response_code(400);
            echo 'Invalid domain name';
            return;
        }

        $db->query(
            "INSERT INTO domain_registrations (organization_id, domain_name, registrar_id, status)
             VALUES (?, ?, '1', 'pending')",
            [$organizationId, $domainName]
        );

        header("Location: /domains/my");
        exit;
    }

    public function myDomains(): void
    {
        $db = new Database(require dirname(__DIR__, 2) . '/config/database.php');
        $organizationId = $_SESSION['organization_id'] ?? 1;
        $domains = $db->query("SELECT * FROM domain_registrations WHERE organization_id = ?", [$organizationId])->fetchAll();
        View::render('client.my_domains', ['domains' => $domains]);
    }

    public function getDomainOrders(): void
    {
        $db = new Database(require dirname(__DIR__, 2) . '/config/database.php');
        $organizationId = $_SESSION['organization_id'] ?? 1;
        $orders = $db->query("SELECT * FROM domain_orders WHERE organization_id = ?", [$organizationId])->fetchAll();
        echo json_encode(['orders' => $orders]);
    }

    // Phase 10: Notifications, Reports & Settings

    public function adminAuditLogs(): void
    {
        $organizationId = $_SESSION['organization_id'] ?? 1;
        $audit = new AuditLog($this->db);
        $logs = $audit->getLogs($organizationId);
        View::render('admin.audit_logs', ['logs' => $logs]);
    }

    public function adminSettings(): void
    {
        $organizationId = $_SESSION['organization_id'] ?? 1;
        $settingModel = new Setting($this->db);
        $settings = $settingModel->getAll($organizationId);
        View::render('admin.settings', ['settings' => $settings]);
    }

    public function updateSettings(): void
    {
        $this->requireCsrf();
        $organizationId = $_SESSION['organization_id'] ?? 1;
        $settingModel = new Setting($this->db);

        $allowedKeys = [
            'site_name', 'site_email', 'currency', 'timezone',
            'invoice_prefix', 'sms_provider', 'email_notifications',
        ];

        foreach ($_POST as $key => $value) {
            if ($key === 'csrf_token' || !in_array($key, $allowedKeys, true)) {
                continue;
            }
            $settingModel->set($organizationId, $key, (string)$value);
        }

        header("Location: /admin/settings");
        exit;
    }


    public function adminSmsProviders(): void
    {
        $organizationId = $_SESSION['organization_id'] ?? 1;
        $providers = SmsProvider::allByOrganization($organizationId, $this->db);
        View::render('admin.sms_providers', ['providers' => $providers]);
    }

    public function createSmsProvider(): void
    {
        $this->requireCsrf();
        $organizationId = $_SESSION['organization_id'] ?? 1;

        $provider = new SmsProvider($this->db);
        $provider->setOrganizationId($organizationId);
        $provider->setName($_POST['name'] ?? '');
        $provider->setType($_POST['type'] ?? 'http');
        $provider->setHost($_POST['host'] ?? null);
        $provider->setPort((int)($_POST['port'] ?? 0));
        $provider->setApiEndpoint($_POST['api_endpoint'] ?? null);
        $provider->setApiKey($_POST['api_key'] ?? null);
        $provider->setApiSecret($_POST['api_secret'] ?? null);
        $provider->setFromNumber($_POST['from_number'] ?? null);
        $provider->setStatus($_POST['status'] ?? 'active');

        $provider->save();

        header("Location: /sms/providers");
        exit;
    }

    public function adminSmsTemplates(): void
    {
        $organizationId = $_SESSION['organization_id'] ?? 1;
        $templates = $this->db->query(
            "SELECT * FROM sms_templates WHERE organization_id = ? ORDER BY name ASC",
            [$organizationId]
        )->fetchAll();
        View::render('admin.sms_templates', ['templates' => $templates]);
    }

    public function createSmsTemplate(): void
    {
        $this->requireCsrf();
        $organizationId = $_SESSION['organization_id'] ?? 1;

        $this->db->query(
            "INSERT INTO sms_templates (organization_id, name, body, status, created_at, updated_at)
             VALUES (?, ?, ?, 'active', NOW(), NOW())",
            [$organizationId, $_POST['name'] ?? '', $_POST['body'] ?? '']
        );

        header("Location: /sms/templates");
        exit;
    }

    public function adminSmsQueue(): void
    {
        $organizationId = $_SESSION['organization_id'] ?? 1;
        $queue = $this->db->query(
            "SELECT * FROM sms_queue WHERE organization_id = ? ORDER BY created_at DESC LIMIT 200",
            [$organizationId]
        )->fetchAll();
        View::render('admin.sms_queue', ['queue' => $queue]);
    }

    public function adminSmsQueueSend(int $id): void
    {
        $organizationId = $_SESSION['organization_id'] ?? 1;

        $row = $this->db->query(
            "SELECT * FROM sms_queue WHERE id = ? AND organization_id = ?",
            [$id, $organizationId]
        )->fetch();

        if (!$row) {
            header("Location: /sms/queue");
            exit;
        }

        $message = new SmsMessage($this->db);
        $message->setOrganizationId($organizationId);
        $message->setFromNumber($row['from_number'] ?? null);
        $message->setToNumber((string) $row['to_number']);
        $message->setBody((string)($row['body'] ?? ''));
        $message->setStatus('queued');
        $message->save();

        $this->db->query(
            "UPDATE sms_queue SET status = 'sent', sent_at = NOW() WHERE id = ?",
            [$id]
        );

        header("Location: /sms/queue");
        exit;
    }

    public function clientSmsHistory(): void
    {
        $organizationId = $_SESSION['organization_id'] ?? 1;
        $messages = SmsMessage::allByOrganization($organizationId, $this->db);
        $counts = SmsMessage::countByStatus($organizationId, $this->db);
        View::render('client.sms_history', ['messages' => $messages, 'counts' => $counts]);
    }

    // HTTP API: send a single SMS
    public function apiSendSms(): void
    {
        header('Content-Type: application/json');

        $organizationId = $_SESSION['organization_id'] ?? 1;
        $to = $_POST['to'] ?? $_GET['to'] ?? '';
        $body = $_POST['body'] ?? $_GET['body'] ?? '';
        $from = $_POST['from'] ?? $_GET['from'] ?? null;

        if ($to === '' || $body === '') {
            http_response_code(400);
            echo json_encode(['error' => 'to and body are required']);
            return;
        }

        $message = new SmsMessage($this->db);
        $message->setOrganizationId($organizationId);
        $message->setFromNumber($from);
        $message->setToNumber((string) $to);
        $message->setBody((string) $body);
        $message->setStatus('queued');
        $message->save();

        echo json_encode(['status' => 'queued', 'id' => $message->getId()]);
    }

    // SMPP 3.4 skeleton endpoint (protocol bind + submit_sm placeholder)
    public function apiSmpp(): void
    {
        header('Content-Type: application/json');

        $organizationId = $_SESSION['organization_id'] ?? 1;
        $command = $_POST['command'] ?? $_GET['command'] ?? '';

        if ($command === 'bind') {
            echo json_encode([
                'protocol' => 'SMPP 3.4',
                'status' => 'bound',
                'system_id' => $_POST['system_id'] ?? null,
            ]);
            return;
        }

        if ($command === 'submit_sm') {
            $message = new SmsMessage($this->db);
            $message->setOrganizationId($organizationId);
            $message->setFromNumber($_POST['source_addr'] ?? null);
            $message->setToNumber((string)($_POST['destination_addr'] ?? ''));
            $message->setBody((string)($_POST['short_message'] ?? ''));
            $message->setStatus('queued');
            $message->save();

            echo json_encode([
                'status' => 'queued',
                'message_id' => $message->getId(),
                'protocol' => 'SMPP 3.4',
            ]);
            return;
        }

        http_response_code(400);
        echo json_encode(['error' => 'unknown smpp command']);
    }
}