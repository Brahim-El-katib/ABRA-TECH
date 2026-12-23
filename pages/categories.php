<?php
define('BASE', '../');
require_once __DIR__ . '/../includes/db.php';
$activePage = 'categories';
$pageTitle = 'Categories';

$categoryBanner = category_display_data();
$categories = $productManager->categories();

require __DIR__ . '/../includes/header.php';
?>
<section class="page-head">
  <div class="container">
    <div class="breadcrumb"><a href="<?= home_url() ?>" data-i18n="nav_home">Home</a> / <span data-i18n="nav_categories">Categories</span></div>
    <h1><?= icon_3d('grid', 30) ?> <span data-i18n="cat_page_title">Browse all categories</span></h1>
    <p class="muted" data-i18n="cat_page_lead">From laptops to accessories, find what you need at ABRA TECH.</p>
  </div>
</section>

<section class="section">
  <div class="container cat-grid cat-grid--banner">
    <?php foreach ($categories as $cat):
      $meta = $categoryBanner[$cat['slug']] ?? ['img' => $cat['image'], 'c1' => '#1e222b', 'c2' => '#0e1015', 'glow' => 'rgba(255,138,30,0.3)', 'label' => $cat['name'], 'desc' => ''];
      $imgSrc = isset($categoryBanner[$cat['slug']]) ? asset('img/hero/' . $meta['img']) : asset('img/products/' . $meta['img']);
    ?>
      <a class="cat-banner cat-banner--<?= h($cat['slug']) ?> reveal" href="<?= category_url($cat['slug']) ?>" style="--c1: <?= h($meta['c1']) ?>; --c2: <?= h($meta['c2']) ?>; --cat-glow: <?= h($meta['glow'] ?? 'rgba(255,138,30,0.3)') ?>;">
        <span class="cat-banner__glow"></span>
        <span class="cat-banner__sheen" aria-hidden="true"></span>
        <div class="cat-banner__text">
          <span class="cat-banner__count"><?= (int)$cat['count'] ?> products</span>
          <h3><?= h($meta['label']) ?></h3>
          <?php if (!empty($meta['desc'])): ?><span class="cat-banner__desc"><?= h($meta['desc']) ?></span><?php endif; ?>
          <span class="cat-banner__link">Shop now <?= icon_3d('arrow-right', 15) ?></span>
        </div>
        <div class="cat-banner__media">
          <img class="cat-banner__img" src="<?= $imgSrc ?>" alt="<?= h($meta['label']) ?>" loading="lazy" decoding="async">
        </div>
      </a>
    <?php endforeach; ?>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
