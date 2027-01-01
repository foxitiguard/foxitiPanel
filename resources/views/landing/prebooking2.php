<?php
require __DIR__ . '/includes/config.php';
date_default_timezone_set('Asia/Dhaka');

/* ==========================================
   FOXITIGUARD PRE-BOOKING CONFIGURATION
========================================== */

$whmcsUrl = 'https://portal.foxitiguard.com/index.php?rp=/store/pre-booking/combo1';


/* Campaign settings */
$campaignStart = '2026-12-01T00:00:00+06:00';
$campaignEnd   = '2027-01-20T23:59:59+06:00';

$totalClients = 100;

/*
 * IMPORTANT:
 * Update this number from confirmed WHMCS orders.
 * This is not automatically connected to WHMCS.
 */
$bookedClients = 0;

$remainingClients = max(0, $totalClients - $bookedClients);
$progress = ($bookedClients / $totalClients) * 100;

/* Combo pricing */
$regularPrice = 19610;
$offerPrice = 9900;
$vatRate = 0.05;

$discount = round((1 - ($offerPrice / $regularPrice)) * 100);
$vatAmount = $offerPrice * $vatRate;
$totalWithVat = $offerPrice + $vatAmount;

/* Included domain extensions */
$domains = [
    '.com',
    '.net',
    '.org',
    '.bd',
    '.com.bd',
    '.org.bd',
    '.edu.bd'
];

/* Hosting resources */
$hostingResources = [
    ['10 GB', 'NVMe Storage'],
    ['500 GB', 'Bandwidth'],
    ['1.5 GB', 'RAM'],
    ['1.5 Core', 'CPU'],
    ['20 Mb/s', 'I/O Speed'],
    ['5', 'Websites'],
    ['50', 'Email Accounts'],
    ['20', 'Entry Processes'],
    ['99.9%', 'Uptime target'],
    ['Free', 'Data Backup']
];

/* Cloud PBX resources */
$pbxResources = [
    ['1 Free', 'IP Number'],
    ['5', 'Extensions'],
    ['2', 'Call Channels'],
    ['1', 'IVR'],
    ['100 Minutes', 'Monthly Talk-Time'],
    ['৳0.45 / Minute', 'Call Rate (Per Second Pulse)']
];

function money($amount) {
    return '৳' . number_format($amount, 0);
}


$now = new DateTimeImmutable('now', new DateTimeZone('Asia/Dhaka'));
$start = new DateTimeImmutable($campaignStart);
$end = new DateTimeImmutable($campaignEnd);

$campaignStatus = $now < $start ? 'upcoming' : ($now <= $end ? 'active' : 'expired');

$pageTitle = 'Grand Opening Pre-Booking';
$pageDesc  = 'Foxitiguard Grand Opening Combo Offer. Web Hosting, Domain, Business IP Number and Cloud PBX. Limited to 100 clients.';
$extraHead = '<link rel="stylesheet" href="assets/css/prebooking.css?v=1">';
require __DIR__ . '/includes/header.php';
?>
<div class="pb">
<!-- HERO SECTION -->

<section class="hero">

    <div class="container hero-grid">

        <div>

            <div class="eyebrow">
                GRAND OPENING PRE-BOOKING
            </div>

            <h1>
                Your Business.<br>
                <span>One Powerful Platform.</span>
            </h1>

            <p class="hero-description">
                Launch your digital presence with Web Hosting,
                Domain Registration, Business IP Number and Cloud PBX.

                Everything your business needs in one powerful combo
                from Foxitiguard Technologies Bangladesh.
            </p>

            <div class="hero-buttons">

                <a href="<?= e($whmcsUrl) ?>" class="btn btn-red">
                    Reserve Your Combo →
                </a>

                <a href="#resources" class="btn btn-outline">
                    Explore Resources
                </a>

            </div>

            <p class="hero-note">
                Limited to 100 Clients · VAT Excluded
            </p>

        </div>


        <div class="discount-card">

            <div class="discount-label">
                GRAND OPENING SAVINGS
            </div>

            <div class="discount-number">
                <?= $discount ?><small>%</small>
            </div>

            <div class="discount-pill">
                SPECIAL OFFER
            </div>

            <p>
                Save
                <strong><?= money($regularPrice - $offerPrice) ?></strong>
                compared with regular price.
            </p>

            <div class="capacity">

                <div class="capacity-top">
                    <span>LIMITED TO 100 CLIENTS</span>

                    <strong>
                        <?= $remainingClients ?> Remaining
                    </strong>
                </div>

                <div class="progress">
                    <span style="width:<?= $progress ?>%"></span>
                </div>

                <div class="capacity-note">
                    Booking count must be updated from confirmed orders.
                </div>

            </div>

        </div>

    </div>

</section>


<!-- COUNTDOWN -->

<section class="countdown-section">

    <div class="container countdown-wrap">

        <div class="countdown-title" id="countdownTitle">
            PRE-BOOKING ENDS IN

            <small>
                01 December 2026 – 20 January 2027
                (Bangladesh Time)
            </small>
        </div>

        <div class="timer" id="countdown"
             data-start="<?= e($campaignStart) ?>"
             data-end="<?= e($campaignEnd) ?>">

            <div class="timebox">
                <strong id="days">00</strong>
                <span>Days</span>
            </div>

            <div class="timebox">
                <strong id="hours">00</strong>
                <span>Hours</span>
            </div>

            <div class="timebox">
                <strong id="minutes">00</strong>
                <span>Minutes</span>
            </div>

            <div class="timebox">
                <strong id="seconds">00</strong>
                <span>Seconds</span>
            </div>

        </div>

        <div id="countdownStatus" hidden></div>

    </div>

</section>


<!-- COMBO OFFER -->

<section class="content-section section-gray" id="offer">

    <div class="container">

        <div class="section-heading">

            <div class="tag">
                EXCLUSIVE GRAND OPENING DEAL
            </div>

            <h2>
                One Combo. Everything You Need.
            </h2>

            <p>
                Get your digital business essentials together
                at an exclusive pre-booking price.
            </p>

        </div>


        <div class="offer-card">

            <div class="offer-header">

                <div>
                    <h3>Foxitiguard Grand Opening Combo</h3>

                    <p>
                        Web Hosting + Domain + Business IP Number + Cloud PBX
                    </p>
                </div>

                <div class="save-badge">
                    SAVE <?= $discount ?>%
                </div>

            </div>


            <div class="offer-body">

                <div class="offer-grid">

                    <div>

                        <div class="subheading">
                            PACKAGE INCLUDES
                        </div>

                        <ul class="included-list">

                            <li>
                                <span class="check">✓</span>
                                FOXITI-MEDIUM Web Hosting
                            </li>

                            <li>
                                <span class="check">✓</span>
                                One eligible Domain Registration
                            </li>

                            <li>
                                <span class="check">✓</span>
                                FOXITI PBX BASIC
                            </li>

                            <li>
                                <span class="check">✓</span>
                                One Free Business IP Number
                            </li>

                            <li>
                                <span class="check">✓</span>
                                Basic Cloud PBX
                            </li>

                            <li>
                                <span class="check">✓</span>
                                One-year promotional package
                            </li>

                        </ul>

                    </div>


                    <div class="price-box">

                        <div class="muted">
                            REGULAR PACKAGE PRICE
                        </div>

                        <div class="regular-price">
                            <?= money($regularPrice) ?>
                        </div>

                        <div class="offer-label">
                            GRAND OPENING PRICE
                        </div>

                        <div class="offer-price">
                            <?= money($offerPrice) ?>
                        </div>

                        <div class="muted">
                            Package Price · VAT Excluded
                        </div>

                        <div class="vat-box">

                            <strong>5% VAT:</strong>

                            Applicable VAT will be automatically
                            added during WHMCS checkout.

                        </div>

                        <div class="price-breakdown">

                            <div>
                                <span>Offer Price</span>
                                <strong><?= money($offerPrice) ?></strong>
                            </div>

                            <div>
                                <span>5% VAT</span>
                                <strong><?= money($vatAmount) ?></strong>
                            </div>

                            <div class="total">
                                <span>Total with VAT</span>
                                <strong><?= money($totalWithVat) ?></strong>
                            </div>

                        </div>

                    </div>

                </div>


                <div class="offer-action">

                    <a href="<?= e($whmcsUrl) ?>" class="btn btn-red">
                        GET THIS OFFER — <?= money($offerPrice) ?> →
                    </a>

                    <p>
                        Continue to the Foxitiguard Client Portal
                        to select your domain and complete checkout.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- PACKAGE RESOURCES -->

<section class="content-section" id="resources">

    <div class="container">

        <div class="section-heading">

            <div class="tag">
                PACKAGE RESOURCES
            </div>

            <h2>
                Know Exactly What You Get.
            </h2>

            <p>
                Detailed resource specifications for Hosting
                and Cloud PBX.
            </p>

        </div>


        <div class="resource-grid">


            <!-- HOSTING CARD -->

            <div class="resource-card">

                <div class="resource-header">

                    <h3>FOXITI-MEDIUM</h3>

                    <span>WEB HOSTING</span>

                </div>

                <div class="resource-price">

                    <strong>৳490</strong>

                    <small>/ Monthly · VAT Excluded</small>

                </div>

                <div class="resource-list">

                    <?php foreach ($hostingResources as $resource): ?>

                        <div class="resource-item">

                            <strong><?= e($resource[0]) ?></strong>

                            <?= e($resource[1]) ?>

                        </div>

                    <?php endforeach; ?>

                </div>

            </div>


            <!-- PBX CARD -->

            <div class="resource-card">

                <div class="resource-header">

                    <h3>FOXITI PBX BASIC</h3>

                    <span>CLOUD PBX</span>

                </div>

                <div class="resource-price">

                    <strong>৳990</strong>

                    <small>/ Monthly · VAT Excluded</small>

                    <br>

                    <small>
                        One-time Setup Fee: ৳500
                    </small>

                </div>

                <div class="resource-list">

                    <?php foreach ($pbxResources as $resource): ?>

                        <div class="resource-item">

                            <strong><?= e($resource[0]) ?></strong>

                            <?= e($resource[1]) ?>

                        </div>

                    <?php endforeach; ?>

                </div>

                <div class="exclusions">

                    ✕ No Call Monitoring

                    <br>

                    ✕ One-time Setup Fee Charged Separately

                </div>

            </div>


        </div>

    </div>

</section>


<!-- DOMAIN OPTIONS -->

<section class="content-section section-gray" id="domains">

    <div class="container">

        <div class="section-heading">

            <div class="tag">
                INCLUDED DOMAIN OPTIONS
            </div>

            <h2>
                Your Brand. Your Domain.
            </h2>

            <p>
                Select one eligible domain extension
                for your business identity.
            </p>

        </div>


        <div class="domain-card">

            <h3>
                Choose Your Domain Extension
            </h3>

            <p>
                One eligible domain is included in the combo package.
            </p>


            <div class="domain-list">

                <?php foreach ($domains as $domain): ?>

                    <span class="domain-extension">
                        <?= e($domain) ?>
                    </span>

                <?php endforeach; ?>

            </div>


            <p>
                Domain availability and registration are subject
                to applicable registry rules and WHMCS configuration.
            </p>

            <div style="text-align:center;margin-top:20px">

                <a href="<?= e($whmcsUrl) ?>" class="btn btn-red">
                    Continue to Domain Selection →
                </a>

            </div>

        </div>

    </div>

</section>


<!-- DEDICATED SECURITY -->

<section class="content-section" id="security">

    <div class="container">

        <div class="section-heading">

            <div class="tag">
                DEDICATED SECURITY
            </div>

            <h2>
                Security Is Not an Afterthought.
            </h2>

            <p>
                Explore the security layers designed to
                protect digital infrastructure and services.
            </p>

        </div>


        <div class="security-grid">

            <div class="security-card">

                <div class="security-icon">D</div>

                <h3>DDoS Protection</h3>

                <p>
                    Network-level protection against
                    disruptive traffic floods.
                </p>

            </div>


            <div class="security-card">

                <div class="security-icon">W</div>

                <h3>Next-Generation WAF</h3>

                <p>
                    Web Application Firewall protection
                    against malicious web requests.
                </p>

            </div>


            <div class="security-card">

                <div class="security-icon">L</div>

                <h3>Linux Security Hardening</h3>

                <p>
                    Server hardening practices to reduce
                    system vulnerabilities and exposure.
                </p>

            </div>


            <div class="security-card">

                <div class="security-icon">M</div>

                <h3>Malware & Threat Protection</h3>

                <p>
                    Security monitoring and threat
                    protection capabilities.
                </p>

            </div>


            <div class="security-card">

                <div class="security-icon">S</div>

                <h3>Voice & SIP Security</h3>

                <p>
                    SIP security measures designed to
                    help mitigate toll-fraud risks.
                </p>

            </div>


            <div class="security-card">

                <div class="security-icon">B</div>

                <h3>Backup & Recovery</h3>

                <p>
                    Backup and recovery solutions
                    according to the applicable service plan.
                </p>

            </div>

        </div>

        <p style="text-align:center;color:#888;font-size:10px;margin-top:20px">
            Security features are subject to the selected service scope
            and applicable service terms.
        </p>

    </div>

</section>


<!-- FINAL CTA -->

<section class="final-cta">

    <div class="container">

        <div class="eyebrow" style="color:#ff5961">
            LIMITED TO 100 CLIENTS
        </div>

        <h2>
            Start Your Digital Journey Today.
        </h2>

        <p>
            Secure your Grand Opening Combo before
            the pre-booking campaign closes on 20 January 2027.
        </p>

        <a href="<?= e($whmcsUrl) ?>" class="btn btn-red">
            PRE-BOOK YOUR COMBO NOW →
        </a>

    </div>

</section>


<!-- TERMS -->

<section class="content-section" id="terms">

    <div class="container">

        <div class="terms-inner">

            <div class="section-heading" style="text-align:left;margin:0 0 25px">

                <div class="tag">
                    IMPORTANT INFORMATION
                </div>

                <h2>
                    Terms & Conditions
                </h2>

            </div>


            <ol>

                <li>
                    <strong>Campaign Period:</strong>
                    Pre-booking starts on 1 December 2026
                    and ends on 20 January 2027 at 11:59 PM
                    Bangladesh time, unless the client limit
                    is reached earlier.
                </li>

                <li>
                    <strong>Limited Availability:</strong>
                    This campaign is limited to 100 confirmed clients.
                    An order is counted after successful payment
                    and confirmation.
                </li>

                <li>
                    <strong>Price:</strong>
                    Promotional combo price is ৳9,900,
                    excluding VAT.
                </li>

                <li>
                    <strong>VAT:</strong>
                    An additional 5% VAT will be applied
                    automatically during WHMCS checkout.
                </li>

                <li>
                    <strong>Domain:</strong>
                    One eligible domain extension from the
                    listed options is included, subject to
                    availability and applicable registry rules.
                </li>

                <li>
                    <strong>Hosting Resources:</strong>
                    FOXITI-MEDIUM resources are listed
                    in the Hosting Resources section.
                </li>

                <li>
                    <strong>Cloud PBX:</strong>
                    FOXITI PBX BASIC includes the listed IP number,
                    extensions, call channels, IVR and monthly talk-time.
                    Call charges apply at the stated rate.
                </li>

                <li>
                    <strong>Setup Fee:</strong>
                    PBX setup fee is ৳500 and is charged separately
                    unless explicitly waived in the final order.
                </li>

                <li>
                    <strong>Activation:</strong>
                    Services will be processed after successful payment
                    and required verification.
                </li>

                <li>
                    <strong>Renewal:</strong>
                    Promotional pricing applies to the stated offer term.
                    Subsequent renewals follow applicable renewal prices.
                </li>

                <li>
                    <strong>Security:</strong>
                    Security services are subject to the features
                    enabled for the selected service.
                </li>

            </ol>

        </div>

    </div>

</section>


<!-- FOOTER -->
</div>

<!-- COUNTDOWN SCRIPT -->

<script>

(function() {

    const countdown = document.getElementById('countdown');

    const title = document.getElementById('countdownTitle');

    const status = document.getElementById('countdownStatus');

    const start = new Date(countdown.dataset.start).getTime();

    const end = new Date(countdown.dataset.end).getTime();

    const days = document.getElementById('days');

    const hours = document.getElementById('hours');

    const minutes = document.getElementById('minutes');

    const seconds = document.getElementById('seconds');


    function updateCountdown() {

        const now = Date.now();

        if (now < start) {

            title.firstChild.textContent = 'CAMPAIGN STARTS IN ';

            calculate(start - now);

            return;

        }

        if (now > end) {

            countdown.hidden = true;

            status.hidden = false;

            status.textContent = 'THIS PRE-BOOKING OFFER HAS ENDED';

            return;

        }

        title.firstChild.textContent = 'PRE-BOOKING ENDS IN ';

        calculate(end - now);

    }


    function calculate(distance) {

        const d = Math.floor(distance / (1000 * 60 * 60 * 24));

        const h = Math.floor(
            (distance % (1000 * 60 * 60 * 24)) /
            (1000 * 60 * 60)
        );

        const m = Math.floor(
            (distance % (1000 * 60 * 60)) /
            (1000 * 60)
        );

        const s = Math.floor(
            (distance % (1000 * 60)) / 1000
        );

        days.textContent = String(d).padStart(2, '0');

        hours.textContent = String(h).padStart(2, '0');

        minutes.textContent = String(m).padStart(2, '0');

        seconds.textContent = String(s).padStart(2, '0');

    }


    updateCountdown();

    setInterval(updateCountdown, 1000);

})();

</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
