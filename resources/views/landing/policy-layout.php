<?php
if (!isset($pageTitle)) {
    $pageTitle = 'নীতিমালা';
}
if (!isset($pageDescription)) {
    $pageDescription = 'Foxitiguard Technologies Bangladesh-এর নীতিমালা';
}
if (!isset($pageContent)) {
    $pageContent = '';
}
$navCurrent = basename($_SERVER['SCRIPT_NAME'] ?? '');
?>
<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="#ffffff">
<meta name="description" content="<?= htmlspecialchars($pageDescription) ?>">
<title><?= htmlspecialchars($pageTitle) ?> | Foxitiguard Technologies Bangladesh</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
:root {
    --red:#e32636;
    --red-dark:#bd1727;
    --dark:#171717;
    --gray:#666;
    --border:#e8e8e8;
    --light:#fff5f5;
}
*{box-sizing:border-box}
body{
    margin:0;
    font-family:'Hind Siliguri',sans-serif;
    color:#222;
    line-height:1.85;
    background:#fff;
}
a{text-decoration:none;color:var(--red)}
.top-line{
    height:4px;
    background:linear-gradient(90deg,var(--red),#111);
}
.header{
    border-bottom:1px solid var(--border);
    background:rgba(255,255,255,.96);
    position:sticky;
    top:0;
    z-index:100;
    backdrop-filter:blur(14px);
}
.header-inner{
    max-width:1150px;
    margin:auto;
    padding:15px 20px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:20px;
}
.brand{
    display:flex;
    align-items:center;
    gap:12px;
    color:#111;
    font-size:20px;
    font-weight:700;
}
.brand img{height:54px;width:auto;max-width:240px;object-fit:contain}
.brand small{
    display:block;
    color:#777;
    font-size:11px;
    font-weight:400;
}
nav{display:flex;gap:18px;flex-wrap:wrap}
nav a{color:#333;font-size:14px}
nav a:hover,nav a.active{color:var(--red)}
nav a.active{font-weight:600}
.hero{
    background:linear-gradient(120deg,#151515,#292929);
    color:#fff;
    padding:55px 20px;
}
.hero-inner{max-width:1050px;margin:auto}
.hero .label{color:#ff777b;font-weight:700}
.hero h1{font-size:36px;margin:8px 0}
.hero p{color:#ddd;margin:0}
.container{
    max-width:1000px;
    margin:35px auto;
    padding:0 20px 50px;
}
.meta{
    color:#777;
    font-size:13px;
    margin-bottom:25px;
}
.badge{
    background:#fff0f0;
    color:#b20f17;
    padding:5px 12px;
    border-radius:30px;
    font-weight:600;
}
.notice{
    background:#fff5f5;
    border-left:4px solid var(--red);
    padding:15px 18px;
    border-radius:7px;
    margin:20px 0;
}
h2{
    font-size:22px;
    margin-top:30px;
    padding-bottom:8px;
    border-bottom:1px solid var(--border);
}
h3{font-size:18px}
p{margin:8px 0 14px}
li{padding:3px 0}
ul,ol{padding-left:25px}
table{width:100%;border-collapse:collapse;margin:15px 0}
th,td{
    border:1px solid var(--border);
    padding:12px;
    text-align:left;
}
th{background:#f5f5f5}
.table-wrap{overflow-x:auto}
.footer{
    background:#111;
    color:#ddd;
    padding:30px 20px;
}
.footer-inner{
    max-width:1110px;
    margin:auto;
    display:flex;
    justify-content:space-between;
    gap:25px;
    flex-wrap:wrap;
}
.footer strong{color:#fff}
.footer p{font-size:13px;margin:4px 0}
.footer-links{display:flex;gap:15px;flex-wrap:wrap}
.footer-links a{color:#fff;font-size:13px}
.footer-links a:hover,.footer p a:hover{color:#ff5967}
.footer p a{color:#ddd}
@media(max-width:700px){
    .brand img{height:44px;max-width:190px}
    .header-inner{align-items:flex-start;flex-direction:column}
    nav{gap:12px}
    .hero h1{font-size:28px}
    .hero{padding:40px 20px}
}
</style>
</head>

<body>

<div class="top-line"></div>

<header class="header">
    <div class="header-inner">
        <a href="index.php" class="brand" aria-label="Foxitiguard Technologies Bangladesh - হোম">
            <img src="https://portal.foxitiguard.com/assets/img/logo.png" alt="Foxitiguard Logo">
        </a>

        <nav aria-label="প্রধান মেনু">
            <a href="index.php">হোম</a>
            <a href="prebooking.php">প্রি-বুকিং</a>
            <a href="terms.php"<?= $navCurrent === 'terms.php' ? ' class="active" aria-current="page"' : '' ?>>শর্তাবলি</a>
            <a href="privacy-policy.php"<?= $navCurrent === 'privacy-policy.php' ? ' class="active" aria-current="page"' : '' ?>>গোপনীয়তা</a>
            <a href="refund-policy.php"<?= $navCurrent === 'refund-policy.php' ? ' class="active" aria-current="page"' : '' ?>>রিফান্ড নীতি</a>
            <a href="https://portal.foxitiguard.com">ক্লায়েন্ট পোর্টাল</a>
        </nav>
    </div>
</header>

<section class="hero">
    <div class="hero-inner">
        <div class="label">FOXITIGUARD TECHNOLOGIES BANGLADESH</div>
        <h1><?= htmlspecialchars($pageTitle) ?></h1>
        <p><?= htmlspecialchars($pageDescription) ?></p>
    </div>
</section>

<main class="container">

    <div class="meta">
        <span class="badge">প্রাতিষ্ঠানিক নীতিমালা</span>
        &nbsp; প্রকাশ: ১০ ফেব্রুয়ারী ২০২৬
        &nbsp; | &nbsp; সর্বশেষ আপডেট: ২৫ সেপ্টেম্বর ২০২৬
    </div>

    <?= $pageContent ?>

    <div class="notice">
        <strong>যোগাযোগ:</strong>
        নীতিমালা সংক্রান্ত প্রশ্ন বা অভিযোগের জন্য যোগাযোগ করুন:
        <a href="mailto:support@foxitiguard.com">support@foxitiguard.com</a>
        অথবা <a href="tel:01577023555">01577023555</a> নম্বরে।
    </div>

</main>

<footer class="footer">
    <div class="footer-inner">
        <div>
            <strong>Foxitiguard Technologies Bangladesh</strong>
            <p>আপনার প্রযুক্তিগত সমাধান, আমাদের এক প্ল্যাটফর্ম।</p>
            <p>৩৪৮, হাটখোলা রোড, যশোর-৭৪০০, বাংলাদেশ</p>
        </div>

        <div class="footer-links">
            <a href="terms.php">শর্তাবলি</a>
            <a href="privacy-policy.php">গোপনীয়তা নীতি</a>
            <a href="refund-policy.php">রিফান্ড নীতি</a>
            <a href="prebooking.php">প্রি-বুকিং</a>
            <a href="https://www.foxitiguard.com">ওয়েবসাইট</a>
        </div>

        <div>
            <p>ফোন: <a href="tel:01577023555">01577023555</a></p>
            <p>ফোন: <a href="tel:+8809647016365">+8809647016365</a></p>
            <p>ইমেইল: <a href="mailto:support@foxitiguard.com">support@foxitiguard.com</a></p>
            <p>© 2026 Foxitiguard Technologies Bangladesh</p>
        </div>
    </div>
</footer>

</body>
</html>
