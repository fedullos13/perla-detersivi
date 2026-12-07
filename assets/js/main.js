/**
 * Perla — interazioni e animazioni di pagina (GSAP + ScrollTrigger).
 * Ogni blocco parte solo se trova il suo markup: lo stesso file serve
 * homepage e pagina prodotto (su WordPress: un solo enqueue).
 */
(function () {
  'use strict';
  var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var hasGsap = !!(window.gsap && window.ScrollTrigger);
  if (hasGsap) gsap.registerPlugin(ScrollTrigger);
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

  /* ---------- Preloader: a sito caricato le bolle salgono e sfumano, poi parte la hero ---------- */
  var root = document.documentElement;
  var preloader = $('[data-preloader]');
  var siteReady = !preloader || !root.classList.contains('is-loading');
  var readyQueue = [];
  var whenReady = function (fn) { if (siteReady) fn(); else readyQueue.push(fn); };
  if (!siteReady) {
    var MIN = reduced ? 400 : 1600; // ms minimi di visibilità, da inizio navigazione
    var finished = false;
    var finish = function () {
      if (finished) return; finished = true;
      setTimeout(function () {
        preloader.classList.add('is-done');
        root.classList.remove('is-loading');
        try { sessionStorage.setItem('perla-intro', '1'); } catch (e) {}
        // la hero parte mentre il velo sfuma
        setTimeout(function () { siteReady = true; readyQueue.splice(0).forEach(function (fn) { fn(); }); }, reduced ? 0 : 800);
        setTimeout(function () { if (preloader.parentNode) preloader.parentNode.removeChild(preloader); }, 2000);
      }, Math.max(0, MIN - performance.now()));
    };
    if (document.readyState === 'complete') finish(); else window.addEventListener('load', finish);
    setTimeout(finish, 7000); // sicurezza: se qualche risorsa non arriva, il sito si apre comunque
  }

  /* ---------- Header: trasparente sull'hero scuro, pieno allo scroll ---------- */
  var header = $('#site-header');
  if (header) {
    var solid = ['bg-white', 'text-navy-800', 'shadow-[0_10px_30px_-18px_rgba(13,22,64,.35)]'];
    var startsLight = header.dataset.theme === 'light';
    var setHeader = function () {
      var on = startsLight || window.scrollY > 40;
      solid.forEach(function (c) { header.classList.toggle(c, on); });
      header.classList.toggle('text-white', !on);
    };
    setHeader();
    window.addEventListener('scroll', setHeader, { passive: true });
  }

  /* ---------- Menu mobile ---------- */
  var panel = $('#nav-mobile'), toggle = $('[data-nav-toggle]');
  if (panel && toggle) {
    var open = function (v) {
      panel.dataset.open = v ? 'true' : 'false';
      toggle.setAttribute('aria-expanded', v);
      document.documentElement.style.overflow = v ? 'hidden' : '';
      if (v) $('[data-nav-close]', panel).focus(); else toggle.focus();
    };
    toggle.addEventListener('click', function () { open(true); });
    $('[data-nav-close]', panel).addEventListener('click', function () { open(false); });
    $$('a', panel).forEach(function (a) { a.addEventListener('click', function () { open(false); }); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && panel.dataset.open === 'true') open(false); });
  }

  /* ---------- Tendina "Prodotti": hover col mouse, focus da tastiera, Esc per chiudere ---------- */
  $$('[data-nav-sub]').forEach(function (li) {
    var trigger = $('.nav-sub-trigger', li);
    var set = function (v) {
      li.classList.toggle('is-open', v);
      trigger.setAttribute('aria-expanded', v);
    };
    // is-closed: chiusa con Esc o dopo un clic, resta chiusa finché il mouse non rientra o il focus non esce
    li.addEventListener('mouseenter', function () { li.classList.remove('is-closed'); set(true); });
    li.addEventListener('mouseleave', function () { li.classList.remove('is-closed'); set(false); });
    li.addEventListener('focusin', function () { if (!li.classList.contains('is-closed')) set(true); });
    li.addEventListener('focusout', function (e) { if (!li.contains(e.relatedTarget)) { li.classList.remove('is-closed'); set(false); } });
    li.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') { set(false); li.classList.add('is-closed'); trigger.focus(); }
    });
    // dopo un clic su una categoria la tendina si chiude anche se il mouse è ancora sopra
    $$('.nav-sub-link', li).forEach(function (a) { a.addEventListener('click', function () { set(false); li.classList.add('is-closed'); }); });
  });

  /* ---------- Menu mobile: categorie sotto "Prodotti" ---------- */
  $$('[data-sub-toggle]').forEach(function (btn) {
    var list = document.getElementById(btn.getAttribute('aria-controls'));
    btn.addEventListener('click', function () {
      var v = btn.getAttribute('aria-expanded') !== 'true';
      btn.setAttribute('aria-expanded', v);
      list.classList.toggle('hidden', !v);
      $('svg', btn).style.transform = v ? 'rotate(180deg)' : '';
    });
  });

  /* ---------- Carrello (demo): pannello laterale con il riepilogo, salvato nel browser.
     Su WooCommerce: mini-cart (fragments AJAX), stesso markup del pannello. ---------- */
  var CART_KEY = 'perla-cart';
  var cart = (function () { try { return JSON.parse(localStorage.getItem(CART_KEY)) || []; } catch (e) { return []; } })();
  var saveCart = function () { try { localStorage.setItem(CART_KEY, JSON.stringify(cart)); } catch (e) {} };
  var cartCount = $('[data-cart-count]');
  var esc = function (s) { return String(s == null ? '' : s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); };
  var parsePrice = function (txt) { var m = /(\d+(?:[.,]\d{1,2})?)\s*€/.exec(txt || ''); return m && !/\[/.test(txt) ? parseFloat(m[1].replace(',', '.')) : null; };
  var euro = function (n) { return n.toFixed(2).replace('.', ',') + ' €'; };
  var qtyTotal = function () { return cart.reduce(function (s, it) { return s + it.qty; }, 0); };

  var showCount = function (bump) {
    if (!cartCount) return;
    var n = qtyTotal();
    cartCount.textContent = n;
    cartCount.parentElement.setAttribute('aria-label', 'Carrello, ' + n + (n === 1 ? ' prodotto' : ' prodotti'));
    if (bump && hasGsap && !reduced) gsap.fromTo(cartCount, { scale: 1.6 }, { scale: 1, duration: .6, ease: 'elastic.out(1,.4)' });
  };

  // dati del prodotto dal bottone che è stato premuto
  var itemFrom = function (btn) {
    var form = btn.closest('[data-cart-name]') || (btn.closest('[data-sticky-buy]') && $('[data-product-form]'));
    if (form) {
      var checked = $('input[type=radio]:checked', form);
      var sub = checked && checked.value === 'sub';
      var lab = checked && checked.closest('label');
      var priceEl = lab && $('.tabular', lab);
      var qtyIn = $('[data-qty-input]', form);
      return {
        id: form.dataset.cartName + (sub ? '|sub' : ''), name: form.dataset.cartName, img: form.dataset.cartImg,
        meta: sub ? 'Abbonamento [FREQUENZA]' : (form.dataset.cartCat === 'Kit' ? 'Acquisto singolo' : form.dataset.cartCat),
        price: parsePrice(priceEl ? priceEl.textContent : ''), qty: qtyIn ? Math.max(1, +qtyIn.value || 1) : 1
      };
    }
    var li = btn.closest('li') || btn.parentElement;
    var label = btn.getAttribute('aria-label') || '';
    var name = label.indexOf(': ') > -1 ? label.split(': ').slice(1).join(': ') : (($('h3', li) || {}).textContent || 'Prodotto').trim();
    var img = $('img', li);
    var catEl = li.dataset.cat ? null : $('p.text-sm', li);
    var chip = li.dataset.cat ? $('[data-filter="' + li.dataset.cat + '"]') : null;
    var priceEl = $('.prod-price', li) || $$('p', li).filter(function (p) { return /€/.test(p.textContent); })[0];
    return {
      id: name, name: name, img: img ? img.getAttribute('src') : '',
      meta: chip ? chip.dataset.title : (catEl ? catEl.textContent.trim() : ''),
      price: parsePrice(priceEl ? priceEl.textContent : ''), qty: 1
    };
  };

  // pannello (creato qui, così è uguale in tutte le pagine)
  var drawer = document.createElement('div');
  drawer.className = 'cart';
  drawer.id = 'carrello';
  drawer.setAttribute('role', 'dialog');
  drawer.setAttribute('aria-modal', 'true');
  drawer.setAttribute('aria-labelledby', 'cart-title');
  drawer.hidden = true;
  drawer.innerHTML =
    '<div class="cart-scrim" data-cart-close></div>' +
    '<aside class="cart-panel">' +
      '<header class="cart-head"><h2 id="cart-title" class="cart-title">Il tuo carrello <span class="cart-n" data-cart-n></span></h2>' +
        '<button type="button" class="cart-x" data-cart-close aria-label="Chiudi il carrello"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg></button></header>' +
      '<p class="cart-ship">Spedizione gratuita sopra <span class="tbd">[SOGLIA €]</span></p>' +
      '<ul class="cart-list" data-cart-list></ul>' +
      '<div class="cart-empty" data-cart-empty><span class="bubble size-16" aria-hidden="true"></span><p class="cart-empty-t">Il carrello è vuoto</p><p class="text-ink-soft">Aggiungi i tuoi prodotti Perla preferiti.</p><a href="tutti-i-prodotti.html" class="btn btn-red mt-6">Scopri i prodotti</a></div>' +
      '<footer class="cart-foot" data-cart-foot><div class="cart-sum"><span>Subtotale</span><span class="tabular" data-cart-total></span></div>' +
        '<p class="cart-note">Spedizione e sconti calcolati alla cassa.</p>' +
        '<a href="#" class="btn btn-red w-full justify-center">Vai alla cassa</a>' +
        '<button type="button" class="cart-continue" data-cart-close>Continua lo shopping</button></footer>' +
    '</aside>';
  document.body.appendChild(drawer);
  var cList = $('[data-cart-list]', drawer), cEmpty = $('[data-cart-empty]', drawer), cFoot = $('[data-cart-foot]', drawer);

  var renderCart = function () {
    var n = qtyTotal();
    $('[data-cart-n]', drawer).textContent = n ? '(' + n + ')' : '';
    cEmpty.hidden = !!cart.length; cFoot.hidden = !cart.length; cList.hidden = !cart.length;
    cList.innerHTML = cart.map(function (it, i) {
      return '<li class="cart-item">' +
        '<span class="cart-thumb">' + (it.img ? '<img src="' + esc(it.img) + '" alt="">' : '') + '</span>' +
        '<div class="min-w-0 flex-1"><p class="cart-name">' + esc(it.name) + '</p>' +
          (it.meta ? '<p class="cart-meta">' + esc(it.meta).replace('[FREQUENZA]', '<span class="tbd">[FREQUENZA]</span>') + '</p>' : '') +
          '<div class="cart-row"><div class="cart-qty"><button type="button" data-q="-1" data-i="' + i + '" aria-label="Togli uno: ' + esc(it.name) + '">−</button><span class="tabular" aria-live="polite">' + it.qty + '</span><button type="button" data-q="1" data-i="' + i + '" aria-label="Aggiungi uno: ' + esc(it.name) + '">+</button></div>' +
          '<p class="cart-price tabular">' + (it.price != null ? euro(it.price * it.qty) : '<span class="tbd">[PREZZO]</span> €') + '</p></div>' +
          '<button type="button" class="cart-rm" data-rm="' + i + '">Rimuovi</button></div></li>';
    }).join('');
    var known = cart.every(function (it) { return it.price != null; });
    $('[data-cart-total]', drawer).innerHTML = known ? euro(cart.reduce(function (s, it) { return s + it.price * it.qty; }, 0)) : '<span class="tbd">[TOTALE]</span> €';
  };

  var lastFocus = null;
  var openCart = function () {
    renderCart();
    lastFocus = document.activeElement;
    drawer.hidden = false;
    document.documentElement.classList.add('cart-lock');
    requestAnimationFrame(function () { drawer.classList.add('is-open'); });
    $('.cart-x', drawer).focus();
  };
  var closeCart = function () {
    drawer.classList.remove('is-open');
    document.documentElement.classList.remove('cart-lock');
    setTimeout(function () { if (!drawer.classList.contains('is-open')) drawer.hidden = true; }, reduced ? 0 : 450);
    if (lastFocus) lastFocus.focus();
  };
  $$('[data-cart-open]').forEach(function (a) { a.addEventListener('click', function (e) { e.preventDefault(); openCart(); }); });
  drawer.addEventListener('click', function (e) {
    var t = e.target.closest('[data-cart-close],[data-q],[data-rm]');
    if (!t) return;
    if (t.hasAttribute('data-cart-close')) return closeCart();
    var i = +(t.dataset.i != null ? t.dataset.i : t.dataset.rm);
    if (t.dataset.rm != null) cart.splice(i, 1);
    else { cart[i].qty += +t.dataset.q; if (cart[i].qty < 1) cart.splice(i, 1); }
    saveCart(); renderCart(); showCount(false);
  });
  document.addEventListener('keydown', function (e) {
    if (drawer.hidden) return;
    if (e.key === 'Escape') closeCart();
    if (e.key === 'Tab') { // il focus resta nel pannello
      var f = $$('button, a[href]', drawer).filter(function (el) { return el.offsetParent; });
      if (!f.length) return;
      if (e.shiftKey && document.activeElement === f[0]) { e.preventDefault(); f[f.length - 1].focus(); }
      else if (!e.shiftKey && document.activeElement === f[f.length - 1]) { e.preventDefault(); f[0].focus(); }
    }
  });
  showCount(false);

  $$('[data-add-to-cart]').forEach(function (btn) {
    var handler = function (e) {
      e.preventDefault();
      var it = itemFrom(btn);
      var found = cart.filter(function (x) { return x.id === it.id; })[0];
      if (found) found.qty += it.qty; else cart.push(it);
      saveCart(); showCount(true);
      var label = $('[data-label]', btn);
      if (label) {
        var orig = label.dataset.orig || label.textContent;
        label.dataset.orig = orig;
        label.textContent = 'Aggiunto al carrello';
        btn.setAttribute('aria-disabled', 'true');
        setTimeout(function () { label.textContent = orig; btn.removeAttribute('aria-disabled'); }, 1800);
      }
      if (hasGsap && !reduced) gsap.fromTo(btn, { scale: .92 }, { scale: 1, duration: .5, ease: 'back.out(3)' });
    };
    var form = btn.closest('form');
    if (form && btn.type === 'submit') form.addEventListener('submit', handler); else btn.addEventListener('click', handler);
  });

  /* ---------- Passaggio tra le pagine (come kestepizzago.com): uscita in dissolvenza, poi cambio pagina ---------- */
  var root = document.documentElement;
  document.addEventListener('click', function (e) {
    if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
    var a = e.target.closest('a[href]');
    if (!a || a.target === '_blank' || a.hasAttribute('download')) return;
    var href = a.getAttribute('href');
    if (!href || href.charAt(0) === '#' || /^(mailto|tel|javascript):/i.test(href)) return;
    if (a.protocol !== location.protocol || a.host !== location.host) return;
    if (a.pathname === location.pathname) return; // stessa pagina (ancore): niente dissolvenza
    if (reduced) return;
    e.preventDefault();
    root.classList.add('pt-out');
    setTimeout(function () { location.href = a.href; }, 300);
  });
  // tornando indietro col browser la pagina può riaprirsi dalla cache ancora "spenta"
  window.addEventListener('pageshow', function (e) { if (e.persisted) root.classList.remove('pt-out'); });

  /* ---------- Foto dei prodotti: dissolvenza al caricamento ---------- */
  $$('.prod-img, .cat-pack').forEach(function (img) {
    if (img.complete && img.naturalWidth) return;
    img.classList.add('img-fade');
    var done = function () { img.classList.add('is-loaded'); };
    img.addEventListener('load', done); img.addEventListener('error', done);
  });

  /* ---------- Card delle categorie: chevron per scorrere (mobile e tablet) ---------- */
  (function () {
    var track = $('[data-cat-track]'), prev = $('[data-cat-prev]'), next = $('[data-cat-next]');
    if (!track || !prev || !next) return;
    var step = function () { var li = track.querySelector('li'); return li ? li.getBoundingClientRect().width + parseFloat(getComputedStyle(track).columnGap || 16) : track.clientWidth * .8; };
    var update = function () {
      var max = track.scrollWidth - track.clientWidth - 2;
      prev.disabled = track.scrollLeft <= 2;
      next.disabled = track.scrollLeft >= max;
    };
    prev.addEventListener('click', function () { track.scrollBy({ left: -step(), behavior: reduced ? 'auto' : 'smooth' }); });
    next.addEventListener('click', function () { track.scrollBy({ left: step(), behavior: reduced ? 'auto' : 'smooth' }); });
    track.addEventListener('scroll', update, { passive: true });
    window.addEventListener('resize', update);
    update();
  })();

  /* ---------- Pillole delle categorie: su mobile la fila scorre fino alla pillola attiva ---------- */
  $$('.chip-row').forEach(function (row) {
    var on = $('[aria-current="page"]', row);
    if (on && row.scrollWidth > row.clientWidth) row.scrollLeft = on.offsetLeft - (row.clientWidth - on.offsetWidth) / 2;
  });

  /* ---------- Filtri della pagina "Tutti i prodotti" (demo: su WooCommerce le pillole portano alle pagine di categoria) ---------- */
  var filters = $('[data-filters]'), prodGrid = $('[data-prod-grid]');
  if (filters && prodGrid) {
    var countEl = $('[data-count]');
    var applyFilter = function (cat) {
      var n = 0;
      $$('.prod-card', prodGrid).forEach(function (c) { var show = cat === 'all' || c.dataset.cat === cat; c.hidden = !show; if (show) n++; });
      $$('[data-filter]', filters).forEach(function (a) { if (a.dataset.filter === cat) a.setAttribute('aria-current', 'page'); else a.removeAttribute('aria-current'); });
      if (countEl) countEl.textContent = n;
      // la hero segue il filtro: titolo, testo, percorso e titolo della scheda
      var chip = $('[data-filter="' + cat + '"]', filters);
      var hTitle = $('[data-hero-title]'), hIntro = $('[data-hero-intro]'), hCrumb = $('[data-hero-crumb]');
      if (chip && hTitle && hTitle.textContent !== chip.dataset.title) {
        var swap = function () {
          hTitle.textContent = chip.dataset.title;
          if (hIntro) hIntro.textContent = chip.dataset.intro;
          if (hCrumb) hCrumb.textContent = chip.dataset.title;
        };
        document.title = chip.dataset.title + ' · Perla Detersivi';
        if (hasGsap && !reduced) {
          gsap.to([hTitle, hIntro], { opacity: 0, y: -8, duration: .2, ease: 'power1.in', onComplete: function () {
            swap(); gsap.fromTo([hTitle, hIntro], { opacity: 0, y: 10 }, { opacity: 1, y: 0, duration: .45, stagger: .06, ease: 'power2.out' });
          } });
        } else swap();
      }
      if (hasGsap && !reduced) gsap.fromTo($$('.prod-card:not([hidden])', prodGrid), { y: 16, opacity: 0 }, { y: 0, opacity: 1, duration: .5, stagger: .025, ease: 'power2.out', clearProps: 'all' });
    };
    $$('[data-filter]', filters).forEach(function (a) {
      a.addEventListener('click', function (e) {
        e.preventDefault();
        applyFilter(a.dataset.filter);
        history.replaceState(null, '', a.dataset.filter === 'all' ? location.pathname : '#' + a.dataset.filter);
      });
    });
    var h = location.hash.slice(1);
    if (h && $('[data-filter="' + h + '"]', filters)) applyFilter(h);
  }

  /* ---------- Quantità (pagina prodotto) ---------- */
  $$('[data-qty]').forEach(function (wrap) {
    var input = $('input', wrap);
    $$('[data-step]', wrap).forEach(function (b) {
      b.addEventListener('click', function () {
        var v = Math.min(99, Math.max(1, (+input.value || 1) + (+b.dataset.step)));
        input.value = v;
      });
    });
  });

  /* ---------- Galleria prodotto ---------- */
  var mainImg = $('[data-gallery-main]');
  if (mainImg) $$('[data-thumb]').forEach(function (b, _, all) {
    b.addEventListener('click', function () {
      all.forEach(function (o) {
        var on = o === b;
        o.setAttribute('aria-pressed', on);
        o.classList.toggle('ring-navy-800', on);
        o.classList.toggle('ring-transparent', !on);
      });
      mainImg.style.opacity = 0;
      setTimeout(function () {
        mainImg.src = b.dataset.thumb; mainImg.alt = b.dataset.alt;
        mainImg.style.opacity = 1;
      }, 200);
    });
  });

  /* ---------- Barra acquisto fissa (mobile) ---------- */
  var sticky = $('[data-sticky-buy]'), buyForm = $('[data-product-form]');
  if (sticky && buyForm && 'IntersectionObserver' in window) {
    new IntersectionObserver(function (entries) {
      var e = entries[0];
      sticky.dataset.show = (!e.isIntersecting && e.boundingClientRect.top < 0) ? 'true' : 'false';
    }).observe(buyForm);
  }

  /* ---------- Moduli: validazione accessibile ---------- */
  var validate = function (form) {
    var ok = true;
    $$('input, select, textarea', form).forEach(function (f) {
      var bad = !f.checkValidity();
      f.setAttribute('aria-invalid', bad ? 'true' : 'false');
      var holder = f.closest('.field');
      var msg = holder && $('.field-error', holder);
      if (holder && bad && !msg) {
        msg = document.createElement('p');
        msg.className = 'field-error';
        msg.id = (f.id || f.name) + '-err';
        holder.appendChild(msg);
        f.setAttribute('aria-describedby', msg.id);
      }
      if (msg) msg.textContent = bad ? (f.validity.valueMissing ? 'Campo obbligatorio.' : f.type === 'email' ? 'Controlla l’indirizzo email.' : f.name === 'piva' ? 'La partita IVA ha 11 cifre.' : 'Controlla questo campo.') : '';
      if (bad && ok) { f.focus(); ok = false; }
    });
    return ok;
  };
  var nl = $('[data-newsletter]');
  if (nl) nl.addEventListener('submit', function (e) {
    e.preventDefault();
    var status = $('#nl-msg');
    var email = $('input[type=email]', nl), privacy = $('input[name=privacy]', nl);
    email.setAttribute('aria-invalid', !email.checkValidity());
    if (!email.checkValidity()) { status.textContent = 'Inserisci un indirizzo email valido.'; email.focus(); return; }
    if (!privacy.checked) { status.textContent = 'Per iscriverti serve il consenso alla privacy.'; privacy.focus(); return; }
    status.textContent = 'Benvenuta tra le Fatine del Pulito! Controlla la tua email.';
    nl.reset();
  });
  var b2b = $('[data-b2b-form]');
  if (b2b) b2b.addEventListener('submit', function (e) {
    e.preventDefault();
    var status = $('[data-form-status]', b2b);
    if (!validate(b2b)) { status.className = 'text-sm font-semibold text-perla-red-dark'; status.textContent = 'Controlla i campi evidenziati.'; return; }
    status.className = 'text-sm font-semibold text-cand';
    status.textContent = 'Richiesta inviata: ti ricontattiamo entro 2 giorni lavorativi.';
    b2b.reset();
  });

  /* ---------- Prima / Con Perla (tempi di pulizia) ---------- */
  var timer = $('[data-timer]');
  if (timer) {
    var rows = $$('[data-timer-rows] li', timer);
    var tabs = $$('[data-timer-mode]', timer);
    var max = Math.max.apply(null, rows.map(function (r) { return +r.dataset.before; }));
    var totalEl = $('[data-total]', timer);
    var setMode = function (mode, instant) {
      tabs.forEach(function (t) { t.setAttribute('aria-selected', t.dataset.timerMode === mode); });
      var total = 0;
      rows.forEach(function (r) {
        var v = +r.dataset[mode]; total += v;
        var bar = $('[data-bar]', r), num = $('[data-min]', r);
        if (hasGsap && !instant && !reduced) {
          gsap.to(bar, { scaleX: v / max, duration: .9, ease: 'expo.out' });
          var o = { v: +num.textContent };
          gsap.to(o, { v: v, duration: .9, ease: 'expo.out', onUpdate: function () { num.textContent = Math.round(o.v); } });
        } else { bar.style.transform = 'scaleX(' + v / max + ')'; num.textContent = v; }
      });
      if (hasGsap && !instant && !reduced) {
        var o2 = { v: +totalEl.textContent };
        gsap.to(o2, { v: total, duration: .9, ease: 'expo.out', onUpdate: function () { totalEl.textContent = Math.round(o2.v); } });
      } else totalEl.textContent = total;
    };
    tabs.forEach(function (t) { t.addEventListener('click', function () { setMode(t.dataset.timerMode); }); });
    setMode('before', true);
    if (hasGsap && !reduced) {
      rows.forEach(function (r) { $('[data-bar]', r).style.transform = 'scaleX(0)'; });
      ScrollTrigger.create({
        trigger: timer, start: 'top 70%', once: true,
        onEnter: function () {
          setMode('before');
          gsap.delayedCall(1.6, function () { setMode('after'); });
        }
      });
    }
  }

  /* ---------- Slider della hero: chevron, pallini, frecce da tastiera, autoplay ---------- */
  var heroSlider = $('[data-hero-slider]');
  if (heroSlider) {
    var slides = $$('[data-hero-slide]', heroSlider);
    var dots = $$('.hero-dot', heroSlider);
    var current = 0, timer = null, DELAY = 7000;
    var go = function (n, user) {
      n = (n + slides.length) % slides.length;
      if (n === current) return;
      slides[current].classList.remove('is-active');
      dots[current].classList.remove('is-active'); dots[current].removeAttribute('aria-current');
      current = n;
      slides[n].classList.add('is-active');
      dots[n].classList.add('is-active'); dots[n].setAttribute('aria-current', 'true');
      if (hasGsap && !reduced) {
        gsap.fromTo($$('[data-split], [data-reveal]', slides[n]), { y: 26, opacity: 0 }, { y: 0, opacity: 1, duration: .9, ease: 'expo.out', stagger: .08, delay: .15, overwrite: true });
        var vis = $('[data-hero-banner]', slides[n]);
        if (vis) gsap.fromTo(vis, { scale: 1.05 }, { scale: 1, duration: 1.6, ease: 'expo.out' });
      }
      if (user) restart();
    };
    var restart = function () {
      clearInterval(timer);
      if (!reduced) timer = setInterval(function () { go(current + 1); }, DELAY);
    };
    $('[data-hero-prev]', heroSlider).addEventListener('click', function () { go(current - 1, true); });
    $('[data-hero-next]', heroSlider).addEventListener('click', function () { go(current + 1, true); });
    dots.forEach(function (d, i) { d.addEventListener('click', function () { go(i, true); }); });
    heroSlider.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowLeft') go(current - 1, true);
      if (e.key === 'ArrowRight') go(current + 1, true);
    });
    heroSlider.addEventListener('mouseenter', function () { clearInterval(timer); });
    heroSlider.addEventListener('mouseleave', restart);
    heroSlider.addEventListener('focusin', function () { clearInterval(timer); });
    // swipe su mobile
    var x0 = null;
    heroSlider.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
    heroSlider.addEventListener('touchend', function (e) {
      if (x0 === null) return;
      var dx = e.changedTouches[0].clientX - x0; x0 = null;
      if (Math.abs(dx) > 50) go(current + (dx < 0 ? 1 : -1), true);
    });
    whenReady(restart);
  }

  if (!hasGsap || reduced) return;

  /* ====================== Animazioni GSAP ====================== */

  // Titoli a righe: entrano dal basso con sfocatura
  var heroIntro = [];
  var intro = function (tw) { tw.pause(); heroIntro.push(tw); };
  $$('[data-split]').forEach(function (line, i) {
    var inHero = line.closest('#hero, [data-product-hero]');
    var tw = gsap.from(line, {
      yPercent: 60, opacity: 0, filter: 'blur(10px)', duration: 1.2, ease: 'expo.out', delay: (i % 2) * 0.12,
      scrollTrigger: inHero ? null : { trigger: line, start: 'top 88%' }
    });
    if (inHero) intro(tw);
  });

  $$('[data-reveal]').forEach(function (el, i) {
    var inHero = el.closest('#hero, [data-product-hero]');
    var tw = gsap.from(el, {
      y: 28, opacity: 0, duration: 1, ease: 'expo.out', delay: inHero ? 0.35 + i * 0.1 : 0,
      scrollTrigger: inHero ? null : { trigger: el, start: 'top 90%' }
    });
    if (inHero) intro(tw);
  });

  // Hero: il banner entra con un leggero zoom e scorre più lento del contenuto
  $$('[data-hero-banner]').forEach(function (banner, i) {
    if (i === 0) intro(gsap.from(banner, { scale: 1.08, duration: 2.2, ease: 'expo.out' }));
    // parallax solo su desktop: su mobile e tablet la foto e la sua sfumatura restano ferme (Francesco, 07/12)
    if (window.matchMedia('(min-width: 1024px)').matches) gsap.to(banner, { yPercent: 8, ease: 'none', scrollTrigger: { trigger: banner, start: 'top top', end: 'bottom top', scrub: true } });
  });

  // Hero: pack e fatina
  var pack = $('[data-hero-pack]'), fairy = $('[data-hero-fairy]'), stage = $('[data-hero-stage]');
  if (pack) {
    intro(gsap.from(pack, { y: 90, scale: .92, opacity: 0, duration: 1.4, ease: 'expo.out', delay: .15 }));
    gsap.to(pack, { yPercent: -10, ease: 'none', scrollTrigger: { trigger: stage, start: 'top top', end: 'bottom top', scrub: true } });
  }
  if (fairy) {
    intro(gsap.timeline({ delay: .5 })
      .from(fairy, { x: 160, y: -120, rotate: 25, scale: .6, opacity: 0, duration: 1.6, ease: 'expo.out' })
      .to(fairy, { y: -16, rotate: -3, duration: 2.6, ease: 'sine.inOut', yoyo: true, repeat: -1 }));
    gsap.to(fairy, { yPercent: -45, xPercent: 12, ease: 'none', scrollTrigger: { trigger: stage, start: 'top top', end: 'bottom top', scrub: true } });
  }
  whenReady(function () { heroIntro.forEach(function (tw) { tw.play(0); }); });

  $$('[data-depth]').forEach(function (el) {
    var d = +el.dataset.depth;
    gsap.to(el, { y: -160 * d, ease: 'none', scrollTrigger: { trigger: el.closest('section'), start: 'top top', end: 'bottom top', scrub: true } });
  });

  // Stelle nell'hero (generate)
  var stars = $('[data-stars]');
  if (stars) {
    var frag = document.createDocumentFragment();
    for (var s = 0; s < 70; s++) {
      var st = document.createElement('span');
      var size = Math.random() < .85 ? 2 : 3;
      st.style.cssText = 'position:absolute;border-radius:9999px;background:#fff;width:' + size + 'px;height:' + size + 'px;left:' + (Math.random() * 100).toFixed(2) + '%;top:' + (Math.random() * 100).toFixed(2) + '%;opacity:' + (.2 + Math.random() * .6).toFixed(2);
      frag.appendChild(st);
      gsap.to(st, { opacity: .1, duration: 1 + Math.random() * 2.5, repeat: -1, yoyo: true, ease: 'sine.inOut', delay: Math.random() * 3 });
    }
    stars.appendChild(frag);
  }

  // Categorie: le card salgono una dopo l'altra
  var catCards = $$('[data-cat-card]');
  if (catCards.length) {
    gsap.from(catCards, { y: 50, opacity: 0, duration: 1.1, ease: 'expo.out', stagger: .08, scrollTrigger: { trigger: catCards[0].parentNode, start: 'top 82%' } });
  }

  // Kit: i pack salgono uno dopo l'altro, il fumetto rimbalza
  var kit = $('[data-kit-packs]');
  if (kit) {
    gsap.from($$('.kit-pack', kit), { y: 80, opacity: 0, duration: 1.1, ease: 'expo.out', stagger: .12, scrollTrigger: { trigger: kit, start: 'top 85%' } });
    gsap.from($$('.kit-plus', kit), { scale: 0, opacity: 0, duration: .7, ease: 'back.out(2.4)', stagger: .1, delay: .35, scrollTrigger: { trigger: kit, start: 'top 85%' } });
  }
  var bubble = $('[data-bubble]');
  if (bubble) gsap.from(bubble, { scale: .4, rotate: -12, opacity: 0, duration: .9, ease: 'back.out(2.2)', transformOrigin: '100% 100%', scrollTrigger: { trigger: bubble, start: 'top 85%' } });

  // Respira: la foto delle fibre resta ferma, senza parallax (Francesco, 07/12)

  // Sezione Perla: la mascotte sale dal basso, poi fluttua piano
  var perlaM = $('[data-perla-mascot]');
  if (perlaM) {
    // il fluttuare parte solo a entrata finita, altrimenti oscillerebbe partendo da y: 90
    gsap.from(perlaM, { y: 90, opacity: 0, duration: 1.3, ease: 'expo.out', scrollTrigger: { trigger: perlaM, start: 'top 85%' },
      onComplete: function () { if (!reduced) gsap.to(perlaM, { y: -12, duration: 2.6, ease: 'sine.inOut', yoyo: true, repeat: -1 }); } });
  }

  // Mascotte che saluta
  var mascot = $('[data-mascot]');
  if (mascot) gsap.fromTo(mascot, { rotate: -4 }, { rotate: 4, duration: 1.6, ease: 'sine.inOut', yoyo: true, repeat: -1, transformOrigin: '50% 90%' });

  // Storia: contatore 75 e perle della linea del tempo
  $$('[data-count-to]').forEach(function (el) {
    var o = { v: 0 }, to = +el.dataset.countTo;
    gsap.to(o, { v: to, duration: 2, ease: 'expo.out', scrollTrigger: { trigger: el, start: 'top 85%' }, onUpdate: function () { el.textContent = Math.round(o.v); } });
  });
  $$('[data-tl-item]').forEach(function (item) {
    gsap.from(item, { x: 30, opacity: 0, duration: 1, ease: 'expo.out', scrollTrigger: { trigger: item, start: 'top 82%' } });
    gsap.from($('.pearl', item), { scale: 0, duration: .8, ease: 'back.out(3)', scrollTrigger: { trigger: item, start: 'top 82%' } });
  });

  // Pagina prodotto: galleria e note olfattive
  // fatina di Incanto Stellato: entra dal basso, poi fluttua piano
  var fairy = $('[data-fairy]');
  if (fairy) gsap.from(fairy, { y: 60, opacity: 0, duration: 1.2, ease: 'expo.out', scrollTrigger: { trigger: fairy, start: 'top 85%' },
    onComplete: function () { gsap.to(fairy, { y: -12, duration: 2.6, ease: 'sine.inOut', repeat: -1, yoyo: true }); } });
  $$('[data-notes] li').forEach(function (li, i) {
    gsap.from(li, { y: 40, opacity: 0, duration: 1, ease: 'expo.out', delay: i * .1, scrollTrigger: { trigger: li.parentElement, start: 'top 85%' } });
  });
})();
