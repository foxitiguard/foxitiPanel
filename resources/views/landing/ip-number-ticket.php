<?php
declare(strict_types=1);

require __DIR__ . '/includes/config.php';

function ip_ticket_redirect(): void {
    header('Location: /business-ip.php?request=1#custom-number-request', true, 303);
    exit;
}
function ip_ticket_fail(string $message): void {
    $_SESSION['ip_ticket_flash'] = ['ok' => false, 'message' => $message];
    ip_ticket_redirect();
}
function ip_whmcs_call(array $payload): array {
    $payload['username'] = FG_WHMCS_API_IDENTIFIER;
    $payload['password'] = FG_WHMCS_API_SECRET;
    $payload['responsetype'] = 'json';

    $ch = curl_init(FG_WHMCS_API_URL);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query($payload),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 8,
        CURLOPT_TIMEOUT => 20,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
        CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
    ]);
    $raw = curl_exec($ch);
    $err = curl_error($ch);
    $status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($raw === false || $status < 200 || $status >= 300) {
        error_log('Foxitiguard WHMCS ticket API transport error: ' . $err . ' HTTP ' . $status);
        throw new RuntimeException('WHMCS API connection failed');
    }
    $data = json_decode((string)$raw, true);
    if (!is_array($data)) {
        error_log('Foxitiguard WHMCS ticket API returned invalid JSON');
        throw new RuntimeException('Invalid WHMCS API response');
    }
    return $data;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Method Not Allowed');
}

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}
$csrf = (string)($_POST['csrf'] ?? '');
if (!hash_equals((string)$_SESSION['csrf'], $csrf)) {
    ip_ticket_fail('Your form session expired. Please reload the page and submit again.');
}
if (!empty($_POST['website'])) {
    // Silently accept honeypot submissions without creating tickets.
    $_SESSION['ip_ticket_flash'] = ['ok' => true, 'message' => 'Thank you. Your request has been received.'];
    ip_ticket_redirect();
}

$name = trim((string)($_POST['name'] ?? ''));
$len = static function (string $value): int { return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value); };
$email = trim((string)($_POST['email'] ?? ''));
$phone = trim((string)($_POST['phone'] ?? ''));
$type = trim((string)($_POST['request_type'] ?? ''));
$message = trim((string)($_POST['message'] ?? ''));

$allowedTypes = ['Custom number', 'Short Code', 'Toll-Free number'];
if ($name === '' || $len($name) > 80 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    $len($email) > 254 ||
    $len($phone) > 40 ||
    !in_array($type, $allowedTypes, true) ||
    $len($message) < 10 || $len($message) > 4000) {
    ip_ticket_fail('Please check the required fields and try again.');
}

// Basic per-session throttling to prevent accidental double submissions.
$last = (int)($_SESSION['ip_ticket_last_submit'] ?? 0);
if ($last && (time() - $last) < 20) {
    ip_ticket_fail('Please wait a few seconds before submitting another request.');
}
$_SESSION['ip_ticket_last_submit'] = time();

try {
    require_once __DIR__ . '/includes/whmcs-api-config.php';

    // Discover the configured WHMCS departments rather than assuming a department ID.
    $deptResponse = ip_whmcs_call([
        'action' => 'GetSupportDepartments',
        'ignore_dept_assignments' => true,
    ]);
    if (($deptResponse['result'] ?? '') !== 'success') {
        throw new RuntimeException('Could not retrieve WHMCS support departments');
    }

    $departments = $deptResponse['departments']['department'] ?? [];
    if (isset($departments['id'])) $departments = [$departments];
    if (!is_array($departments) || !$departments) {
        throw new RuntimeException('No WHMCS support departments are available');
    }

    // Prefer a Sales department; otherwise use a Support department, then the first available.
    $chosen = null;
    foreach ($departments as $department) {
        $deptName = strtolower((string)($department['name'] ?? ''));
        if (strpos($deptName, 'sales') !== false) { $chosen = $department; break; }
    }
    if ($chosen === null) {
        foreach ($departments as $department) {
            $deptName = strtolower((string)($department['name'] ?? ''));
            if (strpos($deptName, 'support') !== false) { $chosen = $department; break; }
        }
    }
    if ($chosen === null) $chosen = reset($departments);
    $deptId = (int)($chosen['id'] ?? 0);
    if ($deptId < 1) throw new RuntimeException('Invalid WHMCS department configuration');

    $ticketMessage =
        "Business IP Number – Special Number Request\n\n" .
        "Request type: {$type}\n" .
        "Customer name: {$name}\n" .
        "Email: {$email}\n" .
        "Phone: " . ($phone !== '' ? $phone : 'Not provided') . "\n\n" .
        "Requirements:\n{$message}\n\n" .
        "Source: Foxitiguard website – Business IP Number page";

    $ticketResponse = ip_whmcs_call([
        'action' => 'OpenTicket',
        'deptid' => $deptId,
        'name' => $name,
        'email' => $email,
        'subject' => 'Business IP Number Request: ' . $type,
        'message' => $ticketMessage,
        'priority' => 'Medium',
    ]);

    if (($ticketResponse['result'] ?? '') !== 'success' || empty($ticketResponse['tid'])) {
        error_log('Foxitiguard WHMCS OpenTicket error: ' . (string)($ticketResponse['message'] ?? 'Unknown WHMCS error'));
        throw new RuntimeException('WHMCS did not create the ticket');
    }

    $_SESSION['ip_ticket_flash'] = [
        'ok' => true,
        'message' => 'Your request has been submitted to our WHMCS support system. Ticket number: #' . preg_replace('/[^0-9A-Za-z-]/', '', (string)$ticketResponse['tid']) . '. Our team will contact you through your provided email.',
    ];
} catch (Throwable $e) {
    error_log('Foxitiguard IP number ticket submission failed: ' . $e->getMessage());
    $_SESSION['ip_ticket_flash'] = [
        'ok' => false,
        'message' => 'We could not create the WHMCS ticket right now. Please try again or submit directly through the client portal.',
    ];
}

ip_ticket_redirect();
