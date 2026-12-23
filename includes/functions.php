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
        'laptops'         => ['label' => 'Laptops',           'desc' => 'Office, gaming & creative work',      'img' => 'cat-laptops.png',     'c1' => '#ff8a1e', 'c2' => '#c95f00'],
        'monitors'        => ['label' => 'Monitors',          'desc' => 'Full HD, 2K & 4K displays',           'img' => 'cat-monitors.png',    'c1' => '#ff5a3c', 'c2' => '#a5231a'],
        'smart-tvs'       => ['label' => 'Smart TVs',         'desc' => 'LED, QLED & OLED',                    'img' => 'cat-tvs.png',         'c1' => '#ffcf4c', 'c2' => '#c97800'],
        'desktop-pcs'     => ['label' => 'Desktop PCs',       'desc' => 'Mini PC, tower & all-in-one',         'img' => 'cat-desktops.png',    'c1' => '#ff6161', 'c2' => '#8f1f1f'],
        'smart-watches'   => ['label' => 'Smart Watches',     'desc' => 'Sport, health & notifications',       'img' => 'cat-watches.png',     'c1' => '#ffb066', 'c2' => '#7a3c00'],
        'gaming-consoles' => ['label' => 'Gaming Consoles',   'desc' => 'PS4 & PS5',                           'img' => 'cat-consoles.png',    'c1' => '#3a3a40', 'c2' => '#0b0b0d'],
        'accessories'     => ['label' => 'Accessories',       'desc' => 'Keyboards, mice & audio',             'img' => 'cat-accessories.png', 'c1' => '#3ecf8e', 'c2' => '#0e6b45'],
        'gaming-chairs'   => ['label' => 'Gaming Chairs',     'desc' => 'Comfort built for long sessions',     'img' => 'cat-chairs.png',      'c1' => '#ff8a1e', 'c2' => '#7a1a1a'],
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
