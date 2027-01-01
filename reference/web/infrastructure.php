<?php
require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/service-details.php';
$pageTitle = 'Infrastructure & Technology';
$pageDesc  = 'The data center connectivity, network, security and monitoring architecture behind Foxitiguard hosting, Cloud PBX and communication services.';
require __DIR__ . '/includes/header.php';

page_hero('Infrastructure', 'The technology behind <span>every service.</span>',
    'A planned infrastructure approach combining professional data center connectivity, resilient architecture and layered security.',
    [['Security Layers','cybersecurity.php'],['Contact Us','contact.php']],
    [['99.99<span>%</span>','Design uptime target'],['Layered','Security approach'],['Planned','Infrastructure capability']]);
?>

<section class="section">
    <div class="container">
        <?php section_heading('Foundations', 'Designed for reliability.'); ?>
        <div class="infrastructure-grid">
            <?php foreach ($infrastructure as $it): ?>
            <article class="infrastructure-card reveal"><div class="icon-box"><?= icon($it['icon']) ?></div><h3><?= e($it['title']) ?></h3><p><?= e($it['desc']) ?></p></article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section alt">
    <div class="container split">
        <div class="reveal">
            <div class="eyebrow">Architecture</div>
            <h2>Layers that work <span>together.</span></h2>
            <p>Our platform is organised in layers. Each layer has one job and its own protections, which makes problems easier to isolate and fix.</p>
            <?php check_list([
                'Hosting, VPS and email on NVMe storage',
                'Voice platform with SBC and SIP security',
                'Edge DDoS filtering and web application firewall',
                'Monitoring, backup and recovery processes',
            ]); ?>
        </div>
        <div class="stack-diagram reveal">
            <div class="stack-row top"><div class="lbl">Your customers</div><div class="body">Websites · Phone calls · SMS</div></div>
            <div class="stack-row"><div class="lbl">Edge &amp; security</div><div class="body"><b>DDoS</b><b>WAF</b><b>SBC</b></div></div>
            <div class="stack-row"><div class="lbl">Services</div><div class="body"><b>Web hosting</b><b>VPS</b><b>Cloud PBX</b><b>Bulk SMS</b></div></div>
            <div class="stack-row"><div class="lbl">Platform</div><div class="body"><b>Hardened Linux</b><b>KVM</b><b>NVMe storage</b></div></div>
            <div class="stack-row"><div class="lbl">Facility</div><div class="body">Data center connectivity · Power · Network</div></div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php section_heading('Operations', 'How our service model is designed.'); ?>
        <?php feature_grid([
            ['icon'=>'eye','title'=>'Monitoring','desc'=>'The planned operations model includes monitoring of servers, network and voice services to help identify issues early.'],
            ['icon'=>'backup','title'=>'Backup & recovery','desc'=>'The planned service model includes regular backups and recovery procedures to help limit downtime.'],
            ['icon'=>'clock','title'=>'Planned maintenance','desc'=>'Maintenance is scheduled and communicated in advance where possible.'],
            ['icon'=>'security','title'=>'Layered security','desc'=>'Network, server, application and voice protections working together.'],
            ['icon'=>'support','title'=>'Support team','desc'=>'Customers can contact the team by ticket, phone and email; response arrangements will be confirmed with each service.'],
            ['icon'=>'clip','title'=>'Written commitments','desc'=>'Our service commitments are set out in the Service Level Agreement.'],
        ], 3); ?>
    </div>
</section>

<?php service_details('infrastructure'); ?>

<?php cta_band('Questions about our technology?', 'Our team can walk you through the infrastructure behind any service.'); ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
