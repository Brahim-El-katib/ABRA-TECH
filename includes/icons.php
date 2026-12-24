<?php
/**
 * ABRA TECH — Clean Minimal Vector Icon Library
 *
 * Crisp monochrome / accent stroke SVG icons (Lucide-inspired)
 * harmonized with ABRA TECH's dark obsidian, amber-orange, and light modes.
 * Zero 3D emoji stickers, zero external CDN dependencies.
 */

if (!function_exists('icon_3d')) {
    /**
     * Render a clean minimal SVG icon.
     * Function name kept as icon_3d() for backward compatibility across templates.
     *
     * @param string $name  Icon identifier
     * @param int    $size  Pixel width & height
     * @param string $class Optional extra CSS classes
     */
    function icon_3d(string $name, int $size = 24, string $class = ''): string
    {
        $cls = trim('ic ic--' . $name . ' ' . $class);
        $s = (int)$size;

        switch ($name) {
            case 'shield':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 24 24" fill="none" aria-hidden="true">
  <path d="M12 2.5 4.5 5.6v5.8c0 5.1 3.2 9.4 7.5 11.1 4.3-1.7 7.5-6 7.5-11.1V5.6L12 2.5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
  <path d="m8.8 12.1 2.2 2.2 4.3-4.6" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
SVG;

            case 'truck':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 24 24" fill="none" aria-hidden="true">
  <rect x="2" y="5" width="12.5" height="11" rx="1.8" stroke="currentColor" stroke-width="1.8"/>
  <path d="M14.5 9h4l3.5 3.6V16h-7.5V9Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
  <circle cx="6.5" cy="17.5" r="2" fill="var(--surface, #0e1015)" stroke="currentColor" stroke-width="1.8"/>
  <circle cx="17.5" cy="17.5" r="2" fill="var(--surface, #0e1015)" stroke="currentColor" stroke-width="1.8"/>
</svg>
SVG;

            case 'card':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 24 24" fill="none" aria-hidden="true">
  <rect x="2.5" y="5" width="19" height="14" rx="2.5" stroke="currentColor" stroke-width="1.8"/>
  <path d="M2.5 9.8h19" stroke="currentColor" stroke-width="1.8"/>
  <path d="M6.5 14.8h4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
</svg>
SVG;

            case 'cash':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 24 24" fill="none" aria-hidden="true">
  <rect x="2.5" y="6" width="19" height="12" rx="2.4" stroke="currentColor" stroke-width="1.8"/>
  <circle cx="12" cy="12" r="2.7" stroke="currentColor" stroke-width="1.8"/>
  <path d="M6 12h.01M18 12h.01" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>
</svg>
SVG;

            case 'whatsapp':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 24 24" fill="none" aria-hidden="true">
  <path d="M12 2.5C6.8 2.5 2.6 6.6 2.6 11.7c0 1.9.6 3.7 1.7 5.2L3 21.5l4.8-1.3c1.4.8 2.8 1.1 4.2 1.1 5.2 0 9.4-4.1 9.4-9.2S17.2 2.5 12 2.5Z" fill="#25D366"/>
  <path d="M16.1 14.3c-.2-.1-1.2-.6-1.4-.7-.2-.1-.3-.1-.5.1-.1.2-.6.7-.7.8-.1.1-.2.2-.4.1-.9-.4-1.8-1.2-2.4-2.1-.1-.2 0-.3.1-.4l.4-.5c.1-.1.1-.3 0-.4l-.6-1.5c-.2-.4-.3-.4-.5-.4h-.4c-.2 0-.4.1-.6.3-.3.3-.8.8-.8 1.8s.8 2.1.9 2.2c.1.2 1.6 2.4 3.9 3.4 1.5.6 2 .7 2.6.5.4-.1 1.2-.5 1.4-1 .2-.5.2-.9.1-1-.1-.1-.2-.2-.4-.3Z" fill="#FFFFFF"/>
</svg>
SVG;

            case 'bolt':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 24 24" fill="none" aria-hidden="true">
  <path d="M13.5 2.5 5.5 13h6l-1 8.5L18.5 11h-6l1-8.5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
</svg>
SVG;

            case 'cart':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 24 24" fill="none" aria-hidden="true">
  <path d="M3 4.5h2.2l1.9 9.8a1.8 1.8 0 0 0 1.8 1.4h8.8a1.8 1.8 0 0 0 1.7-1.3l1.6-6.2H6.1" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"/>
  <circle cx="9.6" cy="19.3" r="1.4" fill="currentColor"/>
  <circle cx="17.2" cy="19.3" r="1.4" fill="currentColor"/>
</svg>
SVG;

            case 'grid':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 24 24" fill="none" aria-hidden="true">
  <rect x="3.5" y="3.5" width="7" height="7" rx="1.6" stroke="currentColor" stroke-width="1.8"/>
  <rect x="13.5" y="3.5" width="7" height="7" rx="1.6" stroke="currentColor" stroke-width="1.8"/>
  <rect x="3.5" y="13.5" width="7" height="7" rx="1.6" stroke="currentColor" stroke-width="1.8"/>
  <rect x="13.5" y="13.5" width="7" height="7" rx="1.6" stroke="currentColor" stroke-width="1.8"/>
</svg>
SVG;

            case 'star':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 24 24" fill="none" aria-hidden="true">
  <path d="M12 2.7 14.8 8.4l6.2.9-4.5 4.4 1.06 6.2L12 17l-5.56 2.9 1.06-6.2L3 9.3l6.2-.9L12 2.7Z" fill="#FF9224"/>
</svg>
SVG;

            case 'star-half':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 24 24" fill="none" aria-hidden="true">
  <path d="M12 2.7 14.8 8.4l6.2.9-4.5 4.4 1.06 6.2L12 17l-5.56 2.9 1.06-6.2L3 9.3l6.2-.9L12 2.7Z" fill="rgba(160,165,175,0.22)"/>
  <path d="M12 2.7v14.3l-5.56 2.9 1.06-6.2L3 9.3l6.2-.9L12 2.7Z" fill="#FF9224"/>
</svg>
SVG;

            case 'star-empty':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 24 24" fill="none" aria-hidden="true">
  <path d="M12 2.7 14.8 8.4l6.2.9-4.5 4.4 1.06 6.2L12 17l-5.56 2.9 1.06-6.2L3 9.3l6.2-.9L12 2.7Z" fill="rgba(160,165,175,0.22)"/>
</svg>
SVG;

            case 'check':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 24 24" fill="none" aria-hidden="true">
  <circle cx="12" cy="12" r="9.5" stroke="#2AC77A" stroke-width="1.8"/>
  <path d="m8 12.2 2.7 2.7 5.3-5.6" stroke="#2AC77A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
SVG;

            case 'phone':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 24 24" fill="none" aria-hidden="true">
  <path d="M6.6 3.5h2.6l1.3 4.1-2 1.4a13.2 13.2 0 0 0 6.5 6.5l1.4-2 4.1 1.3v2.6a2 2 0 0 1-2.2 2C9.8 18.6 5.4 14.2 4.6 5.7a2 2 0 0 1 2-2.2Z" stroke="var(--orange, #ff8a1e)" stroke-width="1.8" stroke-linejoin="round"/>
</svg>
SVG;

            case 'mail':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 24 24" fill="none" aria-hidden="true">
  <rect x="3" y="5.5" width="18" height="13" rx="2.4" stroke="var(--orange, #ff8a1e)" stroke-width="1.8"/>
  <path d="m3.8 7 8.2 6 8.2-6" stroke="var(--orange, #ff8a1e)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
SVG;

            case 'pin':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 24 24" fill="none" aria-hidden="true">
  <path d="M12 21s-6.5-5.6-6.5-10.7a6.5 6.5 0 1 1 13 0C18.5 15.4 12 21 12 21Z" stroke="var(--orange, #ff8a1e)" stroke-width="1.8" stroke-linejoin="round"/>
  <circle cx="12" cy="10.2" r="2.2" stroke="var(--orange, #ff8a1e)" stroke-width="1.8"/>
</svg>
SVG;

            case 'clock':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 24 24" fill="none" aria-hidden="true">
  <circle cx="12" cy="12" r="8.8" stroke="var(--orange, #ff8a1e)" stroke-width="1.8"/>
  <path d="M12 7.2V12l3.4 2.1" stroke="var(--orange, #ff8a1e)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
SVG;

            case 'package':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 24 24" fill="none" aria-hidden="true">
  <path d="M12 3 20 7.4v9.2L12 21l-8-4.4V7.4L12 3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
  <path d="m4 7.4 8 4.4 8-4.4M12 11.8V21" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
</svg>
SVG;

            case 'award':
            case 'trophy':
            case 'spark':
                return '';

            case 'arrow-left':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 24 24" fill="none" aria-hidden="true">
  <path d="M15 6l-6 6 6 6" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
SVG;

            case 'arrow-right':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 24 24" fill="none" aria-hidden="true">
  <path d="M9 6l6 6-6 6" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
SVG;

            case 'search':
                return <<<SVG
<svg class="{$cls}" width="{$s}" height="{$s}" viewBox="0 0 24 24" fill="none" aria-hidden="true">
  <circle cx="11" cy="11" r="6.8" stroke="currentColor" stroke-width="2"/>
  <path d="M20.2 20.2 16 16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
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
     * Render a clean flat amber 5-star rating row.
     */
    function stars_3d(float $rating, int $size = 15): string
    {
        $full = (int)floor($rating);
        $half = ($rating - $full) >= 0.5 ? 1 : 0;
        $empty = max(0, 5 - $full - $half);
        $out = '<span class="stars-row" aria-label="' . number_format($rating, 1) . ' out of 5 stars">';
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
