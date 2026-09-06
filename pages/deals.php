<?php
define('BASE', '../');
require_once __DIR__ . '/../includes/db.php';
$activePage = 'deals';
$pageTitle = 'Current Deals';

$deals = $productManager->flashSale(16);

require __DIR__ . '/../includes/header.php';
?>
<section class="page-head">
  <div class="container">
    <div class="breadcrumb"><a href="<?= home_url() ?>">Home</a> / Deals</div>
    <h1>&#9889; Flash Sale &mdash; Deals you can't miss</h1>
    <p class="muted">Grab them now before stock runs out!</p>
  </div>
</section>

<section class="section section--tight">
  <div class="container">
    <div class="flash reveal">
      <div class="flash__head">
        <div class="flash__title">
          <div class="bolt">&#9889;</div>
          <div><h3 style="margin-bottom:2px;">Flash Sale</h3><span class="muted">Limited-time offers</span></div>
        </div>
        <div class="countdown" data-countdown>
          <div><b data-h>00</b><span>Hours</span></div>
          <div><b data-m>00</b><span>Min</span></div>
          <div><b data-s>00</b><span>Sec</span></div>
        </div>
      </div>
      <div class="prod-grid">
        <?php foreach ($deals as $p): include __DIR__ . '/../includes/partials/product-card.php'; endforeach; ?>
      </div>
    </div>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
