<?php
require __DIR__ . '/includes/config.php';

$faqs = [
  ['account','How do I create an account?','Go to the client portal and choose Create Account, or use the Get Started button at the top of this site. Fill in your details and you can order, pay and manage services right away.'],
  ['account','I forgot my password. What should I do?','Open the client login page and select the password reset option. A reset link is sent to your registered email. If you no longer have access to that email, contact support from your registered contact details.'],
  ['billing','How can I pay my invoice?','Sign in to the client portal, open Invoices and choose Pay Now. Available payment methods are shown on the invoice page. Services are activated after payment is verified.'],
  ['billing','Are the prices shown inclusive of VAT?','Prices on this website can be shown in USD or BDT using the currency switcher at the top of the page and exclude VAT. BDT prices include our payment-gateway handling and may differ slightly from the USD price converted at the market rate. Applicable VAT or tax is added at checkout.'],
  ['billing','What is your refund policy?','Refund eligibility depends on the service. Please read our refund and cancellation policy (in Bengali) linked in the footer, or contact support before you pay if you have questions.'],
  ['hosting','How long does it take to activate hosting?','Hosting is set up after your payment is verified. Domain registration can depend on the registry, so timing may vary for some extensions.'],
  ['hosting','Can I upgrade my hosting plan later?','Yes. Open a support ticket or use the upgrade option in your client dashboard to move to a larger plan.'],
  ['hosting','Do you provide backups?','Web hosting plans include free data backup. We still recommend keeping your own copy of important data.'],
  ['hosting','Which domain extensions can I register?','Popular extensions such as .com, .net, .org, .info, .bd and .com.bd are available. Use the domain search on the home or hosting page to check any name.'],
  ['voice','What is a Cloud PBX?','A Cloud PBX is a business phone system delivered over the internet. It gives you extensions, IVR menus, call routing and monitoring without buying PBX hardware.'],
  ['voice','What is an IP number or DID?','It is a real business phone number delivered over the internet. Calls to it reach your Cloud PBX, call center or softphone wherever your team works.'],
  ['voice','How are Cloud PBX calls billed?','Each plan includes talk time, and calls are charged per minute with per-second pulse. See the plan card for the current rate.'],
  ['security','How do you protect my website and server?','We use a layered approach: DDoS protection, a web application firewall, server hardening, voice and SIP security, and backup and recovery. See the Cybersecurity page for details.'],
  ['security','What should I do if I suspect my account was hacked?','Change your password immediately, then open a support ticket or call us. Tell us the affected domain or service and what you noticed.'],
  ['security','Can I send any message through Bulk SMS?','No. Bulk SMS must go to recipients who agreed to receive it. Spam and deceptive messages are prohibited by our acceptable use policy.'],
];
$cats = ['all'=>'All questions','account'=>'Account','billing'=>'Billing','hosting'=>'Hosting & Domain','voice'=>'Voice','security'=>'Security & SMS'];

$ld = ['@context'=>'https://schema.org','@type'=>'FAQPage','mainEntity'=>array_map(fn($f)=>['@type'=>'Question','name'=>$f[1],'acceptedAnswer'=>['@type'=>'Answer','text'=>$f[2]]], $faqs)];
$extraHead = '<script type="application/ld+json">'.json_encode($ld, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE).'</script>';

$pageTitle = 'FAQ & Support';
$pageDesc  = 'Answers to common questions about Foxitiguard hosting, domains, Cloud PBX, billing and security, plus ways to contact support.';
require __DIR__ . '/includes/header.php';

page_hero('FAQ & Support', 'Answers first. <span>People when you need them.</span>',
    'Search common questions, or open a support ticket and our team will help.',
    [['Open a Ticket', $portal.'/submitticket.php'],['Contact Us','contact.php']]);
?>

<section class="section tight">
    <div class="container">
        <div class="feature-grid cols-4">
            <a class="service-card reveal" href="<?= e($portal) ?>/submitticket.php"><div class="icon-box"><?= icon('ticket') ?></div><h3>Support ticket</h3><p>Best for technical issues. Track replies in your dashboard.</p><span class="more">Open a ticket <?= icon('arrow') ?></span></a>
            <a class="service-card reveal" href="tel:<?= e($company['phone']) ?>"><div class="icon-box"><?= icon('support') ?></div><h3>Phone</h3><p><?= e($company['phone']) ?><br><?= e($company['phone2']) ?></p><span class="more">Call now <?= icon('arrow') ?></span></a>
            <a class="service-card reveal" href="mailto:<?= e($company['email']) ?>"><div class="icon-box"><?= icon('mail') ?></div><h3>Email</h3><p><?= e($company['email']) ?></p><span class="more">Send email <?= icon('arrow') ?></span></a>
            <a class="service-card reveal" href="<?= e($portal) ?>/clientarea.php"><div class="icon-box"><?= icon('dashboard') ?></div><h3>Client dashboard</h3><p>Invoices, services and payments in one place.</p><span class="more">Sign in <?= icon('arrow') ?></span></a>
        </div>
    </div>
</section>

<section class="section alt" id="faq">
    <div class="container" style="max-width:900px">
        <?php section_heading('FAQ', 'Frequently asked questions.', '', true); ?>

        <label class="sr-only" for="faqSearch">Search questions</label>
        <input class="faq-search" id="faqSearch" type="search" placeholder="Search questions, e.g. refund, hosting, PBX" autocomplete="off">
        <div class="faq-tabs" role="group" aria-label="Question categories">
            <?php foreach ($cats as $k => $label): ?>
            <button type="button" data-cat="<?= e($k) ?>" class="<?= $k === 'all' ? 'active' : '' ?>"><?= e($label) ?></button>
            <?php endforeach; ?>
        </div>

        <div class="faq-list">
            <?php foreach ($faqs as $i => $f): ?>
            <div class="faq-item" data-cat="<?= e($f[0]) ?>">
                <h3><button type="button" class="faq-q" aria-expanded="false" aria-controls="faq-a<?= $i ?>"><span><?= e($f[1]) ?></span><?= icon('chev') ?></button></h3>
                <div class="faq-a" id="faq-a<?= $i ?>"><?= e($f[2]) ?></div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="faq-empty" id="faqEmpty" hidden>No questions match your search. <a href="contact.php" style="color:var(--red);font-weight:700">Ask our team</a> and we will help.</div>
    </div>
</section>

<section class="section">
    <div class="container split">
        <div class="reveal">
            <div class="eyebrow">Policies</div>
            <h2>Read the <span>fine print.</span></h2>
            <p>Our terms and policies are written in Bengali and linked below.</p>
        </div>
        <div class="info-stack reveal">
            <?php foreach ($legalPages as $file => $label): ?>
            <a class="info-card" href="<?= e($file) ?>"><div class="icon-box"><?= icon('clip') ?></div><div><strong lang="bn"><?= e($label) ?></strong></div></a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php cta_band('Still need help?', 'Our team is happy to answer questions before you order or after you go live.', 'Contact Support', 'contact.php', 'Open a Ticket', $portal.'/submitticket.php'); ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
