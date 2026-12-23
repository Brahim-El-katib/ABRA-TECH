<p align="center">
  <img src="assets/img/logo/ABRA-TECH-logo.svg" alt="ABRA TECH Logo" width="240" />
</p>

<h1 align="center">ABRA TECH — E-Commerce Store & UI/UX Portfolio</h1>

<p align="center">
  <strong>Modern tech e-commerce storefront &amp; custom visual design showcase built for the Moroccan market.</strong>
</p>

<p align="center">
  <a href="https://abratech.rf.gd/" target="_blank">
    <img src="https://img.shields.io/badge/Live_Demo-abratech.rf.gd-FF6B00?style=for-the-badge&logo=googlechrome&logoColor=white" alt="Live Demo" />
  </a>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8+-777BB4?style=flat-square&logo=php&logoColor=white" alt="PHP 8+" />
  <img src="https://img.shields.io/badge/JavaScript-ES6+-F7DF1E?style=flat-square&logo=javascript&logoColor=black" alt="JavaScript" />
  <img src="https://img.shields.io/badge/CSS3-Custom_UI%2FUX-1572B6?style=flat-square&logo=css3&logoColor=white" alt="CSS3" />
  <img src="https://img.shields.io/badge/HTML5-Semantic-E34F26?style=flat-square&logo=html5&logoColor=white" alt="HTML5" />
  <img src="https://img.shields.io/badge/Data-JSON_Catalog-000000?style=flat-square&logo=json&logoColor=white" alt="JSON" />
  <img src="https://img.shields.io/badge/i18n-EN%20%7C%20FR-0A7EA4?style=flat-square" alt="EN/FR" />
  <img src="https://img.shields.io/badge/Theme-Dark%20%26%20Light-111827?style=flat-square" alt="Dark & Light" />
</p>

---

## Overview

**ABRA TECH** (*"The Future of Technology"*) is a full-stack demo e-commerce storefront and design portfolio featuring **80+ curated tech products** across **8 categories** — laptops, desktop PCs, monitors, Smart TVs, smart watches, gaming consoles, gaming chairs, and accessories.

Every visual asset, hero composition, category banner, SVG brand mark, and micro-interaction was custom-crafted for a crisp, modern dark-first shopping experience.

---

## Key Features

- **Custom UI/UX & Brand Design**:
  - Original SVG brand identity (`ABRA-TECH-logo.svg` & app icon).
  - Animated hero podium with layered floating hardware visuals, ambient glows, and speedlines.
  - Responsive gradient category banners with lazy-loaded product photography.
  - Persistent **Dark / Light theme toggle** stored in `localStorage`.
- **Full E-Commerce Experience (No Login Required)**:
  - **80 products** &amp; **8 categories** loaded cleanly from a structured JSON catalog (`data/products.json`).
  - Live product search, category filtering, and dedicated product detail pages.
  - **Flash Sale** showcase with live JavaScript countdown timer (`deals.php`).
  - Session-based shopping cart (`CartManager`) with real-time stock validation &amp; quantity limits.
  - Flexible checkout flow (`checkout.php`): **Cash on Delivery**, **Bank Transfer**, and **WhatsApp order confirmation**.
  - Customer reviews, contact form, and newsletter subscription.
- **Bilingual Storefront (EN / FR)**:
  - Instant client-side language switching via `assets/js/i18n.js` with persistent preference.
- **Clean Object-Oriented PHP 8+ Architecture**:
  - Modular classes: `Database`, `ProductManager`, `CartManager`, and `SessionManager`.
  - Built-in safeguards: strict filename allowlist, HTML tag stripping, CSV formula-injection protection, and `.htaccess` denial on `data/`.

---

## Tech Stack

- **Backend**: PHP 8+ (OOP architecture, session cart, flat-file persistence)
- **Frontend**: HTML5, custom CSS3 (`style.css` design tokens, animations, responsive grid), Vanilla JavaScript (ES6+)
- **Data Layer**: JSON product catalog (`data/products.json`) + protected CSV/TXT form storage
- **Design**: Custom SVG logo, 8 category banners, 5 hero renders, 80 product visuals, `Sora` &amp; `Plus Jakarta Sans` typography

---

## Project Structure

```text
ABRA-TECH-/
├── index.php                  # Storefront home (hero, categories, flash sale, featured)
├── pages/
│   ├── categorie.php          # Product catalog, search & category filtering
│   ├── categories.php         # All categories overview
│   ├── produit.php            # Product detail page
│   ├── deals.php              # Flash sale & discounted deals
│   ├── panier.php             # Session-based shopping cart
│   ├── checkout.php           # Order checkout (COD, bank transfer, WhatsApp)
│   ├── reviews.php            # Customer reviews
│   ├── contact.php            # Contact form
│   └── newsletter.php         # Newsletter signup
├── includes/
│   ├── classes/
│   │   ├── CartManager.php    # Guest shopping cart logic
│   │   ├── Database.php       # Safe JSON/CSV/TXT data access layer
│   │   ├── ProductManager.php # Catalog queries, filters & sorting
│   │   └── SessionManager.php # Session & flash message wrapper
│   ├── partials/
│   │   └── product-card.php   # Reusable product card component
│   ├── header.php             # Navigation, search, theme & language switcher
│   ├── footer.php             # Store footer & newsletter bar
│   ├── functions.php          # Escaping, URL & formatting helpers
│   └── 404.php                # Custom error page
├── data/
│   ├── .htaccess              # Blocks direct web access to data files
│   ├── config.php             # Store metadata (name, tagline, currency, contact)
│   └── products.json          # 80-product structured catalog
└── assets/
    ├── css/style.css          # Custom UI/UX stylesheet (Dark & Light themes)
    ├── js/main.js             # Countdown, nav toggle, theme & scroll animations
    ├── js/i18n.js             # EN / FR translation engine
    └── img/                   # Logo, hero visuals, category banners & 80 product images
```

---

## Getting Started

### Prerequisites
- PHP 8.0+ (or XAMPP / Laragon / Apache)

### Run Locally
1. Clone the repository:
   ```bash
   git clone https://github.com/Brahim-El-katib/ABRA-TECH-.git
   cd ABRA-TECH-
   ```
2. Create your local bootstrap file `includes/db.php` (ignored by Git) to load `data/config.php`, `includes/functions.php`, and instantiate `SessionManager`, `Database`, `ProductManager`, and `CartManager`.
3. Start the built-in PHP server:
   ```bash
   php -S localhost:8000
   ```
4. Open `http://localhost:8000` in your browser.

---

## Security & Privacy Notes

- Runtime customer data (`data/commandes.csv`, `data/messages.txt`, `data/newsletter.txt`) and `includes/db.php` are excluded via `.gitignore`.
- `data/.htaccess` blocks direct HTTP access on Apache servers.
- Order exports sanitize CSV values against formula injection (`=`, `+`, `-`, `@`).

---

## Author

**Brahim El Katib** — Full-Stack Developer &amp; UI/UX Designer  
GitHub: [@Brahim-El-katib](https://github.com/Brahim-El-katib)
