<?php
/**
 * Reusable product card partial. Expects $p (a product array) in scope.
 * Included in a loop from categorie.php, deals.php, index.php, etc.
 */
$discount = discount_percent($p);
?>
<div class="product-card reveal">
  <div class="product-card__media">
    <?php if (!empty($p['badge'])): ?><span class="badge"><?= h($p['badge']) ?></span><?php endif; ?>
    <?php if ($discount > 0): ?><span class="discount-tag">-<?= $discount ?>%</span><?php endif; ?>
    <a href="<?= product_url($p) ?>"><img src="<?= asset('img/products/' . $p['image']) ?>" alt="<?= h($p['name']) ?>" loading="lazy"></a>
  </div>
  <div class="product-card__brand"><?= h($p['brand']) ?></div>
  <div class="product-card__title"><a href="<?= product_url($p) ?>"><?= h($p['name']) ?></a></div>
  <div class="product-card__price">
    <span class="price-now"><?= money($p['sale_price']) ?></span>
    <?php if ($discount > 0): ?><span class="price-old"><?= money($p['price']) ?></span><?php endif; ?>
  </div>
  <div class="product-card__actions">
    <form action="<?= page_url('panier.php') ?>" method="post">
      <input type="hidden" name="action" value="add">
      <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
      <input type="hidden" name="redirect" value="<?= h($_SERVER['REQUEST_URI'] ?? '') ?>">
      <button type="submit" class="btn btn--dark btn--block" <?= $p['stock'] <= 0 ? 'disabled' : '' ?>>Add</button>
    </form>
    <a class="btn btn--primary" href="<?= product_url($p) ?>">View</a>
  </div>
</div>
