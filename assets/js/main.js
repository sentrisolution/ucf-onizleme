(function () {
  var doc = document.documentElement, body = document.body;

  /* Mobil menyu */
  var burger = document.getElementById('burger'), nav = document.getElementById('nav');
  function setMenu(open) {
    nav.classList.toggle('is-open', open);
    burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    burger.setAttribute('aria-label', open ? 'Menyunu bağla' : 'Menyunu aç');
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

  /* Əməkdaşlıq forması (ön izləmə: server hələ qoşulmayıb) */
  var form = document.getElementById('form');
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    var ok = true;
    ['name', 'phone'].forEach(function (n) {
      var f = form.elements[n], bad = !f.value.trim();
      f.closest('.field').classList.toggle('is-err', bad);
      if (bad && ok) { f.focus(); ok = false; }
    });
    if (!ok) return;
    form.querySelector('.form__ok').hidden = false;
    form.querySelector('button[type=submit]').disabled = true;
  });
  form.addEventListener('input', function (e) {
    var fld = e.target.closest('.field');
    if (fld) fld.classList.remove('is-err');
  });

  /* Abunə */
  var news = document.getElementById('news');
  news.addEventListener('submit', function (e) {
    e.preventDefault();
    var inp = news.querySelector('input');
    if (!/^\S+@\S+\.\S+$/.test(inp.value)) { inp.focus(); return; }
    news.classList.add('is-done');
    inp.value = '';
    inp.placeholder = 'Təşəkkürlər, abunə oldunuz!';
  });

  document.getElementById('yr').textContent = new Date().getFullYear();
})();
