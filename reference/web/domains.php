<?php
require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/data.php';
require __DIR__ . '/includes/service-details.php';
$pageTitle = 'Domain Registration — .com, .com.bd, .bd and 1,000+ extensions';
$pageDesc  = 'Search and register your domain name with Foxitiguard. Full price table for 1,000+ extensions including .com, .com.bd and .bd, with transfer and renewal prices.';

$rows = domain_prices();
$cats = domain_categories();
$priceMap = [];
foreach ($rows as $r) $priceMap[$r['tld']] = [$r['new'], $r['transfer'], $r['renew']];
$extraHead = '';
$priceFile = __DIR__ . '/includes/domain-prices.txt';
$stale = !is_file($priceFile) || filemtime($priceFile) < time() - 7 * 86400;
$minNew = 0; foreach ($rows as $r) if ($r['new'] > 0 && ($minNew == 0 || $r['new'] < $minNew)) $minNew = $r['new'];
require __DIR__ . '/includes/header.php';

page_hero('Domain Registration', 'Your business name, <span>your web address.</span>',
    'Search availability, see the price instantly and register from 1,000+ domain extensions, including .com, .com.bd and .bd.',
    [['Search a Domain','#domain'],['See All Prices','#prices']],
    [['1,000<span>+</span>','Extensions available'],['From <span>'.money_fmt((float)$minNew).'</span>','Per year'],['.bd','Bangladesh domains']]);
?>

<section class="domain-section" id="domain" style="margin-top:-36px">
    <div class="container">
        <div class="domain-card reveal">
            <div class="domain-heading">
                <h2>Find your domain name.</h2>
                <p>Check availability and the yearly price. Register securely in a few clicks.</p>
            </div>
            <form class="domain-form" id="domainForm" action="<?= e($portal) ?>/cart.php" method="get" role="search" novalidate>
                <input type="hidden" name="a" value="add"><input type="hidden" name="domain" value="register"><?php if (!empty(FG_WHMCS_CURRENCY[fg_cur()])): ?><input type="hidden" name="currency" value="<?= (int)FG_WHMCS_CURRENCY[fg_cur()] ?>"><?php endif; ?>
                <label class="sr-only" for="domainQuery">Domain name</label>
                <div class="domain-input-wrap"><span class="domain-input-icon"><?= icon('search') ?></span>
                    <input type="text" id="domainQuery" name="query" placeholder="Enter your domain name, e.g. yourbusiness.com" autocomplete="off" autocapitalize="off" spellcheck="false" inputmode="url" required></div>
                <button type="submit" class="btn btn-primary domain-btn">Search Domain</button>
            </form>
            <p class="domain-error" id="domainError" role="alert" hidden>Enter a valid domain name, for example yourbusiness.com.</p>
            <div class="domain-results" id="domainResults" aria-live="polite" hidden></div>
            <div class="tld-prices" aria-label="Popular domain extensions">
                <?php foreach ($tldPrices as $ext => $price): ?>
                <button type="button" class="tld-chip" data-tld="<?= e($ext) ?>"><strong><?= e($ext) ?></strong><span><?= fg_symbol() ?><?= e(fg_num($price)) ?><small>/yr</small></span></button>
                <?php endforeach; ?>
            </div>
            <div class="domain-links">
                <a href="<?= e($portal) ?>/cart.php?a=add&amp;domain=transfer">Transfer a domain</a><span>•</span>
                <a href="#prices">Full domain pricing</a>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php section_heading('Why register with us', 'More than just a domain name.'); ?>
        <?php feature_grid([
            ['icon'=>'globe','title'=>'1,000+ extensions','desc'=>'From .com, .net and .org to .com.bd, .bd and hundreds of business, tech and industry extensions.'],
            ['icon'=>'invoice','title'=>'Clear pricing','desc'=>'Register, transfer and renewal prices are shown side by side in '.fg_cur().', with no hidden fees.'],
            ['icon'=>'dashboard','title'=>'Simple management','desc'=>'Manage DNS, renewals and invoices from one client dashboard.'],
            ['icon'=>'hosting','title'=>'Works with our hosting','desc'=>'Add Web Hosting or a VPS and connect your domain from the same portal.'],
            ['icon'=>'mail','title'=>'Business email identity','desc'=>'Use your domain for professional email addresses like info@yourcompany.com.'],
            ['icon'=>'support','title'=>'Local support','desc'=>'A Bangladesh-based team to help with registration, transfers and DNS.'],
        ], 3); ?>
    </div>
</section>

<section class="section alt" id="prices">
    <div class="container">
        <?php section_heading('Domain price list', 'Register, transfer and renew prices.', fg_prices_in().' per year, VAT excluded. Showing '.number_format(count($rows)).' extensions. Use the filter or categories to find yours.'); ?>
        <div class="domain-layout">
            <div class="domain-table-col">
                <div class="price-controls reveal">
                    <div class="price-search"><?= icon('search') ?><input type="search" id="priceFilter" placeholder="Filter extensions, e.g. com, shop, bd" aria-label="Filter extensions" autocomplete="off"></div>
                    <div class="cat-chips" id="catChips" role="group" aria-label="Extension categories">
                        <button type="button" class="active" data-cat="">All</button>
                        <?php foreach ($cats as $k => $label): ?><button type="button" data-cat="<?= e($k) ?>"><?= e($label) ?></button><?php endforeach; ?>
                    </div>
                </div>
                <div class="table-wrap reveal">
                    <table class="data-table tld-table" id="tldTable">
                        <thead><tr><th>Extension</th><th>Register</th><th>Transfer</th><th>Renew</th><th>Category</th></tr></thead>
                        <tbody>
                        <?php foreach ($rows as $r): ?>
                            <tr data-tld="<?= e($r['tld']) ?>" data-cat="<?= e($r['cat']) ?>">
                                <td><strong>.<?= e($r['tld']) ?></strong></td>
                                <td><?= money_fmt($r['new']) ?></td>
                                <td><?= $r['transfer'] > 0 ? money_fmt($r['transfer']) : '—' ?></td>
                                <td><?= money_fmt($r['renew']) ?></td>
                                <td class="tld-cat"><?= e($cats[$r['cat']] ?? '') ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <p class="tld-empty" id="tldEmpty" hidden>No extension matches your filter. Try a different word or choose another category.</p>
                <div class="tld-pager" id="tldPager" role="navigation" aria-label="Price list pages"><button type="button" class="pg-btn pg-prev" id="tldPrev">&larr; Prev</button><div class="pg-nums" id="tldNums"></div><button type="button" class="pg-btn pg-next" id="tldNext">Next &rarr;</button></div>
                <p class="pg-info" id="tldPageInfo" aria-live="polite"></p>
            </div>

            <aside class="price-finder reveal" aria-label="Domain price finder">
                <h3>Quick price finder</h3>
                <p>Type a domain or an extension and see its price instantly.</p>
                <div class="price-search"><?= icon('search') ?><input type="text" id="finderInput" placeholder="e.g. mybusiness.com.bd" autocomplete="off" autocapitalize="off" spellcheck="false" aria-label="Type a domain or extension"></div>
                <div class="finder-out" id="finderOut" aria-live="polite">
                    <p class="finder-hint">Prices appear here as you type.</p>
                </div>
                <a class="btn btn-primary finder-cta" id="finderCta" href="<?= e($portal) ?>/cart.php?a=add&amp;domain=register">Register on portal <?= icon('arrow') ?></a>
                <ul class="finder-notes">
                    <li>Prices are per year, in <?= e(fg_cur()) ?>.</li>
                    <li>Availability is checked in the search box above.</li>
                </ul>
            </aside>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php section_heading('Choosing an extension', 'Which domain for which purpose?'); ?>
        <div class="table-wrap reveal"><table class="data-table">
            <thead><tr><th>Purpose</th><th>Suggested extensions</th></tr></thead>
            <tbody>
                <tr><td>Business with a global audience</td><td>.com, .net, .org</td></tr>
                <tr><td>Business based in Bangladesh</td><td>.com.bd, .bd, .net.bd, .org.bd</td></tr>
                <tr><td>Educational institutions</td><td>.edu.bd, .academy, .school, .university</td></tr>
                <tr><td>Online shops and stores</td><td>.shop, .store, .com, .com.bd</td></tr>
                <tr><td>Technology, apps and startups</td><td>.io, .tech, .app, .dev, .cloud, .online</td></tr>
                <tr><td>Blogs, media and portfolios</td><td>.blog, .news, .photography, .me, .site</td></tr>
                <tr><td>NGOs and communities</td><td>.org, .org.bd, .ngo, .foundation, .community</td></tr>
                <tr><td>Low-cost branded websites</td><td>.online, .site, .xyz, .shop, .top</td></tr>
            </tbody></table></div>
    </div>
</section>

<section class="section alt">
    <div class="container">
        <?php section_heading('What you get', 'With every domain you register.'); ?>
        <?php check_list([
            'Control of your domain from the client dashboard',
            'DNS management to point your domain to hosting, email or any service',
            'Renewal reminders and invoices in your client portal',
            'Transfer-in support for domains you already own',
            'Support from our team for registration, DNS and transfer questions',
        ]); ?>
    </div>
</section>

<?php service_details('domains'); ?>

<?php cta_band('Claim your domain name', 'Search your name, register it and add hosting from the same client portal.', 'Register a Domain', $portal.'/cart.php?a=add&domain=register'); ?>

<script>
(function () {
    var prices = <?= json_encode($priceMap, JSON_UNESCAPED_SLASHES) ?>;
    var portal = <?= json_encode($portal) ?>;
    var cq = window.FG_CUR.cid ? '&currency=' + window.FG_CUR.cid : '';
    var fmt = window.fgMoney;

    /* ---- table filter + categories + 20 per page ---- */
    var table = document.getElementById('tldTable');
    if (table) {
        var rows = Array.prototype.slice.call(table.tBodies[0].rows);
        var q = document.getElementById('priceFilter');
        var chips = document.querySelectorAll('#catChips button');
        var prev = document.getElementById('tldPrev');
        var next = document.getElementById('tldNext');
        var info = document.getElementById('tldPageInfo');
        var nums = document.getElementById('tldNums');
        var pager = document.getElementById('tldPager');
        var empty = document.getElementById('tldEmpty');
        var cat = '', page = 0, PER = 20;
        function apply(scroll) {
            var term = (q.value || '').toLowerCase().replace(/^\./, '').trim();
            var matches = rows.filter(function (tr) {
                return (!cat || tr.dataset.cat === cat) && (!term || tr.dataset.tld.indexOf(term) !== -1);
            });
            var pages = Math.max(1, Math.ceil(matches.length / PER));
            if (page >= pages) page = pages - 1;
            var from = page * PER, to = from + PER;
            rows.forEach(function (tr) { tr.hidden = true; });
            matches.slice(from, to).forEach(function (tr) { tr.hidden = false; });
            empty.hidden = matches.length > 0;
            pager.hidden = matches.length <= PER;
            prev.disabled = page === 0;
            next.disabled = page >= pages - 1;
            info.textContent = 'Page ' + (page + 1) + ' of ' + pages + ' · ' + matches.length + ' extensions';
            var list = [], last = pages - 1;
            for (var n = 0; n <= last; n++) { if (n === 0 || n === last || Math.abs(n - page) <= 1) list.push(n); else if (list[list.length - 1] !== '…') list.push('…'); }
            nums.innerHTML = '';
            list.forEach(function (n) {
                if (n === '…') { var s = document.createElement('span'); s.className = 'pg-gap'; s.textContent = '…'; nums.appendChild(s); return; }
                var bt = document.createElement('button'); bt.type = 'button'; bt.className = 'pg-num' + (n === page ? ' active' : ''); bt.textContent = n + 1;
                if (n === page) bt.setAttribute('aria-current', 'page');
                bt.addEventListener('click', function () { page = n; apply(true); });
                nums.appendChild(bt);
            });
            if (scroll) table.parentNode.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
        q.addEventListener('input', function () { page = 0; apply(false); });
        chips.forEach(function (b) {
            b.addEventListener('click', function () {
                chips.forEach(function (x) { x.classList.toggle('active', x === b); });
                cat = b.dataset.cat; page = 0; apply(false);
            });
        });
        prev.addEventListener('click', function () { if (page > 0) { page--; apply(true); } });
        next.addEventListener('click', function () { page++; apply(true); });
        apply(false);
    }

    /* ---- quick price finder ---- */
    var input = document.getElementById('finderInput');
    var out = document.getElementById('finderOut');
    var cta = document.getElementById('finderCta');
    if (input && out) {
        var esc = function (s) { return s.replace(/[&<>"]/g, function (c) { return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'})[c]; }); };
        function findTld(v) {
            v = v.toLowerCase().trim().replace(/^https?:\/\//, '').replace(/^www\./, '').split('/')[0];
            if (!v) return null;
            var parts = v.split('.');
            if (parts.length === 1) return prices[parts[0]] ? parts[0] : null;
            for (var i = 1; i < parts.length; i++) {
                var cand = parts.slice(i).join('.');
                if (prices[cand]) return cand;
            }
            return false;
        }
        function card(tld, name) {
            var p = prices[tld];
            return '<div class="finder-card"><div class="finder-name">' + esc((name ? name + '.' : '.') + tld) + '</div>' +
                '<div class="finder-grid"><div><small>Register</small><strong>' + fmt(p[0]) + '</strong></div>' +
                '<div><small>Transfer</small><strong>' + (p[1] > 0 ? fmt(p[1]) : '—') + '</strong></div>' +
                '<div><small>Renew</small><strong>' + fmt(p[2]) + '</strong></div></div></div>';
        }
        input.addEventListener('input', function () {
            var raw = input.value.toLowerCase().trim().replace(/^https?:\/\//, '').replace(/^www\./, '').split('/')[0];
            if (!raw) { out.innerHTML = '<p class="finder-hint">Prices appear here as you type.</p>'; cta.href = portal + '/cart.php?a=add&domain=register' + cq; return; }
            var tld = findTld(raw);
            if (tld) {
                var name = raw.indexOf('.') > 0 ? raw.slice(0, raw.length - tld.length - 1) : '';
                out.innerHTML = card(tld, name);
                cta.href = portal + '/cart.php?a=add&domain=register&query=' + encodeURIComponent(name ? raw : 'yourname.' + tld) + cq;
            } else if (tld === false) {
                out.innerHTML = '<p class="finder-hint">This extension is not in our price list. Try the search box above or contact us.</p>';
                cta.href = portal + '/cart.php?a=add&domain=register&query=' + encodeURIComponent(raw) + cq;
            } else {
                var name2 = raw.replace(/\.$/, '');
                out.innerHTML = ['com', 'com.bd', 'net', 'org', 'bd'].map(function (t) { return card(t, name2); }).join('');
                cta.href = portal + '/cart.php?a=add&domain=register&query=' + encodeURIComponent(name2 + '.com') + cq;
            }
        });
    }
})();
</script>
<?php if ($stale): ?><script>fetch('domain-sync.php?json=1').catch(function(){});</script><?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
