/*!
 * ABRA TECH — lightweight i18n layer.
 * Default language: English. Switchable to French.
 */
(function () {
  'use strict';

  var DICT = {
    en: {
      nav_home: 'Home', nav_products: 'Products', nav_categories: 'Categories',
      nav_deals: 'Deals', nav_reviews: 'Reviews', nav_contact: 'Contact', nav_about: 'About', nav_newsletter: 'Newsletter',
      search_placeholder: 'Search laptops, PS5, monitors, watches...', cart_label: 'Cart',
      search_quick: 'Popular:', search_btn: 'Search',
      theme_toggle: 'Light / dark mode',
      intro_subtitle: 'The Future of Technology', intro_skip: 'Skip', intro_replay: 'Play intro',
      hero_eyebrow: 'ABRA TECH · Flagship Showcase',
      hero_title_1: 'Next-Gen Tech,', hero_title_2: 'Built for Morocco.',
      hero_lead: 'Laptops, monitors, Smart TVs, desktop PCs, smart watches, consoles and accessories — genuine products, 1-year warranty, fast delivery all over Morocco.',
      hero_cta_shop: 'Add to cart', hero_cta_view: 'View details', hero_cta_deals: 'Flash Sale',
      hero_explore: 'Explore product', hero_browse: 'Browse store',
      hero_stat_products: 'Products', hero_stat_rating: 'Average rating', hero_stat_delivery: 'Delivery',
      hero_spec_warranty: '1 Year Warranty', hero_spec_warranty_sub: 'Official ABRA TECH',
      hero_spec_delivery: '24/48h Delivery', hero_spec_delivery_sub: 'All over Morocco',
      hero_spec_rating: '4.8 / 5 Rating', hero_spec_rating_sub: '1,200+ happy clients',
      hero_spec_flash: 'Flash Offers', hero_spec_flash_sub: 'Up to 25% off',
      cat_eyebrow: 'Categories', cat_title: 'Browse by Category', cat_seeall: 'See all categories',
      cat_page_title: 'Browse all categories', cat_page_lead: 'From laptops to accessories, find what you need at ABRA TECH.',
      featured_eyebrow: 'Selection', featured_title: 'Most popular', see_all: 'See all',
      flash_eyebrow: 'Flash Sale', flash_title: 'Flash Sale', flash_sub: 'Limited-time offers', flash_live: 'LIVE OFFER', deals_seeall: 'See all deals', deals_lead: 'Limited-time price drops on authentic hardware.',
      time_hours: 'Hours', time_min: 'Min', time_sec: 'Sec',
      reviews_eyebrow: 'Customer reviews', reviews_title: 'What our customers say', reviews_seeall: 'See all reviews',
      verified_customer: 'Verified customer',
      trust_delivery_title: 'Fast delivery', trust_delivery_sub: 'All over Morocco',
      trust_warranty_title: 'Official warranty', trust_warranty_sub: 'On every product',
      trust_pay_title: 'Flexible payment', trust_pay_sub: 'Cash on delivery, transfer, WhatsApp',
      trust_support_title: 'WhatsApp support', trust_support_sub: 'Fast replies, every day',
      about_eyebrow: 'About ABRA TECH',
      about_title: 'Curated Technology. Zero Compromise.',
      about_lead: 'We handpick authentic laptops, gaming setups, OLED displays, smart watches, and pro peripherals — delivering clean design, honest pricing, and direct human guidance from Agadir to every city in Morocco.',
      about_signature: 'ABRA TECH Studio', about_location: 'Agadir, Morocco',
      about_stat_products: 'Curated Products', about_stat_clients: 'Satisfied Clients', about_stat_rating: 'Customer Rating',
      about_learn_more: 'Read our story',
      about_page_title: 'About ABRA TECH',
      about_page_lead: 'Curated technology, honest pricing, and crafted digital experience from Agadir to all of Morocco.',
      about_p1_title: 'Authentic Selection', about_p1_desc: 'Every laptop, console, display, and peripheral is carefully sourced and verified before reaching your setup.',
      about_p2_title: 'Transparent Pricing', about_p2_desc: 'Clear MAD pricing with real discounts and honest comparisons — zero hidden fees, zero inflated hype.',
      about_p3_title: 'Human Guidance', about_p3_desc: 'Real tech advice when choosing your PC, monitor, or console so every dirham goes toward the right hardware.',
      about_cta_title: 'Ready to upgrade your setup?',
      footer_about_clean: 'Curated laptops, consoles, OLED displays, and pro accessories — crafted for performance and clean design.',
      connect_label: 'Connect with ABRATECH',
      newsletter_title: 'Be the first to know about our offers',
      newsletter_lead: 'Subscribe to get new arrivals and exclusive promos.',
      newsletter_cta: 'Subscribe', newsletter_placeholder: 'Your email',
      footer_about: 'ABRA TECH sells laptops, monitors, Smart TVs, desktop PCs, smart watches, consoles and accessories — brand new, with warranty, delivered all over Morocco.',
      footer_links: 'Quick links', footer_categories: 'Categories', footer_newsletter: 'Newsletter',
      footer_rights: 'All rights reserved.',
      footer_strip_msg: 'Fast delivery all over Morocco · Cash on delivery available',
      add_to_cart: 'Add to cart', add_short: 'Add', view_product: 'View', order_whatsapp: 'Order directly via WhatsApp',
      in_stock: 'In stock', out_of_stock: 'Out of stock',
      contact_address: 'Address', contact_name: 'Full name *', contact_send: 'Send message', contact_hours: 'Hours',
      contact_hours_val: 'Monday – Saturday: 9am – 7pm',
      cart_update: 'Update', cart_clear: 'Clear cart', cart_remove: 'Remove item',
      filters_btn: 'Filters', filters_title: 'Filters', filters_apply: 'Apply filters', filters_reset: 'Reset', filters_clear_all: 'Clear all', products_found: 'items available', results_label: 'items',
    },
    fr: {
      nav_home: 'Accueil', nav_products: 'Produits', nav_categories: 'Catégories',
      nav_deals: 'Promos', nav_reviews: 'Avis', nav_contact: 'Contact', nav_about: 'À propos', nav_newsletter: 'Newsletter',
      search_placeholder: 'Chercher un laptop, PS5, écran, montre...', cart_label: 'Panier',
      search_quick: 'Populaires :', search_btn: 'Chercher',
      theme_toggle: 'Mode clair / sombre',
      intro_subtitle: 'Le Futur de la Technologie', intro_skip: 'Passer', intro_replay: "Lire l'intro",
      hero_eyebrow: 'ABRA TECH · Sélection Phare',
      hero_title_1: 'La tech nouvelle génération,', hero_title_2: 'livrée chez vous.',
      hero_lead: 'Laptops, écrans, Smart TV, PC de bureau, montres connectées, consoles et accessoires — produits authentiques, garantie 1 an, livraison rapide partout au Maroc.',
      hero_cta_shop: 'Ajouter au panier', hero_cta_view: 'Voir le produit', hero_cta_deals: 'Flash Sale',
      hero_explore: 'Découvrir le produit', hero_browse: 'Voir la boutique',
      hero_stat_products: 'Produits', hero_stat_rating: 'Note moyenne', hero_stat_delivery: 'Livraison',
      hero_spec_warranty: 'Garantie 1 An', hero_spec_warranty_sub: 'Officielle ABRA TECH',
      hero_spec_delivery: 'Livraison 24/48h', hero_spec_delivery_sub: 'Partout au Maroc',
      hero_spec_rating: 'Note 4.8 / 5', hero_spec_rating_sub: '1 200+ clients ravis',
      hero_spec_flash: 'Offres Flash', hero_spec_flash_sub: "Jusqu'à -25%",
      cat_eyebrow: 'Catégories', cat_title: 'Parcourir par catégorie', cat_seeall: 'Voir toutes les catégories',
      cat_page_title: 'Toutes les catégories', cat_page_lead: "Des laptops aux accessoires, trouvez ce qu'il vous faut chez ABRA TECH.",
      featured_eyebrow: 'Sélection', featured_title: 'Les plus populaires', see_all: 'Voir tout',
      flash_eyebrow: 'Flash Sale', flash_title: 'Flash Sale', flash_sub: 'Offres limitées dans le temps', flash_live: 'OFFRE LIVE', deals_seeall: 'Voir toutes les promos', deals_lead: 'Réductions limitées dans le temps sur du matériel authentique.',
      time_hours: 'Heures', time_min: 'Min', time_sec: 'Sec',
      reviews_eyebrow: 'Avis clients', reviews_title: 'Ce que disent nos clients', reviews_seeall: 'Voir tous les avis',
      verified_customer: 'Client vérifié',
      trust_delivery_title: 'Livraison rapide', trust_delivery_sub: 'Partout au Maroc',
      trust_warranty_title: 'Garantie officielle', trust_warranty_sub: 'Sur tous les produits',
      trust_pay_title: 'Paiement flexible', trust_pay_sub: 'Livraison, virement, WhatsApp',
      trust_support_title: 'Support WhatsApp', trust_support_sub: 'Réponse rapide, tous les jours',
      about_eyebrow: 'À propos d’ABRA TECH',
      about_title: 'La Technologie Choisie. Sans Compromis.',
      about_lead: 'Nous sélectionnons des laptops, setups gaming, écrans OLED, montres connectées et périphériques authentiques — avec un design soigné, des prix honnêtes et un accompagnement humain depuis Agadir partout au Maroc.',
      about_signature: 'ABRA TECH Studio', about_location: 'Agadir, Maroc',
      about_stat_products: 'Produits Choisis', about_stat_clients: 'Clients Satisfaits', about_stat_rating: 'Note Moyenne',
      about_learn_more: 'Découvrir notre histoire',
      about_page_title: 'À propos d’ABRA TECH',
      about_page_lead: 'Technologie sélectionnée, prix honnêtes et expérience digitale soignée depuis Agadir partout au Maroc.',
      about_p1_title: 'Sélection Authentique', about_p1_desc: 'Chaque laptop, console, écran et périphérique est choisi et vérifié avant d’intégrer votre setup.',
      about_p2_title: 'Prix Transparents', about_p2_desc: 'Des prix clairs en DH avec de vraies remises — sans frais cachés ni promesses gonflées.',
      about_p3_title: 'Accompagnement Humain', about_p3_desc: 'Des conseils réels pour choisir votre PC, écran ou console afin d’investir dans le bon matériel.',
      about_cta_title: 'Prêt à passer au niveau supérieur ?',
      footer_about_clean: 'Laptops, consoles, écrans OLED et accessoires sélectionnés — pensés pour la performance et le design.',
      connect_label: 'Retrouvez ABRATECH',
      newsletter_title: 'Soyez le premier informé de nos offres',
      newsletter_lead: 'Inscrivez-vous pour recevoir les nouveautés et les promos exclusives.',
      newsletter_cta: "S'abonner", newsletter_placeholder: 'Votre email',
      footer_about: 'ABRA TECH vend des laptops, écrans, Smart TV, PC de bureau, montres connectées, consoles et accessoires — neufs, garantis, livrés partout au Maroc.',
      footer_links: 'Liens rapides', footer_categories: 'Catégories', footer_newsletter: 'Newsletter',
      footer_rights: 'Tous droits réservés.',
      footer_strip_msg: 'Livraison rapide dans tout le Maroc · Paiement à la livraison disponible',
      add_to_cart: 'Ajouter au panier', add_short: 'Ajouter', view_product: 'Voir', order_whatsapp: 'Commander directement via WhatsApp',
      in_stock: 'En stock', out_of_stock: 'Rupture de stock',
      contact_address: 'Adresse', contact_name: 'Nom complet *', contact_send: 'Envoyer le message', contact_hours: 'Horaires',
      contact_hours_val: 'Lundi – Samedi : 9h – 19h',
      cart_update: 'Mettre à jour', cart_clear: 'Vider le panier', cart_remove: 'Supprimer',
      filters_btn: 'Filtres', filters_title: 'Filtres', filters_apply: 'Appliquer', filters_reset: 'Réinitialiser', filters_clear_all: 'Tout effacer', products_found: 'produits disponibles', results_label: 'produits',
    },
  };

  var SUPPORTED = ['en', 'fr'];

  function getLang() {
    var saved = localStorage.getItem('abratech-lang');
    return SUPPORTED.indexOf(saved) !== -1 ? saved : 'en';
  }

  function applyLang(lang) {
    if (SUPPORTED.indexOf(lang) === -1) lang = 'en';
    var dict = DICT[lang] || DICT.en;

    document.documentElement.setAttribute('lang', lang);
    document.documentElement.setAttribute('dir', 'ltr');

    document.querySelectorAll('[data-i18n]').forEach(function (el) {
      var key = el.getAttribute('data-i18n');
      if (dict[key]) el.textContent = dict[key];
    });
    document.querySelectorAll('[data-i18n-placeholder]').forEach(function (el) {
      var key = el.getAttribute('data-i18n-placeholder');
      if (dict[key]) el.setAttribute('placeholder', dict[key]);
    });
    document.querySelectorAll('[data-i18n-title]').forEach(function (el) {
      var key = el.getAttribute('data-i18n-title');
      if (dict[key]) el.setAttribute('title', dict[key]);
    });
    document.querySelectorAll('[data-lang-switch]').forEach(function (btn) {
      var active = btn.getAttribute('data-lang-switch') === lang;
      btn.classList.toggle('is-active', active);
      btn.setAttribute('aria-pressed', active ? 'true' : 'false');
    });

    localStorage.setItem('abratech-lang', lang);
  }

  document.addEventListener('DOMContentLoaded', function () {
    applyLang(getLang());
    document.querySelectorAll('[data-lang-switch]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        applyLang(btn.getAttribute('data-lang-switch'));
      });
    });
  });

  window.ABRATECH_I18N = { applyLang: applyLang, getLang: getLang, dict: DICT };
})();
