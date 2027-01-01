<?php
/* Newsletter subscription handler. Saves to data/newsletter.csv and emails the team. */
require __DIR__ . '/includes/config.php';

$return = basename((string)($_POST['return'] ?? 'index.php'));
if (!preg_match('/^[a-z0-9\-]+\.php$/i', $return) || !is_file(__DIR__.'/'.$return)) $return = 'index.php';
$back = function (string $status) use ($return) {
    header('Location: '.$return.'?nl='.$status.'#newsletter'); exit;
};

if ($_SERVER['REQUEST_METHOD'] !== 'POST') $back('error');
if (!hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['csrf'] ?? ''))) $back('error');
if (!empty($_POST['website'])) $back('ok');                       // honeypot: pretend success

$email = strtolower(trim((string)($_POST['email'] ?? '')));
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) $back('invalid');
if (isset($_SESSION['nl_last']) && time() - $_SESSION['nl_last'] < 60) $back('wait');

$dir  = __DIR__ . '/data';
$file = $dir . '/newsletter.csv';
if (!is_dir($dir) && !@mkdir($dir, 0750, true)) $back('error');
if (!is_file($dir.'/.htaccess')) @file_put_contents($dir.'/.htaccess', "Require all denied\n");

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
flock($fh, LOCK_UN); fclose($fh);

$_SESSION['nl_last'] = time();
@mail($company['email'], '=?UTF-8?B?'.base64_encode('[Website] New newsletter subscriber').'?=',
      "New newsletter subscriber: {$email}\n", "From: Foxitiguard Website <no-reply@foxitiguard.com>\r\nContent-Type: text/plain; charset=UTF-8\r\n");
$back('ok');
