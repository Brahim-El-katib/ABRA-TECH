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
    <div class="breadcrumb"><a href="<?= home_url() ?>" data-i18n="nav_home">Home</a> / <span data-i18n="nav_deals">Deals</span></div>
    <h1><?= icon_3d('bolt', 32) ?> <span>Flash Sale &mdash; Deals you can't miss</span></h1>
    <p class="muted">Grab them now before stock runs out!</p>
  </div>
</section>

<section class="section section--tight">
  <div class="container">
    <div class="flash">
      <div class="flash__head reveal">
        <div class="flash__title">
          <div class="bolt"><?= icon_3d('bolt', 28) ?></div>
          <div><h3 style="margin-bottom:2px;" data-i18n="flash_title">Flash Sale</h3><span class="muted" data-i18n="flash_sub">Limited-time offers</span></div>
        </div>
        <div class="countdown" data-countdown>
          <div><b data-h>00</b><span data-i18n="time_hours">Hours</span></div>
          <div><b data-m>00</b><span data-i18n="time_min">Min</span></div>
          <div><b data-s>00</b><span data-i18n="time_sec">Sec</span></div>
        </div>
      </div>
      <div class="prod-grid">
        <?php foreach ($deals as $p): include __DIR__ . '/../includes/partials/product-card.php'; endforeach; ?>
      </div>
    </div>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
