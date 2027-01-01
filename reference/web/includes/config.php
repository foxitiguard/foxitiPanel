<?php
/*
 * Foxitiguard Technologies Bangladesh — shared configuration.
 * Every page includes this file first. Edit company details, navigation
 * and service list here; they update across the whole website.
 */

if (session_status() === PHP_SESSION_NONE) {
    // Harden the session cookie before the session is created.
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    @session_start();
}

/* ---------- Currency (USD / BDT) ----------
 * Prices are stored in USD in includes/data.php and domain-prices.txt.
 * Visitors switch between USD and BDT with the header switcher (?cur=BDT / ?cur=USD,
 * remembered in a cookie). BDT is converted at the same rate as WHMCS.
 */
const FG_USD_BDT_RATE   = 129;   // 1 USD = 129 BDT  (keep identical to the WHMCS currency rate)
const FG_BDT_DECIMALS   = 0;     // 0 = whole taka (৳190), 2 = exact like WHMCS (৳189.63)
const FG_DEFAULT_CUR    = 'USD'; // currency shown to first-time visitors: 'USD' or 'BDT'
const FG_WHMCS_CURRENCY = ['USD' => 1, 'BDT' => 2]; // WHMCS currency IDs (Setup > Payments > Currencies)

function fg_cur_switch(): void {
    if (PHP_SAPI === 'cli') return;
    $c = strtoupper((string)($_GET['cur'] ?? ''));
    if (!in_array($c, ['USD', 'BDT'], true)) return;
    setcookie('fg_cur', $c, ['expires' => time() + 31536000, 'path' => '/', 'secure' => !empty($_SERVER['HTTPS']), 'samesite' => 'Lax']);
    $_COOKIE['fg_cur'] = $c;
    $q = $_GET; unset($q['cur']);
    $path = '/' . ltrim((string)(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'), '/');
    header('Location: ' . $path . ($q ? '?' . http_build_query($q) : ''), true, 302);
    exit;
}
fg_cur_switch();

function fg_cur(): string {
    $c = strtoupper((string)($_COOKIE['fg_cur'] ?? ''));
    return in_array($c, ['USD', 'BDT'], true) ? $c : FG_DEFAULT_CUR;
}
function fg_symbol(): string { return fg_cur() === 'BDT' ? '৳' : '$'; }
/* Amount only (no symbol). $usd may be a string such as '7.90' – shown unchanged in USD. */
function fg_num($usd): string {
    if (fg_cur() === 'BDT') return number_format((float)$usd * FG_USD_BDT_RATE, FG_BDT_DECIMALS);
    if (is_string($usd)) return $usd;
    $usd = (float)$usd;
    return floor($usd) == $usd ? number_format($usd, 0) : number_format($usd, 2);
}
function fg_money($usd): string { return fg_symbol() . fg_num($usd); }
/* Short sentence for price notes: "Prices in USD" / "Prices in BDT". The exchange rate is deliberately NOT shown to visitors. */
function fg_prices_in(): string {
    return fg_cur() === 'BDT' ? 'Prices in BDT' : 'Prices in USD';
}
/* Add the WHMCS currency to a portal link so the cart opens in the same currency */
function portal_url(string $url): string {
    global $portal;
    if (strpos($url, $portal) !== 0) return $url;
    $id = FG_WHMCS_CURRENCY[fg_cur()] ?? null;
    if (!$id) return $url;
    return $url . (strpos($url, '?') !== false ? '&' : '?') . 'currency=' . (int)$id;
}
function currency_switcher(): string {
    $cur = fg_cur();
    $o = '<div class="cur-switch" role="group" aria-label="Currency">';
    foreach (['USD' => '$ USD', 'BDT' => '৳ BDT'] as $code => $label) {
        $on = $code === $cur;
        $o .= '<a href="?cur=' . $code . '" rel="nofollow"' . ($on ? ' class="active" aria-current="true"' : '') . '>' . $label . '</a>';
    }
    return $o . '</div>';
}

$company = [
    // Principal registered entity (Sole Proprietorship) and merchant identity.
    'name'    => 'Foxitiguard Technologies Bangladesh',
    'brand'   => 'Foxitiguard Technologies Bangladesh',
    // Operating / banking / payment merchant identity.
    'operator'=> 'Foxitiguard Technologies Bangladesh',
    'short'   => 'Foxitiguard',
    'tagline' => 'Next Gen Digital Security',
    'logo'    => '/assets/img/logo.png',
    'favicon' => '/assets/img/favicon.png',
    'phone'   => '01577023555',
    'phone2'  => '+8809647016365',
    'email'   => 'support@foxitiguard.com',
    'email_sales'   => 'sales@foxitiguard.com',
    'email_billing' => 'billing@foxitiguard.com',
    'email_noc'     => 'noc@foxitiguard.com',
    'hours'   => 'Sales Enquiries',
    'website' => 'www.foxitiguard.com',
    'url'     => 'https://www.foxitiguard.com',
    'address' => '348 Hatkhola Road, Jashore-7400, Bangladesh',
    'portal'  => 'https://portal.foxitiguard.com',
    'facebook'=> 'https://www.facebook.com/foxitiguard',
    'linkedin'=> 'https://www.linkedin.com/company/foxitiguard',
];
$portal = $company['portal'];

/* ---------- SVG icon library (24x24, stroke) ---------- */
$icons = [
    'hosting' => '<rect x="3" y="4" width="18" height="7" rx="2"/><rect x="3" y="14" width="18" height="7" rx="2"/><path d="M7 7.5h.01M7 17.5h.01M11 7.5h6M11 17.5h6"/>',
    'domain' => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0 18"/>',
    'pbx' => '<path d="M5 4h4l2 5-3 2a15 15 0 0 0 5 5l2-3 5 2v4c0 1-1 2-2 2A16 16 0 0 1 3 6c0-1 1-2 2-2z"/>',
    'number' => '<path d="M4 9h16M4 15h16M10 3 8 21M16 3l-2 18"/>',
    'callcenter' => '<path d="M4 13v-2a8 8 0 0 1 16 0v2"/><rect x="3" y="12" width="4" height="7" rx="2"/><rect x="17" y="12" width="4" height="7" rx="2"/><path d="M17 19a5 5 0 0 1-5 3h-2"/>',
    'sms' => '<path d="M21 11.5a8.5 8.5 0 0 1-9 8.5 9.5 9.5 0 0 1-4-.9L3 21l1.9-4.5A8.5 8.5 0 1 1 21 11.5Z"/><path d="M8 12h.01M12 12h.01M16 12h.01"/>',
    'security' => '<path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/><path d="m9 12 2 2 4-4"/>',
    'infrastructure' => '<rect x="3" y="3" width="18" height="8" rx="2"/><rect x="3" y="13" width="18" height="8" rx="2"/><path d="M7 7h.01M7 17h.01M11 7h6M11 17h6"/>',
    'datacenter' => '<path d="M4 21V5l8-3 8 3v16"/><path d="M9 21v-5h6v5M8 7h2M14 7h2M8 11h2M14 11h2"/>',
    'availability' => '<path d="M3 12h4l3-8 4 16 3-8h4"/><path d="M3 4v16M21 4v16"/>',
    'support' => '<path d="M4 13v-2a8 8 0 0 1 16 0v2"/><rect x="3" y="12" width="4" height="7" rx="2"/><rect x="17" y="12" width="4" height="7" rx="2"/><path d="M12 20h3"/>',
    'ddos' => '<path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/><path d="M8 12h8M12 8v8"/>',
    'waf' => '<path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/><path d="m9 12 2 2 4-4"/>',
    'linux' => '<rect x="4" y="4" width="16" height="16" rx="3"/><path d="M9 9h6M9 13h6M9 17h3"/>',
    'voice' => '<path d="M12 3v18M5 8v8M19 8v8M2 10v4M22 10v4"/>',
    'pin' => '<path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.5"/>',
    'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
    'check' => '<path d="m5 12.5 4.5 4.5L19 7.5"/>',
    'cross' => '<path d="M6 6l12 12M18 6 6 18"/>',
    'search' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
    'backup' => '<path d="M20 7v5h-5"/><path d="M4 17v-5h5"/><path d="M5.5 9A7 7 0 0 1 18 6l2 6M4 12l2 6a7 7 0 0 0 12.5-3"/>'
];

$icons += [
    'check'  => '<path d="m5 12.5 4.5 4.5L19 7.5"/>',
    'cross'  => '<path d="M6 6l12 12M18 6 6 18"/>',
    'search' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
    'arrow'  => '<path d="M5 12h14M13 6l6 6-6 6"/>',
    'user'   => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
    'cart'   => '<circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.5 12h11L21 7H6"/>',
    'invoice'=> '<path d="M6 2h9l5 5v15H6z"/><path d="M14 2v6h6M9 13h8M9 17h8"/>',
    'card'   => '<rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/>',
    'ticket' => '<path d="M3 8a2 2 0 0 0 0 4v0a2 2 0 0 1 0 4v2h18v-2a2 2 0 0 1 0-4v0a2 2 0 0 0 0-4V6H3z"/><path d="M13 6v12"/>',
    'dashboard'=>'<rect x="3" y="3" width="8" height="10" rx="1.5"/><rect x="13" y="3" width="8" height="6" rx="1.5"/><rect x="13" y="11" width="8" height="10" rx="1.5"/><rect x="3" y="15" width="8" height="6" rx="1.5"/>',
    'clock'  => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
    'chart'  => '<path d="M4 20V4M4 20h16M8 16v-4M12 16V8M16 16v-6"/>',
    'users'  => '<circle cx="9" cy="8" r="3.5"/><path d="M2 20a7 7 0 0 1 14 0M16 4.5a3.5 3.5 0 0 1 0 7M18 14a7 7 0 0 1 4 6"/>',
    'api'    => '<path d="m8 8-4 4 4 4M16 8l4 4-4 4M14 5l-4 14"/>',
    'lock'   => '<rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>',
    'eye'    => '<path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
    'bolt'   => '<path d="M13 2 4 14h7l-1 8 9-12h-7z"/>',
    'globe'  => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0 18"/>',
    'target' => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1"/>',
    'handshake'=>'<path d="m11 17 2 2a1.5 1.5 0 0 0 3-1M14 14l2.5 2.5a1.5 1.5 0 0 0 3-1L15 11M8 12l-2 2M3 9l5-3 4 1 5-1 4 3"/>',
    'menu'   => '<path d="M4 7h16M4 12h16M4 17h16"/>',
    'close'  => '<path d="M6 6l12 12M18 6 6 18"/>',
    'chev'   => '<path d="m6 9 6 6 6-6"/>',
    'phone2' => '<path d="M5 4h4l2 5-3 2a15 15 0 0 0 5 5l2-3 5 2v4c0 1-1 2-2 2A16 16 0 0 1 3 6c0-1 1-2 2-2z"/>',
    'forward'=> '<path d="M15 4h5v5M20 4l-7 7M10 5H6a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h11a2 2 0 0 0 2-2v-4"/>',
    'clip'   => '<path d="M9 3h6l1 2h3v16H5V5h3z"/><path d="M9 12h6M9 16h4"/>',
];

/* ---------- Helpers ---------- */
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function icon(string $name, ?array $set = null): string {
    global $icons;
    $set = $set ?? $icons;
    $svg = $set[$name] ?? $set['security'];
    return '<svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$svg.'</svg>';
}

/* ---------- Site map: the 12 pages ---------- */
$services = [
    ['icon'=>'hosting',    'title'=>'Web Hosting',             'url'=>'web-hosting',  'core'=>true, 'desc'=>'NVMe web hosting with FoxitiPanel, free SSL and daily backup for business websites.'],
    ['icon'=>'infrastructure','title'=>'VPS & Dedicated Hosting','url'=>'web-hosting#vps','core'=>false, 'desc'=>'Explore virtual and dedicated server hosting options from the unified Hosting Solutions page.'],
    ['icon'=>'domain',     'title'=>'Domain Registration',     'url'=>'domains',      'core'=>true, 'desc'=>'Register 1,000+ domain extensions, including .com, .com.bd and .bd.'],
    ['icon'=>'pbx',        'title'=>'Cloud PBX, IP Number & Bulk SMS','url'=>'cloud-pbx', 'core'=>true, 'desc'=>'Business telephony, IP numbers, call-center solutions and bulk messaging in one communication category.'],
    ['icon'=>'number',     'title'=>'Business IP Number & DID','url'=>'business-ip',  'core'=>false, 'desc'=>'Professional IP numbers and DID connectivity for your business line.'],
    ['icon'=>'callcenter', 'title'=>'Call Center Solutions',   'url'=>'call-center',  'core'=>false, 'desc'=>'Modern call center infrastructure for sales, support and outreach teams.'],
    ['icon'=>'security',   'title'=>'Web Security',            'url'=>'cybersecurity','core'=>true, 'desc'=>'Multi-layer protection for your websites, servers and voice systems.'],
    ['icon'=>'sms',        'title'=>'Bulk SMS',                'url'=>'bulk-sms',     'core'=>false, 'desc'=>'Reliable business messaging for alerts, OTP and campaigns.'],
    ['icon'=>'infrastructure','title'=>'Infrastructure & Technology','url'=>'infrastructure','core'=>false, 'desc'=>'The data center, network and security architecture behind our services.'],
];

$infrastructure = [
    ['icon'=>'infrastructure','title'=>'Our Infrastructure','desc'=>'Technology infrastructure designed to support reliable digital services.'],
    ['icon'=>'datacenter','title'=>'Data Center Connectivity','desc'=>'Connectivity through professional data center infrastructure.'],
    ['icon'=>'availability','title'=>'High Availability','desc'=>'Reliability-focused architecture with a 99.99% uptime target.'],
    ['icon'=>'support','title'=>'Customer Support','desc'=>'Contact our team by email or through the client portal for service and sales enquiries.'],
];

$securityLayers = [
    ['icon'=>'ddos','title'=>'Edge & Network Protection','desc'=>'DDoS protection and network-level security'],
    ['icon'=>'waf','title'=>'Next-Generation WAF','desc'=>'Web application firewall and threat filtering'],
    ['icon'=>'linux','title'=>'Linux Kernel & Server Hardening','desc'=>'Server-level hardening and system protection'],
    ['icon'=>'voice','title'=>'Voice & SIP Security','desc'=>'SBC architecture and toll-fraud protection'],
    ['icon'=>'backup','title'=>'Data Protection & Recovery','desc'=>'Encryption, backup and disaster recovery'],
];

$legalPages = [
    'terms'                => 'শর্তাবলি ও নীতিমালা',
    'privacy-policy'       => 'গোপনীয়তা নীতিমালা',
    'refund-policy'        => 'রিফান্ড ও বাতিলকরণ নীতিমালা',
    'acceptable-use-policy'=> 'গ্রহণযোগ্য ব্যবহার নীতিমালা',
    'sla'                  => 'সার্ভিস লেভেল অ্যাগ্রিমেন্ট (SLA)',
    'domain-registration-policy' => 'ডোমেইন নিবন্ধন নীতিমালা',
];

/* ---------- Reusable section helpers ---------- */
function section_heading(string $eyebrow, string $title, string $text = '', bool $left = false): void {
    echo '<div class="section-heading reveal'.($left ? ' left' : '').'">';
    if ($eyebrow !== '') echo '<div class="eyebrow">'.e($eyebrow).'</div>';
    echo '<h2>'.$title.'</h2>';           // $title may contain <br>/<span>: pass trusted markup only
    if ($text !== '') echo '<p>'.e($text).'</p>';
    echo '</div>';
}

function feature_grid(array $items, int $cols = 3, string $class = 'service-card'): void {
    echo '<div class="feature-grid cols-'.$cols.'">';
    foreach ($items as $it) {
        echo '<article class="'.e($class).' reveal"><div class="icon-box">'.icon($it['icon']).'</div>';
        echo '<h3>'.e($it['title']).'</h3><p>'.e($it['desc']).'</p></article>';
    }
    echo '</div>';
}

function cta_band(string $title, string $text, string $label = 'Get Started', ?string $href = null, string $label2 = 'Talk to Our Team', string $href2 = '/contact'): void {
    global $portal;
    $href = portal_url($href ?? $portal.'/register.php');
    echo '<section class="cta-band"><div class="container cta-inner reveal">';
    echo '<div><h2>'.e($title).'</h2><p>'.e($text).'</p></div>';
    echo '<div class="cta-actions"><a class="btn btn-primary" href="'.e($href).'">'.e($label).' '.icon('arrow').'</a>';
    echo '<a class="btn btn-light" href="'.e($href2).'">'.e($label2).'</a></div>';
    echo '</div></section>';
}

/* Pricing cards (used by the home, hosting and Cloud PBX pages) */
function render_plans(array $plans, string $btn = 'Order Now'): void {
    echo '<div class="plans-grid plans-'.count($plans).'">';
    foreach ($plans as $plan) {
        echo '<article class="plan-card'.($plan['featured'] ? ' featured' : '').'">';
        if ($plan['featured']) echo '<span class="plan-badge">POPULAR</span>';
        echo '<h3>'.e($plan['name']).'</h3><div class="plan-price"><small>Starting from</small>';
        echo '<strong><span>'.fg_symbol().'</span>'.e(fg_num($plan['price'])).'</strong><em>'.fg_cur().' / '.e(strtolower($plan['period'])).'</em>';
        if ($plan['setup'] !== '') echo '<i>+ '.fg_symbol().e(fg_num($plan['setup'])).' one-time setup fee</i>';
        echo '</div><ul class="plan-features">';
        foreach ($plan['features'] as $f) {
            $ok = $f[2] ?? true;
            echo '<li class="'.($ok ? 'yes' : 'no').'"><span class="mark">'.icon($ok ? 'check' : 'cross').'</span>';
            echo '<span><strong>'.e($f[0]).'</strong> '.e($f[1]).'</span></li>';
        }
        echo '</ul><a href="'.e(portal_url($plan['url'])).'" class="btn '.($plan['featured'] ? 'btn-primary' : 'btn-outline').' plan-btn">'.e($btn).' '.icon('arrow').'</a></article>';
    }
    echo '</div>';
}

/* Dark hero used on every inner page. $h1 may contain trusted <span> markup. */
function page_hero(string $crumb, string $h1, string $lead, array $actions = [], array $facts = []): void {
    echo '<section class="page-hero"><div class="container">';
    echo '<nav aria-label="Breadcrumb"><ol class="breadcrumb" style="padding:0"><li><a href="/">Home</a></li><li aria-current="page">'.e($crumb).'</li></ol></nav>';
    echo '<h1>'.$h1.'</h1><p class="lead">'.e($lead).'</p>';
    if ($actions) {
        echo '<div class="hero-actions on-dark">';
        foreach ($actions as $i => $a) {
            echo '<a class="btn '.($i === 0 ? 'btn-primary' : 'btn-outline').'" href="'.e($a[1]).'">'.e($a[0]).' '.icon('arrow').'</a>';
        }
        echo '</div>';
    }
    if ($facts) {
        echo '<div class="hero-facts">';
        foreach ($facts as $f) echo '<div><strong>'.$f[0].'</strong><small>'.e($f[1]).'</small></div>';
        echo '</div>';
    }
    echo '</div></section>';
}

function check_list(array $items): void {
    echo '<ul class="checklist">';
    foreach ($items as $i) echo '<li><span class="mark">'.icon('check').'</span><span>'.e($i).'</span></li>';
    echo '</ul>';
}


/* ---------- Detail blocks used on service pages ---------- */

/* Specification table: rows of [label, value] */
function spec_table(array $rows, string $caption = ''): void {
    echo '<div class="table-wrap reveal"><table class="data-table spec-table">';
    if ($caption !== '') echo '<caption>'.e($caption).'</caption>';
    echo '<tbody>';
    foreach ($rows as $r) echo '<tr><th scope="row">'.e($r[0]).'</th><td>'.e($r[1]).'</td></tr>';
    echo '</tbody></table></div>';
}

/* Numbered process steps: rows of [title, text] */
function process_steps(array $steps): void {
    echo '<div class="steps">';
    foreach ($steps as $s) echo '<div class="step reveal"><h3>'.e($s[0]).'</h3><p>'.e($s[1]).'</p></div>';
    echo '</div>';
}

/* FAQ accordion (native <details>, no JavaScript) + FAQPage schema */
function faq_block(array $faqs): void {
    echo '<div class="faq-list reveal">';
    foreach ($faqs as $f) {
        echo '<details class="faq-item"><summary>'.e($f[0]).'</summary><p>'.e($f[1]).'</p></details>';
    }
    echo '</div>';
    $ld = ['@context'=>'https://schema.org','@type'=>'FAQPage','mainEntity'=>array_map(
        fn($f)=>['@type'=>'Question','name'=>$f[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$f[1]]], $faqs)];
    echo '<script type="application/ld+json">'.json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES).'</script>';
}

/* Side-by-side plan comparison. $rowLabels = feature labels to compare, in order. */
function plan_compare(array $plans): void {
    $labels = [];
    foreach ($plans as $p) foreach ($p['features'] as $f) $labels[$f[1]] = true;
    echo '<div class="table-wrap reveal"><table class="data-table compare-table"><thead><tr><th>Resource</th>';
    foreach ($plans as $p) echo '<th>'.e($p['name']).'</th>';
    echo '</tr></thead><tbody>';
    foreach (array_keys($labels) as $label) {
        echo '<tr><th scope="row">'.e($label).'</th>';
        foreach ($plans as $p) {
            $val = '—';
            foreach ($p['features'] as $f) if ($f[1] === $label) { $val = (($f[2] ?? true) ? $f[0] : '—'); break; }
            echo '<td>'.e($val).'</td>';
        }
        echo '</tr>';
    }
    echo '<tr class="price-row"><th scope="row">Price</th>';
    foreach ($plans as $p) echo '<td><strong>'.fg_symbol().e(fg_num($p['price'])).'</strong> / '.e(strtolower($p['period'])).'</td>';
    echo '</tr></tbody></table></div>';
}

/* Glossary cards: rows of [term, explanation] */
function glossary(array $items): void {
    echo '<div class="glossary">';
    foreach ($items as $i) echo '<div class="gloss-item reveal"><h3>'.e($i[0]).'</h3><p>'.e($i[1]).'</p></div>';
    echo '</div>';
}


/* ---------- Domain price list (includes/domain-prices.txt) ---------- */
function domain_categories(): array {
    return ['P'=>'Popular','B'=>'Business','T'=>'Technology','V'=>'Services','H'=>'Shopping','E'=>'Education','M'=>'Money & Finance','F'=>'Food & Drink','L'=>'Leisure','R'=>'Real Estate','A'=>'Arts & Media','S'=>'Sports','G'=>'Geographic','N'=>'Novelty','O'=>'Country & Other'];
}
function domain_prices(): array {
    static $rows = null;
    if ($rows !== null) return $rows;
    $rows = [];
    $file = __DIR__ . '/domain-prices.txt';
    if (!is_file($file)) return $rows;
    foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if ($line === '' || $line[0] === '#') continue;
        $p = preg_split('/\s+/', trim($line));
        if (count($p) < 5) continue;
        $rows[] = ['tld'=>$p[0], 'new'=>(float)$p[1], 'transfer'=>(float)$p[2], 'renew'=>(float)$p[3], 'cat'=>$p[4]];
    }
    return $rows;
}
function money_fmt(float $v): string { return fg_money($v); }
