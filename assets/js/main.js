(function () {
  'use strict';

  var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* 1. Theme toggle ------------------------------------------------------ */
  var root = document.documentElement;
  var themeBtn = document.getElementById('themeToggle');
  if (themeBtn) {
    themeBtn.addEventListener('click', function () {
      var current = root.getAttribute('data-theme') === 'light' ? 'light' : 'dark';
      var next = current === 'light' ? 'dark' : 'light';
      root.setAttribute('data-theme', next);
      localStorage.setItem('abratech-theme', next);
    });
  }

  /* 2. Floating glass header scroll elevation ---------------------------- */
  var header = document.querySelector('.site-header');
  if (header) {
    var onScroll = function () {
      header.classList.toggle('is-scrolled', window.scrollY > 28);
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  /* 3. Cinematic Intro Screen (once per session, skippable) -------------- */
  var intro = document.getElementById('introOverlay');
  if (intro) {
    var seen = false;
    try { seen = sessionStorage.getItem('abratech-intro-seen') === '1'; } catch (e) {}

    if (seen || prefersReduced) {
      intro.remove();
      document.body.classList.remove('intro-locked');
    } else {
      document.body.classList.add('intro-locked');
      var dismissed = false;
      var dismissIntro = function () {
        if (dismissed) return;
        dismissed = true;
        try { sessionStorage.setItem('abratech-intro-seen', '1'); } catch (e) {}
        intro.classList.add('is-hidden');
        document.body.classList.remove('intro-locked');
        setTimeout(function () {
          if (intro.parentNode) intro.parentNode.removeChild(intro);
        }, 720);
      };

      var skipBtn = document.getElementById('introSkip');
      if (skipBtn) skipBtn.addEventListener('click', dismissIntro);
      intro.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') dismissIntro();
      });
      setTimeout(dismissIntro, 2600);
    }
  }

  /* 4. Mobile Navigation Drawer ------------------------------------------ */
  var navToggle = document.getElementById('navToggle');
  var navLinks = document.getElementById('navLinks');
  if (navToggle && navLinks) {
    var closeMenu = function () {
      navLinks.classList.remove('is-open');
      navToggle.setAttribute('aria-expanded', 'false');
    };
    navToggle.addEventListener('click', function () {
      var open = navLinks.classList.toggle('is-open');
      navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    document.addEventListener('click', function (e) {
      if (navLinks.classList.contains('is-open') && !navLinks.contains(e.target) && !navToggle.contains(e.target)) {
        closeMenu();
      }
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') closeMenu();
    });
  }

  /* 5. Search Overlay Modal ---------------------------------------------- */
  var searchOpenBtn = document.getElementById('searchOpen');
  var searchOverlay = document.getElementById('searchOverlay');
  var searchCloseBtn = document.getElementById('searchClose');
  var searchInput = document.getElementById('searchOverlayInput');
  if (searchOpenBtn && searchOverlay) {
    var openSearch = function () {
      searchOverlay.classList.add('is-open');
      searchOverlay.setAttribute('aria-hidden', 'false');
      setTimeout(function () {
        if (searchInput) searchInput.focus();
      }, 60);
    };
    var closeSearch = function () {
      searchOverlay.classList.remove('is-open');
      searchOverlay.setAttribute('aria-hidden', 'true');
    };
    searchOpenBtn.addEventListener('click', openSearch);
    if (searchCloseBtn) searchCloseBtn.addEventListener('click', closeSearch);
    searchOverlay.addEventListener('click', function (e) {
      if (e.target === searchOverlay) closeSearch();
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && searchOverlay.classList.contains('is-open')) closeSearch();
      if ((e.key === '/' || (e.key === 'k' && (e.ctrlKey || e.metaKey))) &&
          document.activeElement.tagName !== 'INPUT' &&
          document.activeElement.tagName !== 'TEXTAREA') {
        e.preventDefault();
        openSearch();
      }
    });
  }

  /* 6. Interactive Hero Product Showcase Carousel ------------------------ */
  var showcase = document.getElementById('heroShowcase');
  if (showcase && Array.isArray(window.ABRATECH_HERO_ITEMS) && window.ABRATECH_HERO_ITEMS.length) {
    var items = window.ABRATECH_HERO_ITEMS;
    var activeIdx = 0;
    var autoTimer = null;
    var isSwitching = false;

    var imgEl = document.getElementById('heroStageImg');
    var title1El = document.getElementById('heroTitleMain');
    var title2El = document.getElementById('heroTitleAccent');
    var descEl = document.getElementById('heroDesc');
    var pillEl = document.getElementById('heroEyebrow');
    var priceEl = document.getElementById('heroPrice');
    var oldPriceEl = document.getElementById('heroOldPrice');
    var discEl = document.getElementById('heroDiscount');
    var viewBtn = document.getElementById('heroViewBtn');
    var cartInput = document.getElementById('heroCartProductId');
    var counterEl = document.getElementById('heroCounter');
    var fadeGroup = showcase.querySelectorAll('.hero-info__fade');
    var thumbs = showcase.querySelectorAll('.hero-thumb');
    var prevBtn = document.getElementById('heroPrev');
    var nextBtn = document.getElementById('heroNext');

    function setHeroSlide(idx, dir) {
      var nextIdx = (idx + items.length) % items.length;
      if (nextIdx === activeIdx || isSwitching) return;
      isSwitching = true;
      var item = items[nextIdx];
      var outClass = dir < 0 ? 'is-switching-in' : 'is-switching-out';
      var inClass = dir < 0 ? 'is-switching-out' : 'is-switching-in';

      if (imgEl && !prefersReduced) {
        imgEl.classList.add(outClass);
      }
      fadeGroup.forEach(function (el) { el.classList.add('is-switching'); });

      setTimeout(function () {
        activeIdx = nextIdx;
        showcase.style.setProperty('--hero-accent', item.accent || 'rgba(255, 138, 30, 0.28)');

        if (pillEl) pillEl.textContent = item.label || 'Featured';
        if (title1El) title1El.textContent = item.title || '';
        if (title2El) title2El.textContent = item.subtitle || '';
        if (descEl) descEl.textContent = item.desc || '';
        if (priceEl) priceEl.textContent = item.price || '';

        if (oldPriceEl) {
          if (item.oldPrice) {
            oldPriceEl.textContent = item.oldPrice;
            oldPriceEl.style.display = 'inline';
          } else {
            oldPriceEl.style.display = 'none';
          }
        }
        if (discEl) {
          if (item.discount > 0) {
            discEl.textContent = '-' + item.discount + '%';
            discEl.style.display = 'inline-block';
          } else {
            discEl.style.display = 'none';
          }
        }
        if (viewBtn && item.url) viewBtn.setAttribute('href', item.url);
        if (cartInput && item.id) cartInput.value = item.id;
        if (counterEl) counterEl.textContent = String(nextIdx + 1).padStart(2, '0') + ' / ' + String(items.length).padStart(2, '0');

        thumbs.forEach(function (t, i) {
          var active = i === nextIdx;
          t.classList.toggle('is-active', active);
          t.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        if (imgEl) {
          imgEl.src = item.image;
          imgEl.alt = item.title + ' ' + item.subtitle;
          if (!prefersReduced) {
            imgEl.classList.remove(outClass);
            imgEl.classList.add(inClass);
            // Force reflow for crisp enter transition
            void imgEl.offsetWidth;
            imgEl.classList.remove(inClass);
          }
        }
        fadeGroup.forEach(function (el) { el.classList.remove('is-switching'); });
        setTimeout(function () { isSwitching = false; }, prefersReduced ? 10 : 320);
      }, prefersReduced ? 0 : 210);
    }

    function restartAuto() {
      if (autoTimer) clearInterval(autoTimer);
      if (!prefersReduced) {
        autoTimer = setInterval(function () { setHeroSlide(activeIdx + 1, 1); }, 6500);
      }
    }

    thumbs.forEach(function (thumb, i) {
      thumb.addEventListener('click', function () {
        setHeroSlide(i, i >= activeIdx ? 1 : -1);
        restartAuto();
      });
    });
    if (prevBtn) prevBtn.addEventListener('click', function () { setHeroSlide(activeIdx - 1, -1); restartAuto(); });
    if (nextBtn) nextBtn.addEventListener('click', function () { setHeroSlide(activeIdx + 1, 1); restartAuto(); });

    showcase.addEventListener('mouseenter', function () { if (autoTimer) clearInterval(autoTimer); });
    showcase.addEventListener('mouseleave', restartAuto);
    restartAuto();
  }

  /* 7. Staggered Scroll Reveal (reliable on all viewports) --------------- */
  var revealEls = Array.prototype.slice.call(document.querySelectorAll('.reveal'));
  if (revealEls.length) {
    // Assign crisp stagger delay per parent container
    var parentGroups = new Map();
    revealEls.forEach(function (el) {
      var parent = el.parentElement;
      if (!parentGroups.has(parent)) parentGroups.set(parent, 0);
      var idx = parentGroups.get(parent);
      var delay = Math.min(idx * 40, 160);
      el.style.setProperty('--reveal-delay', delay + 'ms');
      parentGroups.set(parent, idx + 1);
    });

    var markVisible = function (el) {
      el.classList.add('is-visible');
    };

    if (prefersReduced || !('IntersectionObserver' in window)) {
      revealEls.forEach(markVisible);
    } else {
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            markVisible(entry.target);
            io.unobserve(entry.target);
          }
        });
      }, { threshold: 0.04, rootMargin: '0px 0px -20px 0px' });

      revealEls.forEach(function (el) {
        var rect = el.getBoundingClientRect();
        if (rect.top < window.innerHeight * 0.96 && rect.bottom > 0) {
          markVisible(el);
        } else {
          io.observe(el);
        }
      });

      // Safety fallback: ensure nothing stays hidden after scroll/resize edge cases
      setTimeout(function () {
        revealEls.forEach(function (el) {
          if (!el.classList.contains('is-visible')) {
            var rect = el.getBoundingClientRect();
            if (rect.top < window.innerHeight * 1.1) markVisible(el);
          }
        });
      }, 1500);
    }
  }

  /* 8. Flash Sale Countdown ---------------------------------------------- */
  var countdownEls = document.querySelectorAll('[data-countdown]');
  if (countdownEls.length) {
    var deadline = localStorage.getItem('abratech-flash-deadline');
    var now = Date.now();
    if (!deadline || parseInt(deadline, 10) < now) {
      deadline = now + 1000 * 60 * 60 * 30;
      localStorage.setItem('abratech-flash-deadline', String(deadline));
    } else {
      deadline = parseInt(deadline, 10);
    }
    function tick() {
      var diff = Math.max(0, deadline - Date.now());
      var h = String(Math.floor(diff / 3600000)).padStart(2, '0');
      var m = String(Math.floor((diff % 3600000) / 60000)).padStart(2, '0');
      var s = String(Math.floor((diff % 60000) / 1000)).padStart(2, '0');
      countdownEls.forEach(function (el) {
        var hEl = el.querySelector('[data-h]');
        var mEl = el.querySelector('[data-m]');
        var sEl = el.querySelector('[data-s]');
        if (hEl) hEl.textContent = h;
        if (mEl) mEl.textContent = m;
        if (sEl) sEl.textContent = s;
      });
    }
    tick();
    setInterval(tick, 1000);
  }

  /* 9. Quantity Selector ------------------------------------------------- */
  document.querySelectorAll('[data-qty]').forEach(function (wrap) {
    var input = wrap.querySelector('input');
    if (!input) return;
    var min = parseInt(input.getAttribute('min') || '1', 10);
    var max = parseInt(input.getAttribute('max') || '99', 10);
    wrap.querySelectorAll('button').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var val = parseInt(input.value || '1', 10);
        val = btn.dataset.dir === 'up' ? Math.min(max, val + 1) : Math.max(min, val - 1);
        input.value = val;
        if (btn.dataset.autosubmit && input.form) input.form.submit();
      });
    });
  });

  /* 10. Product Detail Tabs ---------------------------------------------- */
  var tabButtons = document.querySelectorAll('.tabs button');
  if (tabButtons.length) {
    tabButtons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        tabButtons.forEach(function (b) { b.classList.remove('is-active'); });
        document.querySelectorAll('[data-tab-panel]').forEach(function (p) { p.style.display = 'none'; });
        btn.classList.add('is-active');
        var panel = document.querySelector('[data-tab-panel="' + btn.dataset.tab + '"]');
        if (panel) panel.style.display = 'block';
      });
    });
  }

  /* 11. Auto-submit filters ---------------------------------------------- */
  document.querySelectorAll('[data-autosubmit-filter]').forEach(function (el) {
    el.addEventListener('change', function () {
      var form = el.closest('form');
      if (form) form.submit();
    });
  });
})();
