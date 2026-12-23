<!doctype html>
<html lang="en" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= isset($pageTitle) ? h($pageTitle) . ' – ' . SITE_NAME : SITE_NAME . ' | ' . SITE_TAGLINE ?></title>
<meta name="description" content="ABRA TECH – Laptops, monitors, Smart TVs, desktop PCs, smart watches, consoles and accessories at the best price in Morocco.">
<link rel="icon" href="<?= asset('img/logo/ABRA-TECH-icon.png') ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= h($stylesheetUrl ?? asset('css/style.css')) ?>">
<script>
  (function () {
    var saved = localStorage.getItem('abratech-theme');
    if (saved === 'light' || saved === 'dark') {
      document.documentElement.setAttribute('data-theme', saved);
    }
    var lang = localStorage.getItem('abratech-lang');
    if (lang === 'fr' || lang === 'en') {
      document.documentElement.setAttribute('lang', lang);
      document.documentElement.setAttribute('dir', 'ltr');
    }
  })();
</script>
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>

<?php if (($activePage ?? '') === 'home'): ?>
<!-- Cinematic Intro Overlay (ARGUS-inspired, plays once per session via sessionStorage) -->
<div class="intro-overlay" id="introOverlay" role="dialog" aria-modal="true" aria-label="ABRA TECH intro">
  <button type="button" class="intro-skip" id="introSkip" data-i18n="intro_skip">Skip</button>
  <div class="intro-stage">
    <div class="intro-eclipse">
      <div class="intro-eclipse__glow"></div>
      <div class="intro-eclipse__ring"></div>
      <div class="intro-eclipse__ring intro-eclipse__ring--outer"></div>
      <div class="intro-eclipse__core">
        <svg class="intro-eclipse__chip" viewBox="0 0 64 64" fill="none" aria-hidden="true">
          <defs>
            <linearGradient id="introChipGrad" x1="8" y1="8" x2="56" y2="56" gradientUnits="userSpaceOnUse">
              <stop offset="0" stop-color="#FFE1A0"/>
              <stop offset="0.5" stop-color="#FF8A1E"/>
              <stop offset="1" stop-color="#C95200"/>
            </linearGradient>
          </defs>
          <rect x="16" y="16" width="32" height="32" rx="6" stroke="url(#introChipGrad)" stroke-width="3.2"/>
          <rect x="25" y="25" width="14" height="14" rx="2.5" fill="url(#introChipGrad)"/>
          <path d="M24 8v8M32 8v8M40 8v8M24 48v8M32 48v8M40 48v8M8 24h8M8 32h8M8 40h8M48 24h8M48 32h8M48 40h8" stroke="url(#introChipGrad)" stroke-width="3" stroke-linecap="round"/>
        </svg>
      </div>
    </div>
    <div class="intro-wordmark" aria-label="ABRA TECH">
      <span class="ch" style="--i:0">A</span>
      <span class="ch" style="--i:1">B</span>
      <span class="ch" style="--i:2">R</span>
      <span class="ch" style="--i:3">A</span>
      <span class="gap" aria-hidden="true"></span>
      <span class="ch ch--accent" style="--i:4">T</span>
      <span class="ch ch--accent" style="--i:5">E</span>
      <span class="ch ch--accent" style="--i:6">C</span>
      <span class="ch ch--accent" style="--i:7">H</span>
    </div>
    <div class="intro-subtitle" data-i18n="intro_subtitle">The Future of Technology</div>
    <div class="intro-bar" aria-hidden="true"><span></span></div>
  </div>
</div>
<script>
  (function () {
    try {
      var seen = sessionStorage.getItem('abratech-intro-seen') === '1';
      var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      if (seen || reduced) {
        var el = document.getElementById('introOverlay');
        if (el) el.remove();
      } else {
        document.body.classList.add('intro-locked');
      }
    } catch (e) {}
  })();
</script>
<?php endif; ?>

<div class="top-strip">
  <div class="container footer-strip__inner">
    <span class="footer-strip__msg"><?= icon_3d('truck', 18) ?> <span data-i18n="footer_strip_msg">Fast delivery all over Morocco &middot; Cash on delivery available</span></span>
    <span class="footer-strip__contact">
      <a href="tel:+<?= h(WHATSAPP_NUMBER) ?>"><?= icon_3d('phone', 16) ?> <?= h(CONTACT_PHONE_DISPLAY) ?></a>
      <span class="dot">&bull;</span>
      <span><?= icon_3d('pin', 16) ?> <?= h(CONTACT_ADDRESS) ?></span>
    </span>
  </div>
</div>

<header class="site-header">
  <div class="container navwrap">
    <nav class="navbar" id="navbar" aria-label="Main navigation">
      <a class="brand" href="<?= home_url() ?>" aria-label="ABRA TECH Home">
        <span class="brand__chip">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <rect x="6" y="6" width="12" height="12" rx="2.5" stroke="#140d04" stroke-width="2.1"/>
            <rect x="9.5" y="9.5" width="5" height="5" rx="1" fill="#140d04"/>
            <path d="M9 2.5v3.5M15 2.5v3.5M9 18v3.5M15 18v3.5M2.5 9H6M2.5 15H6M18 9h3.5M18 15h3.5" stroke="#140d04" stroke-width="1.9" stroke-linecap="round"/>
          </svg>
        </span>
        <span class="brand__word">ABRA<em>TECH</em></span>
      </a>

      <ul class="nav-links" id="navLinks">
        <li><a data-i18n="nav_home" href="<?= home_url() ?>" class="<?= ($activePage ?? '') === 'home' ? 'is-active' : '' ?>">Home</a></li>
        <li><a data-i18n="nav_products" href="<?= page_url('categorie.php') ?>" class="<?= ($activePage ?? '') === 'products' ? 'is-active' : '' ?>">Products</a></li>
        <li><a data-i18n="nav_categories" href="<?= page_url('categories.php') ?>" class="<?= ($activePage ?? '') === 'categories' ? 'is-active' : '' ?>">Categories</a></li>
        <li><a data-i18n="nav_deals" href="<?= page_url('deals.php') ?>" class="<?= ($activePage ?? '') === 'deals' ? 'is-active' : '' ?>">Deals</a></li>
        <li><a data-i18n="nav_reviews" href="<?= page_url('reviews.php') ?>" class="<?= ($activePage ?? '') === 'reviews' ? 'is-active' : '' ?>">Reviews</a></li>
        <li><a data-i18n="nav_contact" href="<?= page_url('contact.php') ?>" class="<?= ($activePage ?? '') === 'contact' ? 'is-active' : '' ?>">Contact</a></li>
        <li class="nav-links__search-mobile">
          <form action="<?= page_url('categorie.php') ?>" method="get">
            <input type="search" name="q" data-i18n-placeholder="search_placeholder" placeholder="Search laptops, PS5, monitors..." value="<?= h($_GET['q'] ?? '') ?>" aria-label="Search">
            <button type="submit" class="btn btn--primary btn--sm" data-i18n="search_btn">Search</button>
          </form>
        </li>
      </ul>

      <div class="nav-actions">
        <button type="button" class="icon-btn nav-search-btn" id="searchOpen" aria-label="Search products" title="Search (/)">
          <?= icon_3d('search', 18) ?>
        </button>

        <div class="lang-switch" role="group" aria-label="Language settings" title="Change language">
          <button type="button" data-lang-switch="en">EN</button>
          <button type="button" data-lang-switch="fr">FR</button>
        </div>

        <button type="button" class="icon-btn" id="themeToggle" aria-label="Toggle theme" data-i18n-title="theme_toggle" title="Light / dark mode">
          <?= icon_3d('sun', 18, 'icon-sun') ?>
          <?= icon_3d('moon', 18, 'icon-moon') ?>
        </button>

        <a class="icon-btn cart-btn" href="<?= page_url('panier.php') ?>" aria-label="Cart" data-i18n-title="cart_label" title="Cart">
          <?= icon_3d('cart', 21) ?>
          <span class="cart-count" id="cartCount"><?= (int)$cartManager->totalQty() ?></span>
        </a>

        <button type="button" class="nav-toggle" id="navToggle" aria-label="Open menu" aria-expanded="false" aria-controls="navLinks">
          <span></span><span></span><span></span>
        </button>
      </div>
    </nav>
  </div>
</header>

<!-- Search Overlay -->
<div class="search-overlay" id="searchOverlay" aria-hidden="true" role="dialog" aria-label="Search catalog">
  <div class="search-overlay__panel">
    <form class="search-overlay__form" action="<?= page_url('categorie.php') ?>" method="get">
      <?= icon_3d('search', 19) ?>
      <input type="search" id="searchOverlayInput" name="q" data-i18n-placeholder="search_placeholder" placeholder="Search laptops, PS5, monitors, watches..." value="<?= h($_GET['q'] ?? '') ?>" aria-label="Search">
      <button type="submit" class="btn btn--primary btn--sm" data-i18n="search_btn">Search</button>
      <button type="button" class="icon-btn" id="searchClose" aria-label="Close search" style="width:32px;height:32px;">&times;</button>
    </form>
    <div class="search-overlay__quick">
      <span data-i18n="search_quick">Popular:</span>
      <a href="<?= page_url('categorie.php', ['q' => 'PlayStation']) ?>">PlayStation 5</a>
      <a href="<?= page_url('categorie.php', ['q' => 'MacBook']) ?>">MacBook</a>
      <a href="<?= category_url('monitors') ?>">Monitors</a>
      <a href="<?= category_url('smart-watches') ?>">Smart Watches</a>
      <a href="<?= category_url('smart-tvs') ?>">Smart TVs</a>
    </div>
  </div>
</div>

<?php if ($flashMsg = $session->flash('success')): ?>
  <div class="container"><div class="alert alert--success reveal is-visible"><?= icon_3d('check', 20) ?><span><?= h($flashMsg) ?></span></div></div>
<?php endif; ?>
<?php if ($flashMsg = $session->flash('error')): ?>
  <div class="container"><div class="alert alert--error reveal is-visible"><?= h($flashMsg) ?></div></div>
<?php endif; ?>

<main id="main">
