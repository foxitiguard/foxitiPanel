/* Foxitiguard — shopping cart.
   Items are kept in the browser (localStorage). "Continue to Checkout" adds every item to the
   WHMCS portal cart in the visitor's own session (portal.foxitiguard.com is the same site as
   www.foxitiguard.com, so its session cookie is shared) and then opens the portal checkout. */
(function () {
    'use strict';
    var KEY = 'fgCart';
    var portal = String(window.FG_PORTAL || '').replace(/\/$/, '');
    var cur = window.FG_CUR || { code: 'USD', cid: null };
    var money = window.fgMoney || function (v) { return '$' + (v % 1 === 0 ? v : v.toFixed(2)); };
    var $ = function (id) { return document.getElementById(id); };

    function load() { try { var a = JSON.parse(localStorage.getItem(KEY)); return Array.isArray(a) ? a : []; } catch (e) { return []; } }
    var cart = load();
    function save() { try { localStorage.setItem(KEY, JSON.stringify(cart)); } catch (e) {} }
    function mk(tag, cls, text) { var n = document.createElement(tag); if (cls) n.className = cls; if (text != null) n.textContent = text; return n; }
    /* WHMCS-style add URL: product ID when known (reliable), otherwise the store page link */
    function addUrl(it) { return it.pid ? portal + '/cart.php?a=add&pid=' + it.pid + '&skipconfig=1' : it.url; }
    function withCur(url) { return cur.cid ? url + (url.indexOf('?') > -1 ? '&' : '?') + 'currency=' + cur.cid : url; }

    var drawer = $('cartDrawer'), overlay = $('cartOverlay'), lastFocus = null;
    if (!drawer || !$('cartBtn')) return;

    function openDrawer() {
        lastFocus = document.activeElement;
        drawer.classList.add('open'); drawer.setAttribute('aria-hidden', 'false');
        overlay.hidden = false; document.body.classList.add('cart-open');
        $('cartClose').focus();
    }
    function closeDrawer() {
        drawer.classList.remove('open'); drawer.setAttribute('aria-hidden', 'true');
        overlay.hidden = true; document.body.classList.remove('cart-open');
        if (lastFocus && lastFocus.focus) lastFocus.focus();
    }
    $('cartBtn').addEventListener('click', openDrawer);
    $('cartClose').addEventListener('click', closeDrawer);
    overlay.addEventListener('click', closeDrawer);
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && drawer.classList.contains('open')) closeDrawer(); });

    function render() {
        var box = $('cartItems'); box.textContent = '';
        var n = cart.length, total = 0, setup = 0;
        var badge = $('cartCount'); badge.textContent = n; badge.hidden = n === 0;
        $('cartHeadCount').textContent = n ? '(' + n + ')' : '';
        $('cartFoot').hidden = n === 0;
        if (!n) {
            var e = mk('div', 'cart-empty');
            e.appendChild(mk('strong', '', 'Your cart is empty'));
            e.appendChild(mk('p', '', 'Choose a plan and press "Add to Cart".'));
            box.appendChild(e); return;
        }
        cart.forEach(function (it, i) {
            total += it.usd; setup += it.setup || 0;
            var row = mk('div', 'cart-item'), info = mk('div', 'ci-info');
            info.appendChild(mk('small', '', it.group));
            info.appendChild(mk('strong', '', it.name));
            info.appendChild(mk('span', 'ci-price', money(it.usd) + ' / ' + String(it.period).toLowerCase()));
            if (it.setup) info.appendChild(mk('em', '', '+ ' + money(it.setup) + ' one-time setup'));
            var rm = mk('button', 'ci-remove', 'Remove'); rm.type = 'button';
            rm.setAttribute('aria-label', 'Remove ' + it.name);
            rm.addEventListener('click', function () { cart.splice(i, 1); save(); render(); });
            row.appendChild(info); row.appendChild(rm); box.appendChild(row);
        });
        $('cartTotal').textContent = money(total);
        var s = $('cartSetup'); s.hidden = !setup; if (setup) s.textContent = '+ ' + money(setup) + ' one-time setup fees';
    }

    document.addEventListener('click', function (ev) {
        var btn = ev.target.closest ? ev.target.closest('.add-cart') : null;
        if (!btn) return;
        var item; try { item = JSON.parse(btn.getAttribute('data-cart')); } catch (e) { return; }
        if (!cart.some(function (c) { return c.id === item.id; })) { cart.push(item); save(); }
        render(); openDrawer();
    });
    $('cartClear').addEventListener('click', function () { cart = []; save(); render(); });

    function status(msg) { var s = $('cartStatus'); s.hidden = !msg; s.textContent = msg || ''; }
    $('cartCheckout').addEventListener('click', function () {
        if (!cart.length) return;
        var items = cart.slice();

        if (items.length === 1) {
            /* one product: open it on the portal exactly like an "Order Now" button */
            var it = items[0];
            cart = []; save();
            location.href = withCur(it.url);
            return;
        }

        /* several products: the helper file on the portal adds them all in the visitor's own session, then opens checkout */
        this.disabled = true; status('Taking you to checkout…');
        var ids = items.map(function (x) { return x.id; });
        cart = []; save();
        location.href = withCur(portal + '/fg-cart.php?items=' + ids.map(encodeURIComponent).join(','));
    });

    render();
})();
