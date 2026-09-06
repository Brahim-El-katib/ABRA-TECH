(function () {
  'use strict';

  /* Theme toggle -------------------------------------------------------- */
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

  /* Mobile nav ------------------------------------------------------------ */
  var navToggle = document.getElementById('navToggle');
  var navLinks = document.getElementById('navLinks');
  if (navToggle && navLinks) {
    navToggle.addEventListener('click', function () {
      var open = navLinks.classList.toggle('is-open');
      navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  /* Scroll reveal ----------------------------------------------------------- */
  var revealEls = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && revealEls.length) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });
    revealEls.forEach(function (el) { io.observe(el); });
  } else {
    revealEls.forEach(function (el) { el.classList.add('is-visible'); });
  }

  /* Flash sale countdown ----------------------------------------------------- */
  var countdownEl = document.querySelector('[data-countdown]');
  if (countdownEl) {
    var deadline = localStorage.getItem('abratech-flash-deadline');
    var now = Date.now();
    if (!deadline || parseInt(deadline, 10) < now) {
      deadline = now + 1000 * 60 * 60 * 30; // ~30h rolling window
      localStorage.setItem('abratech-flash-deadline', String(deadline));
    } else {
      deadline = parseInt(deadline, 10);
    }
    var hEl = countdownEl.querySelector('[data-h]');
    var mEl = countdownEl.querySelector('[data-m]');
    var sEl = countdownEl.querySelector('[data-s]');
    function tick() {
      var diff = Math.max(0, deadline - Date.now());
      var h = Math.floor(diff / 3600000);
      var m = Math.floor((diff % 3600000) / 60000);
      var s = Math.floor((diff % 60000) / 1000);
      if (hEl) hEl.textContent = String(h).padStart(2, '0');
      if (mEl) mEl.textContent = String(m).padStart(2, '0');
      if (sEl) sEl.textContent = String(s).padStart(2, '0');
    }
    tick();
    setInterval(tick, 1000);
  }

  /* Quantity selector (product detail + cart page) --------------------------- */
  document.querySelectorAll('[data-qty]').forEach(function (wrap) {
    var input = wrap.querySelector('input');
    var min = parseInt(input.getAttribute('min') || '1', 10);
    var max = parseInt(input.getAttribute('max') || '99', 10);
    wrap.querySelectorAll('button').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var val = parseInt(input.value || '1', 10);
        if (btn.dataset.dir === 'up') val = Math.min(max, val + 1);
        else val = Math.max(min, val - 1);
        input.value = val;
        if (btn.dataset.autosubmit && input.form) input.form.submit();
      });
    });
  });

  /* Tabs (product detail) ------------------------------------------------ */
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

  /* Filters: submit form automatically on checkbox/select change ------------ */
  document.querySelectorAll('[data-autosubmit-filter]').forEach(function (el) {
    el.addEventListener('change', function () {
      el.closest('form').submit();
    });
  });
})();
