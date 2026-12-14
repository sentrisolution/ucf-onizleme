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


  /* ===== Mənşət: canlı səhnə ===== */
  (function () {
    var panel = document.getElementById('stage');
    if (!panel) return;
    var scenes = panel.querySelectorAll('.scene'), shots = panel.querySelectorAll('.shot'),
        words = panel.querySelectorAll('.hero__word span'), tabs = panel.querySelectorAll('.tab'),
        par = panel.querySelector('.hero__par');
    var reduceM = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var N = scenes.length, cur = 0, DUR = 6500, elapsed = 0, last = 0, paused = false, visible = true;
    var seedColors = [['#e0283f', '#b3122a', '#ff6b7d'], ['#ff3d55', '#c41230', '#ffd0d6'], ['#ff9a4a', '#f26b1d', '#ffd29e'], ['#8fd16a', '#e23a3a', '#f4e36b']];
    words[0].classList.add('is-on');

    function go(i) {
      if (i === cur) return;
      var prev = cur; cur = (i + N) % N; elapsed = 0;
      panel.dataset.scene = cur;
      scenes.forEach(function (s, k) {
        s.classList.toggle('is-on', k === cur);
        s.classList.toggle('is-out', k === prev);
        s.setAttribute('aria-hidden', k === cur ? 'false' : 'true');
        var a = s.querySelector('a'); if (a) a.tabIndex = k === cur ? 0 : -1;
      });
      shots.forEach(function (s, k) { s.classList.toggle('is-on', k === cur); s.classList.toggle('is-out', k === prev); });
      words.forEach(function (w, k) { w.classList.toggle('is-on', k === cur); });
      tabs.forEach(function (t, k) {
        t.classList.toggle('is-on', k === cur);
        t.setAttribute('aria-selected', k === cur ? 'true' : 'false');
        t.querySelector('.ring').style.strokeDashoffset = 100.5;
      });
      setTimeout(function () { scenes[prev].classList.remove('is-out'); shots[prev].classList.remove('is-out'); }, 900);
    }
    tabs.forEach(function (t, k) { t.addEventListener('click', function () { go(k); }); });

    /* avtomatik keçid + dairəvi göstərici */
    function loop(ts) {
      var dt = last ? ts - last : 0; last = ts;
      if (!paused && visible && !reduceM) {
        elapsed += dt;
        tabs[cur].querySelector('.ring').style.strokeDashoffset = 100.5 * (1 - Math.min(elapsed / DUR, 1));
        if (elapsed >= DUR) go(cur + 1);
      }
      requestAnimationFrame(loop);
    }
    requestAnimationFrame(loop);
    panel.addEventListener('mouseenter', function () { paused = true; });
    panel.addEventListener('mouseleave', function () { paused = false; });
    panel.addEventListener('focusin', function () { paused = true; });
    panel.addEventListener('focusout', function () { paused = false; });

    /* barmaqla sürüşdürmə */
    var sx = null, sy = 0;
    panel.addEventListener('touchstart', function (e) { sx = e.touches[0].clientX; sy = e.touches[0].clientY; }, { passive: true });
    panel.addEventListener('touchend', function (e) {
      if (sx === null) return;
      var dx = e.changedTouches[0].clientX - sx, dy = e.changedTouches[0].clientY - sy;
      if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy)) go(cur + (dx < 0 ? 1 : -1));
      sx = null;
    });

    /* siçana görə dərinlik effekti */
    var mx = 0, my = 0;
    if (!reduceM && window.matchMedia('(pointer: fine)').matches) {
      panel.addEventListener('mousemove', function (e) {
        var r = panel.getBoundingClientRect();
        mx = (e.clientX - r.left) / r.width - .5; my = (e.clientY - r.top) / r.height - .5;
        par.style.transform = 'translate(' + (mx * -22) + 'px,' + (my * -16) + 'px) rotate(' + (mx * -3) + 'deg)';
      });
      panel.addEventListener('mouseleave', function () { mx = my = 0; par.style.transform = ''; });
    }

    /* uçuşan nar dənələri */
    var cv = document.getElementById('seeds'), ctx = cv.getContext('2d'), W = 0, H = 0, dpr = Math.min(window.devicePixelRatio || 1, 2), seeds = [];
    function size() { var r = panel.getBoundingClientRect(); W = r.width; H = r.height; cv.width = W * dpr; cv.height = H * dpr; ctx.setTransform(dpr, 0, 0, dpr, 0, 0); }
    function mk(rand) {
      var z = Math.random();
      return { x: Math.random() * W, y: rand ? Math.random() * H : H + 20, z: z, s: 4 + z * 9, vy: .15 + z * .45, ph: Math.random() * 6.28, rot: Math.random() * 6.28, vr: (Math.random() - .5) * .01, c: Math.floor(Math.random() * 3) };
    }
    function seed(p, col) {
      ctx.save(); ctx.translate(p.x + mx * -40 * p.z, p.y + my * -30 * p.z); ctx.rotate(p.rot);
      ctx.globalAlpha = .25 + p.z * .55;
      ctx.fillStyle = col;
      ctx.beginPath(); ctx.moveTo(0, -p.s);
      ctx.bezierCurveTo(p.s * .9, -p.s * .5, p.s * .75, p.s * .8, 0, p.s);
      ctx.bezierCurveTo(-p.s * .75, p.s * .8, -p.s * .9, -p.s * .5, 0, -p.s);
      ctx.fill();
      ctx.globalAlpha *= .55; ctx.fillStyle = '#fff';
      ctx.beginPath(); ctx.ellipse(-p.s * .25, -p.s * .3, p.s * .16, p.s * .3, -.4, 0, 6.28); ctx.fill();
      ctx.restore();
    }
    function frame() {
      if (visible && !document.hidden) {
        ctx.clearRect(0, 0, W, H);
        var pal = seedColors[cur];
        seeds.forEach(function (p, i) {
          p.y -= p.vy; p.ph += .012; p.x += Math.sin(p.ph) * .25; p.rot += p.vr;
          if (p.y < -30) seeds[i] = mk(false);
          seed(p, pal[p.c]);
        });
      }
      requestAnimationFrame(frame);
    }
    if (!reduceM) {
      size();
      var count = W < 700 ? 22 : 46;
      for (var i = 0; i < count; i++) seeds.push(mk(true));
      window.addEventListener('resize', size);
      requestAnimationFrame(frame);
    }
    if ('IntersectionObserver' in window) new IntersectionObserver(function (es) { visible = es[0].isIntersecting; }).observe(panel);
  })();

  document.getElementById('yr').textContent = new Date().getFullYear();
})();
