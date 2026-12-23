</main>

<footer class="site-footer">
  <div class="footer-strip">
    <div class="container footer-strip__inner">
      <span class="footer-strip__msg"><?= icon_3d('truck', 18) ?> <span data-i18n="footer_strip_msg">Fast delivery all over Morocco &middot; Cash on delivery available</span></span>
      <span class="footer-strip__contact">
        <a href="tel:+<?= h(WHATSAPP_NUMBER) ?>"><?= icon_3d('phone', 16) ?> <?= h(CONTACT_PHONE_DISPLAY) ?></a>
        <span class="dot">&bull;</span>
        <span><?= icon_3d('pin', 16) ?> <?= h(CONTACT_ADDRESS) ?></span>
      </span>
    </div>
  </div>

  <div class="container footer__grid">
    <div class="footer__col footer__brand">
      <a class="brand" href="<?= home_url() ?>" style="margin-bottom:14px;">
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
      <p data-i18n="footer_about">ABRA TECH sells laptops, monitors, Smart TVs, desktop PCs, smart watches, consoles and accessories — brand new, with warranty, delivered all over Morocco.</p>
      <div class="socials">
        <a href="https://wa.me/<?= h(WHATSAPP_NUMBER) ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><?= icon_3d('whatsapp', 20) ?></a>
        <a href="mailto:<?= h(CONTACT_EMAIL) ?>" aria-label="Email"><?= icon_3d('mail', 19) ?></a>
        <a href="https://instagram.com" target="_blank" rel="noopener" aria-label="Instagram"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4.2" stroke="currentColor" stroke-width="2"/><circle cx="17.3" cy="6.7" r="1.2" fill="currentColor"/></svg></a>
        <a href="https://facebook.com" target="_blank" rel="noopener" aria-label="Facebook"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M14 9h3V5h-3c-2.2 0-4 1.8-4 4v2H7v4h3v6h4v-6h3l1-4h-4V9c0-.6.4-1 1-1Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg></a>
      </div>
    </div>

    <div class="footer__col">
      <h4 data-i18n="footer_links">Quick links</h4>
      <ul>
        <li><a data-i18n="nav_home" href="<?= home_url() ?>">Home</a></li>
        <li><a href="<?= page_url('categorie.php') ?>">All products</a></li>
        <li><a data-i18n="nav_deals" href="<?= page_url('deals.php') ?>">Current deals</a></li>
        <li><a href="<?= page_url('reviews.php') ?>">Customer reviews</a></li>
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

    <div class="footer__col">
      <h4 data-i18n="footer_newsletter">Newsletter</h4>
      <p data-i18n="newsletter_lead">Subscribe to get new arrivals and exclusive promos.</p>
      <form class="newsletter-form" action="<?= page_url('newsletter.php') ?>" method="post">
        <input type="email" name="email" data-i18n-placeholder="newsletter_placeholder" placeholder="Your email" required>
        <button type="submit" class="btn btn--primary btn--sm" data-i18n="newsletter_cta">Subscribe</button>
      </form>
      <div class="footer__contact">
        <p><?= icon_3d('phone', 18) ?> <a href="tel:+<?= h(WHATSAPP_NUMBER) ?>"><?= h(CONTACT_PHONE_DISPLAY) ?></a></p>
        <p><?= icon_3d('mail', 18) ?> <a href="mailto:<?= h(CONTACT_EMAIL) ?>"><?= h(CONTACT_EMAIL) ?></a></p>
        <p><?= icon_3d('pin', 18) ?> <?= h(CONTACT_ADDRESS) ?></p>
      </div>
    </div>
  </div>

  <div class="footer__bottom">
    <div class="container footer__bottom-inner">
      <span>&copy; <?= date('Y') ?> ABRA TECH — <span data-i18n="footer_rights">All rights reserved.</span></span>
      <span class="muted">Agadir &middot; Casablanca &middot; Rabat &middot; Marrakech &middot; Tanger</span>
    </div>
  </div>
</footer>

<a class="whatsapp-float" href="https://wa.me/<?= h(WHATSAPP_NUMBER) ?>" target="_blank" rel="noopener" aria-label="Chat with ABRA TECH on WhatsApp">
  <?= icon_3d('whatsapp', 54) ?>
</a>

<script src="<?= asset('js/i18n.js') ?>" defer></script>
<script src="<?= asset('js/main.js') ?>" defer></script>
</body>
</html>
