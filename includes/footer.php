</main>

<footer class="site-footer">
  <div class="footer-strip">
    <div class="container footer-strip__inner">
      <span class="footer-strip__msg"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M3 7h13v9H3z" stroke="currentColor" stroke-width="2"/><path d="M16 10h3l2 3v3h-5z" stroke="currentColor" stroke-width="2"/><circle cx="7.5" cy="18" r="1.6" fill="currentColor"/><circle cx="17.5" cy="18" r="1.6" fill="currentColor"/></svg> <span data-i18n="footer_strip_msg">Fast delivery all over Morocco &middot; Cash on delivery available</span></span>
      <span class="footer-strip__contact">
        <a href="tel:+<?= h(WHATSAPP_NUMBER) ?>"><svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M4 4h4l2 5-2.5 1.5a12 12 0 0 0 6 6L15 14l5 2v4a2 2 0 0 1-2 2C9.5 22 2 14.5 2 6a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg> <?= h(CONTACT_PHONE_DISPLAY) ?></a>
        <span class="dot">&bull;</span>
        <span><svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M12 21s7-6.3 7-12a7 7 0 1 0-14 0c0 5.7 7 12 7 12Z" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="9" r="2.4" stroke="currentColor" stroke-width="1.7"/></svg> <?= h(CONTACT_ADDRESS) ?></span>
      </span>
    </div>
  </div>

  <div class="container footer__grid">
    <div class="footer__col footer__brand">
      <img src="<?= asset('img/logo/ABRA-TECH-logo.svg') ?>" alt="ABRA TECH" class="footer__logo">
      <p data-i18n="footer_about">ABRA TECH sells laptops, monitors, Smart TVs, desktop PCs, smart watches, consoles and accessories — brand new, with warranty, delivered all over Morocco.</p>
      <div class="socials">
        <a href="https://wa.me/<?= h(WHATSAPP_NUMBER) ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5.1-1.3A10 10 0 1 0 12 2Zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2Zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1-.2.2-.7.8-.8.9-.2.2-.3.2-.5.1-.2-.1-1-.4-2-1.2-.7-.6-1.2-1.4-1.4-1.6-.1-.2 0-.4.1-.5l.4-.5c.1-.2.2-.3.2-.4.1-.2 0-.3 0-.5s-.6-1.5-.9-2c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.3.3-1 1-1 2.4s1 2.8 1.2 3c.1.2 2 3 4.8 4.3.7.3 1.2.5 1.6.6.7.2 1.3.2 1.8.1.5-.1 1.5-.6 1.8-1.2.2-.6.2-1.1.1-1.2-.1-.2-.3-.2-.5-.3Z"/></svg></a>
        <a href="mailto:<?= h(CONTACT_EMAIL) ?>" aria-label="Email"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="2"/><path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
        <a href="#" target="_blank" rel="noopener" aria-label="Instagram"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"><rect x="3" y="3" width="18" height="18" rx="5" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4.2" stroke="currentColor" stroke-width="2"/><circle cx="17.3" cy="6.7" r="1.1" fill="currentColor"/></svg></a>
        <a href="#" target="_blank" rel="noopener" aria-label="Facebook"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M14 9h3V5h-3c-2.2 0-4 1.8-4 4v2H7v4h3v6h4v-6h3l1-4h-4V9c0-.6.4-1 1-1Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg></a>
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
      <p>Join us to get our offers and new arrivals first.</p>
      <form class="newsletter-form" action="<?= page_url('newsletter.php') ?>" method="post">
        <input type="email" name="email" data-i18n-placeholder="newsletter_placeholder" placeholder="Your email" required>
        <button type="submit" class="btn btn--primary" data-i18n="newsletter_cta">Subscribe</button>
      </form>
      <div class="footer__contact">
        <p><svg width="15" height="15" viewBox="0 0 24 24" fill="none"><path d="M4 4h4l2 5-2.5 1.5a12 12 0 0 0 6 6L15 14l5 2v4a2 2 0 0 1-2 2C9.5 22 2 14.5 2 6a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg> <a href="tel:+<?= h(WHATSAPP_NUMBER) ?>"><?= h(CONTACT_PHONE_DISPLAY) ?></a></p>
        <p><svg width="15" height="15" viewBox="0 0 24 24" fill="none"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.7"/><path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg> <a href="mailto:<?= h(CONTACT_EMAIL) ?>"><?= h(CONTACT_EMAIL) ?></a></p>
        <p><svg width="15" height="15" viewBox="0 0 24 24" fill="none"><path d="M12 21s7-6.3 7-12a7 7 0 1 0-14 0c0 5.7 7 12 7 12Z" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="9" r="2.4" stroke="currentColor" stroke-width="1.7"/></svg> <?= h(CONTACT_ADDRESS) ?></p>
      </div>
    </div>
  </div>

  <div class="footer__bottom">
    <div class="container footer__bottom-inner">
      <span>&copy; <?= date('Y') ?> ABRA TECH — <span data-i18n="footer_rights">All rights reserved.</span></span>
    </div>
  </div>
</footer>

<a class="whatsapp-float" href="https://wa.me/<?= h(WHATSAPP_NUMBER) ?>" target="_blank" rel="noopener" aria-label="WhatsApp">
  <svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5.1-1.3A10 10 0 1 0 12 2Zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2Zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1-.2.2-.7.8-.8.9-.2.2-.3.2-.5.1-.2-.1-1-.4-2-1.2-.7-.6-1.2-1.4-1.4-1.6-.1-.2 0-.4.1-.5l.4-.5c.1-.2.2-.3.2-.4.1-.2 0-.3 0-.5s-.6-1.5-.9-2c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.3.3-1 1-1 2.4s1 2.8 1.2 3c.1.2 2 3 4.8 4.3.7.3 1.2.5 1.6.6.7.2 1.3.2 1.8.1.5-.1 1.5-.6 1.8-1.2.2-.6.2-1.1.1-1.2-.1-.2-.3-.2-.5-.3Z"/></svg>
</a>

<script src="<?= asset('js/i18n.js') ?>" defer></script>
<script src="<?= asset('js/main.js') ?>" defer></script>
</body>
</html>
