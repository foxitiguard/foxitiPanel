<?php
require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/service-details.php';

$topics = ['Sales / new service','Technical support','Billing & payment','Cloud PBX / Call center','Bulk SMS','Other'];
$old = ['name'=>'','email'=>'','phone'=>'','topic'=>$topics[0],'message'=>''];
$errors = []; $sent = false;

if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $k => $_) $old[$k] = trim((string)($_POST[$k] ?? ''));

    if (!hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) {
        $errors[] = 'Your session expired. Reload the page and try again.';
    } elseif (!empty($_POST['website'])) {
        $sent = true;                                   // honeypot filled: pretend success
    } elseif (isset($_SESSION['last_sent']) && time() - $_SESSION['last_sent'] < 60) {
        $errors[] = 'Please wait a minute before sending another message.';
    } else {
        if (mb_strlen($old['name']) < 2 || mb_strlen($old['name']) > 80) $errors[] = 'Enter your full name.';
        if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL))         $errors[] = 'Enter a valid email address.';
        if ($old['phone'] !== '' && !preg_match('/^[+0-9\s\-()]{6,20}$/', $old['phone'])) $errors[] = 'Enter a valid phone number or leave it empty.';
        if (!in_array($old['topic'], $topics, true))                    $old['topic'] = $topics[0];
        if (mb_strlen($old['message']) < 10 || mb_strlen($old['message']) > 4000) $errors[] = 'Write a message of at least 10 characters.';

        if (!$errors) {
            $clean = fn($s) => str_replace(["\r","\n"], ' ', $s);        // block header injection
            $subject = '[Website] '.$clean($old['topic']).' — '.$clean($old['name']);
            $body = "Name: {$old['name']}\nEmail: {$old['email']}\nPhone: {$old['phone']}\nTopic: {$old['topic']}\n\n{$old['message']}\n\n---\nIP: ".($_SERVER['REMOTE_ADDR'] ?? '')."\n";
            $headers = "From: Foxitiguard Website <no-reply@foxitiguard.com>\r\nReply-To: ".$clean($old['email'])."\r\nContent-Type: text/plain; charset=UTF-8\r\n";
            $to = ['Sales / new service'=>$company['email_sales'],'Billing & payment'=>$company['email_billing'],'Cloud PBX / Call center'=>$company['email_sales'],'Bulk SMS'=>$company['email_sales']][$old['topic']] ?? $company['email'];
            if (@mail($to, '=?UTF-8?B?'.base64_encode($subject).'?=', $body, $headers)) {
                $sent = true; $_SESSION['last_sent'] = time(); $old = array_fill_keys(array_keys($old), ''); $old['topic'] = $topics[0];
            } else {
                $errors[] = 'We could not send your message right now. Please email '.$company['email'].' or call '.$company['phone'].'.';
            }
        }
    }
}

$pageTitle = 'Contact Us';
$pageDesc  = 'Contact Foxitiguard Technologies Bangladesh by phone, email or message form. Sales, support and billing help from our Jashore office.';
require __DIR__ . '/includes/header.php';

page_hero('Contact Us', 'Let\'s talk about <span>your project.</span>',
    'Send us a message and we will reply by email or phone. For urgent technical issues, open a support ticket or call us.',
    [['Open a Support Ticket', $portal.'/submitticket.php'],['Call '.$company['phone'], 'tel:'.$company['phone']]]);
?>

<section class="section">
    <div class="container contact-layout">
        <div class="panel reveal">
            <h2 style="font-size:24px;letter-spacing:-.6px;margin-bottom:6px">Send us a message</h2>
            <p style="color:var(--gray);font-size:14px;margin-bottom:22px">Fields marked <span style="color:var(--red)">*</span> are required.</p>

            <?php if ($sent): ?>
                <div class="alert ok" role="status"><strong>Message sent.</strong> Thank you. Our team will reply as soon as possible.</div>
            <?php endif; ?>
            <?php if ($errors): ?>
                <div class="alert err" role="alert"><strong>Please fix the following:</strong><ul><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div>
            <?php endif; ?>

            <form id="contactForm" method="post" action="contact.php#contactForm" novalidate>
                <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                <div class="form-grid">
                    <div class="field"><label for="f-name">Full name <span class="req">*</span></label><input id="f-name" name="name" type="text" required maxlength="80" autocomplete="name" value="<?= e($old['name']) ?>"></div>
                    <div class="field"><label for="f-email">Email <span class="req">*</span></label><input id="f-email" name="email" type="email" required autocomplete="email" value="<?= e($old['email']) ?>"></div>
                    <div class="field"><label for="f-phone">Phone</label><input id="f-phone" name="phone" type="tel" autocomplete="tel" value="<?= e($old['phone']) ?>"></div>
                    <div class="field"><label for="f-topic">Topic</label>
                        <select id="f-topic" name="topic"><?php foreach ($topics as $t): ?><option<?= $t === $old['topic'] ? ' selected' : '' ?>><?= e($t) ?></option><?php endforeach; ?></select></div>
                    <div class="field full"><label for="f-msg">Message <span class="req">*</span></label><textarea id="f-msg" name="message" required minlength="10" maxlength="4000"><?= e($old['message']) ?></textarea>
                        <div class="hint">For account-specific issues, a support ticket in the client portal is faster.</div></div>
                    <div class="full"><button type="submit" class="btn btn-primary">Send Message <?= icon('arrow') ?></button></div>
                </div>
            </form>
        </div>

        <div class="info-stack reveal">
            <div class="info-card"><div class="icon-box"><?= icon('support') ?></div><div><strong>Phone</strong><a href="tel:<?= e($company['phone']) ?>"><?= e($company['phone']) ?></a><br><a href="tel:<?= e($company['phone2']) ?>"><?= e($company['phone2']) ?></a></div></div>
            <div class="info-card"><div class="icon-box"><?= icon('clock') ?></div><div><strong>Enquiries</strong><p>Contact us by email or phone. Support arrangements are confirmed during service activation.</p></div></div>
            <div class="info-card"><div class="icon-box"><?= icon('mail') ?></div><div><strong>Email</strong>
                Support: <a href="mailto:<?= e($company['email']) ?>"><?= e($company['email']) ?></a><br>
                Sales: <a href="mailto:<?= e($company['email_sales']) ?>"><?= e($company['email_sales']) ?></a><br>
                Billing: <a href="mailto:<?= e($company['email_billing']) ?>"><?= e($company['email_billing']) ?></a><br>
                NOC / Info: <a href="mailto:<?= e($company['email_noc']) ?>"><?= e($company['email_noc']) ?></a></div></div>
            <div class="info-card"><div class="icon-box"><?= icon('pin') ?></div><div><strong>Office</strong><p><?= e($company['address']) ?></p>
                <a href="https://www.google.com/maps/search/?api=1&amp;query=<?= urlencode($company['address']) ?>" target="_blank" rel="noopener" style="color:var(--red);font-weight:700">Open in Google Maps</a></div></div>
            <div class="info-card"><div class="icon-box"><?= icon('ticket') ?></div><div><strong>Existing customer?</strong><p>Open a ticket from your dashboard so we can see your account details.</p>
                <a href="<?= e($portal) ?>/submitticket.php" style="color:var(--red);font-weight:700">Open a support ticket</a></div></div>
            <div class="info-card"><div class="icon-box"><?= icon('clip') ?></div><div><strong>Quick answers</strong><p>Browse common questions about billing, hosting and Cloud PBX.</p>
                <a href="support.php" style="color:var(--red);font-weight:700">Visit FAQ &amp; Support</a></div></div>
        </div>
    </div>
</section>

<section class="section alt">
    <div class="container">
        <?php section_heading('Who to contact', 'Pick the right team for faster help.'); ?>
        <?php feature_grid([
            ['icon'=>'handshake','title'=>'Sales & new services','desc'=>'Questions about plans, quotes, custom setups or a combination of services. Email sales@foxitiguard.com or choose "Sales / new service" in the form.'],
            ['icon'=>'support','title'=>'Technical support','desc'=>'Existing customer with a problem? Open a ticket from the client portal or email support@foxitiguard.com.'],
            ['icon'=>'invoice','title'=>'Billing & payment','desc'=>'Invoices, payment verification, renewals or refund requests: billing@foxitiguard.com. Include your invoice or order number.'],
            ['icon'=>'infrastructure','title'=>'Network operations (NOC)','desc'=>'Network, routing and infrastructure matters: noc@foxitiguard.com. For service and network enquiries, contact our team by email.'],
        ], 2); ?>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php section_heading('Before you write', 'Quick answers.', '', true); ?>
        <?php faq_block([
            ['When can I contact Foxitiguard?', 'You can send an enquiry by email or through the contact form. Support hours and response arrangements will be confirmed with the relevant service.'],
            ['How fast will I get a reply?', 'We reply to messages by email or phone as soon as possible. For urgent technical issues, a support ticket or a phone call is the fastest route.'],
            ['Can I ask for a quote for a custom setup?', 'Yes. Select "Sales / new service", describe your team size and needs, and we will prepare a tailored quote.'],
            ['I am an existing customer. Where should I go?', 'Open a ticket from your client portal. It lets our team see your services and answer more accurately.'],
            ['How do I unsubscribe from the newsletter?', 'Email support@foxitiguard.com from the subscribed address and we will remove it.'],
        ]); ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
