<?php
require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/service-details.php';
$pageTitle = 'Bulk SMS';
$pageDesc  = 'Reliable Bulk SMS for business in Bangladesh: OTP, transactional alerts and promotional campaigns to opted-in customers.';
require __DIR__ . '/includes/header.php';

page_hero('Bulk SMS', 'Reach customers <span>where they read first.</span>',
    'Send OTPs, order updates, reminders and campaigns to your customers in seconds, through a messaging service built for businesses.',
    [['Get a Quote','contact.php'],['Create Account', $portal.'/register.php']]);
?>

<section class="section">
    <div class="container">
        <?php section_heading('Message types', 'Choose how your messages appear.'); ?>
        <?php feature_grid([
            ['icon'=>'sms','title'=>'Non-masking SMS','desc'=>'Sent from a fixed number. Customers can reply, which makes it good for two-way conversations. Ready to use quickly.'],
            ['icon'=>'target','title'=>'Masking SMS','desc'=>'Sent under your own brand name so customers know it is you. The brand name needs approval before sending.'],
            ['icon'=>'lock','title'=>'OTP messages','desc'=>'Fast one-time codes for login, sign-up and payment verification.'],
            ['icon'=>'voice','title'=>'Voice broadcast','desc'=>'Send a recorded voice message to a large list, at a time you choose.'],
        ], 4); ?>
    </div>
</section>

<section class="section sms-pricing-section" id="sms-pricing">
    <div class="container">
        <?php section_heading('SMS Pricing & Packages', 'Choose a package that fits your business.'); ?>
        <div class="sms-pricing-grid">
            <article class="sms-price-card featured">
                <span class="sms-price-badge">MOST POPULAR</span>
                <div class="sms-price-head">
                    <h3>Non-Masking SMS</h3>
                    <p>Send SMS from a dedicated number and receive customer replies in your inbox.</p>
                    <div class="sms-price-main"><strong>0.28</strong><span>BDT/SMS</span></div>
                </div>
                <ul class="sms-rate-table" aria-label="Non-Masking SMS rates">
                    <li><span>1,000 SMS</span><strong>0.35 BDT</strong></li>
                    <li><span>20,000 SMS</span><strong>0.32 BDT</strong></li>
                    <li><span>50,000 SMS</span><strong>0.30 BDT</strong></li>
                    <li><span>100,000 SMS</span><strong>0.28 BDT</strong></li>
                </ul>
                <div class="sms-price-divider"></div>
                <ul class="sms-feature-list">
                    <li>MNP Dipping Charge Included</li>
                    <li>Dedicated Sender ID</li>
                    <li>Free Incoming SMS (Inbox)</li>
                    <li>HTTP API Access &amp; OTP Support</li>
                    <li>Guaranteed OTP Delivery within 2s</li>
                    <li>Automatic Failover Routing</li>
                    <li>Two-Factor Account Security</li>
                    <li>Free WooCommerce Plugin</li>
                    <li>Validity: 6/12/24/36 Months</li>
                    <li>Group &amp; Dynamic SMS (Excel/API)</li>
                </ul>
                <a class="sms-price-action" href="https://portal.foxitiguard.com/index.php?rp=/store/bulk-sms/non-masking">Buy Now</a>
            </article>

            <article class="sms-price-card">
                <div class="sms-price-head">
                    <h3>Masking SMS</h3>
                    <p>Send messages using your organisation’s approved brand name.</p>
                    <div class="sms-price-main"><strong>0.48</strong><span>BDT/SMS</span></div>
                </div>
                <ul class="sms-rate-table" aria-label="Masking SMS rates">
                    <li><span>5,500 SMS</span><strong>0.55 BDT</strong></li>
                    <li><span>20,000 SMS</span><strong>0.50 BDT</strong></li>
                    <li><span>100,000 SMS</span><strong>0.48 BDT</strong></li>
                </ul>
                <div class="sms-price-divider"></div>
                <ul class="sms-feature-list">
                    <li>Custom Brand Name (Up to 11 Digit)</li>
                    <li>Masking Approval: 3–5 Working Days</li>
                    <li>Minimum Purchase: 5,500 SMS (Package Price: Tk 3,000)</li>
                    <li>Masking Setup Fee: Tk 500 (Subtotal: Tk 3,500; VAT/tax, if legally applicable, is extra)</li>
                    <li>MNP Dipping Charge: Excluded</li>
                    <li>HTTP API Access &amp; OTP Support</li>
                    <li>Guaranteed OTP Delivery within 2s</li>
                    <li>Automatic SMS Failover Routing</li>
                    <li>Two-Factor Account Security</li>
                    <li>Free WooCommerce Plugin</li>
                    <li>Validity: 6/12/24/36 Months</li>
                    <li>Group &amp; Dynamic SMS (Excel/API)</li>
                </ul>
                <a class="sms-price-action" href="https://portal.foxitiguard.com/index.php?rp=/store/bulk-sms/masking-sms">Buy Now</a>
            </article>

            <article class="sms-price-card voice-card">
                <div class="sms-price-head">
                    <h3>Voice Call Blasting</h3>
                    <p>Deliver a pre-recorded voice message to multiple recipients at once.</p>
                    <div class="sms-price-main"><strong>1.0</strong><span>BDT/Min</span></div>
                </div>
                <ul class="sms-rate-table" aria-label="Voice call blasting rates">
                    <li><span>1,000 Min</span><strong>1.0 BDT/min</strong></li>
                    <li><span>5,000 Min</span><strong>0.9 BDT/min</strong></li>
                    <li><span>10,000 Min</span><strong>0.8 BDT/min</strong></li>
                </ul>
                <div class="sms-price-divider"></div>
                <ul class="sms-feature-list">
                    <li>Fixed Caller ID</li>
                    <li>Schedule Wise Call Broadcast</li>
                    <li>30 Second Pulse</li>
                    <li>Processing Time Minimum 1 Hour</li>
                    <li>Super Fast Delivery Speed</li>
                    <li>Instant Call Reports &amp; Analytics</li>
                    <li>Bulk Call from XLS/CSV Files</li>
                    <li>bKash/Nagad/Bank Payment</li>
                </ul>
                <a class="sms-price-action" href="https://portal.foxitiguard.com/index.php?rp=/store/bulk-sms/voice-call-blasting">Buy Now</a>
            </article>

            <section class="sms-why-panel" aria-labelledby="sms-why-title">
                <h3 id="sms-why-title">Why Choose Us</h3>
                <div class="sms-why-grid">
                    <article class="sms-why-card"><span class="sms-why-icon" aria-hidden="true">✓</span><h4>Reliable A2P SMS</h4><p>Business messaging through established SMS delivery routes in Bangladesh.</p></article>
                    <article class="sms-why-card"><span class="sms-why-icon" aria-hidden="true">BDT</span><h4>Competitive SMS Rates</h4><p>Volume-based pricing designed to support businesses of different sizes.</p></article>
                    <article class="sms-why-card"><span class="sms-why-icon" aria-hidden="true">⌖</span><h4>Location-Based SMS</h4><p>Reach selected audiences by location, subject to available targeting coverage.</p></article>
                    <article class="sms-why-card"><span class="sms-why-icon" aria-hidden="true">↔</span><h4>Two-Way SMS</h4><p>Send and receive replies through the supported control panel and inbox.</p></article>
                </div>
            </section>
        </div>
        <p class="sms-price-note">All listed prices are exclusive of VAT and other applicable taxes. Any legally chargeable tax will be shown separately on the invoice. Confirm sender approval, final rates and payment details with our sales team before placing an order.</p>
    </div>
</section>

<section class="section sms-platform-features">
    <div class="container">
        <?php section_heading('Platform Features', 'Everything you need to manage high-volume messaging.'); ?>
        <div class="sms-platform-feature-list">
            <article><span aria-hidden="true">A</span><div><h3>Bangla SMS Support</h3><p>Standard Unicode character counting for Bangla messages.</p></div></article>
            <article><span aria-hidden="true">↔</span><div><h3>Long SMS Support</h3><p>Send messages up to 1,500 characters using supported multi-part SMS.</p></div></article>
            <article><span aria-hidden="true">⇧</span><div><h3>CSV &amp; TXT Import</h3><p>Upload CSV or TXT contact files for high-volume SMS campaigns.</p></div></article>
            <article><span aria-hidden="true">⌘</span><div><h3>Developer API</h3><p>HTTP API integrations for PHP, Laravel, C# and Python applications.</p></div></article>
            <article><span aria-hidden="true">⌖</span><div><h3>Location-Based SMS</h3><p>Target selected locations within supported coverage areas.</p></div></article>
            <article><span aria-hidden="true">♟</span><div><h3>Multiple Sub-Users</h3><p>Create sub-accounts and manage team access from one account.</p></div></article>
            <article><span aria-hidden="true">BDT</span><div><h3>Convenient Balance Top-Up</h3><p>Top up your SMS balance through the payment methods currently supported.</p></div></article>
            <article><span aria-hidden="true">◷</span><div><h3>24/7 Automated Support</h3><p>AI-assisted support is available around the clock, with staffed support from 9:30 AM to 9:00 PM Bangladesh time.</p></div></article>
        </div>
    </div>
</section>

<section class="section alt">
    <div class="container">
        <?php section_heading('Use cases', 'Messages that earn their place.'); ?>
        <?php feature_grid([
            ['icon'=>'lock','title'=>'OTP & verification','desc'=>'Confirm logins, sign-ups and payments with one-time codes.'],
            ['icon'=>'invoice','title'=>'Transactional alerts','desc'=>'Order confirmations, delivery updates, invoices and payment receipts.'],
            ['icon'=>'clock','title'=>'Reminders','desc'=>'Appointments, due dates, renewals and event notifications.'],
            ['icon'=>'sms','title'=>'Promotions','desc'=>'Offers and announcements sent to customers who agreed to receive them.'],
            ['icon'=>'users','title'=>'Internal alerts','desc'=>'Notify staff of system events, shifts or urgent incidents.'],
            ['icon'=>'chart','title'=>'Delivery tracking','desc'=>'Review message status so you know what was delivered.'],
            ['icon'=>'pin','title'=>'Area targeting','desc'=>'Reach customers in a chosen neighbourhood or radius for local offers.'],
            ['icon'=>'users','title'=>'Two-way conversations','desc'=>'Let customers reply and handle responses from your dashboard.'],
            ['icon'=>'voice','title'=>'Voice announcements','desc'=>'Reach people who prefer a call with a recorded announcement.'],
        ], 3); ?>
    </div>
</section>

<section class="section">
    <div class="container split">
        <div class="reveal">
            <div class="eyebrow">Platform</div>
            <h2>Send from a dashboard <span>or your own software.</span></h2>
            <?php check_list([
                'Send single messages, or upload a CSV or TXT list for bulk campaigns.',
                'Connect your website, app or CRM through an HTTP API for automated messages.',
                'Group your contacts and send personalised messages from a spreadsheet.',
                'Send in Bangla or English, including long messages.',
                'Add team members with their own logins to the same account.',
                'Protect your account with two-step login, and rely on backup routes if one path fails.',
                'Schedule campaigns and review delivery reports for every send.',
            ]); ?>
            <p>Feature set and pricing depend on your sending volume and message type. Contact us for a quote.</p>
        </div>
        <div class="panel reveal">
            <h3 style="font-size:18px;margin-bottom:10px">Responsible messaging</h3>
            <p>Bulk SMS may only be sent to recipients who have given permission. Spam, deceptive messages and unsolicited promotions are not allowed and can lead to suspension under our <a href="acceptable-use-policy.php" style="color:var(--red);font-weight:700">Acceptable Use Policy</a>.</p>
            <p>Following the rules keeps your sender reputation clean and your messages delivered.</p>
        </div>
    </div>
</section>

<section class="section alt">
    <div class="container split">
        <div class="reveal">
            <div class="eyebrow">Short codes</div>
            <h2>A number customers <span>remember.</span></h2>
            <p>A short code is a 5 or 6 digit number used for SMS marketing, polls, contests and customer replies. It is easy to remember and works well on posters, TV and social media. Availability depends on operator approval; ask us what is possible.</p>
        </div>
        <?php check_list([
            'Collect replies and opt-ins from customers.',
            'Run keyword campaigns and promotions.',
            'Pair with a toll-free or business number for voice support.',
        ]); ?>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php section_heading('Getting started', 'Four steps to your first campaign.'); ?>
        <div class="steps">
            <div class="step reveal"><h3>Contact us</h3><p>Tell us your use case and expected monthly volume.</p></div>
            <div class="step reveal"><h3>Pick your sender</h3><p>Start with non-masking right away, or request a brand name for masking and wait for approval.</p></div>
            <div class="step reveal"><h3>Top up</h3><p>Add SMS balance to your account using the payment options we confirm with you.</p></div>
            <div class="step reveal"><h3>Send</h3><p>Send from the dashboard or integrate through the API.</p></div>
        </div>
    </div>
</section>

<?php service_details('bulk-sms'); ?>

<?php cta_band('Start messaging your customers', 'Get a Bulk SMS quote for your volume, or create an account and talk to our team.', 'Get a Quote', 'contact.php', 'Create Account', $portal.'/register.php'); ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
