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

// 9 Flagship Showcase Items (real catalog products + lightweight WebP studio cutouts)
$heroSpecs = [
    [
        'slug'      => 'sony-playstation-5-slim-digital-edition-cfi-2016b',
        'short'     => 'PS5 Slim',
        'label'     => 'PS5 Slim Digital',
        'watermark' => 'GAMING',
        'title'     => 'PLAYSTATION 5',
        'subtitle'  => 'SLIM DIGITAL',
        'desc'      => 'Ultra-fast 1TB SSD loading, 4K HDR 120Hz gaming, and DualSense haptic immersion — brand new with official warranty.',
        'image'     => asset('img/hero/showcase-ps5.webp'),
        'isStudio'  => true,
        'accent'    => 'rgba(255, 138, 30, 0.34)',
        'spec1'     => ['val' => '1 TB SSD',  'lbl' => 'Ultra-Fast Load'],
        'spec2'     => ['val' => '4K 120Hz',  'lbl' => 'HDR Output'],
    ],
    [
        'slug'      => 'apple-apple-macbook-pro-14-m4-pro-mx2e3',
        'short'     => 'MacBook',
        'label'     => 'Apple Silicon Pro',
        'watermark' => 'STUDIO',
        'title'     => 'MACBOOK PRO 14',
        'subtitle'  => 'M4 PRO POWER',
        'desc'      => 'Liquid Retina XDR display, 24 GB unified memory, and up to 22 hours battery life built for serious creators and devs.',
        'image'     => asset('img/hero/showcase-laptop.webp'),
        'isStudio'  => false,
        'accent'    => 'rgba(255, 145, 48, 0.30)',
        'spec1'     => ['val' => 'M4 Pro',    'lbl' => '12-Core CPU'],
        'spec2'     => ['val' => '120Hz XDR', 'lbl' => '1600 Nits Peak'],
    ],
    [
        'slug'      => 'asus-asus-rog-g16chr-g16chr-71470f',
        'short'     => 'Gaming PC',
        'label'     => 'RTX Desktop Tower',
        'watermark' => 'POWER',
        'title'     => 'ASUS ROG',
        'subtitle'  => 'G16CHR RTX',
        'desc'      => 'Intel Core i7-14700F paired with RTX 4060 graphics and 16 GB DDR5 memory — pure desktop FPS dominance.',
        'image'     => asset('img/hero/showcase-pc.webp'),
        'isStudio'  => false,
        'accent'    => 'rgba(255, 112, 36, 0.32)',
        'spec1'     => ['val' => 'i7-14700F', 'lbl' => '20-Core CPU'],
        'spec2'     => ['val' => 'RTX 4060',  'lbl' => '8 GB GDDR6'],
    ],
    [
        'slug'      => 'lg-lg-oled-evo-c4-55-oled55c46la',
        'short'     => 'OLED TV',
        'label'     => '55" OLED evo 4K',
        'watermark' => 'CINEMA',
        'title'     => 'LG OLED EVO',
        'subtitle'  => 'C4 55 INCH',
        'desc'      => 'Infinite OLED contrast, 120Hz VRR clarity, Dolby Atmos spatial audio, and 4x HDMI 2.1 ready for next-gen consoles.',
        'image'     => asset('img/hero/showcase-tv.webp'),
        'isStudio'  => false,
        'accent'    => 'rgba(82, 152, 255, 0.28)',
        'spec1'     => ['val' => 'OLED 4K',   'lbl' => 'Self-Lit Pixels'],
        'spec2'     => ['val' => '120Hz VRR', 'lbl' => '4x HDMI 2.1'],
    ],
    [
        'slug'      => 'samsung-samsung-odyssey-g5-32-ls32cg552euxen',
        'short'     => 'Monitor',
        'label'     => '32" Curved 1000R',
        'watermark' => 'ESPORTS',
        'title'     => 'ODYSSEY G5',
        'subtitle'  => '32" CURVED',
        'desc'      => 'Immersive 1000R curvature, razor-sharp 2560x1440 QHD resolution, and silky 165Hz refresh rate for competitive play.',
        'image'     => asset('img/hero/showcase-monitor.webp'),
        'isStudio'  => false,
        'accent'    => 'rgba(255, 160, 44, 0.30)',
        'spec1'     => ['val' => '165 Hz',    'lbl' => 'Fluid Refresh'],
        'spec2'     => ['val' => 'QHD 1000R', 'lbl' => 'Curved Panel'],
    ],
    [
        'slug'      => 'apple-apple-watch-ultra-2-mx4p3',
        'short'     => 'Watch',
        'label'     => 'Titanium Wearable',
        'watermark' => 'ULTRA',
        'title'     => 'APPLE WATCH',
        'subtitle'  => 'ULTRA 2',
        'desc'      => 'Rugged 49mm titanium case, 3000-nit LTPO2 OLED display, dual-frequency GPS, and up to 72 hours battery life.',
        'image'     => asset('img/hero/showcase-watch.webp'),
        'isStudio'  => false,
        'accent'    => 'rgba(255, 132, 24, 0.32)',
        'spec1'     => ['val' => '3000 nits', 'lbl' => 'LTPO2 OLED'],
        'spec2'     => ['val' => 'Up to 72h', 'lbl' => 'Low Power Mode'],
    ],
    [
        'slug'      => 'hyperx-hyperx-cloud-iii-wired-727a8aa',
        'short'     => 'Headset',
        'label'     => 'Spatial Audio',
        'watermark' => 'AUDIO',
        'title'     => 'HYPERX',
        'subtitle'  => 'CLOUD III',
        'desc'      => '53mm angled drivers tuned for DTS Headphone:X spatial accuracy, plush memory foam, and crystal-clear boom mic.',
        'image'     => asset('img/hero/showcase-headset.webp'),
        'isStudio'  => false,
        'accent'    => 'rgba(255, 118, 40, 0.30)',
        'spec1'     => ['val' => '53 mm',     'lbl' => 'Angled Drivers'],
        'spec2'     => ['val' => 'DTS X',     'lbl' => 'Spatial Audio'],
    ],
    [
        'slug'      => 'razer-razer-iskur-v2-rz38-04900100',
        'short'     => 'Chair',
        'label'     => 'Ergonomic Throne',
        'watermark' => 'COMFORT',
        'title'     => 'RAZER ISKUR',
        'subtitle'  => 'V2 GAMING',
        'desc'      => 'Adaptive integrated lumbar support, breathable premium leatherette, 4D armrests, and 152-degree smooth recline.',
        'image'     => asset('img/hero/showcase-chair.webp'),
        'isStudio'  => false,
        'accent'    => 'rgba(255, 148, 36, 0.28)',
        'spec1'     => ['val' => '152 deg',   'lbl' => 'Deep Recline'],
        'spec2'     => ['val' => '4D Lumbar', 'lbl' => 'Adaptive Fit'],
    ],
    [
        'slug'      => 'hyperx-hyperx-alloy-origins-core-4p5p3aa',
        'short'     => 'Keyboard',
        'label'     => 'Mechanical TKL',
        'watermark' => 'TACTILE',
        'title'     => 'ALLOY ORIGINS',
        'subtitle'  => 'CORE RGB',
        'desc'      => 'Full aircraft-grade aluminum body, compact tenkeyless footprint, responsive Red mechanical switches, and warm RGB.',
        'image'     => asset('img/hero/showcase-keyboard.webp'),
        'isStudio'  => false,
        'accent'    => 'rgba(255, 168, 48, 0.32)',
        'spec1'     => ['val' => 'TKL Red',   'lbl' => 'Fast Actuation'],
        'spec2'     => ['val' => 'Full RGB',  'lbl' => 'Aluminum Body'],
    ],
];

$heroItems = [];
foreach ($heroSpecs as $spec) {
    $prod = $productManager->findBySlug($spec['slug']);
    if (!$prod) continue;
    $disc = discount_percent($prod);
    $heroItems[] = [
        'id'        => (int)$prod['id'],
        'short'     => $spec['short'],
        'label'     => $spec['label'],
        'watermark' => $spec['watermark'],
        'title'     => $spec['title'],
        'subtitle'  => $spec['subtitle'],
        'desc'      => $spec['desc'],
        'price'     => money($prod['sale_price']),
        'oldPrice'  => $disc > 0 ? money($prod['price']) : '',
        'discount'  => $disc,
        'image'     => $spec['image'],
        'isStudio'  => $spec['isStudio'],
        'accent'    => $spec['accent'],
        'spec1'     => $spec['spec1'],
        'spec2'     => $spec['spec2'],
        'url'       => product_url($prod),
    ];
}
$firstHero = $heroItems[0] ?? null;
$nextHero1 = $heroItems[1] ?? null;
$nextHero2 = $heroItems[2] ?? null;
$heroCount = count($heroItems);

require __DIR__ . '/includes/header.php';
?>

<?php if ($firstHero): ?>
<!-- Cinematic Spotlight Showcase Hero (007 First Light / Jacket Masters inspired) -->
<section class="hero-cinema" id="heroShowcase" style="--hero-accent: <?= h($firstHero['accent']) ?>;" aria-label="Featured technology showcase">
  <div class="hero-cinema__ambient" aria-hidden="true">
    <div class="hero-cinema__orb"></div>
    <div class="hero-cinema__grid"></div>
    <div class="hero-cinema__watermark" id="heroWatermark"><?= h($firstHero['watermark']) ?></div>
  </div>

  <div class="container hero-cinema__inner">
    <!-- Main 3-Zone Stage: Copy Left | Spotlight Center | Blurred Depth Queue Right -->
    <div class="hero-cinema__grid-layout">

      <!-- Left Column -->
      <div class="hero-cinema__copy">
        <div class="hero-cinema__eyebrow hero-cinema__fade">( <span id="heroEyebrow"><?= h($firstHero['label']) ?></span> )</div>
        <h1 class="hero-cinema__title hero-cinema__fade">
          <span id="heroTitleMain"><?= h($firstHero['title']) ?></span>
          <span class="accent" id="heroTitleAccent"><?= h($firstHero['subtitle']) ?></span>
        </h1>
        <p class="hero-cinema__desc hero-cinema__fade" id="heroDesc"><?= h($firstHero['desc']) ?></p>

        <div class="hero-cinema__action-row">
          <form action="<?= page_url('panier.php') ?>" method="post">
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="product_id" id="heroCartProductId" value="<?= (int)$firstHero['id'] ?>">
            <input type="hidden" name="redirect" value="<?= h(page_url('panier.php')) ?>">
            <button type="submit" class="btn btn--primary btn--lg">
              <?= icon_3d('cart', 18) ?>
              <span data-i18n="hero_cta_shop">Add to cart</span>
            </button>
          </form>

          <div class="hero-cinema__price-block hero-cinema__fade">
            <span class="hero-cinema__price" id="heroPrice"><?= h($firstHero['price']) ?></span>
            <div class="hero-cinema__price-meta">
              <span class="hero-cinema__old" id="heroOldPrice" style="<?= $firstHero['oldPrice'] ? '' : 'display:none;' ?>"><?= h($firstHero['oldPrice']) ?></span>
              <span class="hero-cinema__disc" id="heroDiscount" style="<?= $firstHero['discount'] > 0 ? '' : 'display:none;' ?>">-<?= (int)$firstHero['discount'] ?>%</span>
            </div>
          </div>
        </div>

        <div class="hero-cinema__sub-actions">
          <a class="hero-cinema__link" id="heroViewBtn" href="<?= h($firstHero['url']) ?>">
            <span data-i18n="hero_cta_view">View details</span>
            <?= icon_3d('arrow-right', 15) ?>
          </a>
          <span class="hero-cinema__sep">&middot;</span>
          <span class="hero-cinema__meta-tag"><?= $totalProducts ?>+ products &middot; 1-yr warranty</span>
        </div>
      </div>

      <!-- Center Spotlight Pedestal -->
      <div class="hero-cinema__stage">
        <div class="hero-pedestal-v2" aria-hidden="true">
          <div class="hero-pedestal-v2__outer"></div>
          <div class="hero-pedestal-v2__inner"></div>
          <div class="hero-pedestal-v2__glow"></div>
        </div>

        <div class="hero-cinema__frame">
          <img
            id="heroStageImg"
            class="hero-cinema__img <?= $firstHero['isStudio'] ? 'is-studio' : '' ?>"
            src="<?= h($firstHero['image']) ?>"
            alt="<?= h($firstHero['title'] . ' ' . $firstHero['subtitle']) ?>"
            fetchpriority="high"
            decoding="async"
          >
        </div>
      </div>

      <!-- Right Depth-of-Field Blurred Queue Cards -->
      <div class="hero-queue" aria-label="Upcoming products">
        <?php if ($nextHero1): ?>
        <button type="button" class="hero-queue__card hero-queue__card--1" id="heroQueue1" data-queue-offset="1" aria-label="View <?= h($nextHero1['title']) ?>">
          <span class="hero-queue__idx" id="heroQueue1Idx">02</span>
          <img id="heroQueue1Img" class="<?= $nextHero1['isStudio'] ? 'is-studio' : '' ?>" src="<?= h($nextHero1['image']) ?>" alt="<?= h($nextHero1['short']) ?>" decoding="async">
          <span class="hero-queue__label" id="heroQueue1Label"><?= h($nextHero1['short']) ?></span>
        </button>
        <?php endif; ?>

        <?php if ($nextHero2): ?>
        <button type="button" class="hero-queue__card hero-queue__card--2" id="heroQueue2" data-queue-offset="2" aria-label="View <?= h($nextHero2['title']) ?>">
          <span class="hero-queue__idx" id="heroQueue2Idx">03</span>
          <img id="heroQueue2Img" class="<?= $nextHero2['isStudio'] ? 'is-studio' : '' ?>" src="<?= h($nextHero2['image']) ?>" alt="<?= h($nextHero2['short']) ?>" loading="lazy" decoding="async">
          <span class="hero-queue__label" id="heroQueue2Label"><?= h($nextHero2['short']) ?></span>
        </button>
        <?php endif; ?>
      </div>
    </div>

    <!-- Bottom Controls + Real Product Spec Glass Cards -->
    <div class="hero-cinema__footer">
      <!-- Slim category pills for instant jumping (desktop/tablet) -->
      <div class="hero-cinema__counter-wrap">
        <span class="hero-cinema__count" id="heroCounter">01 / <?= str_pad((string)$heroCount, 2, '0', STR_PAD_LEFT) ?></span>
        <span class="hero-cinema__hint" id="heroHintLabel"><?= h($firstHero['short']) ?></span>
      </div>

      <!-- Centered Progress Bar + Pill Arrows -->
      <div class="hero-cinema__controls">
        <div class="hero-cinema__progress" aria-hidden="true">
          <span id="heroProgressBar" style="width: <?= round(100 / max(1, $heroCount), 2) ?>%;"></span>
        </div>
        <div class="hero-cinema__arrows">
          <button type="button" class="hero-pill-btn" id="heroPrev" aria-label="Previous product">
            <?= icon_3d('arrow-left', 18) ?>
          </button>
          <button type="button" class="hero-pill-btn hero-pill-btn--accent" id="heroNext" aria-label="Next product">
            <?= icon_3d('arrow-right', 18) ?>
          </button>
        </div>
      </div>

      <!-- 2 Dynamic Frosted Glass Spec Cards -->
      <div class="hero-cinema__specs hero-cinema__fade">
        <div class="hero-spec-glass">
          <?= icon_3d('bolt', 22) ?>
          <div>
            <b id="heroSpec1Val"><?= h($firstHero['spec1']['val']) ?></b>
            <span id="heroSpec1Lbl"><?= h($firstHero['spec1']['lbl']) ?></span>
          </div>
        </div>
        <div class="hero-spec-glass">
          <?= icon_3d('shield', 22) ?>
          <div>
            <b id="heroSpec2Val"><?= h($firstHero['spec2']['val']) ?></b>
            <span id="heroSpec2Lbl"><?= h($firstHero['spec2']['lbl']) ?></span>
          </div>
        </div>
      </div>
    </div>

    <!-- Subtle Category Dot Bar -->
    <div class="hero-dots" role="tablist" aria-label="Browse all 9 flagship items">
      <?php foreach ($heroItems as $i => $item): ?>
        <button type="button" class="hero-dot <?= $i === 0 ? 'is-active' : '' ?>" role="tab" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>" data-hero-index="<?= $i ?>">
          <span><?= h($item['short']) ?></span>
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
