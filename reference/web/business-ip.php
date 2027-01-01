<?php
require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/service-details.php';
if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
$pageTitle = 'Business IP Number & DID';
$pageDesc  = 'Professional business IP numbers and DID connectivity in Bangladesh. Give your company a dependable number for customers to call.';
if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
require __DIR__ . '/includes/header.php';

page_hero('Business IP Number & DID', 'A professional number <span>for your business.</span>',
    'Business IP numbers and DID connectivity that connect to your Cloud PBX, call center or softphone, so customers always reach the right team.',
    [['Request a Number','contact.php'],['See Cloud PBX','cloud-pbx.php']]);
?>

<?php if (!empty($_SESSION['ip_ticket_flash'])): $ticketFlash = $_SESSION['ip_ticket_flash']; unset($_SESSION['ip_ticket_flash']); ?>
<section class="section tight" aria-live="polite">
  <div class="container">
    <div class="panel" style="border-left:4px solid <?= !empty($ticketFlash['ok']) ? '#16a34a' : '#dc2626' ?>;padding:18px">
      <strong><?= !empty($ticketFlash['ok']) ? 'Request submitted successfully' : 'Request could not be submitted' ?></strong>
      <p style="margin:8px 0 0"><?= e($ticketFlash['message'] ?? '') ?></p>
      <?php if (empty($ticketFlash['ok'])): ?>
        <p style="margin:8px 0 0"><a href="<?= e($portal) ?>/submitticket.php" style="color:var(--red);font-weight:700">Open a ticket in the client portal</a></p>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php endif; ?>


<section class="section">
    <div class="container split">
        <div class="reveal">
            <div class="eyebrow">What it is</div>
            <h2>One number. <span>Any device, anywhere.</span></h2>
            <p>An IP number (also called a DID, Direct Inward Dialing) is a real phone number delivered over the internet instead of a physical line. Calls to it arrive at your PBX, call center agents or app, wherever your team works.</p>
            <?php check_list([
                'Included free with every Foxitiguard Cloud PBX plan.',
                'Route calls to extensions, IVR menus or call queues.',
                'Keep a consistent business identity for customers.',
                'Number availability and use follow operator and regulator terms.',
            ]); ?>
        </div>
        <div class="panel dark reveal">
            <h3 style="font-size:20px;margin-bottom:12px">How a call reaches you</h3>
            <div class="stack-diagram" style="margin-top:18px">
                <div class="stack-row top"><div class="lbl">Customer</div><div class="body">Dials your business number</div></div>
                <div class="stack-row"><div class="lbl">IP Number / DID</div><div class="body">Secured by SBC and toll-fraud protection</div></div>
                <div class="stack-row"><div class="lbl">Your system</div><div class="body"><b>Cloud PBX</b><b>Call center</b><b>Softphone</b></div></div>
            </div>
        </div>
    </div>
</section>

<section class="section alt">
    <div class="container">
        <?php section_heading('Benefits', 'Why businesses use IP numbers.'); ?>
        <?php feature_grid([
            ['icon'=>'number','title'=>'Professional identity','desc'=>'A dedicated business line separates work calls from personal numbers.'],
            ['icon'=>'globe','title'=>'Location-free','desc'=>'Answer calls from the office, home or on the move with the same number.'],
            ['icon'=>'pbx','title'=>'Works with Cloud PBX','desc'=>'Connect to extensions, IVR and call monitoring in minutes.'],
            ['icon'=>'callcenter','title'=>'Ready for call centers','desc'=>'Use one or many numbers for inbound sales and support queues.'],
            ['icon'=>'voice','title'=>'Secure by design','desc'=>'Voice and SIP security helps protect your numbers from fraud.'],
            ['icon'=>'support','title'=>'Support included','desc'=>'Our engineers help with routing, number questions and configuration.'],
            ['icon'=>'users','title'=>'Shared by many','desc'=>'One number can be used by several staff or agents at the same time.'],
            ['icon'=>'phone2','title'=>'Free IP-to-IP calls','desc'=>'Calls between IP numbers on the same system carry no call charge.'],
            ['icon'=>'cart','title'=>'Fewer numbers to manage','desc'=>'Use one number for the whole business instead of a SIM or line per person.'],
        ], 3); ?>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php section_heading('Number types', 'Choose the number that fits your goal.', 'Availability depends on operator and regulator rules. Ask our team what we can arrange for you.'); ?>
        <?php feature_grid([
            ['icon'=>'number','title'=>'Business IP number','desc'=>'A standard number for inbound and outbound business calls, shared by your team.'],
            ['icon'=>'phone2','title'=>'Toll-free number','desc'=>'A number customers can call at no cost to them, ideal for support and sales lines.'],
            ['icon'=>'sms','title'=>'Short code','desc'=>'A short, memorable 5 or 6 digit number, often used for SMS campaigns and voting.'],
        ], 3); ?>
    </div>
</section>

<section class="section" id="available-numbers">
    <div class="container">
        <?php section_heading('Choose your IP number', 'Select a category and explore the number options.', 'Illustrative masked numbers are shown for now. All orders will be available soon.'); ?>
        <div class="ip-number-panel">
            <div class="ip-tabs" role="tablist" aria-label="IP number category">
                <button class="ip-tab active" type="button" role="tab" id="ip-tab-regular" aria-controls="ip-panel-regular" aria-selected="true" data-ip-tab="regular">Regular <strong>৳500</strong></button>
                <button class="ip-tab" type="button" role="tab" id="ip-tab-business" aria-controls="ip-panel-business" aria-selected="false" data-ip-tab="business">Business <strong>৳700</strong></button>
                <button class="ip-tab" type="button" role="tab" id="ip-tab-professional" aria-controls="ip-panel-professional" aria-selected="false" data-ip-tab="professional">Professional <strong>৳1,000</strong></button>
            </div>
            <?php foreach ([
                'regular'=>['Regular','500'],
                'business'=>['Business','700'],
                'professional'=>['Professional','1000'],
            ] as $key=>$meta): ?>
            <div class="ip-tab-panel<?= $key === 'regular' ? ' active' : '' ?>" id="ip-panel-<?= e($key) ?>" role="tabpanel" aria-labelledby="ip-tab-<?= e($key) ?>"<?= $key !== 'regular' ? ' hidden' : '' ?>>
                <div class="ip-number-grid">
                    <?php for ($i=1; $i<=10; $i++): ?>
                    <article class="ip-number-card">
                        <div><span class="ip-number-label"><?= e($meta[0]) ?> IP Number</span><strong class="ip-number-value">096XXXXXX<?= str_pad((string)$i, 2, '0', STR_PAD_LEFT) ?></strong><span class="ip-number-price">৳<?= number_format((int)$meta[1]) ?></span></div>
                        <button class="btn btn-outline btn-sm" type="button" disabled aria-disabled="true">Soon</button>
                    </article>
                    <?php endfor; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <p class="ip-number-note">Numbers above are masked placeholders, not confirmed available numbers. Pricing is indicative and subject to final confirmation.</p>
    </div>
</section>

<section class="section alt" id="custom-number-request">
    <div class="container contact-layout">
        <div class="reveal">
            <?php section_heading('Request a special number', 'Custom, Short Code or Toll-Free number.'); ?>
            <p>Tell us what type of number you need. Our team will review the request and contact you with availability, requirements and pricing.</p>
        </div>
        <div class="panel reveal">
            <form method="post" action="ip-number-ticket.php" id="ipNumberRequestForm">
                <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                <input type="hidden" name="topic" value="Sales / new service">
                <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                <div class="form-grid">
                    <div class="field"><label for="ip-req-name">Full name <span class="req">*</span></label><input id="ip-req-name" name="name" type="text" required maxlength="80" autocomplete="name"></div>
                    <div class="field"><label for="ip-req-email">Email <span class="req">*</span></label><input id="ip-req-email" name="email" type="email" required autocomplete="email"></div>
                    <div class="field"><label for="ip-req-phone">Phone</label><input id="ip-req-phone" name="phone" type="tel" autocomplete="tel"></div>
                    <div class="field"><label for="ip-req-type">Request type <span class="req">*</span></label><select id="ip-req-type" name="request_type" required><option value="Custom number">Custom number</option><option value="Short Code">Short Code</option><option value="Toll-Free number">Toll-Free number</option></select></div>
                    <div class="field full"><label for="ip-req-message">Requirements <span class="req">*</span></label><textarea id="ip-req-message" name="message" required minlength="10" maxlength="4000" placeholder="Tell us your preferred number pattern, purpose and any other requirements."></textarea></div>
                    <div class="full"><button type="submit" class="btn btn-primary">Submit Request <?= icon('arrow') ?></button></div>
                </div>
            </form>
        </div>
    </div>
</section>

<section class="section alt">
    <div class="container">
        <?php section_heading('Get a number', 'How to get started.'); ?>
        <div class="steps">
            <div class="step reveal"><h3>Choose a plan</h3><p>Order a Cloud PBX plan and get one free IP number, or contact us for extra numbers.</p></div>
            <div class="step reveal"><h3>Tell us your needs</h3><p>Share how you want calls routed: extensions, IVR or a queue.</p></div>
            <div class="step reveal"><h3>We configure it</h3><p>Our team sets up the number and routing on your account.</p></div>
            <div class="step reveal"><h3>Start receiving calls</h3><p>Publish the number on your website, cards and ads.</p></div>
        </div>
    </div>
</section>

<?php service_details('business-ip'); ?>

<?php cta_band('Need more than one number?', 'Tell us how many numbers you need and how calls should be routed. We will send a quote.', 'Request a Quote', 'contact.php', 'View Cloud PBX Plans', 'cloud-pbx.php'); ?>
<script>
(function(){
  var tabs=document.querySelectorAll('[data-ip-tab]');
  tabs.forEach(function(tab){tab.addEventListener('click',function(){
    var key=tab.getAttribute('data-ip-tab');
    tabs.forEach(function(t){var active=t===tab;t.classList.toggle('active',active);t.setAttribute('aria-selected',active?'true':'false');});
    document.querySelectorAll('.ip-tab-panel').forEach(function(panel){var active=panel.id==='ip-panel-'+key;panel.classList.toggle('active',active);panel.hidden=!active;});
  });});
})();
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
