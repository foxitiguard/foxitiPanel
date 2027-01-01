<?php
/* Shared layout for legal pages. Supports bilingual (BN / EN) toggle.
   Set $pageTitle, $pageDescription, $pageContent (or $pageContentBn + $pageContentEn) first. */
require_once __DIR__ . '/config.php';
$htmlLang   = 'bn';
$pageDesc   = $pageDescription ?? '';
$legalPub = '০৩ ডিসেম্বর ২০২৬';        $legalPubEn = '03 December 2026';
$legalUpd = '০৩ ডিসেম্বর ২০২৬';        $legalUpdEn = '03 December 2026';
$currentLegal = basename($_SERVER['SCRIPT_NAME'] ?? '');

// Support both old single $pageContent and new dual content
$contentBn = $pageContentBn ?? $pageContent ?? '';
$contentEn = $pageContentEn ?? '';

require __DIR__ . '/header.php';

page_hero('Legal', e($pageTitle), $pageDesc);
?>
<section class="section tight">
    <div class="container legal-layout">
        <aside class="legal-side" aria-label="Policy menu">
            <h2>নীতিমালা / Policies</h2>
            <?php foreach ($legalPages as $file => $label): ?>
                <a href="<?= e($file) ?>"<?= $file === $currentLegal ? ' class="active" aria-current="page"' : '' ?>><?= e($label) ?></a>
            <?php endforeach; ?>
        </aside>

        <article class="legal-body">
            <div class="notice legal-operator-notice"><strong>Business identity:</strong> Foxitiguard Technologies Bangladesh is a sole proprietorship and the principal registered entity and merchant identity.</div>
            <div class="legal-meta">
                <span class="badge">প্রাতিষ্ঠানিক নীতিমালা</span>
                <span class="meta-bn">প্রকাশ: <?= $legalPub ?> &nbsp;•&nbsp; সর্বশেষ আপডেট: <?= $legalUpd ?></span>
                <span class="meta-en" hidden>Published: <?= $legalPubEn ?> &nbsp;•&nbsp; Last updated: <?= $legalUpdEn ?></span>
            </div>

            <?php if ($contentEn !== ''): ?>
            <div class="lang-toggle" role="group" aria-label="Language">
                <button type="button" class="active" data-lang="bn" onclick="switchLegalLang('bn')">বাংলা</button>
                <button type="button" data-lang="en" onclick="switchLegalLang('en')">English</button>
            </div>
            <?php endif; ?>

            <div class="legal-langs" id="legalLangs">
            <div id="legal-bn" class="lang-content" lang="bn">
                <?= $contentBn ?>
            </div>

            <?php if ($contentEn !== ''): ?>
            <div id="legal-en" class="lang-content" lang="en" hidden>
                <?= $contentEn ?>
            </div>
            <?php endif; ?>
            </div>

            <div class="notice">
                <strong>যোগাযোগ / Contact:</strong>
                নীতিমালা সংক্রান্ত প্রশ্ন বা অভিযোগের জন্য:
                <a href="mailto:<?= e($company['email']) ?>"><?= e($company['email']) ?></a>
                অথবা <a href="tel:<?= e($company['phone']) ?>"><?= e($company['phone']) ?></a>
            </div>
        </article>
    </div>
</section>

<script>
function switchLegalLang(lang) {
    const bn = document.getElementById('legal-bn');
    const en = document.getElementById('legal-en');
    const wrap = document.getElementById('legalLangs');
    if (!bn || !en || !wrap) return;
    document.querySelectorAll('.meta-bn').forEach(function (m) { m.hidden = (lang === 'en'); });
    document.querySelectorAll('.meta-en').forEach(function (m) { m.hidden = (lang !== 'en'); });
    bn.hidden = (lang === 'en');
    en.hidden = (lang === 'bn');
    document.querySelectorAll('.lang-toggle button').forEach(function (btn) {
        btn.classList.toggle('active', btn.getAttribute('data-lang') === lang);
    });
    try { localStorage.setItem('legalLang', lang); } catch (e) {}
}
(function () {
    var q = new URLSearchParams(location.search).get('lang');
    var saved = null; try { saved = localStorage.getItem('legalLang'); } catch (e) {}
    var lang = (q === 'en' || q === 'bn') ? q : saved;
    if (lang === 'en') switchLegalLang(lang);
})();
</script>
<?php require __DIR__ . '/footer.php'; ?>
