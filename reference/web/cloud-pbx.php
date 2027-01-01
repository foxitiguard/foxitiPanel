<?php
require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/service-details.php';
require __DIR__ . '/includes/data.php';
$pageTitle = 'Cloud PBX & VoIP';
$pageDesc  = 'Cloud PBX and VoIP business phone system in Bangladesh with extensions, IVR, call monitoring and a free IP number. Plans from Foxitiguard.';
require __DIR__ . '/includes/header.php';

page_hero('Cloud PBX & VoIP', 'A business phone system <span>without the hardware.</span>',
    'Extensions, IVR menus, call channels and call monitoring delivered from the cloud. Every plan includes a free IP number.',
    [['View Plans','#plans'],['Talk to Our Team','contact.php']],
    [['From <span>'.fg_symbol().e(fg_num($packages['pbx'][0]['price'])).'</span>','Per month'],['1','Free IP number on every plan'],['Per second','Call pulse billing']]);
?>

<section class="section packages-section" id="plans" style="margin-top:0">
    <div class="container">
        <?php section_heading('Cloud PBX plans', 'Pick the size of your team.', fg_prices_in().', VAT excluded. Calls are billed at 0.45 TK per minute with per-second pulse.'); ?>
        <?php render_plans($packages['pbx']); ?>
    </div>
</section>

<section class="section alt" id="compare">
    <div class="container">
        <?php section_heading('Compare plans', 'Resources included in each Cloud PBX plan.', fg_prices_in().', VAT excluded. Setup fee is one-time.'); ?>
        <?php plan_compare($packages['pbx']); ?>
    </div>
</section>

<section class="section">
    <div class="container">
<section class="section alt">
    <div class="container">
        <?php section_heading('Related services', 'Complete your communication stack.'); ?>
        <div class="feature-grid cols-3">
            <?php foreach (['business-ip.php','call-center.php','bulk-sms.php'] as $u): foreach ($services as $s) if ($s['url'] === $u): ?>
            <a class="service-card reveal" href="<?= e($s['url']) ?>"><div class="icon-box"><?= icon($s['icon']) ?></div><h3><?= e($s['title']) ?></h3><p><?= e($s['desc']) ?></p><span class="more">Learn more <?= icon('arrow') ?></span></a>
            <?php endif; endforeach; ?>
        </div>
    </div>
</section>

        <?php section_heading('What the resources mean', 'Cloud PBX terms in plain language.'); ?>
        <?php glossary([
            ['IP Number / DID', 'Your public business phone number. Customers dial it and the call reaches your PBX.'],
            ['Extensions', 'Internal lines for employees. Each extension can ring on a desk phone, softphone or mobile app.'],
            ['Simultaneous Call Channels', 'How many calls can run at the same time. More channels means fewer busy signals.'],
            ['IVR Menu', 'An automatic menu such as "press 1 for sales" that routes callers to the right team.'],
            ['Talk-Time', 'Minutes included each month. Calls beyond it are charged at the per-minute rate.'],
            ['Per-Second Pulse', 'You are billed for the seconds you talk, not rounded up to a full minute.'],
            ['Call Recording / Monitoring', 'Save calls and let supervisors listen in for quality checks. Available on higher plans.'],
            ['Voicemail & Call Forward', 'Missed calls go to voicemail or are forwarded to another number or extension.'],
            ['Softphone', 'A phone app on your computer or mobile that makes and receives calls over the internet.'],
        ]); ?>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php section_heading('Features', 'Everything a modern office phone system does.'); ?>
        <?php feature_grid([
            ['icon'=>'users','title'=>'Extensions','desc'=>'Give every employee an extension that works on desk phones, softphones and mobile apps.'],
            ['icon'=>'voice','title'=>'IVR menus','desc'=>'Greet callers and route them to sales, support or accounts automatically.'],
            ['icon'=>'eye','title'=>'Call monitoring','desc'=>'Supervisors can listen in and review calls on Medium and Advanced plans.'],
            ['icon'=>'pbx','title'=>'Call channels','desc'=>'Choose how many calls can run at the same time as your team grows.'],
            ['icon'=>'clock','title'=>'Per-second billing','desc'=>'Pay for what you talk. Per-second pulse avoids rounding up to a full minute.'],
            ['icon'=>'voice','title'=>'Protected voice','desc'=>'SBC architecture and toll-fraud protection guard your lines against abuse.'],
            ['icon'=>'users','title'=>'Virtual receptionist','desc'=>'Greet every caller automatically and route them to the right department, with transfers between teams.'],
            ['icon'=>'dashboard','title'=>'One dashboard','desc'=>'See your staff and calls in a single view instead of juggling separate lines and handsets.'],
            ['icon'=>'globe','title'=>'Any device','desc'=>'Make and take calls on a PC, tablet or smartphone. No landline connection is needed.'],
        ], 3); ?>
    </div>
</section>

<section class="section alt">
    <div class="container split">
        <div class="reveal">
            <div class="eyebrow">Why cloud</div>
            <h2>Move your office phones <span>to the cloud.</span></h2>
            <?php check_list([
                'No PBX hardware to buy, install or maintain.',
                'Add or remove extensions as your team changes.',
                'Keep one business number whether staff work in the office or remotely.',
                'Upgrade to a larger plan from your client portal.',
                'Free calls between IP numbers and extensions on the same system.',
                'Lower call costs than standard mobile or landline rates for many business calling patterns.',
            ]); ?>
        </div>
        <div class="panel reveal">
            <h3 style="font-size:18px;margin-bottom:10px">Setup you can count on</h3>
            <p>Each plan includes a one-time setup fee (see the plan card). We configure your extensions, IVR and IP number so the system is ready to use on day one.</p>
            <p>Need a bigger system, SIP trunking or integration with an existing PBX? <a href="contact.php" style="color:var(--red);font-weight:700">Contact us</a> for a tailored quote.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php section_heading('Who uses it', 'Made for teams that share lines.'); ?>
        <?php feature_grid([
            ['icon'=>'handshake','title'=>'Small and mid-size businesses','desc'=>'Replace an old landline with a system that looks and sounds professional.'],
            ['icon'=>'users','title'=>'Multi-staff offices','desc'=>'Let several people share one business number without missing calls.'],
            ['icon'=>'callcenter','title'=>'Customer service teams','desc'=>'Handle high call volumes with queues and clear routing.'],
        ], 3); ?>
    </div>
</section>

<?php service_details('cloud-pbx'); ?>

<?php cta_band('Get your business talking', 'Order a Cloud PBX plan online or ask us to size a system for your team.'); ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
