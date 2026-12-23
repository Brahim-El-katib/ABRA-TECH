<?php
/**
 * Small view helpers shared by every page. BASE must be defined by the
 * entry file before this is included ('' at the site root, '../' inside
 * pages/).
 */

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
        'laptops'         => ['label' => 'Laptops',         'desc' => 'Office, gaming & creative work',  'img' => 'showcase-laptop.webp?v=3',   'c1' => '#1e222b', 'c2' => '#0e1015', 'glow' => 'rgba(255,148,56,0.34)'],
        'monitors'        => ['label' => 'Monitors',        'desc' => 'Full HD, 2K & curved displays',   'img' => 'showcase-monitor.webp?v=3',  'c1' => '#261816', 'c2' => '#100c0d', 'glow' => 'rgba(255,112,56,0.34)'],
        'smart-tvs'       => ['label' => 'Smart TVs',       'desc' => '4K QLED & OLED cinema',           'img' => 'showcase-tv.webp?v=3',       'c1' => '#11222b', 'c2' => '#0b1015', 'glow' => 'rgba(56,189,208,0.32)'],
        'desktop-pcs'     => ['label' => 'Desktop PCs',     'desc' => 'RTX towers, mini PC & studio',    'img' => 'showcase-pc.webp?v=3',       'c1' => '#241715', 'c2' => '#0d0c10', 'glow' => 'rgba(255,120,40,0.34)'],
        'smart-watches'   => ['label' => 'Smart Watches',   'desc' => 'Sport, health & titanium',        'img' => 'showcase-watch.webp?v=3',    'c1' => '#271c12', 'c2' => '#0f0c0b', 'glow' => 'rgba(255,160,52,0.34)'],
        'gaming-consoles' => ['label' => 'Gaming Consoles', 'desc' => 'PS4 & PlayStation 5 Slim',        'img' => 'showcase-ps5.webp?v=3',      'c1' => '#141a29', 'c2' => '#0b0d14', 'glow' => 'rgba(72,130,255,0.34)'],
        'accessories'     => ['label' => 'Accessories',     'desc' => 'Keyboards, headsets & gear',      'img' => 'showcase-keyboard.webp?v=4', 'c1' => '#14231e', 'c2' => '#0b100e', 'glow' => 'rgba(52,211,153,0.30)'],
        'gaming-chairs'   => ['label' => 'Gaming Chairs',   'desc' => 'Ergonomic all-day comfort',       'img' => 'showcase-chair.webp?v=3',    'c1' => '#231b14', 'c2' => '#0d0c0d', 'glow' => 'rgba(255,138,30,0.32)'],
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
