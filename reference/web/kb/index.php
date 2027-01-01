<?php
/**
 * Knowledge Base — full site chrome, service cards, accordion answers, search.
 */
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/search.php';

$lang = (isset($_GET['lang']) && $_GET['lang'] === 'en') ? 'en' : 'bn';
$htmlLang = $lang;
$pageTitle = $lang === 'bn' ? 'নলেজ বেস' : 'Knowledge Base';
$pageDesc  = $lang === 'bn'
    ? 'Foxitiguard সেবা সম্পর্কিত প্রশ্নোত্তর — হোস্টিং, PBX, বিলিং ও আরও।'
    : 'Answers about Foxitiguard services — hosting, PBX, billing and more.';

$categories = kb_load_categories();
$allArticles = kb_list_articles();

$byCat = [];
foreach ($allArticles as $a) {
    $cid = $a['category_id'] ?? 'other';
    $byCat[$cid][] = $a;
}

require_once __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/header.php';

page_hero(
    $lang === 'bn' ? 'সহায়িকা' : 'Help Center',
    $lang === 'bn' ? 'প্রশ্ন করুন, <span>উত্তর পান।</span>' : 'Ask a question, <span>get answers.</span>',
    $lang === 'bn'
        ? 'সার্ভিস বেছে নিন বা কীওয়ার্ড দিয়ে খুঁজুন। প্রতিটি প্রশ্নে ক্লিক করলে উত্তর খুলবে।'
        : 'Pick a service or search by keyword. Click any question to expand the answer.'
);
?>

<section class="section kb-section">
    <div class="container">

        <div class="kb-lang-bar">
            <a href="?lang=bn" class="<?= $lang==='bn'?'active':'' ?>">বাংলা</a>
            <a href="?lang=en" class="<?= $lang==='en'?'active':'' ?>">English</a>
        </div>

        <div class="kb-search-wrap reveal">
            <label class="sr-only" for="kbSearch"><?= $lang === 'bn' ? 'সার্চ' : 'Search' ?></label>
            <div class="kb-search-box">
                <span class="kb-search-icon" aria-hidden="true">⌕</span>
                <input type="search" id="kbSearch" placeholder="<?= $lang === 'bn' ? 'কীওয়ার্ড লিখুন… যেমন: পাসওয়ার্ড, হোস্টিং, PBX' : 'Type a keyword… e.g. password, hosting, PBX' ?>" autocomplete="off">
                <button type="button" id="kbSearchClear" class="kb-search-clear" hidden aria-label="Clear">×</button>
            </div>
            <p class="kb-search-meta" id="kbSearchMeta" hidden></p>
        </div>

        <div class="kb-cat-grid reveal" id="kbCatGrid">
            <?php foreach ($categories as $c):
                $count = count($byCat[$c['id']] ?? []);
            ?>
            <button type="button" class="kb-cat-card" data-cat="<?= e($c['id']) ?>">
                <div class="kb-cat-icon"><?= function_exists('icon') ? icon($c['icon'] ?? 'support') : '•' ?></div>
                <h3><?= e($c['name_' . $lang] ?? $c['name_en']) ?></h3>
                <p><?= e($c['desc_' . $lang] ?? $c['desc_en']) ?></p>
                <span class="kb-cat-count"><?= $count ?> <?= $lang === 'bn' ? 'টি প্রশ্ন' : 'articles' ?></span>
            </button>
            <?php endforeach; ?>
        </div>

        <div class="kb-category-back-wrap">
            <button type="button" class="kb-category-back" id="kbCategoryBack" hidden>← <?= $lang === 'bn' ? 'সব ক্যাটাগরি দেখুন' : 'All categories' ?></button>
        </div>

        <div class="kb-accordion is-hidden" id="kbAccordion">
            <?php foreach ($allArticles as $a):
                $cid = $a['category_id'] ?? '';
                $title = $a['title_' . $lang] ?? $a['title_en'] ?? '';
                $summary = $a['summary_' . $lang] ?? $a['summary_en'] ?? '';
                $content = $a['content_' . $lang] ?? $a['content_en'] ?? '';
                $tips = $a['troubleshooting'][$lang] ?? $a['troubleshooting']['en'] ?? [];
                $kws = array_merge($a['keywords_' . $lang] ?? [], $a['keywords_en'] ?? [], $a['keywords_bn'] ?? []);
                $bodyHtml = htmlspecialchars($content, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
                $bodyHtml = preg_replace('/^## (.+)$/m', '<h4>$1</h4>', $bodyHtml);
                $bodyHtml = nl2br($bodyHtml);
                $searchBlob = function_exists('mb_strtolower')
                    ? mb_strtolower($title . ' ' . $summary . ' ' . implode(' ', $kws) . ' ' . $content, 'UTF-8')
                    : strtolower($title . ' ' . $summary . ' ' . implode(' ', $kws) . ' ' . $content);
                $catLabel = '';
                foreach ($categories as $c) {
                    if ($c['id'] === $cid) { $catLabel = $c['name_' . $lang] ?? $c['name_en']; break; }
                }
            ?>
            <details class="kb-item" data-cat="<?= e($cid) ?>" data-search="<?= e($searchBlob) ?>" id="<?= e($a['id']) ?>">
                <summary>
                    <span class="kb-item-q"><?= e($title) ?></span>
                    <span class="kb-item-cat"><?= e($catLabel) ?></span>
                </summary>
                <div class="kb-item-body">
                    <?php if ($summary): ?><p class="kb-item-summary"><?= e($summary) ?></p><?php endif; ?>
                    <div class="kb-item-content"><?= $bodyHtml ?></div>
                    <?php if ($tips): ?>
                    <div class="kb-item-tips">
                        <strong><?= $lang === 'bn' ? 'সমস্যা সমাধান' : 'Troubleshooting' ?></strong>
                        <ul><?php foreach ($tips as $tip): ?><li><?= e($tip) ?></li><?php endforeach; ?></ul>
                    </div>
                    <?php endif; ?>
                </div>
            </details>
            <?php endforeach; ?>
            <p class="kb-empty" id="kbEmpty" hidden><?= $lang === 'bn' ? 'কোনো মিল পাওয়া যায়নি। অন্য কীওয়ার্ড চেষ্টা করুন।' : 'No matches. Try another keyword.' ?></p>
        </div>

        <div class="kb-help-note reveal">
            <p><?= $lang === 'bn'
                ? 'উত্তর না পেলে <a href="/contact.php">যোগাযোগ</a> করুন বা <a href="' . e($portal ?? 'https://portal.foxitiguard.com') . '/submitticket.php" target="_blank" rel="noopener">সাপোর্ট টিকিট</a> খুলুন।'
                : 'Still need help? <a href="/contact.php">Contact us</a> or open a <a href="' . e($portal ?? 'https://portal.foxitiguard.com') . '/submitticket.php" target="_blank" rel="noopener">support ticket</a>.'
            ?></p>
        </div>
    </div>
</section>

<style>
.kb-section{padding-top:12px}
.kb-lang-bar{display:flex;justify-content:flex-end;gap:6px;margin-bottom:16px}
.kb-lang-bar a{padding:6px 12px;border-radius:6px;border:1px solid var(--border);font-size:13px;font-weight:700;color:var(--gray);text-decoration:none}
.kb-lang-bar a.active{background:var(--red);color:#fff;border-color:var(--red)}
.kb-search-wrap{max-width:640px;margin:0 auto 28px}
.kb-search-box{display:flex;align-items:center;gap:10px;background:#fff;border:1.5px solid #e4e4e8;border-radius:14px;padding:4px 14px;box-shadow:0 8px 24px rgba(17,17,17,.05);transition:border-color .2s,box-shadow .2s}
.kb-search-box:focus-within{border-color:var(--red);box-shadow:0 0 0 4px rgba(227,38,54,.1)}
.kb-search-icon{color:var(--gray);font-size:18px}
.kb-search-box input{flex:1;border:none;outline:none;padding:14px 4px;font:500 15px Inter,'Hind Siliguri',sans-serif;background:transparent}
.kb-search-clear{border:none;background:#eee;width:28px;height:28px;border-radius:50%;cursor:pointer;font-size:16px;color:#555}
.kb-search-meta{text-align:center;font-size:13px;color:var(--gray);margin-top:10px}
.kb-category-back-wrap{max-width:820px;margin:0 auto 14px}
.kb-category-back{border:1px solid var(--border);background:#fff;color:var(--red);padding:9px 14px;border-radius:10px;font-size:13px;font-weight:800;cursor:pointer}
.kb-category-back:hover{border-color:var(--red);background:#fff8f8}
.kb-accordion.is-hidden{display:none}
.kb-cat-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:14px;margin-bottom:32px}
.kb-cat-grid.is-hidden{display:none}
.kb-cat-card{text-align:left;background:#fff;border:1px solid var(--border);border-radius:16px;padding:20px 18px;cursor:pointer;transition:.25s;font:inherit;color:inherit}
.kb-cat-card:hover{border-color:#f0a8af;transform:translateY(-3px);box-shadow:0 14px 32px rgba(17,17,17,.07)}
.kb-cat-card .kb-cat-icon{width:44px;height:44px;border-radius:12px;background:#fff0f1;display:grid;place-items:center;margin-bottom:12px;color:var(--red)}
.kb-cat-card .kb-cat-icon .icon-svg{width:22px;height:22px}
.kb-cat-card h3{font-size:15px;font-weight:800;margin-bottom:6px}
.kb-cat-card p{font-size:12.5px;color:var(--gray);line-height:1.5;margin-bottom:12px;min-height:38px}
.kb-cat-count{display:inline-block;font-size:11px;font-weight:700;color:var(--red);background:#fff0f1;padding:4px 10px;border-radius:20px}
.kb-accordion{max-width:820px;margin:0 auto;display:flex;flex-direction:column;gap:10px}
.kb-item{background:#fff;border:1px solid var(--border);border-radius:14px;overflow:hidden;transition:border-color .2s,box-shadow .2s}
.kb-item[open]{border-color:#f0c0c5;box-shadow:0 8px 24px rgba(227,38,54,.06)}
.kb-item[hidden]{display:none!important}
.kb-item summary{list-style:none;cursor:pointer;padding:16px 18px;display:flex;flex-wrap:wrap;align-items:center;gap:8px 14px;font-weight:700;font-size:14.5px;line-height:1.4}
.kb-item summary::-webkit-details-marker{display:none}
.kb-item summary::after{content:'+';margin-left:auto;font-size:20px;font-weight:400;color:var(--red);width:28px;text-align:center}
.kb-item[open] summary::after{content:'−'}
.kb-item-q{flex:1;min-width:200px}
.kb-item-cat{font-size:11px;font-weight:700;color:var(--gray);background:#f4f4f6;padding:3px 10px;border-radius:20px}
.kb-item-body{padding:0 18px 18px;border-top:1px solid #f0f0f2}
.kb-item-summary{color:var(--gray);font-size:14px;margin:14px 0 12px}
.kb-item-content{font-size:14.5px;line-height:1.75;color:#333}
.kb-item-content h4{font-size:15px;margin:16px 0 6px;color:var(--black)}
.kb-item-tips{margin-top:16px;background:#f7f7f8;border-radius:10px;padding:14px 16px;border-left:3px solid var(--red)}
.kb-item-tips strong{display:block;font-size:13px;margin-bottom:8px}
.kb-item-tips li{font-size:13.5px;margin:4px 0 4px 16px;color:#444}
.kb-empty{text-align:center;padding:28px;color:var(--gray);border:1px dashed var(--border);border-radius:12px}
.kb-help-note{text-align:center;margin-top:36px;font-size:14px;color:var(--gray)}
.kb-help-note a{color:var(--red);font-weight:700}
.sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);border:0}
@media(max-width:600px){.kb-cat-grid{grid-template-columns:1fr}}
</style>

<script>
(function () {
  var search = document.getElementById('kbSearch');
  var clearBtn = document.getElementById('kbSearchClear');
  var meta = document.getElementById('kbSearchMeta');
  var empty = document.getElementById('kbEmpty');
  var catGrid = document.getElementById('kbCatGrid');
  var accordion = document.getElementById('kbAccordion');
  var backBtn = document.getElementById('kbCategoryBack');
  var items = Array.prototype.slice.call(document.querySelectorAll('.kb-item'));
  var cards = Array.prototype.slice.call(document.querySelectorAll('.kb-cat-card'));
  var activeCat = 'all';

  function apply() {
    var term = (search.value || '').trim().toLowerCase();
    var hasTerm = !!term;
    clearBtn.hidden = !hasTerm;
    var shown = 0;

    items.forEach(function (it) {
      var okCat = activeCat === 'all' || it.getAttribute('data-cat') === activeCat;
      var blob = it.getAttribute('data-search') || '';
      var okTerm = !hasTerm || blob.indexOf(term) !== -1;
      var show = okCat && okTerm && (hasTerm || activeCat !== 'all');
      it.hidden = !show;
      if (show) shown++;
    });

    var showArticles = hasTerm || activeCat !== 'all';
    catGrid.classList.toggle('is-hidden', showArticles);
    accordion.classList.toggle('is-hidden', !showArticles);
    backBtn.hidden = !showArticles || hasTerm;
    empty.hidden = !showArticles || shown !== 0;

    if (hasTerm) {
      meta.hidden = false;
      meta.textContent = shown + (shown === 1 ? ' result' : ' results');
    } else {
      meta.hidden = true;
    }
  }

  function setCat(cat) {
    activeCat = cat;
    if (search) search.value = '';
    apply();
    if (accordion) accordion.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }

  cards.forEach(function (card) {
    card.addEventListener('click', function () {
      setCat(card.getAttribute('data-cat'));
    });
  });

  if (backBtn) backBtn.addEventListener('click', function () {
    activeCat = 'all';
    if (search) search.value = '';
    apply();
    if (catGrid) catGrid.scrollIntoView({ behavior: 'smooth', block: 'start' });
  });

  if (search) {
    search.addEventListener('input', apply);
    search.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') { search.value = ''; activeCat = 'all'; apply(); }
    });
  }
  if (clearBtn) clearBtn.addEventListener('click', function () {
    search.value = '';
    activeCat = 'all';
    search.focus();
    apply();
  });

  if (location.hash) {
    var el = document.getElementById(location.hash.slice(1));
    if (el && el.tagName === 'DETAILS') {
      el.open = true;
      var cat = el.getAttribute('data-cat');
      if (cat) activeCat = cat;
      apply();
      setTimeout(function () { el.scrollIntoView({ behavior: 'smooth', block: 'center' }); }, 200);
    }
  }
})();
</script>

<?php require __DIR__ . '/../includes/footer.php'; ?>
