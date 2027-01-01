<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=UTF-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store, private');
require_once dirname(__DIR__) . '/includes/config.php';

function fg_lead_response(int $status, array $payload): void {
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') fg_lead_response(405, ['ok'=>false,'error'=>'method']);
if (!isset($_SERVER['HTTP_X_REQUESTED_WITH']) || strtolower((string)$_SERVER['HTTP_X_REQUESTED_WITH']) !== 'xmlhttprequest') {
    fg_lead_response(400, ['ok'=>false,'error'=>'request']);
}
$csrf = (string)($_POST['csrf'] ?? '');
if (empty($_SESSION['csrf']) || !hash_equals((string)$_SESSION['csrf'], $csrf)) fg_lead_response(403, ['ok'=>false,'error'=>'csrf']);
// Honeypot: silently reject bots as a successful submission.
if (!empty($_POST['website'])) fg_lead_response(200, ['ok'=>true]);
if (isset($_SESSION['chat_lead_sent']) && time() - (int)$_SESSION['chat_lead_sent'] < 30) {
    fg_lead_response(429, ['ok'=>false,'error'=>'rate']);
}
$name = trim((string)($_POST['name'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$phone = trim((string)($_POST['phone'] ?? ''));
$lang = (string)($_POST['language'] ?? 'en');
$marketing = (string)($_POST['marketing_consent'] ?? '0') === '1';
$len = static function(string $v): int { return function_exists('mb_strlen') ? mb_strlen($v, 'UTF-8') : strlen($v); };
if ($len($name) < 2 || $len($name) > 80 || preg_match('/[\r\n]/', $name)) fg_lead_response(422, ['ok'=>false,'error'=>'name']);
if ($len($email) > 120 || !filter_var($email, FILTER_VALIDATE_EMAIL) || preg_match('/[\r\n]/', $email)) fg_lead_response(422, ['ok'=>false,'error'=>'email']);
if ($len($phone) < 6 || $len($phone) > 24 || !preg_match('/^[+0-9\s()\-]+$/', $phone)) fg_lead_response(422, ['ok'=>false,'error'=>'phone']);
if (!in_array($lang, ['bn','en'], true)) $lang = 'en';
$clean = static function(string $v): string { return trim(str_replace(["\r", "\n"], ' ', $v)); };
$name = $clean($name); $email = $clean($email); $phone = $clean($phone);
$subject = '[Website Chat] New customer details — ' . $name;
$body = "New visitor started a Foxitiguard support chat.\n\n"
      . "Name: {$name}\nEmail: {$email}\nMobile: {$phone}\nPreferred language: " . ($lang === 'bn' ? 'Bangla' : 'English') . "\n"
      . "Marketing consent: " . ($marketing ? 'YES — opted in' : 'NO — not opted in') . "\n"
      . "Submitted at: " . date('Y-m-d H:i:s T') . "\n"
      . "Chat session: " . session_id() . "\n"
      . "IP address: " . (string)($_SERVER['REMOTE_ADDR'] ?? 'Unavailable') . "\n";
$headers = "From: Foxitiguard Website <no-reply@foxitiguard.com>\r\n"
         . "Reply-To: {$email}\r\n"
         . "Content-Type: text/plain; charset=UTF-8\r\n"
         . "X-Mailer: PHP/" . PHP_VERSION;
$sent = @mail('support@foxitiguard.com', '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, $headers);
if (!$sent) fg_lead_response(502, ['ok'=>false,'error'=>'mail']);
$_SESSION['chat_lead_sent'] = time();
$_SESSION['chat_lead'] = ['name'=>$name,'email'=>$email,'phone'=>$phone,'language'=>$lang,'marketing_consent'=>$marketing];
fg_lead_response(200, ['ok'=>true]);
