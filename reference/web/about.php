<?php
require __DIR__ . '/includes/config.php';
$pageTitle = 'About Us';
$pageDesc  = 'Foxitiguard Technologies Bangladesh — reliable web hosting, Cloud PBX, cybersecurity and digital infrastructure for businesses across Bangladesh. Based in Jashore.';
require __DIR__ . '/includes/header.php';

page_hero('About Us', 'Technology you can <span>trust with your business.</span>',
    'Foxitiguard Technologies Bangladesh brings hosting, business communication and security together on one platform, so growing companies do not have to assemble it from five different vendors.',
    [['Our Services','services.php'],['Contact Us','contact.php']],
    [['99.99<span>%</span>','Design uptime target'],['4','Core service categories'],['Jashore','Bangladesh HQ']]);
?>

<section class="section">
    <div class="container split">
        <div class="reveal">
            <div class="eyebrow">Who we are</div>
            <h2>One platform. <span>Multiple solutions.</span></h2>
            <p>Foxitiguard Technologies is a full-service Bangladeshi technology platform providing end-to-end hosting, domain, cloud communication, and web security solutions. Its core services include Web Hosting, Domain Registration, Cloud PBX &amp; IP Number with Bulk SMS, and Web Security.</p>
            <p>The client portal brings service orders, billing and customer support together. Security is a foundational part of the service architecture.</p>
            <p>Our goal is simple: give Bangladeshi businesses modern, reliable and affordable digital infrastructure with accessible local contact channels and a clear service model.</p>
        </div>
        <div class="panel dark reveal">
            <h3 style="font-size:20px;margin-bottom:14px">Next Gen Digital Security</h3>
            <p>Our tagline is also our design principle. Every hosting plan, voice channel and messaging service is designed to help protect the customer’s data, identity and uptime.</p>
            <div class="hero-facts" style="margin-top:24px">
                <div><strong>99.99<span>%</span></strong><small>Uptime target</small></div>
                <div><strong>Client</strong><small>Portal-led service</small></div>
                <div><strong>4</strong><small>Core service categories</small></div>
            </div>
        </div>
    </div>
</section>

<section class="section stats-band">
    <div class="container">
        <div class="stat-row">
            <div class="stat reveal"><strong>4</strong><span>Core service categories</span></div>
            <div class="stat reveal"><strong>99.99%</strong><span>Network uptime target</span></div>
            <div class="stat reveal"><strong>Customer</strong><span>Support by contact channels</span></div>
            <div class="stat reveal"><strong>1</strong><span>Client portal for everything</span></div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php section_heading('Mission &amp; Vision', 'Where we are heading.'); ?>
        <div class="feature-grid cols-2">
            <article class="value-card reveal">
                <h3>Our Mission</h3>
                <p>To give Bangladeshi businesses dependable, secure and affordable digital infrastructure — web hosting, cloud communication and cybersecurity — with support that responds when it matters most.</p>
            </article>
            <article class="value-card reveal">
                <h3>Our Vision</h3>
                <p>To become the platform businesses in Bangladesh choose first for hosting, communication and security, and the one they stay with as they grow from startup to enterprise.</p>
            </article>
        </div>
    </div>
</section>

<section class="section alt">
    <div class="container">
        <?php section_heading('What guides us', 'Principles behind every service we build.'); ?>
        <?php feature_grid([
            ['icon'=>'security','title'=>'Security first','desc'=>'Protection is designed into the network, servers, voice platform and client portal from the beginning — not bolted on later.'],
            ['icon'=>'availability','title'=>'Reliability','desc'=>'Our high-availability architecture is designed around a 99.99% target for supported infrastructure.'],
            ['icon'=>'handshake','title'=>'Transparency','desc'=>'Clear prices, clear terms and written policies. Nothing hidden at checkout or in the fine print.'],
            ['icon'=>'support','title'=>'Responsive support','desc'=>'Real people reachable by phone, email and support ticket. Local team that understands the Bangladesh market.'],
            ['icon'=>'bolt','title'=>'Speed to launch','desc'=>'Order online through the client portal and get services activated quickly, without unnecessary paperwork delays.'],
            ['icon'=>'target','title'=>'Built for business','desc'=>'Services sized for SMEs yet ready to scale to larger teams and multi-location operations.'],
        ], 3); ?>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php section_heading('Company at a glance', 'Key facts about Foxitiguard.'); ?>
        <div class="feature-grid cols-3">
            <article class="service-card reveal">
                <div class="icon-box"><?= icon('pin') ?></div>
                <h3>Headquarters</h3>
                <p>348 Hatkhola Road, Jashore-7400, Bangladesh. Local presence with nationwide service reach.</p>
            </article>
            <article class="service-card reveal">
                <div class="icon-box"><?= icon('users') ?></div>
                <h3>Who we serve</h3>
                <p>Startups, SMEs, growing companies and organizations that need reliable hosting, business telephony and security.</p>
            </article>
            <article class="service-card reveal">
                <div class="icon-box"><?= icon('dashboard') ?></div>
                <h3>One client portal</h3>
                <p>Order, renew, manage invoices, open tickets and control all services from a single secure dashboard.</p>
            </article>
            <article class="service-card reveal">
                <div class="icon-box"><?= icon('infrastructure') ?></div>
                <h3>Infrastructure focus</h3>
                <p>NVMe storage, KVM virtualization, Anti-DDoS protection and layered security built into the platform.</p>
            </article>
            <article class="service-card reveal">
                <div class="icon-box"><?= icon('pbx') ?></div>
                <h3>Voice &amp; messaging</h3>
                <p>Cloud PBX, Business IP Numbers, call center solutions and Bulk SMS under one roof.</p>
            </article>
            <article class="service-card reveal">
                <div class="icon-box"><?= icon('lock') ?></div>
                <h3>Security mindset</h3>
                <p>DDoS protection, WAF, server hardening, SIP security and backup options across the service stack.</p>
            </article>
        </div>
    </div>
</section>

<section class="section alt">
    <div class="container">
        <?php section_heading('Our services', 'What we offer under one platform.'); ?>
        <div class="feature-grid cols-3">
            <?php foreach ($services as $s): ?>
            <a class="service-card reveal" href="<?= e($s['url']) ?>">
                <div class="icon-box"><?= icon($s['icon']) ?></div>
                <h3><?= e($s['title']) ?></h3>
                <p><?= e($s['desc']) ?></p>
                <span class="more">Learn more <?= icon('arrow') ?></span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php section_heading('How we work', 'A simple path from idea to live service.'); ?>
        <?php process_steps([
            ['Listen', 'We start by understanding your business, team size and goals.'],
            ['Recommend', 'We suggest the right mix of hosting, voice, messaging and security.'],
            ['Deliver', 'We configure the service and make sure it is ready to use on day one.'],
            ['Support', 'Our local team stays with you through tickets, email and phone.'],
        ]); ?>
    </div>
</section>

<section class="section">
    <div class="container split top">
        <div class="reveal">
            <div class="eyebrow">Get in touch</div>
            <h2>Visit or contact us.</h2>
            <p>Whether you need a first website, a complete business phone system, or security for existing infrastructure — we are ready to help. Call, email or send a message through the contact form.</p>
            <div style="margin-top:28px;display:flex;flex-wrap:wrap;gap:12px">
                <a class="btn btn-primary" href="contact.php">Contact form <?= icon('arrow') ?></a>
                <a class="btn btn-outline" href="tel:<?= e($company['phone']) ?>">Call <?= e($company['phone']) ?></a>
            </div>
        </div>
        <div class="info-stack reveal">
            <div class="info-card">
                <div class="icon-box"><?= icon('pin') ?></div>
                <div><strong>Office</strong><p><?= e($company['address']) ?></p></div>
            </div>
            <div class="info-card">
                <div class="icon-box"><?= icon('pbx') ?></div>
                <div><strong>Phone</strong><p><a href="tel:<?= e($company['phone']) ?>"><?= e($company['phone']) ?></a><br><a href="tel:<?= e($company['phone2']) ?>"><?= e($company['phone2']) ?></a></p></div>
            </div>
            <div class="info-card">
                <div class="icon-box"><?= icon('mail') ?></div>
                <div><strong>Email</strong><p><a href="mailto:<?= e($company['email']) ?>"><?= e($company['email']) ?></a></p></div>
            </div>
            <div class="info-card">
                <div class="icon-box"><?= icon('domain') ?></div>
                <div><strong>Website</strong><p><a href="<?= e($company['url']) ?>"><?= e($company['website']) ?></a></p></div>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
