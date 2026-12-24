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
$allCategories = $productManager->categories();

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

// Count active filters & build removable chips
$activeFilterCount = count($brands) + ($inStock ? 1 : 0) + ($min !== '' ? 1 : 0) + ($max !== '' ? 1 : 0);
$buildUrlWithout = static function (array $overrides = []) use ($catSlug, $q, $sort, $min, $max, $brands, $inStock): string {
    $params = [];
    if ($catSlug !== '') $params['cat'] = $catSlug;
    if ($q !== '') $params['q'] = $q;
    if ($sort !== 'default') $params['sort'] = $sort;
    if ($min !== '') $params['min'] = $min;
    if ($max !== '') $params['max'] = $max;
    if ($inStock) $params['in_stock'] = '1';
    if ($brands) $params['brand'] = $brands;
    foreach ($overrides as $k => $v) {
        if ($v === null || $v === '' || $v === []) {
            unset($params[$k]);
        } else {
            $params[$k] = $v;
        }
    }
    return page_url('categorie.php', $params);
};

require __DIR__ . '/../includes/header.php';
?>
<section class="page-head">
  <div class="container">
    <div class="breadcrumb"><a href="<?= home_url() ?>" data-i18n="nav_home">Home</a> / <?= $catSlug ? '<a href="' . h(page_url('categorie.php')) . '" data-i18n="nav_products">Products</a> / ' . h($pageTitle) : '<span data-i18n="nav_products">Products</span>' ?></div>
    <h1><?= h($pageTitle) ?><?php if ($q): ?> &mdash; « <?= h($q) ?> »<?php endif; ?></h1>
    <p class="muted"><?= count($products) ?> <span data-i18n="products_found">items available</span></p>
  </div>
</section>

<section class="section" style="padding-top:26px;">
  <div class="container">
    <!-- Modern Compact Filter Toolbar -->
    <div class="shop-bar">
      <div class="shop-bar__left">
        <button type="button" class="filter-trigger <?= $activeFilterCount > 0 ? 'has-active' : '' ?>" id="filterDrawerOpen" aria-controls="filterDrawer" aria-expanded="false">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M4 6h16M7 12h10M10 18h4" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
          </svg>
          <span data-i18n="filters_btn">Filters</span>
          <?php if ($activeFilterCount > 0): ?>
            <span class="filter-trigger__badge"><?= $activeFilterCount ?></span>
          <?php endif; ?>
        </button>

        <?php if ($activeFilterCount > 0): ?>
          <div class="active-chips" aria-label="Active filters">
            <?php if ($inStock): ?>
              <a class="active-chip" href="<?= h($buildUrlWithout(['in_stock' => null])) ?>">
                <span data-i18n="in_stock">In stock</span> &times;
              </a>
            <?php endif; ?>
            <?php if ($min !== '' || $max !== ''): ?>
              <a class="active-chip" href="<?= h($buildUrlWithout(['min' => null, 'max' => null])) ?>">
                <?= $min !== '' ? h($min) : (int)$bounds['min'] ?>&ndash;<?= $max !== '' ? h($max) : (int)$bounds['max'] ?> DH &times;
              </a>
            <?php endif; ?>
            <?php foreach ($brands as $b):
              $rest = array_values(array_filter($brands, fn($x) => $x !== $b));
            ?>
              <a class="active-chip" href="<?= h($buildUrlWithout(['brand' => $rest])) ?>">
                <?= h($b) ?> &times;
              </a>
            <?php endforeach; ?>
            <a class="active-chips__clear" href="<?= h(page_url('categorie.php', $catSlug ? ['cat' => $catSlug] : ($q ? ['q' => $q] : []))) ?>" data-i18n="filters_clear_all">Clear all</a>
          </div>
        <?php endif; ?>
      </div>

      <div class="shop-bar__right">
        <span class="shop-count"><b><?= count($products) ?></b> <span data-i18n="results_label">items</span></span>
        <form method="get" class="sort-form">
          <?php if ($catSlug): ?><input type="hidden" name="cat" value="<?= h($catSlug) ?>"><?php endif; ?>
          <?php if ($q): ?><input type="hidden" name="q" value="<?= h($q) ?>"><?php endif; ?>
          <?php if ($min !== ''): ?><input type="hidden" name="min" value="<?= h($min) ?>"><?php endif; ?>
          <?php if ($max !== ''): ?><input type="hidden" name="max" value="<?= h($max) ?>"><?php endif; ?>
          <?php if ($inStock): ?><input type="hidden" name="in_stock" value="1"><?php endif; ?>
          <?php foreach ($brands as $b): ?><input type="hidden" name="brand[]" value="<?= h($b) ?>"><?php endforeach; ?>
          <select name="sort" data-autosubmit-filter aria-label="Sort products">
            <option value="default" <?= $sort === 'default' ? 'selected' : '' ?>>Default sorting</option>
            <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Price: low to high</option>
            <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Price: high to low</option>
            <option value="name_asc" <?= $sort === 'name_asc' ? 'selected' : '' ?>>Name A&ndash;Z</option>
          </select>
        </form>
      </div>
    </div>

    <!-- Clean Full-Width Product Grid -->
    <?php if (!$products): ?>
      <div class="empty-state">
        <?= icon_3d('search', 48) ?>
        <h3>No products found</h3>
        <p class="muted">Try adjusting your filters or searching for something else.</p>
        <a href="<?= page_url('categorie.php') ?>" class="btn btn--primary btn--sm" style="margin-top:12px;">View all products</a>
      </div>
    <?php else: ?>
      <div class="prod-grid prod-grid--4">
        <?php foreach ($products as $p): include __DIR__ . '/../includes/partials/product-card.php'; endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- Slide-Out Filter Drawer (Right Panel on Desktop, Bottom Sheet on Mobile) -->
<div class="filter-backdrop" id="filterBackdrop" aria-hidden="true"></div>
<aside class="filter-drawer" id="filterDrawer" role="dialog" aria-modal="true" aria-label="Filter products" aria-hidden="true">
  <div class="filter-drawer__head">
    <div class="filter-drawer__title">
      <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
        <path d="M4 6h16M7 12h10M10 18h4" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
      </svg>
      <h2 data-i18n="filters_title">Filters</h2>
      <?php if ($activeFilterCount > 0): ?><span class="filter-trigger__badge"><?= $activeFilterCount ?></span><?php endif; ?>
    </div>
    <button type="button" class="filter-drawer__close" id="filterDrawerClose" aria-label="Close filters">&times;</button>
  </div>

  <form method="get" action="<?= page_url('categorie.php') ?>" class="filter-drawer__form">
    <div class="filter-drawer__body">
      <?php if ($q): ?><input type="hidden" name="q" value="<?= h($q) ?>"><?php endif; ?>
      <input type="hidden" name="sort" value="<?= h($sort) ?>">

      <!-- Category Switcher with Clean Pill Counts (No Parentheses!) -->
      <div class="fd-group">
        <h3 class="fd-label" data-i18n="nav_categories">Categories</h3>
        <div class="fd-cats">
          <a class="fd-cat-pill <?= $catSlug === '' ? 'is-active' : '' ?>" href="<?= h(page_url('categorie.php', $q ? ['q' => $q] : [])) ?>">
            <span>All</span>
            <span class="fd-num"><?= count($productManager->all()) ?></span>
          </a>
          <?php foreach ($allCategories as $cat): ?>
            <a class="fd-cat-pill <?= $catSlug === $cat['slug'] ? 'is-active' : '' ?>" href="<?= h(category_url($cat['slug'])) ?>">
              <span><?= h($categoryLabels[$cat['slug']] ?? $cat['name']) ?></span>
              <span class="fd-num"><?= (int)$cat['count'] ?></span>
            </a>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Availability Toggle -->
      <div class="fd-group">
        <h3 class="fd-label">Availability</h3>
        <label class="fd-switch">
          <span>In stock only</span>
          <input type="checkbox" name="in_stock" value="1" <?= $inStock ? 'checked' : '' ?>>
          <span class="fd-switch__track"><i></i></span>
        </label>
      </div>

      <!-- Price Range -->
      <div class="fd-group">
        <h3 class="fd-label">Price range (DH)</h3>
        <div class="fd-price">
          <div class="fd-price__field">
            <span>Min</span>
            <input type="number" name="min" min="0" placeholder="<?= (int)$bounds['min'] ?>" value="<?= h($min) ?>">
          </div>
          <span class="fd-price__dash">&ndash;</span>
          <div class="fd-price__field">
            <span>Max</span>
            <input type="number" name="max" min="0" placeholder="<?= (int)$bounds['max'] ?>" value="<?= h($max) ?>">
          </div>
        </div>
      </div>

      <!-- Brand Pills with Clean Numeric Badges (Zero Parentheses!) -->
      <div class="fd-group">
        <h3 class="fd-label">Brand</h3>
        <div class="fd-brands">
          <?php foreach ($availableBrands as $brand => $count): $checked = in_array($brand, $brands, true); ?>
            <label class="fd-brand <?= $checked ? 'is-checked' : '' ?>">
              <input type="checkbox" name="brand[]" value="<?= h($brand) ?>" <?= $checked ? 'checked' : '' ?>>
              <span class="fd-brand__name"><?= h($brand) ?></span>
              <span class="fd-num"><?= (int)$count ?></span>
            </label>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div class="filter-drawer__foot">
      <a href="<?= h(page_url('categorie.php', $catSlug ? ['cat' => $catSlug] : [])) ?>" class="btn btn--ghost" data-i18n="filters_reset">Reset</a>
      <button type="submit" class="btn btn--primary" data-i18n="filters_apply">Apply filters</button>
    </div>
  </form>
</aside>

<?php require __DIR__ . '/../includes/footer.php'; ?>
