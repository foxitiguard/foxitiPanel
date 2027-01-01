
<?php
/*
|--------------------------------------------------------------------------
| FOXITIGUARD TECHNOLOGIES BANGLADESH
| Premium Corporate Launch Homepage
|--------------------------------------------------------------------------
*/

$company = [
    'name'       => 'FOXITIGUARD TECHNOLOGIES',
    'country'    => 'BANGLADESH',
    'tagline'    => 'Your Total Solution, Our One Platform.',
    'phone1'     => '01577023555',
    'phone2'     => '+8809647016365',
    'email'      => 'support@foxitiguard.com',
    'website'    => 'https://www.foxitiguard.com',
    'address'    => '348 Hatkhola Road, Jashore-7400, Bangladesh',
    'logo'       => 'https://portal.foxitiguard.com/assets/img/logo.png'
];

/*
 * Launch date পরিবর্তন করে প্রকৃত উদ্বোধনের তারিখ বসাবে।
 * Format: YYYY-MM-DDTHH:MM:SS+06:00
 */
$launchDate = '2027-01-01T00:00:00+06:00';

$services = [
    [
        'icon' => 'server',
        'title' => 'Web Hosting',
        'desc' => 'High-performance hosting solutions designed for speed, stability and security.'
    ],
    [
        'icon' => 'globe',
        'title' => 'Domain Registration',
        'desc' => 'Build your digital identity with reliable domain registration services.'
    ],
    [
        'icon' => 'phone',
        'title' => 'Cloud PBX',
        'desc' => 'Smart cloud-based communication solutions for modern businesses.'
    ],
    [
        'icon' => 'headset',
        'title' => 'Business IP Number',
        'desc' => 'Professional business communication with IP telephony and DID services.'
    ],
    [
        'icon' => 'users',
        'title' => 'Call Center Solution',
        'desc' => 'Manage customer communication with an intelligent call center platform.'
    ],
    [
        'icon' => 'message-square',
        'title' => 'Bulk SMS',
        'desc' => 'Reach your customers through reliable business messaging solutions.'
    ],
    [
        'icon' => 'shield-check',
        'title' => 'Cybersecurity',
        'desc' => 'Protect your digital assets with modern security technologies.'
    ]
];

$infrastructure = [
    [
        'icon' => 'network',
        'title' => 'Our Infrastructure',
        'desc' => 'Technology infrastructure designed to support reliable digital services.'
    ],
    [
        'icon' => 'database',
        'title' => 'Data Center Connectivity',
        'desc' => 'Connectivity through Tier III data center facilities.'
    ],
    [
        'icon' => 'activity',
        'title' => 'High Availability',
        'desc' => 'Our service availability target is 99.99% uptime.'
    ],
    [
        'icon' => 'headphones',
        'title' => '24/7 Support',
        'desc' => 'Support availability around the clock for your business needs.'
    ]
];

$securityLayers = [
    'Edge & Network DDoS Protection',
    'Next-Generation Web Application Firewall',
    'Linux Kernel & Server Security Hardening',
    'Voice / SIP Security & Toll-Fraud Protection',
    'Data Encryption, Backup & Disaster Recovery'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Foxitiguard Technologies Bangladesh | Coming Soon</title>

    <meta name="description" content="Foxitiguard Technologies Bangladesh - Web Hosting, Domain, Cloud PBX, Business IP Number, Call Center, Bulk SMS and Cybersecurity solutions.">
    <meta name="theme-color" content="#ffffff">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --red: #d71920;
            --red-dark: #a90e16;
            --black: #171717;
            --dark: #222222;
            --gray: #666666;
            --light-gray: #f5f5f7;
            --border: #e9e9ed;
            --white: #ffffff;
            --shadow: 0 12px 35px rgba(0,0,0,.07);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--white);
            color: var(--black);
            line-height: 1.7;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .container {
            width: min(1160px, 92%);
            margin: auto;
        }

        .section {
            padding: 90px 0;
        }

        .section-heading {
            text-align: center;
            max-width: 720px;
            margin: 0 auto 48px;
        }

        .eyebrow {
            display: inline-block;
            color: var(--red);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .section-heading h2 {
            font-size: clamp(28px, 4vw, 42px);
            line-height: 1.2;
            font-weight: 900;
            letter-spacing: -1.2px;
        }

        .section-heading p {
            color: var(--gray);
            margin-top: 15px;
            font-size: 15px;
        }

        /* HEADER */

        .header {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(255,255,255,.94);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid var(--border);
        }

        .nav {
            min-height: 76px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 900;
            font-size: 15px;
        }

        .nav-brand img {
            width: 48px;
            height: 48px;
            object-fit: contain;
        }

        .nav-brand span {
            line-height: 1.25;
        }

        .nav-brand small {
            display: block;
            font-size: 9px;
            letter-spacing: 2px;
            color: var(--red);
        }

        .nav-link {
            background: var(--red);
            color: white;
            padding: 11px 19px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 800;
            transition: .3s;
        }

        .nav-link:hover {
            background: var(--red-dark);
            transform: translateY(-2px);
        }

        /* HERO */

        .hero {
            position: relative;
            padding: 90px 0 85px;
            text-align: center;
            overflow: hidden;
            background:
                radial-gradient(circle at 15% 25%, rgba(215,25,32,.07), transparent 28%),
                radial-gradient(circle at 85% 75%, rgba(215,25,32,.06), transparent 28%),
                #fff;
        }

        .hero::before {
            content: "";
            position: absolute;
            width: 420px;
            height: 420px;
            border: 1px solid rgba(215,25,32,.08);
            border-radius: 50%;
            top: -250px;
            left: -130px;
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .hero-logo {
            width: 150px;
            height: 125px;
            object-fit: contain;
            margin-bottom: 18px;
            animation: fadeUp .9s ease both;
        }

        .hero-company {
            font-size: clamp(25px, 5vw, 48px);
            font-weight: 900;
            letter-spacing: -1.5px;
            line-height: 1.2;
        }

        .hero-country {
            font-size: 13px;
            color: var(--red);
            font-weight: 800;
            letter-spacing: 7px;
            margin-top: 10px;
        }

        .hero-line {
            width: 70px;
            height: 4px;
            background: var(--red);
            margin: 28px auto;
            border-radius: 10px;
        }

        .hero-build {
            font-size: clamp(35px, 7vw, 68px);
            font-weight: 900;
            letter-spacing: -2px;
            line-height: 1.1;
        }

        .hero-build span {
            color: var(--red);
        }

        .hero-description {
            max-width: 720px;
            margin: 22px auto 0;
            font-size: 16px;
            color: var(--gray);
        }

        .hero-buttons {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 32px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 14px 23px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 800;
            transition: .3s;
        }

        .btn-primary {
            background: var(--red);
            color: white;
        }

        .btn-outline {
            border: 1px solid var(--border);
            background: white;
            color: var(--black);
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow);
        }

        /* SERVICES */

        .services-section {
            background: var(--light-gray);
        }

        .service-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .service-card {
            background: white;
            border: 1px solid var(--border);
            padding: 30px 26px;
            border-radius: 12px;
            transition: .35s;
            position: relative;
            overflow: hidden;
        }

        .service-card::after {
            content: "";
            position: absolute;
            height: 3px;
            width: 0;
            bottom: 0;
            left: 0;
            background: var(--red);
            transition: .35s;
        }

        .service-card:hover {
            transform: translateY(-7px);
            box-shadow: var(--shadow);
            border-color: rgba(215,25,32,.25);
        }

        .service-card:hover::after {
            width: 100%;
        }

        .service-icon {
            width: 54px;
            height: 54px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            color: var(--red);
            background: rgba(215,25,32,.08);
            font-size: 23px;
            margin-bottom: 20px;
        }

        .service-card h3 {
            font-size: 18px;
            margin-bottom: 10px;
            font-weight: 800;
        }

        .service-card p {
            color: var(--gray);
            font-size: 13px;
            line-height: 1.8;
        }

        /* INFRASTRUCTURE */

        .infrastructure-section {
            background: white;
        }

        .infra-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
        }

        .infra-card {
            padding: 30px 22px;
            border-radius: 12px;
            border: 1px solid var(--border);
            text-align: center;
            transition: .3s;
        }

        .infra-card:hover {
            border-color: var(--red);
            box-shadow: var(--shadow);
            transform: translateY(-5px);
        }

        .infra-icon {
            font-size: 30px;
            color: var(--red);
            margin-bottom: 18px;
        }

        .infra-card h3 {
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .infra-card p {
            color: var(--gray);
            font-size: 12px;
            line-height: 1.8;
        }

        /* STATS */

        .stats-section {
            background: var(--black);
            color: white;
            position: relative;
            overflow: hidden;
        }

        .stats-section::before {
            content: "";
            position: absolute;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            border: 1px solid rgba(255,255,255,.06);
            top: -280px;
            right: -100px;
        }

        .stats-grid {
            position: relative;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .stat-item {
            text-align: center;
            padding: 25px 10px;
            border-right: 1px solid rgba(255,255,255,.12);
        }

        .stat-item:last-child {
            border: 0;
        }

        .stat-number {
            font-size: clamp(32px, 5vw, 48px);
            color: #ff343c;
            font-weight: 900;
            line-height: 1.2;
        }

        .stat-label {
            margin-top: 12px;
            font-weight: 800;
            font-size: 13px;
        }

        .stat-note {
            margin-top: 7px;
            color: #bcbcbc;
            font-size: 11px;
        }

        /* SECURITY */

        .security-section {
            background: var(--light-gray);
        }

        .security-layout {
            display: grid;
            grid-template-columns: .9fr 1.1fr;
            gap: 55px;
            align-items: center;
        }

        .security-visual {
            background: var(--black);
            border-radius: 16px;
            min-height: 350px;
            padding: 35px;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .security-visual::after {
            content: "";
            position: absolute;
            width: 260px;
            height: 260px;
            border: 1px solid rgba(255,255,255,.13);
            border-radius: 50%;
            right: -90px;
            bottom: -130px;
        }

        .security-visual i {
            color: #ff343c;
            font-size: 55px;
            margin-bottom: 25px;
        }

        .security-visual h3 {
            font-size: 28px;
            line-height: 1.25;
            font-weight: 900;
        }

        .security-visual p {
            color: #c5c5c5;
            font-size: 13px;
            margin-top: 15px;
        }

        .security-list {
            list-style: none;
        }

        .security-list li {
            background: white;
            padding: 17px 19px;
            border-radius: 8px;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 14px;
            font-size: 13px;
            font-weight: 700;
            border: 1px solid var(--border);
        }

        .security-list i {
            color: var(--red);
            font-size: 17px;
        }

        /* LAUNCH */

        .launch-section {
            padding: 95px 0;
            text-align: center;
            background:
                radial-gradient(circle at 50% 50%, rgba(215,25,32,.08), transparent 45%),
                white;
        }

        .launch-label {
            color: var(--red);
            font-size: 12px;
            letter-spacing: 3px;
            font-weight: 900;
        }

        .launch-title {
            font-size: clamp(32px, 6vw, 58px);
            font-weight: 900;
            letter-spacing: -2px;
            margin-top: 12px;
            line-height: 1.15;
        }

        .launch-title span {
            color: var(--red);
        }

        .launch-description {
            max-width: 680px;
            margin: 20px auto 0;
            color: var(--gray);
            font-size: 15px;
        }

        .countdown {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 40px;
        }

        .count-box {
            width: 115px;
            padding: 20px 10px;
            border-radius: 10px;
            background: white;
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
        }

        .count-box strong {
            display: block;
            font-size: 34px;
            color: var(--red);
            font-weight: 900;
        }

        .count-box span {
            font-size: 10px;
            letter-spacing: 1.5px;
            font-weight: 800;
            color: var(--gray);
        }

        .launch-message {
            margin-top: 35px;
            font-size: clamp(20px, 4vw, 28px);
            font-weight: 900;
        }

        .launch-message span {
            color: var(--red);
        }

        /* CONTACT */

        .contact-section {
            background: var(--light-gray);
        }

        .contact-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
        }

        .contact-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 23px 16px;
            text-align: center;
        }

        .contact-card i {
            color: var(--red);
            font-size: 23px;
            margin-bottom: 13px;
        }

        .contact-card h4 {
            font-size: 12px;
            margin-bottom: 7px;
            font-weight: 900;
        }

        .contact-card p,
        .contact-card a {
            font-size: 11px;
            color: var(--gray);
            overflow-wrap: anywhere;
        }

        /* FOOTER */

        .footer {
            background: var(--black);
            color: white;
            padding: 45px 0 20px;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 30px;
            padding-bottom: 30px;
        }

        .footer-brand {
            font-size: 20px;
            font-weight: 900;
        }

        .footer-brand span {
            color: #ff343c;
        }

        .footer p {
            color: #bdbdbd;
            font-size: 12px;
        }

        .footer-social {
            display: flex;
            gap: 12px;
        }

        .footer-social a {
            width: 38px;
            height: 38px;
            border: 1px solid #444;
            border-radius: 50%;
            display: grid;
            place-items: center;
            transition: .3s;
        }

        .footer-social a:hover {
            background: var(--red);
            border-color: var(--red);
        }

        .copyright {
            text-align: center;
            border-top: 1px solid #383838;
            padding-top: 20px;
            color: #999;
            font-size: 11px;
        }

        /* ANIMATION */

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .reveal {
            opacity: 0;
            transform: translateY(25px);
            transition: opacity .7s ease, transform .7s ease;
        }

        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* RESPONSIVE */

        @media (max-width: 900px) {
            .service-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .infra-grid,
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .contact-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .security-layout {
                grid-template-columns: 1fr;
                gap: 30px;
            }
        }

        @media (max-width: 600px) {
            .section {
                padding: 65px 0;
            }

            .nav {
                min-height: 65px;
            }

            .nav-brand {
                font-size: 11px;
                gap: 7px;
            }

            .nav-brand img {
                width: 38px;
                height: 38px;
            }

            .nav-link {
                padding: 10px 12px;
                font-size: 10px;
            }

            .hero {
                padding: 65px 0;
            }

            .hero-logo {
                width: 125px;
                height: 105px;
            }

            .hero-country {
                letter-spacing: 4px;
            }

            .hero-description {
                font-size: 13px;
            }

            .service-grid {
                grid-template-columns: 1fr;
                gap: 14px;
            }

            .service-card {
                padding: 23px;
            }

            .infra-grid {
                grid-template-columns: 1fr 1fr;
                gap: 12px;
            }

            .infra-card {
                padding: 22px 13px;
            }

            .stats-grid {
                grid-template-columns: 1fr 1fr;
                gap: 5px;
            }

            .stat-item {
                border-right: 0;
                border-bottom: 1px solid rgba(255,255,255,.12);
            }

            .count-box {
                width: 75px;
                padding: 13px 5px;
            }

            .count-box strong {
                font-size: 25px;
            }

            .count-box span {
                font-size: 8px;
            }

            .contact-grid {
                grid-template-columns: 1fr 1fr;
            }

            .footer-content {
                flex-direction: column;
                text-align: center;
            }

            .security-visual {
                min-height: 280px;
            }

            .security-list li {
                font-size: 11px;
            }
        }
    </style>
</head>

<body>

<!-- HEADER -->
<header class="header">
    <div class="container nav">

        <a href="#home" class="nav-brand">
            <img src="<?php echo htmlspecialchars($company['logo']); ?>"
                 alt="Foxitiguard Logo">
            <span>
                FOXITIGUARD
                <small>TECHNOLOGIES BANGLADESH</small>
            </span>
        </a>

        <a href="prebooking.php" class="nav-link">
            GRAND OPENING PRE-BOOKING
            <i class="fa-solid fa-arrow-up-right-from-square"></i>
        </a>

    </div>
</header>


<!-- HERO -->
<section class="hero" id="home">
    <div class="container hero-content">

        <img class="hero-logo"
             src="<?php echo htmlspecialchars($company['logo']); ?>"
             alt="Foxitiguard Technologies Logo">

        <h1 class="hero-company">
            FOXITIGUARD TECHNOLOGIES
        </h1>

        <div class="hero-country">BANGLADESH</div>

        <div class="hero-line"></div>

        <h2 class="hero-build">
            WE BUILD <span>YOUR DIGITAL FUTURE.</span>
        </h2>

        <p class="hero-description">
            Advanced technology, powerful infrastructure and
            security-focused digital solutions for businesses
            that demand more.
        </p>

        <div class="hero-buttons">
            <a href="#services" class="btn btn-primary">
                EXPLORE OUR SERVICES
                <i class="fa-solid fa-arrow-right"></i>
            </a>

            <a href="#contact" class="btn btn-outline">
                CONTACT US
                <i class="fa-solid fa-phone"></i>
            </a>
        </div>

    </div>
</section>


<!-- SERVICES -->
<section class="section services-section" id="services">
    <div class="container">

        <div class="section-heading reveal">
            <span class="eyebrow">WHAT WE OFFER</span>
            <h2>Our Technology Services</h2>
            <p>
                Complete digital solutions under one platform.
                Everything your business needs to grow and stay connected.
            </p>
        </div>

        <div class="service-grid">

            <?php foreach ($services as $service): ?>
                <div class="service-card reveal">

                    <div class="service-icon">
                        <i class="fa-solid fa-<?php echo htmlspecialchars($service['icon']); ?>"></i>
                    </div>

                    <h3><?php echo htmlspecialchars($service['title']); ?></h3>

                    <p><?php echo htmlspecialchars($service['desc']); ?></p>

                </div>
            <?php endforeach; ?>

        </div>
    </div>
</section>


<!-- INFRASTRUCTURE -->
<section class="section infrastructure-section" id="infrastructure">
    <div class="container">

        <div class="section-heading reveal">
            <span class="eyebrow">POWERING YOUR BUSINESS</span>
            <h2>Infrastructure & Reliability</h2>
            <p>
                A technology-driven service environment built around
                performance, connectivity and customer support.
            </p>
        </div>

        <div class="infra-grid">

            <?php foreach ($infrastructure as $item): ?>
                <div class="infra-card reveal">

                    <div class="infra-icon">
                        <i class="fa-solid fa-<?php echo htmlspecialchars($item['icon']); ?>"></i>
                    </div>

                    <h3><?php echo htmlspecialchars($item['title']); ?></h3>

                    <p><?php echo htmlspecialchars($item['desc']); ?></p>

                </div>
            <?php endforeach; ?>

        </div>

    </div>
</section>


<!-- STATS -->
<section class="section stats-section">
    <div class="container">

        <div class="section-heading reveal">
            <span class="eyebrow">OUR COMMITMENT</span>
            <h2>Designed for Reliability</h2>
            <p style="color:#bdbdbd;">
                Our focus is to deliver dependable services
                through infrastructure, connectivity and support.
            </p>
        </div>

        <div class="stats-grid">

            <div class="stat-item reveal">
                <div class="stat-number">24/7</div>
                <div class="stat-label">SUPPORT AVAILABILITY</div>
                <div class="stat-note">Support around the clock</div>
            </div>

            <div class="stat-item reveal">
                <div class="stat-number">99.99%</div>
                <div class="stat-label">UPTIME TARGET</div>
                <div class="stat-note">High availability objective</div>
            </div>

            <div class="stat-item reveal">
                <div class="stat-number">TIER III</div>
                <div class="stat-label">DATA CENTER CONNECTIVITY</div>
                <div class="stat-note">Through Tier III facilities</div>
            </div>

            <div class="stat-item reveal">
                <div class="stat-number">SECURE</div>
                <div class="stat-label">SECURITY-FOCUSED</div>
                <div class="stat-note">Protection at every layer</div>
            </div>

        </div>

        <p style="text-align:center;color:#999;font-size:10px;margin-top:22px;">
            * 99.99% is an availability target, not a contractual SLA.
        </p>

    </div>
</section>


<!-- SECURITY ARCHITECTURE -->
<section class="section security-section" id="security">
    <div class="container">

        <div class="section-heading reveal">
            <span class="eyebrow">SECURITY FIRST</span>
            <h2>Security at Every Layer</h2>
            <p>
                A layered security approach designed to protect
                infrastructure, applications and communication systems.
            </p>
        </div>

        <div class="security-layout">

            <div class="security-visual reveal">
                <i class="fa-solid fa-shield-halved"></i>

                <h3>YOUR SECURITY.<br>OUR PRIORITY.</h3>

                <p>
                    Modern protection principles for a safer
                    and more reliable digital environment.
                </p>
            </div>

            <div class="reveal">
                <ul class="security-list">

                    <?php foreach ($securityLayers as $layer): ?>
                        <li>
                            <i class="fa-solid fa-shield-check"></i>
                            <?php echo htmlspecialchars($layer); ?>
                        </li>
                    <?php endforeach; ?>

                </ul>
            </div>

        </div>
    </div>
</section>


<!-- COMING SOON / COUNTDOWN -->
<section class="launch-section" id="launch">
    <div class="container">

        <div class="launch-label">A NEW DIGITAL EXPERIENCE IS COMING</div>

        <h2 class="launch-title">
            WE ARE COMING <span>SOON.</span>
        </h2>

        <p class="launch-description">
            We are preparing to bring advanced technology,
            reliable connectivity and security-focused services
            closer to your business.
        </p>

        <div class="countdown" id="countdown">

            <div class="count-box">
                <strong id="days">00</strong>
                <span>DAYS</span>
            </div>

            <div class="count-box">
                <strong id="hours">00</strong>
                <span>HOURS</span>
            </div>

            <div class="count-box">
                <strong id="minutes">00</strong>
                <span>MINUTES</span>
            </div>

            <div class="count-box">
                <strong id="seconds">00</strong>
                <span>SECONDS</span>
            </div>

        </div>

        <div class="launch-message">
            আমরা আসছি <span>আপনার সেবায়!</span>
        </div>

        <p style="color:#777;font-size:14px;margin-top:12px;">
            খুব শীঘ্রই — অপেক্ষায় থাকুন।
        </p>

    </div>
</section>


<!-- CONTACT -->
<section class="section contact-section" id="contact">
    <div class="container">

        <div class="section-heading reveal">
            <span class="eyebrow">GET IN TOUCH</span>
            <h2>Connect With Foxitiguard</h2>
            <p>
                Have a business requirement or want to know more
                about our upcoming services? Contact us.
            </p>
        </div>

        <div class="contact-grid">

            <div class="contact-card reveal">
                <i class="fa-solid fa-phone"></i>
                <h4>CALL US</h4>
                <p>
                    <a href="tel:01577023555">01577023555</a><br>
                    <a href="tel:+8809647016365">+8809647016365</a>
                </p>
            </div>

            <div class="contact-card reveal">
                <i class="fa-solid fa-envelope"></i>
                <h4>EMAIL US</h4>
                <p>
                    <a href="mailto:support@foxitiguard.com">
                        support@foxitiguard.com
                    </a>
                </p>
            </div>

            <div class="contact-card reveal">
                <i class="fa-solid fa-globe"></i>
                <h4>WEBSITE</h4>
                <p>
                    <a href="https://www.foxitiguard.com">
                        www.foxitiguard.com
                    </a>
                </p>
            </div>

            <div class="contact-card reveal">
                <i class="fa-solid fa-location-dot"></i>
                <h4>OUR LOCATION</h4>
                <p>
                    348 Hatkhola Road,<br>
                    Jashore-7400, Bangladesh
                </p>
            </div>

        </div>

    </div>
</section>


<!-- FOOTER -->
<footer class="footer">
    <div class="container">

        <div class="footer-content">

            <div>
                <div class="footer-brand">
                    FOXITI<span>GUARD</span>
                </div>

                <p style="margin-top:8px;">
                    Your Total Solution, Our One Platform.
                </p>
            </div>

            <div class="footer-social">
                <a href="https://www.facebook.com/foxitiguard"
                   aria-label="Facebook">
                    <i class="fa-brands fa-facebook-f"></i>
                </a>

                <a href="https://www.linkedin.com/company/foxitiguard"
                   aria-label="LinkedIn">
                    <i class="fa-brands fa-linkedin-in"></i>
                </a>

                <a href="mailto:support@foxitiguard.com"
                   aria-label="Email">
                    <i class="fa-solid fa-envelope"></i>
                </a>
            </div>

        </div>

        <div class="copyright">
            &copy; <?php echo date('Y'); ?> Foxitiguard Technologies Bangladesh.
            All Rights Reserved.
        </div>

    </div>
</footer>


<script>
/* COUNTDOWN TIMER */

const launchDate = new Date(
    <?php echo json_encode($launchDate); ?>
).getTime();

const countdownTimer = setInterval(function () {

    const now = new Date().getTime();
    const distance = launchDate - now;

    if (distance <= 0) {
        clearInterval(countdownTimer);

        document.getElementById('countdown').innerHTML =
            '<h3 style="color:#d71920;">WE ARE LIVE!</h3>';

        return;
    }

    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
    const hours = Math.floor((distance / (1000 * 60 * 60)) % 24);
    const minutes = Math.floor((distance / (1000 * 60)) % 60);
    const seconds = Math.floor((distance / 1000) % 60);

    document.getElementById('days').textContent =
        String(days).padStart(2, '0');

    document.getElementById('hours').textContent =
        String(hours).padStart(2, '0');

    document.getElementById('minutes').textContent =
        String(minutes).padStart(2, '0');

    document.getElementById('seconds').textContent =
        String(seconds).padStart(2, '0');

}, 1000);


/* SCROLL REVEAL ANIMATION */

const observer = new IntersectionObserver(function(entries) {

    entries.forEach(function(entry) {

        if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            observer.unobserve(entry.target);
        }

    });

}, {
    threshold: 0.12
});

document.querySelectorAll('.reveal').forEach(function(element) {
    observer.observe(element);
});
</script>

</body>
</html>
