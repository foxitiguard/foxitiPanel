<?php
require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/data.php';
require __DIR__ . '/includes/service-details.php';
$pageTitle = 'Web Hosting in Bangladesh';
$pageDesc  = 'Explore Web Hosting, KVM VPS and Dedicated Hosting solutions from Foxitiguard Technologies Bangladesh. Compare hosting packages and resources in one place.';
require __DIR__ . '/includes/header.php';

page_hero('Web Hosting', 'Fast web hosting for <span>websites that never sleep.</span>',
    'NVMe storage, FoxitiPanel, free SSL and free daily backup on every plan, with local support when you need it.',
    [['View Plans','#plans'],['Compare Resources','#compare']],
    [['From <span>'.fg_symbol().e(fg_num($packages['hosting'][0]['price'])).'</span>','Per month'],['99.9<span>%</span>','Design uptime target'],['NVMe','Storage on every plan']]);
?>

<section class="section">
    <div class="container split top">
        <div class="reveal">
            <div class="eyebrow">What is web hosting?</div>
            <h2>The home of your <span>website.</span></h2>
            <p>Web hosting is the service that keeps your website files, email and databases on a powerful server connected to the internet around the clock, so visitors can open your site at any time.</p>
            <p>With Foxitiguard you get fast NVMe storage, our own FoxitiPanel control panel, a free SSL certificate for HTTPS and free daily backup. You can start small and upgrade to a bigger plan from your client dashboard as your traffic grows.</p>
            <div class="hero-actions" style="margin-top:24px">
                <a class="btn btn-primary" href="#plans">See plans &amp; prices <?= icon('arrow') ?></a>
                <a class="btn btn-outline" href="domains.php">Need a domain first?</a>
            </div>
        </div>
        <div class="panel reveal">
            <h3 style="font-size:18px;margin-bottom:12px">What you can host</h3>
            <?php check_list([
                'Company and business websites',
                'WordPress sites, blogs and news portals',
                'Online shops built on PHP and MySQL',
                'Portfolio, school, NGO and personal sites',
                'Professional email on your own domain',
                'Landing pages for campaigns and ads',
            ]); ?>
        </div>
    </div>
</section>

<section class="section packages-section alt" id="plans">
    <div class="container">
        <?php section_heading('Hosting solutions', 'Choose the hosting platform that fits your needs.', 'Explore Web Hosting, VPS and Dedicated Hosting in one place. '.fg_prices_in().', VAT excluded.'); ?>
        <div class="tabs hosting-tabs reveal" role="tablist" aria-label="Hosting solutions">
            <button type="button" class="tab-btn active" role="tab" id="tab-hosting" aria-controls="panel-hosting" aria-selected="true" data-tab="hosting"><?= icon('hosting') ?><span>Web Hosting</span></button>
            <button type="button" class="tab-btn" role="tab" id="tab-vps" aria-controls="panel-vps" aria-selected="false" data-tab="vps"><?= icon('infrastructure') ?><span>VPS Hosting</span></button>
            <button type="button" class="tab-btn" role="tab" id="tab-dedicated" aria-controls="panel-dedicated" aria-selected="false" data-tab="dedicated"><?= icon('datacenter') ?><span>Dedicated Hosting</span></button>
        </div>

        <div class="tab-panel active" id="panel-hosting" role="tabpanel" aria-labelledby="tab-hosting">
            <?php section_heading('Web hosting plans', 'Choose the plan that fits your website.', fg_prices_in().', VAT excluded. Upgrade any time from your client dashboard.'); ?>
            <?php render_plans($packages['hosting']); ?>
            <div class="hosting-panel-links"><a class="btn btn-outline" href="#compare">Compare Web Hosting resources <?= icon('arrow') ?></a></div>
        </div>

        <div class="tab-panel" id="panel-vps" role="tabpanel" aria-labelledby="tab-vps" hidden>
            <?php section_heading('VPS hosting plans', 'Your own virtual server, with full control.', 'Choose a VPS configuration. Every plan includes KVM virtualization and full root access. '.fg_prices_in().', VAT excluded.'); ?>
            <?php $vpsJson = array_map(static function($p) { $features=[]; foreach($p['features'] as $f) $features[]=['value'=>$f[0], 'label'=>$f[1]]; return ['name'=>$p['name'], 'price'=>$p['price'], 'period'=>$p['period'], 'url'=>$p['url'], 'features'=>$features]; }, $packages['vps']); ?>
            <div class="vps-selector reveal" data-vps-plans="<?= e(json_encode($vpsJson, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE)) ?>">
                <div class="vps-range-head"><strong id="vpsPlanName"><?= e($packages['vps'][0]['name']) ?></strong><span><?= count($packages['vps']) ?> configurations</span></div>
                <input type="range" id="vpsPlanRange" min="0" max="<?= count($packages['vps'])-1 ?>" value="0" step="1" aria-label="Select VPS plan">
                <div class="vps-range-labels"><?php foreach($packages['vps'] as $i=>$vp): ?><span><?= e(str_replace('FOXITI-VPS ','',$vp['name'])) ?></span><?php endforeach; ?></div>
                <div class="vps-spec-grid" id="vpsSpecs"><?php foreach(array_slice($packages['vps'][0]['features'],0,4) as $f): ?><div><small><?= e($f[1]) ?></small><strong><?= e($f[0]) ?></strong></div><?php endforeach; ?></div>
                <div class="vps-order-row"><div><small>Monthly price</small><strong id="vpsPlanPrice"><?= fg_symbol().e(fg_num($packages['vps'][0]['price'])) ?></strong><span>/ month</span></div><a class="btn btn-primary" id="vpsOrderButton" href="<?= e(portal_url($packages['vps'][0]['url'])) ?>">Order Now <?= icon('arrow') ?></a></div>
                <p class="vps-selector-note">Need more resources? Contact our team for a custom VPS configuration.</p>
            </div>
            <div class="hosting-panel-links"><a class="btn btn-outline" href="<?= e($portal.'/index.php?rp=/store/vps-hosting') ?>">View all VPS options <?= icon('arrow') ?></a></div>
            <div class="vps-benefits">
                <?php section_heading('The benefits of Foxitiguard VPS', 'Flexible server power with control built in.'); ?>
                <?php feature_grid([
                    ['icon'=>'linux','title'=>'Full Root Access','desc'=>'Install and configure software with administrator-level control.'],
                    ['icon'=>'bolt','title'=>'NVMe Storage','desc'=>'Fast storage for websites, databases and applications.'],
                    ['icon'=>'ddos','title'=>'Anti-DDoS Protection','desc'=>'Network protection designed to help mitigate malicious traffic.'],
                    ['icon'=>'backup','title'=>'Weekly Snapshot','desc'=>'A saved server state to support recovery when needed.'],
                    ['icon'=>'globe','title'=>'IPv4 & IPv6','desc'=>'IP connectivity included with VPS configurations.'],
                    ['icon'=>'support','title'=>'Local Support','desc'=>'Reach our support team through the client portal.'],
                ], 3); ?>
            </div>
        </div>

        <div class="tab-panel" id="panel-dedicated" role="tabpanel" aria-labelledby="tab-dedicated" hidden>
            <?php section_heading('Dedicated hosting plans', 'Enterprise-grade dedicated server configurations.', 'Choose a processor family and review the available server configurations. All prices and resources are shown as provided.'); ?>
            <?php
            $dedicatedGroups = [
                ['title'=>'Intel Xeon CPU Series','desc'=>'Enterprise-grade Intel Xeon processors, single and dual CPU, built for demanding multi-threaded workloads.','brand'=>'intel','plans'=>[
                    ['name'=>'2× Intel Xeon E5-2667 v4','cpu'=>'16 cores / 32 threads · 3.2–3.6 GHz','network'=>'1 Gbps port · 30 TB transfer','memory'=>'64 GB DDR4 ECC','storage'=>'2 × 960 GB SSD','price'=>'19500'],
                    ['name'=>'2× Intel Xeon E5-2680 v4','cpu'=>'28 cores / 56 threads · 2.4–3.3 GHz','network'=>'1 Gbps port · 50 TB transfer','memory'=>'128 GB DDR4 ECC','storage'=>'2 × 960 GB SSD','price'=>'24500'],
                    ['name'=>'2× Intel Xeon Platinum 8173M','cpu'=>'56 cores / 112 threads · 2.0–3.5 GHz','network'=>'1 Gbps port · 100 TB transfer','memory'=>'256 GB DDR4 ECC','storage'=>'2 × 1.92 TB NVMe','price'=>'44500'],
                ]],
                ['title'=>'AMD Ryzen & EPYC Series','desc'=>'AMD Ryzen for high clock speeds and fast response times, and AMD EPYC for many cores and lots of memory.','brand'=>'amd','plans'=>[
                    ['name'=>'AMD Ryzen 7 3700X','cpu'=>'8 cores / 16 threads · 3.6–4.4 GHz','network'=>'1 Gbps port · 30 TB transfer','memory'=>'32 GB DDR4','storage'=>'1 × 1 TB NVMe','price'=>'14500'],
                    ['name'=>'AMD Ryzen 9 3900X','cpu'=>'12 cores / 24 threads · 3.8–4.6 GHz','network'=>'1 Gbps port · 30 TB transfer','memory'=>'64 GB DDR4','storage'=>'2 × 1 TB NVMe','price'=>'19500'],
                    ['name'=>'AMD Ryzen 9 5950X','cpu'=>'16 cores / 32 threads · 3.4–4.9 GHz','network'=>'1 Gbps port · 50 TB transfer','memory'=>'64 GB DDR4','storage'=>'2 × 1 TB NVMe','price'=>'27500'],
                    ['name'=>'AMD Ryzen 9 7950X','cpu'=>'16 cores / 32 threads · 4.5–5.7 GHz','network'=>'1 Gbps port · 100 TB transfer','memory'=>'64 GB DDR5','storage'=>'2 × 2 TB NVMe Gen4','price'=>'34500'],
                ]],
            ];
            foreach ($dedicatedGroups as $group): ?>
                <section class="dedicated-series">
                    <div class="dedicated-series-head">
                        <span class="dedicated-brand <?= e($group['brand']) ?>"><?= $group['brand']==='intel' ? 'intel' : 'AMD' ?></span>
                        <div><h3><?= e($group['title']) ?></h3><p><?= e($group['desc']) ?></p></div>
                    </div>
                    <div class="dedicated-server-grid">
                        <?php foreach ($group['plans'] as $plan): ?>
                        <article class="dedicated-server-card">
                            <span class="server-status">DEDICATED CONFIGURATION</span>
                            <h4><?= e($plan['name']) ?></h4>
                            <p class="server-cpu"><?= e($plan['cpu']) ?></p>
                            <p class="server-network"><?= e($plan['network']) ?></p>
                            <div class="server-specs">
                                <div><small>MEMORY</small><strong><?= e($plan['memory']) ?></strong></div>
                                <div><small>STORAGE</small><strong><?= e($plan['storage']) ?></strong></div>
                            </div>
                            <div class="server-price"><?= fg_symbol() ?><?= number_format((float)$plan['price']) ?>.00</div>
                            <span class="btn btn-tba server-coming" aria-disabled="true">Coming Soon</span>
                        </article>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section" id="compare">
    <div class="container">
        <div class="section-heading" id="compareHeading">
            <div class="eyebrow">Compare resources</div>
            <h2 id="compareTitle">Compare Web Hosting resources</h2>
            <p id="compareDesc">See exactly what each Web Hosting plan includes.</p>
        </div>
        <div class="compare-panel active" data-compare-for="hosting"><?php plan_compare($packages['hosting']); ?></div>
        <div class="compare-panel" data-compare-for="vps" hidden><?php plan_compare($packages['vps']); ?></div>
        <div class="compare-panel" data-compare-for="dedicated" hidden>
            <div class="table-wrap"><table class="data-table compare-table">
                <thead><tr><th>Configuration</th><th>CPU</th><th>Memory</th><th>Storage</th><th>Network / Transfer</th><th>Price</th></tr></thead><tbody>
                <?php foreach ($dedicatedGroups as $group) foreach ($group['plans'] as $plan): ?>
                <tr><th><?= e($plan['name']) ?></th><td><?= e($plan['cpu']) ?></td><td><?= e($plan['memory']) ?></td><td><?= e($plan['storage']) ?></td><td><?= e($plan['network']) ?></td><td><strong><?= fg_symbol() ?><?= number_format((float)$plan['price']) ?>.00</strong></td></tr>
                <?php endforeach; ?>
                </tbody></table></div>
        </div>
    </div>
</section>

<section class="section os-section" id="available-os" hidden>
    <div class="container">
        <div class="section-heading">
            <div class="eyebrow">Operating systems</div>
            <h2>Available Operating Systems</h2>
            <p>Choose an operating system for your server deployment.</p>
        </div>
        <div class="os-grid">
            <?php foreach (['CentOS','Windows','Ubuntu','Debian','CoreOS','Fedora'] as $os): ?>
            <div class="os-card"><span class="os-symbol"><?= e(substr($os,0,1)) ?></span><strong><?= e($os) ?></strong></div>
            <?php endforeach; ?>
        </div>
        <p class="os-note">Operating system availability may depend on the selected server configuration.</p>
    </div>
</section>

<section class="section alt">
    <div class="container">
        <?php section_heading('Included with your plan', 'Built for speed and safety.'); ?>
        <?php feature_grid([
            ['icon'=>'bolt','title'=>'NVMe speed','desc'=>'NVMe storage loads pages significantly faster than traditional drives.'],
            ['icon'=>'lock','title'=>'Free SSL','desc'=>'Every plan includes a free SSL certificate so your site runs securely over HTTPS.'],
            ['icon'=>'backup','title'=>'Daily backup','desc'=>'Free daily backup helps you recover quickly from accidental changes or problems.'],
            ['icon'=>'linux','title'=>'FoxitiPanel control','desc'=>'Manage files, email, databases and domains from FoxitiPanel.'],
            ['icon'=>'mail','title'=>'Business email','desc'=>'Create email accounts like info@yourcompany.com on your own domain.'],
            ['icon'=>'support','title'=>'Local support','desc'=>'Our Bangladesh-based team helps by phone, email and ticket.'],
        ], 3); ?>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php section_heading('Which plan is right?', 'A simple way to choose.'); ?>
        <div class="table-wrap reveal"><table class="data-table">
            <thead><tr><th>Your need</th><th>Good starting plan</th></tr></thead>
            <tbody>
                <tr><td>One small business or personal website</td><td>FOXITI-GO</td></tr>
                <tr><td>A growing site or two websites</td><td>FOXITI-STARTING</td></tr>
                <tr><td>Several sites, more email and more traffic</td><td>FOXITI-MEDIUM or FOXITI-ADVANCED</td></tr>
                <tr><td>Agency or many client websites</td><td>FOXITI-PLATINUM</td></tr>
                <tr><td>Custom software or full server control</td><td><a href="#vps" data-open-hosting-tab="vps">VPS Hosting</a></td></tr>
            </tbody></table></div>
    </div>
</section>

<section class="section alt">
    <div class="container">
        <?php section_heading('What the resources mean', 'Plan terms in plain language.'); ?>
        <?php glossary([
            ['NVMe Storage', 'Disk space for your files, emails and databases. NVMe drives load pages faster than older SATA disks.'],
            ['Bandwidth', 'The amount of data your site can send to visitors each month.'],
            ['RAM & CPU', 'Memory and processing power available to your site. More of both handles more visitors at once.'],
            ['Email Accounts', 'Mailboxes such as info@yourdomain.com that you can create under your domain.'],
            ['MySQL Database', 'Where sites such as WordPress store posts, users and settings.'],
            ['FoxitiPanel', 'A web control panel for managing files, email, databases and SSL without command-line skills.'],
        ]); ?>
    </div>
</section>

<?php service_details('web-hosting'); ?>

<?php cta_band('Put your business online today', 'Pick a hosting plan, add a domain and go live from one client portal.', 'Get Started', $portal.'/index.php?rp=/store/web-hosting'); ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
