<?php
define('BASE', '');
require_once __DIR__ . '/includes/db.php';
$activePage = 'home';
$pageTitle = null;

$featured = $productManager->featured(8);
$flash = $productManager->flashSale(4);
$categories = $productManager->categories();
$categoryBanner = category_display_data();
$totalProducts = count($productManager->all());

// Curated 5-item Interactive Hero Showcase mapped to real catalog products
$heroSpecs = [
    [
        'slug'     => 'apple-apple-macbook-pro-14-m4-pro-mx2e3',
        'short'    => 'MacBook Pro',
        'label'    => 'Flagship Laptop',
        'title'    => 'MacBook Pro 14',
        'subtitle' => 'M4 Pro Power.',
        'desc'     => 'Liquid Retina XDR display, pro-grade Apple silicon, and all-day battery — brand new with 1-year official ABRA TECH warranty.',
        'image'    => asset('img/hero/hero-laptop.png'),
        'accent'   => 'rgba(255, 138, 30, 0.30)',
    ],
    [
        'slug'     => 'sony-playstation-5-slim-digital-edition-cfi-2016b',
        'short'    => 'PS5 Slim',
        'label'    => 'Next-Gen Gaming',
        'title'    => 'PlayStation 5',
        'subtitle' => 'Slim Digital.',
        'desc'     => 'Ultra-fast SSD loading, 4K HDR gaming, DualSense haptic immersion, and fast delivery across Morocco.',
        'image'    => asset('img/hero/hero-console.png'),
        'accent'   => 'rgba(255, 148, 42, 0.34)',
    ],
    [
        'slug'     => 'aoc-aoc-gaming-24g2spae-24g2spae-bk',
        'short'    => 'Monitor',
        'label'    => '165Hz Esports',
        'title'    => 'AOC Gaming',
        'subtitle' => '24G2SPAE IPS.',
        'desc'     => 'Fluid 165Hz refresh rate, vivid IPS panel, and razor-sharp response for competitive gaming and creative setups.',
        'image'    => asset('img/hero/hero-monitor.png'),
        'accent'   => 'rgba(255, 92, 58, 0.28)',
    ],
    [
        'slug'     => 'samsung-samsung-galaxy-watch-ultra-sm-l705',
        'short'    => 'Watch Ultra',
        'label'    => 'Wearable Tech',
        'title'    => 'Galaxy Watch',
        'subtitle' => 'Ultra Titanium.',
        'desc'     => 'Built for performance and daily precision with dual-frequency GPS, multi-day battery, and crisp AMOLED clarity.',
        'image'    => asset('img/hero/hero-watch.png'),
        'accent'   => 'rgba(255, 176, 82, 0.28)',
    ],
    [
        'slug'     => 'samsung-samsung-crystal-uhd-50-du8000-ua50du8000uxmv',
        'short'    => 'Smart TV',
        'label'    => 'Cinema 4K UHD',
        'title'    => 'Samsung 50"',
        'subtitle' => 'Crystal UHD.',
        'desc'     => 'Vivid 4K resolution, AirSlim bezel-less design, and smart entertainment apps ready for your living room.',
        'image'    => asset('img/hero/hero-tv.png'),
        'accent'   => 'rgba(64, 156, 255, 0.26)',
    ],
];

$heroItems = [];
foreach ($heroSpecs as $spec) {
    $prod = $productManager->findBySlug($spec['slug']);
    if (!$prod) continue;
    $disc = discount_percent($prod);
    $heroItems[] = [
        'id'       => (int)$prod['id'],
        'short'    => $spec['short'],
        'label'    => $spec['label'],
        'title'    => $spec['title'],
        'subtitle' => $spec['subtitle'],
        'desc'     => $spec['desc'],
        'price'    => money($prod['sale_price']),
        'oldPrice' => $disc > 0 ? money($prod['price']) : '',
        'discount' => $disc,
        'image'    => $spec['image'],
        'accent'   => $spec['accent'],
        'url'      => product_url($prod),
    ];
}
$firstHero = $heroItems[0] ?? null;

require __DIR__ . '/includes/header.php';
?>

<?php if ($firstHero): ?>
<section class="hero-showcase" id="heroShowcase" style="--hero-accent: <?= h($firstHero['accent']) ?>;">
  <div class="hero-showcase__ambient" aria-hidden="true">
    <div class="hero-showcase__grid-bg"></div>
    <div class="hero-showcase__orb"></div>
  </div>

  <div class="container hero-showcase__layout">
    <!-- Left Column: Product Headline, Description, Price & CTAs -->
    <div class="hero-info">
      <div class="hero-info__pill hero-info__fade">
        <?= icon_3d('spark', 15) ?>
        <span id="heroEyebrow"><?= h($firstHero['label']) ?></span>
      </div>

      <h1 class="hero-info__title hero-info__fade">
        <span id="heroTitleMain"><?= h($firstHero['title']) ?></span>
        <span class="accent" id="heroTitleAccent"><?= h($firstHero['subtitle']) ?></span>
      </h1>

      <p class="hero-info__desc hero-info__fade" id="heroDesc"><?= h($firstHero['desc']) ?></p>

      <div class="hero-info__price-row hero-info__fade">
        <span class="hero-info__price" id="heroPrice"><?= h($firstHero['price']) ?></span>
        <span class="hero-info__old" id="heroOldPrice" style="<?= $firstHero['oldPrice'] ? '' : 'display:none;' ?>"><?= h($firstHero['oldPrice']) ?></span>
        <span class="hero-info__discount" id="heroDiscount" style="<?= $firstHero['discount'] > 0 ? '' : 'display:none;' ?>">-<?= (int)$firstHero['discount'] ?>%</span>
      </div>

      <div class="hero-info__cta">
        <form action="<?= page_url('panier.php') ?>" method="post">
          <input type="hidden" name="action" value="add">
          <input type="hidden" name="product_id" id="heroCartProductId" value="<?= (int)$firstHero['id'] ?>">
          <input type="hidden" name="redirect" value="<?= h(page_url('panier.php')) ?>">
          <button type="submit" class="btn btn--primary btn--lg">
            <?= icon_3d('cart', 18) ?>
            <span data-i18n="hero_cta_shop">Add to cart</span>
          </button>
        </form>
        <a class="btn btn--ghost btn--lg" id="heroViewBtn" href="<?= h($firstHero['url']) ?>" data-i18n="hero_cta_view">View details</a>
      </div>

      <div class="hero-info__stats">
        <div class="hero__stat"><b><?= $totalProducts ?>+</b><span data-i18n="hero_stat_products">Products</span></div>
        <div class="hero__stat"><b>4.8/5</b><span data-i18n="hero_stat_rating">Average rating</span></div>
        <div class="hero__stat"><b>24/48h</b><span data-i18n="hero_stat_delivery">Delivery</span></div>
      </div>
    </div>

    <!-- Center Stage: Floating Product on Glowing Circular Pedestal Ring + Glass Spec Cards -->
    <div class="hero-stage">
      <div class="hero-spec-card hero-spec-card--tl">
        <?= icon_3d('shield', 28) ?>
        <div><b data-i18n="hero_spec_warranty">1 Year Warranty</b><span data-i18n="hero_spec_warranty_sub">Official ABRA TECH</span></div>
      </div>

      <div class="hero-spec-card hero-spec-card--tr">
        <?= icon_3d('bolt', 26) ?>
        <div><b data-i18n="hero_spec_flash">Flash Offers</b><span data-i18n="hero_spec_flash_sub">Up to 25% off</span></div>
      </div>

      <div class="hero-spec-card hero-spec-card--bl">
        <?= icon_3d('truck', 28) ?>
        <div><b data-i18n="hero_spec_delivery">24/48h Delivery</b><span data-i18n="hero_spec_delivery_sub">All over Morocco</span></div>
      </div>

      <div class="hero-spec-card hero-spec-card--br">
        <?= icon_3d('award', 28) ?>
        <div><b data-i18n="hero_spec_rating">4.8 / 5 Rating</b><span data-i18n="hero_spec_rating_sub">1,200+ happy clients</span></div>
      </div>

      <div class="hero-pedestal" aria-hidden="true">
        <div class="hero-pedestal__ring hero-pedestal__ring--outer"></div>
        <div class="hero-pedestal__ring"></div>
        <div class="hero-pedestal__disc"></div>
        <div class="hero-pedestal__shadow"></div>
      </div>

      <div class="hero-stage__product-wrap">
        <img id="heroStageImg" class="hero-stage__img" src="<?= h($firstHero['image']) ?>" alt="<?= h($firstHero['title'] . ' ' . $firstHero['subtitle']) ?>" fetchpriority="high">
      </div>

      <div class="hero-nav" aria-label="Featured product controls">
        <button type="button" class="hero-arrow" id="heroPrev" aria-label="Previous featured product"><?= icon_3d('arrow-left', 18) ?></button>
        <span class="hero-counter" id="heroCounter">01 / <?= str_pad((string)count($heroItems), 2, '0', STR_PAD_LEFT) ?></span>
        <button type="button" class="hero-arrow" id="heroNext" aria-label="Next featured product"><?= icon_3d('arrow-right', 18) ?></button>
      </div>
    </div>

    <!-- Right Thumbnail Strip -->
    <div class="hero-thumbs" role="group" aria-label="Select featured product">
      <?php foreach ($heroItems as $i => $item): ?>
        <button type="button" class="hero-thumb <?= $i === 0 ? 'is-active' : '' ?>" aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>" aria-label="<?= h($item['title']) ?>">
          <img src="<?= h($item['image']) ?>" alt="<?= h($item['short']) ?>">
          <span class="hero-thumb__label"><?= h($item['short']) ?></span>
        </button>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<script>
  window.ABRATECH_HERO_ITEMS = <?= json_encode($heroItems, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
</script>
<?php endif; ?>

<!-- Trust Bar with Custom 3D Tactile Icons -->
<section class="trustbar">
  <div class="container trustbar__grid">
    <div class="trust-item reveal">
      <div class="ic"><?= icon_3d('truck', 30) ?></div>
      <div><b data-i18n="trust_delivery_title">Fast delivery</b><span data-i18n="trust_delivery_sub">All over Morocco</span></div>
    </div>
    <div class="trust-item reveal">
      <div class="ic"><?= icon_3d('shield', 30) ?></div>
      <div><b data-i18n="trust_warranty_title">Official warranty</b><span data-i18n="trust_warranty_sub">On every product</span></div>
    </div>
    <div class="trust-item reveal">
      <div class="ic"><?= icon_3d('card', 30) ?></div>
      <div><b data-i18n="trust_pay_title">Flexible payment</b><span data-i18n="trust_pay_sub">Cash on delivery, transfer, WhatsApp</span></div>
    </div>
    <div class="trust-item reveal">
      <div class="ic"><?= icon_3d('whatsapp', 30) ?></div>
      <div><b data-i18n="trust_support_title">WhatsApp support</b><span data-i18n="trust_support_sub">Fast replies, every day</span></div>
    </div>
  </div>
</section>

<!-- Categories -->
<section class="section">
  <div class="container">
    <div class="section__head reveal">
      <div>
        <span class="eyebrow"><?= icon_3d('grid', 15) ?> <span data-i18n="cat_eyebrow">Categories</span></span>
        <h2 data-i18n="cat_title">Browse by Category</h2>
      </div>
      <a class="btn btn--ghost btn--sm" data-i18n="cat_seeall" href="<?= page_url('categories.php') ?>">See all categories</a>
    </div>
    <div class="cat-grid cat-grid--banner">
      <?php foreach ($categories as $cat):
        $meta = $categoryBanner[$cat['slug']] ?? ['img' => $cat['image'], 'c1' => '#ff8a1e', 'c2' => '#c95f00', 'desc' => ''];
        $imgSrc = isset($categoryBanner[$cat['slug']]) ? asset('img/categories/' . $meta['img']) : asset('img/products/' . $meta['img']);
      ?>
        <a class="cat-banner reveal" href="<?= category_url($cat['slug']) ?>" style="--c1: <?= h($meta['c1']) ?>; --c2: <?= h($meta['c2']) ?>;">
          <span class="cat-banner__glow"></span>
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

<!-- Flash Sale -->
<section class="section section--tight">
  <div class="container">
    <div class="flash">
      <div class="flash__head reveal">
        <div class="flash__title">
          <div class="bolt"><?= icon_3d('bolt', 28) ?></div>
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

<!-- Most Popular -->
<section class="section">
  <div class="container">
    <div class="section__head reveal">
      <div><span class="eyebrow" data-i18n="featured_eyebrow">Selection</span><h2 data-i18n="featured_title">Most popular</h2></div>
      <a class="btn btn--ghost btn--sm" data-i18n="see_all" href="<?= page_url('categorie.php') ?>">See all</a>
    </div>
    <div class="prod-grid">
      <?php foreach ($featured as $p): include __DIR__ . '/includes/partials/product-card.php'; endforeach; ?>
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

<!-- Newsletter CTA -->
<section class="section">
  <div class="container">
    <div class="newsletter-cta reveal">
      <span class="eyebrow eyebrow--center" data-i18n="nav_newsletter">Newsletter</span>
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
