<?php
define('BASE', '../');
require_once __DIR__ . '/../includes/db.php';
$activePage = 'products';
$pageTitle = 'Cart';
$pageNoIndex = true;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$session->verifyCsrf($_POST['_csrf'] ?? null)) {
        $session->flash('error', 'Your session expired. Please try again.');
        header('Location: ' . page_url('panier.php'));
        exit;
    }

    $action = $_POST['action'] ?? '';
    $productId = (int)($_POST['product_id'] ?? 0);
    $qty = (int)($_POST['qty'] ?? 1);

    if ($action === 'add' && $productId > 0) {
        $cartManager->add($productId, $qty > 0 ? $qty : 1);
    } elseif ($action === 'update' && $productId > 0) {
        $cartManager->updateQty($productId, $qty);
    } elseif ($action === 'remove' && $productId > 0) {
        $cartManager->remove($productId);
    } elseif ($action === 'clear') {
        $cartManager->clear();
    }

    $redirect = safe_local_redirect((string)($_POST['redirect'] ?? ''), '');
    $isSafeRedirect = $redirect !== '' && (str_contains($redirect, 'produit.php') || str_contains($redirect, 'panier.php') || str_contains($redirect, 'categorie.php') || str_contains($redirect, 'deals.php') || str_contains($redirect, 'index.php'));
    header('Location: ' . ($isSafeRedirect ? $redirect : page_url('panier.php')));
    exit;
}

$items = $cartManager->items();
$total = $cartManager->totalPrice();
$totalQty = $cartManager->totalQty();
require __DIR__ . '/../includes/header.php';
?>
<section class="page-head">
  <div class="container">
    <div class="breadcrumb"><a href="<?= home_url() ?>">Home</a> / Cart</div>
    <h1>Your cart</h1>
    <p class="muted"><?= $totalQty ?> item(s) in your cart</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php if (!$items): ?>
      <div class="empty-state">
        <?= icon_3d('cart', 58) ?>
        <h3>Your cart is empty</h3>
        <p class="muted">You haven't added any products to your cart yet. Browse our categories and pick what you like.</p>
        <a class="btn btn--primary" href="<?= page_url('categorie.php') ?>">Browse products</a>
      </div>
    <?php else: ?>
      <div class="checkout-grid">
        <div class="cart-list">
          <?php foreach ($items as $item): $p = $item['product']; $discount = discount_percent($p); ?>
            <div class="cart-line reveal is-visible">
              <a href="<?= product_url($p) ?>" class="cart-row__product">
                <img src="<?= asset('img/products/' . $p['image']) ?>" alt="<?= h($p['name']) ?>">
                <div>
                  <div class="cart-row__title"><?= h($p['name']) ?></div>
                  <div class="muted" style="font-size:12.5px;"><?= h($p['brand']) ?> &middot; <?= h($p['category']) ?></div>
                  <?php if ($p['stock'] <= 0): ?><span class="stock-badge stock-badge--out" data-i18n="out_of_stock">Out of stock</span><?php elseif ($p['stock'] <= 3): ?><span class="stock-badge stock-badge--low">Only <?= (int)$p['stock'] ?> left</span><?php endif; ?>
                </div>
              </a>
              <form method="post" action="<?= page_url('panier.php') ?>" class="cart-line__qty">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
                <div class="qty-box" data-qty>
                  <button type="button" data-dir="down" aria-label="Decrease">&minus;</button>
                  <input type="number" name="qty" value="<?= (int)$item['qty'] ?>" min="1" max="<?= max(1, (int)$p['stock']) ?>" inputmode="numeric">
                  <button type="button" data-dir="up" aria-label="Increase">+</button>
                </div>
                <button type="submit" class="btn btn--ghost btn--sm" data-i18n="cart_update">Update</button>
              </form>
              <div class="cart-line__price">
                <span class="price-now"><?= money($item['subtotal']) ?></span>
                <?php if ($discount > 0): ?><span class="price-old"><?= money($p['price'] * $item['qty']) ?></span><?php endif; ?>
              </div>
              <form method="post" action="<?= page_url('panier.php') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="remove">
                <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
                <button type="submit" class="cart-line__remove" aria-label="Remove" data-i18n-title="cart_remove">&times;</button>
              </form>
            </div>
          <?php endforeach; ?>
          <form method="post" action="<?= page_url('panier.php') ?>" style="margin-top:14px;">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="clear">
            <button type="submit" class="btn btn--ghost btn--sm" data-i18n="cart_clear">Clear cart</button>
          </form>
        </div>

        <aside class="cart-summary">
          <h3>Order summary</h3>
          <div class="summary-row"><span>Subtotal (<?= $totalQty ?> item(s))</span><span><?= money($total) ?></span></div>
          <div class="summary-row"><span>Delivery</span><span class="muted">Calculated at checkout</span></div>
          <div class="summary-row total"><span>Total</span><span><?= money($total) ?></span></div>
          <a class="btn btn--primary btn--block" href="<?= page_url('checkout.php') ?>" style="margin-top:16px;">Proceed to checkout</a>
          <a class="btn btn--whatsapp btn--block" style="margin-top:10px;" target="_blank" rel="noopener" href="<?= whatsapp_link('Hi, I would like to finalize my order from ABRA TECH: ' . implode(', ', array_map(fn($it) => $it['product']['name'] . ' x' . $it['qty'], $items)) . '. Total: ' . money($total)) ?>"><?= icon_3d('whatsapp', 20) ?> Order via WhatsApp</a>
          <a class="btn btn--ghost btn--block" style="margin-top:10px;" href="<?= page_url('categorie.php') ?>">Continue shopping</a>
        </aside>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
