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

  /* 3. Mobile Navigation Drawer ------------------------------------------ */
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

  /* 4. Search Overlay Modal ---------------------------------------------- */
  var searchOpenBtn = document.getElementById('searchOpen');
  var searchOverlay = document.getElementById('searchOverlay');
  var searchCloseBtn = document.getElementById('searchClose');
  var searchInput = document.getElementById('searchOverlayInput');
  if (searchOpenBtn && searchOverlay) {
    var openSearch = function () {
      searchOverlay.classList.add('is-open');
      searchOverlay.setAttribute('aria-hidden', 'false');
      setTimeout(function () { if (searchInput) searchInput.focus(); }, 60);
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

  /* 5. Cinematic 007-style Spotlight Showcase Carousel (9 Items + Blur Queue) */
  var showcase = document.getElementById('heroShowcase');
  if (showcase && Array.isArray(window.ABRATECH_HERO_ITEMS) && window.ABRATECH_HERO_ITEMS.length) {
    var items = window.ABRATECH_HERO_ITEMS;
    var activeIdx = 0;
    var autoTimer = null;
    var isSwitching = false;

    var imgEl = document.getElementById('heroStageImg');
    var watermarkEl = document.getElementById('heroWatermark');
    var pillEl = document.getElementById('heroEyebrow');
    var title1El = document.getElementById('heroTitleMain');
    var title2El = document.getElementById('heroTitleAccent');
    var descEl = document.getElementById('heroDesc');
    var priceEl = document.getElementById('heroPrice');
    var oldPriceEl = document.getElementById('heroOldPrice');
    var discEl = document.getElementById('heroDiscount');
    var viewBtn = document.getElementById('heroViewBtn');
    var cartInput = document.getElementById('heroCartProductId');
    var counterEl = document.getElementById('heroCounter');
    var hintEl = document.getElementById('heroHintLabel');
    var progressBar = document.getElementById('heroProgressBar');
    var spec1Val = document.getElementById('heroSpec1Val');
    var spec1Lbl = document.getElementById('heroSpec1Lbl');
    var spec2Val = document.getElementById('heroSpec2Val');
    var spec2Lbl = document.getElementById('heroSpec2Lbl');

    var q1Card = document.getElementById('heroQueue1');
    var q1Img = document.getElementById('heroQueue1Img');
    var q1Lbl = document.getElementById('heroQueue1Label');
    var q1Idx = document.getElementById('heroQueue1Idx');

    var q2Card = document.getElementById('heroQueue2');
    var q2Img = document.getElementById('heroQueue2Img');
    var q2Lbl = document.getElementById('heroQueue2Label');
    var q2Idx = document.getElementById('heroQueue2Idx');

    var fadeEls = showcase.querySelectorAll('.hero-cinema__fade');
    var dots = showcase.querySelectorAll('.hero-dot');
    var prevBtn = document.getElementById('heroPrev');
    var nextBtn = document.getElementById('heroNext');

    // Lazy background preload for instant zero-flash transitions
    function preloadRest() {
      items.forEach(function (it, i) {
        if (i < 3) return;
        var p = new Image();
        p.src = it.image;
      });
    }
    if ('requestIdleCallback' in window) {
      requestIdleCallback(preloadRest, { timeout: 2200 });
    } else {
      setTimeout(preloadRest, 900);
    }

    function pad2(n) { return String(n).padStart(2, '0'); }

    function updateQueue(idx) {
      var n1 = (idx + 1) % items.length;
      var n2 = (idx + 2) % items.length;
      var it1 = items[n1];
      var it2 = items[n2];
      if (q1Img && it1) {
        q1Img.src = it1.image;
        q1Img.alt = it1.short;
        q1Img.classList.toggle('is-studio', !!it1.isStudio);
      }
      if (q1Lbl && it1) q1Lbl.textContent = it1.short;
      if (q1Idx) q1Idx.textContent = pad2(n1 + 1);
      if (q1Card && it1) q1Card.setAttribute('aria-label', 'View ' + it1.title);

      if (q2Img && it2) {
        q2Img.src = it2.image;
        q2Img.alt = it2.short;
        q2Img.classList.toggle('is-studio', !!it2.isStudio);
      }
      if (q2Lbl && it2) q2Lbl.textContent = it2.short;
      if (q2Idx) q2Idx.textContent = pad2(n2 + 1);
      if (q2Card && it2) q2Card.setAttribute('aria-label', 'View ' + it2.title);
    }

    function setHeroSlide(targetIdx, dir) {
      var nextIdx = (targetIdx + items.length) % items.length;
      if (nextIdx === activeIdx || isSwitching) return;
      isSwitching = true;
      var item = items[nextIdx];
      var outCls = dir < 0 ? 'is-exit-right' : 'is-exit-left';
      var inCls = dir < 0 ? 'is-enter-left' : 'is-enter-right';

      if (!prefersReduced) {
        if (imgEl) imgEl.classList.add(outCls);
        if (watermarkEl) watermarkEl.classList.add('is-switching');
        if (q1Card) q1Card.classList.add('is-shifting');
        if (q2Card) q2Card.classList.add('is-shifting');
        fadeEls.forEach(function (el) { el.classList.add('is-switching'); });
      }

      setTimeout(function () {
        activeIdx = nextIdx;
        showcase.style.setProperty('--hero-accent', item.accent || 'rgba(255, 138, 30, 0.30)');

        if (pillEl) pillEl.textContent = item.label || '';
        if (title1El) title1El.textContent = item.title || '';
        if (title2El) title2El.textContent = item.subtitle || '';
        if (descEl) descEl.textContent = item.desc || '';
        if (priceEl) priceEl.textContent = item.price || '';
        if (watermarkEl) watermarkEl.textContent = item.watermark || 'TECH';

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
        if (counterEl) counterEl.textContent = pad2(nextIdx + 1) + ' / ' + pad2(items.length);
        if (hintEl) hintEl.textContent = item.short || '';
        if (progressBar) progressBar.style.width = (((nextIdx + 1) / items.length) * 100).toFixed(2) + '%';

        if (item.spec1) {
          if (spec1Val) spec1Val.textContent = item.spec1.val;
          if (spec1Lbl) spec1Lbl.textContent = item.spec1.lbl;
        }
        if (item.spec2) {
          if (spec2Val) spec2Val.textContent = item.spec2.val;
          if (spec2Lbl) spec2Lbl.textContent = item.spec2.lbl;
        }

        dots.forEach(function (d, i) {
          if (i === nextIdx) {
            d.classList.add('is-active');
            d.setAttribute('aria-selected', 'true');
          } else {
            d.classList.remove('is-active');
            d.setAttribute('aria-selected', 'false');
          }
        });

        updateQueue(nextIdx);

        if (imgEl) {
          imgEl.src = item.image;
          imgEl.alt = item.title + ' ' + item.subtitle;
          imgEl.classList.toggle('is-studio', !!item.isStudio);
          if (!prefersReduced) {
            imgEl.classList.remove(outCls);
            imgEl.classList.add(inCls);
            void imgEl.offsetWidth;
            imgEl.classList.remove(inCls);
          }
        }
        if (watermarkEl) watermarkEl.classList.remove('is-switching');
        if (q1Card) q1Card.classList.remove('is-shifting');
        if (q2Card) q2Card.classList.remove('is-shifting');
        fadeEls.forEach(function (el) { el.classList.remove('is-switching'); });

        setTimeout(function () { isSwitching = false; }, prefersReduced ? 10 : 380);
      }, prefersReduced ? 0 : 240);
    }

    function restartAuto() {
      if (autoTimer) clearInterval(autoTimer);
      if (!prefersReduced) {
        autoTimer = setInterval(function () { setHeroSlide(activeIdx + 1, 1); }, 5200);
      }
    }

    if (prevBtn) prevBtn.addEventListener('click', function () { setHeroSlide(activeIdx - 1, -1); restartAuto(); });
    if (nextBtn) nextBtn.addEventListener('click', function () { setHeroSlide(activeIdx + 1, 1); restartAuto(); });
    if (q1Card) q1Card.addEventListener('click', function () { setHeroSlide(activeIdx + 1, 1); restartAuto(); });
    if (q2Card) q2Card.addEventListener('click', function () { setHeroSlide(activeIdx + 2, 1); restartAuto(); });

    dots.forEach(function (dot) {
      dot.addEventListener('click', function () {
        var i = parseInt(dot.getAttribute('data-hero-index'), 10);
        if (!isNaN(i)) {
          setHeroSlide(i, i >= activeIdx ? 1 : -1);
          restartAuto();
        }
      });
    });

    // Keyboard arrow support when showcase is hovered/focused
    showcase.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowRight') { setHeroSlide(activeIdx + 1, 1); restartAuto(); }
      else if (e.key === 'ArrowLeft') { setHeroSlide(activeIdx - 1, -1); restartAuto(); }
    });

    // Swipe support on touch devices
    var touchX = null;
    showcase.addEventListener('touchstart', function (e) {
      touchX = e.touches && e.touches[0] ? e.touches[0].clientX : null;
    }, { passive: true });
    showcase.addEventListener('touchend', function (e) {
      if (touchX === null || !e.changedTouches || !e.changedTouches[0]) return;
      var dx = e.changedTouches[0].clientX - touchX;
      touchX = null;
      if (Math.abs(dx) > 48) {
        setHeroSlide(activeIdx + (dx < 0 ? 1 : -1), dx < 0 ? 1 : -1);
        restartAuto();
      }
    }, { passive: true });

    showcase.addEventListener('mouseenter', function () { if (autoTimer) clearInterval(autoTimer); });
    showcase.addEventListener('mouseleave', restartAuto);
    restartAuto();
  }

  /* 6. Staggered Scroll Reveal ------------------------------------------- */
  var revealEls = Array.prototype.slice.call(document.querySelectorAll('.reveal'));
  if (revealEls.length) {
    var parentGroups = new Map();
    revealEls.forEach(function (el) {
      var parent = el.parentElement;
      if (!parentGroups.has(parent)) parentGroups.set(parent, 0);
      var idx = parentGroups.get(parent);
      el.style.setProperty('--reveal-delay', Math.min(idx * 40, 160) + 'ms');
      parentGroups.set(parent, idx + 1);
    });

    var markVisible = function (el) { el.classList.add('is-visible'); };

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

  /* 7. Flash Sale Countdown ---------------------------------------------- */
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

  /* 8. Quantity Selector ------------------------------------------------- */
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

  /* 9. Product Detail Tabs ----------------------------------------------- */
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

  /* 10. Auto-submit filters ---------------------------------------------- */
  document.querySelectorAll('[data-autosubmit-filter]').forEach(function (el) {
    el.addEventListener('change', function () {
      var form = el.closest('form');
      if (form) form.submit();
    });
  });
})();
