<?php
/**
 * Small view helpers shared by every page. BASE must be defined by the
 * entry file before this is included ('' at the site root, '../' inside
 * pages/).
 */

/**
 * Apply hardened HTTP security headers & safe production error handling
 * automatically on every page load (works on Apache, Nginx, and PHP dev server).
 */
function abratech_apply_security_headers(): void
{
    $host = strtolower((string)($_SERVER['HTTP_HOST'] ?? ''));
    $isLocal = ($host === '' || str_starts_with($host, 'localhost') || str_starts_with($host, '127.0.0.1') || str_starts_with($host, '[::1]'));
    if (!$isLocal) {
        @ini_set('display_errors', '0');
        @ini_set('log_errors', '1');
    }

    if (headers_sent()) {
        return;
    }

    if (function_exists('header_remove')) {
        @header_remove('X-Powered-By');
    }
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
    header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; img-src 'self' data:; connect-src 'self'; form-action 'self'; frame-ancestors 'self'; base-uri 'self'; object-src 'none'");
}

abratech_apply_security_headers();

/**
 * Emit a hidden CSRF token field for POST forms.
 */
function csrf_field(): string
{
    global $session;
    $token = ($session instanceof SessionManager) ? $session->csrfToken() : '';
    return '<input type="hidden" name="_csrf" value="' . h($token) . '">';
}

/**
 * Emit an invisible anti-bot honeypot field (never filled by real users).
 */
function honeypot_field(): string
{
    return '<div class="hp-field" aria-hidden="true"><label>Website<input type="text" name="website" value="" tabindex="-1" autocomplete="off"></label></div>';
}

/**
 * Check whether an automated bot filled the hidden honeypot input.
 */
function is_honeypot_tripped(): bool
{
    return trim((string)($_POST['website'] ?? '')) !== '';
}

/**
 * Verify that a redirect target is strictly a safe local relative path
 * (blocks absolute URLs, protocol-relative //evil.com, backslashes, and CRLF).
 */
function safe_local_redirect(string $candidate, string $fallback): string
{
    $candidate = trim($candidate);
    if (
        $candidate === ''
        || preg_match('/[\r\n\x00]/', $candidate)
        || str_contains($candidate, '\\')
        || str_starts_with($candidate, '//')
        || preg_match('#^[a-zA-Z][a-zA-Z0-9+.\-]*:#', $candidate)
    ) {
        return $fallback;
    }
    return $candidate;
}

/**
 * Trim and cap a plain-text string length safely (UTF-8 aware).
 */
function str_limit(string $value, int $maxLength): string
{
    $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]+/', '', trim($value)) ?? '';
    return mb_substr($value, 0, $maxLength);
}

function asset(string $path): string
{
    return BASE . 'assets/' . ltrim($path, '/');
}

function page_url(string $path, array $params = []): string
{
    $url = BASE . 'pages/' . ltrim($path, '/');
    if ($params) {
        $url .= '?' . http_build_query($params);
    }
    return $url;
}

function home_url(): string
{
    return BASE . 'index.php';
}

function product_url(array $product): string
{
    return page_url('produit.php', ['slug' => $product['slug']]);
}

function category_url(string $slug): string
{
    return page_url('categorie.php', ['cat' => $slug]);
}

function h($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function money($amount): string
{
    return number_format((float)$amount, 0, ',', ' ') . ' DH';
}

function discount_percent(array $product): int
{
    if ((float)$product['price'] <= 0 || $product['price'] <= $product['sale_price']) {
        return 0;
    }
    return (int)round((($product['price'] - $product['sale_price']) / $product['price']) * 100);
}

function whatsapp_link(string $message): string
{
    return 'https://wa.me/' . WHATSAPP_NUMBER . '?text=' . rawurlencode($message);
}

function product_whatsapp_message(array $product): string
{
    return "Hi, I'd like to order this product: " . $product['name'] . ' (' . money($product['sale_price']) . ") \u2013 I saw it on the ABRA TECH website.";
}

function old(string $key, string $default = ''): string
{
    return h($_POST[$key] ?? $default);
}

/**
 * Single source of truth for category display data (label + banner colors/image)
 * so the homepage, the Categories page, and the Products page all render the
 * exact same category style.
 */
function category_display_data(): array
{
    return [
        'laptops'         => ['label' => 'Laptops',         'desc' => 'Office, gaming & creative work', 'img' => 'showcase-laptop.webp?v=3',   'c1' => '#ff8a1e', 'c2' => '#c95f00', 'glow' => 'rgba(255,184,92,0.38)'],
        'monitors'        => ['label' => 'Monitors',        'desc' => 'Full HD, 2K & curved displays',  'img' => 'showcase-monitor.webp?v=3',  'c1' => '#ff5a3c', 'c2' => '#a5231a', 'glow' => 'rgba(255,128,96,0.38)'],
        'smart-tvs'       => ['label' => 'Smart TVs',       'desc' => '4K QLED & OLED cinema',          'img' => 'showcase-tv.webp?v=3',       'c1' => '#f5b82e', 'c2' => '#b86800', 'glow' => 'rgba(255,220,120,0.36)'],
        'desktop-pcs'     => ['label' => 'Desktop PCs',     'desc' => 'RTX towers, mini PC & studio',   'img' => 'showcase-pc.webp?v=3',       'c1' => '#ff6161', 'c2' => '#8f1f1f', 'glow' => 'rgba(255,130,130,0.35)'],
        'smart-watches'   => ['label' => 'Smart Watches',   'desc' => 'Sport, health & titanium',       'img' => 'showcase-watch.webp?v=3',    'c1' => '#ffb066', 'c2' => '#7a3c00', 'glow' => 'rgba(255,204,140,0.36)'],
        'gaming-consoles' => ['label' => 'Gaming Consoles', 'desc' => 'PS4 & PlayStation 5 Slim',       'img' => 'showcase-ps5.webp?v=3',      'c1' => '#3a3f52', 'c2' => '#0b0c12', 'glow' => 'rgba(96,144,255,0.38)'],
        'accessories'     => ['label' => 'Accessories',     'desc' => 'Keyboards, headsets & gear',     'img' => 'showcase-keyboard.webp?v=4', 'c1' => '#3ecf8e', 'c2' => '#0e6b45', 'glow' => 'rgba(110,231,183,0.36)'],
        'gaming-chairs'   => ['label' => 'Gaming Chairs',   'desc' => 'Ergonomic all-day comfort',      'img' => 'showcase-chair.webp?v=3',    'c1' => '#ff8a1e', 'c2' => '#7a1a1a', 'glow' => 'rgba(255,160,80,0.36)'],
    ];
}

function category_label(string $slug): string
{
    $data = category_display_data();
    return $data[$slug]['label'] ?? ucfirst(str_replace('-', ' ', $slug));
}

function stars_html(float $rating, int $size = 16): string
{
    if (function_exists('stars_3d')) {
        return stars_3d($rating, $size);
    }
    $full = (int)floor($rating);
    $half = ($rating - $full) >= 0.5;
    $html = str_repeat('★', $full);
    if ($half) {
        $html .= '½';
    }
    $html .= str_repeat('☆', 5 - $full - ($half ? 1 : 0));
    return $html;
}
