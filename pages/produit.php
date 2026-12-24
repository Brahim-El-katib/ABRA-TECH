<?php
define('BASE', '../');
require_once __DIR__ . '/../includes/db.php';
$activePage = 'products';

$slug = trim($_GET['slug'] ?? '');
$product = $slug ? $productManager->findBySlug($slug) : null;

if (!$product) {
  http_response_code(404);
    $pageTitle = 'Not found';
    require __DIR__ . '/../includes/header.php';
    require __DIR__ . '/../includes/404.php';
    require __DIR__ . '/../includes/footer.php';
    exit;
}

$pageTitle = $product['name'];
$pageDescription = $product['name'] . ' by ' . $product['brand'] . ' — ' . money($product['sale_price']) . ' at ABRA TECH Morocco. 100% authentic with 1-year warranty and fast delivery.';
$pageOgImage = (defined('SITE_URL') ? SITE_URL : 'https://abratech.rf.gd') . '/assets/img/products/' . rawurlencode($product['image']);
$discount = discount_percent($product);
$related = $productManager->related($product, 4);
$waMessage = product_whatsapp_message($product);
$waLink = whatsapp_link($waMessage);

$specLabels = [
    'cpu' => 'Processor', 'gpu' => 'Graphics card', 'ram' => 'RAM', 'storage' => 'Storage',
    'display' => 'Display', 'resolution' => 'Resolution', 'refresh' => 'Refresh rate',
    'panel' => 'Panel', 'brightness' => 'Brightness', 'battery' => 'Battery', 'os' => 'Operating system',
    'connect' => 'Connectivity', 'ports' => 'Ports', 'audio' => 'Audio', 'camera' => 'Camera',
    'weight' => 'Weight', 'dimensions' => 'Dimensions', 'colors' => 'Available colors',
    'size' => 'Size', 'panel_type' => 'Panel type', 'hdr' => 'HDR', 'ports_tv' => 'Ports',
    'smart' => 'Smart TV OS', 'sound' => 'Sound', 'chipset' => 'Chipset', 'strap' => 'Strap',
    'water' => 'Water resistance', 'sensors' => 'Sensors', 'compat' => 'Compatibility',
    'storage_console' => 'Storage', 'controllers' => 'Controllers included', 'resolution_out' => 'Output resolution',
    'switch' => 'Type', 'dpi' => 'DPI', 'connectivity' => 'Connectivity', 'driver' => 'Speakers',
    'mic' => 'Microphone', 'noise' => 'Noise reduction', 'subtype' => 'Type', 'core' => 'Frame',
    'material' => 'Material', 'recline' => 'Recline', 'lumbar' => 'Lumbar support',
    'adjustability' => 'Adjustments',
];

require __DIR__ . '/../includes/header.php';
?>
<section class="page-head">
  <div class="container">
    <div class="breadcrumb">
      <a href="<?= home_url() ?>">Home</a> /
      <a href="<?= category_url($product['category_slug']) ?>"><?= h($product['category']) ?></a> /
      <?= h($product['name']) ?>
    </div>
  </div>
</section>

<section class="section" style="padding-top:0;">
  <div class="container">
    <div class="product-detail">
      <div class="product-detail__media reveal is-visible">
        <?php if ($discount > 0): ?><span class="discount-tag">-<?= $discount ?>%</span><?php endif; ?>
        <img id="mainProductImage" src="<?= asset('img/products/' . $product['image']) ?>?v=14" alt="<?= h($product['name']) ?>">
      </div>

      <div class="product-detail__info reveal is-visible">
        <div class="product-detail__meta">
          <span class="muted"><?= h($product['brand']) ?></span>
          <?php if (!empty($product['badge'])): ?><span class="badge-inline"><?= h($product['badge']) ?></span><?php endif; ?>
          <span class="review-card__stars" style="margin:0;"><?= stars_3d(4.6, 16) ?></span>
          <span class="muted" style="font-size:12.5px;">(<?= 24 + ((int)$product['id'] * 3) % 60 ?> reviews)</span>
          <?php if ($product['stock'] > 3): ?><span class="stock-badge stock-badge--ok" data-i18n="in_stock">In stock</span>
          <?php elseif ($product['stock'] > 0): ?><span class="stock-badge stock-badge--low">Only <?= (int)$product['stock'] ?> left</span>
          <?php else: ?><span class="stock-badge stock-badge--out" data-i18n="out_of_stock">Out of stock</span><?php endif; ?>
        </div>
        <h1 class="product-detail__title"><?= h($product['name']) ?></h1>
        <p class="muted"><?= h($product['model'] ?? '') ?><?php if (!empty($product['target'])): ?> &middot; Ideal for: <?= h($product['target']) ?><?php endif; ?></p>

        <div class="product-detail__price">
          <span class="price-now"><?= money($product['sale_price']) ?></span>
          <?php if ($discount > 0): ?><span class="price-old"><?= money($product['price']) ?></span><span class="discount-tag" style="position:static;">-<?= $discount ?>%</span><?php endif; ?>
        </div>

        <?php if (!empty($product['use'])): ?><p class="muted">Use case: <?= h($product['use']) ?></p><?php endif; ?>

        <form method="post" action="<?= page_url('panier.php') ?>" class="product-detail__addform">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="add">
          <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
          <input type="hidden" name="redirect" value="<?= h(product_url($product)) ?>">
          <div class="qty-box" data-qty>
            <button type="button" data-dir="down" aria-label="Decrease">&minus;</button>
            <input type="number" name="qty" value="1" min="1" max="<?= max(1, (int)$product['stock']) ?>" inputmode="numeric">
            <button type="button" data-dir="up" aria-label="Increase">+</button>
          </div>
          <button type="submit" class="btn btn--primary" <?= $product['stock'] <= 0 ? 'disabled' : '' ?>><?= icon_3d('cart', 18) ?> <span data-i18n="add_to_cart">Add to cart</span></button>
        </form>
        <a class="btn btn--whatsapp btn--block" style="margin-top:12px;" target="_blank" rel="noopener" href="<?= $waLink ?>"><?= icon_3d('whatsapp', 20) ?> <span data-i18n="order_whatsapp">Order directly via WhatsApp</span></a>

        <div class="hero-info__stats" style="margin-top:var(--space-6);">
          <div class="hero__stat"><b>1 year</b><span>Warranty</span></div>
          <div class="hero__stat"><b>24/48h</b><span>Delivery</span></div>
          <div class="hero__stat"><b>100%</b><span>Authentic product</span></div>
        </div>

        <div class="tabs">
          <button class="is-active" data-tab="desc">Description</button>
          <button data-tab="specs">Specifications</button>
          <button data-tab="avis">Reviews</button>
        </div>
        <div data-tab-panel="desc" style="display:block;">
          <p><?= h($product['name']) ?> from ABRA TECH: an authentic product, with 1-year warranty and delivery all over Morocco. <?php if (!empty($product['use'])): ?>Great for: <?= h($product['use']) ?>.<?php endif; ?></p>
        </div>
        <div data-tab-panel="specs" style="display:none;">
          <table class="spec-table">
            <?php foreach (($product['spec'] ?? []) as $key => $val): ?>
              <tr><th><?= h($specLabels[$key] ?? ucfirst($key)) ?></th><td><?= h((string)$val) ?></td></tr>
            <?php endforeach; ?>
          </table>
        </div>
        <div data-tab-panel="avis" style="display:none;">
          <div class="review-card" style="margin-bottom:12px;">
            <span class="review-card__quote">&#8221;</span>
            <div class="review-card__stars"><?= stars_3d(5, 16) ?></div>
            <p>&laquo; Excellent product, arrived on time and exactly as described. &raquo;</p>
            <div class="review-card__who"><div class="avatar">M</div><div><b>Mehdi O.</b><span>Marrakech &middot; <span data-i18n="verified_customer">Verified customer</span></span></div></div>
          </div>
          <a class="btn btn--ghost btn--sm" href="<?= page_url('reviews.php') ?>">See all reviews</a>
        </div>
      </div>
    </div>

    <?php if ($related): ?>
    <div class="section__head" style="margin-top:var(--space-8);">
      <div><span class="eyebrow">You may also like</span><h2>Similar products</h2></div>
    </div>
    <div class="prod-grid">
      <?php foreach ($related as $p): include __DIR__ . '/../includes/partials/product-card.php'; endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
