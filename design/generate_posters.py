#!/usr/bin/env python3
"""
ABRA TECH — Editorial Product Poster Generator
------------------------------------------------
Reads `data/products.json` and renders unified 1000x700 (10:7) editorial posters
inspired by clean minimalist hardware showcases (zero thick borders, zero baked-in
duplicate prices, ABRA TECH orange microchip icon only, 4 dynamic accurate specs).

Usage:
    python design/generate_posters.py              # Render all mapped posters
    python design/generate_posters.py --theme cream
    python design/generate_posters.py --ids 24,27,61,23,25
"""

import argparse
import json
import os
import shutil
import subprocess
import sys
from pathlib import Path
from PIL import Image, ImageDraw, ImageFilter

ROOT = Path(__file__).resolve().parent.parent
DESIGN = ROOT / "design"
CUTOUTS = DESIGN / "source-cutouts"
HERO = ROOT / "assets" / "img" / "hero"
PRODUCTS_OUT = ROOT / "assets" / "img" / "products"
PRODUCTS_JSON = ROOT / "data" / "products.json"
TEMPLATE_PATH = DESIGN / "poster-template.html"
BRAND_ICON = DESIGN / "brand-icon.svg"
CHROME = r"C:\Program Files\Google\Chrome\Application\chrome.exe"

# Artifacts from earlier high-res DSLR shoots (used when available locally)
ARTIFACT_DIR = Path(r"C:\Users\abrah\.gemini\antigravity\brain\c1f1883e-6f63-494b-b4be-a0134a8c4340")

# Minimal inline SVG line icons (accurate per spec — zero wrong OS icons!)
ICONS = {
    "cpu":     '<svg width="16" height="16" viewBox="0 0 24 24" fill="none"><rect x="7" y="7" width="10" height="10" rx="2" stroke="currentColor" stroke-width="2"/><path d="M9 3v4M15 3v4M9 17v4M15 17v4M3 9h4M3 15h4M17 9h4M17 15h4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>',
    "ram":     '<svg width="16" height="16" viewBox="0 0 24 24" fill="none"><rect x="3" y="7" width="18" height="9" rx="2" stroke="currentColor" stroke-width="2"/><path d="M7 16v3M12 16v3M17 16v3M7 11h2M11 11h2M15 11h2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>',
    "ssd":     '<svg width="16" height="16" viewBox="0 0 24 24" fill="none"><rect x="4" y="5" width="16" height="14" rx="2.5" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="2.5" stroke="currentColor" stroke-width="2"/></svg>',
    "display": '<svg width="16" height="16" viewBox="0 0 24 24" fill="none"><rect x="3" y="4" width="18" height="12" rx="2" stroke="currentColor" stroke-width="2"/><path d="M8 20h8M12 16v4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>',
    "hz":      '<svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M13 3 5 14h6l-1 7 9-11h-6l0-7Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>',
    "wifi":    '<svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M5 12.5a11 11 0 0 1 14 0M8.5 16a6 6 0 0 1 7 0M12 19.5h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>',
    "dpi":     '<svg width="16" height="16" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="8" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="2.5" fill="currentColor"/></svg>',
    "battery": '<svg width="16" height="16" viewBox="0 0 24 24" fill="none"><rect x="3" y="7" width="16" height="10" rx="2" stroke="currentColor" stroke-width="2"/><path d="M21 10v4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>',
    "audio":   '<svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M4 13v4a2 2 0 0 0 2 2h1v-7H6a2 2 0 0 0-2 2Zm16 0v4a2 2 0 0 1-2 2h-1v-7h1a2 2 0 0 1 2 2Z" stroke="currentColor" stroke-width="2"/><path d="M5 12a7 7 0 0 1 14 0" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>',
    "shield":  '<svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M12 3 5 6v6c0 4.5 3 8.2 7 9 4-.8 7-4.5 7-9V6l-7-3Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>',
    "water":   '<svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M12 3s6 7 6 11a6 6 0 1 1-12 0c0-4 6-11 6-11Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>',
    "ports":   '<svg width="16" height="16" viewBox="0 0 24 24" fill="none"><rect x="4" y="8" width="16" height="8" rx="2" stroke="currentColor" stroke-width="2"/><path d="M8 12h2M14 12h2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>',
    "chair":   '<svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M7 4h10v9H7V4ZM5 13h14M12 13v6M8 19h8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
    "apple":   '<svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M15.5 12.6c0-2 1.6-3 1.7-3.1-1-1.4-2.4-1.6-2.9-1.6-1.2-.1-2.4.7-3 .7-.6 0-1.6-.7-2.6-.7-1.3 0-2.6.8-3.2 2-1.4 2.4-.4 5.9 1 7.8.7.9 1.5 2 2.5 2 1 0 1.4-.6 2.6-.6 1.2 0 1.5.6 2.6.6 1.1 0 1.8-.9 2.4-1.9.8-1.1 1.1-2.2 1.1-2.2 0 0-2.2-.8-2.2-3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M13.6 6.2c.6-.7 1-1.7.9-2.7-.9 0-2 .6-2.6 1.3-.5.6-1 1.6-.9 2.6 1 .1 2-.5 2.6-1.2Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>',
    "kbd":     '<svg width="16" height="16" viewBox="0 0 24 24" fill="none"><rect x="2" y="6" width="20" height="12" rx="2" stroke="currentColor" stroke-width="2"/><path d="M6 10h2M10 10h2M14 10h2M18 10h0M7 14h10" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>',
    "layers":  '<svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="m12 3 9 5-9 5-9-5 9-5Zm-9 9 9 5 9-5" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>',
}

# Verified clean high-res product sources (cutout = transparent RGBA, photo = full studio DSLR)
# Maps product ID -> (mode, file_path)
VERIFIED_SOURCES = {
    # Laptops — 100% (12/12)
    1:  ("cutout", CUTOUTS / "hp_laptop_15_cut.png"),
    2:  ("cutout", CUTOUTS / "lenovo_ideapad_s3_clean.png"),
    3:  ("cutout", CUTOUTS / "asus_vivobook_15_cut.png"),
    4:  ("cutout", CUTOUTS / "acer_aspire_5_cut.png"),
    5:  ("cutout", CUTOUTS / "dell_inspiron_3530.png"),
    6:  ("cutout", CUTOUTS / "huawei_matebook_d16.png"),
    7:  ("cutout", CUTOUTS / "macbook_air_m2_cut.png"),
    8:  ("cutout", CUTOUTS / "hp_pavilion_x360_clean.png"),
    9:  ("cutout", CUTOUTS / "asus_tuf_f15_cut.png"),
    10: ("cutout", CUTOUTS / "lenovo_loq_clean.png"),
    11: ("cutout", CUTOUTS / "msi_cyborg_15.webp"),
    12: ("cutout", HERO / "showcase-laptop.webp"),

    # Monitors — 100% (10/10)
    13: ("cutout", CUTOUTS / "xiaomi_a22i_cut.png"),
    14: ("cutout", CUTOUTS / "samsung_s3_24.png"),
    15: ("cutout", CUTOUTS / "lg_24mr400_cut.png"),
    16: ("cutout", CUTOUTS / "aoc_24g2spae.png"),
    17: ("cutout", CUTOUTS / "benq_ex240n.png"),
    18: ("cutout", CUTOUTS / "msi_g255f.webp"),
    19: ("cutout", CUTOUTS / "aoc_q27g2e.png"),
    20: ("cutout", CUTOUTS / "lg_27gp850_cut.png"),
    21: ("cutout", HERO / "showcase-monitor.webp"),
    22: ("cutout", CUTOUTS / "benq_pd2705q.png"),

    # Smart TVs — 100% (8/8)
    23: ("cutout", CUTOUTS / "samsung_du8000_50.png"),
    24: ("cutout", CUTOUTS / "samsung_q6f_55.png"),
    25: ("cutout", CUTOUTS / "lg_ut8000_55_cut.png"),
    26: ("cutout", HERO / "showcase-tv.webp"),
    27: ("cutout", CUTOUTS / "sony_bravia3.png"),
    28: ("cutout", CUTOUTS / "sony_bravia2.png"),
    29: ("photo",  CUTOUTS / "xiaomi_tv_apro55_clean.png"),
    30: ("cutout", CUTOUTS / "tcl_c655.png"),

    # Desktop PCs — 100% (6/6)
    31: ("cutout", CUTOUTS / "hp_pro_mini_400.png"),
    32: ("cutout", CUTOUTS / "dell_optiplex_7020.png"),
    33: ("cutout", CUTOUTS / "lenovo_neo_50t_clean.png"),
    34: ("cutout", CUTOUTS / "hp_aio_24_cut.png"),
    35: ("cutout", CUTOUTS / "imac_24_m4_cut.png"),
    36: ("cutout", HERO / "showcase-pc.webp"),

    # Smart Watches — 100% (12/12)
    37: ("cutout", CUTOUTS / "redmi_watch5_cut.png"),
    38: ("cutout", CUTOUTS / "amazfit_bip5_cut.png"),
    39: ("cutout", CUTOUTS / "huawei_fit3.png"),
    40: ("cutout", CUTOUTS / "xiaomi_watch2_cut.png"),
    41: ("cutout", CUTOUTS / "galaxy_watch_fe.png"),
    42: ("cutout", CUTOUTS / "huawei_gt5.png"),
    43: ("cutout", CUTOUTS / "galaxy_watch7.png"),
    44: ("cutout", CUTOUTS / "apple_watch_se2_cut.png"),
    45: ("cutout", CUTOUTS / "amazfit_balance_cut.png"),
    46: ("cutout", CUTOUTS / "apple_watch_s10_cut.png"),
    47: ("cutout", CUTOUTS / "galaxy_watch_ultra_clean.png"),
    48: ("cutout", HERO / "showcase-watch.webp"),

    # Gaming Consoles — 100% (6/6)
    49: ("cutout", CUTOUTS / "ps4_slim_500_clean.png"),
    50: ("cutout", CUTOUTS / "ps4_slim_1tb_clean.png"),
    51: ("cutout", CUTOUTS / "ps4_pro_1tb_clean.png"),
    52: ("cutout", CUTOUTS / "ps4_pro_2pad_clean.png"),
    53: ("cutout", HERO / "showcase-ps5.webp"),
    54: ("photo",  ARTIFACT_DIR / "hero_console_1798029704077.jpg"),

    # Accessories — 100% (22/22)
    55: ("cutout", CUTOUTS / "logitech_k120.png"),
    56: ("cutout", CUTOUTS / "logitech_pebble_k380.png"),
    57: ("cutout", CUTOUTS / "logitech_mx_keys_s.png"),
    58: ("photo",  ARTIFACT_DIR / "logitech_g213_prodigy_keyboard_1798066942363.jpg"),
    59: ("cutout", HERO / "showcase-keyboard.webp"),
    60: ("cutout", CUTOUTS / "redragon_k552.png"),
    61: ("cutout", CUTOUTS / "logitech_m90_cut.png"),
    62: ("cutout", CUTOUTS / "logitech_m240.png"),
    63: ("cutout", CUTOUTS / "m171_official.png"),
    64: ("cutout", CUTOUTS / "logitech_g305.png"),
    65: ("cutout", CUTOUTS / "logitech_g502x.png"),
    66: ("photo",  CUTOUTS / "razer_dav3.webp"),
    67: ("cutout", CUTOUTS / "jbl_tune_520bt.png"),
    68: ("photo",  ARTIFACT_DIR / "soundcore_p20i_earbuds_1798066942492.jpg"),
    69: ("cutout", CUTOUTS / "samsung_buds_fe.png"),
    70: ("cutout", HERO / "showcase-headset.webp"),
    71: ("cutout", CUTOUTS / "logitech_g_pro_x.png"),
    72: ("cutout", CUTOUTS / "steelseries_nova7_clean.png"),
    73: ("cutout", CUTOUTS / "boya_m1_pro_ii_cut.png"),
    74: ("cutout", CUTOUTS / "fifine_k669b_cut.png"),
    75: ("cutout", CUTOUTS / "hyperx_solo_cut.png"),
    76: ("cutout", CUTOUTS / "logitech_yeti_orb.png"),

    # Gaming Chairs — 100% (4/4)
    77: ("cutout", HERO / "showcase-chair.webp"),
    78: ("cutout", CUTOUTS / "corsair_tc100.webp"),
    79: ("cutout", CUTOUTS / "cm_caliber_r3.png"),
    80: ("cutout", CUTOUTS / "thunderx3_tc3_cut.png"),
}

CATEGORY_META = {
    "laptops":         ("LAPTOP",  "rgba(255, 138, 30, 0.22)"),
    "monitors":        ("MONITOR", "rgba(255, 148, 48, 0.20)"),
    "smart-tvs":       ("SMART TV","rgba(56, 189, 208, 0.18)"),
    "desktop-pcs":     ("DESKTOP", "rgba(255, 112, 36, 0.22)"),
    "smart-watches":   ("WATCH",   "rgba(255, 142, 42, 0.22)"),
    "gaming-consoles": ("CONSOLE", "rgba(88, 140, 255, 0.20)"),
    "accessories":     ("GEAR",    "rgba(255, 138, 30, 0.22)"),
    "gaming-chairs":   ("CHAIR",   "rgba(255, 138, 30, 0.20)"),
}

def short(val: str, limit: int = 18) -> str:
    s = str(val or "").split(";")[0].split("/")[0].strip()
    s = s.replace("GB", "GB").replace("  ", " ")
    if len(s) > limit:
        return s[: limit - 1].rstrip() + "…"
    return s

def pick_specs(p: dict):
    cat = p.get("category_slug", "")
    sp = p.get("spec", {}) or {}
    if cat in ("laptops", "desktop-pcs"):
        os_str = str(sp.get("os", ""))
        os_ic = "apple" if "mac" in os_str.lower() or "apple" in p["brand"].lower() else "shield"
        return [
            ("Processor", short(sp.get("cpu", "—"), 17), ICONS["cpu"]),
            ("Memory",    short(sp.get("ram", "—"), 15), ICONS["ram"]),
            ("Storage",   short(sp.get("storage", "—"), 15), ICONS["ssd"]),
            ("Display" if sp.get("display") else "System",
             short(sp.get("display") or sp.get("os") or "1 Year Warranty", 16),
             ICONS["display"] if sp.get("display") else ICONS[os_ic]),
        ]
    if cat == "monitors":
        return [
            ("Size",    short(sp.get("size") or sp.get("display") or "—", 14), ICONS["display"]),
            ("Res",     short(sp.get("resolution", "—"), 14), ICONS["layers"]),
            ("Refresh", short(sp.get("refresh", "—"), 12), ICONS["hz"]),
            ("Panel",   short(sp.get("panel") or sp.get("panel_type") or "IPS", 14), ICONS["shield"]),
        ]
    if cat == "smart-tvs":
        return [
            ("Screen", short(sp.get("size") or sp.get("display") or "—", 12), ICONS["display"]),
            ("Res",    short(sp.get("resolution", "4K UHD"), 14), ICONS["layers"]),
            ("Panel",  short(sp.get("panel_type") or sp.get("panel") or "QLED", 14), ICONS["hz"]),
            ("Smart",  short(sp.get("smart", "Smart TV"), 14), ICONS["wifi"]),
        ]
    if cat == "smart-watches":
        return [
            ("Display", short(sp.get("display", "AMOLED"), 14), ICONS["display"]),
            ("Battery", short(sp.get("battery", "Multi-day"), 14), ICONS["battery"]),
            ("Water",   short(sp.get("water", "5 ATM"), 14), ICONS["water"]),
            ("Warranty","1 Year", ICONS["shield"]),
        ]
    if cat == "gaming-consoles":
        return [
            ("Storage", short(sp.get("storage_console") or sp.get("storage") or "1 TB SSD", 14), ICONS["ssd"]),
            ("Output",  short(sp.get("resolution_out", "4K 120Hz"), 14), ICONS["display"]),
            ("Control", short(sp.get("controllers", "DualSense"), 14), ICONS["dpi"]),
            ("Warranty","1 Year", ICONS["shield"]),
        ]
    if cat == "gaming-chairs":
        return [
            ("Material", short(sp.get("material", "Leatherette"), 15), ICONS["chair"]),
            ("Recline",  short(sp.get("recline", "152°"), 14), ICONS["layers"]),
            ("Support",  short(sp.get("lumbar", "Lumbar"), 14), ICONS["shield"]),
            ("Adjust",   short(sp.get("adjustability", "4D Arms"), 14), ICONS["dpi"]),
        ]
    # Accessories
    name_l = p["name"].lower()
    if "mouse" in name_l:
        return [
            ("Sensor",  short(sp.get("dpi", "Optical"), 14), ICONS["dpi"]),
            ("Connect", short(sp.get("connectivity") or sp.get("connect") or "USB", 14), ICONS["wifi"]),
            ("Type",    short(sp.get("subtype", "Mouse"), 14), ICONS["layers"]),
            ("Warranty","1 Year", ICONS["shield"]),
        ]
    if "keyboard" in name_l or "keys" in name_l or "kumara" in name_l or "prodigy" in name_l or "origins" in name_l:
        sw = str(sp.get("switch") or ("Mechanical" if ("k552" in name_l or "origins" in name_l) else "Membrane"))
        lay = "TKL 87-Key" if ("k552" in name_l or "origins" in name_l) else ("Compact" if "k380" in name_l or "pebble" in name_l else "Full-Size")
        return [
            ("Switch",  short(sw, 15), ICONS["kbd"]),
            ("Connect", short(sp.get("connectivity") or sp.get("connect") or "USB", 15), ICONS["wifi"]),
            ("Layout",  lay, ICONS["layers"]),
            ("Warranty","1 Year", ICONS["shield"]),
        ]
    return [
        ("Type",    short(sp.get("subtype", "Audio"), 14), ICONS["audio"]),
        ("Connect", short(sp.get("connectivity") or sp.get("connect") or "Bluetooth", 14), ICONS["wifi"]),
        ("Battery", short(sp.get("battery") or sp.get("driver") or "HD Sound", 14), ICONS["battery"]),
        ("Warranty","1 Year", ICONS["shield"]),
    ]

def make_tagline(p: dict) -> str:
    use = (p.get("target") or p.get("use") or p.get("category") or "").split(",")[0].strip()
    if not use:
        use = p.get("category", "ABRA TECH")
    return f"{p.get('tier', 'PRO').upper()} · {use.upper()}"[:36]

def build_specs_html(specs):
    out = []
    for k, v, svg in specs:
        out.append(
            f'<div class="spec-item"><span class="spec-ic">{svg}</span>'
            f'<span class="spec-txt"><span class="spec-k">{k}</span>'
            f'<span class="spec-v">{v}</span></span></div>'
        )
    return "".join(out)

def render_photo_poster(src: Path, p: dict, dest_webp: Path):
    """For full-bleed DSLR studio shots, keep the crisp photo & overlay minimal editorial branding."""
    im = Image.open(src).convert("RGBA")
    W, H = 1000, 700
    # Seamless ambient studio blur background matching photo edges
    bg = im.resize((W, H), Image.Resampling.LANCZOS).convert("RGB").filter(ImageFilter.GaussianBlur(42)).convert("RGBA")
    scale = min(W / im.width, H / im.height)
    nw, nh = int(im.width * scale), int(im.height * scale)
    fg = im.resize((nw, nh), Image.Resampling.LANCZOS)
    if nw < W:
        import math
        mask = Image.new("L", (nw, nh), 255)
        md = ImageDraw.Draw(mask)
        feather = min(130, nw // 5)
        for x in range(feather):
            val = int(255 * (0.5 - 0.5 * math.cos(math.pi * (x / feather))))
            md.line([(x, 0), (x, nh)], fill=val)
            md.line([(nw - 1 - x, 0), (nw - 1 - x, nh)], fill=val)
        fg.putalpha(mask)
    bg.alpha_composite(fg, ((W - nw) // 2, (H - nh) // 2))
    out_rgb = bg.convert("RGB")
    out_rgb.save(dest_webp, "WEBP", quality=90, method=6)

def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("--theme", choices=["dark", "cream"], default="dark")
    ap.add_argument("--ids", type=str, default="", help="Comma-separated product IDs")
    args = ap.parse_args()

    only_ids = {int(x.strip()) for x in args.ids.split(",") if x.strip()} if args.ids else None

    with open(PRODUCTS_JSON, encoding="utf-8") as f:
        products = json.load(f)
    tpl = TEMPLATE_PATH.read_text(encoding="utf-8")

    tmp_dir = DESIGN / "_tmp_render"
    tmp_dir.mkdir(parents=True, exist_ok=True)
    prof_dir = tmp_dir / "chrome_profile"

    rendered = 0
    for p in products:
        pid = int(p["id"])
        if only_ids and pid not in only_ids:
            continue
        if pid not in VERIFIED_SOURCES:
            continue
        mode, src = VERIFIED_SOURCES[pid]
        if not src.exists():
            print(f"SKIP missing source ID={pid}: {src}")
            continue

        dest_webp = PRODUCTS_OUT / p["image"]
        if mode == "photo":
            # Full-frame DSLR shot framed inside the SAME golden-frame signature template!
            stage_cls = "stage--framed"
            img_cls = "product-img--framed"
            trimmed_src = src
        else:
            stage_cls = ""
            img_cls = ""
            trimmed_src = src
            try:
                with Image.open(src) as im_chk:
                    if im_chk.mode in ("RGBA", "LA", "P"):
                        rgba = im_chk.convert("RGBA")
                        bbox = rgba.getbbox()
                        if bbox:
                            trimmed = rgba.crop(bbox)
                            if max(trimmed.size) > 1200:
                                trimmed.thumbnail((1200, 1200), Image.Resampling.LANCZOS)
                            trimmed_src = tmp_dir / f"trim_{pid}.png"
                            trimmed.save(trimmed_src, "PNG")
            except Exception:
                trimmed_src = src

        pill, accent_soft = CATEGORY_META.get(p["category_slug"], ("TECH", "rgba(255,138,30,0.22)"))
        sub_meta = (p.get("tier") or "Official").upper()
        html = (tpl
            .replace("{{CATEGORY_PILL}}", pill)
            .replace("{{BRAND}}", p["brand"].upper())
            .replace("{{TITLE}}", p["name"])
            .replace("{{SUB_META}}", sub_meta)
            .replace("{{STAGE_CLASS}}", stage_cls)
            .replace("{{IMG_CLASS}}", img_cls)
            .replace('src="brand-icon.svg"', f'src="{BRAND_ICON.as_uri()}"')
            .replace("{{IMAGE_SRC}}", trimmed_src.as_uri())
            .replace("{{SPECS_HTML}}", build_specs_html(pick_specs(p)))
        )
        hf = tmp_dir / f"p_{pid}.html"
        pf = tmp_dir / f"p_{pid}.png"
        hf.write_text(html, encoding="utf-8")
        subprocess.run([
            CHROME, "--headless=new", "--disable-gpu", "--no-sandbox", "--hide-scrollbars",
            f"--user-data-dir={prof_dir}", "--window-size=1000,700", "--virtual-time-budget=2200",
            f"--screenshot={pf}", hf.as_uri()
        ], stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL, check=True)
        with Image.open(pf) as im:
            im.convert("RGB").save(dest_webp, "WEBP", quality=88, method=6)
        print(f"POSTER ID={pid:2d} -> {dest_webp.name} ({dest_webp.stat().st_size//1024} KB)")
        rendered += 1

    shutil.rmtree(tmp_dir, ignore_errors=True)
    print(f"DONE: rendered {rendered} unified 1000x700 WebP posters.")

if __name__ == "__main__":
    main()
