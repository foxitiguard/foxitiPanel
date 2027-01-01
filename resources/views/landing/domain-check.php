<?php
/*
 * Foxitiguard – Domain availability checker (JSON endpoint)
 *
 * It talks to the WHMCS client portal from the SERVER (so the browser never
 * hits cross-site restrictions), then returns a small JSON that index.php
 * shows inside the website.
 *
 *   domain-check.php?q=mybusiness          -> checks popular extensions
 *   domain-check.php?q=mybusiness.com      -> checks .com + alternatives
 *
 * Requires: PHP cURL extension.
 */

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0, 'path' => '/',
        'secure' => ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')),
        'httponly' => true, 'samesite' => 'Lax'
    ]);
    session_start();
}
$now = time();
$window = $_SESSION['fg_domain_check_window'] ?? ['start' => $now, 'count' => 0];
if (!is_array($window) || ($now - (int)($window['start'] ?? 0)) >= 60) {
    $window = ['start' => $now, 'count' => 0];
}
if ((int)($window['count'] ?? 0) >= 8) {
    http_response_code(429);
    echo json_encode(['ok' => false, 'error' => 'Too many searches. Please wait a minute and try again.']);
    exit;
}
$window['count'] = (int)$window['count'] + 1;
$_SESSION['fg_domain_check_window'] = $window;

const PORTAL       = 'https://portal.foxitiguard.com';
const CACHE_SECONDS = 120;
const MAX_DOMAINS   = 6;

/* Extensions checked when the visitor does not type one */
$defaultTlds = ['com', 'net', 'org', 'com.bd', 'bd', 'info'];

/* Fallback yearly register prices (USD) – used only if the portal reply has no price */
$fallbackPrices = [
    'com' => 15, 'net' => 17, 'org' => 12, 'bd' => 17, 'com.bd' => 10,
    'net.bd' => 10, 'org.bd' => 10, 'edu.bd' => 10, 'info' => 6, 'xyz' => 4,
    'online' => 3, 'site' => 2, 'shop' => 2, 'biz' => 12, 'co' => 27,
    'io' => 49, 'tech' => 8,
];

function out(array $data): void
{
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function fail(string $message): void
{
    out(['ok' => false, 'error' => $message]);
}

/** @return array{0:int,1:string} [http code, body] */
function http(string $url, string $jar, ?array $post = null): array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS      => 3,
        CURLOPT_TIMEOUT        => 12,
        CURLOPT_CONNECTTIMEOUT => 6,
        CURLOPT_COOKIEJAR      => $jar,
        CURLOPT_COOKIEFILE     => $jar,
        CURLOPT_USERAGENT      => 'FoxitiguardWebsite/1.0',
        CURLOPT_HTTPHEADER     => [
            'Accept: application/json, text/html;q=0.9',
            'X-Requested-With: XMLHttpRequest',
        ],
    ]);

    if ($post !== null) {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post));
    }

    $body = curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    curl_close($ch);

    return [$code, is_string($body) ? $body : ''];
}

function cache_file(string $domain): string
{
    return sys_get_temp_dir() . '/fxg_dom_' . md5($domain) . '.json';
}

/* ------------------------------------------------------------------ */
/* 1) Read + validate input                                            */
/* ------------------------------------------------------------------ */
if (!function_exists('curl_init')) {
    fail('Server cURL extension is not enabled.');
}

$q = strtolower(trim((string) ($_GET['q'] ?? '')));
$q = preg_replace('#^[a-z]+://#', '', $q);
$q = preg_replace('#^www\.#', '', $q);
$q = preg_replace('#[/?\#].*$#', '', $q);
$q = preg_replace('/\s+/', '', (string) $q);

if ($q === '' || strlen($q) > 80) {
    fail('Please enter a valid domain name.');
}

if (!preg_match('/^[a-z0-9]([a-z0-9-]*[a-z0-9])?(\.[a-z0-9-]+)*$/', $q)) {
    fail('Please enter a valid domain name.');
}

$parts = explode('.', $q, 2);
$sld   = $parts[0];
$tld   = $parts[1] ?? '';

if (strlen($sld) > 63 || substr_count($tld, '.') > 1) {
    fail('Please enter a valid domain name.');
}

/* Build the list of domains to check (typed one first) */
$domains = [];
if ($tld !== '') {
    $domains[] = $sld . '.' . $tld;
}
foreach ($defaultTlds as $ext) {
    if (count($domains) >= MAX_DOMAINS) {
        break;
    }
    $candidate = $sld . '.' . $ext;
    if (!in_array($candidate, $domains, true)) {
        $domains[] = $candidate;
    }
}

/* ------------------------------------------------------------------ */
/* 2) Ask the WHMCS portal                                             */
/* ------------------------------------------------------------------ */
$jar   = tempnam(sys_get_temp_dir(), 'fxgj');
$token = null;


$results = [];

foreach ($domains as $domain) {

    /* tiny cache so repeated searches do not hammer the portal */
    $cf = cache_file($domain);
    if (is_file($cf) && (time() - filemtime($cf)) < CACHE_SECONDS) {
        $cached = json_decode((string) file_get_contents($cf), true);
        if (is_array($cached)) {
            $results[] = $cached;
            continue;
        }
    }

    /* open one portal session (needed for the CSRF token) */
    if ($token === null) {
        [$code, $html] = http(PORTAL . '/cart.php?a=add&domain=register', $jar);

        if (
            preg_match('/csrfToken\s*=\s*[\'"]([^\'"]+)[\'"]/', $html, $m) ||
            preg_match('/name="token"\s+value="([^"]+)"/', $html, $m)
        ) {
            $token = $m[1];
        } else {
            @unlink($jar);
            fail('Domain service is temporarily unavailable.');
        }
    }

    [$code, $body] = http(
        PORTAL . '/index.php?rp=/domain/check',
        $jar,
        ['type' => 'domain', 'domain' => $domain, 'token' => $token]
    );


    $json = json_decode($body, true);
    $item = null;

    if (is_array($json)) {
        $list = $json['result'] ?? $json;
        if (is_array($list)) {
            $item = isset($list[0]) && is_array($list[0]) ? $list[0] : (isset($list['domainName']) ? $list : null);
        }
    }

    $available = null;
    $price     = null;

    if (is_array($item)) {
        if (isset($item['isValidDomain']) && $item['isValidDomain'] === false) {
            $results[] = ['domain' => $domain, 'available' => false, 'invalid' => true, 'price' => null];
            continue;
        }

        if (isset($item['isAvailable'])) {
            $available = (bool) $item['isAvailable'];
        } elseif (isset($item['isRegistered'])) {
            $available = !$item['isRegistered'];
        } elseif (isset($item['status'])) {
            $available = ($item['status'] === true || $item['status'] === 1 || $item['status'] === 'available');
        }

        $priceRaw = $item['shortestPeriod']['register']
            ?? ($item['pricing']['1']['register'] ?? null);

        if (is_string($priceRaw) && $priceRaw !== '') {
            $price = trim(strip_tags($priceRaw));
        }
    }

    if ($price === null) {
        $ext = substr($domain, strpos($domain, '.') + 1);
        if (isset($fallbackPrices[$ext])) {
            $price = '$' . number_format($fallbackPrices[$ext], 2) . ' USD';
        }
    }

    $row = ['domain' => $domain, 'available' => $available, 'price' => $price];
    $results[] = $row;

    if ($available !== null) {
        @file_put_contents($cf, json_encode($row));
    }
}

@unlink($jar);

$response = [
    'ok'      => true,
    'query'   => $q,
    'portal'  => PORTAL . '/cart.php?a=add&domain=register&query=',
    'results' => $results,
];


out($response);
