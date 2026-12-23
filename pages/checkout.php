<?php
define('BASE', '../');
require_once __DIR__ . '/../includes/db.php';
$activePage = 'products';
$pageTitle = 'Checkout';

$items = $cartManager->items();
$total = $cartManager->totalPrice();
$orderConfirmed = null;
$errors = [];
$validCountries = ['Maroc', 'France', 'Espagne', 'Belgique', 'Autre'];
$validPayments = ['Cash on delivery', 'Bank transfer', 'Confirmation via WhatsApp'];
$pays = 'Maroc';
$paiement = 'Cash on delivery';
$waLink = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = strip_tags(trim($_POST['nom'] ?? ''));
    $tel = strip_tags(trim($_POST['telephone'] ?? ''));
    $ville = strip_tags(trim($_POST['ville'] ?? ''));
    $adresse = strip_tags(trim($_POST['adresse'] ?? ''));
    $code_postal = strip_tags(trim($_POST['code_postal'] ?? ''));
    $notes = strip_tags(trim($_POST['notes'] ?? ''));

    $pays = in_array($_POST['pays'] ?? '', $validCountries, true) ? $_POST['pays'] : 'Maroc';

    $paiement = in_array($_POST['paiement'] ?? '', $validPayments, true) ? $_POST['paiement'] : 'Cash on delivery';

    if ($nom === '') $errors[] = 'Please enter your full name.';
    if ($tel === '') $errors[] = 'Please enter your phone number.';
    elseif (!preg_match('/^[0-9+\s\-()]{9,20}$/', $tel) || !preg_match('/\d{7,}/', $tel)) $errors[] = 'Please enter a valid phone number.';
    if ($ville === '') $errors[] = 'Please enter your city.';
    if ($adresse === '') $errors[] = 'Please enter your full address.';
    if (!$items) $errors[] = 'Your cart is empty — add products before completing your order.';

    if (!$errors) {
        $orderId = 'AT-' . date('ymd') . '-' . strtoupper(substr(uniqid(), -5));
        $articlesSummary = implode(' | ', array_map(function ($it) {
            return $it['product']['name'] . ' x' . $it['qty'];
        }, $items));

        $adresseComplete = $adresse;
        if ($code_postal !== '') {
            $adresseComplete .= ' - CP: ' . $code_postal;
        }
        $adresseComplete .= ' - ' . $pays;

        $database->saveOrder([
            'id' => $orderId,
            'date' => date('Y-m-d H:i:s'),
            'nom' => $nom,
            'telephone' => $tel,
            'ville' => $ville,
            'adresse' => $adresseComplete, 
            'paiement' => $paiement,
            'articles' => $articlesSummary,
            'total' => $total,
            'notes' => $notes,
        ]);

        $orderConfirmed = [
            'id' => $orderId,
            'nom' => $nom,
            'telephone' => $tel,
            'ville' => $ville,
            'pays' => $pays,
            'total' => $total,
            'items' => $items,
            'paiement' => $paiement,
        ];

        $waText = "Hi, I just placed a new order on ABRA TECH.\nOrder No: $orderId\nName: $nom\nPhone: $tel\nCity: $ville, $pays\nTotal: " . money($total) . "\nPayment: $paiement";
        $waLink = whatsapp_link($waText);

        $cartManager->clear();
    }
}

require __DIR__ . '/../includes/header.php';
?>
<section class="page-head">
  <div class="container">
    <div class="breadcrumb"><a href="<?= home_url() ?>">Home</a> / <a href="<?= page_url('panier.php') ?>">Cart</a> / Checkout</div>
    <h1>Checkout</h1>
  </div>
</section>

<section class="section">
  <div class="container">

    <?php if ($orderConfirmed): ?>
      <div class="order-success reveal is-visible">
        <div class="check"><?= icon_3d('check', 76) ?></div>
        <h2 style="display:inline-flex;align-items:center;gap:10px;justify-content:center;flex-wrap:wrap;"><?= icon_3d('trophy', 30) ?> <span>Order placed successfully</span></h2>
        <p class="muted">Thank you <?= h($orderConfirmed['nom']) ?>! Our team will contact you on WhatsApp/phone to confirm the delivery details.</p>
        <div class="order-recap">
          <div class="summary-row"><span>Order No.</span><span><b><?= h($orderConfirmed['id']) ?></b></span></div>
          <div class="summary-row"><span>Phone</span><span><?= h($orderConfirmed['telephone']) ?></span></div>
          <div class="summary-row"><span>City</span><span><?= h($orderConfirmed['ville']) ?>, <?= h($orderConfirmed['pays']) ?></span></div>
          <div class="summary-row"><span>Payment</span><span><?= h($orderConfirmed['paiement']) ?></span></div>
          <div class="summary-row total"><span>Total</span><span><?= money($orderConfirmed['total']) ?></span></div>
        </div>
        <div class="notfound__actions">
          <a class="btn btn--whatsapp" href="<?= $waLink ?>" target="_blank" rel="noopener"><?= icon_3d('whatsapp', 20) ?> Confirm via WhatsApp</a>
          <a class="btn btn--ghost" href="<?= home_url() ?>">Back to Home</a>
        </div>
      </div>

    <?php else: ?>

      <?php if ($errors): ?>
        <div class="alert alert--error"><?php foreach ($errors as $e) echo h($e) . '<br>'; ?></div>
      <?php endif; ?>

      <?php if (!$items): ?>
        <div class="empty-state">
          <h3>Your cart is empty</h3>
          <p class="muted">Add products to your cart before checking out.</p>
          <a class="btn btn--primary" href="<?= page_url('categorie.php') ?>">Browse products</a>
        </div>
      <?php else: ?>
      <div class="checkout-grid">
        <form method="post" action="<?= page_url('checkout.php') ?>">
          <h3>Delivery information</h3>
          <div class="form-row">
            <div class="form-group">
              <label>Full name *</label>
              <input type="text" name="nom" value="<?= old('nom') ?>" required>
            </div>
            <div class="form-group">
              <label>Phone *</label>
              <input type="tel" name="telephone" value="<?= old('telephone') ?>" required placeholder="06 XX XX XX XX" pattern="[0-9+\s\-()]{9,20}" inputmode="tel" title="Enter a valid phone number">
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label>City *</label>
              <input type="text" name="ville" value="<?= old('ville') ?>" required>
            </div>
            <div class="form-group">
              <label>Country *</label>
              <select name="pays" required>
                <?php foreach ($validCountries as $country): ?>
                  <option value="<?= h($country) ?>" <?= $pays === $country ? 'selected' : '' ?>><?= h($country) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label>Postal code</label>
              <input type="text" name="code_postal" value="<?= old('code_postal') ?>">
            </div>
          </div>
          <div class="form-group">
            <label>Full address *</label>
            <textarea name="adresse" rows="3" required><?= old('adresse') ?></textarea>
          </div>
          <div class="form-group">
            <label>Notes (optional)</label>
            <textarea name="notes" rows="2"><?= old('notes') ?></textarea>
          </div>

          <h3 style="margin-top:28px;">Payment method</h3>
          <div class="pay-options">
            <label class="pay-option">
              <input type="radio" name="paiement" value="Cash on delivery" <?= $paiement === 'Cash on delivery' ? 'checked' : '' ?>>
              <div><b>Cash on delivery</b><div class="muted" style="font-size:12.5px;">Pay in cash when your order arrives</div></div>
            </label>
            <label class="pay-option">
              <input type="radio" name="paiement" value="Bank transfer" <?= $paiement === 'Bank transfer' ? 'checked' : '' ?>>
              <div><b>Bank transfer</b><div class="muted" style="font-size:12.5px;">We'll send you the bank details via WhatsApp</div></div>
            </label>
            <label class="pay-option">
              <input type="radio" name="paiement" value="Confirmation via WhatsApp" <?= $paiement === 'Confirmation via WhatsApp' ? 'checked' : '' ?>>
              <div><b>Confirmation via WhatsApp</b><div class="muted" style="font-size:12.5px;">We'll finalize your order directly with you</div></div>
            </label>
          </div>

          <button type="submit" class="btn btn--primary btn--block" style="margin-top:24px;">Confirm order</button>
        </form>

        <aside class="cart-summary">
          <h3>Your order</h3>
          <?php foreach ($items as $item): $p = $item['product']; ?>
            <div class="cart-row__product" style="margin-bottom:14px;">
              <img src="<?= asset('img/products/' . $p['image']) ?>" alt="<?= h($p['name']) ?>">
              <div>
                <div class="cart-row__title"><?= h($p['name']) ?></div>
                <div class="muted" style="font-size:12.5px;">Qty: <?= (int)$item['qty'] ?> &middot; <?= money($item['subtotal']) ?></div>
              </div>
            </div>
          <?php endforeach; ?>
          <div class="summary-row total"><span>Total</span><span><?= money($total) ?></span></div>
        </aside>
      </div>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>