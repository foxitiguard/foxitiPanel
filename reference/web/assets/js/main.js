
/* Domain search: result is shown on this page (data comes from the WHMCS portal via domain-check.php) */
(function () {
    const form    = document.getElementById('domainForm');
    if (!form) return;
    const input   = document.getElementById('domainQuery');
    const error   = document.getElementById('domainError');
    const box     = document.getElementById('domainResults');
    const btn     = form.querySelector('.domain-btn');
    const portalAdd = form.getAttribute('action') + '?a=add&domain=register' + ((window.FG_CUR && window.FG_CUR.cid) ? '&currency=' + window.FG_CUR.cid : '') + '&query=';
    let busy = false;

    function clean(raw) {
        return raw.trim().toLowerCase()
            .replace(/^[a-z]+:\/\//, '')
            .replace(/^www\./, '')
            .replace(/[\/?#].*$/, '')
            .replace(/\s+/g, '');
    }

    function isValid(v) {
        return /^[a-z0-9]([a-z0-9-]*[a-z0-9])?(\.[a-z0-9-]+)*$/.test(v);
    }

    function el(tag, cls, text) {
        const n = document.createElement(tag);
        if (cls) n.className = cls;
        if (text !== undefined) n.textContent = text;
        return n;
    }

    function status(text, loading) {
        box.hidden = false;
        box.replaceChildren();
        const d = el('div', 'dr-status');
        if (loading) d.appendChild(el('span', 'dr-spinner'));
        d.appendChild(el('span', '', text));
        box.appendChild(d);
        return d;
    }

    function portalLink(domain, label) {
        const a = el('a', '', label);
        a.href = portalAdd + encodeURIComponent(domain);
        return a;
    }

    function fallback(v, msg) {
        const d = status(msg + ' ', false);
        d.appendChild(portalLink(v, 'Search on our client portal ↗'));
    }

    function render(data, v) {
        box.hidden = false;
        box.replaceChildren();

        data.results.forEach(function (r, i) {
            const row = el('div', 'dr-row' + (i === 0 ? ' main' : '') + (r.available === false ? ' taken' : ''));
            row.appendChild(el('div', 'dr-name', r.domain));

            let badge;
            if (r.invalid)                badge = el('span', 'dr-badge no',  'INVALID');
            else if (r.available === true)  badge = el('span', 'dr-badge ok',  'AVAILABLE');
            else if (r.available === false) badge = el('span', 'dr-badge no',  'TAKEN');
            else                            badge = el('span', 'dr-badge unk', 'CHECK ON PORTAL');
            row.appendChild(badge);

            if (r.available === true && r.price) {
                const cur = window.FG_CUR || {code: 'USD'};
                const num = parseFloat(String(r.price).replace(/[^0-9.]/g, ''));
                const shown = (cur.code === 'BDT' && window.fgMoney && !isNaN(num))
                    ? window.fgMoney(num)
                    : r.price.replace(/\s*USD$/i, '');
                const p = el('div', 'dr-price', shown);
                p.appendChild(el('small', '', cur.code + ' / 1 year'));
                row.appendChild(p);
            }

            if (r.available === true) {
                const a = el('a', 'btn btn-primary dr-btn', 'REGISTER ↗');
                a.href = portalAdd + encodeURIComponent(r.domain);
                row.appendChild(a);
            } else if (r.available === null && !r.invalid) {
                const a = el('a', 'btn btn-outline dr-btn', 'OPEN ↗');
                a.href = portalAdd + encodeURIComponent(r.domain);
                row.appendChild(a);
            }
            box.appendChild(row);
        });

        const foot = el('div', 'dr-foot');
        foot.appendChild(document.createTextNode('Prices are yearly, in ' + ((window.FG_CUR && window.FG_CUR.code) || 'USD') + ', VAT excluded. Registration is completed securely on our client portal. '));
        foot.appendChild(portalLink(v, 'More extensions ↗'));
        box.appendChild(foot);
    }

    async function search(v) {
        if (busy) return;
        busy = true;
        btn.disabled = true;
        status('Searching for ' + v + ' …', true);

        const ctrl = new AbortController();
        const timer = setTimeout(function () { ctrl.abort(); }, 25000);

        try {
            const res  = await fetch('domain-check.php?q=' + encodeURIComponent(v), {
                headers: { 'Accept': 'application/json' },
                signal: ctrl.signal
            });
            const data = await res.json();

            if (!data.ok) {
                fallback(v, data.error || 'Could not check this domain right now.');
            } else {
                render(data, v);
            }
        } catch (e) {
            fallback(v, 'Could not check this domain right now.');
        } finally {
            clearTimeout(timer);
            busy = false;
            btn.disabled = false;
        }
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        const v = clean(input.value);
        if (!v || !isValid(v)) {
            error.hidden = false;
            box.hidden = true;
            input.focus();
            return;
        }
        error.hidden = true;
        input.value = v;
        search(v);
    });

    input.addEventListener('input', function () { error.hidden = true; });

    /* click a price chip: ".com $15/yr" -> searches name + extension */
    document.querySelectorAll('.tld-chip').forEach(function (chip) {
        chip.addEventListener('click', function () {
            const name = clean(input.value).split('.')[0];
            if (!name) {
                input.focus();
                input.placeholder = 'Type your name first, e.g. yourbusiness' + chip.dataset.tld;
                return;
            }
            input.value = name + chip.dataset.tld;
            form.requestSubmit();
        });
    });
})();

/* Package tabs */
(function () {
    const buttons = Array.from(document.querySelectorAll('.tab-btn'));
    const panels  = Array.from(document.querySelectorAll('.tab-panel'));
    if (!buttons.length) return;

    function activate(key, focus) {
        buttons.forEach(function (b) {
            const on = b.dataset.tab === key;
            b.classList.toggle('active', on);
            b.setAttribute('aria-selected', on ? 'true' : 'false');
            b.tabIndex = on ? 0 : -1;
            if (on && focus) b.focus();
        });
        panels.forEach(function (p) {
            const on = p.id === 'panel-' + key;
            p.classList.toggle('active', on);
            p.hidden = !on;
        });
        /* Keep the resource comparison and OS section in sync with the selected service. */
        document.querySelectorAll('.compare-panel').forEach(function (p) {
            p.hidden = p.getAttribute('data-compare-for') !== key;
        });
        const compareTitle = document.getElementById('compareTitle');
        const compareDesc = document.getElementById('compareDesc');
        const osSection = document.getElementById('available-os');
        const labels = {
            hosting: ['Compare Web Hosting resources', 'Compare storage, bandwidth, CPU, RAM and website limits across Web Hosting plans.'],
            vps: ['Compare VPS resources', 'Compare vCPU, RAM, NVMe storage, bandwidth, IP addresses and server features across VPS plans.'],
            dedicated: ['Compare Dedicated Server resources', 'Compare processor, cores, memory, storage, network port and data transfer across Dedicated configurations.']
        };
        if (compareTitle && labels[key]) compareTitle.textContent = labels[key][0];
        if (compareDesc && labels[key]) compareDesc.textContent = labels[key][1];
        if (osSection) osSection.hidden = key === 'hosting';
    }

    buttons.forEach(function (b, i) {
        b.addEventListener('click', function () { activate(b.dataset.tab, false); });
        b.addEventListener('keydown', function (e) {
            let n = -1;
            if (e.key === 'ArrowRight') n = (i + 1) % buttons.length;
            if (e.key === 'ArrowLeft')  n = (i - 1 + buttons.length) % buttons.length;
            if (n > -1) { e.preventDefault(); activate(buttons[n].dataset.tab, true); }
        });
    });

    /* Open a tab directly from a URL hash. */
    const fromHash = (location.hash || '').replace('#', '');
    if (['hosting', 'pbx', 'vps', 'dedicated'].indexOf(fromHash) > -1 && document.getElementById('panel-' + fromHash)) {
        activate(fromHash, false);
        const sec = document.getElementById('plans') || document.getElementById('packages');
        if (sec) setTimeout(function () { sec.scrollIntoView(); }, 40);
    }

    document.querySelectorAll('[data-open-hosting-tab]').forEach(function (link) {
        link.addEventListener('click', function () {
            const key = link.getAttribute('data-open-hosting-tab');
            if (document.getElementById('panel-' + key)) activate(key, false);
        });
    });
})();


/* VPS plan selector inside the unified Hosting page */
(function () {
    const wrap = document.querySelector('.vps-selector[data-vps-plans]');
    const range = document.getElementById('vpsPlanRange');
    if (!wrap || !range) return;
    let plans;
    try { plans = JSON.parse(wrap.getAttribute('data-vps-plans') || '[]'); } catch (e) { return; }
    if (!plans.length) return;
    const name = document.getElementById('vpsPlanName');
    const price = document.getElementById('vpsPlanPrice');
    const specs = document.getElementById('vpsSpecs');
    const order = document.getElementById('vpsOrderButton');
    function update() {
        const plan = plans[Math.max(0, Math.min(plans.length - 1, Number(range.value)))];
        name.textContent = plan.name;
        price.textContent = window.fgMoney ? window.fgMoney(Number(plan.price)) : plan.price;
        order.href = plan.url;
        specs.innerHTML = '';
        plan.features.slice(0, 4).forEach(function (feature) {
            const item = document.createElement('div');
            const label = document.createElement('small');
            const value = document.createElement('strong');
            label.textContent = feature.label;
            value.textContent = feature.value;
            item.appendChild(label); item.appendChild(value); specs.appendChild(item);
        });
    }
    range.addEventListener('input', update);
    update();
})();

/* Scroll reveal animation */
(function () {
    const els = document.querySelectorAll('.reveal');
    if (!('IntersectionObserver' in window)) { els.forEach(function (n) { n.classList.add('visible'); }); return; }
    const io = new IntersectionObserver(function (entries) {
        entries.forEach(function (en) {
            if (en.isIntersecting) { en.target.classList.add('visible'); io.unobserve(en.target); }
        });
    }, { threshold: 0.08 });
    els.forEach(function (n) { io.observe(n); });
})();

/* Mobile menu + services dropdown */
(function () {
    const toggle = document.getElementById('menuToggle');
    const wrap   = document.getElementById('mainNav');
    if (!toggle || !wrap) return;

    function setMenu(open) {
        wrap.classList.toggle('open', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    }
    toggle.addEventListener('click', function () { setMenu(!wrap.classList.contains('open')); });

    document.querySelectorAll('.has-sub').forEach(function (item) {
        const btn = item.querySelector('.sub-toggle');
        btn.addEventListener('click', function () {
            const open = !item.classList.contains('open');
            item.classList.toggle('open', open);
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    });

    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape') return;
        setMenu(false);
        document.querySelectorAll('.has-sub.open').forEach(function (i) { i.classList.remove('open'); });
    });
    document.addEventListener('click', function (e) {
        if (!e.target.closest('.has-sub')) document.querySelectorAll('.has-sub.open').forEach(function (i) { i.classList.remove('open'); });
    });
})();

/* FAQ: accordion, category filter and search */
(function () {
    const items = Array.from(document.querySelectorAll('.faq-item'));
    if (!items.length) return;
    const search = document.getElementById('faqSearch');
    const empty  = document.getElementById('faqEmpty');
    const tabs   = Array.from(document.querySelectorAll('.faq-tabs button'));
    let cat = 'all';

    items.forEach(function (it) {
        const q = it.querySelector('.faq-q');
        if (!q) return;                       // native <details> FAQ blocks need no script
        q.addEventListener('click', function () {
            const open = !it.classList.contains('open');
            it.classList.toggle('open', open);
            q.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    });

    function apply() {
        const term = search ? search.value.trim().toLowerCase() : '';
        let shown = 0;
        items.forEach(function (it) {
            const okCat  = cat === 'all' || it.dataset.cat === cat;
            const okTerm = !term || it.textContent.toLowerCase().indexOf(term) > -1;
            it.hidden = !(okCat && okTerm);
            if (!it.hidden) shown++;
        });
        if (empty) empty.hidden = shown !== 0;
    }
    tabs.forEach(function (b) {
        b.addEventListener('click', function () {
            cat = b.dataset.cat;
            tabs.forEach(function (x) { x.classList.toggle('active', x === b); });
            apply();
        });
    });
    if (search) search.addEventListener('input', apply);
})();

/* Contact form: stop double submit */
(function () {
    const f = document.getElementById('contactForm');
    if (!f) return;
    f.addEventListener('submit', function () {
        const b = f.querySelector('button[type=submit]');
        if (b) { b.disabled = true; b.textContent = 'Sending…'; }
    });
})();
