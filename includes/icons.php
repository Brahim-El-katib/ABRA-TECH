<?php
/**
 * ABRA TECH — Custom 3D Tactile SVG Icon Library
 *
 * Self-contained inline SVG icons with layered gradients, specular highlights,
 * beveled inner rims, and soft depth shading harmonized with ABRA TECH's
 * obsidian / warm amber-orange / crisp light-mode palette.
 *
 * Zero external CDN dependencies and zero emojis.
 */

if (!function_exists('icon_3d')) {
    /**
     * Render a cohesive 3D tactile SVG icon.
     *
     * @param string $name  Icon identifier (shield, truck, card, whatsapp, bolt, cart, grid, star, star-half, star-empty, check, phone, mail, pin, clock, award, package, spark, search, sun, moon, arrow-left, arrow-right, trophy, layers)
     * @param int    $size  Pixel width & height
     * @param string $class Optional extra CSS classes
     */
    function icon_3d(string $name, int $size = 24, string $class = ''): string
    {
        static $seq = 0;
        $seq++;
        $uid = 'at3d' . $seq;
        $cls = trim('ic3d ic3d--' . $name . ' ' . $class);
        $s = (int)$size;

        switch ($name) {
            case 'shield':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 48 48" fill="none" aria-hidden="true">
  <defs>
    <linearGradient id="{$uid}a" x1="8" y1="4" x2="40" y2="44" gradientUnits="userSpaceOnUse">
      <stop offset="0" stop-color="#FFC46B"/>
      <stop offset="0.48" stop-color="#FF8A1E"/>
      <stop offset="1" stop-color="#B84B00"/>
    </linearGradient>
    <linearGradient id="{$uid}b" x1="12" y1="8" x2="34" y2="34" gradientUnits="userSpaceOnUse">
      <stop offset="0" stop-color="#2B2E38"/>
      <stop offset="1" stop-color="#111319"/>
    </linearGradient>
    <linearGradient id="{$uid}c" x1="24" y1="6" x2="24" y2="24" gradientUnits="userSpaceOnUse">
      <stop offset="0" stop-color="#FFFFFF" stop-opacity="0.55"/>
      <stop offset="1" stop-color="#FFFFFF" stop-opacity="0"/>
    </linearGradient>
    <radialGradient id="{$uid}sh" cx="0.5" cy="0.5" r="0.5">
      <stop offset="0" stop-color="#FF8A1E" stop-opacity="0.45"/>
      <stop offset="1" stop-color="#FF8A1E" stop-opacity="0"/>
    </radialGradient>
  </defs>
  <ellipse cx="24" cy="43" rx="13" ry="3" fill="url(#{$uid}sh)"/>
  <path d="M24 3.5 7.5 10v11.6c0 10.2 6.8 18.6 16.5 22.9 9.7-4.3 16.5-12.7 16.5-22.9V10L24 3.5Z" fill="url(#{$uid}a)"/>
  <path d="M24 7.6 11.2 12.6v9c0 8.1 5.3 14.8 12.8 18.4 7.5-3.6 12.8-10.3 12.8-18.4v-9L24 7.6Z" fill="url(#{$uid}b)"/>
  <path d="M24 4.8 9 10.7v6c4.8-1.5 9.8-2.3 15-2.3s10.2.8 15 2.3v-6L24 4.8Z" fill="url(#{$uid}c)"/>
  <path d="M17.5 24.4 22 28.9l9-9.4" stroke="#FFB454" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M17.5 24.4 22 28.9l9-9.4" stroke="#FFF4E0" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
SVG;

            case 'truck':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 48 48" fill="none" aria-hidden="true">
  <defs>
    <linearGradient id="{$uid}box" x1="4" y1="11" x2="31" y2="33" gradientUnits="userSpaceOnUse">
      <stop offset="0" stop-color="#FFD080"/>
      <stop offset="0.55" stop-color="#FF8A1E"/>
      <stop offset="1" stop-color="#BD4F00"/>
    </linearGradient>
    <linearGradient id="{$uid}cab" x1="29" y1="17" x2="44" y2="34" gradientUnits="userSpaceOnUse">
      <stop offset="0" stop-color="#3B404E"/>
      <stop offset="1" stop-color="#171920"/>
    </linearGradient>
    <linearGradient id="{$uid}win" x1="32" y1="19" x2="40" y2="25" gradientUnits="userSpaceOnUse">
      <stop offset="0" stop-color="#FFE1A8"/>
      <stop offset="1" stop-color="#FF8A1E"/>
    </linearGradient>
    <linearGradient id="{$uid}hi" x1="6" y1="12" x2="28" y2="20" gradientUnits="userSpaceOnUse">
      <stop offset="0" stop-color="#FFFFFF" stop-opacity="0.5"/>
      <stop offset="1" stop-color="#FFFFFF" stop-opacity="0"/>
    </linearGradient>
    <radialGradient id="{$uid}sh" cx="0.5" cy="0.5" r="0.5">
      <stop offset="0" stop-color="#FF8A1E" stop-opacity="0.4"/>
      <stop offset="1" stop-color="#FF8A1E" stop-opacity="0"/>
    </radialGradient>
  </defs>
  <ellipse cx="24" cy="40.5" rx="18" ry="3" fill="url(#{$uid}sh)"/>
  <rect x="4.5" y="12" width="25" height="21" rx="4" fill="url(#{$uid}box)"/>
  <path d="M8.5 12h17a4 4 0 0 1 4 4v3H4.5v-3a4 4 0 0 1 4-4Z" fill="url(#{$uid}hi)"/>
  <path d="M29.5 17.5h7.6a3 3 0 0 1 2.4 1.2l3.8 5.2a3 3 0 0 1 .6 1.8V30a3 3 0 0 1-3 3H29.5V17.5Z" fill="url(#{$uid}cab)"/>
  <path d="M32 20h4.7a1.2 1.2 0 0 1 1 .5l2.5 3.4a.8.8 0 0 1-.6 1.3H32V20Z" fill="url(#{$uid}win)"/>
  <rect x="9" y="20" width="12" height="2.4" rx="1.2" fill="#FFF3DC" fill-opacity="0.72"/>
  <rect x="9" y="24.5" width="7.5" height="2.2" rx="1.1" fill="#FFF3DC" fill-opacity="0.42"/>
  <circle cx="13.5" cy="34" r="5" fill="#171920" stroke="#FFB454" stroke-width="2"/>
  <circle cx="13.5" cy="34" r="2" fill="#FFE0A6"/>
  <circle cx="35.5" cy="34" r="5" fill="#171920" stroke="#FFB454" stroke-width="2"/>
  <circle cx="35.5" cy="34" r="2" fill="#FFE0A6"/>
</svg>
SVG;

            case 'card':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 48 48" fill="none" aria-hidden="true">
  <defs>
    <linearGradient id="{$uid}back" x1="6" y1="8" x2="36" y2="30" gradientUnits="userSpaceOnUse">
      <stop offset="0" stop-color="#3C414F"/>
      <stop offset="1" stop-color="#15171E"/>
    </linearGradient>
    <linearGradient id="{$uid}front" x1="10" y1="15" x2="42" y2="39" gradientUnits="userSpaceOnUse">
      <stop offset="0" stop-color="#FFD07B"/>
      <stop offset="0.5" stop-color="#FF8A1E"/>
      <stop offset="1" stop-color="#BD4F00"/>
    </linearGradient>
    <linearGradient id="{$uid}chip" x1="15" y1="24" x2="23" y2="31" gradientUnits="userSpaceOnUse">
      <stop offset="0" stop-color="#FFF5DE"/>
      <stop offset="1" stop-color="#E8B058"/>
    </linearGradient>
    <radialGradient id="{$uid}sh" cx="0.5" cy="0.5" r="0.5">
      <stop offset="0" stop-color="#FF8A1E" stop-opacity="0.4"/>
      <stop offset="1" stop-color="#FF8A1E" stop-opacity="0"/>
    </radialGradient>
  </defs>
  <ellipse cx="25" cy="41.5" rx="16" ry="2.8" fill="url(#{$uid}sh)"/>
  <g transform="rotate(-10 20 20)">
    <rect x="4" y="9" width="32" height="21" rx="4.5" fill="url(#{$uid}back)" stroke="rgba(255,255,255,0.16)" stroke-width="1"/>
    <rect x="4" y="14" width="32" height="4.5" fill="#FF8A1E" fill-opacity="0.75"/>
  </g>
  <rect x="10" y="16" width="33" height="22" rx="4.8" fill="url(#{$uid}front)"/>
  <path d="M14.8 16h23.4A4.8 4.8 0 0 1 43 20.8V22H10v-1.2a4.8 4.8 0 0 1 4.8-4.8Z" fill="#FFFFFF" fill-opacity="0.28"/>
  <rect x="15" y="24" width="8.5" height="6.8" rx="1.6" fill="url(#{$uid}chip)"/>
  <rect x="27" y="25.5" width="11" height="2.4" rx="1.2" fill="#17130D" fill-opacity="0.32"/>
  <rect x="15" y="33.4" width="14" height="2" rx="1" fill="#FFF7E5" fill-opacity="0.75"/>
  <circle cx="35.5" cy="33.5" r="3" fill="#FFF3DC" fill-opacity="0.88"/>
  <circle cx="38.5" cy="33.5" r="3" fill="#17130D" fill-opacity="0.35"/>
</svg>
SVG;

            case 'whatsapp':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 48 48" fill="none" aria-hidden="true">
  <defs>
    <linearGradient id="{$uid}bg" x1="8" y1="5" x2="40" y2="41" gradientUnits="userSpaceOnUse">
      <stop offset="0" stop-color="#5CF29B"/>
      <stop offset="0.52" stop-color="#25D366"/>
      <stop offset="1" stop-color="#0E8B3D"/>
    </linearGradient>
    <linearGradient id="{$uid}hi" x1="24" y1="5" x2="24" y2="23" gradientUnits="userSpaceOnUse">
      <stop offset="0" stop-color="#FFFFFF" stop-opacity="0.55"/>
      <stop offset="1" stop-color="#FFFFFF" stop-opacity="0"/>
    </linearGradient>
    <radialGradient id="{$uid}sh" cx="0.5" cy="0.5" r="0.5">
      <stop offset="0" stop-color="#25D366" stop-opacity="0.45"/>
      <stop offset="1" stop-color="#25D366" stop-opacity="0"/>
    </radialGradient>
  </defs>
  <ellipse cx="24" cy="43" rx="14" ry="3" fill="url(#{$uid}sh)"/>
  <path d="M24 5.5C13.8 5.5 5.5 13.4 5.5 23.1c0 3.7 1.2 7.2 3.3 10L6.3 41.8l9.2-2.4c2.6 1.2 5.5 1.8 8.5 1.8 10.2 0 18.5-7.9 18.5-17.6S34.2 5.5 24 5.5Z" fill="url(#{$uid}bg)"/>
  <path d="M24 6.5c-9 0-16.5 6.4-17.3 14.7 4.7-2.6 10.8-4 17.3-4s12.6 1.4 17.3 4C40.5 12.9 33 6.5 24 6.5Z" fill="url(#{$uid}hi)"/>
  <path d="M31.7 27.6c-.4-.2-2.4-1.2-2.8-1.3-.4-.1-.7-.2-1 .2-.3.4-1.1 1.3-1.4 1.6-.2.3-.5.3-.9.1-1.9-.9-3.6-2.4-4.7-4.2-.2-.4 0-.6.2-.8.2-.2.4-.5.6-.7.2-.2.3-.4.4-.6.1-.3 0-.5-.1-.7-.1-.2-.9-2.2-1.3-3-.3-.8-.7-.7-1-.7h-.8c-.3 0-.8.1-1.2.6-.4.5-1.5 1.5-1.5 3.6s1.6 4.2 1.8 4.5c.2.3 3.1 4.8 7.5 6.7 2.8 1.2 3.9 1.3 5.2 1.1.8-.1 2.4-1 2.7-1.9.3-.9.3-1.7.2-1.9-.1-.2-.4-.3-.8-.5Z" fill="#FFFFFF"/>
</svg>
SVG;

            case 'bolt':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 48 48" fill="none" aria-hidden="true">
  <defs>
    <linearGradient id="{$uid}main" x1="16" y1="3" x2="34" y2="45" gradientUnits="userSpaceOnUse">
      <stop offset="0" stop-color="#FFF0A8"/>
      <stop offset="0.38" stop-color="#FFA928"/>
      <stop offset="1" stop-color="#D94E00"/>
    </linearGradient>
    <linearGradient id="{$uid}side" x1="12" y1="24" x2="30" y2="42" gradientUnits="userSpaceOnUse">
      <stop offset="0" stop-color="#FFD97D"/>
      <stop offset="1" stop-color="#E65D00"/>
    </linearGradient>
    <radialGradient id="{$uid}glow" cx="0.5" cy="0.5" r="0.5">
      <stop offset="0" stop-color="#FF9D1C" stop-opacity="0.5"/>
      <stop offset="1" stop-color="#FF9D1C" stop-opacity="0"/>
    </radialGradient>
  </defs>
  <ellipse cx="24" cy="43" rx="11" ry="2.8" fill="url(#{$uid}glow)"/>
  <path d="M27.8 3.5 11.2 25.4a1.6 1.6 0 0 0 1.3 2.6h9.9l-2.6 15.2a1 1 0 0 0 1.8.8l16.2-22.2a1.6 1.6 0 0 0-1.3-2.6h-9.7l2.9-14.9a1 1 0 0 0-1.9-.8Z" fill="url(#{$uid}main)"/>
  <path d="M27.8 3.5 13 23.2h12.2l1.6-8.4 1.9-10.5a1 1 0 0 0-.9-.8Z" fill="#FFFFFF" fill-opacity="0.45"/>
  <path d="M22.4 28h-7.8l7.3 13.7.5-13.7Z" fill="url(#{$uid}side)" fill-opacity="0.25"/>
</svg>
SVG;

            case 'cart':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 48 48" fill="none" aria-hidden="true">
  <defs>
    <linearGradient id="{$uid}b" x1="12" y1="12" x2="40" y2="31" gradientUnits="userSpaceOnUse">
      <stop offset="0" stop-color="#FFD07A"/>
      <stop offset="0.52" stop-color="#FF8A1E"/>
      <stop offset="1" stop-color="#BF4E00"/>
    </linearGradient>
    <linearGradient id="{$uid}hi" x1="14" y1="12" x2="36" y2="21" gradientUnits="userSpaceOnUse">
      <stop offset="0" stop-color="#FFFFFF" stop-opacity="0.5"/>
      <stop offset="1" stop-color="#FFFFFF" stop-opacity="0"/>
    </linearGradient>
  </defs>
  <path d="M6.5 9.5h4.8a2.5 2.5 0 0 1 2.4 1.9l4.2 17.7a3 3 0 0 0 2.9 2.3h15.5a3 3 0 0 0 2.9-2.2l3.1-11.5a2.4 2.4 0 0 0-2.3-3H14.6" stroke="url(#{$uid}b)" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M14.4 14.7h25.4a1.8 1.8 0 0 1 1.7 2.3L38.7 27.6a2.4 2.4 0 0 1-2.3 1.8H20.9a2.4 2.4 0 0 1-2.3-1.8l-4.2-12.9Z" fill="url(#{$uid}b)"/>
  <path d="M15.4 15.8h23.6l-1.5 5.2H17l-1.6-5.2Z" fill="url(#{$uid}hi)"/>
  <circle cx="20.5" cy="38.2" r="4" fill="#171920" stroke="#FFB454" stroke-width="2"/>
  <circle cx="20.5" cy="38.2" r="1.4" fill="#FFE0A6"/>
  <circle cx="35.5" cy="38.2" r="4" fill="#171920" stroke="#FFB454" stroke-width="2"/>
  <circle cx="35.5" cy="38.2" r="1.4" fill="#FFE0A6"/>
</svg>
SVG;

            case 'grid':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 48 48" fill="none" aria-hidden="true">
  <defs>
    <linearGradient id="{$uid}o" x1="6" y1="6" x2="22" y2="22" gradientUnits="userSpaceOnUse">
      <stop offset="0" stop-color="#FFD27D"/>
      <stop offset="1" stop-color="#E66400"/>
    </linearGradient>
    <linearGradient id="{$uid}d" x1="26" y1="6" x2="42" y2="22" gradientUnits="userSpaceOnUse">
      <stop offset="0" stop-color="#484E5E"/>
      <stop offset="1" stop-color="#1A1D25"/>
    </linearGradient>
  </defs>
  <rect x="6" y="6" width="16" height="16" rx="4.5" fill="url(#{$uid}o)"/>
  <rect x="8.5" y="8" width="11" height="4" rx="2" fill="#FFFFFF" fill-opacity="0.38"/>
  <rect x="26" y="6" width="16" height="16" rx="4.5" fill="url(#{$uid}d)" stroke="rgba(255,180,84,0.35)" stroke-width="1"/>
  <rect x="6" y="26" width="16" height="16" rx="4.5" fill="url(#{$uid}d)" stroke="rgba(255,180,84,0.35)" stroke-width="1"/>
  <rect x="26" y="26" width="16" height="16" rx="4.5" fill="url(#{$uid}o)"/>
  <rect x="28.5" y="28" width="11" height="4" rx="2" fill="#FFFFFF" fill-opacity="0.38"/>
</svg>
SVG;

            case 'star':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 24 24" fill="none" aria-hidden="true">
  <defs>
    <linearGradient id="{$uid}st" x1="4" y1="2" x2="20" y2="22" gradientUnits="userSpaceOnUse">
      <stop offset="0" stop-color="#FFE699"/>
      <stop offset="0.48" stop-color="#FFA024"/>
      <stop offset="1" stop-color="#C95200"/>
    </linearGradient>
  </defs>
  <path d="M12 2.2 14.95 8.18l6.6.96-4.78 4.65 1.13 6.57L12 17.26l-5.9 3.1 1.13-6.57-4.78-4.65 6.6-.96L12 2.2Z" fill="url(#{$uid}st)" stroke="#FFE0A6" stroke-opacity="0.45" stroke-width="0.6" stroke-linejoin="round"/>
  <path d="M12 3.1 9.8 8.6l-5.5.8 5.2 2.2L12 3.1Z" fill="#FFFFFF" fill-opacity="0.38"/>
</svg>
SVG;

            case 'star-half':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 24 24" fill="none" aria-hidden="true">
  <defs>
    <linearGradient id="{$uid}sh" x1="4" y1="2" x2="14" y2="22" gradientUnits="userSpaceOnUse">
      <stop offset="0" stop-color="#FFE699"/>
      <stop offset="0.5" stop-color="#FFA024"/>
      <stop offset="1" stop-color="#C95200"/>
    </linearGradient>
    <clipPath id="{$uid}cp"><rect x="0" y="0" width="12" height="24"/></clipPath>
  </defs>
  <path d="M12 2.2 14.95 8.18l6.6.96-4.78 4.65 1.13 6.57L12 17.26l-5.9 3.1 1.13-6.57-4.78-4.65 6.6-.96L12 2.2Z" fill="rgba(160,165,175,0.22)" stroke="rgba(255,160,36,0.35)" stroke-width="0.8" stroke-linejoin="round"/>
  <path clip-path="url(#{$uid}cp)" d="M12 2.2 14.95 8.18l6.6.96-4.78 4.65 1.13 6.57L12 17.26l-5.9 3.1 1.13-6.57-4.78-4.65 6.6-.96L12 2.2Z" fill="url(#{$uid}sh)"/>
</svg>
SVG;

            case 'star-empty':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 24 24" fill="none" aria-hidden="true">
  <path d="M12 2.2 14.95 8.18l6.6.96-4.78 4.65 1.13 6.57L12 17.26l-5.9 3.1 1.13-6.57-4.78-4.65 6.6-.96L12 2.2Z" fill="rgba(160,165,175,0.18)" stroke="rgba(255,160,36,0.32)" stroke-width="0.9" stroke-linejoin="round"/>
</svg>
SVG;

            case 'check':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 48 48" fill="none" aria-hidden="true">
  <defs>
    <linearGradient id="{$uid}g" x1="8" y1="6" x2="40" y2="42" gradientUnits="userSpaceOnUse">
      <stop offset="0" stop-color="#69F0AE"/>
      <stop offset="0.5" stop-color="#2AC77A"/>
      <stop offset="1" stop-color="#0D7A47"/>
    </linearGradient>
    <radialGradient id="{$uid}sh" cx="0.5" cy="0.5" r="0.5">
      <stop offset="0" stop-color="#3ECF8E" stop-opacity="0.45"/>
      <stop offset="1" stop-color="#3ECF8E" stop-opacity="0"/>
    </radialGradient>
  </defs>
  <ellipse cx="24" cy="43" rx="14" ry="2.8" fill="url(#{$uid}sh)"/>
  <circle cx="24" cy="23" r="18" fill="url(#{$uid}g)"/>
  <path d="M10 17.5C13 11.2 18.2 7.5 24 7.5s11 3.7 14 10c-4.4-2.2-9-3.2-14-3.2s-9.6 1-14 3.2Z" fill="#FFFFFF" fill-opacity="0.38"/>
  <path d="M16 23.6 21.5 29.2 32.8 17.4" stroke="#FFFFFF" stroke-width="4.4" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
SVG;

            case 'award':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 48 48" fill="none" aria-hidden="true">
  <defs>
    <linearGradient id="{$uid}m" x1="12" y1="5" x2="36" y2="31" gradientUnits="userSpaceOnUse">
      <stop offset="0" stop-color="#FFE699"/>
      <stop offset="0.5" stop-color="#FF8A1E"/>
      <stop offset="1" stop-color="#B84B00"/>
    </linearGradient>
    <linearGradient id="{$uid}r" x1="14" y1="28" x2="34" y2="44" gradientUnits="userSpaceOnUse">
      <stop offset="0" stop-color="#3C4150"/>
      <stop offset="1" stop-color="#141720"/>
    </linearGradient>
  </defs>
  <path d="M16.5 27 12.5 43.5 24 38.5l11.5 5-4-16.5" fill="url(#{$uid}r)" stroke="#FF8A1E" stroke-width="1.2" stroke-linejoin="round"/>
  <circle cx="24" cy="18.5" r="13" fill="url(#{$uid}m)"/>
  <circle cx="24" cy="18.5" r="8.8" fill="#171920" fill-opacity="0.22"/>
  <path d="M24 12.2l1.9 3.85 4.25.62-3.07 3 .72 4.23L24 21.9l-3.8 2 .72-4.23-3.07-3 4.25-.62L24 12.2Z" fill="#FFF4D6"/>
</svg>
SVG;

            case 'trophy':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 48 48" fill="none" aria-hidden="true">
  <defs>
    <linearGradient id="{$uid}t" x1="12" y1="6" x2="36" y2="34" gradientUnits="userSpaceOnUse">
      <stop offset="0" stop-color="#FFE699"/>
      <stop offset="0.48" stop-color="#FF8A1E"/>
      <stop offset="1" stop-color="#B84B00"/>
    </linearGradient>
  </defs>
  <path d="M15 11H8.5c0 7 3.2 10.5 7 11M33 11h6.5c0 7-3.2 10.5-7 11" stroke="#FFA928" stroke-width="3.2" stroke-linecap="round"/>
  <path d="M14 8h20v11.5c0 6.1-4.5 11-10 11s-10-4.9-10-11V8Z" fill="url(#{$uid}t)"/>
  <path d="M16.5 9.5h15v5.5c-4.5-1.5-10.5-1.5-15 0V9.5Z" fill="#FFFFFF" fill-opacity="0.38"/>
  <rect x="21" y="30" width="6" height="6.5" rx="1" fill="#D96B00"/>
  <rect x="14.5" y="36" width="19" height="5.5" rx="2.75" fill="url(#{$uid}t)"/>
</svg>
SVG;

            case 'phone':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 48 48" fill="none" aria-hidden="true">
  <defs>
    <linearGradient id="{$uid}p" x1="8" y1="6" x2="40" y2="42" gradientUnits="userSpaceOnUse">
      <stop offset="0" stop-color="#FFD07B"/>
      <stop offset="0.52" stop-color="#FF8A1E"/>
      <stop offset="1" stop-color="#BD4F00"/>
    </linearGradient>
  </defs>
  <rect x="6" y="6" width="36" height="36" rx="11" fill="url(#{$uid}p)"/>
  <path d="M11 14c0-3 2.5-5 5.5-5h15c3 0 5.5 2 5.5 5v2c-6.5 2.5-19.5 2.5-26 0v-2Z" fill="#FFFFFF" fill-opacity="0.3"/>
  <path d="M32.8 29.8c-.5-.3-2.9-1.4-3.3-1.6-.4-.2-.8-.2-1.1.3-.3.4-1.2 1.4-1.5 1.7-.3.3-.5.4-1 .1-2.2-1-4.1-2.7-5.4-4.8-.2-.4 0-.7.2-.9.5-.5.8-.9 1-1.3.2-.3.1-.6 0-.9-.2-.3-1.1-2.6-1.5-3.5-.4-.9-.8-.8-1.1-.8h-.9c-.4 0-1 .2-1.5.7-.5.6-1.8 1.8-1.8 4.2s1.8 4.8 2 5.2c.3.3 3.5 5.4 8.5 7.5 3.1 1.3 4.3 1.4 5.9 1.1 1-.2 2.9-1.2 3.3-2.3.4-1.1.4-2 .3-2.2-.1-.2-.5-.4-1-.6Z" fill="#17130D"/>
</svg>
SVG;

            case 'mail':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 48 48" fill="none" aria-hidden="true">
  <defs>
    <linearGradient id="{$uid}e" x1="5" y1="10" x2="43" y2="38" gradientUnits="userSpaceOnUse">
      <stop offset="0" stop-color="#FFD07B"/>
      <stop offset="0.52" stop-color="#FF8A1E"/>
      <stop offset="1" stop-color="#B84B00"/>
    </linearGradient>
    <linearGradient id="{$uid}f" x1="24" y1="10" x2="24" y2="27" gradientUnits="userSpaceOnUse">
      <stop offset="0" stop-color="#FFF2D6"/>
      <stop offset="1" stop-color="#FFB454"/>
    </linearGradient>
  </defs>
  <rect x="5" y="10.5" width="38" height="27" rx="5.5" fill="url(#{$uid}e)"/>
  <path d="M6.8 12.8 24 25.6l17.2-12.8A4.8 4.8 0 0 0 37.5 10.5h-27a4.8 4.8 0 0 0-3.7 2.3Z" fill="url(#{$uid}f)"/>
  <path d="M10.5 33.5l7.5-7M37.5 33.5l-7.5-7" stroke="#17130D" stroke-opacity="0.22" stroke-width="2" stroke-linecap="round"/>
</svg>
SVG;

            case 'pin':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 48 48" fill="none" aria-hidden="true">
  <defs>
    <linearGradient id="{$uid}pn" x1="12" y1="5" x2="36" y2="41" gradientUnits="userSpaceOnUse">
      <stop offset="0" stop-color="#FFD07B"/>
      <stop offset="0.5" stop-color="#FF8A1E"/>
      <stop offset="1" stop-color="#B84B00"/>
    </linearGradient>
  </defs>
  <ellipse cx="24" cy="42.5" rx="9" ry="2.6" fill="#FF8A1E" fill-opacity="0.35"/>
  <path d="M24 5.5c-8.3 0-15 6.4-15 14.3 0 10.5 15 21.8 15 21.8s15-11.3 15-21.8C39 11.9 32.3 5.5 24 5.5Z" fill="url(#{$uid}pn)"/>
  <circle cx="24" cy="19.5" r="6.2" fill="#171920"/>
  <circle cx="24" cy="19.5" r="3" fill="#FFD27D"/>
</svg>
SVG;

            case 'clock':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 48 48" fill="none" aria-hidden="true">
  <defs>
    <linearGradient id="{$uid}cl" x1="7" y1="7" x2="41" y2="41" gradientUnits="userSpaceOnUse">
      <stop offset="0" stop-color="#FFD07B"/>
      <stop offset="0.52" stop-color="#FF8A1E"/>
      <stop offset="1" stop-color="#B84B00"/>
    </linearGradient>
  </defs>
  <circle cx="24" cy="24" r="18" fill="url(#{$uid}cl)"/>
  <circle cx="24" cy="24" r="13.5" fill="#16181F"/>
  <path d="M24 14.5V24l6.5 4.2" stroke="#FFB454" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/>
  <circle cx="24" cy="24" r="2.2" fill="#FFF3DC"/>
</svg>
SVG;

            case 'package':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 48 48" fill="none" aria-hidden="true">
  <defs>
    <linearGradient id="{$uid}top" x1="8" y1="6" x2="40" y2="21" gradientUnits="userSpaceOnUse">
      <stop offset="0" stop-color="#FFE1A0"/>
      <stop offset="1" stop-color="#FFA02E"/>
    </linearGradient>
    <linearGradient id="{$uid}l" x1="8" y1="16" x2="24" y2="41" gradientUnits="userSpaceOnUse">
      <stop offset="0" stop-color="#FF8A1E"/>
      <stop offset="1" stop-color="#B84B00"/>
    </linearGradient>
    <linearGradient id="{$uid}r" x1="24" y1="16" x2="40" y2="41" gradientUnits="userSpaceOnUse">
      <stop offset="0" stop-color="#3B4150"/>
      <stop offset="1" stop-color="#171920"/>
    </linearGradient>
  </defs>
  <path d="M24 6.5 40 15l-16 8.5L8 15 24 6.5Z" fill="url(#{$uid}top)"/>
  <path d="M8 15l16 8.5V41L8 32.5V15Z" fill="url(#{$uid}l)"/>
  <path d="M40 15 24 23.5V41l16-8.5V15Z" fill="url(#{$uid}r)"/>
  <path d="M16 10.75l16 8.5" stroke="#17130D" stroke-opacity="0.28" stroke-width="3"/>
</svg>
SVG;

            case 'spark':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 24 24" fill="none" aria-hidden="true">
  <defs>
    <linearGradient id="{$uid}sp" x1="4" y1="2" x2="20" y2="22" gradientUnits="userSpaceOnUse">
      <stop offset="0" stop-color="#FFE9A3"/>
      <stop offset="1" stop-color="#FF7A00"/>
    </linearGradient>
  </defs>
  <path d="M12 2.2 14.3 9.7 21.8 12l-7.5 2.3L12 21.8l-2.3-7.5L2.2 12l7.5-2.3L12 2.2Z" fill="url(#{$uid}sp)"/>
</svg>
SVG;

            case 'arrow-left':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 24 24" fill="none" aria-hidden="true">
  <path d="M15 6l-6 6 6 6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
SVG;

            case 'arrow-right':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 24 24" fill="none" aria-hidden="true">
  <path d="M9 6l6 6-6 6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
SVG;

            case 'search':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 24 24" fill="none" aria-hidden="true">
  <circle cx="11" cy="11" r="6.8" stroke="currentColor" stroke-width="2.1"/>
  <path d="M20.2 20.2 16 16" stroke="currentColor" stroke-width="2.1" stroke-linecap="round"/>
</svg>
SVG;

            case 'sun':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 24 24" fill="none" aria-hidden="true">
  <circle cx="12" cy="12" r="4.5" stroke="currentColor" stroke-width="2"/>
  <path d="M12 2.2v2.2M12 19.6v2.2M4.9 4.9l1.6 1.6M17.5 17.5l1.6 1.6M2.2 12h2.2M19.6 12h2.2M4.9 19.1l1.6-1.6M17.5 6.5l1.6-1.6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
</svg>
SVG;

            case 'moon':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 24 24" fill="none" aria-hidden="true">
  <path d="M20.4 14.7A8.4 8.4 0 1 1 9.3 3.6a6.7 6.7 0 0 0 11.1 11.1Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
</svg>
SVG;

            default:
                return '';
        }
    }
}

if (!function_exists('stars_3d')) {
    /**
     * Render a 5-star 3D vector rating row.
     */
    function stars_3d(float $rating, int $size = 16): string
    {
        $full = (int)floor($rating);
        $half = ($rating - $full) >= 0.5 ? 1 : 0;
        $empty = max(0, 5 - $full - $half);
        $out = '<span class="stars-3d" aria-label="' . number_format($rating, 1) . ' out of 5 stars">';
        for ($i = 0; $i < $full; $i++) {
            $out .= icon_3d('star', $size);
        }
        if ($half) {
            $out .= icon_3d('star-half', $size);
        }
        for ($i = 0; $i < $empty; $i++) {
            $out .= icon_3d('star-empty', $size);
        }
        $out .= '</span>';
        return $out;
    }
}
