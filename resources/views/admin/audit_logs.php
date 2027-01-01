<?php
$content = "<h1>Audit Logs</h1>";
$content .= "<table border='1'><tr><th>Action</th><th>Description</th><th>IP</th><th>Date</th></tr>";
foreach ($logs as $log) {
    $content .= "<tr><td>{$log['action']}</td><td>{$log['description']}</td><td>{$log['ip_address']}</td><td>{$log['created_at']}</td></tr>";
}
$content .= "</table>";
require __DIR__ . '/../layouts/app.php';
?>
