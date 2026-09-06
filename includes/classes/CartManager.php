<?php
/**
 * CartManager
 *
 * Session-based shopping cart. No accounts/login — the cart lives entirely
 * in the visitor's PHP session, exactly like an anonymous guest cart.
 */
class CartManager
{
    private SessionManager $session;
    private ProductManager $products;

    public function __construct(SessionManager $session, ProductManager $products)
    {
        $this->session = $session;
        $this->products = $products;
        if (!$this->session->has('cart')) {
            $this->session->set('cart', []);
        }
    }

    public function add(int $productId, int $qty = 1): void
    {
        $product = $this->products->findById($productId);
        if (!$product || (int)$product['stock'] <= 0) {
            return;
        }

        $cart = $this->session->get('cart', []);
        $currentQty = max(0, (int)($cart[$productId] ?? 0));
        $cart[$productId] = min((int)$product['stock'], $currentQty + max(1, $qty));
        $this->session->set('cart', $cart);
    }

    public function updateQty(int $productId, int $qty): void
    {
        $product = $this->products->findById($productId);
        $cart = $this->session->get('cart', []);
        if (!$product || $qty <= 0 || (int)$product['stock'] <= 0) {
            unset($cart[$productId]);
        } else {
            $cart[$productId] = min((int)$product['stock'], $qty);
        }
        $this->session->set('cart', $cart);
    }

    public function remove(int $productId): void
    {
        $cart = $this->session->get('cart', []);
        unset($cart[$productId]);
        $this->session->set('cart', $cart);
    }

    public function clear(): void
    {
        $this->session->set('cart', []);
    }

    /**
     * @return array<int, array{product:array, qty:int, subtotal:float}>
     */
    public function items(): array
    {
        $cart = $this->session->get('cart', []);
        $out = [];
        foreach ($cart as $id => $qty) {
            $product = $this->products->findById((int)$id);
            $qty = (int)$qty;
            if (!$product || $qty <= 0 || (int)$product['stock'] <= 0) {
                continue;
            }
            $qty = min($qty, (int)$product['stock']);
            $out[] = [
                'product'  => $product,
                'qty'      => $qty,
                'subtotal' => (float)$product['sale_price'] * $qty,
            ];
        }
        return $out;
    }

    public function totalQty(): int
    {
        return array_sum(array_column($this->items(), 'qty'));
    }

    public function totalPrice(): float
    {
        $total = 0.0;
        foreach ($this->items() as $item) {
            $total += $item['subtotal'];
        }
        return $total;
    }

    public function isEmpty(): bool
    {
        return $this->totalQty() === 0;
    }
}
