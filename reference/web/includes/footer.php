</main>

<!-- Newsletter Section -->
<?php
if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
$nl = $_GET['nl'] ?? '';
$nlMsg = ['ok'=>'Thank you! You are subscribed to our newsletter.','exists'=>'This email is already subscribed.','invalid'=>'Please enter a valid email address.','wait'=>'Please wait a minute before trying again.','error'=>'Sorry, we could not save your subscription. Please try again.'];
?>
<section class="newsletter-section" id="newsletter">
    <div class="container newsletter-inner">
        <div class="newsletter-text">
            <h3>Stay updated</h3>
            <p>Get product updates, security tips and occasional offers from Foxitiguard. No spam — unsubscribe anytime.</p>
        </div>
        <form class="newsletter-form" id="newsletterForm" method="post" action="/subscribe" novalidate>
            <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
            <input type="hidden" name="return" value="<?= e($current ?? '/') ?>">
            <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
            <div class="newsletter-input-wrap">
                <input type="email" name="email" id="newsletterEmail" placeholder="Your email address" required autocomplete="email" aria-label="Email for newsletter">
                <button type="submit" class="btn btn-primary">Subscribe</button>
            </div>
            <?php if (isset($nlMsg[$nl])): ?>
                <p class="newsletter-status <?= $nl === 'ok' || $nl === 'exists' ? 'ok' : 'err' ?>" role="status"><?= e($nlMsg[$nl]) ?></p>
            <?php endif; ?>
            <p class="newsletter-note">By subscribing you agree to our <a href="/privacy-policy">Privacy Policy</a>.</p>
        </form>
    </div>
</section>

<footer class="foxiti-footer">
    <div class="footer-container">

        <div class="footer-column footer-about">
            <div class="footer-logo-box">
                <a href="/">
                    <img src="<?= e($company['logo']) ?>" alt="<?= e($company['name']) ?>" loading="lazy"
                         onerror="this.style.display='none';this.nextElementSibling.style.display='block';">
                    <span class="footer-logo-fallback">FOXITI<span>GUARD</span></span>
                </a>
            </div>
            <p class="footer-description">
                Online technology services for web hosting, domain registration, cloud communication and web security.
            </p>
            <p class="footer-tagline"><?= e($company['tagline']) ?></p>
            <div class="footer-social">
                <a href="<?= e($company['facebook']) ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook">f</a>
                <a href="<?= e($company['linkedin']) ?>" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">in</a>
            </div>
        </div>

        <div class="footer-column">
            <h3>Our Services</h3>
            <ul>
                <?php foreach ($services as $s): if (empty($s['core'])) continue; ?>
                <li><a href="<?= e($s['url']) ?>"><?= e($s['title']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="footer-column">
            <h3>Company</h3>
            <ul>
                <li><a href="/">Home</a></li>
                <li><a href="/about">About Us</a></li>
                <li><a href="/services">Services</a></li>
                <li><a href="/infrastructure">Infrastructure</a></li>
                <li><a href="/support">FAQ &amp; Support</a></li>
                <li><a href="/kb/">Knowledge Base</a></li>
                <li><a href="/contact">Contact Us</a></li>
                <li><a href="<?= e($portal) ?>/clientarea.php">Client Login</a></li>
                <li><a href="<?= e($portal) ?>/register.php">Create Account</a></li>
            </ul>
        </div>

        <div class="footer-column footer-contact">
            <h3>Contact Information</h3>
            <?php $addr = explode(',', $company['address'], 2); ?>
            <div class="contact-item">
                <span class="contact-icon"><?= icon('pin') ?></span>
                <p><?= e(trim($addr[0])) ?>,<br><?= e(trim($addr[1] ?? '')) ?></p>
            </div>
            <div class="contact-item">
                <span class="contact-icon"><?= icon('pbx') ?></span>
                <p><a href="tel:<?= e($company['phone']) ?>"><?= e($company['phone']) ?></a><br>
                   <a href="tel:<?= e($company['phone2']) ?>"><?= e($company['phone2']) ?></a></p>
            </div>
            <div class="contact-item">
                <span class="contact-icon"><?= icon('mail') ?></span>
                <p><a href="mailto:<?= e($company['email']) ?>"><?= e($company['email']) ?></a><br>
                   <a href="mailto:<?= e($company['email_sales']) ?>"><?= e($company['email_sales']) ?></a><br>
                   <a href="mailto:<?= e($company['email_billing']) ?>"><?= e($company['email_billing']) ?></a></p>
            </div>
            <div class="contact-item">
                <span class="contact-icon"><?= icon('clock') ?></span>
                <p><?= e($company['hours']) ?> · <a href="mailto:<?= e($company['email_noc']) ?>"><?= e($company['email_noc']) ?></a></p>
            </div>
            <div class="contact-item">
                <span class="contact-icon"><?= icon('domain') ?></span>
                <p><a href="<?= e($company['url']) ?>"><?= e($company['website']) ?></a></p>
            </div>
        </div>
    </div>

    <nav class="footer-policy" aria-label="Legal">
        <?php $i = 0; foreach ($legalPages as $file => $label): if ($i++) echo '<span>|</span>'; ?>
        <a href="/<?= e($file) ?>" lang="bn"><?= e($label) ?></a>
        <?php endforeach; ?>
    </nav>

    <div class="footer-pay" aria-label="Accepted payment methods">
        <span class="footer-pay-label">We accept</span>
        <ul class="pay-list">
            <?php
            /* Simple vector badges. To use the official logo files instead, put them in
               assets/img/payments/ (bkash.svg, nagad.svg, bangla-qr.svg, visa.svg,
               mastercard.svg, binance.svg) and they replace these badges automatically. */
            $payLogos = [
                'bkash' => ['bKash', '<rect width="88" height="48" rx="8" fill="#E2136E"/><path d="M14 31 24 14l8 9-6 2 8 6z" fill="#fff" opacity=".9"/><text x="52" y="30" text-anchor="middle" font-family="Arial,sans-serif" font-size="16" font-weight="800" fill="#fff">bKash</text>'],
                'nagad' => ['Nagad', '<rect width="88" height="48" rx="8" fill="#fff"/><circle cx="20" cy="24" r="9" fill="#F6921E"/><circle cx="20" cy="24" r="4" fill="#ED1C24"/><text x="56" y="30" text-anchor="middle" font-family="Arial,sans-serif" font-size="16" font-weight="800" fill="#ED1C24">Nagad</text>'],
                'bangla-qr' => ['Bangla QR', '<rect width="88" height="48" rx="8" fill="#fff"/><rect x="10" y="12" width="24" height="24" rx="3" fill="none" stroke="#006A4E" stroke-width="3"/><rect x="16" y="18" width="5" height="5" fill="#006A4E"/><rect x="24" y="26" width="5" height="5" fill="#F42A41"/><text x="61" y="22" text-anchor="middle" font-family="Arial,sans-serif" font-size="12" font-weight="800" fill="#006A4E">Bangla</text><text x="61" y="36" text-anchor="middle" font-family="Arial,sans-serif" font-size="14" font-weight="800" fill="#F42A41">QR</text>'],
                'visa' => ['Visa', '<rect width="88" height="48" rx="8" fill="#fff"/><text x="44" y="33" text-anchor="middle" font-family="Arial,sans-serif" font-size="24" font-weight="900" font-style="italic" fill="#1A1F71">VISA</text>'],
                'mastercard' => ['Mastercard', '<rect width="88" height="48" rx="8" fill="#fff"/><circle cx="35" cy="24" r="14" fill="#EB001B"/><circle cx="53" cy="24" r="14" fill="#F79E1B"/><path d="M44 12.7a14 14 0 0 1 0 22.6 14 14 0 0 1 0-22.6z" fill="#FF5F00"/>'],
                'binance' => ['Binance', '<rect width="88" height="48" rx="8" fill="#1E2329"/><g fill="#F0B90B"><path d="m18 24 4-4 4 4-4 4z"/><path d="m22 16 4-4 4 4-4 4zM22 32l4 4 4-4-4-4zM30 24l4-4 4 4-4 4z" transform="translate(-6 0) scale(.9) translate(2.5 2.5)"/></g><text x="60" y="28" text-anchor="middle" font-family="Arial,sans-serif" font-size="10.5" font-weight="800" fill="#F0B90B">BINANCE</text>'],
            ];
            foreach ($payLogos as $key => [$label, $svg]):
                $imgRel = 'assets/img/payments/' . $key . '.svg';
                $img = is_file(__DIR__ . '/../' . $imgRel) ? $imgRel : (is_file(__DIR__ . '/../assets/img/payments/' . $key . '.png') ? 'assets/img/payments/' . $key . '.png' : null);
            ?>
            <li title="<?= e($label) ?>">
                <?php if ($img): ?>
                    <img src="<?= e($img) ?>" alt="<?= e($label) ?>" height="40" loading="lazy">
                <?php else: ?>
                    <svg viewBox="0 0 88 48" role="img" aria-label="<?= e($label) ?>"><?= $svg ?></svg>
                <?php endif; ?>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <div class="footer-bottom">
        <p>&copy; <?= date('Y') ?> <strong><?= e($company['name']) ?></strong>. All Rights Reserved.</p>
    </div>
</footer>

<!-- Foxitiguard Chat Wizard -->
<div class="fg-chat-root" id="fgChatRoot">
  <button type="button" class="fg-chat-fab" id="fgChatFab" aria-label="Open help chat" aria-expanded="false">
    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 11.5a8.5 8.5 0 0 1-9 8.5 9.5 9.5 0 0 1-4-.9L3 21l1.9-4.5A8.5 8.5 0 1 1 21 11.5Z"/><path d="M8 12h.01M12 12h.01M16 12h.01"/></svg>
    <span class="fg-chat-fab-label">Help</span>
  </button>
  <div class="fg-chat-panel" id="fgChatPanel" hidden role="dialog" aria-label="Foxitiguard Help">
    <div class="fg-chat-head">
      <div>
        <strong>Foxitiguard Help</strong>
        <span>Customer Support</span>
      </div>
      <button type="button" class="fg-chat-close" id="fgChatClose" aria-label="Close">×</button>
    </div>
    <div class="fg-chat-body" id="fgChatBody"></div>
    <div class="fg-chat-quick" id="fgChatQuick"></div>
    <form class="fg-chat-form" id="fgChatForm" autocomplete="off">
      <input type="text" id="fgChatInput" placeholder="Ask in English or বাংলা…" maxlength="500" aria-label="Your question">
      <button type="submit" aria-label="Send">➤</button>
    </form>
  </div>
</div>

<script>window.FOXITI_PORTAL = <?= json_encode($portal ?? ($company['portal'] ?? 'https://portal.foxitiguard.com')) ?>;</script>
<script src="/assets/js/main.js?v=<?= @filemtime(__DIR__ . '/../assets/js/main.js') ?: 1 ?>" defer></script>
<script src="/assets/js/chat-wizard.js?v=<?= @filemtime(__DIR__ . '/../assets/js/chat-wizard.js') ?: 1 ?>" defer></script>
</body>
</html>
