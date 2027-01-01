<?php
/*
 * Reads the portal's store pages and saves the WHMCS product ID (pid) of every plan
 * to includes/product-ids.json. The cart then adds items with
 *     cart.php?a=add&pid=<ID>&skipconfig=1
 * which is the reliable WHMCS way. Open this file in the browser once to see the result:
 *     https://www.foxitiguard.com/pids-sync.php
 * You can also set an ID by hand in includes/product-ids.json ("group/slug": ID).
 */
declare(strict_types=1);
require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/data.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$file = __DIR__ . '/includes/product-ids.json';
if (is_file($file) && time() - filemtime($file) < 600) {      // public endpoint: throttle to one portal read per 10 min
    echo json_encode(['ok' => true, 'skipped' => 'synced less than 10 minutes ago', 'saved' => json_decode((string) file_get_contents($file), true)], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    exit;
}
function norm(string $s): string { return preg_replace('~[^a-z0-9]+~', '', strtolower(html_entity_decode($s, ENT_QUOTES, 'UTF-8'))); }
function get(string $url): string {
    $ch = curl_init($url);
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => true, CURLOPT_TIMEOUT => 25,
        CURLOPT_ENCODING => '', CURLOPT_USERAGENT => 'FoxitiguardWebsite/1.0 (+pid sync)']);
    $r = curl_exec($ch); curl_close($ch);
    return is_string($r) ? $r : '';
}

/* every plan we show: key "group/slug" => normalized name + slug */
$wanted = [];
foreach ($packages as $plans) foreach ($plans as $p) {
    if (!preg_match('~/store/([^/]+)/([^/?#&]+)~', $p['url'], $m)) continue;
    $wanted[$m[1] . '/' . $m[2]] = ['group' => $m[1], 'names' => [norm($p['name']), norm($m[2])]];
}

$found = []; $report = [];
foreach (array_unique(array_column($wanted, 'group')) as $group) {
    $html = get(rtrim($portal, '/') . '/index.php?rp=/store/' . $group);
    $report['pages'][$group] = strlen($html) . ' bytes';
    /* split the page into product blocks */
    $blocks = preg_split('~(?=<div[^>]+id="product\d+")~', $html);
    foreach ($blocks as $b) {
        if (!preg_match('~pid=(\d+)~', $b, $pm)) continue;
        $name = '';
        if (preg_match('~id="product\d+-name"[^>]*>\s*(.*?)\s*</~s', $b, $nm)) $name = strip_tags($nm[1]);
        elseif (preg_match('~<h[1-5][^>]*>\s*(.*?)\s*</h[1-5]>~s', $b, $nm)) $name = strip_tags($nm[1]);
        if ($name === '') continue;
        foreach ($wanted as $key => $w) {
            if ($w['group'] === $group && in_array(norm($name), $w['names'], true)) $found[$key] = (int) $pm[1];
        }
    }
}

$old = is_file($file) ? (json_decode((string) file_get_contents($file), true) ?: []) : [];
$all = array_replace($found, $old);               // IDs you typed by hand win
$missing = array_values(array_diff(array_keys($wanted), array_keys($all)));
if ($all && @file_put_contents($file, json_encode($all, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), LOCK_EX) === false) {
    $report['warning'] = 'Could not write includes/product-ids.json (check folder permissions)';
}
echo json_encode(['ok' => !$missing, 'saved' => $all, 'not_found' => $missing] + $report, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
