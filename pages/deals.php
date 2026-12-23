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
    <h1><span class="promo-live-pill" data-i18n="flash_live">LIVE OFFER</span> <span data-i18n="flash_title">Flash Sale</span></h1>
    <p class="muted">Limited-time price drops on authentic hardware.</p>
  </div>
</section>

<section class="section section--tight">
  <div class="container">
    <div class="flash">
      <div class="flash__head reveal">
        <div class="flash__title">
          <div class="promo-pulse" aria-hidden="true">
            <span class="promo-pulse__ring"></span>
            <span class="promo-pulse__ring promo-pulse__ring--2"></span>
            <span class="promo-pulse__core">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                <path d="M12 3v3M12 18v3M5.6 5.6l2.1 2.1M16.3 16.3l2.1 2.1M3 12h3M18 12h3M5.6 18.4l2.1-2.1M16.3 7.7l2.1-2.1" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                <circle cx="12" cy="12" r="3.4" fill="currentColor"/>
              </svg>
            </span>
          </div>
          <div>
            <span class="promo-live-pill" data-i18n="flash_live">LIVE OFFER</span>
            <h3 style="margin:2px 0 0;" data-i18n="flash_title">Flash Sale</h3>
          </div>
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
