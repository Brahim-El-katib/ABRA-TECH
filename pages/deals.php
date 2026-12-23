<?php
define('BASE', '../');
require_once __DIR__ . '/../includes/db.php';
$activePage = 'deals';
$pageTitle = 'Current Deals';

$deals = $productManager->flashSale(12);

require __DIR__ . '/../includes/header.php';
?>
<section class="page-head">
  <div class="container">
    <div class="breadcrumb"><a href="<?= home_url() ?>" data-i18n="nav_home">Home</a> / <span data-i18n="nav_deals">Deals</span></div>
    <h1><span class="promo-live-pill" data-i18n="flash_live">LIVE OFFER</span> <span data-i18n="flash_title">Flash Sale</span></h1>
    <p class="muted">Limited-time price drops on authentic hardware.</p>
  </div>
</section>

<section class="section flash-v2">
  <div class="container">
    <div class="flash-v2__head reveal">
      <div class="flash-v2__title-group">
        <div class="promo-pulse promo-pulse--sm" aria-hidden="true">
          <span class="promo-pulse__ring"></span>
          <span class="promo-pulse__ring promo-pulse__ring--2"></span>
          <span class="promo-pulse__core">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none">
              <path d="M12 3v3M12 18v3M5.6 5.6l2.1 2.1M16.3 16.3l2.1 2.1M3 12h3M18 12h3M5.6 18.4l2.1-2.1M16.3 7.7l2.1-2.1" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
              <circle cx="12" cy="12" r="3.4" fill="currentColor"/>
            </svg>
          </span>
        </div>
        <div>
          <span class="promo-live-pill" data-i18n="flash_live">LIVE OFFER</span>
          <h2 class="flash-v2__heading" data-i18n="flash_title">Flash Sale</h2>
        </div>
      </div>

      <div class="flash-timer" data-countdown aria-label="Time remaining">
        <span class="flash-timer__seg"><b data-h>00</b><i>h</i></span>
        <span class="flash-timer__sep">:</span>
        <span class="flash-timer__seg"><b data-m>00</b><i>m</i></span>
        <span class="flash-timer__sep">:</span>
        <span class="flash-timer__seg"><b data-s>00</b><i>s</i></span>
      </div>
    </div>

    <div class="deal-grid">
      <?php foreach ($deals as $p): include __DIR__ . '/../includes/partials/deal-card.php'; endforeach; ?>
    </div>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
