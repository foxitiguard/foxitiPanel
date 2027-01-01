<?php
require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/service-details.php';
$pageTitle = 'Cybersecurity';
$pageDesc  = 'Multi-layer cybersecurity from Foxitiguard: DDoS protection, next-generation WAF, Linux server hardening, voice and SIP security, backup and recovery.';
require __DIR__ . '/includes/header.php';

page_hero('Cybersecurity', 'Protection at <span>every layer.</span>',
    'From the network edge to your website, servers and phone lines, we build security into the platform so your business is harder to attack and quicker to recover.',
    [['Ask About Security','contact.php'],['See Hosting Plans','web-hosting.php']],
    [['5','Protection layers'],['DDoS','Anti-DDoS on VPS plans'],['SBC','Voice & SIP security']]);
?>

<section class="section">
    <div class="container security-layout">
        <div class="security-intro reveal">
            <div class="eyebrow">Defense in depth</div>
            <h2>One weak point is <span>one too many.</span></h2>
            <p>Attackers look for the easiest door: an unpatched server, a vulnerable plugin, an open SIP port. A layered approach means a failure in one layer does not expose everything else.</p>
            <div class="security-note">A multi-layer security approach designed to help protect infrastructure, applications, communication and business data. No system can be made completely immune; we focus on reducing risk and recovering quickly.</div>
        </div>
        <div class="security-stack">
            <?php foreach ($securityLayers as $i => $layer): ?>
            <div class="security-layer reveal"><div class="icon-box"><?= icon($layer['icon']) ?></div>
                <div><h3><?= e($layer['title']) ?></h3><p><?= e($layer['desc']) ?></p></div><div class="layer-number">0<?= $i + 1 ?></div></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section alt">
    <div class="container">
        <?php section_heading('What each layer does', 'Protection explained in plain language.'); ?>
        <?php feature_grid([
            ['icon'=>'ddos','title'=>'DDoS protection','desc'=>'Filters floods of junk traffic at the network edge so real visitors can still reach you.'],
            ['icon'=>'waf','title'=>'Web application firewall','desc'=>'Blocks common attacks such as SQL injection and malicious bots before they reach your site.'],
            ['icon'=>'linux','title'=>'Server hardening','desc'=>'Locks down the Linux kernel and server configuration to shrink the attack surface.'],
            ['icon'=>'voice','title'=>'Voice & SIP security','desc'=>'Session border controllers and fraud rules help stop toll fraud and SIP scanning.'],
            ['icon'=>'lock','title'=>'Encryption','desc'=>'Protects data in transit and at rest so intercepted traffic is unreadable.'],
            ['icon'=>'backup','title'=>'Backup & recovery','desc'=>'Regular backups and a recovery plan limit downtime after an incident.'],
            ['icon'=>'infrastructure','title'=>'Resource isolation','desc'=>'VPS plans give you your own allocated resources, so a noisy neighbour cannot slow you down.'],
            ['icon'=>'globe','title'=>'Secure internet access','desc'=>'Voice and web services are reached over protected internet connections, with no exposed legacy lines.'],
            ['icon'=>'support','title'=>'Engineer support','desc'=>'Our engineers help investigate and resolve security and technical issues.'],
        ], 3); ?>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php section_heading('Security services', 'Find weaknesses before attackers do.', 'Beyond the protection built into our platform, we can help assess and strengthen your own systems. Scope and pricing depend on your environment.'); ?>
        <?php feature_grid([
            ['icon'=>'search','title'=>'Vulnerability assessment','desc'=>'Scan your systems for weak points and receive clear recommendations for fixing them.'],
            ['icon'=>'target','title'=>'Penetration testing','desc'=>'Simulated attacks show how far a real intruder could get, so you can close the gaps first.'],
            ['icon'=>'waf','title'=>'Web application scanning','desc'=>'Check your site or app for security flaws, including during development releases.'],
            ['icon'=>'clip','title'=>'Source code review','desc'=>'Review application code for security problems without slowing your developers down.'],
            ['icon'=>'mail','title'=>'Email security','desc'=>'Guard against spam, phishing, malware and ransomware arriving by email.'],
            ['icon'=>'users','title'=>'Endpoint security','desc'=>'Protect staff computers and phones from viruses, worms and trojans.'],
            ['icon'=>'eye','title'=>'Security monitoring (SIEM)','desc'=>'Collect activity from devices and networks to spot threats and respond quickly.'],
            ['icon'=>'lock','title'=>'Privileged access control','desc'=>'Tightly control and record accounts that hold administrator-level rights.'],
            ['icon'=>'handshake','title'=>'Compliance guidance','desc'=>'Help working toward international standards such as ISO 27001 for information security.'],
        ], 3); ?>
        <p class="plans-note"><a href="contact.php">Ask for a security assessment <?= icon('arrow') ?></a></p>
    </div>
</section>

<section class="section alt">
    <div class="container split">
        <div class="reveal">
            <div class="eyebrow">Your part</div>
            <h2>Security is <span>shared.</span></h2>
            <p>We secure the platform. A few habits on your side close the rest of the gap:</p>
            <?php check_list([
                'Use strong, unique passwords and keep login details private.',
                'Keep your CMS, themes and plugins up to date.',
                'Keep your own backup of critical data.',
                'Report anything suspicious to support right away.',
            ]); ?>
        </div>
        <div class="panel dark reveal">
            <h3 style="font-size:20px;margin-bottom:12px">Under attack or suspect a breach?</h3>
            <p>Open a priority support ticket or call us. Tell us the affected domain or server and what you saw, and we will start investigating.</p>
            <div class="hero-actions" style="margin-top:20px">
                <a class="btn btn-primary" href="<?= e($portal) ?>/submitticket.php">Open a ticket <?= icon('arrow') ?></a>
                <a class="btn btn-light" href="tel:<?= e($company['phone']) ?>"><?= e($company['phone']) ?></a>
            </div>
        </div>
    </div>
</section>

<?php service_details('cybersecurity'); ?>

<?php cta_band('Build on a secure foundation', 'Choose hosting, Cloud PBX or a custom solution designed with security from day one.'); ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
