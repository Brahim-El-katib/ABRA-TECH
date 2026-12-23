<?php
define('BASE', '../');
require_once __DIR__ . '/../includes/db.php';
$activePage = 'products';

$catSlug = trim($_GET['cat'] ?? '');
$q = trim($_GET['q'] ?? '');
$sort = trim($_GET['sort'] ?? 'default');
$min = $_GET['min'] ?? '';
$max = $_GET['max'] ?? '';
$brands = isset($_GET['brand']) && is_array($_GET['brand']) ? $_GET['brand'] : [];
$inStock = !empty($_GET['in_stock']);

$categoryLabels = array_map(fn($c) => $c['label'], category_display_data());

if ($catSlug !== '' && !isset($categoryLabels[$catSlug])) {
  http_response_code(404);
    $pageTitle = 'Not found';
    require __DIR__ . '/../includes/header.php';
    require __DIR__ . '/../includes/404.php';
    require __DIR__ . '/../includes/footer.php';
    exit;
}

$products = $productManager->filter([
    'category' => $catSlug ?: null,
    'brands'   => $brands,
    'min'      => $min,
    'max'      => $max,
    'q'        => $q,
    'in_stock' => $inStock,
    'sort'     => $sort,
]);

$availableBrands = $productManager->brands($catSlug ?: null);
$bounds = $productManager->priceBounds($catSlug ?: null);
$pageTitle = $catSlug ? $categoryLabels[$catSlug] : 'All products';

require __DIR__ . '/../includes/header.php';
?>
<section class="page-head">
  <div class="container">
    <div class="breadcrumb"><a href="<?= home_url() ?>" data-i18n="nav_home">Home</a> / <?= $catSlug ? '<a href="' . h(page_url('categorie.php')) . '">Products</a> / ' . h($pageTitle) : 'Products' ?></div>
    <h1><?= h($pageTitle) ?><?php if ($q): ?> &mdash; results for « <?= h($q) ?> »<?php endif; ?></h1>
    <p class="muted"><?= count($products) ?> product(s) found</p>
  </div>
</section>

<section class="section">
  <div class="container shop-layout">
    <aside class="filters">
      <form method="get" action="<?= page_url('categorie.php') ?>">
        <?php if ($catSlug): ?><input type="hidden" name="cat" value="<?= h($catSlug) ?>"><?php endif; ?>
        <?php if ($q): ?><input type="hidden" name="q" value="<?= h($q) ?>"><?php endif; ?>

        <div class="filter-group">
          <h4>Availability</h4>
          <label class="filter-check">
            <input type="checkbox" name="in_stock" value="1" data-autosubmit-filter <?= $inStock ? 'checked' : '' ?>>
            In stock only
          </label>
        </div>

        <div class="filter-group">
          <h4>Price (DH)</h4>
          <div class="filter-range">
            <input type="number" name="min" placeholder="<?= (int)$bounds['min'] ?>" value="<?= h($min) ?>">
            <span>&ndash;</span>
            <input type="number" name="max" placeholder="<?= (int)$bounds['max'] ?>" value="<?= h($max) ?>">
          </div>
        </div>

        <div class="filter-group">
          <h4>Brand</h4>
          <?php foreach ($availableBrands as $brand => $count): ?>
            <label class="filter-check">
              <input type="checkbox" name="brand[]" value="<?= h($brand) ?>" data-autosubmit-filter <?= in_array($brand, $brands, true) ? 'checked' : '' ?>>
              <?= h($brand) ?> <span class="muted">(<?= (int)$count ?>)</span>
            </label>
          <?php endforeach; ?>
        </div>

        <input type="hidden" name="sort" value="<?= h($sort) ?>">
        <button type="submit" class="btn btn--primary btn--block btn--sm">Filter</button>
        <a href="<?= page_url('categorie.php', $catSlug ? ['cat' => $catSlug] : []) ?>" class="btn btn--ghost btn--block btn--sm" style="margin-top:8px;">Reset</a>
      </form>
    </aside>

    <div class="shop-main">
      <div class="shop-toolbar">
        <span class="muted"><?= count($products) ?> products</span>
        <form method="get">
          <?php if ($catSlug): ?><input type="hidden" name="cat" value="<?= h($catSlug) ?>"><?php endif; ?>
          <?php if ($q): ?><input type="hidden" name="q" value="<?= h($q) ?>"><?php endif; ?>
          <?php if ($min !== ''): ?><input type="hidden" name="min" value="<?= h($min) ?>"><?php endif; ?>
          <?php if ($max !== ''): ?><input type="hidden" name="max" value="<?= h($max) ?>"><?php endif; ?>
          <?php if ($inStock): ?><input type="hidden" name="in_stock" value="1"><?php endif; ?>
          <?php foreach ($brands as $b): ?><input type="hidden" name="brand[]" value="<?= h($b) ?>"><?php endforeach; ?>
          <select name="sort" data-autosubmit-filter>
            <option value="default" <?= $sort === 'default' ? 'selected' : '' ?>>Default sorting</option>
            <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Price: low to high</option>
            <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Price: high to low</option>
            <option value="name_asc" <?= $sort === 'name_asc' ? 'selected' : '' ?>>Name A-Z</option>
          </select>
        </form>
      </div>

      <?php if (!$products): ?>
        <div class="empty-state">
          <?= icon_3d('search', 48) ?>
          <h3>No products found</h3>
          <p class="muted">Try changing the filters or search for something else.</p>
          <a href="<?= page_url('categorie.php') ?>" class="btn btn--primary btn--sm" style="margin-top:12px;">View all products</a>
        </div>
      <?php else: ?>
        <div class="prod-grid prod-grid--3">
          <?php foreach ($products as $p): include __DIR__ . '/../includes/partials/product-card.php'; endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
