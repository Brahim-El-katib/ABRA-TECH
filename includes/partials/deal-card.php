<?php
/**
 * Compact modern Flash Sale card partial (.deal-card).
 * Expects $p (a product array) in scope.
 * Clean 10:7 media frame + single discount pill + aligned price & quick-add button.
 */
$discount = discount_percent($p);
?>
<article class="deal-card reveal">
  <a class="deal-card__media" href="<?= product_url($p) ?>" aria-label="<?= h($p['name']) ?>">
    <?php if ($discount > 0): ?><span class="deal-card__off">-<?= $discount ?>%</span><?php endif; ?>
    <img src="<?= asset('img/products/' . $p['image']) ?>?v=14" alt="<?= h($p['name']) ?>" decoding="async">
  </a>

  <div class="deal-card__body">
    <span class="deal-card__brand"><?= h($p['brand']) ?></span>
    <h3 class="deal-card__title"><a href="<?= product_url($p) ?>"><?= h($p['name']) ?></a></h3>

    <div class="deal-card__foot">
      <div class="deal-card__price">
        <b><?= money($p['sale_price']) ?></b>
        <?php if ($discount > 0): ?><span><?= money($p['price']) ?></span><?php endif; ?>
      </div>

      <form action="<?= page_url('panier.php') ?>" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="add">
        <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
        <input type="hidden" name="redirect" value="<?= h($_SERVER['REQUEST_URI'] ?? '') ?>">
        <button type="submit" class="deal-card__add" <?= $p['stock'] <= 0 ? 'disabled' : '' ?> aria-label="Add <?= h($p['name']) ?> to cart" title="Add to cart">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>
          </svg>
        </button>
      </form>
    </div>
  </div>
</article>
