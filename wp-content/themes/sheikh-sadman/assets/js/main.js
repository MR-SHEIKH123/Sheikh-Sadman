/* ==========================================================================
   Sheikh Sadman — Frontend Interactions
   Vanilla JS only. No libraries. const/let only. Passive listeners.
   ========================================================================== */

// --- Easing functions ---
function easeOutQuad(t, b, c, d) { return -c * (t /= d) * (t - 2) + b; }
function easeOutCubic(t, b, c, d) { return c * ((t = t / d - 1) * t * t + 1) + b; }

document.addEventListener('DOMContentLoaded', function () {

  // --- Cached DOM references ---
  var loader = document.getElementById('loader');
  var ring = document.getElementById('cursor-ring');
  var dot = document.getElementById('cursor-dot');
  var progressBar = document.getElementById('scroll-progress');
  var navbar = document.getElementById('navbar');
  var burger = document.getElementById('hamburger');
  var mobileMenu = document.getElementById('mobileMenu');
  var typedEl = document.getElementById('typed');

  var isCoarse = window.matchMedia('(pointer: coarse)').matches;
  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // --- Loader: window load + 1200ms minimum, then remove from DOM ---
  (function initLoader() {
    if (!loader) return;
    var startTime = Date.now();
    var dismissed = false;
    function dismiss() {
      if (dismissed) return;
      dismissed = true;
      loader.classList.add('done');
      setTimeout(function () {
        if (loader && loader.parentNode) loader.parentNode.removeChild(loader);
      }, 600);
    }
    window.addEventListener('load', function () {
      var elapsed = Date.now() - startTime;
      if (elapsed >= 1200) dismiss();
      else setTimeout(dismiss, 1200 - elapsed);
    });
    // Safety fallback: never trap the user behind the loader.
    setTimeout(dismiss, 5000);
  })();

  // --- Custom cursor (ring lerp + instant dot), shared rAF with scroll ---
  var mouseX = window.innerWidth / 2;
  var mouseY = window.innerHeight / 2;
  var ringX = mouseX;
  var ringY = mouseY;
  var cursorEnabled = !!(ring && dot) && !isCoarse;

  if (ring && dot) {
    if (isCoarse) {
      ring.style.display = 'none';
      dot.style.display = 'none';
      document.body.style.cursor = 'auto';
    } else {
      document.addEventListener('mousemove', function (e) {
        mouseX = e.clientX;
        mouseY = e.clientY;
        dot.style.transform = 'translate(' + mouseX + 'px,' + mouseY + 'px) translate(-50%,-50%)';
      }, { passive: true });

      document.addEventListener('mouseleave', function () {
        ring.classList.add('cursor-hidden');
        dot.classList.add('cursor-hidden');
      });
      document.addEventListener('mouseenter', function () {
        ring.classList.remove('cursor-hidden');
        dot.classList.remove('cursor-hidden');
      });

      var hoverSelector = 'a, button, .proj-card, .svc-card, .testi-card, .pill, .plat-badge, .contact-item, input, textarea, select, .wrapper .icon, .filter-btn, .tech-pill';
      document.querySelectorAll(hoverSelector).forEach(function (el) {
        el.addEventListener('mouseenter', function () { ring.classList.add('grow'); });
        el.addEventListener('mouseleave', function () { ring.classList.remove('grow'); });
      });
      document.querySelectorAll('p, h1, h2, h3, h4, h5, h6, li, span').forEach(function (el) {
        el.addEventListener('mouseenter', function () { ring.classList.add('shrink'); });
        el.addEventListener('mouseleave', function () { ring.classList.remove('shrink'); });
      });
    }
  }

  // --- Shared rAF loop: cursor ring lerp + scroll progress ---
  var latestScrollY = window.scrollY || window.pageYOffset;
  var scrollDirty = true;
  var rafPending = false;

  function onScroll() {
    latestScrollY = window.scrollY || window.pageYOffset;
    scrollDirty = true;
    if (navbar) navbar.classList.toggle('scrolled', latestScrollY > 20);
    queueRaf();
  }

  function updateScrollUI() {
    var doc = document.documentElement;
    var max = doc.scrollHeight - window.innerHeight;
    if (progressBar) {
      if (max <= 0) {
        progressBar.style.width = '0%';
      } else {
        var progress = latestScrollY / max;
        if (progress > 1) progress = 1; // clamp (iOS Safari overscroll)
        if (progress < 0) progress = 0;
        progressBar.style.width = (progress * 100) + '%';
      }
    }
  }

  function rafLoop() {
    rafPending = false;
    if (cursorEnabled) {
      ringX += (mouseX - ringX) * 0.10;
      ringY += (mouseY - ringY) * 0.10;
      ring.style.transform = 'translate(' + ringX + 'px,' + ringY + 'px) translate(-50%,-50%)';
    }
    if (scrollDirty) {
      scrollDirty = false;
      updateScrollUI();
    }
    if (cursorEnabled) queueRaf(); // keep ring lerping smoothly
  }

  function queueRaf() {
    if (!rafPending) {
      rafPending = true;
      requestAnimationFrame(rafLoop);
    }
  }

  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
  if (cursorEnabled) queueRaf();

  // --- Mobile menu toggle + auto-close on resize beyond breakpoint ---
  (function initMobileMenu() {
    if (!burger || !mobileMenu) return;
    burger.addEventListener('click', function () {
      burger.classList.toggle('open');
      mobileMenu.classList.toggle('open');
    });
    mobileMenu.querySelectorAll('a').forEach(function (a) {
      a.addEventListener('click', function () {
        burger.classList.remove('open');
        mobileMenu.classList.remove('open');
      });
    });
    window.addEventListener('resize', function () {
      if (window.innerWidth > 900) {
        burger.classList.remove('open');
        mobileMenu.classList.remove('open');
      }
    }, { passive: true });
  })();

  // --- Profile photo fallback ---
  (function initPhotoFallback() {
    function showFallback(image) {
      image.style.display = 'none';
      var fallback = image.nextElementSibling;
      if (fallback) fallback.style.display = 'block';
      var container = image.parentElement;
      var label = container ? container.querySelector('.photo-label') : null;
      if (label) label.style.display = 'block';
    }
    document.querySelectorAll('.js-profile-photo').forEach(function (image) {
      image.addEventListener('error', function () { showFallback(image); });
      if (image.complete && image.naturalWidth === 0) showFallback(image);
    });
  })();

  // --- Typewriter (pauses when tab hidden) ---
  (function initTypewriter() {
    if (!typedEl) return;
    var roles = ['WordPress Developer', 'Web Designer', 'Frontend Developer', 'Freelancer'];
    var r = 0, c = 0, deleting = false, timer = null, paused = false;

    function tick() {
      if (paused) return;
      var word = roles[r];
      if (!deleting) {
        c++;
        typedEl.textContent = word.slice(0, c);
        if (c === word.length) { deleting = true; timer = setTimeout(tick, 1800); return; }
        timer = setTimeout(tick, 65);
      } else {
        c--;
        typedEl.textContent = word.slice(0, c);
        if (c === 0) { deleting = false; r = (r + 1) % roles.length; timer = setTimeout(tick, 280); return; }
        timer = setTimeout(tick, 35);
      }
    }

    document.addEventListener('visibilitychange', function () {
      if (document.visibilityState === 'hidden') {
        paused = true;
        if (timer) { clearTimeout(timer); timer = null; }
      } else {
        if (paused) { paused = false; tick(); }
      }
    });

    tick();
  })();

  // --- Single shared IntersectionObserver for .reveal ---
  var revealObserver = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        entry.target.classList.add('in-view');
        revealObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12 });

  // --- Stats counter (easeOutQuad, 2000ms, once) ---
  var countObserver = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) { startCount(entry.target); countObserver.unobserve(entry.target); }
    });
  }, { threshold: 0.3 });

  function startCount(el) {
    var target = parseInt(el.getAttribute('data-target'), 10);
    if (isNaN(target)) target = 0;
    var duration = 2000;
    var startTime = null;
    function step(ts) {
      if (!startTime) startTime = ts;
      var elapsed = ts - startTime;
      if (elapsed > duration) elapsed = duration;
      var value = Math.floor(easeOutQuad(elapsed, 0, target, duration));
      el.textContent = value;
      if (elapsed < duration) requestAnimationFrame(step);
      else el.textContent = target;
    }
    requestAnimationFrame(step);
  }

  // --- Skill bars + synchronized label counter (1400ms) ---
  var skillObserver = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) { startSkill(entry.target); skillObserver.unobserve(entry.target); }
    });
  }, { threshold: 0.2 });

  function startSkill(fill) {
    var w = parseInt(fill.getAttribute('data-width'), 10);
    if (isNaN(w)) {
      console.warn('Skill bar missing valid data-width; defaulting to 0.');
      w = 0;
    }
    fill.style.width = w + '%';
    var item = fill.closest('.skill-item');
    var label = item ? item.querySelector('.skill-pct') : null;
    if (label) {
      var target = parseInt(label.getAttribute('data-target'), 10);
      if (isNaN(target)) target = w;
      var duration = 1400;
      var startTime = null;
      function step(ts) {
        if (!startTime) startTime = ts;
        var elapsed = ts - startTime;
        if (elapsed > duration) elapsed = duration;
        var value = Math.floor(easeOutCubic(elapsed, 0, target, duration));
        label.textContent = value + '%';
        if (elapsed < duration) requestAnimationFrame(step);
        else label.textContent = target + '%';
      }
      requestAnimationFrame(step);
    }
  }

  // --- Reveal / counter / skill initialisation (re-runnable for dynamic items) ---
  function initReveals() {
    document.querySelectorAll('.reveal').forEach(function (el) {
      if (!el.dataset.staggered) {
        var siblings = Array.prototype.filter.call(el.parentNode.children, function (c) {
          return c.classList && c.classList.contains('reveal');
        });
        var idx = siblings.indexOf(el);
        el.style.transitionDelay = (idx * 0.08) + 's';
        el.dataset.staggered = '1';
      }
      if (!el.classList.contains('in-view')) revealObserver.observe(el);
    });
    document.querySelectorAll('.count').forEach(function (el) {
      if (el.dataset.counted) return;
      el.dataset.counted = '1';
      countObserver.observe(el);
    });
    document.querySelectorAll('.skill-fill').forEach(function (el) {
      if (el.dataset.filled) return;
      el.dataset.filled = '1';
      skillObserver.observe(el);
    });
  }
  initReveals();

  // --- Project filter (multi-category, empty state) ---
  (function initProjectFilter() {
    document.querySelectorAll('.filter-bar').forEach(function (bar) {
      var btns = bar.querySelectorAll('.filter-btn');
      var grid = bar.nextElementSibling;
      if (!grid) return;

      // Create an empty-state message node (reused).
      var emptyMsg = document.createElement('p');
      emptyMsg.className = 'filter-empty';
      emptyMsg.textContent = 'No projects in this category yet.';
      emptyMsg.style.display = 'none';
      emptyMsg.setAttribute('aria-live', 'polite');
      grid.parentNode.insertBefore(emptyMsg, grid.nextSibling);

      btns.forEach(function (btn) {
        btn.addEventListener('click', function () {
          btns.forEach(function (b) { b.classList.remove('active'); });
          btn.classList.add('active');
          var f = btn.getAttribute('data-filter');
          var visibleCount = 0;
          grid.querySelectorAll('.proj-card').forEach(function (card) {
            var cats = (card.getAttribute('data-category') || card.getAttribute('data-cat') || '').split(/\s+/);
            var show = (f === 'all' || cats.indexOf(f) !== -1);
            card.classList.toggle('hide', !show);
            if (show) visibleCount++;
          });
          emptyMsg.style.display = visibleCount === 0 ? 'block' : 'none';
        });
      });
    });
  })();

  // --- "Show more" toggles (services + skills) ---
  (function initShowMore() {
    function bindToggle(btnId, selector) {
      var btn = document.getElementById(btnId);
      if (!btn) return;
      btn.addEventListener('click', function () {
        var items = document.querySelectorAll(selector);
        var expanded = btn.getAttribute('aria-expanded') === 'true';
        items.forEach(function (item) { item.classList.toggle('show', !expanded); });
        btn.setAttribute('aria-expanded', (!expanded).toString());
        btn.textContent = expanded ? btn.getAttribute('data-more') : btn.getAttribute('data-less');
        if (!expanded) initReveals();
      });
    }

    function bindBatchToggle(btnId, selector, batchSize) {
      var btn = document.getElementById(btnId);
      if (!btn) return;
      btn.addEventListener('click', function () {
        var items = Array.prototype.slice.call(document.querySelectorAll(selector));
        var allShown = items.length > 0 && items.every(function (item) {
          return item.classList.contains('show');
        });

        if (allShown) {
          items.forEach(function (item) { item.classList.remove('show'); });
          btn.textContent = btn.getAttribute('data-more');
          btn.setAttribute('aria-expanded', 'false');
          return;
        }

        var revealed = 0;
        items.forEach(function (item) {
          if (revealed < batchSize && !item.classList.contains('show')) {
            item.classList.add('show');
            revealed++;
          }
        });

        var nowAllShown = items.every(function (item) {
          return item.classList.contains('show');
        });
        btn.textContent = nowAllShown ? btn.getAttribute('data-less') : btn.getAttribute('data-more');
        btn.setAttribute('aria-expanded', nowAllShown ? 'true' : 'false');
        initReveals();
      });
    }

    bindBatchToggle('svcMoreBtn', '.svc-extra', 6);
    bindToggle('skillMoreBtn', '.skill-extra');
  })();

  // --- Testimonial slider (clones, autoplay, dots, nav) ---
  (function initTestimonials() {
    var slider = document.getElementById('testiSlider');
    var track = document.getElementById('testiTrack');
    if (!slider || !track) return;

    var cards = Array.prototype.filter.call(track.children, function (el) {
      return el.classList && el.classList.contains('testi-card');
    });
    var total = cards.length;

    var prevBtn = document.getElementById('testiPrev');
    var nextBtn = document.getElementById('testiNext');
    var dotsWrap = document.getElementById('testiDots');

    var AUTOPLAY_MS = 3500;
    var index = 0;
    var timer = null;
    var animating = false;

    if (total < 2) {
      if (prevBtn) prevBtn.style.display = 'none';
      if (nextBtn) nextBtn.style.display = 'none';
      if (dotsWrap) dotsWrap.style.display = 'none';
      return;
    }

    var maxClones = Math.min(3, total);
    for (var c = 0; c < maxClones; c++) {
      var clone = cards[c].cloneNode(true);
      clone.setAttribute('aria-hidden', 'true');
      clone.classList.add('testi-clone');
      track.appendChild(clone);
    }

    function step() {
      var kids = track.children;
      if (kids.length < 2) {
        return kids.length ? kids[0].getBoundingClientRect().width : 0;
      }
      return kids[1].getBoundingClientRect().left - kids[0].getBoundingClientRect().left;
    }

    function setX(x, animate) {
      if (!animate) {
        track.style.transition = 'none';
        track.style.transform = 'translateX(' + x + 'px)';
        void track.offsetWidth;
        track.style.transition = '';
      } else {
        track.style.transform = 'translateX(' + x + 'px)';
      }
    }

    function render(animate) {
      setX(-(index * step()), animate !== false);
      syncDots();
    }

    function buildDots() {
      if (!dotsWrap) return;
      dotsWrap.innerHTML = '';
      for (var i = 0; i < total; i++) {
        var b = document.createElement('button');
        b.type = 'button';
        b.setAttribute('aria-label', 'Go to testimonial ' + (i + 1));
        (function (i) {
          b.addEventListener('click', function () {
            if (animating) return;
            index = i;
            animating = true;
            render(true);
            restart();
          });
        })(i);
        dotsWrap.appendChild(b);
      }
    }

    function syncDots() {
      if (!dotsWrap) return;
      var active = ((index % total) + total) % total;
      var btns = dotsWrap.children;
      for (var i = 0; i < btns.length; i++) {
        btns[i].classList.toggle('active', i === active);
      }
    }

    function next() {
      if (animating) return;
      index++;
      animating = true;
      render(true);
    }

    function prev() {
      if (animating) return;
      if (index <= 0) {
        index = total;
        render(false);
        requestAnimationFrame(function () {
          requestAnimationFrame(function () {
            index--;
            animating = true;
            render(true);
          });
        });
        return;
      }
      index--;
      animating = true;
      render(true);
    }

    track.addEventListener('transitionend', function (e) {
      if (e.propertyName !== 'transform') return;
      animating = false;
      if (index >= total) {
        index -= total;
        render(false);
      }
    });

    function start() {
      if (reduceMotion) return;
      stop();
      timer = setInterval(next, AUTOPLAY_MS);
    }
    function stop() {
      if (timer) { clearInterval(timer); timer = null; }
    }
    function restart() { stop(); start(); }

    function layout() {
      if (index >= total) index = 0;
      buildDots();
      render(false);
      start();
    }

    if (nextBtn) nextBtn.addEventListener('click', function () { next(); restart(); });
    if (prevBtn) prevBtn.addEventListener('click', function () { prev(); restart(); });

    slider.addEventListener('mouseenter', stop);
    slider.addEventListener('mouseleave', start);
    slider.addEventListener('focusin', stop);
    slider.addEventListener('focusout', start);

    var rt;
    window.addEventListener('resize', function () {
      clearTimeout(rt);
      rt = setTimeout(function () { render(false); }, 150);
    }, { passive: true });

    layout();
  })();

});
