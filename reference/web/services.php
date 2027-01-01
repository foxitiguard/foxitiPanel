<?php
require __DIR__ . '/includes/config.php';
$pageTitle = 'Our Services';
$pageDesc  = 'Web hosting, domains, Cloud PBX, Business IP Number, call center, cybersecurity and Bulk SMS from Foxitiguard Technologies Bangladesh.';
require __DIR__ . '/includes/header.php';

page_hero('Services', 'Everything your business needs, <span>on one platform.</span>',
    'Choose a single service or combine several. All of them are ordered, billed and supported through the same client portal.',
    [['Get Started', $portal.'/register.php'],['Talk to Sales','contact.php']]);
?>

<section class="section">
    <div class="container">
        <?php section_heading('Service lines', 'Pick the service you need.'); ?>
        <div class="feature-grid cols-3">
            <?php foreach ($services as $s): if (empty($s['core'])) continue; ?>
            <a class="service-card reveal" href="<?= e($s['url']) ?>">
                <div class="icon-box"><?= icon($s['icon']) ?></div>
                <h3><?= e($s['title']) ?></h3><p><?= e($s['desc']) ?></p>
                <span class="more">View details <?= icon('arrow') ?></span>
            </a>
            <?php endforeach; ?>
        </div>
        <?php section_heading('Specialized services', 'Add-ons within the core service categories.', 'VPS, dedicated IP numbers and call-center solutions are presented as supporting services within the four primary business categories.'); ?>
        <div class="feature-grid cols-4">
            <?php foreach ($services as $s): if (!empty($s['core']) || $s['url'] === 'infrastructure.php') continue; ?>
            <a class="service-card reveal" href="<?= e($s['url']) ?>">
                <div class="icon-box"><?= icon($s['icon']) ?></div>
                <h3><?= e($s['title']) ?></h3><p><?= e($s['desc']) ?></p>
                <span class="more">View details <?= icon('arrow') ?></span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section alt">
    <div class="container">
        <?php section_heading('Which service fits?', 'Match a goal to a solution.'); ?>
        <div class="table-wrap reveal">
            <table class="data-table">
                <thead><tr><th>I want to…</th><th>Start with</th></tr></thead>
                <tbody>
                    <tr><td>Put my business website online</td><td><a href="web-hosting.php">Web Hosting</a></td></tr>
                    <tr><td>Run my own app or server with full control</td><td><a href="web-hosting.php#vps">VPS Hosting</a></td></tr>
                    <tr><td>Get a domain name for my business</td><td><a href="domains.php">Domain Registration</a></td></tr>
                    <tr><td>Replace desk phones with a smart business phone system</td><td><a href="cloud-pbx.php">Cloud PBX &amp; VoIP</a></td></tr>
                    <tr><td>Get a professional number customers can call</td><td><a href="business-ip.php">Business IP Number &amp; DID</a></td></tr>
                    <tr><td>Run an inbound or outbound calling team</td><td><a href="call-center.php">Call Center Solutions</a></td></tr>
                    <tr><td>Protect my site, servers and phone lines</td><td><a href="cybersecurity.php">Cybersecurity</a></td></tr>
                    <tr><td>Send OTPs, alerts or promotional messages</td><td><a href="bulk-sms.php">Bulk SMS</a></td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php section_heading('How it works', 'From order to live service.'); ?>
        <div class="steps">
            <div class="step reveal"><h3>Create an account</h3><p>Register once on the client portal. It takes about a minute.</p></div>
            <div class="step reveal"><h3>Choose and order</h3><p>Pick a package, add a domain or options, and check out securely.</p></div>
            <div class="step reveal"><h3>Pay online</h3><p>Pay the invoice from your dashboard. Payment is verified before activation.</p></div>
            <div class="step reveal"><h3>Go live</h3><p>We configure the service and notify you. Support is a ticket away.</p></div>
        </div>
    </div>
</section>

<?php cta_band('Not sure what you need?', 'Tell us about your business and we will recommend the right mix of services.', 'Contact Us', 'contact.php', 'Visit Client Portal', $portal.'/clientarea.php'); ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
