<?php
declare(strict_types=1);

$basePath = dirname(__DIR__);
require $basePath . '/vendor/autoload.php';

use FoxitiPortal\Core\Config;
use FoxitiPortal\Core\Database;

$step = $_GET['step'] ?? 'welcome';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

function h(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

if ($step === 'welcome') {
    echo '<!DOCTYPE html><html><head><title>FoxitiPortal Installer</title></head><body>';
    echo '<h1>FoxitiPortal Installer</h1><p>Requirements: PHP 8.3+, PDO, PDO_MySQL, MariaDB.</p>';
    echo '<p>Extensions: ' . (extension_loaded('pdo_mysql') ? 'OK' : 'MISSING') . '</p>';
    echo '<a href="?step=db">Next: Database</a></body></html>';
    return;
}

if ($step === 'db') {
    if ($method === 'POST') {
        $host = $_POST['host'] ?? '127.0.0.1';
        $port = (int) ($_POST['port'] ?? 3306);
        $name = $_POST['name'] ?? 'foxitiportal';
        $user = $_POST['user'] ?? 'root';
        $pass = $_POST['pass'] ?? '';
        try {
            $pdo = new PDO("mysql:host=$host;port=$port;charset=utf8mb4", $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `$name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $pdo->exec("USE `$name`");
            foreach (glob($basePath . '/database/migrations/*.sql') as $file) {
                $sql = file_get_contents($file);
                $pdo->exec($sql);
            }
            echo '<p>Database created and migrations applied. <a href="?step=admin">Next</a></p>';
        } catch (Throwable $e) {
            echo '<p style="color:red">Error: ' . h($e->getMessage()) . '</p>';
        }
    }
    echo '<form method="post"><h2>Database</h2>';
    echo '<label>Host <input name="host" value="127.0.0.1"></label><br>';
    echo '<label>Port <input name="port" value="3306"></label><br>';
    echo '<label>Database <input name="name" value="foxitiportal"></label><br>';
    echo '<label>User <input name="user" value="root"></label><br>';
    echo '<label>Password <input name="pass" type="password"></label><br>';
    echo '<button type="submit">Install</button></form>';
    return;
}

if ($step === 'admin') {
    echo '<h2>Installation complete</h2><p>Remove installer/ or restrict access before going live.</p>';
    echo '<a href="../public/">Go to portal</a>';
}
