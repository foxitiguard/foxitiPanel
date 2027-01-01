<?php
/** Intent-aware, service-scoped bilingual chat search endpoint. */
declare(strict_types=1);
header('Content-Type: application/json; charset=UTF-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store, max-age=0');
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/search.php';
// Load the website's single source of truth for live package prices and currency.
$siteRoot = dirname(__DIR__);
require_once $siteRoot . '/includes/config.php';
require_once $siteRoot . '/includes/data.php';

$payload = json_decode((string)file_get_contents('php://input'), true);
if (!is_array($payload)) $payload = [];
$q = trim((string)($payload['q'] ?? $_POST['q'] ?? $_GET['q'] ?? ''));
$categoryId = preg_replace('/[^a-z0-9_-]/', '', strtolower((string)($payload['category_id'] ?? $_POST['category_id'] ?? '')));
$lang = (string)($payload['lang'] ?? $_POST['lang'] ?? '');
if (!in_array($lang, ['bn','en'], true)) $lang = kb_detect_lang($q);
$length = function_exists('mb_strlen') ? mb_strlen($q, 'UTF-8') : strlen($q);
if ($q === '' || $length > 500 || !in_array($categoryId, ['hosting','pbx','did','callcenter','security','sms','account'], true)) {
    http_response_code(400);
    echo json_encode(['ok'=>false,'error'=>'invalid_request','results'=>[],'reply'=>''], JSON_UNESCAPED_UNICODE);
    exit;
}
function fg_domain_price_reply(string $query, string $lang): ?string {
    $q = kb_normalize($query);
    if (!preg_match('/\b(price|pricing|cost|rate|দাম|মূল্য|কত টাকা|চার্জ)\b/u', $q)) return null;
    $file = dirname(__DIR__) . '/includes/domain-prices.txt';
    if (!is_readable($file)) return null;
    $rows = [];
    foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#') continue;
        $p = preg_split('/\s+/', $line);
        if (count($p) < 5) continue;
        $rows[strtolower(ltrim($p[0], '.'))] = ['register'=>$p[1], 'transfer'=>$p[2], 'renewal'=>$p[3]];
    }
    $extensions = array_keys($rows);
    usort($extensions, fn($a,$b) => strlen($b) <=> strlen($a));
    $extension = '';
    foreach ($extensions as $ext) {
        if (preg_match('/(?<![a-z0-9])\\.' . preg_quote($ext, '/') . '(?![a-z0-9])/i', $q)) { $extension = $ext; break; }
    }
    if ($extension === '') return null;
    $v = $rows[$extension];
    $renew = preg_match('/\b(renew|renewal|নবায়ন|রিনিউ)\b/u', $q);
    $transfer = preg_match('/\b(transfer|ট্রান্সফার|স্থানান্তর)\b/u', $q);
    $money = fn($n) => ((float)$n <= 0 ? ($lang === 'bn' ? 'তালিকাভুক্ত নয়' : 'Not listed') : '$' . number_format((float)$n, 2));
    if ($lang === 'bn') {
        if ($renew) return '.' . $extension . ' ডোমেইনের বার্ষিক Renewal মূল্য: ' . $money($v['renewal']) . '।';
        if ($transfer) return '.' . $extension . ' ডোমেইনের Transfer মূল্য: ' . $money($v['transfer']) . '।';
        return '.' . $extension . " ডোমেইনের মূল্য (প্রতি বছর):\nRegistration: " . $money($v['register']) . "\nTransfer: " . $money($v['transfer']) . "\nRenewal: " . $money($v['renewal']) . "\n\nচূড়ান্ত মূল্য Checkout-এ যাচাই করুন।";
    }
    if ($renew) return '.' . $extension . ' domain renewal price per year: ' . $money($v['renewal']) . '.';
    if ($transfer) return '.' . $extension . ' domain transfer price: ' . $money($v['transfer']) . '.';
    return '.' . $extension . " domain pricing (per year):\nRegistration: " . $money($v['register']) . "\nTransfer: " . $money($v['transfer']) . "\nRenewal: " . $money($v['renewal']) . "\n\nPlease confirm the final amount at checkout.";
}
if ($categoryId === 'hosting') {
    // Hosting/package prices are separate from domain prices. Never infer a TLD
    // from the word "hosting"; domain lookup requires an explicit dotted TLD.
    $normalizedQuery = kb_normalize($q);
    $asksPrice = (bool)preg_match('/(price|pricing|cost|rate|দাম|মূল্য|কত টাকা|চার্জ|সর্বনিম্ন|কম দাম|minimum|cheapest)/u', $normalizedQuery);
    $asksDomain = (bool)preg_match('/(domain|ডোমেইন)/u', $normalizedQuery) || (bool)preg_match('/(?<![a-z0-9])\.[a-z]{2,}(?![a-z0-9])/i', $q);
    if ($asksPrice && !$asksDomain && isset($packages['hosting']) && is_array($packages['hosting'])) {
        $currencySymbol = function_exists('fg_symbol') ? fg_symbol() : '$';
        $formatPrice = function($price) use ($currencySymbol) {
            return $currencySymbol . (function_exists('fg_num') ? fg_num($price) : number_format((float)$price, 2));
        };
        $plans = $packages['hosting'];
        usort($plans, fn($a,$b) => (float)$a['price'] <=> (float)$b['price']);
        $minimumOnly = (bool)preg_match('/(সর্বনিম্ন|কম দাম|সবচেয়ে কম|সবচেয়ে কম|minimum|cheapest|lowest)/u', $normalizedQuery);
        if ($lang === 'bn') {
            if ($minimumOnly) {
                $p = $plans[0];
                $priceReply = 'আমাদের Web Hosting-এর সর্বনিম্ন প্যাকেজ হলো ' . $p['name'] . '। মূল্য ' . $formatPrice($p['price']) . ' প্রতি মাসে।\n\nপ্যাকেজের বিস্তারিত ও অর্ডার: ' . $p['url'];
            } else {
                $lines = [];
                foreach ($plans as $p) $lines[] = $p['name'] . ': ' . $formatPrice($p['price']) . '/মাস';
                $priceReply = "আমাদের Web Hosting প্যাকেজগুলোর মাসিক মূল্য:\n" . implode("\n", $lines) . "\n\nচূড়ান্ত মূল্য Checkout-এ যাচাই করুন।";
            }
        } else {
            if ($minimumOnly) {
                $p = $plans[0];
                $priceReply = 'Our lowest Web Hosting plan is ' . $p['name'] . ' at ' . $formatPrice($p['price']) . ' per month.\n\nPlan details and order: ' . $p['url'];
            } else {
                $lines = [];
                foreach ($plans as $p) $lines[] = $p['name'] . ': ' . $formatPrice($p['price']) . '/month';
                $priceReply = "Our Web Hosting monthly prices:\n" . implode("\n", $lines) . "\n\nPlease confirm the final amount at checkout.";
            }
        }
        echo json_encode(['ok'=>true,'lang'=>$lang,'category_id'=>$categoryId,'query'=>$q,'reply'=>$priceReply,
            'results'=>[['id'=>'hosting-package-prices','title'=>($lang==='bn'?'ওয়েব হোস্টিং প্যাকেজের মূল্য':'Web Hosting package prices'),'summary'=>'','answer'=>$priceReply,'score'=>100]],
            'source'=>'includes/data.php'], JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
        exit;
    }
    $priceReply = fg_domain_price_reply($q, $lang);
    if ($priceReply !== null) {
        echo json_encode(['ok'=>true,'lang'=>$lang,'category_id'=>$categoryId,'query'=>$q,'reply'=>$priceReply,
            'results'=>[['id'=>'domain-price-live','title'=>($lang==='bn'?'ডোমেইন মূল্য':'Domain pricing'),'summary'=>'','answer'=>$priceReply,'score'=>100]],
            'source'=>'includes/domain-prices.txt'], JSON_UNESCAPED_UNICODE);
        exit;
    }
}
$hits = kb_search($q, 5, $categoryId);
$top = (float)($hits[0]['score'] ?? 0);
$second = (float)($hits[1]['score'] ?? 0);
$results = [];
if ($top >= 13 && ($top - $second >= 2 || $top >= 24)) {
    $a = $hits[0]['article'];
    $title = $a['title_'.$lang] ?? $a['title_en'] ?? '';
    $summary = $a['summary_'.$lang] ?? $a['summary_en'] ?? '';
    $content = $a['content_'.$lang] ?? $a['content_en'] ?? '';
    $tips = $a['troubleshooting'][$lang] ?? $a['troubleshooting']['en'] ?? [];
    $plain = preg_replace('/^##\s+/m', '', (string)$content);
    $plain = preg_replace('/\n{2,}/', "\n\n", trim((string)$plain));
    $max = 900;
    $plainLen = function_exists('mb_strlen') ? mb_strlen($plain,'UTF-8') : strlen($plain);
    if ($plainLen > $max) $plain = (function_exists('mb_substr') ? mb_substr($plain,0,$max,'UTF-8') : substr($plain,0,$max)) . '…';
    $parts = [];
    if ($summary) $parts[] = $summary;
    if ($plain) $parts[] = $plain;
    if (is_array($tips) && $tips) $parts[] = ($lang==='bn'?'প্রয়োজনে আরও যা করতে পারেন:':'You can also try:') . "\n• " . implode("\n• ", array_slice($tips,0,2));
    $answer = implode("\n\n", $parts);
    $results[] = ['id'=>$a['id']??'','title'=>$title,'summary'=>$summary,'answer'=>$answer,'score'=>round($top,1)];
}
$reply = $results[0]['answer'] ?? ($lang==='bn'
    ? 'আপনার প্রশ্নটির নির্দিষ্ট উত্তর নিশ্চিত করতে পারছি না। কোন প্যাকেজ, ডোমেইন বা সমস্যার কথা বলছেন—একটু বিস্তারিত জানাবেন?'
    : 'I can’t confirm the exact answer yet. Could you clarify which plan, domain or issue you mean?');
echo json_encode(['ok'=>true,'lang'=>$lang,'category_id'=>$categoryId,'query'=>$q,'reply'=>$reply,'results'=>$results], JSON_UNESCAPED_UNICODE);
