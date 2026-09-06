<?php
define('BASE', '');
require_once __DIR__ . '/includes/db.php';
$activePage = 'home';
$pageTitle = null;

$heroProduct = $productManager->findBySlug('apple-apple-macbook-pro-14-m4-pro-mx2e3') ?? ($productManager->all()[0] ?? null);
$featured = $productManager->featured(8);
$flash = $productManager->flashSale(4);
$categories = $productManager->categories();
$categoryBanner = category_display_data();

require __DIR__ . '/includes/header.php';
?>

<section class="hero">
  <div class="hero__bg"></div>
  <div class="container hero__grid">
    <div>
      <span class="eyebrow" data-i18n="hero_eyebrow">ABRA TECH &middot; The Future of Technology</span>
      <h1><span data-i18n="hero_title_1">The Technology You'll Love,</span> <span data-i18n="hero_title_2">At a Price That Suits You</span></h1>
      <p class="lead" data-i18n="hero_lead">Laptops, monitors, Smart TVs, desktop PCs, smart watches, consoles and accessories — all brand new, with warranty and delivery all over Morocco.</p>
      <div class="hero__cta">
        <a class="btn btn--primary" data-i18n="hero_cta_shop" href="<?= page_url('categorie.php') ?>">Browse products</a>
        <a class="btn btn--ghost" href="<?= page_url('deals.php') ?>"><span data-i18n="hero_cta_deals">Flash Sale</span> &#9889;</a>
      </div>
      <div class="hero__stats">
        <div class="hero__stat"><b>80+</b><span data-i18n="hero_stat_products">Products</span></div>
        <div class="hero__stat"><b>1200+</b><span>Happy customers</span></div>
        <div class="hero__stat"><b>4.8/5</b><span data-i18n="hero_stat_rating">Average rating</span></div>
        <div class="hero__stat"><b>24/48h</b><span data-i18n="hero_stat_delivery">Delivery</span></div>
      </div>
    </div>
    <div class="hero__podium hero__podium--dynamic">
      <div class="hero__glow"></div>
      <div class="hero__glow hero__glow--2"></div>
      <div class="hero__ring"></div>
      <div class="hero__speedlines">
        <span></span><span></span><span></span><span></span>
      </div>
      <div class="hero-fly">
        <img class="hero-fly__item hero-fly__laptop" src="<?= asset('img/hero/hero-laptop.png') ?>" alt="Laptop ABRA TECH">
        <img class="hero-fly__item hero-fly__monitor" src="<?= asset('img/hero/hero-monitor.png') ?>" alt="Moniteur ABRA TECH">
        <img class="hero-fly__item hero-fly__watch" src="<?= asset('img/hero/hero-watch.png') ?>" alt="Smart Watch ABRA TECH">
        <img class="hero-fly__item hero-fly__console" src="<?= asset('img/hero/hero-console.png') ?>" alt="Console ABRA TECH">
        <img class="hero-fly__item hero-fly__tv" src="<?= asset('img/hero/hero-tv.png') ?>" alt="Smart TV ABRA TECH">
      </div>
    </div>
  
</section>

<section class="trustbar">
  <div class="container trustbar__grid">
    <div class="trust-item reveal"><div class="ic"><svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M3 7h13v9H3z" stroke="currentColor" stroke-width="2"/><path d="M16 10h3l2 3v3h-5z" stroke="currentColor" stroke-width="2"/><circle cx="7.5" cy="18" r="1.6" fill="currentColor"/><circle cx="17.5" cy="18" r="1.6" fill="currentColor"/></svg></div><div><b data-i18n="trust_delivery_title">Fast delivery</b><span data-i18n="trust_delivery_sub">All over Morocco</span></div></div>
    <div class="trust-item reveal"><div class="ic"><svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M12 2 4 5v6c0 5 3.4 8.7 8 11 4.6-2.3 8-6 8-11V5Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg></div><div><b data-i18n="trust_warranty_title">Official warranty</b><span data-i18n="trust_warranty_sub">On every product</span></div></div>
    <div class="trust-item reveal"><div class="ic"><svg width="20" height="20" viewBox="0 0 24 24" fill="none"><rect x="3" y="6" width="18" height="13" rx="2" stroke="currentColor" stroke-width="2"/><path d="M3 10h18" stroke="currentColor" stroke-width="2"/></svg></div><div><b data-i18n="trust_pay_title">Flexible payment</b><span data-i18n="trust_pay_sub">Cash on delivery, transfer, WhatsApp</span></div></div>
    <div class="trust-item reveal"><div class="ic"><svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5.1-1.3A10 10 0 1 0 12 2Z" stroke="currentColor" stroke-width="2"/></svg></div><div><b data-i18n="trust_support_title">WhatsApp support</b><span data-i18n="trust_support_sub">Fast replies, every day</span></div></div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section__head">
      <div><span class="eyebrow" data-i18n="cat_eyebrow">Categories</span><h2 data-i18n="cat_title">Browse by Category</h2></div>
      <a class="btn btn--ghost btn--sm" data-i18n="cat_seeall" href="<?= page_url('categories.php') ?>">See all categories</a>
    </div>
    <div class="cat-grid cat-grid--banner">
      <?php foreach ($categories as $cat):
        $meta = $categoryBanner[$cat['slug']] ?? ['img' => $cat['image'], 'c1' => '#ff8a1e', 'c2' => '#c95f00'];
        $imgSrc = isset($categoryBanner[$cat['slug']]) ? asset('img/categories/' . $meta['img']) : asset('img/products/' . $meta['img']);
      ?>
        <a class="cat-banner reveal" href="<?= category_url($cat['slug']) ?>" style="--c1: <?= h($meta['c1']) ?>; --c2: <?= h($meta['c2']) ?>;">
          <span class="cat-banner__glow"></span>
          <div class="cat-banner__text">
            <span class="cat-banner__count"><?= (int)$cat['count'] ?> products</span>
            <h3><?= h($meta['label'] ?? $cat['name']) ?></h3>
            <span class="cat-banner__link">Shop now <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
          </div>
          <img class="cat-banner__img" src="<?= $imgSrc ?>" alt="<?= h($meta['label'] ?? $cat['name']) ?>" loading="lazy">
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section--tight">
  <div class="container">
    <div class="flash reveal">
      <div class="flash__head">
        <div class="flash__title">
          <div class="bolt">&#9889;</div>
          <div><h3 style="margin-bottom:2px;" data-i18n="flash_title">Flash Sale</h3><span class="muted" data-i18n="flash_sub">Limited-time offers</span></div>
        </div>
        <div class="countdown" data-countdown>
          <div><b data-h>00</b><span data-i18n="time_hours">Hours</span></div>
          <div><b data-m>00</b><span data-i18n="time_min">Min</span></div>
          <div><b data-s>00</b><span data-i18n="time_sec">Sec</span></div>
        </div>
        <a class="btn btn--primary btn--sm" data-i18n="deals_seeall" href="<?= page_url('deals.php') ?>">See all deals</a>
      </div>
      <div class="prod-grid">
        <?php foreach ($flash as $p): include __DIR__ . '/includes/partials/product-card.php'; endforeach; ?>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section__head">
      <div><span class="eyebrow" data-i18n="featured_eyebrow">Selection</span><h2 data-i18n="featured_title">Most popular</h2></div>
      <a class="btn btn--ghost btn--sm" data-i18n="see_all" href="<?= page_url('categorie.php') ?>">See all</a>
    </div>
    <div class="prod-grid">
      <?php foreach ($featured as $p): include __DIR__ . '/includes/partials/product-card.php'; endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section__head">
      <div><span class="eyebrow" data-i18n="reviews_eyebrow">Customer reviews</span><h2 data-i18n="reviews_title">What our customers say</h2></div>
      <a class="btn btn--ghost btn--sm" data-i18n="reviews_seeall" href="<?= page_url('reviews.php') ?>">See all reviews</a>
    </div>
    <div class="review-grid">
      <div class="review-card reveal">
        <span class="review-card__quote">&#8221;</span>
        <div class="review-card__stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
        <p>&laquo; Ordered a laptop and got it in 3 days, packaging was perfect and the product was genuine. Thanks ABRA TECH! &raquo;</p>
        <div class="review-card__who"><div class="avatar">Y</div><div><b>Youssef B.</b><span>Agadir &middot; <span data-i18n="verified_customer">Verified customer</span></span></div></div>
      </div>
      <div class="review-card reveal">
        <span class="review-card__quote">&#8221;</span>
        <div class="review-card__stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
        <p>&laquo; The monitor I bought was a great price and great quality. Customer support answered me fast on WhatsApp. &raquo;</p>
        <div class="review-card__who"><div class="avatar">S</div><div><b>Salma K.</b><span>Casablanca &middot; <span data-i18n="verified_customer">Verified customer</span></span></div></div>
      </div>
      <div class="review-card reveal">
        <span class="review-card__quote">&#8221;</span>
        <div class="review-card__stars">&#9733;&#9733;&#9733;&#9733;&#9734;</div>
        <p>&laquo; My PS5 arrived on time, everything was perfect and 100% genuine. &raquo;</p>
        <div class="review-card__who"><div class="avatar">A</div><div><b>Anas T.</b><span>Rabat &middot; <span data-i18n="verified_customer">Verified customer</span></span></div></div>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="newsletter-cta reveal">
      <span class="eyebrow" style="justify-content:center;" data-i18n="nav_newsletter">Newsletter</span>
      <h2 data-i18n="newsletter_title">Be the first to know about our offers</h2>
      <p class="muted" data-i18n="newsletter_lead">Subscribe to get new arrivals and exclusive promos.</p>
      <form action="<?= page_url('newsletter.php') ?>" method="post">
        <input type="email" name="email" data-i18n-placeholder="newsletter_placeholder" placeholder="Your email" required>
        <button type="submit" class="btn btn--primary" data-i18n="newsletter_cta">Subscribe</button>
      </form>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
