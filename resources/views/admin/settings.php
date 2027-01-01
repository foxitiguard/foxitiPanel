<?php
$content = "<h1>System Settings</h1>";
$content .= "<form method='post' action='/admin/settings/update'>";
foreach ($settings as $key => $value) {
    $content .= "<div><label>$key</label><input type='text' name='$key' value='" . htmlspecialchars((string)$value) . "'></div>";
}
$content .= "<button type='submit'>Save Settings</button></form>";
require __DIR__ . '/../layouts/app.php';
?>
