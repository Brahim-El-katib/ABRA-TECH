<?php
define('BASE', '../');
require_once __DIR__ . '/../includes/db.php';
$activePage = 'about';
$pageTitle = 'About';

require __DIR__ . '/../includes/header.php';
?>
<section class="page-head">
  <div class="container">
    <div class="breadcrumb"><a href="<?= home_url() ?>" data-i18n="nav_home">Home</a> / <span data-i18n="nav_about">About</span></div>
    <h1 data-i18n="about_page_title">About ABRA TECH</h1>
    <p class="muted" data-i18n="about_page_lead">Curated technology, honest pricing, and crafted digital experience from Agadir to all of Morocco.</p>
  </div>
</section>

<section class="section about-section">
  <div class="container">
    <div class="about-card reveal">
      <div class="about-card__watermark" aria-hidden="true">
        <svg viewBox="0 0 120 120" fill="none">
          <rect x="28" y="28" width="64" height="64" rx="14" stroke="currentColor" stroke-width="7"/>
          <rect x="46" y="46" width="28" height="28" rx="6" fill="currentColor"/>
          <path d="M44 10v18M60 10v18M76 10v18M44 92v18M60 92v18M76 92v18M10 44h18M10 60h18M10 76h18M92 44h18M92 60h18M92 76h18" stroke="currentColor" stroke-width="7" stroke-linecap="round"/>
        </svg>
      </div>

      <div class="about-card__body">
        <span class="eyebrow" data-i18n="about_eyebrow">About ABRA TECH</span>
        <h2 data-i18n="about_title">Curated Technology. Zero Compromise.</h2>
        <p class="about-card__lead" data-i18n="about_lead">We handpick authentic laptops, gaming setups, OLED displays, smart watches, and pro peripherals — delivering clean design, honest pricing, and direct human guidance from Agadir to every city in Morocco.</p>
        <div class="about-card__meta">
          <span class="about-card__chip-dot"></span>
          <b data-i18n="about_signature">ABRA TECH Studio</b>
          <span class="about-card__sep">&middot;</span>
          <span data-i18n="about_location">Agadir, Morocco</span>
        </div>
      </div>

      <div class="about-card__stats">
        <div class="about-stat"><b>80+</b><span data-i18n="about_stat_products">Curated Products</span></div>
        <div class="about-stat"><b>1,200+</b><span data-i18n="about_stat_clients">Satisfied Clients</span></div>
        <div class="about-stat"><b>4.8/5</b><span data-i18n="about_stat_rating">Customer Rating</span></div>
      </div>
    </div>

    <div class="about-pillars">
      <div class="about-pillar reveal">
        <span class="about-pillar__num">01</span>
        <h3 data-i18n="about_p1_title">Authentic Selection</h3>
        <p data-i18n="about_p1_desc">Every laptop, console, display, and peripheral is carefully sourced and verified before reaching your setup.</p>
      </div>
      <div class="about-pillar reveal">
        <span class="about-pillar__num">02</span>
        <h3 data-i18n="about_p2_title">Transparent Pricing</h3>
        <p data-i18n="about_p2_desc">Clear MAD pricing with real discounts and honest comparisons — zero hidden fees, zero inflated hype.</p>
      </div>
      <div class="about-pillar reveal">
        <span class="about-pillar__num">03</span>
        <h3 data-i18n="about_p3_title">Human Guidance</h3>
        <p data-i18n="about_p3_desc">Real tech advice when choosing your PC, monitor, or console so every dirham goes toward the right hardware.</p>
      </div>
    </div>

    <div class="about-cta reveal">
      <h2 data-i18n="about_cta_title">Ready to upgrade your setup?</h2>
      <div class="about-cta__actions">
        <a class="btn btn--primary" href="<?= page_url('categorie.php') ?>" data-i18n="hero_browse">Browse store</a>
        <a class="btn btn--ghost" href="<?= page_url('contact.php') ?>" data-i18n="nav_contact">Contact</a>
      </div>
    </div>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
