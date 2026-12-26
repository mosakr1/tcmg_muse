/* tcmg-nav.js - opens the login page inside the page he is on, without reloading the site.
   Only <main> is replaced: the bar, the drawer and the footer stay exactly as they are.
   The form itself is untouched - it still posts to /login like a normal page. */
(function () {
  'use strict';

  var LOGIN = '/login';
  var REF_NAV = 'nav.Nav_nav__o8sSc';

  var pageState = {};    // url key -> {main, scroll, title} of the page we left
  var addedByUrl = {};   // url key -> [nodes] we put in <head>/<body> for that page
  var busy = false;

  function key(url) {
    try {
      var u = new URL(url, location.href);
      return u.pathname.replace(/\/+$/, '') + u.search;
    } catch (e) { return ''; }
  }
  function here() { return key(location.href); }

  function isLoginLink(a) {
    if (!a || !a.getAttribute) return false;
    var t = a.getAttribute('target');
    if (t && t !== '_self') return false;
    if (a.hasAttribute('download')) return false;
    var href = a.getAttribute('href');
    if (!href || href.charAt(0) === '#') return false;
    var u;
    try { u = new URL(href, location.href); } catch (e) { return false; }
    if (u.origin !== location.origin) return false;
    return false; // login loads as a full page (instant swap broke its layout)
  }

  /* the swap only makes sense where the bar and the footer are the same ones the login page uses */
  function sameChrome() {
    return !!(document.querySelector(REF_NAV) && document.querySelector('main'));
  }

  function closeDrawer() {
    var older = document.querySelector('.drawer.open');
    if (older) {
      older.classList.remove('open');
      older.setAttribute('aria-hidden', 'true');
      document.body.classList.remove('nav-open', 'menu-open', 'drawer-open');
      var opener = document.getElementById('menuOpen');
      if (opener) opener.setAttribute('aria-expanded', 'false');
    }
    var menu = document.getElementById('tcmgMobileMenu');
    if (!menu || !menu.classList.contains('open')) return;
    var btn = document.querySelector(REF_NAV + ' button[aria-label="القائمة"]');
    if (btn) { btn.click(); return; }
    menu.classList.remove('open');
    menu.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('tcmg-menu-open');
    document.documentElement.classList.remove('tcmg-scroll-lock');
    document.body.classList.remove('tcmg-scroll-lock');
  }

  function haveStylesheet(href) {
    var links = document.querySelectorAll('link[rel~="stylesheet"]');
    for (var i = 0; i < links.length; i++) { if (links[i].href === href) return true; }
    return false;
  }

  /* the login page carries its own stylesheet and inline <style>: bring in what is missing */
  function addPageAssets(doc, baseUrl) {
    var nodes = [], waits = [];
    var links = doc.querySelectorAll('link[rel~="stylesheet"]');
    for (var i = 0; i < links.length; i++) {
      var href = links[i].getAttribute('href');
      if (!href) continue;
      var abs;
      try { abs = new URL(href, baseUrl).href; } catch (e) { continue; }
      if (haveStylesheet(abs)) continue;
      var nl = document.createElement('link');
      nl.rel = 'stylesheet';
      nl.href = abs;
      nl.setAttribute('data-tcmg-nav', '1');
      nodes.push(nl);
      waits.push((function (node) {
        return new Promise(function (res) {
          node.onload = res;
          node.onerror = res;
          setTimeout(res, 2500);
          document.head.appendChild(node);
        });
      })(nl));
    }
    var have = [];
    var styles = document.querySelectorAll('style');
    for (var j = 0; j < styles.length; j++) have.push(styles[j].textContent.replace(/\s+/g, ' ').trim());
    var news = doc.querySelectorAll('style');
    for (var k = 0; k < news.length; k++) {
      var css = news[k].textContent.replace(/\s+/g, ' ').trim();
      if (!css || have.indexOf(css) !== -1) continue;
      var ns = document.createElement('style');
      ns.setAttribute('data-tcmg-nav', '1');
      ns.textContent = news[k].textContent;
      document.head.appendChild(ns);
      nodes.push(ns);
      have.push(css);
    }
    return { nodes: nodes, waits: waits };
  }

  /* run inline scripts the new page needs (the show-password toggle), once each */
  function runNewScripts(doc) {
    var mine = [], out = [];
    var scripts = document.querySelectorAll('script');
    for (var i = 0; i < scripts.length; i++) mine.push(scripts[i].textContent.replace(/\s+/g, ' ').trim());
    var all = doc.querySelectorAll('script');
    for (var j = 0; j < all.length; j++) {
      var s = all[j];
      if (s.src) continue;
      var code = s.textContent.replace(/\s+/g, ' ').trim();
      if (!code || mine.indexOf(code) !== -1) continue;
      var el = document.createElement('script');
      el.setAttribute('data-tcmg-nav', '1');
      el.textContent = s.textContent;
      var origAdd = document.addEventListener;
      document.addEventListener = function (type, fn, opts) {
        if (type === 'DOMContentLoaded' && typeof fn === 'function') {
          try { fn.call(document, new Event('DOMContentLoaded')); } catch (e) {}
          return;
        }
        return origAdd.call(document, type, fn, opts);
      };
      try { document.body.appendChild(el); } finally { document.addEventListener = origAdd; }
      mine.push(code);
      out.push(el);
    }
    return out;
  }

  function dropOthers(keep) {
    for (var u in addedByUrl) {
      if (!addedByUrl.hasOwnProperty(u) || u === keep) continue;
      var list = addedByUrl[u];
      for (var i = 0; i < list.length; i++) {
        if (list[i] && list[i].parentNode) list[i].parentNode.removeChild(list[i]);
      }
      delete addedByUrl[u];
    }
  }

  function bodyContent(doc) {
    var out = [];
    Array.prototype.forEach.call(doc.body.childNodes, function (n) {
      if (n.nodeType === 1 && (n.tagName === 'SCRIPT' || n.tagName === 'LINK')) return;
      out.push(n);
    });
    return out;
  }

  function clearContent() {
    Array.prototype.forEach.call(Array.prototype.slice.call(document.body.childNodes), function (n) {
      if (n.nodeType === 1 && (n.tagName === 'SCRIPT' || n.hasAttribute('data-tcmg-nav'))) return;
      document.body.removeChild(n);
    });
  }


  function sheetHrefs() {
    return Array.prototype.map.call(document.querySelectorAll('link[rel~="stylesheet"]:not([data-tcmg-nav])'),
      function (l) { return l.href; });
  }
  function styleTexts() {
    return Array.prototype.map.call(document.querySelectorAll('style:not([data-tcmg-nav])'),
      function (s) { return s.textContent.replace(/\s+/g, ' ').trim(); });
  }
  /* a page from the other layout brings its own stylesheets; the ones belonging to the page we
     are leaving have to go, or the two layouts fight over the same elements */
  function syncHead(doc, url) {
    var want = Array.prototype.map.call(doc.querySelectorAll('link[rel~="stylesheet"]'), function (l) {
      try { return new URL(l.getAttribute('href'), url).href; } catch (e) { return null; }
    }).filter(Boolean);
    var wantStyle = Array.prototype.map.call(doc.querySelectorAll('style'), function (s) {
      return s.textContent.replace(/\s+/g, ' ').trim();
    });
    var waits = [];
    Array.prototype.forEach.call(document.querySelectorAll('link[rel~="stylesheet"]:not([data-tcmg-nav])'), function (l) {
      if (want.indexOf(l.href) === -1) l.parentNode.removeChild(l);
    });
    want.forEach(function (href) {
      if (haveStylesheet(href)) return;
      var nl = document.createElement('link');
      nl.rel = 'stylesheet'; nl.href = href;
      waits.push((function (node) {
        return new Promise(function (res) { node.onload = res; node.onerror = res; setTimeout(res, 2500); document.head.appendChild(node); });
      })(nl));
    });
    Array.prototype.forEach.call(document.querySelectorAll('style:not([data-tcmg-nav])'), function (st) {
      if (wantStyle.indexOf(st.textContent.replace(/\s+/g, ' ').trim()) === -1) st.parentNode.removeChild(st);
    });
    wantStyle.forEach(function (css) {
      var have = Array.prototype.some.call(document.querySelectorAll('style:not([data-tcmg-nav])'),
        function (st) { return st.textContent.replace(/\s+/g, ' ').trim() === css; });
      if (have) return;
      var ns = document.createElement('style'); ns.textContent = css; document.head.appendChild(ns);
    });
    return waits;
  }

  function swap(html, url, opts) {
    var doc = new DOMParser().parseFromString(html, 'text/html');
    var newMain = doc.querySelector('main');
    var curMain = document.querySelector('main');
    var mode = (newMain && curMain) ? 'main' : 'full';
    /* a page built on the older layout has no <main> and its own stylesheets; swapping it into
       this bar would mix two designs, so it gets a normal load until it is rebuilt */
    if (mode === 'full') { window.location.href = url; return; }

    var prevKey = here();
    var prevScroll = window.scrollY || window.pageYOffset || 0;
    var prevTitle = document.title;
    var k = key(url);

    var assets = addPageAssets(doc, url);
    Promise.all(assets.waits).then(function () {
      var inserted = null;
      if (mode === 'main') {
        pageState[prevKey] = { mode: 'main', main: curMain, scroll: prevScroll, title: prevTitle };
        jumpTo(opts.scroll || 0);
        inserted = document.importNode(newMain, true);
        curMain.parentNode.replaceChild(inserted, curMain);
      } else {
        var old = [];
        Array.prototype.forEach.call(Array.prototype.slice.call(document.body.childNodes), function (n) {
          if (n.nodeType === 1 && (n.tagName === 'SCRIPT' || n.hasAttribute('data-tcmg-nav'))) return;
          old.push(n);
        });
        pageState[prevKey] = { mode: 'full', nodes: old, scroll: prevScroll, title: prevTitle,
          sheets: sheetHrefs(), styles: styleTexts() };
        var headWaits = syncHead(doc, url);
        if (headWaits.length) { /* stylesheets resolve on their own */ }
        clearContent();
        bodyContent(doc).forEach(function (n) { document.body.appendChild(document.importNode(n, true)); });
        inserted = document.body;
      }
      if (doc.title) document.title = doc.title;

      addedByUrl[k] = (addedByUrl[k] || []).concat(assets.nodes, runNewScripts(doc));
      dropOthers(k);

      if (opts.push !== false) {
        history.replaceState({ tcmgNav: 1, url: location.href, scroll: prevScroll }, '', location.href);
        history.pushState({ tcmgNav: 1, url: url, scroll: 0 }, '', url);
      }
      jumpTo(opts.scroll || 0);
      try { initChrome(); } catch (e) {}
      /* a link like /legal-services#companies must land on the section, not the top */
      var hash = '';
      try { hash = new URL(url).hash; } catch (e) {}
      if (hash && hash.length > 1) {
        var target = document.getElementById(decodeURIComponent(hash.slice(1)));
        if (target) {
          if (target.style && target.style.display === 'none') target.style.display = '';
          try { target.scrollIntoView({ block: 'start', behavior: 'instant' }); }
          catch (e) { try { target.scrollIntoView({ block: 'start', behavior: 'auto' }); } catch (_) { target.scrollIntoView(); } }
        }
      }
      try { document.dispatchEvent(new Event('DOMContentLoaded')); } catch (e) {}
      try { document.dispatchEvent(new CustomEvent('tcmg:page', { detail: { url: url } })); } catch (e) {}
      if (!hash) jumpTo(opts.scroll || 0);
      if (opts.focus !== false && mode === 'main') {
        var field = inserted.querySelector('input:not([type="hidden"]), textarea, select');
        if (field) { try { field.focus({ preventScroll: true }); } catch (e) { field.focus(); } }
      }
    });
  }


  /* ---- route progress bar, exactly as the original (Next.js) site ----
     Reference CSS: .Nav_nav__o8sSc .route-progress{top:0;height:2px;width:100%;
     background:#fff;box-shadow:0 0 8px hsla(0,0%,100%,.6);transform-origin:left;
     transform:scaleX(0);opacity:0} [dir=rtl] origin right;
     .loading{opacity:1;transform:scaleX(.8);transition:transform 8s
     cubic-bezier(.1,.8,.2,1),opacity .2s}
     .done{opacity:0;transform:scaleX(1);transition:transform .25s ease-out,
     opacity .3s .2s}  Content itself swaps with no fade/slide in the original,
     the bar/footer persist, scroll jumps to top, back restores scroll. */
  var progressEl = null, progressTimer = 0;
  function progressBar() {
    var nav = document.querySelector(REF_NAV);
    if (!nav) return null;
    if (progressEl && progressEl.parentNode === nav) return progressEl;
    progressEl = nav.querySelector('.route-progress');
    if (!progressEl) {
      progressEl = document.createElement('span');
      progressEl.className = 'route-progress';
      progressEl.setAttribute('aria-hidden', 'true');
      nav.appendChild(progressEl);
    }
    var rtl = (nav.getAttribute('dir') || document.documentElement.getAttribute('dir') || '') === 'rtl';
    progressEl.style.cssText = 'position:absolute;top:0;left:0;height:2px;width:100%;background:#fff;' +
      'box-shadow:0 0 8px hsla(0,0%,100%,.6);pointer-events:none;z-index:60;' +
      'transform-origin:' + (rtl ? 'right' : 'left') + ';transform:scaleX(0);opacity:0;';
    if (getComputedStyle(nav).position === 'static') nav.style.position = 'relative';
    return progressEl;
  }
  function progressStart() {
    var el = progressBar(); if (!el) return;
    clearTimeout(progressTimer);
    el.classList.remove('done');
    el.style.transition = 'none'; el.style.transform = 'scaleX(0)'; el.style.opacity = '0';
    void el.offsetWidth;
    el.classList.add('loading');
    el.style.transition = 'transform 8s cubic-bezier(.1,.8,.2,1),opacity .2s';
    el.style.opacity = '1'; el.style.transform = 'scaleX(.8)';
  }
  function progressDone() {
    var el = progressBar(); if (!el) return;
    el.classList.remove('loading'); el.classList.add('done');
    el.style.transition = 'transform .25s ease-out,opacity .3s .2s';
    el.style.transform = 'scaleX(1)'; el.style.opacity = '0';
    clearTimeout(progressTimer);
    progressTimer = setTimeout(function () {
      el.classList.remove('done');
      el.style.transition = 'none'; el.style.transform = 'scaleX(0)';
    }, 600);
  }

  /* Next.js prefetches a page when its link is seen/hovered, so the swap is
     instant on click. Same here for the static public pages: fetch the HTML
     once, reuse it on click, drop it after use or after 30s. */
  var prefetchCache = {}, prefetchActive = 0, prefetchQueue = [];
  function prefetch(url) {
    var k = key(url);
    if (!k || k === here() || prefetchCache[k]) return;
    if (prefetchActive >= 2) { prefetchQueue.push(url); return; }
    prefetchActive++;
    prefetchCache[k] = fetch(url, { credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
      .then(function (r) { if (!r.ok) throw new Error('HTTP ' + r.status); return r.text(); })
      .catch(function () { delete prefetchCache[k]; return null; })
      .then(function (html) {
        prefetchActive--;
        var next = prefetchQueue.shift();
        if (next) prefetch(next);
        return html;
      });
    setTimeout(function () { delete prefetchCache[k]; }, 30000);
  }
  function prefetchLinks() {
    var seen = {};
    Array.prototype.forEach.call(document.querySelectorAll('a[href]'), function (a) {
      var u = internalTarget(a);
      if (!u || seen[key(u.href)]) return;
      seen[key(u.href)] = 1;
      var warm = function () { prefetch(u.href); };
      a.addEventListener('mouseenter', warm, { once: true });
      a.addEventListener('touchstart', warm, { once: true, passive: true });
      a.addEventListener('focus', warm, { once: true });
      if ('IntersectionObserver' in window && !a.__tcmgPrefetchObserved && a.closest(REF_NAV)) {
        a.__tcmgPrefetchObserved = true;
        new IntersectionObserver(function (entries, obs) {
          entries.forEach(function (en) { if (en.isIntersecting) { obs.disconnect(); warm(); } });
        }, { rootMargin: '200px' }).observe(a);
      }
    });
  }

  function load(url, opts) {
    if (busy) return;
    busy = true;
    var abs = new URL(url, location.href).href;
    progressStart();
    var cached = prefetchCache[key(abs)];
    delete prefetchCache[key(abs)];
    (cached || fetch(abs, {
      credentials: 'same-origin',
      redirect: 'follow',
      headers: { 'X-Requested-With': 'XMLHttpRequest' }
    }).then(function (r) {
      if (!r.ok) throw new Error('HTTP ' + r.status);
      return r.text();
    })).then(function (html) {
      if (!html) throw new Error('empty');
      swap(html, abs, opts || {});
      progressDone();
    }).catch(function () {
      window.location.href = abs;   // never leave him on a dead page
    }).then(function () { busy = false; });
  }

  function restore(k, scroll) {
    var c = pageState[k];
    if (!c) return false;
    if (c.mode === 'full') {
      clearContent();
      c.nodes.forEach(function (n) { document.body.appendChild(n); });
      /* the head belongs to the page we are coming back to */
      Array.prototype.forEach.call(document.querySelectorAll('link[rel~="stylesheet"]:not([data-tcmg-nav])'), function (l) {
        if (c.sheets && c.sheets.indexOf(l.href) === -1) l.parentNode.removeChild(l);
      });
      (c.sheets || []).forEach(function (href) {
        if (haveStylesheet(href)) return;
        var nl = document.createElement('link'); nl.rel = 'stylesheet'; nl.href = href; document.head.appendChild(nl);
      });
      Array.prototype.forEach.call(document.querySelectorAll('style:not([data-tcmg-nav])'), function (st) {
        if (c.styles && c.styles.indexOf(st.textContent.replace(/\s+/g, ' ').trim()) === -1) st.parentNode.removeChild(st);
      });
      (c.styles || []).forEach(function (css) {
        var have = Array.prototype.some.call(document.querySelectorAll('style:not([data-tcmg-nav])'),
          function (st) { return st.textContent.replace(/\s+/g, ' ').trim() === css; });
        if (!have) { var ns = document.createElement('style'); ns.textContent = css; document.head.appendChild(ns); }
      });
    } else {
      var curMain = document.querySelector('main');
      if (curMain && c.main && curMain !== c.main) curMain.parentNode.replaceChild(c.main, curMain);
    }
    document.title = c.title;
    dropOthers(k);
    try { initChrome(); } catch (e) {}
    jumpTo(typeof scroll === 'number' ? scroll : c.scroll);
    try { document.dispatchEvent(new CustomEvent('tcmg:page', { detail: { url: location.href } })); } catch (e) {}
    return true;
  }


  /* الانتقال بين الصفحات زي تحميل صفحة جديدة: ينزل على أول الصفحة فورًا
     من غير حركة السكرول الناعمة (html{scroll-behavior:smooth} كانت بتخلي
     الشاشة تتسحب من تحت لفوق) */
  function jumpTo(y) {
    var d = document.documentElement;
    var top = typeof y === 'number' ? y : 0;
    var prevHtml = d.style.scrollBehavior;
    var prevBody = document.body ? document.body.style.scrollBehavior : '';
    d.style.scrollBehavior = 'auto';
    if (document.body) document.body.style.scrollBehavior = 'auto';
    /* behavior:'instant' + direct scrollTop: restoring scroll-behavior in
       the same frame let the CSS smooth value animate the jump (the page
       visibly slid from the old scroll position to the top). Keep 'auto'
       until after the next paint, then restore smooth for in-page anchors. */
    try { window.scrollTo({ left: 0, top: top, behavior: 'instant' }); } catch (e) { window.scrollTo(0, top); }
    d.scrollTop = top;
    if (document.body) document.body.scrollTop = top;
    requestAnimationFrame(function () {
      requestAnimationFrame(function () {
        d.style.scrollBehavior = prevHtml;
        if (document.body) document.body.style.scrollBehavior = prevBody;
      });
    });
  }

  /* pages this site owns; anything else (the dashboard, the app) keeps a normal navigation */
  var PUBLIC_PATHS = ['/', '/about-us', '/legal-services', '/practices', '/sectors', '/our-professionals',
    '/foreign-investor', '/offices', '/join-us', '/internship', '/careers', '/protocol',
    '/privacy-policy', '/news-insights', '/legal-advice', '/ask-a-lawyer',
    '/power-of-attorney', '/establishing-companies', '/corporate', '/subscriptions',
    '/cookies', '/business-registration'];

  function isPublicPath(path) {
    /* EN pages live under /en with the same slugs; strip the prefix so
       instant nav works inside English too (locale-change links are still
       excluded in internalTarget, so chrome never mixes languages). */
    var p = path.replace(/^\/en(?=\/|$)/, '') || '/';
    if (PUBLIC_PATHS.indexOf(p) !== -1) return true;
    return /^\/post\/[a-z0-9-]+$/.test(p);
  }

  function internalTarget(a) {
    if (!a || !a.getAttribute) return null;
    var t = a.getAttribute('target');
    if (t && t !== '_self') return null;
    if (a.hasAttribute('download')) return null;
    var href = a.getAttribute('href');
    if (!href || href.charAt(0) === '#') return null;
    var u;
    try { u = new URL(href, location.href); } catch (e) { return null; }
    if (u.origin !== location.origin) return null;
    if (u.protocol !== 'http:' && u.protocol !== 'https:') return null;
    var path = u.pathname.replace(/\/+$/, '') || '/';
    /* Language switch = full page load. Swapping only <main> across locales
       leaves the other language's header/footer/dir/CSS around the new
       content (mixed Arabic/English page). */
    var curEn = /^\/en(\/|$)/.test(location.pathname);
    var tgtEn = /^\/en(\/|$)/.test(path);
    if (curEn !== tgtEn) return null;
    if (!isPublicPath(path)) return null;
    /* an anchor on the page we are already on is left to the browser */
    if (u.hash && path === (location.pathname.replace(/\/+$/, '') || '/')) return null;
    return u;
  }

  document.addEventListener('click', function (e) {
    if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
    var a = e.target && e.target.closest ? e.target.closest('a[href]') : null;
    if (!a) return;
    var u = internalTarget(a);
    if (!u) {
      try {
        var fu = new URL(a.getAttribute('href'), location.href);
        if (fu.origin === location.origin && fu.pathname !== location.pathname) progressStart();
      } catch (err) {}
      return;
    }
    if (key(u.href) === here()) {             // already there: just close the drawer
      e.preventDefault(); closeDrawer(); return;
    }
    /* pages built in the new design share this bar, so only the content swaps.
       The older inner pages still carry their own layout and load normally for now. */
    if (!sameChrome()) return;
    e.preventDefault();
    closeDrawer();
    load(u.href, { push: true });
  }, false);

  window.addEventListener('popstate', function (e) {
    var st = e.state;
    if (!st || !st.tcmgNav || !st.url) return;
    /* back/forward across a language switch must reload, not swap <main> */
    try {
      var stEn = /^\/en(\/|$)/.test(new URL(st.url, location.href).pathname);
      var curEn = /^\/en(\/|$)/.test(location.pathname);
      if (stEn !== curEn) { window.location.href = st.url; return; }
    } catch (err) {}
    var k = key(st.url);
    if (pageState[k]) { progressStart(); restore(k, typeof st.scroll === 'number' ? st.scroll : pageState[k].scroll); progressDone(); return; }
    load(st.url, { push: false, scroll: st.scroll || 0, focus: false });
  });

  /* ---- the white underline under the top bar (every public page) ----
     The bar lives outside <main>, so it survives an instant swap. Every pass
     therefore recomputes the mark from the CURRENT path at call time. The old
     version captured the path once in a closure and bound the listeners
     (mouseleave / resize / observers / timers) to that first closure, so after
     navigating inside the site those listeners kept pulling the underline back
     under the page the site was first opened on until a refresh. Listeners are
     now bound once but always call the latest sync, and sync reads
     location.pathname fresh, so no stale page can ever win. */
  function navUnderline() {
    var refBar = document.querySelector('nav.Nav_nav__o8sSc');
    var menu = refBar ? refBar.querySelector('.Nav_menu__wS9Y3') : null;
    var host = menu || document.querySelector('.navlinks');
    if (!host) return;
    var ind = menu ? menu.querySelector('.Nav_indicator__lIdmm') : host.querySelector('.tcmg-nav-underline');
    if (!ind) {
      ind = document.createElement('span');
      ind.className = 'tcmg-nav-underline';
      ind.setAttribute('aria-hidden', 'true');
      if (getComputedStyle(host).position === 'static') host.style.position = 'relative';
      ind.style.cssText = 'position:absolute;left:0;height:1.5px;border-radius:2px;background:#fff;' +
        'pointer-events:none;opacity:0;transition:transform .35s cubic-bezier(.22,1,.36,1),' +
        'width .35s cubic-bezier(.22,1,.36,1),opacity .25s;';
      host.appendChild(ind);
    }
    function currentPath() { return location.pathname.replace(/\/+$/, '') || '/'; }
    function links() { return Array.prototype.slice.call(host.querySelectorAll('a')); }
    function place(a, instant) {
      var hr = host.getBoundingClientRect(), r = a.getBoundingClientRect();
      if (!hr.width || !r.width) { ind.style.opacity = '0'; return; }
      if (instant) ind.style.transition = 'none';
      ind.style.transform = 'translateX(' + (r.left - hr.left) + 'px)';
      ind.style.width = r.width + 'px';
      if (!menu) ind.style.top = (r.bottom - hr.top + 8) + 'px';
      ind.style.opacity = '1';
      if (instant) { void ind.offsetWidth; ind.style.transition = ''; }
    }
    function sync(instant) {
      var here = currentPath();
      var items = links();
      items.forEach(function (a) {
        a.classList.remove('Nav_active__efpfw');
        if (a.getAttribute('aria-current') === 'page') a.removeAttribute('aria-current');
      });
      /* an article belongs to the articles section; home (ar/en) gets no mark */
      var target = here;
      if (/^\/post\//.test(here)) target = '/news-insights';
      else if (/^\/en\/post\//.test(here)) target = '/en/news-insights';
      var match = null;
      if (here !== '/' && here !== '/en') {
        items.forEach(function (a) {
          if (match) return;
          var h = a.getAttribute('href') || '';
          if (!h || h.charAt(0) === '#' || h.indexOf('#') > -1) return;
          var u; try { u = new URL(h, location.href); } catch (e) { return; }
          if ((u.pathname.replace(/\/+$/, '') || '/') === target) {
            a.classList.add('Nav_active__efpfw');
            a.setAttribute('aria-current', 'page');
            match = a;
          }
        });
      }
      if (document.body.classList.contains('tcmg-bar-searchopen')) { ind.style.opacity = '0'; return; }
      if (match) place(match, instant); else ind.style.opacity = '0';
    }
    /* listeners bound once per host, but they must never capture a page:
       they call whatever sync is current, and sync reads the live path */
    host.__tcmgUnderlineSync = sync;
    if (!host.__tcmgUnderline) {
      host.__tcmgUnderline = true;
      var run = function (instant) { if (host.__tcmgUnderlineSync) host.__tcmgUnderlineSync(instant); };
      var raf = 0;
      var runSoon = function () {
        if (raf) return;
        raf = window.requestAnimationFrame(function () { raf = 0; run(true); });
      };
      /* mousemove, not mouseover: a pointer that happens to rest over a bar item after a
         load or a back navigation must not pull the underline off the current page */
      host.addEventListener('mousemove', function (e) {
        var a = e.target && e.target.closest ? e.target.closest('a') : null;
        if (a && host.contains(a) && !document.body.classList.contains('tcmg-bar-searchopen')) place(a, false);
      });
      host.addEventListener('mouseleave', function () { run(false); });
      window.addEventListener('resize', runSoon);
      window.addEventListener('orientationchange', runSoon);
      if (menu) {
        var lastSearch = document.body.classList.contains('tcmg-bar-searchopen');
        new MutationObserver(function () {
          var now = document.body.classList.contains('tcmg-bar-searchopen');
          if (now !== lastSearch) { lastSearch = now; run(true); }
        }).observe(document.body, { attributes: true, attributeFilter: ['class'] });
      }
      /* the bar's geometry is not final at first paint: the webfont and the logo
         still shift the items, so re-place once those have settled */
      window.addEventListener('load', function () { run(true); }, { once: true });
      if (document.fonts && document.fonts.ready && document.fonts.ready.then) {
        document.fonts.ready.then(function () { try { run(true); } catch (e) {} });
      }
      if ('ResizeObserver' in window) {
        try { new ResizeObserver(runSoon).observe(host); } catch (e) {}
      }
    }
    /* place instantly on (re)entry so the line never slides in from the
       previous page's word or from the markup's placeholder position */
    sync(true);
    window.requestAnimationFrame(function () { sync(true); });
    window.setTimeout(function () { if (host.__tcmgUnderlineSync) host.__tcmgUnderlineSync(true); }, 260);
    window.setTimeout(function () { if (host.__tcmgUnderlineSync) host.__tcmgUnderlineSync(true); }, 1200);
  }

  /* ---- the drawer marks the page you are on ---- */
  function drawerActive() {
    var spans = document.querySelectorAll('.SideNav_sideLinks__sNw3G > span[data-href]');
    if (!spans.length) return;
    var here = location.pathname.replace(/\/+$/, '') || '/';
    Array.prototype.forEach.call(spans, function (sp) {
      var href = sp.getAttribute('data-href') || '';
      var u; try { u = new URL(href, location.href); } catch (e) { return; }
      var path = u.pathname.replace(/\/+$/, '') || '/';
      if (path === here && here !== '/') sp.classList.add('SideNav_active__q0x6r');
      else sp.classList.remove('SideNav_active__q0x6r');
    });
  }

  /* The header/overlay language switcher lives outside <main>, so instant
     navigation left its href pointing at the page the site was first opened
     on: switching language after browsing inside the site went back to that
     first page (usually the home page) instead of staying on the current
     page. Rebuild the switcher target from the current URL on every pass,
     mirroring the server-side LocalizeChrome mapping for articles. */
  var ARTICLE_MAP = {
    'b-ready-2026': 'b-ready-2026', 'bank-lawyer': 'commercial-lawyer',
    'corporate-lawyer-egypt': 'corporate-lawyer', 'establishing-a-company': 'corporate-lawyer',
    'establishing-a-company-in-saudi-arabia': null,
    'establishing-a-company-in-the-united-emirates': null,
    'establishment-of-a-limited-liability-company': 'corporate-lawyer',
    'financial-lawyer': 'commercial-lawyer', 'foreign-marriage-lawyer': null,
    'incorporation-of-a-joint-stock-company': 'corporate-lawyer',
    'incorporation-of-a-sole-proprietorship': 'corporate-lawyer',
    'intellectual-property-protection': 'commercial-lawyer',
    'international-arbitration-lawyer': 'arbitration-lawyer-in-egypt',
    'lawyer-in-egypt': 'lawyers-in-egypt', 'legal-consultant': 'international-lawyer-in-egypt',
    'trademark-registration': 'commercial-lawyer'
  };
  var EN_ARTICLE_MAP = {
    'arbitration-lawyer-in-egypt': 'international-arbitration-lawyer',
    'b-ready-2026': 'b-ready-2026', 'commercial-lawyer': 'bank-lawyer',
    'corporate-lawyer': 'corporate-lawyer-egypt',
    'international-lawyer-in-egypt': 'legal-consultant',
    'lawyers-in-egypt': 'lawyer-in-egypt',
    'mergers-and-acquisition': null, 'tcmg-settlement-misr-travel-sld': null
  };
  function langSwitchUrl() {
    var path = location.pathname.replace(/\/+$/, '') || '/';
    var qs = location.search || '';
    var m;
    if (/^\/en(\/|$)/.test(path)) {
      m = path.match(/^\/en\/post\/([a-z0-9-]+)$/);
      if (m && Object.prototype.hasOwnProperty.call(EN_ARTICLE_MAP, m[1])) {
        var ar = EN_ARTICLE_MAP[m[1]];
        return ar ? '/post/' + ar : '/news-insights';
      }
      return (path.replace(/^\/en/, '') || '/') + qs;
    }
    m = path.match(/^\/post\/([a-z0-9-]+)$/);
    if (m) {
      var en = ARTICLE_MAP[m[1]];
      return en ? '/en/post/' + en : '/en/news-insights';
    }
    return '/en' + (path === '/' ? '' : path) + qs;
  }
  function updateLangSwitcher() {
    var url = langSwitchUrl();
    var links = document.querySelectorAll('a.tcmg-lang, a.lang, a.tcmg-menu-lang');
    Array.prototype.forEach.call(links, function (a) {
      if (a.closest && a.closest('main')) return; // in-page switchers keep their own target
      a.setAttribute('href', url);
    });
    /* some page headers carry a plain <a href="...">EN / عربي</a> with no
       switcher class; catch those by their exact label outside <main> */
    Array.prototype.forEach.call(document.querySelectorAll('a[href]'), function (a) {
      if (a.closest && a.closest('main')) return;
      var label = (a.textContent || '').trim();
      if (label === 'EN' || label === 'عربي') a.setAttribute('href', url);
    });
  }

  function initChrome() {
    try { progressBar(); } catch (e) {}
    try { prefetchLinks(); } catch (e) {}
    try { navUnderline(); } catch (e) {}
    try { drawerActive(); } catch (e) {}
    try { updateLangSwitcher(); } catch (e) {}
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initChrome);
  else initChrome();
  /* a page restored from the back/forward cache keeps the DOM exactly as it was left,
     including an underline sitting under whatever was hovered on the way out */
  window.addEventListener('pageshow', function (e) {
    if (e.persisted) { try { initChrome(); } catch (err) {} }
  });
})();
document.addEventListener('click',function(e){
 var logo=e.target.closest('.Nav_logo__98dCe, .SideNav_logo__AAzFy');
 if(!logo) return;
 var home=document.documentElement.lang==='en'?'/en':'/';
 if(location.pathname===home||location.pathname===home.replace(/\/$/,'')){
   e.preventDefault(); window.scrollTo({top:0,behavior:'smooth'});
 }
});
