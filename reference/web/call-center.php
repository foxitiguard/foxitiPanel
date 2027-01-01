<?php
require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/service-details.php';
$pageTitle = 'Call Center Solutions';
$pageDesc  = 'Cloud call center infrastructure in Bangladesh: inbound and outbound calling, IVR, queues, call monitoring and reporting, built on secure SIP.';
require __DIR__ . '/includes/header.php';

page_hero('Call Center Solutions', 'Call center infrastructure <span>that scales with your team.</span>',
    'Run inbound support and outbound campaigns on a secure, cloud-based voice platform with queues, IVR, monitoring and reporting.',
    [['Request a Demo','contact.php'],['Explore Cloud PBX','cloud-pbx.php']]);
?>

<section class="section">
    <div class="container">
        <?php section_heading('Capabilities', 'Everything an agent and a supervisor need.'); ?>
        <?php feature_grid([
            ['icon'=>'callcenter','title'=>'Inbound & outbound','desc'=>'Handle support lines, sales calls and outreach campaigns from one platform.'],
            ['icon'=>'voice','title'=>'IVR & routing','desc'=>'Self-service menus and routing rules send each caller to the right queue.'],
            ['icon'=>'users','title'=>'Agent queues','desc'=>'Distribute calls across agents and teams, and add seats as you grow.'],
            ['icon'=>'eye','title'=>'Live monitoring','desc'=>'Supervisors can listen in on calls to coach and maintain quality.'],
            ['icon'=>'chart','title'=>'Reports & call records','desc'=>'Review call volume, durations and outcomes to improve performance.'],
            ['icon'=>'security','title'=>'Secure SIP','desc'=>'SBC architecture and toll-fraud protection keep voice traffic safe.'],
            ['icon'=>'users','title'=>'Virtual receptionist','desc'=>'Answer every call automatically and send it to the right department.'],
            ['icon'=>'dashboard','title'=>'Single dashboard','desc'=>'Monitor agents and live calls from one screen on a PC, tablet or phone.'],
            ['icon'=>'phone2','title'=>'Toll-free lines','desc'=>'Offer customers a free number to reach your support or sales team.'],
        ], 3); ?>
    </div>
</section>

<section class="section alt">
    <div class="container split">
        <div class="reveal">
            <div class="eyebrow">Who it is for</div>
            <h2>Teams that <span>live on the phone.</span></h2>
            <?php check_list([
                'Customer support and helpdesk teams',
                'Sales and telemarketing teams',
                'Collections and appointment reminders',
                'E-commerce and delivery order confirmation',
                'Banks, schools, clinics and service companies',
            ]); ?>
        </div>
        <div class="panel reveal">
            <h3 style="font-size:18px;margin-bottom:10px">Built on our core platform</h3>
            <p>Call center solutions run on the same Cloud PBX, IP number and voice-security stack as our other services, so you get one provider and one invoice.</p>
            <p>Every deployment is sized to your agent count and call volume. Tell us your numbers and we will plan the right setup.</p>
            <a class="btn btn-primary" href="contact.php" style="margin-top:8px">Plan my call center <?= icon('arrow') ?></a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container split">
        <div class="reveal">
            <div class="eyebrow">Upgrade</div>
            <h2>Modernise an <span>old phone setup.</span></h2>
            <p>If your team still works on landlines, mobile SIMs or aging hardware, a cloud call center brings every call into one controlled system.</p>
        </div>
        <?php check_list([
            'Move agents to softphones or IP phones without rewiring the office.',
            'Keep your existing business number while you switch.',
            'Lower call costs compared with ordinary mobile or landline calling.',
            'Engineer support for setup and technical problems.',
        ]); ?>
    </div>
</section>

<section class="section alt">
    <div class="container">
        <?php section_heading('Rollout', 'From first call to full floor.'); ?>
        <div class="steps">
            <div class="step reveal"><h3>Discovery</h3><p>We learn your call flows, agent count and reporting needs.</p></div>
            <div class="step reveal"><h3>Design</h3><p>We design queues, IVR and numbers, and agree on a plan and price.</p></div>
            <div class="step reveal"><h3>Configure</h3><p>We set up the platform, numbers and agent accounts.</p></div>
            <div class="step reveal"><h3>Go live &amp; support</h3><p>We train your team and stay available for adjustments.</p></div>
        </div>
    </div>
</section>

<?php service_details('call-center'); ?>

<?php cta_band('Talk to a call center specialist', 'Share your team size and call volume and we will prepare a tailored proposal.', 'Contact Us', 'contact.php', 'Business IP Numbers', 'business-ip.php'); ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
