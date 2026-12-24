(function () {
  'use strict';

  var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* 0. First-Visit-Only Cinematic 3D Intro + Replay Button --------------- */
  var cinIntro = document.getElementById('cinIntro');
  var introReplayBtn = document.getElementById('introReplayBtn');
  if (cinIntro) {
    var skipBoot = document.documentElement.classList.contains('intro-skip-boot');
    var introTimer = null;
    var introTemplateHtml = cinIntro.outerHTML;

    var startIntroInstance = function (el) {
      if (introTimer) clearTimeout(introTimer);
      document.documentElement.classList.remove('intro-skip-boot');
      document.documentElement.classList.add('intro-playing');

      var finishIntro = function (instant) {
        if (introTimer) clearTimeout(introTimer);
        document.documentElement.classList.remove('intro-playing');
        if (instant) {
          el.classList.add('is-gone');
          return;
        }
        el.classList.add('is-leaving');
        setTimeout(function () {
          el.classList.add('is-gone');
        }, 540);
      };

      introTimer = setTimeout(function () { finishIntro(false); }, 6900);
      var skipBtn = el.querySelector('#cinIntroSkip');
      if (skipBtn) {
        skipBtn.addEventListener('click', function () { finishIntro(false); });
      }
      var onIntroEsc = function (e) {
        if (e.key === 'Escape' && !el.classList.contains('is-leaving') && !el.classList.contains('is-gone')) {
          finishIntro(false);
          document.removeEventListener('keydown', onIntroEsc);
        }
      };
      document.addEventListener('keydown', onIntroEsc);
    };

    try { localStorage.setItem('abratech-intro-seen', '1'); } catch (e) {}

    if (skipBoot || prefersReduced) {
      cinIntro.classList.add('is-gone');
    } else {
      startIntroInstance(cinIntro);
    }

    if (introReplayBtn) {
      introReplayBtn.addEventListener('click', function () {
        var current = document.getElementById('cinIntro');
        var wrap = document.createElement('div');
        wrap.innerHTML = introTemplateHtml;
        var fresh = wrap.firstElementChild;
        if (current && fresh) {
          current.parentNode.replaceChild(fresh, current);
          cinIntro = fresh;
          startIntroInstance(fresh);
        }
      });
    }
  }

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
      header.classList.toggle('is-scrolled', window.scrollY > 24);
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

  /* 5. Minimal Automatic Hero Showcase (smooth continuous 4s loop) ------- */
  var showcase = document.getElementById('heroShowcase');
  if (showcase && Array.isArray(window.ABRATECH_HERO_ITEMS) && window.ABRATECH_HERO_ITEMS.length) {
    var items = window.ABRATECH_HERO_ITEMS;
    var activeIdx = 0;
    var intervalMs = 4000;
    var timerId = null;
    var isSwitching = false;

    var imgEl = document.getElementById('heroStageImg');
    var watermarkEl = document.getElementById('heroWatermark');
    var eyebrowEl = document.getElementById('heroEyebrow');
    var title1El = document.getElementById('heroTitleMain');
    var title2El = document.getElementById('heroTitleAccent');
    var descEl = document.getElementById('heroDesc');
    var viewBtn = document.getElementById('heroViewBtn');
    var prevBtn = document.getElementById('heroPrev');
    var nextBtn = document.getElementById('heroNext');
    var fadeEls = showcase.querySelectorAll('.hero-pure__fade');
    var dots = showcase.querySelectorAll('.hero-pure__dot');

    // Background preload remaining cutouts for instant zero-flash transitions
    function preloadRest() {
      items.forEach(function (it, i) {
        if (i === 0) return;
        var p = new Image();
        p.src = it.image;
      });
    }
    if ('requestIdleCallback' in window) {
      requestIdleCallback(preloadRest, { timeout: 1500 });
    } else {
      setTimeout(preloadRest, 500);
    }

    function restartProgressDot(idx) {
      dots.forEach(function (d, i) {
        var fill = d.querySelector('span');
        if (i === idx) {
          d.classList.add('is-active');
          d.setAttribute('aria-selected', 'true');
          if (fill) {
            fill.style.animation = 'none';
            void fill.offsetWidth;
            fill.style.animation = prefersReduced ? 'none' : ('heroDotFill ' + intervalMs + 'ms linear forwards');
          }
        } else {
          d.classList.remove('is-active');
          d.setAttribute('aria-selected', 'false');
          if (fill) fill.style.animation = 'none';
        }
      });
    }

    function goToSlide(targetIdx) {
      var nextIdx = (targetIdx + items.length) % items.length;
      if (nextIdx === activeIdx || isSwitching) return;
      isSwitching = true;
      var item = items[nextIdx];

      if (!prefersReduced) {
        if (imgEl) imgEl.classList.add('is-out');
        if (watermarkEl) watermarkEl.classList.add('is-out');
        fadeEls.forEach(function (el) { el.classList.add('is-out'); });
      }

      setTimeout(function () {
        activeIdx = nextIdx;
        showcase.style.setProperty('--hero-accent', item.accent || 'rgba(255, 138, 30, 0.24)');
        showcase.style.setProperty('--hero-accent-lt', item.accentLt || 'rgba(100, 116, 139, 0.14)');

        if (eyebrowEl) eyebrowEl.textContent = item.label || '';
        if (watermarkEl) watermarkEl.textContent = item.watermark || '';
        if (title1El) title1El.textContent = item.title || '';
        if (title2El) title2El.textContent = item.subtitle || '';
        if (descEl) descEl.textContent = item.desc || '';
        if (viewBtn && item.url) viewBtn.setAttribute('href', item.url);

        restartProgressDot(nextIdx);

        if (imgEl) {
          imgEl.src = item.image;
          imgEl.alt = item.title;
          if (!prefersReduced) {
            imgEl.classList.remove('is-out');
            imgEl.classList.add('is-in');
            void imgEl.offsetWidth;
            imgEl.classList.remove('is-in');
          }
        }
        if (watermarkEl) watermarkEl.classList.remove('is-out');
        fadeEls.forEach(function (el) { el.classList.remove('is-out'); });
        setTimeout(function () { isSwitching = false; }, prefersReduced ? 10 : 420);
      }, prefersReduced ? 0 : 280);
    }

    function startAutoLoop() {
      if (timerId) clearInterval(timerId);
      if (!prefersReduced) {
        timerId = setInterval(function () {
          goToSlide(activeIdx + 1);
        }, intervalMs);
      }
    }

    if (prevBtn) prevBtn.addEventListener('click', function () { goToSlide(activeIdx - 1); startAutoLoop(); });
    if (nextBtn) nextBtn.addEventListener('click', function () { goToSlide(activeIdx + 1); startAutoLoop(); });

    dots.forEach(function (dot) {
      dot.addEventListener('click', function () {
        var idx = parseInt(dot.getAttribute('data-hero-index'), 10);
        if (!isNaN(idx) && idx !== activeIdx) {
          goToSlide(idx);
          startAutoLoop();
        }
      });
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
        goToSlide(activeIdx + (dx < 0 ? 1 : -1));
        startAutoLoop();
      }
    }, { passive: true });

    // Kick off immediately — runs continuously without user having to click
    restartProgressDot(0);
    startAutoLoop();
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

  /* 9. Product Detail Tabs (with smooth fade-in) ------------------------- */
  var tabButtons = document.querySelectorAll('.tabs button');
  if (tabButtons.length) {
    tabButtons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        tabButtons.forEach(function (b) { b.classList.remove('is-active'); });
        document.querySelectorAll('[data-tab-panel]').forEach(function (p) {
          p.style.display = 'none';
          p.classList.remove('is-tab-active');
        });
        btn.classList.add('is-active');
        var panel = document.querySelector('[data-tab-panel="' + btn.dataset.tab + '"]');
        if (panel) {
          panel.style.display = 'block';
          void panel.offsetWidth;
          panel.classList.add('is-tab-active');
        }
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

  /* 11. Slide-Out Filter Drawer (Desktop right panel / Mobile bottom sheet) */
  var filterOpenBtn = document.getElementById('filterDrawerOpen');
  var filterDrawer = document.getElementById('filterDrawer');
  var filterBackdrop = document.getElementById('filterBackdrop');
  var filterCloseBtn = document.getElementById('filterDrawerClose');
  if (filterOpenBtn && filterDrawer && filterBackdrop) {
    var setDrawerOpen = function (open) {
      filterDrawer.classList.toggle('is-open', open);
      filterBackdrop.classList.toggle('is-open', open);
      filterDrawer.setAttribute('aria-hidden', open ? 'false' : 'true');
      filterBackdrop.setAttribute('aria-hidden', open ? 'false' : 'true');
      filterOpenBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
      document.documentElement.classList.toggle('drawer-open', open);
    };
    filterOpenBtn.addEventListener('click', function () { setDrawerOpen(true); });
    if (filterCloseBtn) filterCloseBtn.addEventListener('click', function () { setDrawerOpen(false); });
    filterBackdrop.addEventListener('click', function () { setDrawerOpen(false); });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && filterDrawer.classList.contains('is-open')) setDrawerOpen(false);
    });
    // Live active pill visual toggle on brand checkboxes
    filterDrawer.querySelectorAll('.fd-brand input[type="checkbox"]').forEach(function (cb) {
      cb.addEventListener('change', function () {
        var pill = cb.closest('.fd-brand');
        if (pill) pill.classList.toggle('is-checked', cb.checked);
      });
    });
  }
})();
