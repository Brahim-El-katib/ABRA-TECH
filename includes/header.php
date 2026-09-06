<!doctype html>
<html lang="en" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= isset($pageTitle) ? h($pageTitle) . ' – ' . SITE_NAME : SITE_NAME . ' | ' . SITE_TAGLINE ?></title>
<meta name="description" content="ABRA TECH – Laptops, monitors, Smart TVs, desktop PCs, smart watches, consoles and accessories at the best price in Morocco.">
<link rel="icon" href="<?= asset('img/logo/ABRA-TECH-icon.png') ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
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

<header class="site-header">
  <div class="container navwrap">
    <nav class="navbar" id="navbar">
      <a class="brand" href="<?= home_url() ?>">
        <img src="<?= asset('img/logo/ABRA-TECH-logo.svg') ?>" alt="ABRA TECH" class="brand__logo">
      </a>

      <button class="nav-toggle" id="navToggle" aria-label="Open menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>

      <ul class="nav-links" id="navLinks">
        <li><a data-i18n="nav_home" href="<?= home_url() ?>" class="<?= ($activePage ?? '') === 'home' ? 'is-active' : '' ?>">Home</a></li>
        <li><a data-i18n="nav_products" href="<?= page_url('categorie.php') ?>" class="<?= ($activePage ?? '') === 'products' ? 'is-active' : '' ?>">Products</a></li>
        <li><a data-i18n="nav_categories" href="<?= page_url('categories.php') ?>" class="<?= ($activePage ?? '') === 'categories' ? 'is-active' : '' ?>">Categories</a></li>
        <li><a data-i18n="nav_deals" href="<?= page_url('deals.php') ?>" class="<?= ($activePage ?? '') === 'deals' ? 'is-active' : '' ?>">Deals</a></li>
        <li><a data-i18n="nav_reviews" href="<?= page_url('reviews.php') ?>" class="<?= ($activePage ?? '') === 'reviews' ? 'is-active' : '' ?>">Reviews</a></li>
        <li><a data-i18n="nav_contact" href="<?= page_url('contact.php') ?>" class="<?= ($activePage ?? '') === 'contact' ? 'is-active' : '' ?>">Contact</a></li>
      </ul>

      <form class="nav-search" action="<?= page_url('categorie.php') ?>" method="get">
        <input type="search" name="q" data-i18n-placeholder="search_placeholder" placeholder="Search for a product..." value="<?= h($_GET['q'] ?? '') ?>" aria-label="Search">
        <button type="submit" aria-label="Search">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2"/><line x1="21" y1="21" x2="16.65" y2="16.65" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        </button>
      </form>

      <div class="nav-actions">
        <div class="lang-switch" role="group" aria-label="Language settings" title="Change language">
          <button type="button" data-lang-switch="en">EN</button>
          <button type="button" data-lang-switch="fr">FR</button>
        </div>
        <button class="icon-btn" id="themeToggle" aria-label="Toggle theme" title="Light / dark mode">
          <svg class="icon-sun" width="20" height="20" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="5" stroke="currentColor" stroke-width="2"/><g stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.2" y1="4.2" x2="5.6" y2="5.6"/><line x1="18.4" y1="18.4" x2="19.8" y2="19.8"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.2" y1="19.8" x2="5.6" y2="18.4"/><line x1="18.4" y1="5.6" x2="19.8" y2="4.2"/></g></svg>
          <svg class="icon-moon" width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M20 14.5A8.5 8.5 0 1 1 9.5 4a7 7 0 0 0 10.5 10.5Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
        </button>
        <a class="icon-btn cart-btn" href="<?= page_url('panier.php') ?>" aria-label="Cart" data-i18n-title="cart_label">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M3 4h2l2.4 12.4a2 2 0 0 0 2 1.6h7.6a2 2 0 0 0 2-1.6L21 8H6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><circle cx="10" cy="21" r="1.4" fill="currentColor"/><circle cx="18" cy="21" r="1.4" fill="currentColor"/></svg>
          <span class="cart-count" id="cartCount"><?= (int)$cartManager->totalQty() ?></span>
        </a>
      </div>
    </nav>
  </div>
</header>

<?php if ($flashMsg = $session->flash('success')): ?>
  <div class="container"><div class="alert alert--success reveal"><?= h($flashMsg) ?></div></div>
<?php endif; ?>
<?php if ($flashMsg = $session->flash('error')): ?>
  <div class="container"><div class="alert alert--error reveal"><?= h($flashMsg) ?></div></div>
<?php endif; ?>

<main id="main">
