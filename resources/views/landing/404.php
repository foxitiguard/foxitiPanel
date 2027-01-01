<?php
http_response_code(404);
$pageTitle = 'Page not found'; $noindex = true;
?>
<section class="nf"><div class="container">
    <strong>404</strong>
    <h1>This page does not exist.</h1>
    <p>The link may be old or mistyped. Try one of these instead.</p>
    <div class="hero-actions" style="justify-content:center">
        <a class="btn btn-primary" href="/">Go to Home <?= icon('arrow') ?></a>
        <a class="btn btn-outline" href="/services">Our Services</a>
        <a class="btn btn-outline" href="/contact">Contact Us</a>
    </div>
</div></section>
<?php
// Footer handled by layout
?>
