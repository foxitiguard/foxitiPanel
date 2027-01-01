<?php
declare(strict_types=1);

namespace FoxitiPortal\Controllers;

use FoxitiPortal\Core\View;

class LandingController
{
    private function renderLanding(string $viewName, array $data = []): void
    {
        View::render('landing.' . $viewName, $data, 'landing');
    }

    public function index(): void
    {
        $this->renderLanding('index');
    }

    public function about(): void
    {
        $this->renderLanding('about');
    }

    public function services(): void
    {
        $this->renderLanding('services');
    }

    public function webHosting(): void
    {
        $this->renderLanding('web-hosting');
    }

    public function cloudPbx(): void
    {
        $this->renderLanding('cloud-pbx');
    }

    public function businessIp(): void
    {
        $this->renderLanding('business-ip');
    }

    public function callCenter(): void
    {
        $this->renderLanding('call-center');
    }

    public function cybersecurity(): void
    {
        $this->renderLanding('cybersecurity');
    }

    public function bulkSms(): void
    {
        $this->renderLanding('bulk-sms');
    }

    public function infrastructure(): void
    {
        $this->renderLanding('infrastructure');
    }

    public function domains(): void
    {
        $this->renderLanding('domains');
    }

    public function contact(): void
    {
        $this->renderLanding('contact');
    }

    public function support(): void
    {
        $this->renderLanding('support');
    }

    public function terms(): void
    {
        $this->renderLanding('terms');
    }

    public function privacyPolicy(): void
    {
        $this->renderLanding('privacy-policy');
    }

    public function refundPolicy(): void
    {
        $this->renderLanding('refund-policy');
    }

    public function acceptableUsePolicy(): void
    {
        $this->renderLanding('acceptable-use-policy');
    }

    public function sla(): void
    {
        $this->renderLanding('sla');
    }

    public function domainRegistrationPolicy(): void
    {
        $this->renderLanding('domain-registration-policy');
    }

    public function subscribe(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            @session_start();
        }

        require_once __DIR__ . '/../../reference/web/includes/config.php';
        global $company;

        $return = (string)($_POST['return'] ?? '/');
        if (!preg_match('/^\/[a-z0-9\-\/]*$/i', $return)) {
            $return = '/';
        }

        $back = function (string $status) use ($return) {
            header('Location: ' . $return . '?nl=' . $status . '#newsletter');
            exit;
        };

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $back('error');
        if (!hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['csrf'] ?? ''))) $back('error');
        if (!empty($_POST['website'])) $back('ok');

        $email = strtolower(trim((string)($_POST['email'] ?? '')));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) $back('invalid');
        if (isset($_SESSION['nl_last']) && time() - $_SESSION['nl_last'] < 60) $back('wait');

        $dir  = __DIR__ . '/../../storage';
        $file = $dir . '/newsletter.csv';
        if (!is_dir($dir) && !@mkdir($dir, 0750, true)) $back('error');

        if (is_file($file)) {
            foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
                $cols = str_getcsv($line);
                if (($cols[1] ?? '') === $email) $back('exists');
            }
        }
        $fh = @fopen($file, 'ab');
        if (!$fh) $back('error');
        flock($fh, LOCK_EX);
        fputcsv($fh, [date('c'), $email, $_SERVER['REMOTE_ADDR'] ?? '']);
        flock($fh, LOCK_UN);
        fclose($fh);

        $_SESSION['nl_last'] = time();

        $targetEmail = $company['email'] ?? 'support@foxitiguard.com';
        @mail($targetEmail, '=?UTF-8?B?' . base64_encode('[Website] New newsletter subscriber') . '?=',
              "New newsletter subscriber: {$email}\n", "From: Foxitiguard Website <no-reply@foxitiguard.com>\r\nContent-Type: text/plain; charset=UTF-8\r\n");

        $back('ok');
    }
}
