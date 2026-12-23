# ABRA TECH — Editorial Product Poster System

This folder holds the reusable **ABRA TECH Editorial Product Poster** design system — replacing legacy bordered spec-sheet cards with unified, borderless **`1000 × 700` (`10:7`)** hardware showcase posters.

## Design Principles
- **Zero clipping & zero sidebars:** Every generated poster shares the exact `10:7` aspect ratio used by `.deal-card__media`, `.product-card__media`, and `.product-detail__media` across the storefront.
- **Minimal icon-only brand mark:** Only the signature orange microchip icon (`brand-icon.svg`) sits in the corner — no text wordmark clutter.
- **No duplicate pricing:** Prices and discount badges live exclusively in live HTML cards below the poster.
- **Authentic specs & icons:** Specs are pulled dynamically from `data/products.json` with category-accurate inline SVG icons (no wrong OS icons).
- **Dual themes included:** `dark` obsidian studio (default — harmonizes across both Dark and Light storefront modes) and `cream` warm editorial.

## Folder Structure
```
design/
├── README.md              # This design-system guide
├── brand-icon.svg         # Minimal ABRA TECH orange microchip mark
├── poster-template.html   # Reusable 1000x700 HTML/CSS/SVG poster template
├── generate_posters.py    # Automated headless Chrome -> WebP batch generator
└── source-cutouts/        # Verified official transparent manufacturer PNG/WebP cutouts
```

## Usage
```bash
# Render all mapped posters in default Dark Obsidian Studio theme
python design/generate_posters.py

# Render warm Cream Editorial variant
python design/generate_posters.py --theme cream

# Render specific product IDs only
python design/generate_posters.py --ids 24,27,61,23,25,73
```
Output posters are saved directly to `assets/img/products/*.webp` as lightweight WebP files (~25–65 KB each).
