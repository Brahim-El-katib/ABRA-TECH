</main>

<?php
$isHomePage = ($activePage ?? '') === 'home';
$socialLinksHtml = '
  <a class="social-pill social-pill--ig" href="https://instagram.com" target="_blank" rel="noopener" aria-label="Instagram" title="Instagram">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5" stroke="currentColor" stroke-width="1.9"/><circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.9"/><circle cx="17.2" cy="6.8" r="1.2" fill="currentColor"/></svg>
    <span>Instagram</span>
  </a>
  <a class="social-pill social-pill--gh" href="https://github.com/Brahim-El-katib" target="_blank" rel="noopener" aria-label="GitHub" title="GitHub">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 2.2A9.8 9.8 0 0 0 8.9 21.3c.5.1.7-.2.7-.5v-1.8c-2.7.6-3.3-1.2-3.3-1.2-.4-1.1-1.1-1.4-1.1-1.4-.9-.6.1-.6.1-.6 1 .1 1.5 1 1.5 1 .9 1.5 2.3 1.1 2.9.8.1-.6.3-1.1.6-1.3-2.2-.3-4.5-1.1-4.5-4.9 0-1.1.4-2 1-2.7-.1-.3-.4-1.3.1-2.6 0 0 .8-.3 2.7 1a9.4 9.4 0 0 1 5 0c1.9-1.3 2.7-1 2.7-1 .5 1.3.2 2.3.1 2.6.6.7 1 1.6 1 2.7 0 3.8-2.3 4.6-4.5 4.9.4.3.7.9.7 1.9v2.7c0 .3.2.6.7.5A9.8 9.8 0 0 0 12 2.2Z" fill="currentColor"/></svg>
    <span>GitHub</span>
  </a>
  <a class="social-pill social-pill--mail" href="mailto:' . h(CONTACT_EMAIL) . '" aria-label="Email" title="Email">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2.5" stroke="currentColor" stroke-width="1.9"/><path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/></svg>
    <span>Email</span>
  </a>
  <a class="social-pill social-pill--in" href="https://www.linkedin.com" target="_blank" rel="noopener" aria-label="LinkedIn" title="LinkedIn">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="3.5" stroke="currentColor" stroke-width="1.9"/><path d="M8 10.5V16.5M8 7.6v.01M12 16.5v-3.4a2.2 2.2 0 0 1 4.4 0v3.4M12 10.5v6" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/></svg>
    <span>LinkedIn</span>
  </a>
';
?>

<footer class="site-footer">
  <div class="container">
    <div class="footer__grid <?= $isHomePage ? 'footer__grid--home' : '' ?>">
      <div class="footer__col footer__brand">
        <a class="brand" href="<?= home_url() ?>" style="margin-bottom:14px;" aria-label="ABRATECH Home">
          <span class="brand__chip">
            <svg viewBox="0 0 64 64" width="100%" height="100%" aria-hidden="true">
              <defs>
                <linearGradient id="ftrChipGrad" x1="8" y1="6" x2="56" y2="58" gradientUnits="userSpaceOnUse">
                  <stop offset="0" stop-color="#FFC15E"/>
                  <stop offset="0.52" stop-color="#FF8A1E"/>
                  <stop offset="1" stop-color="#EA6100"/>
                </linearGradient>
              </defs>
              <circle cx="32" cy="32" r="32" fill="url(#ftrChipGrad)"/>
              <g fill="none" stroke="#110B04" stroke-width="4.4" stroke-linecap="round" stroke-linejoin="round">
                <rect x="20" y="20" width="24" height="24" rx="5.5"/>
                <path d="M27 12v8M37 12v8M27 44v8M37 44v8M12 27h8M12 37h8M44 27h8M44 37h8"/>
              </g>
              <rect x="27" y="27" width="10" height="10" rx="2.2" fill="#110B04"/>
            </svg>
          </span>
          <span class="brand__word">ABRA<em>TECH</em></span>
        </a>
        <p data-i18n="footer_about_clean">Curated laptops, consoles, OLED displays, and pro accessories — crafted for performance and clean design.</p>
        <?php if (!$isHomePage): ?>
        <div class="footer-socials" aria-label="Social links">
          <?= $socialLinksHtml ?>
        </div>
        <?php endif; ?>
      </div>

      <div class="footer__col">
        <h4 data-i18n="footer_links">Explore</h4>
        <ul>
          <li><a data-i18n="nav_home" href="<?= home_url() ?>">Home</a></li>
          <li><a data-i18n="nav_products" href="<?= page_url('categorie.php') ?>">Products</a></li>
          <li><a data-i18n="nav_categories" href="<?= page_url('categories.php') ?>">Categories</a></li>
          <li><a data-i18n="nav_deals" href="<?= page_url('deals.php') ?>">Deals</a></li>
          <li><a data-i18n="nav_about" href="<?= page_url('about.php') ?>">About</a></li>
          <li><a data-i18n="nav_reviews" href="<?= page_url('reviews.php') ?>">Reviews</a></li>
          <li><a data-i18n="nav_contact" href="<?= page_url('contact.php') ?>">Contact</a></li>
        </ul>
      </div>

      <div class="footer__col">
        <h4 data-i18n="footer_categories">Categories</h4>
        <ul>
          <li><a href="<?= category_url('laptops') ?>">Laptops</a></li>
          <li><a href="<?= category_url('monitors') ?>">Monitors</a></li>
          <li><a href="<?= category_url('smart-tvs') ?>">Smart TVs</a></li>
          <li><a href="<?= category_url('desktop-pcs') ?>">Desktop PCs</a></li>
          <li><a href="<?= category_url('smart-watches') ?>">Smart Watches</a></li>
          <li><a href="<?= category_url('gaming-consoles') ?>">Gaming Consoles</a></li>
          <li><a href="<?= category_url('accessories') ?>">Accessories</a></li>
          <li><a href="<?= category_url('gaming-chairs') ?>">Gaming Chairs</a></li>
        </ul>
      </div>
    </div>
  </div>

  <div class="footer__bottom">
    <div class="container footer__bottom-inner">
      <span>&copy; <?= date('Y') ?> <strong>ABRATECH</strong> &mdash; <span data-i18n="footer_rights">All rights reserved.</span></span>
    </div>
  </div>
</footer>

<?php if ($isHomePage): ?>
<a class="whatsapp-float" href="https://wa.me/<?= h(WHATSAPP_NUMBER) ?>" target="_blank" rel="noopener" aria-label="Chat with ABRA TECH on WhatsApp">
  <?= icon_3d('whatsapp', 54) ?>
</a>
<?php endif; ?>

<script src="<?= asset('js/i18n.js') ?>?v=20" defer></script>
<script src="<?= asset('js/main.js') ?>?v=20" defer></script>
</body>
</html>
