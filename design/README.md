# ABRA TECH — Signature Golden-Frame Product Poster System

This folder holds the unified **ABRA TECH Signature Product Poster** design system — generating consistent, crisp **`1000 × 700` (`10:7`)** posters across **all 80 catalog products**.

## Design Principles
- **Signature ABRA TECH Identity:** Iconic golden-yellow / amber gradient outer frame wrapping a sleek rounded obsidian card (`#161a24` → `#090b10`) with the sweeping orange bottom arc — harmonizing cleanly across both Dark Mode and Light Mode.
- **Big, Readable Product Specs:** Bold `2×2` spec tiles with crisp category-accurate SVG icons (zero wrong OS icons, zero overlapping text).
- **Minimal Icon-Only Mark:** Top-left orange microchip circle icon (`brand-icon.svg`) — no wordmark clutter.
- **Zero Duplicate Pricing:** Price and `-XX%` discount live exclusively in live HTML cards right below the poster.
- **Zero Clipping & Zero Sidebars:** Every single poster across all 80 products shares the exact `1000 × 700` (`10:7`) ratio.

## Folder Structure
```
design/
├── README.md              # This design-system guide
├── brand-icon.svg         # Minimal ABRA TECH orange microchip mark
├── poster-template.html   # Signature 1000x700 golden-frame HTML/CSS/SVG template
├── generate_posters.py    # Automated headless Chrome -> WebP batch generator (80/80)
└── source-cutouts/        # Local official manufacturer cutouts (gitignored)
```

## Usage
```bash
# Render all 80 unified signature posters
python design/generate_posters.py

# Render specific product IDs only
python design/generate_posters.py --ids 12,24,58,61
```
Output posters are saved directly to `assets/img/products/*.webp` as lightweight WebP files (~25–65 KB each).
