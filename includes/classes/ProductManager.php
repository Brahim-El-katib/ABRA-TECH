<?php
/**
 * ProductManager
 *
 * Query layer on top of Database's in-memory product catalog: filtering,
 * category/brand facets, search, featured picks and flash-sale selection.
 */
class ProductManager
{
    private array $products;

    public function __construct(Database $db)
    {
        $this->products = $db->getProducts();
    }

    public function all(): array
    {
        return $this->products;
    }

    public function findBySlug(string $slug): ?array
    {
        foreach ($this->products as $p) {
            if ($p['slug'] === $slug) {
                return $p;
            }
        }
        return null;
    }

    public function findById(int $id): ?array
    {
        foreach ($this->products as $p) {
            if ((int)$p['id'] === $id) {
                return $p;
            }
        }
        return null;
    }

    public function byCategory(string $categorySlug): array
    {
        return array_values(array_filter($this->products, fn($p) => $p['category_slug'] === $categorySlug));
    }

    /**
     * @return array<int, array{slug:string,name:string,count:int,image:string}>
     */
    public function categories(): array
    {
        $cats = [];
        foreach ($this->products as $p) {
            $slug = $p['category_slug'];
            if (!isset($cats[$slug])) {
                $cats[$slug] = [
                    'slug'  => $slug,
                    'name'  => $p['category'],
                    'count' => 0,
                    'image' => $p['image'],
                ];
            }
            $cats[$slug]['count']++;
        }
        return array_values($cats);
    }

    /**
     * @return array<string,int> brand name => product count
     */
    public function brands(?string $categorySlug = null): array
    {
        $items = $categorySlug ? $this->byCategory($categorySlug) : $this->products;
        $brands = [];
        foreach ($items as $p) {
            $brands[$p['brand']] = ($brands[$p['brand']] ?? 0) + 1;
        }
        ksort($brands);
        return $brands;
    }

    public function priceBounds(?string $categorySlug = null): array
    {
        $items = $categorySlug ? $this->byCategory($categorySlug) : $this->products;
        if (!$items) {
            return ['min' => 0, 'max' => 0];
        }
        $prices = array_map(fn($p) => (float)$p['sale_price'], $items);
        return ['min' => (int)floor(min($prices)), 'max' => (int)ceil(max($prices))];
    }

    /**
     * @param array{category?:string,brands?:string[],min?:float,max?:float,q?:string,in_stock?:bool,sort?:string} $opts
     */
    public function filter(array $opts): array
    {
        $items = $this->products;

        if (!empty($opts['category'])) {
            $items = array_filter($items, fn($p) => $p['category_slug'] === $opts['category']);
        }
        if (!empty($opts['brands'])) {
            $brands = $opts['brands'];
            $items = array_filter($items, fn($p) => in_array($p['brand'], $brands, true));
        }
        if (isset($opts['min']) && $opts['min'] !== '') {
            $min = (float)$opts['min'];
            $items = array_filter($items, fn($p) => (float)$p['sale_price'] >= $min);
        }
        if (isset($opts['max']) && $opts['max'] !== '') {
            $max = (float)$opts['max'];
            $items = array_filter($items, fn($p) => (float)$p['sale_price'] <= $max);
        }
        if (!empty($opts['q'])) {
            $q = mb_strtolower(trim($opts['q']));
            $items = array_filter($items, function ($p) use ($q) {
                return str_contains(mb_strtolower($p['name']), $q)
                    || str_contains(mb_strtolower($p['brand']), $q)
                    || str_contains(mb_strtolower($p['category']), $q);
            });
        }
        if (!empty($opts['in_stock'])) {
            $items = array_filter($items, fn($p) => (int)$p['stock'] > 0);
        }

        $items = array_values($items);
        $sort = $opts['sort'] ?? 'default';
        usort($items, function ($a, $b) use ($sort) {
            switch ($sort) {
                case 'price_asc':
                    return $a['sale_price'] <=> $b['sale_price'];
                case 'price_desc':
                    return $b['sale_price'] <=> $a['sale_price'];
                case 'name_asc':
                    return strcmp($a['name'], $b['name']);
                case 'name_desc':
                    return strcmp($b['name'], $a['name']);
                default:
                    return $a['id'] <=> $b['id'];
            }
        });

        return $items;
    }

    public function featured(int $n = 8): array
    {
        $priority = ['Best Seller', 'Editor’s Choice', 'Editor’s Pick', 'Best Value', 'Hot Deal', 'Top Rated'];
        $items = array_values(array_filter($this->products, fn($p) => in_array($p['badge'], $priority, true)));
        if (count($items) < $n) {
            $rest = array_values(array_filter($this->products, fn($p) => !in_array($p['badge'], $priority, true)));
            $items = array_merge($items, $rest);
        }
        return array_slice($items, 0, $n);
    }

    /**
     * Pick the products with the deepest discounts for the Flash Sale strip.
     */
    public function flashSale(int $n = 8): array
    {
        $items = $this->products;
        usort($items, function ($a, $b) {
            $da = $a['price'] > 0 ? ($a['price'] - $a['sale_price']) / $a['price'] : 0;
            $db = $b['price'] > 0 ? ($b['price'] - $b['sale_price']) / $b['price'] : 0;
            return $db <=> $da;
        });
        return array_slice($items, 0, $n);
    }

    public function related(array $product, int $n = 4): array
    {
        $items = array_values(array_filter(
            $this->products,
            fn($p) => $p['category_slug'] === $product['category_slug'] && $p['id'] !== $product['id']
        ));
        if (count($items) < $n) {
            $others = array_values(array_filter($this->products, fn($p) => $p['id'] !== $product['id']));
            $items = array_merge($items, $others);
        }
        return array_slice($items, 0, $n);
    }
}
