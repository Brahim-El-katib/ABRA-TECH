<?php
/**
 * Reusable compact product card partial. Expects $p (a product array) in scope.
 * Uses a 10:7 media frame matching our 1000x700 studio renders & 1400x979 catalog visuals.
 */
$discount = discount_percent($p);
?>
<article class="product-card reveal">
  <div class="product-card__media">
    <?php if ($discount > 0): ?><span class="discount-tag">-<?= $discount ?>%</span><?php endif; ?>
    <a href="<?= product_url($p) ?>" aria-label="<?= h($p['name']) ?>">
      <img src="<?= asset('img/products/' . $p['image']) ?>?v=14" alt="<?= h($p['name']) ?>" loading="lazy" decoding="async">
    </a>
  </div>
  <div class="product-card__meta-row">
    <span class="product-card__brand"><?= h($p['brand']) ?></span>
    <?php if (!empty($p['badge'])): ?><span class="badge-inline"><?= h($p['badge']) ?></span><?php endif; ?>
  </div>
  <h3 class="product-card__title"><a href="<?= product_url($p) ?>"><?= h($p['name']) ?></a></h3>
  <div class="product-card__price">
    <span class="price-now"><?= money($p['sale_price']) ?></span>
    <?php if ($discount > 0): ?><span class="price-old"><?= money($p['price']) ?></span><?php endif; ?>
  </div>
  <div class="product-card__actions">
    <form action="<?= page_url('panier.php') ?>" method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="add">
      <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
      <input type="hidden" name="redirect" value="<?= h($_SERVER['REQUEST_URI'] ?? '') ?>">
      <button type="submit" class="btn btn--dark btn--block" <?= $p['stock'] <= 0 ? 'disabled' : '' ?>>
        <?= icon_3d('cart', 15) ?>
        <span data-i18n="add_short">Add</span>
      </button>
    </form>
    <a class="btn btn--primary" href="<?= product_url($p) ?>" data-i18n="view_product">View</a>
  </div>
</article>
