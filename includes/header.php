<?php
$seoBaseUrl = defined('SITE_URL') ? SITE_URL : 'https://abratech.rf.gd';
$seoTitle = isset($pageTitle) ? h($pageTitle) . ' – ' . SITE_NAME : SITE_NAME . ' | ' . SITE_TAGLINE . ' – Laptops, PS5, Monitors & Gaming in Morocco';
$seoDesc = isset($pageDescription) && $pageDescription !== ''
  ? h($pageDescription)
  : 'ABRA TECH (ABRATECH) — Curated laptops, PlayStation 5, gaming PCs, monitors, Smart TVs, smart watches & pro accessories in Agadir, Morocco. Honest pricing & fast delivery.';
$seoRobots = !empty($pageNoIndex) ? 'noindex, nofollow' : 'index, follow, max-image-preview:large';
$reqUri = (string)($_SERVER['REQUEST_URI'] ?? '/');
$reqPath = parse_url($reqUri, PHP_URL_PATH) ?: '/';
$canonicalUrl = $seoBaseUrl . ($reqPath === '/index.php' ? '/' : $reqPath);
$isProductPage = str_ends_with($reqPath, '/produit.php');
if ($isProductPage && !empty($_GET['slug']) && is_string($_GET['slug'])) {
  $canonicalUrl .= '?slug=' . rawurlencode($_GET['slug']);
} elseif (($activePage ?? '') === 'products' && !empty($_GET['cat']) && is_string($_GET['cat'])) {
  $canonicalUrl .= '?cat=' . rawurlencode($_GET['cat']);
}
$seoImage = isset($pageOgImage) && $pageOgImage !== ''
  ? $pageOgImage
  : $seoBaseUrl . '/assets/img/logo/ABRA-TECH-icon.png';
?>
<!doctype html>
<html lang="en" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $seoTitle ?></title>
<meta name="description" content="<?= $seoDesc ?>">
<meta name="robots" content="<?= $seoRobots ?>">
<meta name="author" content="ABRA TECH – Brahim El Katib">
<meta name="theme-color" content="#0b0c10">
<link rel="canonical" href="<?= h($canonicalUrl) ?>">

<!-- Open Graph / WhatsApp / Social Preview -->
<meta property="og:type" content="<?= $isProductPage ? 'product' : 'website' ?>">
<meta property="og:site_name" content="ABRA TECH">
<meta property="og:locale" content="en_US">
<meta property="og:title" content="<?= $seoTitle ?>">
<meta property="og:description" content="<?= $seoDesc ?>">
<meta property="og:url" content="<?= h($canonicalUrl) ?>">
<meta property="og:image" content="<?= h($seoImage) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= $seoTitle ?>">
<meta name="twitter:description" content="<?= $seoDesc ?>">
<meta name="twitter:image" content="<?= h($seoImage) ?>">

<?php if (($activePage ?? '') === 'home'):
  $ldOrg = [
    '@context' => 'https://schema.org',
    '@graph' => [
      [
        '@type' => 'Store',
        '@id' => $seoBaseUrl . '/#store',
        'name' => 'ABRA TECH',
        'alternateName' => ['ABRATECH', 'Abra Tech Morocco'],
        'url' => $seoBaseUrl . '/',
        'logo' => $seoBaseUrl . '/assets/img/logo/ABRA-TECH-icon.png',
        'image' => $seoBaseUrl . '/assets/img/logo/ABRA-TECH-icon.png',
        'description' => 'Curated laptops, PlayStation 5, gaming setups, monitors, Smart TVs, smart watches and pro accessories in Morocco.',
        'telephone' => CONTACT_PHONE_DISPLAY,
        'email' => CONTACT_EMAIL,
        'priceRange' => '$$',
        'address' => [
          '@type' => 'PostalAddress',
          'addressLocality' => 'Agadir',
          'postalCode' => '80000',
          'addressCountry' => 'MA',
        ],
        'sameAs' => [
          'https://github.com/Brahim-El-katib',
        ],
      ],
      [
        '@type' => 'WebSite',
        '@id' => $seoBaseUrl . '/#website',
        'url' => $seoBaseUrl . '/',
        'name' => 'ABRA TECH',
        'alternateName' => 'ABRATECH',
        'potentialAction' => [
          '@type' => 'SearchAction',
          'target' => $seoBaseUrl . '/pages/categorie.php?q={search_term_string}',
          'query-input' => 'required name=search_term_string',
        ],
      ],
    ],
  ];
?>
<script type="application/ld+json"><?= json_encode($ldOrg, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<?php endif; ?>

<link rel="icon" type="image/svg+xml" href="<?= asset('img/logo/ABRA-TECH-favicon.svg') ?>">
<link rel="icon" href="<?= asset('img/logo/ABRA-TECH-icon.png') ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= h($stylesheetUrl ?? asset('css/style.css')) ?>?v=29">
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
    // Play the intro only on the first visit in this browser.
    var seenIntro = false;
    try { seenIntro = localStorage.getItem('abratech-intro-seen') === '1'; } catch (e) {}
    var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduced || seenIntro) {
      document.documentElement.classList.add('intro-skip-boot');
    } else if (<?= ($activePage ?? '') === 'home' ? 'true' : 'false' ?>) {
      document.documentElement.classList.add('intro-playing');
    }
  })();
</script>
</head>
<body>
<?php if (($activePage ?? '') === 'home'): ?>
  <?php require __DIR__ . '/intro.php'; ?>
<?php endif; ?>
<a class="skip-link" href="#main">Skip to content</a>

<header class="site-header">
  <div class="container navwrap">
    <nav class="navbar" id="navbar" aria-label="Main navigation">
      <a class="brand" href="<?= home_url() ?>" aria-label="ABRATECH Home">
        <span class="brand__chip">
          <svg viewBox="0 0 64 64" width="100%" height="100%" aria-hidden="true">
            <defs>
              <linearGradient id="hdrChipGrad" x1="8" y1="6" x2="56" y2="58" gradientUnits="userSpaceOnUse">
                <stop offset="0" stop-color="#FFC15E"/>
                <stop offset="0.52" stop-color="#FF8A1E"/>
                <stop offset="1" stop-color="#EA6100"/>
              </linearGradient>
            </defs>
            <circle cx="32" cy="32" r="32" fill="url(#hdrChipGrad)"/>
            <g fill="none" stroke="#110B04" stroke-width="4.4" stroke-linecap="round" stroke-linejoin="round">
              <rect x="20" y="20" width="24" height="24" rx="5.5"/>
              <path d="M27 12v8M37 12v8M27 44v8M37 44v8M12 27h8M12 37h8M44 27h8M44 37h8"/>
            </g>
            <rect x="27" y="27" width="10" height="10" rx="2.2" fill="#110B04"/>
          </svg>
        </span>
        <span class="brand__word">ABRA<em>TECH</em></span>
      </a>

      <ul class="nav-links" id="navLinks">
        <li><a data-i18n="nav_home" href="<?= home_url() ?>" class="<?= ($activePage ?? '') === 'home' ? 'is-active' : '' ?>">Home</a></li>
        <li><a data-i18n="nav_products" href="<?= page_url('categorie.php') ?>" class="<?= ($activePage ?? '') === 'products' ? 'is-active' : '' ?>">Products</a></li>
        <li><a data-i18n="nav_categories" href="<?= page_url('categories.php') ?>" class="<?= ($activePage ?? '') === 'categories' ? 'is-active' : '' ?>">Categories</a></li>
        <li><a data-i18n="nav_deals" href="<?= page_url('deals.php') ?>" class="<?= ($activePage ?? '') === 'deals' ? 'is-active' : '' ?>">Deals</a></li>
        <li><a data-i18n="nav_about" href="<?= page_url('about.php') ?>" class="<?= ($activePage ?? '') === 'about' ? 'is-active' : '' ?>">About</a></li>
        <li class="nav-links__search-mobile">
          <form action="<?= page_url('categorie.php') ?>" method="get">
            <input type="search" name="q" data-i18n-placeholder="search_placeholder" placeholder="Search laptops, PS5, monitors..." value="<?= h($_GET['q'] ?? '') ?>" aria-label="Search">
            <button type="submit" class="btn btn--primary btn--sm" data-i18n="search_btn">Search</button>
          </form>
        </li>
      </ul>

      <div class="nav-actions">
        <?php if (($activePage ?? '') === 'home'): ?>
        <button type="button" class="icon-btn nav-intro-btn" id="introReplayBtn" aria-label="Play intro" data-i18n-title="intro_replay" title="Replay intro">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M8 5.14v13.72a1 1 0 0 0 1.52.85l11-6.86a1 1 0 0 0 0-1.7l-11-6.86A1 1 0 0 0 8 5.14Z"/>
          </svg>
        </button>
        <?php endif; ?>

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
