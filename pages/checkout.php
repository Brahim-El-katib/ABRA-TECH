<?php
define('BASE', '../');
require_once __DIR__ . '/../includes/db.php';
$activePage = 'products';
$pageTitle = 'Checkout';
$pageNoIndex = true;

$items = $cartManager->items();
$total = $cartManager->totalPrice();
$totalQty = $cartManager->totalQty();
$orderConfirmed = null;
$errors = [];
$validCountries = ['Maroc', 'France', 'Espagne', 'Belgique', 'Autre'];
$validPayments = ['Cash on delivery', 'Bank transfer', 'Confirmation via WhatsApp'];
$pays = 'Maroc';
$paiement = 'Cash on delivery';
$waLink = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$session->verifyCsrf($_POST['_csrf'] ?? null)) {
        $errors[] = 'Your session expired. Please refresh and submit again.';
    } elseif (is_honeypot_tripped()) {
        $errors[] = 'Unable to process this request.';
    } elseif (!$session->checkRateLimit('checkout', 5, 600)) {
        $errors[] = 'Too many orders submitted recently. Please wait a few minutes.';
    }

    $nom = str_limit(strip_tags((string)($_POST['nom'] ?? '')), 120);
    $tel = str_limit(strip_tags((string)($_POST['telephone'] ?? '')), 25);
    $ville = str_limit(strip_tags((string)($_POST['ville'] ?? '')), 80);
    $adresse = str_limit(strip_tags((string)($_POST['adresse'] ?? '')), 240);
    $code_postal = str_limit(strip_tags((string)($_POST['code_postal'] ?? '')), 20);
    $notes = str_limit(strip_tags((string)($_POST['notes'] ?? '')), 300);

    $pays = in_array($_POST['pays'] ?? '', $validCountries, true) ? $_POST['pays'] : 'Maroc';
    $paiement = in_array($_POST['paiement'] ?? '', $validPayments, true) ? $_POST['paiement'] : 'Cash on delivery';

    if (!$errors) {
        if ($nom === '') $errors[] = 'Please enter your full name.';
        if ($tel === '') $errors[] = 'Please enter your phone number.';
        elseif (!preg_match('/^[0-9+\s\-()]{9,20}$/', $tel) || !preg_match('/\d{7,}/', $tel)) $errors[] = 'Please enter a valid phone number.';
        if ($ville === '') $errors[] = 'Please enter your city.';
        if ($adresse === '') $errors[] = 'Please enter your delivery address.';
        if (!$items) $errors[] = 'Your cart is empty — add products before completing your order.';
    }

    if (!$errors) {
        $orderId = 'AT-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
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

$hasOptional = (old('code_postal') !== '' || old('notes') !== '');

require __DIR__ . '/../includes/header.php';
?>
<section class="page-head">
  <div class="container">
    <div class="breadcrumb"><a href="<?= home_url() ?>">Home</a> / <a href="<?= page_url('panier.php') ?>">Cart</a> / Checkout</div>
    <h1>Checkout</h1>
  </div>
</section>

<section class="section checkout-section">
  <div class="container">

    <?php if ($orderConfirmed): ?>
      <div class="order-success reveal is-visible">
        <div class="order-success__icon"><?= icon_3d('check', 44) ?></div>
        <h2>Order confirmed</h2>
        <p class="muted">Thanks <?= h($orderConfirmed['nom']) ?>. We'll reach out shortly to confirm delivery.</p>

        <div class="order-recap">
          <div class="ck-recap-head">
            <span class="ck-order-id"><?= h($orderConfirmed['id']) ?></span>
            <span class="ck-paid-tag"><?= h($orderConfirmed['paiement']) ?></span>
          </div>
          <div class="summary-row"><span>Phone</span><span><?= h($orderConfirmed['telephone']) ?></span></div>
          <div class="summary-row"><span>Destination</span><span><?= h($orderConfirmed['ville']) ?>, <?= h($orderConfirmed['pays']) ?></span></div>
          <div class="summary-row total"><span>Total</span><span><?= money($orderConfirmed['total']) ?></span></div>
        </div>

        <div class="notfound__actions">
          <a class="btn btn--whatsapp" href="<?= $waLink ?>" target="_blank" rel="noopener"><?= icon_3d('whatsapp', 18) ?> Confirm on WhatsApp</a>
          <a class="btn btn--ghost" href="<?= home_url() ?>">Back to Home</a>
        </div>
      </div>

    <?php else: ?>

      <?php if ($errors): ?>
        <div class="alert alert--error" role="alert">
          <?php foreach ($errors as $e) echo h($e) . '<br>'; ?>
        </div>
      <?php endif; ?>

      <?php if (!$items): ?>
        <div class="empty-state">
          <h3>Your cart is empty</h3>
          <p class="muted">Add a product before completing checkout.</p>
          <a class="btn btn--primary" href="<?= page_url('categorie.php') ?>">Browse products</a>
        </div>
      <?php else: ?>
      <div class="ck-layout">
        <form method="post" action="<?= page_url('checkout.php') ?>" class="form-card ck-form reveal is-visible" novalidate>
          <?= csrf_field() ?>
          <?= honeypot_field() ?>
          <!-- Step 01: Delivery -->
          <div class="ck-block">
            <div class="ck-step">
              <span class="ck-step__num">01</span>
              <h2>Delivery</h2>
            </div>

            <div class="form-row">
              <div class="form-group">
                <label for="ck-nom">Full name</label>
                <input id="ck-nom" type="text" name="nom" value="<?= old('nom') ?>" required autocomplete="name" placeholder="Youssef Benali">
              </div>
              <div class="form-group">
                <label for="ck-tel">Phone</label>
                <input id="ck-tel" type="tel" name="telephone" value="<?= old('telephone') ?>" required autocomplete="tel" placeholder="06 XX XX XX XX" pattern="[0-9+\s\-()]{9,20}" inputmode="tel">
              </div>
            </div>

            <div class="form-row">
              <div class="form-group">
                <label for="ck-ville">City</label>
                <input id="ck-ville" type="text" name="ville" value="<?= old('ville') ?>" required autocomplete="address-level2" placeholder="Agadir">
              </div>
              <div class="form-group">
                <label for="ck-pays">Country</label>
                <select id="ck-pays" name="pays" required autocomplete="country-name">
                  <?php foreach ($validCountries as $country): ?>
                    <option value="<?= h($country) ?>" <?= $pays === $country ? 'selected' : '' ?>><?= h($country) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>

            <div class="form-group" style="margin-bottom:10px;">
              <label for="ck-adresse">Address</label>
              <input id="ck-adresse" type="text" name="adresse" value="<?= old('adresse') ?>" required autocomplete="street-address" placeholder="Street, building, apartment">
            </div>

            <details class="ck-optional" <?= $hasOptional ? 'open' : '' ?>>
              <summary>Add postal code or delivery note</summary>
              <div class="ck-optional__body">
                <div class="form-row">
                  <div class="form-group" style="margin-bottom:0;">
                    <label for="ck-cp">Postal code</label>
                    <input id="ck-cp" type="text" name="code_postal" value="<?= old('code_postal') ?>" autocomplete="postal-code" placeholder="80000">
                  </div>
                  <div class="form-group" style="margin-bottom:0;">
                    <label for="ck-notes">Note</label>
                    <input id="ck-notes" type="text" name="notes" value="<?= old('notes') ?>" placeholder="Call before arrival">
                  </div>
                </div>
              </div>
            </details>
          </div>

          <!-- Step 02: Payment -->
          <div class="ck-block ck-block--last">
            <div class="ck-step">
              <span class="ck-step__num">02</span>
              <h2>Payment</h2>
            </div>

            <div class="ck-pay-grid" role="radiogroup" aria-label="Payment method">
              <label class="ck-pay">
                <input type="radio" name="paiement" value="Cash on delivery" <?= $paiement === 'Cash on delivery' ? 'checked' : '' ?>>
                <span class="ck-pay__ic"><?= icon_3d('cash', 19) ?></span>
                <span class="ck-pay__label">Cash on delivery</span>
                <span class="ck-pay__dot" aria-hidden="true"></span>
              </label>

              <label class="ck-pay">
                <input type="radio" name="paiement" value="Bank transfer" <?= $paiement === 'Bank transfer' ? 'checked' : '' ?>>
                <span class="ck-pay__ic"><?= icon_3d('card', 19) ?></span>
                <span class="ck-pay__label">Bank transfer</span>
                <span class="ck-pay__dot" aria-hidden="true"></span>
              </label>

              <label class="ck-pay">
                <input type="radio" name="paiement" value="Confirmation via WhatsApp" <?= $paiement === 'Confirmation via WhatsApp' ? 'checked' : '' ?>>
                <span class="ck-pay__ic"><?= icon_3d('whatsapp', 19) ?></span>
                <span class="ck-pay__label">WhatsApp</span>
                <span class="ck-pay__dot" aria-hidden="true"></span>
              </label>
            </div>
          </div>

          <div class="ck-submit">
            <button type="submit" class="btn btn--primary btn--block btn--lg">
              <span>Confirm order</span>
              <span class="ck-btn-sep" aria-hidden="true">&middot;</span>
              <span><?= money($total) ?></span>
            </button>
          </div>
        </form>

        <aside class="cart-summary ck-summary reveal is-visible">
          <div class="ck-summary__head">
            <h3>Order summary</h3>
            <span class="fd-num"><?= (int)$totalQty ?></span>
          </div>

          <div class="ck-items">
            <?php foreach ($items as $item): $p = $item['product']; ?>
              <div class="ck-item">
                <div class="ck-item__thumb">
                  <img src="<?= asset('img/products/' . $p['image']) ?>" alt="<?= h($p['name']) ?>">
                </div>
                <div class="ck-item__info">
                  <div class="ck-item__name"><?= h($p['name']) ?></div>
                  <span class="ck-item__qty">&times; <?= (int)$item['qty'] ?></span>
                </div>
                <div class="ck-item__price"><?= money($item['subtotal']) ?></div>
              </div>
            <?php endforeach; ?>
          </div>

          <div class="ck-totals">
            <div class="summary-row"><span>Subtotal</span><span><?= money($total) ?></span></div>
            <div class="summary-row"><span>Delivery</span><span class="muted">Confirmed on call</span></div>
            <div class="summary-row total"><span>Total</span><span><?= money($total) ?></span></div>
          </div>

          <a class="ck-edit-link" href="<?= page_url('panier.php') ?>">Edit cart</a>
        </aside>
      </div>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
