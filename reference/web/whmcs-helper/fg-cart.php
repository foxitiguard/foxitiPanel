<?php
/*
 * Foxitiguard cart helper — upload this ONE file to the WHMCS root folder
 * (the folder that contains cart.php), so it opens at:
 *     https://portal.foxitiguard.com/fg-cart.php
 *
 * The website cart sends the visitor here:
 *     fg-cart.php?items=web-hosting/foxiti-go,cloud-pbx/starter&currency=2
 *     (or fg-cart.php?pids=3,7,12 using WHMCS product IDs)
 * This file adds each product to the visitor's WHMCS cart (using WHMCS's own
 * cart.php, so nothing depends on the WHMCS version) and then opens the checkout.
 * Because the visitor is on the portal itself, the session cookie is first-party
 * and nothing can be blocked by the browser.
 *
 */
declare(strict_types=1);

$goTo = 'checkout';   // 'checkout' = straight to checkout, 'view' = the cart review page

$pids = array_values(array_unique(array_filter(array_map('intval', explode(',', (string)($_GET['pids'] ?? ''))), fn($v) => $v > 0)));
$pids = array_slice($pids, 0, 20);
/* items = store paths exactly like the "Order Now" links, e.g. web-hosting/foxiti-go,cloud-pbx/starter */
$items = array_slice(array_values(array_unique(array_filter(array_map('trim', explode(',', (string)($_GET['items'] ?? ''))),
    fn($v) => preg_match('~^[A-Za-z0-9_\-]+/[A-Za-z0-9_\-]+$~', $v)))), 0, 20);
$cur  = (int)($_GET['currency'] ?? 0);

$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
$host  = preg_replace('~[^A-Za-z0-9.\-:]~', '', (string)($_SERVER['HTTP_HOST'] ?? ''));
$allowedHosts = ['portal.foxitiguard.com'];      // never call back to a host supplied by the visitor
if (!in_array($host, $allowedHosts, true)) $host = $allowedHosts[0];
$dir   = rtrim(str_replace('\\', '/', dirname((string)($_SERVER['SCRIPT_NAME'] ?? '/'))), '/');
$base  = ($https ? 'https://' : 'http://') . $host . $dir;

/* cookie jar, starting with the visitor's own cookies */
$jar = [];
foreach (explode(';', (string)($_SERVER['HTTP_COOKIE'] ?? '')) as $pair) {
    if (strpos($pair, '=') === false) continue;
    [$n, $v] = array_map('trim', explode('=', $pair, 2));
    if ($n !== '') $jar[$n] = $v;
}
$setCookies = [];   // name => raw Set-Cookie line to hand back to the browser

function call(string $url, array &$jar, array &$setCookies): array {
    $ch = curl_init($url);
    $cookie = implode('; ', array_map(fn($k, $v) => $k . '=' . $v, array_keys($jar), $jar));
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => false, CURLOPT_TIMEOUT => 25,
        CURLOPT_HTTPHEADER => ['Cookie: ' . $cookie, 'Accept: text/html'],
        CURLOPT_USERAGENT => $_SERVER['HTTP_USER_AGENT'] ?? 'Mozilla/5.0',
        CURLOPT_HEADERFUNCTION => function ($c, $line) use (&$jar, &$setCookies) {
            if (stripos($line, 'Set-Cookie:') === 0) {
                $raw = trim(substr($line, 11));
                $nv = explode(';', $raw, 2)[0];
                if (strpos($nv, '=') !== false) {
                    [$n, $v] = explode('=', $nv, 2);
                    $jar[trim($n)] = $v;
                    $setCookies[trim($n)] = $raw;
                }
            }
            return strlen($line);
        },
    ]);
    $body = curl_exec($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    $loc  = (string)curl_getinfo($ch, CURLINFO_REDIRECT_URL);
    $err  = curl_error($ch);
    curl_close($ch);
    return ['code' => $code, 'location' => $loc, 'error' => $err];
}

$cq = $cur > 0 ? '&currency=' . $cur : '';
foreach ($items as $it) {
    call($base . '/index.php?rp=/store/' . $it . ($cur > 0 ? '&currency=' . $cur : ''), $jar, $setCookies);
}
foreach ($pids as $pid) {
    call($base . '/cart.php?a=add&pid=' . $pid . '&skipconfig=1' . $cq, $jar, $setCookies);
}

foreach ($setCookies as $raw) header('Set-Cookie: ' . $raw, false);
$target = $base . '/cart.php?a=' . ($goTo === 'view' ? 'view' : 'checkout') . $cq;

header('Location: ' . $target, true, 302);
exit;
