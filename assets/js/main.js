(function () {
  var doc = document.documentElement, body = document.body;
  var EN = (doc.lang || '').slice(0, 2) === 'en';
  var API = window.UCF || null; // PHP versiyada formlar serverə göndərilir
  var T = EN ? {
    sendErr: 'Something went wrong. Please try again or call us.',
    menuClose: 'Close menu', menuOpen: 'Open menu', subDone: 'Thank you, you are subscribed!',
    batch: 'batch', added: 'Added', add: 'Add to request', inReq: function (n) { return n + (n === 1 ? ' product' : ' products') + ' in your request.'; }, finish: 'Complete request'
  } : {
    sendErr: 'Xəta baş verdi. Yenidən cəhd edin və ya bizə zəng edin.',
    menuClose: 'Menyunu bağla', menuOpen: 'Menyunu aç', subDone: 'Təşəkkürlər, abunə oldunuz!',
    batch: 'partiya', added: 'Əlavə olundu', add: 'Sorğuya əlavə et', inReq: function (n) { return 'Sorğuda ' + n + ' məhsul.'; }, finish: 'Sorğunu tamamla'
  };

  /* Mobil menyu */
  var burger = document.getElementById('burger'), nav = document.getElementById('nav');
  function setMenu(open) {
    nav.classList.toggle('is-open', open);
    burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    burger.setAttribute('aria-label', open ? T.menuClose : T.menuOpen);
    body.style.overflow = open ? 'hidden' : '';
  }
  burger.addEventListener('click', function () { setMenu(!nav.classList.contains('is-open')); });
  nav.addEventListener('click', function (e) { if (e.target.closest('a')) setMenu(false); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setMenu(false); });
  window.matchMedia('(min-width: 961px)').addEventListener('change', function (m) { if (m.matches) setMenu(false); });

  /* Header kölgəsi + scroll zamanı hover söndürmə (hündürlük dəyişmir) */
  var hdr = document.querySelector('.hdr'), t = null, ticking = false;
  function onScroll() {
    if (!ticking) {
      requestAnimationFrame(function () { hdr.classList.toggle('is-stuck', window.scrollY > 8); ticking = false; });
      ticking = true;
    }
    if (!body.classList.contains('is-scrolling')) body.classList.add('is-scrolling');
    clearTimeout(t);
    t = setTimeout(function () { body.classList.remove('is-scrolling'); }, 150);
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  /* Görünəndə üzə çıxma */
  var rv = document.querySelectorAll('.rv');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    rv.forEach(function (el) {
      var sib = el.parentElement ? Array.prototype.indexOf.call(el.parentElement.children, el) : 0;
      el.style.transitionDelay = Math.min(sib, 5) * 70 + 'ms';
      io.observe(el);
    });
  } else {
    rv.forEach(function (el) { el.classList.add('in'); });
  }

  /* Rəqəmlərin sayılması */
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var nums = document.querySelectorAll('[data-count]');
  function count(el) {
    var end = +el.dataset.count, start = end > 1000 ? end - 120 : 0, d = 1400, t0 = null;
    function step(ts) {
      if (!t0) t0 = ts;
      var p = Math.min((ts - t0) / d, 1), e = 1 - Math.pow(1 - p, 3);
      el.textContent = Math.round(start + (end - start) * e);
      if (p < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
  }
  if (!reduce && 'IntersectionObserver' in window) {
    var cio = new IntersectionObserver(function (es) {
      es.forEach(function (en) { if (en.isIntersecting) { count(en.target); cio.unobserve(en.target); } });
    }, { threshold: 0.6 });
    nums.forEach(function (n) { cio.observe(n); });
  }

  /* Aktiv menyu bəndi */
  var links = Array.prototype.slice.call(nav.querySelectorAll('a[href^="#"]:not(.nav__cta-m)'));
  var map = {};
  links.forEach(function (a) { var s = document.querySelector(a.getAttribute('href')); if (s) map[s.id] = a; });
  if ('IntersectionObserver' in window) {
    var sio = new IntersectionObserver(function (es) {
      es.forEach(function (en) {
        if (en.isIntersecting) {
          links.forEach(function (a) { a.classList.remove('is-active'); });
          if (map[en.target.id]) map[en.target.id].classList.add('is-active');
        }
      });
    }, { rootMargin: '-45% 0px -50% 0px' });
    Object.keys(map).forEach(function (id) { sio.observe(document.getElementById(id)); });
  }

  /* Əməkdaşlıq forması (statik ön izləmədə yalnız təşəkkür mesajı göstərir) */
  function post(url, data) {
    return fetch(url, { method: 'POST', body: data, credentials: 'same-origin', headers: { 'X-Requested-With': 'fetch' } })
      .then(function (r) { return r.json().catch(function () { return { ok: false }; }); });
  }
  var form = document.getElementById('form');
  if (form) form.addEventListener('submit', function (e) {
    e.preventDefault();
    var ok = true;
    ['name', 'phone'].forEach(function (n) {
      var f = form.elements[n], bad = !f.value.trim();
      f.closest('.field').classList.toggle('is-err', bad);
      if (bad && ok) { f.focus(); ok = false; }
    });
    if (!ok) return;
    var btn = form.querySelector('button[type=submit]'), okEl = form.querySelector('.form__ok'), errEl = form.querySelector('.form__err');
    var done = function () { okEl.hidden = false; if (errEl) errEl.hidden = true; btn.disabled = true; };
    if (!API) { done(); return; }
    btn.disabled = true;
    post(API.send, new FormData(form)).then(function (res) {
      if (res.ok) { done(); form.reset(); return; }
      btn.disabled = false;
      if (errEl) { errEl.textContent = res.error || T.sendErr; errEl.hidden = false; }
    }).catch(function () {
      btn.disabled = false;
      if (errEl) { errEl.textContent = T.sendErr; errEl.hidden = false; }
    });
  });
  if (form) form.addEventListener('input', function (e) {
    var fld = e.target.closest('.field');
    if (fld) fld.classList.remove('is-err');
  });

  /* Abunə */
  var news = document.getElementById('news');
  if (news) news.addEventListener('submit', function (e) {
    e.preventDefault();
    var inp = news.querySelector('input[type=email]');
    if (!/^\S+@\S+\.\S+$/.test(inp.value)) { inp.focus(); return; }
    var fin = function () { news.classList.add('is-done'); inp.value = ''; inp.placeholder = T.subDone; };
    if (!API) { fin(); return; }
    post(API.sub, new FormData(news)).then(function (res) { if (res.ok) fin(); else inp.focus(); });
  });


  /* ===== Mənşət: rəng dünyaları ===== */
  (function () {
    var hero = document.getElementById('stage');
    if (!hero) return;
    var $ = function (s) { return hero.querySelectorAll(s); };
    var scenes = $('.scene'), shots = $('.shot'), words = $('.hero__word span'), groups = $('.flg'), sws = $('.sw__b'), drip = hero.querySelector('.hero__drip');
    var colors = Array.prototype.map.call(sws, function (b) { return b.dataset.bg || getComputedStyle(b).getPropertyValue('--c').trim(); });
    var names = Array.prototype.map.call(sws, function (b) { return b.getAttribute('aria-label'); });
    var reduceM = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var N = scenes.length, cur = 0, busy = false, timer = null, paused = false;
    var DUR = hero.dataset.autoplay !== undefined ? +hero.dataset.autoplay * 1000 : 6000;
    if (!N) return;
    words[0].classList.add('is-on'); groups[0].classList.add('is-on');

    function setOn(list, i, prev) {
      list.forEach(function (el, k) { el.classList.toggle('is-on', k === i); el.classList.toggle('is-out', k === prev); });
    }
    function go(i) {
      i = (i + N) % N;
      if (i === cur || busy) return;
      busy = true;
      var prev = cur; cur = i;
      setOn(scenes, cur, prev); setOn(shots, cur, prev); setOn(words, cur, -1); setOn(groups, cur, -1);
      scenes.forEach(function (s, k) { s.setAttribute('aria-hidden', k === cur ? 'false' : 'true'); });
      sws.forEach(function (b, k) { b.classList.toggle('is-on', k === cur); b.setAttribute('aria-selected', k === cur ? 'true' : 'false'); });
      var bn = document.getElementById('bName'); if (bn) bn.textContent = names[cur];
      var done = function () {
        hero.dataset.scene = cur;
        hero.style.backgroundColor = '';
        drip.classList.remove('run');
        busy = false;
        setTimeout(function () { scenes[prev].classList.remove('is-out'); shots[prev].classList.remove('is-out'); }, 600);
      };
      if (reduceM) { done(); return; }
      hero.style.backgroundColor = colors[prev];
      drip.style.setProperty('--dc', colors[cur]);
      void drip.offsetWidth;
      drip.classList.add('run');
      setTimeout(done, 1000);
      // mətn rəngi örtük enəndə dəyişsin
      setTimeout(function () { hero.dataset.scene = cur; }, 380);
    }
    function restart() { clearInterval(timer); if (!DUR || N < 2) return; timer = setInterval(function () { if (!paused && !document.hidden) go(cur + 1); }, DUR); }
    restart();

    sws.forEach(function (b, k) { b.addEventListener('click', function () { go(k); restart(); }); });
    $('.arr').forEach(function (a) { a.addEventListener('click', function () { go(cur + (+a.dataset.d)); restart(); }); });
    /* yalnız sorğu paneli ilə işləyəndə dayansın */
    var build = hero.querySelector('.build');
    if (build) {
      build.addEventListener('mouseenter', function () { paused = true; });
      build.addEventListener('mouseleave', function () { paused = build.contains(document.activeElement); });
      build.addEventListener('focusin', function () { paused = true; });
      build.addEventListener('focusout', function () { setTimeout(function () { paused = build.contains(document.activeElement) || build.matches(':hover'); }, 0); });
    }
    hero.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowRight') { go(cur + 1); restart(); }
      if (e.key === 'ArrowLeft') { go(cur - 1); restart(); }
    });

    /* dartıb sürüşdürmə (siçan və barmaq) */
    var sx = null, sy = 0;
    hero.addEventListener('pointerdown', function (e) { if (e.target.closest('button,a,.build')) return; sx = e.clientX; sy = e.clientY; });
    window.addEventListener('pointerup', function (e) {
      if (sx === null) return;
      var dx = e.clientX - sx, dy = e.clientY - sy; sx = null;
      if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy)) { go(cur + (dx < 0 ? 1 : -1)); restart(); }
    });

    /* dərinlik effekti */
    if (!reduceM && window.matchMedia('(pointer: fine)').matches) {
      var raf = 0;
      hero.addEventListener('mousemove', function (e) {
        if (raf) return;
        raf = requestAnimationFrame(function () {
          var r = hero.getBoundingClientRect();
          hero.style.setProperty('--px', ((e.clientX - r.left) / r.width - .5).toFixed(3));
          hero.style.setProperty('--py', ((e.clientY - r.top) / r.height - .5).toFixed(3));
          raf = 0;
        });
      });
      hero.addEventListener('mouseleave', function () { hero.style.setProperty('--px', 0); hero.style.setProperty('--py', 0); });
    }

    /* sorğu paneli */
    var qty = 1, cart = [];
    hero.querySelectorAll('.seg').forEach(function (g) {
      g.addEventListener('click', function (e) {
        var b = e.target.closest('button'); if (!b) return;
        g.querySelectorAll('button').forEach(function (x) { x.classList.toggle('is-on', x === b); });
      });
    });
    hero.querySelectorAll('.step-n button').forEach(function (b) {
      b.addEventListener('click', function () { qty = Math.max(1, Math.min(99, qty + (+b.dataset.d))); document.getElementById('bQty').textContent = qty; });
    });
    var bAdd = document.getElementById('bAdd');
    if (bAdd) bAdd.addEventListener('click', function () {
      var pick = function (n) { return hero.querySelector('.seg[data-name="' + n + '"] .is-on').textContent; };
      cart.push(names[cur] + ' (' + qty + ' ' + T.batch + ', ' + pick('who') + ', ' + pick('vol') + ', ' + pick('geo') + ')');
      var list = document.getElementById('bList');
      list.hidden = false;
      list.innerHTML = T.inReq(cart.length) + ' <a href="#emekdasliq">' + T.finish + '</a>';
      var msg = document.querySelector('#form textarea');
      if (msg) msg.value = cart.join('\n');
      this.textContent = T.added;
      var btn = this; setTimeout(function () { btn.textContent = T.add; }, 1400);
    });
  })();

  var yr = document.getElementById('yr');
  if (yr) yr.textContent = new Date().getFullYear();
})();
