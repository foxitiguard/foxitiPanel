<?php
require __DIR__ . '/includes/config.php';
http_response_code(404);
$pageTitle = 'Page not found'; $noindex = true;
require __DIR__ . '/includes/header.php';
?>
<section class="nf"><div class="container">
    <strong>404</strong>
    <h1>This page does not exist.</h1>
    <p>The link may be old or mistyped. Try one of these instead.</p>
    <div class="hero-actions" style="justify-content:center">
        <a class="btn btn-primary" href="./">Go to Home <?= icon('arrow') ?></a>
        <a class="btn btn-outline" href="services.php">Our Services</a>
        <a class="btn btn-outline" href="contact.php">Contact Us</a>
    </div>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
