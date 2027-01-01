<?php
/*
 * Foxitiguard Technologies Bangladesh
 * Corporate Coming Soon Website
 * Design: White Premium + Red/Black
 */

$company = [
    'name' => 'Foxitiguard Technologies Bangladesh',
    'tagline' => 'Your Total Solution, Our One Platform.',
    'logo' => 'https://portal.foxitiguard.com/assets/img/logo.png',
    'phone' => '01577023555',
    'phone2' => '+8809647016365',
    'email' => 'support@foxitiguard.com',
    'website' => 'www.foxitiguard.com',
    'address' => '348 Hatkhola Road, Jashore-7400, Bangladesh',
    'launch_date' => '2027-01-01T00:00:00+06:00'
];

/* SVG icon library */
$icons = [
    'hosting' => '<rect x="3" y="4" width="18" height="7" rx="2"/><rect x="3" y="14" width="18" height="7" rx="2"/><path d="M7 7.5h.01M7 17.5h.01M11 7.5h6M11 17.5h6"/>',
    'domain' => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0 18"/>',
    'pbx' => '<path d="M5 4h4l2 5-3 2a15 15 0 0 0 5 5l2-3 5 2v4c0 1-1 2-2 2A16 16 0 0 1 3 6c0-1 1-2 2-2z"/>',
    'number' => '<path d="M4 9h16M4 15h16M10 3 8 21M16 3l-2 18"/>',
    'callcenter' => '<path d="M4 13v-2a8 8 0 0 1 16 0v2"/><rect x="3" y="12" width="4" height="7" rx="2"/><rect x="17" y="12" width="4" height="7" rx="2"/><path d="M17 19a5 5 0 0 1-5 3h-2"/>',
    'sms' => '<path d="M21 11.5a8.5 8.5 0 0 1-9 8.5 9.5 9.5 0 0 1-4-.9L3 21l1.9-4.5A8.5 8.5 0 1 1 21 11.5Z"/><path d="M8 12h.01M12 12h.01M16 12h.01"/>',
    'security' => '<path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/><path d="m9 12 2 2 4-4"/>',
    'infrastructure' => '<rect x="3" y="3" width="18" height="8" rx="2"/><rect x="3" y="13" width="18" height="8" rx="2"/><path d="M7 7h.01M7 17h.01M11 7h6M11 17h6"/>',
    'datacenter' => '<path d="M4 21V5l8-3 8 3v16"/><path d="M9 21v-5h6v5M8 7h2M14 7h2M8 11h2M14 11h2"/>',
    'availability' => '<path d="M3 12h4l3-8 4 16 3-8h4"/><path d="M3 4v16M21 4v16"/>',
    'support' => '<path d="M4 13v-2a8 8 0 0 1 16 0v2"/><rect x="3" y="12" width="4" height="7" rx="2"/><rect x="17" y="12" width="4" height="7" rx="2"/><path d="M12 20h3"/>',
    'ddos' => '<path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/><path d="M8 12h8M12 8v8"/>',
    'waf' => '<path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/><path d="m9 12 2 2 4-4"/>',
    'linux' => '<rect x="4" y="4" width="16" height="16" rx="3"/><path d="M9 9h6M9 13h6M9 17h3"/>',
    'voice' => '<path d="M12 3v18M5 8v8M19 8v8M2 10v4M22 10v4"/>',
    'pin' => '<path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.5"/>',
    'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
    'backup' => '<path d="M20 7v5h-5"/><path d="M4 17v-5h5"/><path d="M5.5 9A7 7 0 0 1 18 6l2 6M4 12l2 6a7 7 0 0 0 12.5-3"/>'
];

$services = [
    ['icon'=>'hosting','title'=>'Web Hosting','desc'=>'High-performance hosting infrastructure for your business website.'],
    ['icon'=>'domain','title'=>'Domain Registration','desc'=>'Build your digital identity with the right domain name.'],
    ['icon'=>'pbx','title'=>'Cloud PBX','desc'=>'Smart cloud-based business communication solutions.'],
    ['icon'=>'number','title'=>'Business IP Number','desc'=>'Professional IP numbers and DID connectivity for your business.'],
    ['icon'=>'callcenter','title'=>'Call Center Solution','desc'=>'Modern call center infrastructure for customer communication.'],
    ['icon'=>'sms','title'=>'Bulk SMS','desc'=>'Reliable messaging solutions for business communication.'],
    ['icon'=>'security','title'=>'Cybersecurity','desc'=>'Security-focused technology to protect your digital assets.']
];

$infrastructure = [
    ['icon'=>'infrastructure','title'=>'Our Infrastructure','desc'=>'Technology infrastructure designed to support reliable digital services.'],
    ['icon'=>'datacenter','title'=>'Data Center Connectivity','desc'=>'Connectivity through professional data center infrastructure.'],
    ['icon'=>'availability','title'=>'High Availability','desc'=>'Reliability-focused architecture with a 99.99% uptime target.'],
    ['icon'=>'support','title'=>'24/7 Support','desc'=>'Support availability to help keep your business connected.']
];

$securityLayers = [
    ['icon'=>'ddos','title'=>'Edge & Network Protection','desc'=>'DDoS protection and network-level security'],
    ['icon'=>'waf','title'=>'Next-Generation WAF','desc'=>'Web application firewall and threat filtering'],
    ['icon'=>'linux','title'=>'Linux Kernel & Server Hardening','desc'=>'Server-level hardening and system protection'],
    ['icon'=>'voice','title'=>'Voice & SIP Security','desc'=>'SBC architecture and toll-fraud protection'],
    ['icon'=>'backup','title'=>'Data Protection & Recovery','desc'=>'Encryption, backup and disaster recovery']
];

function icon($name, $icons) {
    $svg = $icons[$name] ?? $icons['security'];
    return '<svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$svg.'</svg>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="#ffffff">

<title>Foxitiguard Technologies Bangladesh | Coming Soon</title>
<meta name="robots" content="noindex,nofollow">
<meta name="description" content="Foxitiguard Technologies Bangladesh — Web Hosting, Domain Registration, Cloud PBX, Business IP Number, Call Center, Bulk SMS and Cybersecurity.">
<meta name="keywords" content="Foxitiguard, Web Hosting Bangladesh, Cloud PBX, Cybersecurity, Domain Registration">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

<style>
:root {
    --red: #e32636;
    --red-dark: #bd1727;
    --black: #111111;
    --dark: #202124;
    --gray: #656b73;
    --light: #f7f7f8;
    --border: #ececef;
    --white: #ffffff;
    --shadow: 0 15px 45px rgba(20,20,20,.07);
}

* {margin:0;padding:0;box-sizing:border-box}

html {scroll-behavior:smooth}

body {
    font-family:'Inter',sans-serif;
    background:var(--white);
    color:var(--black);
    line-height:1.7;
    overflow-x:hidden;
}

a {text-decoration:none;color:inherit}
.container {width:min(1160px,92%);margin:auto}

.icon-svg {
    width:29px;
    height:29px;
    display:block;
}

.top-line {
    height:4px;
    background:linear-gradient(90deg,var(--red),#111);
}

header {
    background:rgba(255,255,255,.96);
    border-bottom:1px solid var(--border);
    position:sticky;
    top:0;
    z-index:100;
    backdrop-filter:blur(14px);
}

.navbar {
    min-height:83px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:20px;
}

.brand {
    display:flex;
    align-items:center;
    gap:13px;
}

.brand img {
    height:54px;
    width:auto;
    max-width:240px;
    object-fit:contain;
}

.nav-link {
    display:inline-flex;
    align-items:center;
    gap:9px;
    border:1px solid #f1c5ca;
    color:var(--red-dark);
    padding:11px 17px;
    border-radius:7px;
    font-size:11px;
    font-weight:800;
    letter-spacing:.6px;
    transition:.3s;
}

.nav-link:hover {
    background:var(--red);
    color:white;
    border-color:var(--red);
    transform:translateY(-2px);
}

.hero {
    position:relative;
    padding:105px 0 100px;
    overflow:hidden;
    background:
        radial-gradient(circle at 85% 25%,rgba(227,38,54,.07),transparent 30%),
        linear-gradient(135deg,#fff 0%,#fff 55%,#fff8f8 100%);
}

.hero:before {
    content:"";
    position:absolute;
    width:440px;
    height:440px;
    border:1px solid rgba(227,38,54,.09);
    border-radius:50%;
    right:-170px;
    top:0;
    box-shadow:0 0 0 45px rgba(227,38,54,.025),0 0 0 90px rgba(227,38,54,.02);
}

.hero-grid {
    display:grid;
    grid-template-columns:1.15fr .85fr;
    align-items:center;
    gap:65px;
    position:relative;
    z-index:2;
}

.eyebrow {
    display:inline-flex;
    align-items:center;
    gap:9px;
    color:var(--red);
    font-size:11px;
    font-weight:800;
    letter-spacing:2px;
    text-transform:uppercase;
    margin-bottom:23px;
}

.eyebrow:before {
    content:"";
    width:28px;
    height:2px;
    background:var(--red);
}

.hero h1 {
    font-size:clamp(42px,5.5vw,69px);
    line-height:1.08;
    letter-spacing:-3.5px;
    font-weight:900;
    max-width:700px;
}

.hero h1 span {color:var(--red)}

.hero-desc {
    color:var(--gray);
    max-width:570px;
    font-size:15px;
    margin:25px 0 30px;
}

.hero-actions {
    display:flex;
    flex-wrap:wrap;
    gap:13px;
}

.btn {
    display:inline-flex;
    justify-content:center;
    align-items:center;
    padding:14px 23px;
    border-radius:6px;
    font-size:12px;
    font-weight:800;
    transition:.3s;
}

.btn-primary {
    background:var(--red);
    color:white;
    box-shadow:0 8px 20px rgba(227,38,54,.19);
}

.btn-primary:hover {
    background:var(--red-dark);
    transform:translateY(-3px);
}

.btn-outline {
    border:1px solid #dedee2;
    background:white;
}

.btn-outline:hover {
    border-color:var(--red);
    color:var(--red);
}

.hero-visual {
    position:relative;
    min-height:370px;
    display:flex;
    justify-content:center;
    align-items:center;
}

.visual-card {
    width:100%;
    max-width:380px;
    padding:32px;
    background:white;
    border:1px solid var(--border);
    border-radius:17px;
    box-shadow:0 25px 70px rgba(0,0,0,.09);
    position:relative;
    z-index:2;
}

.visual-top {
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding-bottom:22px;
    border-bottom:1px solid var(--border);
}

.visual-top strong {font-size:13px}

.live-dot {
    width:8px;
    height:8px;
    background:#25b56a;
    border-radius:50%;
    display:inline-block;
    margin-right:7px;
    box-shadow:0 0 0 5px rgba(37,181,106,.1);
}

.server-stack {
    display:grid;
    gap:13px;
    padding:24px 0;
}

.server-unit {
    padding:16px;
    border:1px solid #eee;
    border-radius:9px;
    display:flex;
    align-items:center;
    gap:14px;
    background:#fff;
}

.server-unit .icon-box {
    width:42px;
    height:42px;
    flex-shrink:0;
}

.server-unit strong {display:block;font-size:12px}
.server-unit small {color:var(--gray);font-size:10px}

.visual-bottom {
    background:#fff6f7;
    color:var(--red-dark);
    padding:12px;
    border-radius:7px;
    text-align:center;
    font-size:11px;
    font-weight:800;
}

.section {padding:95px 0}

.section-heading {
    text-align:center;
    max-width:680px;
    margin:0 auto 48px;
}

.section-heading .eyebrow {justify-content:center}

.section-heading h2 {
    font-size:clamp(29px,4vw,43px);
    line-height:1.2;
    letter-spacing:-1.7px;
    font-weight:900;
}

.section-heading p {
    color:var(--gray);
    font-size:14px;
    margin-top:15px;
}

.services-section {background:#fff}

.services-grid {
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:19px;
}

.service-card {
    padding:27px 23px;
    border:1px solid var(--border);
    border-radius:11px;
    background:white;
    min-height:225px;
    transition:.35s;
    position:relative;
    overflow:hidden;
}

.service-card:after {
    content:"";
    position:absolute;
    width:100%;
    height:3px;
    bottom:0;
    left:0;
    background:var(--red);
    transform:scaleX(0);
    transform-origin:left;
    transition:.35s;
}

.service-card:hover {
    transform:translateY(-7px);
    box-shadow:var(--shadow);
    border-color:#f0c4c9;
}

.service-card:hover:after {transform:scaleX(1)}

.icon-box {
    width:54px;
    height:54px;
    display:flex;
    align-items:center;
    justify-content:center;
    color:var(--red);
    background:#fff1f2;
    border-radius:10px;
    margin-bottom:22px;
}

.service-card h3 {
    font-size:15px;
    font-weight:800;
    margin-bottom:9px;
}

.service-card p {
    color:var(--gray);
    font-size:12px;
    line-height:1.8;
}

.infrastructure-section {
    background:var(--light);
    position:relative;
}

.infrastructure-grid {
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:18px;
}

.infrastructure-card {
    background:white;
    border:1px solid #ededf0;
    padding:27px 22px;
    border-radius:10px;
    transition:.3s;
}

.infrastructure-card:hover {
    transform:translateY(-5px);
    box-shadow:var(--shadow);
}

.infrastructure-card h3 {
    font-size:14px;
    font-weight:800;
    margin-bottom:9px;
}

.infrastructure-card p {
    color:var(--gray);
    font-size:12px;
}

.infrastructure-card .icon-box {margin-bottom:18px}

.stats-band {
    background:var(--black);
    color:white;
    padding:45px 0;
}

.stats-grid {
    display:grid;
    grid-template-columns:repeat(3,1fr);
    text-align:center;
    gap:20px;
}

.stat-item:not(:last-child) {
    border-right:1px solid rgba(255,255,255,.15);
}

.stat-item strong {
    display:block;
    font-size:35px;
    font-weight:900;
    color:white;
    letter-spacing:-1px;
}

.stat-item strong span {color:var(--red)}
.stat-item small {
    font-size:10px;
    color:#b7b7b7;
    letter-spacing:1.5px;
    text-transform:uppercase;
}

.security-section {background:white}

.security-layout {
    display:grid;
    grid-template-columns:.8fr 1.2fr;
    gap:70px;
    align-items:center;
}

.security-intro h2 {
    font-size:clamp(30px,4vw,43px);
    line-height:1.2;
    letter-spacing:-1.7px;
    font-weight:900;
}

.security-intro h2 span {color:var(--red)}

.security-intro p {
    color:var(--gray);
    font-size:14px;
    margin-top:20px;
}

.security-note {
    margin-top:25px;
    padding:16px;
    background:#fff5f6;
    border-left:3px solid var(--red);
    color:#555;
    font-size:12px;
}

.security-stack {
    display:grid;
    gap:12px;
}

.security-layer {
    display:flex;
    align-items:center;
    gap:17px;
    padding:17px 20px;
    border:1px solid var(--border);
    border-radius:9px;
    background:white;
    transition:.3s;
}

.security-layer:hover {
    transform:translateX(7px);
    border-color:#efb7be;
    box-shadow:0 10px 30px rgba(0,0,0,.045);
}

.security-layer .icon-box {
    width:46px;
    height:46px;
    margin:0;
    flex-shrink:0;
}

.security-layer h3 {font-size:13px;font-weight:800}
.security-layer p {font-size:11px;color:var(--gray)}

.layer-number {
    margin-left:auto;
    color:#d4d4d4;
    font-size:20px;
    font-weight:900;
}

.launch-section {
    background:linear-gradient(120deg,#171717,#262626);
    color:white;
    padding:85px 0;
    text-align:center;
    position:relative;
    overflow:hidden;
}

.launch-section:before {
    content:"";
    position:absolute;
    width:360px;
    height:360px;
    border:1px solid rgba(255,255,255,.08);
    border-radius:50%;
    left:-180px;
    top:-160px;
    box-shadow:0 0 0 40px rgba(255,255,255,.025),0 0 0 80px rgba(255,255,255,.02);
}

.launch-content {position:relative;z-index:2}

.launch-label {
    color:#ff777f;
    font-size:11px;
    font-weight:800;
    letter-spacing:3px;
}

.launch-section h2 {
    font-size:clamp(30px,5vw,48px);
    line-height:1.2;
    letter-spacing:-1.8px;
    margin:16px 0;
    font-weight:900;
}

.launch-section h2 span {color:#ff4959}

.launch-section p {
    color:#c7c7c7;
    font-size:14px;
}

.countdown {
    display:flex;
    justify-content:center;
    gap:14px;
    margin:36px 0;
    flex-wrap:wrap;
}

.count-box {
    min-width:88px;
    padding:17px 12px;
    border:1px solid rgba(255,255,255,.15);
    border-radius:8px;
    background:rgba(255,255,255,.05);
}

.count-box strong {
    display:block;
    font-size:29px;
    font-weight:900;
    color:white;
}

.count-box small {
    font-size:9px;
    color:#aaa;
    letter-spacing:1.5px;
}

.launch-message {
    color:white !important;
    font-weight:700;
    font-size:15px !important;
    margin-top:25px;
}

.contact-section {background:#fff}

.contact-grid {
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:17px;
}

.contact-card {
    border:1px solid var(--border);
    border-radius:10px;
    padding:24px;
    display:flex;
    gap:15px;
    align-items:center;
    transition:.3s;
}

.contact-card:hover {
    border-color:#f0bfc5;
    box-shadow:var(--shadow);
}

.contact-card .icon-box {
    width:46px;
    height:46px;
    margin:0;
    flex-shrink:0;
}

.contact-card strong {
    display:block;
    font-size:12px;
    margin-bottom:4px;
}

.contact-card p {
    color:var(--gray);
    font-size:11px;
    overflow-wrap:anywhere;
}

.reveal {
    opacity:0;
    transform:translateY(22px);
    transition:opacity .7s ease,transform .7s ease;
}

.reveal.visible {
    opacity:1;
    transform:translateY(0);
}

@media(max-width:900px) {
    .hero-grid {grid-template-columns:1fr;gap:35px}
    .hero-visual {min-height:330px}
    .services-grid,.infrastructure-grid {grid-template-columns:repeat(2,1fr)}
    .security-layout {grid-template-columns:1fr;gap:35px}
    .contact-grid {grid-template-columns:repeat(2,1fr)}
}

@media(max-width:600px) {
    .navbar {min-height:72px}
    .brand img {height:44px;width:auto;max-width:190px}
    .nav-link {font-size:10px;padding:10px 12px}
    .hero {padding:70px 0}
    .hero h1 {letter-spacing:-2px}
    .hero-desc {font-size:13px}
    .hero-visual {min-height:300px}
    .visual-card {padding:22px}
    .section {padding:70px 0}
    .section-heading {margin-bottom:32px}
    .services-grid,.infrastructure-grid {grid-template-columns:1fr}
    .service-card {min-height:auto}
    .stats-grid {grid-template-columns:1fr;gap:25px}
    .stat-item:not(:last-child) {
        border-right:0;
        border-bottom:1px solid rgba(255,255,255,.15);
        padding-bottom:22px;
    }
    .contact-grid {grid-template-columns:1fr}
    .launch-section {padding:70px 0}
    .count-box {min-width:70px}
    .count-box strong {font-size:24px}
    .security-layer {padding:14px}
    .layer-number {font-size:15px}
}

@media(prefers-reduced-motion:reduce) {
    *,*::before,*::after {
        scroll-behavior:auto!important;
        animation-duration:.01ms!important;
        transition-duration:.01ms!important;
    }
    .reveal {opacity:1;transform:none}
}

/* ================= HEADER (extra) ================= */
.nav-link {white-space:nowrap}
.brand {min-width:0}

/* ================= FOOTER ================= */
.foxiti-footer {
    background:#080808;
    color:#d1d5db;
    border-top:3px solid var(--red);
    padding:65px 0 0;
}

.foxiti-footer a {color:inherit}

.footer-container {
    width:min(1160px,92%);
    margin:0 auto;
    display:grid;
    grid-template-columns:1.5fr 1fr 1fr 1.3fr;
    gap:40px;
    padding-bottom:45px;
}

.foxiti-footer .footer-column h3 {
    color:#fff;
    font-size:18px;
    font-weight:700;
    margin:5px 0 24px;
    position:relative;
    padding-bottom:12px;
}

.foxiti-footer .footer-column h3::after {
    content:"";
    position:absolute;
    bottom:0;
    left:0;
    width:42px;
    height:2px;
    background:var(--red);
}

.footer-logo-box {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    background:#fff;
    padding:12px 18px;
    border-radius:8px;
    margin-bottom:20px;
    min-height:65px;
}

.footer-logo-box img {
    display:block;
    width:210px;
    max-width:100%;
    height:auto;
    object-fit:contain;
}

.footer-logo-fallback {
    display:none;
    color:#111;
    font-size:23px;
    font-weight:800;
}

.footer-logo-fallback span {color:var(--red)}

.footer-description {
    color:#a1a1aa;
    font-size:14px;
    line-height:1.8;
    margin:0 0 14px;
}

.footer-tagline {
    color:var(--red);
    font-weight:700;
    font-size:14px;
    margin-bottom:20px;
}

.foxiti-footer .footer-column ul {
    list-style:none;
    padding:0;
    margin:0;
}

.foxiti-footer .footer-column ul li {margin-bottom:13px}

.foxiti-footer .footer-column ul li a,
.foxiti-footer .footer-contact a {
    color:#a1a1aa;
    font-size:14px;
    transition:color .25s ease;
}

.foxiti-footer .footer-column ul li a:hover,
.foxiti-footer .footer-contact a:hover {color:var(--red)}

.footer-social {display:flex;gap:10px}

.footer-social a {
    width:36px;
    height:36px;
    border:1px solid #383838;
    border-radius:6px;
    display:flex;
    align-items:center;
    justify-content:center;
    color:#fff;
    font-size:15px;
    font-weight:700;
    transition:.25s;
}

.footer-social a:hover {background:var(--red);border-color:var(--red)}

.contact-item {
    display:flex;
    align-items:flex-start;
    gap:12px;
    margin-bottom:18px;
}

.contact-icon {
    color:var(--red);
    flex:0 0 20px;
    padding-top:3px;
}

.contact-icon .icon-svg {width:18px;height:18px}

.contact-item p {
    color:#a1a1aa;
    font-size:14px;
    line-height:1.7;
    margin:0;
    overflow-wrap:anywhere;
}

.footer-policy {
    width:min(1160px,92%);
    margin:0 auto;
    padding:22px 0;
    border-top:1px solid #292929;
    display:flex;
    justify-content:center;
    align-items:center;
    flex-wrap:wrap;
    gap:13px;
}

.footer-policy a {color:#b8b8b8;font-size:13px;transition:.25s}
.footer-policy a:hover {color:var(--red)}
.footer-policy span {color:#555}

.footer-bottom {
    width:min(1160px,92%);
    margin:0 auto;
    border-top:1px solid #292929;
    padding:20px 0;
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    gap:10px;
}

.footer-bottom p {color:#858585;font-size:12px;margin:0}
.footer-bottom strong {color:#fff}
.footer-powered a {color:var(--red);font-weight:700}

@media (max-width:992px) {
    .footer-container {grid-template-columns:repeat(2,1fr);gap:35px}
}

@media (max-width:576px) {
    .foxiti-footer {padding:45px 0 0}
    .footer-container {grid-template-columns:1fr;gap:30px;padding-bottom:30px}
    .foxiti-footer .footer-column h3 {margin-bottom:20px}
    .footer-policy {flex-direction:column;gap:12px;text-align:center}
    .footer-policy span {display:none}
    .footer-bottom {flex-direction:column;text-align:center;padding:18px 0}
}

@media (max-width:480px) {
    .nav-link-long {display:none}
}

@media (max-width:400px) {
    .navbar {gap:10px}
    .brand {gap:9px}
    .brand img {height:38px;max-width:150px}
}
</style>
</head>

<body>

<div class="top-line"></div>

<header>
    <div class="container navbar">
        <a href="./" class="brand" aria-label="Foxitiguard Technologies Bangladesh - Home">
            <img src="<?php echo htmlspecialchars($company['logo']); ?>" alt="Foxitiguard Logo">
        </a>

        <a class="nav-link" href="prebooking.php">
            <span class="nav-link-long">GRAND OPENING</span> <span>PRE-BOOKING ↗</span>
        </a>
    </div>
</header>

<main>

<section class="hero">
    <div class="container hero-grid">

        <div class="hero-content reveal">
            <div class="eyebrow">NEXT GENERATION TECHNOLOGY</div>

            <h1>WE BUILD YOUR <span>DIGITAL FUTURE.</span></h1>

            <p class="hero-desc">
                <?php echo htmlspecialchars($company['tagline']); ?>
                Empowering businesses with reliable hosting, intelligent
                communication and security-focused technology solutions.
            </p>

            <div class="hero-actions">
                <a href="#services" class="btn btn-primary">EXPLORE OUR SERVICES ↗</a>
                <a href="#contact" class="btn btn-outline">CONTACT US</a>
            </div>
        </div>

        <div class="hero-visual reveal">
            <div class="visual-card">
                <div class="visual-top">
                    <strong>FOXITIGUARD TECHNOLOGY</strong>
                    <small><span class="live-dot"></span>Infrastructure</small>
                </div>

                <div class="server-stack">
                    <div class="server-unit">
                        <div class="icon-box"><?php echo icon('hosting',$icons); ?></div>
                        <div>
                            <strong>Hosting Infrastructure</strong>
                            <small>Performance focused environment</small>
                        </div>
                    </div>

                    <div class="server-unit">
                        <div class="icon-box"><?php echo icon('pbx',$icons); ?></div>
                        <div>
                            <strong>Cloud Communication</strong>
                            <small>Business voice connectivity</small>
                        </div>
                    </div>

                    <div class="server-unit">
                        <div class="icon-box"><?php echo icon('security',$icons); ?></div>
                        <div>
                            <strong>Security Architecture</strong>
                            <small>Multi-layer protection approach</small>
                        </div>
                    </div>
                </div>

                <div class="visual-bottom">ONE PLATFORM. MULTIPLE SOLUTIONS.</div>
            </div>
        </div>

    </div>
</section>

<section class="section services-section" id="services">
    <div class="container">

        <div class="section-heading reveal">
            <div class="eyebrow">WHAT WE BUILD</div>
            <h2>Technology Solutions for <br>Modern Businesses.</h2>
            <p>Everything your business needs to establish, communicate and grow in the digital world.</p>
        </div>

        <div class="services-grid">
            <?php foreach ($services as $service): ?>
            <article class="service-card reveal">
                <div class="icon-box">
                    <?php echo icon($service['icon'],$icons); ?>
                </div>
                <h3><?php echo htmlspecialchars($service['title']); ?></h3>
                <p><?php echo htmlspecialchars($service['desc']); ?></p>
            </article>
            <?php endforeach; ?>
        </div>

    </div>
</section>

<section class="section infrastructure-section" id="infrastructure">
    <div class="container">

        <div class="section-heading reveal">
            <div class="eyebrow">BUILT FOR RELIABILITY</div>
            <h2>Infrastructure That <br>Supports Your Business.</h2>
            <p>Our technology approach focuses on service reliability, connectivity, infrastructure and customer support.</p>
        </div>

        <div class="infrastructure-grid">
            <?php foreach ($infrastructure as $item): ?>
            <article class="infrastructure-card reveal">
                <div class="icon-box">
                    <?php echo icon($item['icon'],$icons); ?>
                </div>
                <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                <p><?php echo htmlspecialchars($item['desc']); ?></p>
            </article>
            <?php endforeach; ?>
        </div>

    </div>
</section>

<section class="stats-band">
    <div class="container stats-grid">
        <div class="stat-item reveal">
            <strong>99.99<span>%</span></strong>
            <small>Uptime Target</small>
        </div>
        <div class="stat-item reveal">
            <strong>24<span>/</span>7</strong>
            <small>Support Availability</small>
        </div>
        <div class="stat-item reveal">
            <strong>Tier <span>III</span></strong>
            <small>Data Center Connectivity</small>
        </div>
    </div>
</section>

<section class="section security-section" id="security">
    <div class="container security-layout">

        <div class="security-intro reveal">
            <div class="eyebrow">SECURITY BY DESIGN</div>
            <h2>Your Business Deserves <span>More Protection.</span></h2>
            <p>
                Security is not an additional feature. It is an essential part
                of the technology architecture we aim to deliver.
            </p>

            <div class="security-note">
                A multi-layer security approach designed to help protect
                infrastructure, applications, communication and business data.
            </div>
        </div>

        <div class="security-stack">
            <?php foreach ($securityLayers as $index => $layer): ?>
            <div class="security-layer reveal">
                <div class="icon-box">
                    <?php echo icon($layer['icon'],$icons); ?>
                </div>
                <div>
                    <h3><?php echo htmlspecialchars($layer['title']); ?></h3>
                    <p><?php echo htmlspecialchars($layer['desc']); ?></p>
                </div>
                <div class="layer-number">
                    0<?php echo $index+1; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>

<section class="launch-section" id="launch">
    <div class="container launch-content reveal">

        <div class="launch-label">SOMETHING POWERFUL IS COMING</div>

        <h2>WE ARE COMING <span>SOON.</span></h2>

        <p>আমরা আসছি আপনার সেবায় খুব দ্রুতই। অপেক্ষায় থাকুন।</p>

        <div class="countdown" id="countdown">
            <div class="count-box">
                <strong id="days">00</strong>
                <small>DAYS</small>
            </div>
            <div class="count-box">
                <strong id="hours">00</strong>
                <small>HOURS</small>
            </div>
            <div class="count-box">
                <strong id="minutes">00</strong>
                <small>MINUTES</small>
            </div>
            <div class="count-box">
                <strong id="seconds">00</strong>
                <small>SECONDS</small>
            </div>
        </div>

        <a href="#contact" class="btn btn-primary">STAY CONNECTED ↗</a>

        <p class="launch-message">Your Total Solution, Our One Platform.</p>

    </div>
</section>

<section class="section contact-section" id="contact">
    <div class="container">

        <div class="section-heading reveal">
            <div class="eyebrow">GET IN TOUCH</div>
            <h2>Let's Connect.</h2>
            <p>Have a question about our services? Get in touch with our team.</p>
        </div>

        <div class="contact-grid">

            <a href="tel:<?php echo $company['phone']; ?>" class="contact-card reveal">
                <div class="icon-box"><?php echo icon('support',$icons); ?></div>
                <div>
                    <strong>Call Us</strong>
                    <p><?php echo htmlspecialchars($company['phone']); ?></p>
                    <p><?php echo htmlspecialchars($company['phone2']); ?></p>
                </div>
            </a>

            <a href="mailto:<?php echo $company['email']; ?>" class="contact-card reveal">
                <div class="icon-box"><?php echo icon('sms',$icons); ?></div>
                <div>
                    <strong>Email Us</strong>
                    <p><?php echo htmlspecialchars($company['email']); ?></p>
                </div>
            </a>

            <div class="contact-card reveal">
                <div class="icon-box"><?php echo icon('domain',$icons); ?></div>
                <div>
                    <strong>Our Office</strong>
                    <p><?php echo htmlspecialchars($company['address']); ?></p>
                </div>
            </div>

        </div>
    </div>
</section>

</main>


<footer class="foxiti-footer">
    <div class="footer-container">

        <!-- Company Information -->
        <div class="footer-column footer-about">

            <div class="footer-logo-box">
                <a href="./">
                    <img
                        src="<?php echo htmlspecialchars($company['logo']); ?>"
                        alt="<?php echo htmlspecialchars($company['name']); ?>"
                        loading="lazy"
                        onerror="this.style.display='none';this.nextElementSibling.style.display='block';"
                    >
                    <span class="footer-logo-fallback">
                        FOXITI<span>GUARD</span>
                    </span>
                </a>
            </div>

            <p class="footer-description">
                Foxitiguard Technologies Bangladesh delivers reliable
                digital infrastructure, hosting, cloud communication
                and cybersecurity solutions for businesses.
            </p>

            <p class="footer-tagline">
                Next gen Digital Security.
            </p>

            <div class="footer-social">
                <a href="https://www.facebook.com/foxitiguard"
                   target="_blank" rel="noopener noreferrer"
                   aria-label="Facebook">f</a>

                <a href="https://www.linkedin.com/company/foxitiguard"
                   target="_blank" rel="noopener noreferrer"
                   aria-label="LinkedIn">in</a>
            </div>
        </div>

        <!-- Services -->
        <div class="footer-column">
            <h3>Our Services</h3>
            <ul>
                <?php foreach ($services as $service): ?>
                <li><a href="#services"><?php echo htmlspecialchars($service['title']); ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <!-- Quick Links -->
        <div class="footer-column">
            <h3>Quick Links</h3>
            <ul>
                <li><a href="./">Home</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#security">Security</a></li>
                <li><a href="#contact">Contact Us</a></li>
                <li><a href="prebooking.php">Pre-Booking</a></li>
                <li><a href="https://portal.foxitiguard.com/clientarea.php">Client Area</a></li>
                <li><a href="https://portal.foxitiguard.com/register.php">Create Account</a></li>
            </ul>
        </div>

        <!-- Contact -->
        <div class="footer-column footer-contact">
            <h3>Contact Information</h3>

            <?php $addr = explode(',', $company['address'], 2); ?>
            <div class="contact-item">
                <span class="contact-icon"><?php echo icon('pin', $icons); ?></span>
                <p>
                    <?php echo htmlspecialchars(trim($addr[0])); ?><?php if (!empty($addr[1])): ?>,<br>
                    <?php echo htmlspecialchars(trim($addr[1])); ?><?php endif; ?>
                </p>
            </div>

            <div class="contact-item">
                <span class="contact-icon"><?php echo icon('pbx', $icons); ?></span>
                <p>
                    <a href="tel:<?php echo htmlspecialchars($company['phone']); ?>"><?php echo htmlspecialchars($company['phone']); ?></a><br>
                    <a href="tel:<?php echo htmlspecialchars($company['phone2']); ?>"><?php echo htmlspecialchars($company['phone2']); ?></a>
                </p>
            </div>

            <div class="contact-item">
                <span class="contact-icon"><?php echo icon('mail', $icons); ?></span>
                <p>
                    <a href="mailto:<?php echo htmlspecialchars($company['email']); ?>"><?php echo htmlspecialchars($company['email']); ?></a>
                </p>
            </div>

            <div class="contact-item">
                <span class="contact-icon"><?php echo icon('domain', $icons); ?></span>
                <p>
                    <a href="https://<?php echo htmlspecialchars($company['website']); ?>"><?php echo htmlspecialchars($company['website']); ?></a>
                </p>
            </div>
        </div>

    </div>

    <!-- Policy Links -->
    <div class="footer-policy">
        <a href="terms.php" lang="bn">শর্তাবলি ও নীতিমালা</a>
        <span>|</span>
        <a href="privacy-policy.php" lang="bn">গোপনীয়তা নীতিমালা</a>
        <span>|</span>
        <a href="refund-policy.php" lang="bn">রিফান্ড ও বাতিলকরণ নীতিমালা</a>
    </div>

    <!-- Copyright -->
    <div class="footer-bottom">
        <p>
            &copy; <?php echo date('Y'); ?>
            <strong><?php echo htmlspecialchars($company['name']); ?></strong>.
            All Rights Reserved.
        </p>
        <p class="footer-powered">
            Powered by <a href="https://<?php echo htmlspecialchars($company['website']); ?>">Foxitiguard</a>
        </p>
    </div>
</footer>


<script>
/* Launch countdown */
const launchDate = new Date(
    <?php echo json_encode($company['launch_date']); ?>
).getTime();

function updateCountdown() {
    const now = Date.now();
    const distance = launchDate - now;

    if (distance <= 0) {
        document.getElementById('countdown').innerHTML =
            '<div class="count-box"><strong>LIVE</strong><small>WE ARE HERE</small></div>';
        return;
    }

    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
    const hours = Math.floor((distance / (1000 * 60 * 60)) % 24);
    const minutes = Math.floor((distance / (1000 * 60)) % 60);
    const seconds = Math.floor((distance / 1000) % 60);

    document.getElementById('days').textContent = String(days).padStart(2,'0');
    document.getElementById('hours').textContent = String(hours).padStart(2,'0');
    document.getElementById('minutes').textContent = String(minutes).padStart(2,'0');
    document.getElementById('seconds').textContent = String(seconds).padStart(2,'0');
}

updateCountdown();
setInterval(updateCountdown, 1000);

/* Scroll reveal animation */
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            observer.unobserve(entry.target);
        }
    });
}, { threshold: 0.12 });

document.querySelectorAll('.reveal').forEach(element => {
    observer.observe(element);
});
</script>

</body>
</html>
