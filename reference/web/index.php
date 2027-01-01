<?php
require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/data.php';

$pageTitle = 'Foxitiguard Technologies Bangladesh | Hosting, Cloud PBX, Cybersecurity & Bulk SMS';
$pageDesc  = 'Foxitiguard Technologies Bangladesh — Next Gen Digital Security. Web hosting, domain registration, Cloud PBX, Business IP Number, call center, Bulk SMS and cybersecurity.';
require __DIR__ . '/includes/header.php';
?>

<section class="hero hero-v2">
    <div class="hero-bg" aria-hidden="true"></div>
    <div class="container hero-grid">
        <div class="hero-content reveal">
            <div class="eyebrow">Next Gen Digital Security</div>
            <h1>Build your business on <span>secure technology.</span></h1>
            <p class="hero-desc">
                A full-service Bangladeshi technology platform providing end-to-end hosting, domain, cloud communication, and web security solutions.
            </p>
            <div class="hero-actions">
                <a href="services.php" class="btn btn-primary">Explore Our Services <?= icon('arrow') ?></a>
                <a href="<?= e(portal_url($portal.'/register.php')) ?>" class="btn btn-outline">Create Free Account</a>
            </div>
            <ul class="hero-tags" aria-label="Services">
                <li>Web Hosting</li><li>Domain Registration</li><li>Cloud PBX &amp; IP Number</li><li>Bulk SMS</li><li>Web Security</li>
            </ul>
        </div>

        <div class="hero-visual reveal">
            <div class="hv-ring" aria-hidden="true"></div>
            <div class="hv-stage">
            <div class="visual-card">
                <div class="visual-top">
                    <strong>FOXITIGUARD PLATFORM</strong>
                    <small>Digital Services</small>
                </div>
                <div class="server-stack">
                    <a class="server-unit" href="web-hosting.php">
                        <div class="icon-box"><?= icon('hosting') ?></div>
                        <div><strong>Hosting &amp; Domains</strong><small>NVMe hosting, VPS, domain registration</small></div>
                    </a>
                    <a class="server-unit" href="cloud-pbx.php">
                        <div class="icon-box"><?= icon('pbx') ?></div>
                        <div><strong>Cloud Communication</strong><small>Cloud PBX, IP Number, call center</small></div>
                    </a>
                    <a class="server-unit" href="cybersecurity.php">
                        <div class="icon-box"><?= icon('security') ?></div>
                        <div><strong>Security Architecture</strong><small>WAF, DDoS, server and voice protection</small></div>
                    </a>
                </div>
                <div class="visual-bottom">One platform. Multiple solutions.</div>
            </div>
            <div class="float-badge fb-1" aria-hidden="true"><?= icon('ddos') ?><div><strong>Anti-DDoS</strong><small>Network protection</small></div></div>
            <div class="float-badge fb-2" aria-hidden="true"><?= icon('pbx') ?><div><strong>Cloud PBX</strong><small>Free IP number</small></div></div>
            </div>
        </div>
    </div>

    <div class="container">
        <ul class="hero-strip">
            <li><?= icon('availability') ?><div><strong>99.99% design target</strong><small>Planned reliability architecture</small></div></li>
            <li><?= icon('support') ?><div><strong>Customer support</strong><small>Email and client-portal enquiries</small></div></li>
            <li><?= icon('security') ?><div><strong>Multi-layer security</strong><small>WAF, DDoS, server &amp; voice</small></div></li>
            <li><?= icon('dashboard') ?><div><strong>One client portal</strong><small>Order, pay and manage</small></div></li>
        </ul>
    </div>
</section>

<!-- ================= DOMAIN SEARCH ================= -->
<section class="domain-section" id="domain">
    <div class="container">
        <div class="domain-card reveal">
            <div class="domain-heading">
                <h2>Find your domain name.</h2>
                <p>Check availability and yearly price instantly. Register securely in a few clicks.</p>
            </div>

            <form class="domain-form" id="domainForm" action="<?= e($portal) ?>/cart.php" method="get" role="search" novalidate>
                <input type="hidden" name="a" value="add">
                <input type="hidden" name="domain" value="register"><?php if (!empty(FG_WHMCS_CURRENCY[fg_cur()])): ?><input type="hidden" name="currency" value="<?= (int)FG_WHMCS_CURRENCY[fg_cur()] ?>"><?php endif; ?>
                <label class="sr-only" for="domainQuery">Domain name</label>
                <div class="domain-input-wrap">
                    <span class="domain-input-icon"><?= icon('search') ?></span>
                    <input type="text" id="domainQuery" name="query" placeholder="Enter your domain name, e.g. yourbusiness.com"
                           autocomplete="off" autocapitalize="off" spellcheck="false" inputmode="url" required>
                </div>
                <button type="submit" class="btn btn-primary domain-btn">Search Domain</button>
            </form>
            <p class="domain-error" id="domainError" role="alert" hidden>Enter a valid domain name, for example yourbusiness.com.</p>
            <div class="domain-results" id="domainResults" aria-live="polite" hidden></div>

            <div class="tld-prices" aria-label="Popular domain extensions">
                <?php foreach ($tldPrices as $ext => $price): ?>
                <button type="button" class="tld-chip" data-tld="<?= e($ext) ?>"><strong><?= e($ext) ?></strong><span><?= fg_symbol() ?><?= e(fg_num($price)) ?><small>/yr</small></span></button>
                <?php endforeach; ?>
            </div>

            <div class="domain-links">
                <a href="<?= e($portal) ?>/cart.php?a=add&amp;domain=transfer">Transfer a domain</a><span>•</span>
                <a href="domains.php#prices">View domain pricing</a><span>•</span>
                <a href="domains.php">All domain prices</a>
            </div>
        </div>
    </div>
</section>

<!-- ================= PRODUCTS (one card per product, details on its own page) ================= -->
<?php
$cheapest = function (array $plans): array { $b = $plans[0]; foreach ($plans as $p) if ((float)$p['price'] < (float)$b['price']) $b = $p; return $b; };
$domMin = 0; foreach (domain_prices() as $r) if ($r['new'] > 0 && ($domMin == 0 || $r['new'] < $domMin)) $domMin = $r['new'];
$products = [
    ['key'=>'hosting', 'icon'=>'hosting', 'title'=>'Web Hosting', 'url'=>'web-hosting.php', 'price'=>$cheapest($packages['hosting'])['price'], 'unit'=>fg_cur().' / month',
     'desc'=>'NVMe-powered web hosting with FoxitiPanel, free SSL and daily backup for business websites.',
     'uses'=>['Company & business websites','WordPress, blogs and news portals','Online shops on PHP & MySQL','Business email on your domain'],
     'perks'=>['NVMe storage','Free SSL','Daily backup','Uptime target'], 'btn'=>'Explore Web Hosting'],
    ['key'=>'domain', 'icon'=>'domain', 'title'=>'Domain Registration', 'url'=>'domains.php', 'price'=>($domMin > 0 ? (float)$domMin : 2.0), 'unit'=>fg_cur().' / year',
     'desc'=>'Register and manage domain names including .com, .com.bd and .bd from one client portal.',
     'uses'=>['Company name and brand','Bangladesh business domains','Online stores and blogs','Professional domain email'],
     'perks'=>['1,000+ extensions','DNS management','Renewal reminders','Transfer support'], 'btn'=>'Explore Domains'],
    ['key'=>'pbx', 'icon'=>'pbx', 'title'=>'Cloud PBX, IP Number & Bulk SMS', 'url'=>'cloud-pbx.php', 'price'=>$cheapest($packages['pbx'])['price'], 'unit'=>fg_cur().' / month',
     'desc'=>'Business communication services covering Cloud PBX, IP numbers, call-center solutions and Bulk SMS.',
     'uses'=>['Office and branch phone systems','Sales and customer support teams','Business IP numbers and DID','OTP, alerts and messaging campaigns'],
     'perks'=>['Cloud PBX','IP Number & DID','Call-center solutions','Bulk SMS'], 'btn'=>'Explore Communication'],
    ['key'=>'security', 'icon'=>'security', 'title'=>'Web Security', 'url'=>'cybersecurity.php', 'price'=>null, 'unit'=>'Scope-based quotation',
     'desc'=>'Security services designed to help protect websites, applications, servers and business communications.',
     'uses'=>['Website and application security','Vulnerability assessment','Penetration testing','Server and infrastructure hardening'],
     'perks'=>['WAF & DDoS protection','Security assessment','Hardening guidance','Risk reduction'], 'btn'=>'Explore Web Security'],
];
?>
<section class="section products-section" id="packages">
    <div class="container">
        <?php section_heading('Our packages', 'Choose a service, <br>see what it offers.', 'Select a service below for a short summary, then open its page for every plan, resource and price. '.fg_prices_in().', VAT excluded.'); ?>

        <div class="tabs reveal" role="tablist" aria-label="Services">
            <?php foreach ($products as $i => $p): ?>
            <button type="button" class="tab-btn<?= $i === 0 ? ' active' : '' ?>" role="tab" id="tab-<?= e($p['key']) ?>"
                    aria-controls="panel-<?= e($p['key']) ?>" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>" data-tab="<?= e($p['key']) ?>">
                <?= icon($p['icon']) ?><span><?= e($p['title']) ?></span>
            </button>
            <?php endforeach; ?>
        </div>

        <?php foreach ($products as $i => $p): ?>
        <div class="tab-panel<?= $i === 0 ? ' active' : '' ?>" id="panel-<?= e($p['key']) ?>" role="tabpanel" aria-labelledby="tab-<?= e($p['key']) ?>"<?= $i === 0 ? '' : ' hidden' ?>>
            <article class="product-card product-panel">
                <div class="product-main">
                    <div class="product-head">
                        <div class="icon-box"><?= icon($p['icon']) ?></div>
                        <h3><?= e($p['title']) ?></h3>
                    </div>
                    <p class="product-desc"><?= e($p['desc']) ?></p>
                    <div class="product-label">Great for</div>
                    <ul class="product-uses">
                        <?php foreach ($p['uses'] as $u): ?><li><?= icon('check') ?><span><?= e($u) ?></span></li><?php endforeach; ?>
                    </ul>
                    <div class="product-perks">
                        <?php foreach ($p['perks'] as $k): ?><span><?= e($k) ?></span><?php endforeach; ?>
                    </div>
                </div>
                <div class="product-side">
                    <?php if ($p['price'] !== null): ?>
                    <div class="product-price"><small>Starting from</small><strong><span><?= fg_symbol() ?></span><?= e(fg_num($p['price'])) ?></strong><em><?= e($p['unit']) ?></em></div>
                    <?php else: ?>
                    <div class="product-price"><small>Engagement model</small><strong>Custom</strong><em><?= e($p['unit']) ?></em></div>
                    <?php endif; ?>
                    <a class="btn btn-primary product-btn" href="<?= e($p['url']) ?>"><?= e($p['btn']) ?> <?= icon('arrow') ?></a>
                    <small class="product-note"><?= $p['price'] !== null ? 'Plans, resources and answers are on the next page.' : 'Scope and pricing depend on your security requirements.' ?></small>
                </div>
            </article>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- ================= SERVICES ================= -->
<section class="section services-section" id="services">
    <div class="container">
        <?php section_heading('What we build', 'Technology solutions for <br>modern businesses.', 'Everything your business needs to get online, stay connected and stay protected.'); ?>
        <div class="feature-grid cols-4">
            <?php foreach ($services as $s): if (empty($s['core'])) continue; ?>
            <a class="service-card reveal" href="<?= e($s['url']) ?>">
                <div class="icon-box"><?= icon($s['icon']) ?></div>
                <h3><?= e($s['title']) ?></h3>
                <p><?= e($s['desc']) ?></p>
                <span class="more">Learn more <?= icon('arrow') ?></span>
            </a>
            <?php endforeach; ?>
            <a class="service-card reveal" href="<?= e($portal) ?>/clientarea.php" style="background:#111;border-color:#111;color:#fff">
                <div class="icon-box" style="background:var(--red);color:#fff"><?= icon('dashboard') ?></div>
                <h3 style="color:#fff">Client Portal</h3>
                <p style="color:#c4c4ca">Order, pay and manage every service in one dashboard.</p>
                <span class="more" style="color:#ff6b77">Sign in <?= icon('arrow') ?></span>
            </a>
        </div>
    </div>
</section>

<section class="stats-band">
    <div class="container stats-grid">
        <div class="stat-item reveal"><strong>99.99<span>%</span></strong><small>Uptime target</small></div>
        <div class="stat-item reveal"><strong>Secure</strong><small>Service-first approach</small></div>
        <div class="stat-item reveal"><strong>Layered</strong><small>Infrastructure approach</small></div>
    </div>
</section>

<!-- ================= WHMCS PORTAL ================= -->
<section class="section" id="portal">
    <div class="container split">
        <div class="reveal">
            <div class="eyebrow">Client portal</div>
            <h2>One portal for <span>everything you buy.</span></h2>
            <p>The Foxitiguard client portal brings account registration, service orders, billing and customer requests together.</p>
            <div class="hero-actions" style="margin-top:26px">
                <a class="btn btn-primary" href="<?= e($portal) ?>/clientarea.php">Client Login <?= icon('arrow') ?></a>
                <a class="btn btn-outline" href="<?= e($portal) ?>/register.php">Create Account</a>
            </div>
        </div>
        <div class="portal-grid reveal" style="grid-template-columns:repeat(2,1fr)">
            <a class="portal-item" href="<?= e($portal) ?>/register.php"><?= icon('user') ?>Login &amp; registration</a>
            <a class="portal-item" href="<?= e($portal) ?>/cart.php"><?= icon('cart') ?>Order &amp; shopping cart</a>
            <a class="portal-item" href="<?= e($portal) ?>/clientarea.php?action=invoices"><?= icon('invoice') ?>Invoices</a>
            <a class="portal-item" href="<?= e($portal) ?>/clientarea.php?action=invoices"><?= icon('card') ?>Online payment</a>
            <a class="portal-item" href="<?= e($portal) ?>/submitticket.php"><?= icon('ticket') ?>Support tickets</a>
            <a class="portal-item" href="<?= e($portal) ?>/clientarea.php"><?= icon('dashboard') ?>Client dashboard</a>
        </div>
    </div>
</section>

<!-- ================= INFRASTRUCTURE ================= -->
<section class="section infrastructure-section" id="infrastructure">
    <div class="container">
        <?php section_heading('Built for reliability', 'Infrastructure that <br>supports your business.', 'Our technology approach focuses on service reliability, connectivity and customer support.'); ?>
        <div class="infrastructure-grid">
            <?php foreach ($infrastructure as $item): ?>
            <article class="infrastructure-card reveal">
                <div class="icon-box"><?= icon($item['icon']) ?></div>
                <h3><?= e($item['title']) ?></h3>
                <p><?= e($item['desc']) ?></p>
            </article>
            <?php endforeach; ?>
        </div>
        <p class="plans-note"><a href="infrastructure.php">See our infrastructure &amp; technology <?= icon('arrow') ?></a></p>
    </div>
</section>

<!-- ================= SECURITY ================= -->
<section class="section security-section" id="security">
    <div class="container security-layout">
        <div class="security-intro reveal">
            <div class="eyebrow">Security by design</div>
            <h2>Your business deserves <span>more protection.</span></h2>
            <p>Security is not an add-on. It is part of the architecture we build, from the network edge to the voice platform.</p>
            <div class="security-note">A multi-layer security approach designed to help protect infrastructure, applications, communication and business data.</div>
            <a class="btn btn-dark" href="cybersecurity.php" style="margin-top:24px">Explore cybersecurity <?= icon('arrow') ?></a>
        </div>
        <div class="security-stack">
            <?php foreach ($securityLayers as $i => $layer): ?>
            <div class="security-layer reveal">
                <div class="icon-box"><?= icon($layer['icon']) ?></div>
                <div><h3><?= e($layer['title']) ?></h3><p><?= e($layer['desc']) ?></p></div>
                <div class="layer-number">0<?= $i + 1 ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php cta_band('Ready to get started?', 'Create your free account and order in minutes, or talk to our team about a custom solution.'); ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
