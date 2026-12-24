<?php
define('BASE', '');
require_once __DIR__ . '/includes/db.php';
$activePage = 'home';
$pageTitle = null;

$featured = $productManager->featured(8);
$flash = $productManager->flashSale(6);
$categories = $productManager->categories();
$categoryBanner = category_display_data();

// 9 Flagship Showcase Items — ALL 100% transparent WebP cutouts
// Minimal luxury hero: NO upfront price clutter, NO side queue distraction
$heroSpecs = [
    [
        'slug'      => 'sony-playstation-5-slim-digital-edition-cfi-2016b',
        'label'     => 'PlayStation',
        'watermark' => 'GAMING',
        'title'     => 'PlayStation 5',
        'subtitle'  => 'Slim & DualSense.',
        'desc'      => 'Ultra-fast SSD loading, 4K HDR immersion, and next-gen haptic precision.',
        'image'     => asset('img/hero/showcase-ps5.webp') . '?v=3',
        'accent'    => 'rgba(255, 138, 30, 0.24)',
        'accentLt'  => 'rgba(59, 130, 246, 0.14)',
    ],
    [
        'slug'      => 'apple-apple-macbook-pro-14-m4-pro-mx2e3',
        'label'     => 'Laptop',
        'watermark' => 'LAPTOP',
        'title'     => 'MacBook Pro 14',
        'subtitle'  => 'M4 Pro Power.',
        'desc'      => 'Space Black aluminum crafted for pro creators, developers, and all-day speed.',
        'image'     => asset('img/hero/showcase-laptop.webp') . '?v=3',
        'accent'    => 'rgba(255, 148, 56, 0.22)',
        'accentLt'  => 'rgba(234, 126, 20, 0.13)',
    ],
    [
        'slug'      => 'asus-asus-rog-g16chr-g16chr-71470f',
        'label'     => 'Desktop PC',
        'watermark' => 'DESKTOP',
        'title'     => 'ASUS ROG Tower',
        'subtitle'  => 'RTX Performance.',
        'desc'      => 'Brushed gunmetal desktop power engineered for high-refresh gaming and creation.',
        'image'     => asset('img/hero/showcase-pc.webp') . '?v=3',
        'accent'    => 'rgba(255, 112, 36, 0.24)',
        'accentLt'  => 'rgba(234, 88, 12, 0.13)',
    ],
    [
        'slug'      => 'lg-lg-oled-evo-c4-55-oled55c46la',
        'label'     => 'Smart TV',
        'watermark' => 'CINEMA',
        'title'     => 'LG OLED evo',
        'subtitle'  => 'Pure 4K Cinema.',
        'desc'      => 'Frameless living-room clarity with infinite contrast and Dolby Atmos sound.',
        'image'     => asset('img/hero/showcase-tv.webp') . '?v=3',
        'accent'    => 'rgba(56, 189, 208, 0.22)',
        'accentLt'  => 'rgba(14, 165, 233, 0.13)',
    ],
    [
        'slug'      => 'samsung-samsung-odyssey-g5-32-ls32cg552euxen',
        'label'     => 'Monitor',
        'watermark' => 'MONITOR',
        'title'     => 'Odyssey G5',
        'subtitle'  => '32" Curved QHD.',
        'desc'      => 'Immersive 1000R curve and silky 165Hz clarity built for competitive focus.',
        'image'     => asset('img/hero/showcase-monitor.webp') . '?v=3',
        'accent'    => 'rgba(255, 158, 44, 0.24)',
        'accentLt'  => 'rgba(217, 119, 6, 0.14)',
    ],
    [
        'slug'      => 'apple-apple-watch-ultra-2-mx4p3',
        'label'     => 'Smart Watch',
        'watermark' => 'WATCH',
        'title'     => 'Watch Ultra 2',
        'subtitle'  => 'Titanium Precision.',
        'desc'      => 'Rugged everyday intelligence with crisp OLED brightness and multi-day endurance.',
        'image'     => asset('img/hero/showcase-watch.webp') . '?v=3',
        'accent'    => 'rgba(255, 130, 28, 0.24)',
        'accentLt'  => 'rgba(234, 88, 12, 0.13)',
    ],
    [
        'slug'      => 'hyperx-hyperx-cloud-iii-wired-727a8aa',
        'label'     => 'Audio',
        'watermark' => 'AUDIO',
        'title'     => 'HyperX Cloud III',
        'subtitle'  => 'Spatial Clarity.',
        'desc'      => 'Studio-tuned 53mm drivers with memory foam comfort for marathon sessions.',
        'image'     => asset('img/hero/showcase-headset.webp') . '?v=3',
        'accent'    => 'rgba(255, 118, 42, 0.22)',
        'accentLt'  => 'rgba(100, 116, 139, 0.15)',
    ],
    [
        'slug'      => 'razer-razer-iskur-v2-rz38-04900100',
        'label'     => 'Gaming Chair',
        'watermark' => 'COMFORT',
        'title'     => 'Razer Iskur V2',
        'subtitle'  => 'Ergonomic Form.',
        'desc'      => 'Adaptive lumbar support and breathable leatherette sculpted for long hours.',
        'image'     => asset('img/hero/showcase-chair.webp') . '?v=3',
        'accent'    => 'rgba(255, 142, 36, 0.22)',
        'accentLt'  => 'rgba(71, 85, 105, 0.14)',
    ],
    [
        'slug'      => 'hyperx-hyperx-alloy-origins-core-4p5p3aa',
        'label'     => 'Keyboard',
        'watermark' => 'KEYBOARD',
        'title'     => 'Mechanical TKL',
        'subtitle'  => 'Crafted Aluminum.',
        'desc'      => 'Tactile precision, full brushed chassis, and warm understated backlighting.',
        'image'     => asset('img/hero/showcase-keyboard.webp') . '?v=4',
        'accent'    => 'rgba(255, 166, 48, 0.24)',
        'accentLt'  => 'rgba(217, 119, 6, 0.13)',
    ],
];

$heroItems = [];
foreach ($heroSpecs as $spec) {
    $prod = $productManager->findBySlug($spec['slug']);
    if (!$prod) continue;
    $heroItems[] = [
        'label'     => $spec['label'],
        'watermark' => $spec['watermark'],
        'title'     => $spec['title'],
        'subtitle'  => $spec['subtitle'],
        'desc'      => $spec['desc'],
        'image'     => $spec['image'],
        'accent'    => $spec['accent'],
        'accentLt'  => $spec['accentLt'],
        'url'       => product_url($prod),
    ];
}
$firstHero = $heroItems[0] ?? null;

require __DIR__ . '/includes/header.php';
?>

<?php if ($firstHero): ?>
<!-- Minimal Luxury Auto-Cycling Hero Showcase -->
<section class="hero-pure" id="heroShowcase" style="--hero-accent: <?= h($firstHero['accent']) ?>; --hero-accent-lt: <?= h($firstHero['accentLt']) ?>;" aria-label="Featured ABRA TECH collection">
  <div class="hero-pure__ambient" aria-hidden="true">
    <div class="hero-pure__glow"></div>
  </div>

  <div class="container hero-pure__inner">
    <div class="hero-pure__grid">
      <!-- Clean Left Copy (no upfront price clutter) -->
      <div class="hero-pure__copy">
        <span class="hero-pure__eyebrow hero-pure__fade" id="heroEyebrow"><?= h($firstHero['label']) ?></span>
        <h1 class="hero-pure__title hero-pure__fade">
          <span id="heroTitleMain"><?= h($firstHero['title']) ?></span>
          <span class="accent" id="heroTitleAccent"><?= h($firstHero['subtitle']) ?></span>
        </h1>
        <p class="hero-pure__desc hero-pure__fade" id="heroDesc"><?= h($firstHero['desc']) ?></p>

        <div class="hero-pure__actions">
          <a class="btn btn--primary" id="heroViewBtn" href="<?= h($firstHero['url']) ?>">
            <span data-i18n="hero_explore">Explore product</span>
            <?= icon_3d('arrow-right', 16) ?>
          </a>
          <a class="btn btn--ghost" href="<?= page_url('categorie.php') ?>" data-i18n="hero_browse">Browse store</a>
        </div>
      </div>

      <!-- Clean Right Product Spotlight + Watermark Category Word + Soft Shadow -->
      <div class="hero-pure__stage">
        <div class="hero-pure__watermark" id="heroWatermark" aria-hidden="true"><?= h($firstHero['watermark']) ?></div>
        <div class="hero-pure__media">
          <img
            id="heroStageImg"
            class="hero-pure__img"
            src="<?= h($firstHero['image']) ?>"
            alt="<?= h($firstHero['title']) ?>"
            fetchpriority="high"
            decoding="async"
          >
        </div>
        <div class="hero-pure__shadow" aria-hidden="true"></div>
      </div>
    </div>

    <!-- Compact Navigation Controls: Prev Arrow + Auto-Fill Dots + Next Arrow -->
    <div class="hero-pure__nav">
      <button type="button" class="hero-pure__arrow" id="heroPrev" aria-label="Previous product">
        <?= icon_3d('arrow-left', 16) ?>
      </button>

      <div class="hero-pure__dots" role="tablist" aria-label="Showcase progress">
        <?php foreach ($heroItems as $i => $item): ?>
          <button
            type="button"
            class="hero-pure__dot <?= $i === 0 ? 'is-active' : '' ?>"
            role="tab"
            aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"
            aria-label="<?= h($item['label']) ?>"
            data-hero-index="<?= $i ?>"
          ><span></span></button>
        <?php endforeach; ?>
      </div>

      <button type="button" class="hero-pure__arrow" id="heroNext" aria-label="Next product">
        <?= icon_3d('arrow-right', 16) ?>
      </button>
    </div>
  </div>
</section>
<script>
  window.ABRATECH_HERO_ITEMS = <?= json_encode($heroItems, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
</script>
<?php endif; ?>

<!-- Categories with Crisp Transparent Cutouts & Unique Hover Animations -->
<section class="section">
  <div class="container">
    <div class="section__head reveal">
      <div>
        <span class="eyebrow" data-i18n="cat_eyebrow">Categories</span>
        <h2 data-i18n="cat_title">Browse by Category</h2>
      </div>
      <a class="btn btn--ghost btn--sm" data-i18n="cat_seeall" href="<?= page_url('categories.php') ?>">See all categories</a>
    </div>
    <div class="cat-grid cat-grid--banner">
      <?php foreach ($categories as $cat):
        $meta = $categoryBanner[$cat['slug']] ?? ['img' => $cat['image'], 'c1' => '#1e222b', 'c2' => '#0e1015', 'glow' => 'rgba(255,138,30,0.3)', 'desc' => ''];
        $imgSrc = isset($categoryBanner[$cat['slug']]) ? asset('img/hero/' . $meta['img']) : asset('img/products/' . $meta['img']);
      ?>
        <a class="cat-banner cat-banner--<?= h($cat['slug']) ?> reveal" href="<?= category_url($cat['slug']) ?>" style="--c1: <?= h($meta['c1']) ?>; --c2: <?= h($meta['c2']) ?>; --cat-glow: <?= h($meta['glow'] ?? 'rgba(255,138,30,0.3)') ?>;">
          <span class="cat-banner__glow"></span>
          <span class="cat-banner__sheen" aria-hidden="true"></span>
          <div class="cat-banner__text">
            <span class="cat-banner__count"><?= (int)$cat['count'] ?> products</span>
            <h3><?= h($meta['label'] ?? $cat['name']) ?></h3>
            <?php if (!empty($meta['desc'])): ?><span class="cat-banner__desc"><?= h($meta['desc']) ?></span><?php endif; ?>
            <span class="cat-banner__link">Shop now <?= icon_3d('arrow-right', 15) ?></span>
          </div>
          <div class="cat-banner__media">
            <img class="cat-banner__img" src="<?= $imgSrc ?>" alt="<?= h($meta['label'] ?? $cat['name']) ?>" loading="lazy" decoding="async">
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Flash Sale — Sleek Compact 6-Item Showcase -->
<section class="section flash-v2">
  <div class="container">
    <div class="flash-v2__head reveal">
      <div class="flash-v2__title-group">
        <div class="promo-pulse promo-pulse--sm" aria-hidden="true">
          <span class="promo-pulse__ring"></span>
          <span class="promo-pulse__ring promo-pulse__ring--2"></span>
          <span class="promo-pulse__core">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none">
              <path d="M12 3v3M12 18v3M5.6 5.6l2.1 2.1M16.3 16.3l2.1 2.1M3 12h3M18 12h3M5.6 18.4l2.1-2.1M16.3 7.7l2.1-2.1" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
              <circle cx="12" cy="12" r="3.4" fill="currentColor"/>
            </svg>
          </span>
        </div>
        <div>
          <span class="promo-live-pill" data-i18n="flash_live">LIVE OFFER</span>
          <h2 class="flash-v2__heading" data-i18n="flash_title">Flash Sale</h2>
        </div>
      </div>

      <div class="flash-v2__right">
        <div class="flash-timer" data-countdown aria-label="Time remaining">
          <span class="flash-timer__seg"><b data-h>00</b><i>h</i></span>
          <span class="flash-timer__sep">:</span>
          <span class="flash-timer__seg"><b data-m>00</b><i>m</i></span>
          <span class="flash-timer__sep">:</span>
          <span class="flash-timer__seg"><b data-s>00</b><i>s</i></span>
        </div>
        <a class="flash-v2__all" href="<?= page_url('deals.php') ?>">
          <span data-i18n="deals_seeall">See all deals</span>
          <?= icon_3d('arrow-right', 15) ?>
        </a>
      </div>
    </div>

    <div class="deal-grid">
      <?php foreach ($flash as $p): include __DIR__ . '/includes/partials/deal-card.php'; endforeach; ?>
    </div>
  </div>
</section>

<!-- Editorial About Card -->
<section class="section about-section" id="about">
  <div class="container">
    <div class="about-card reveal">
      <div class="about-card__watermark" aria-hidden="true">
        <svg viewBox="0 0 120 120" fill="none">
          <rect x="28" y="28" width="64" height="64" rx="14" stroke="currentColor" stroke-width="7"/>
          <rect x="46" y="46" width="28" height="28" rx="6" fill="currentColor"/>
          <path d="M44 10v18M60 10v18M76 10v18M44 92v18M60 92v18M76 92v18M10 44h18M10 60h18M10 76h18M92 44h18M92 60h18M92 76h18" stroke="currentColor" stroke-width="7" stroke-linecap="round"/>
        </svg>
      </div>

      <div class="about-card__body">
        <span class="eyebrow" data-i18n="about_eyebrow">About ABRA TECH</span>
        <h2 data-i18n="about_title">Curated Technology. Zero Compromise.</h2>
        <p class="about-card__lead" data-i18n="about_lead">We handpick authentic laptops, gaming setups, OLED displays, smart watches, and pro peripherals — delivering clean design, honest pricing, and direct human guidance from Agadir to every city in Morocco.</p>
        <div class="about-card__meta">
          <span class="about-card__chip-dot"></span>
          <b data-i18n="about_signature">ABRA TECH Studio</b>
          <span class="about-card__sep">&middot;</span>
          <a href="<?= page_url('about.php') ?>" class="about-card__more"><span data-i18n="about_learn_more">Read our story</span> <?= icon_3d('arrow-right', 14) ?></a>
        </div>
      </div>

      <div class="about-card__stats">
        <div class="about-stat"><b>80+</b><span data-i18n="about_stat_products">Curated Products</span></div>
        <div class="about-stat"><b>1,200+</b><span data-i18n="about_stat_clients">Satisfied Clients</span></div>
        <div class="about-stat"><b>4.8/5</b><span data-i18n="about_stat_rating">Customer Rating</span></div>
      </div>
    </div>
  </div>
</section>

<!-- Customer Reviews -->
<section class="section">
  <div class="container">
    <div class="section__head reveal">
      <div><span class="eyebrow" data-i18n="reviews_eyebrow">Customer reviews</span><h2 data-i18n="reviews_title">What our customers say</h2></div>
      <a class="btn btn--ghost btn--sm" data-i18n="reviews_seeall" href="<?= page_url('reviews.php') ?>">See all reviews</a>
    </div>
    <div class="review-grid">
      <div class="review-card reveal">
        <span class="review-card__quote">&#8221;</span>
        <div class="review-card__stars"><?= stars_3d(5, 16) ?></div>
        <p>&laquo; Ordered a laptop and got it in 3 days, packaging was perfect and the product was genuine. Thanks ABRA TECH! &raquo;</p>
        <div class="review-card__who"><div class="avatar">Y</div><div><b>Youssef B.</b><span>Agadir &middot; <span data-i18n="verified_customer">Verified customer</span></span></div></div>
      </div>
      <div class="review-card reveal">
        <span class="review-card__quote">&#8221;</span>
        <div class="review-card__stars"><?= stars_3d(5, 16) ?></div>
        <p>&laquo; The monitor I bought was a great price and great quality. Customer support answered me fast on WhatsApp. &raquo;</p>
        <div class="review-card__who"><div class="avatar">S</div><div><b>Salma K.</b><span>Casablanca &middot; <span data-i18n="verified_customer">Verified customer</span></span></div></div>
      </div>
      <div class="review-card reveal">
        <span class="review-card__quote">&#8221;</span>
        <div class="review-card__stars"><?= stars_3d(4, 16) ?></div>
        <p>&laquo; My PS5 arrived on time, everything was perfect and 100% genuine. &raquo;</p>
        <div class="review-card__who"><div class="avatar">A</div><div><b>Anas T.</b><span>Rabat &middot; <span data-i18n="verified_customer">Verified customer</span></span></div></div>
      </div>
    </div>
  </div>
</section>

<!-- Newsletter CTA + Prominent Social Hub (Home Page Only) -->
<section class="section">
  <div class="container">
    <div class="newsletter-cta reveal">
      <span class="eyebrow eyebrow--center" data-i18n="nav_newsletter">Newsletter</span>
      <h2 data-i18n="newsletter_title">Be the first to know about our offers</h2>
      <p class="muted" data-i18n="newsletter_lead">Subscribe to get new arrivals and exclusive promos.</p>
      <form action="<?= page_url('newsletter.php') ?>" method="post">
        <?= csrf_field() ?>
        <?= honeypot_field() ?>
        <input type="email" name="email" maxlength="180" data-i18n-placeholder="newsletter_placeholder" placeholder="Your email" required>
        <button type="submit" class="btn btn--primary" data-i18n="newsletter_cta">Subscribe</button>
      </form>

      <div class="home-socials">
        <span class="home-socials__label" data-i18n="connect_label">Connect with ABRATECH</span>
        <div class="home-socials__row" aria-label="Social links">
          <a class="social-card social-card--ig" href="https://instagram.com" target="_blank" rel="noopener" aria-label="Instagram">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5" stroke="currentColor" stroke-width="1.9"/><circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.9"/><circle cx="17.2" cy="6.8" r="1.2" fill="currentColor"/></svg>
            <span>Instagram</span>
          </a>
          <a class="social-card social-card--gh" href="https://github.com/Brahim-El-katib" target="_blank" rel="noopener" aria-label="GitHub">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 2.2A9.8 9.8 0 0 0 8.9 21.3c.5.1.7-.2.7-.5v-1.8c-2.7.6-3.3-1.2-3.3-1.2-.4-1.1-1.1-1.4-1.1-1.4-.9-.6.1-.6.1-.6 1 .1 1.5 1 1.5 1 .9 1.5 2.3 1.1 2.9.8.1-.6.3-1.1.6-1.3-2.2-.3-4.5-1.1-4.5-4.9 0-1.1.4-2 1-2.7-.1-.3-.4-1.3.1-2.6 0 0 .8-.3 2.7 1a9.4 9.4 0 0 1 5 0c1.9-1.3 2.7-1 2.7-1 .5 1.3.2 2.3.1 2.6.6.7 1 1.6 1 2.7 0 3.8-2.3 4.6-4.5 4.9.4.3.7.9.7 1.9v2.7c0 .3.2.6.7.5A9.8 9.8 0 0 0 12 2.2Z" fill="currentColor"/></svg>
            <span>GitHub</span>
          </a>
          <a class="social-card social-card--mail" href="mailto:<?= h(CONTACT_EMAIL) ?>" aria-label="Email">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2.5" stroke="currentColor" stroke-width="1.9"/><path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span>Email</span>
          </a>
          <a class="social-card social-card--in" href="https://www.linkedin.com" target="_blank" rel="noopener" aria-label="LinkedIn">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="3.5" stroke="currentColor" stroke-width="1.9"/><path d="M8 10.5V16.5M8 7.6v.01M12 16.5v-3.4a2.2 2.2 0 0 1 4.4 0v3.4M12 10.5v6" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span>LinkedIn</span>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
