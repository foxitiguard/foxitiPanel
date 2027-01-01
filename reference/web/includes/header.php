<?php
/*
 * Shared <head> + site header.
 * Set these BEFORE including: $pageTitle, $pageDesc, optional $htmlLang ('en'|'bn'),
 * $extraHead (HTML string), $noindex (bool).
 */
require_once __DIR__ . '/config.php';

$htmlLang  = $htmlLang  ?? 'en';
$pageDesc  = $pageDesc  ?? $company['name'].' — '.$company['tagline'].'.';
$current   = basename(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: 'index.php');
if ($current === '' || $current === '/') $current = 'index.php';
$fullTitle = ($current === 'index.php') ? $pageTitle : $pageTitle.' | '.$company['name'];
$canonical = $company['url'].($current === 'index.php' ? '/' : '/'.$current);

$serviceFiles = array_column($services, 'url');
$isServices   = $current === 'services';
function nav_active(string $file, string $current): string {
    return $file === $current ? ' class="active" aria-current="page"' : '';
}
?>
<!DOCTYPE html>
<html lang="<?= e($htmlLang) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="#111111">
<title><?= e($fullTitle) ?></title>
<meta name="description" content="<?= e($pageDesc) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<link rel="icon" type="image/png" href="<?= e($company['favicon'] ?? '/assets/img/favicon.png') ?>">
<?php if (!empty($noindex)): ?><meta name="robots" content="noindex,nofollow"><?php endif; ?>

<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= e($company['name']) ?>">
<meta property="og:title" content="<?= e($fullTitle) ?>">
<meta property="og:description" content="<?= e($pageDesc) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:image" content="<?= e($company['logo']) ?>">
<meta name="twitter:card" content="summary">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/style.css?v=<?= @filemtime(__DIR__ . '/../assets/css/style.css') ?: 1 ?>">
<noscript><style>.reveal{opacity:1!important;transform:none!important}</style></noscript>

<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type'    => 'Organization',
    'name'     => $company['name'],
    'url'      => $company['url'],
    'logo'     => $company['logo'],
    'slogan'   => $company['tagline'],
    'email'    => $company['email'],
    'telephone'=> $company['phone2'],
    'address'  => ['@type'=>'PostalAddress','streetAddress'=>'348 Hatkhola Road','addressLocality'=>'Jashore','postalCode'=>'7400','addressCountry'=>'BD'],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
</script>
<script>
window.FG_CUR = <?= json_encode(['code' => fg_cur(), 'symbol' => fg_symbol(), 'rate' => FG_USD_BDT_RATE, 'dec' => FG_BDT_DECIMALS, 'cid' => FG_WHMCS_CURRENCY[fg_cur()] ?? null]) ?>;
window.fgMoney = function (v) {
    var c = window.FG_CUR;
    if (c.code === 'BDT') return c.symbol + (v * c.rate).toLocaleString('en-US', {minimumFractionDigits: c.dec, maximumFractionDigits: c.dec});
    return c.symbol + (v % 1 === 0 ? v : v.toFixed(2));
};
</script>
<?= $extraHead ?? '' ?>
</head>
<body<?= isset($bodyClass) ? ' class="'.e($bodyClass).'"' : '' ?>>
<a class="skip-link" href="#main">Skip to content</a>
<div class="top-line"></div>
<div class="topbar">
    <div class="container topbar-in">
        <div class="topbar-info">
            <a href="tel:<?= e($company['phone']) ?>"><?= icon('pbx') ?><span><?= e($company['phone']) ?></span></a>
            <a href="mailto:<?= e($company['email']) ?>"><?= icon('mail') ?><span><?= e($company['email']) ?></span></a>
            <span class="topbar-hours"><?= icon('clock') ?><span><?= e($company['hours']) ?></span></span>
        </div>
        <div class="topbar-right">
            <?= currency_switcher() ?>
            <a class="topbar-portal" href="<?= e($portal) ?>/clientarea.php"><?= icon('user') ?><span>Client Portal</span></a>
        </div>
    </div>
</div>

<header class="site-header" id="siteHeader">
    <div class="container navbar">
        <a href="/" class="brand" aria-label="<?= e($company['name']) ?> — Home">
            <img src="<?= e($company['logo']) ?>" alt="Foxitiguard logo" width="240" height="54">
        </a>

        <button class="menu-toggle" id="menuToggle" aria-expanded="false" aria-controls="mainNav" aria-label="Open menu">
            <span class="ico-open"><?= icon('menu') ?></span><span class="ico-close"><?= icon('close') ?></span>
        </button>

        <div class="nav-wrap" id="mainNav">
            <nav class="main-nav" aria-label="Main menu">
                <a href="/"<?= nav_active('index.php', $current) ?>>Home</a>
                <a href="/about"<?= nav_active('about', $current) ?>>About Us</a>

                <div class="has-sub<?= $isServices ? ' active' : '' ?>">
                    <a href="/services" class="sub-link"<?= $current === 'services' ? ' aria-current="page"' : '' ?>>Services</a>
                    <button type="button" class="sub-toggle" aria-expanded="false" aria-label="Show service pages"><?= icon('chev') ?></button>
                    <div class="sub-menu">
                        <?php foreach ($services as $s): if (empty($s['core'])) continue; ?>
                        <a href="<?= e($s['url']) ?>"<?= nav_active($s['url'], $current) ?>>
                            <span class="sm-ico"><?= icon($s['icon']) ?></span><span><?= e($s['title']) ?></span>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <a href="/infrastructure"<?= nav_active('infrastructure', $current) ?>>Infrastructure</a>
                <a href="/support"<?= nav_active('support', $current) ?>>FAQ &amp; Support</a>
                <a href="/contact"<?= nav_active('contact', $current) ?>>Contact Us</a>
            </nav>

            <div class="nav-buttons">
                <?= currency_switcher() ?>
                <a class="btn btn-outline btn-sm" href="<?= e($portal) ?>/clientarea.php"><?= icon('user') ?> Client Login</a>
                <a class="btn btn-primary btn-sm" href="<?= e(portal_url($portal.'/register.php')) ?>">Get Started</a>
            </div>
        </div>
    </div>
</header>

<main id="main">
