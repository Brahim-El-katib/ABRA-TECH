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
    <h1 data-i18n="cat_page_title">Browse all categories</h1>
    <p class="muted" data-i18n="cat_page_lead">From laptops to accessories, find what you need at ABRA TECH.</p>
  </div>
</section>

<section class="section">
  <div class="container cat-grid cat-grid--banner">
    <?php foreach ($categories as $cat):
      $meta = $categoryBanner[$cat['slug']] ?? ['img' => $cat['image'], 'c1' => '#ff8a1e', 'c2' => '#c95f00', 'label' => $cat['name'], 'desc' => ''];
      $imgSrc = isset($categoryBanner[$cat['slug']]) ? asset('img/categories/' . $meta['img']) : asset('img/products/' . $meta['img']);
    ?>
      <a class="cat-banner reveal" href="<?= category_url($cat['slug']) ?>" style="--c1: <?= h($meta['c1']) ?>; --c2: <?= h($meta['c2']) ?>;">
        <span class="cat-banner__glow"></span>
        <div class="cat-banner__text">
          <span class="cat-banner__count"><?= (int)$cat['count'] ?> products</span>
          <h3><?= h($meta['label']) ?></h3>
          <span class="cat-banner__desc"><?= h($meta['desc']) ?></span>
          <span class="cat-banner__link">Shop now <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
        </div>
        <img class="cat-banner__img" src="<?= $imgSrc ?>" alt="<?= h($meta['label']) ?>" loading="lazy">
      </a>
    <?php endforeach; ?>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
