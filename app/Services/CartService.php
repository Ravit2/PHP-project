<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;

class CartService
{
    private const SESSION_KEY = 'shopease_cart';

    /**
     * Get the raw session cart map: [product_id => quantity].
     *
     * @return array<int, int>
     */
    public function getRawCart(): array
    {
        $cart = Session::get(self::SESSION_KEY, []);

        return is_array($cart) ? $cart : [];
    }

    /**
     * Get total item count in the cart.
     */
    public function count(): int
    {
        return array_sum($this->getRawCart());
    }

    /**
     * Build the hydrated cart summary from live database products.
     *
     * @return array{
     *     items: list<array{
     *         product: Product,
     *         quantity: int,
     *         unit_price: float,
     *         line_total: float
     *     }>,
     *     total_quantity: int,
     *     subtotal: float,
     *     shipping: float,
     *     total: float
     * }
     */
    public function getSummary(): array
    {
        $rawCart = $this->getRawCart();

        if (count($rawCart) === 0) {
            return [
                'items' => [],
                'total_quantity' => 0,
                'subtotal' => 0.0,
                'shipping' => 0.0,
                'total' => 0.0,
            ];
        }

        $productIds = array_map('intval', array_keys($rawCart));

        $products = Product::with(['category', 'primaryImage'])
            ->whereIn('id', $productIds)
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        $items = [];
        $cleanedCart = [];
        $subtotal = 0.0;
        $totalQuantity = 0;

        foreach ($rawCart as $productId => $qty) {
            $id = (int) $productId;
            $product = $products->get($id);

            if ($product === null || $product->stock <= 0) {
                continue;
            }

            $quantity = min(max(1, (int) $qty), $product->stock);
            $unitPrice = (float) $product->price;
            $lineTotal = round($unitPrice * $quantity, 2);

            $cleanedCart[$id] = $quantity;
            $subtotal = round($subtotal + $lineTotal, 2);
            $totalQuantity += $quantity;

            $items[] = [
                'product' => $product,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'line_total' => $lineTotal,
            ];
        }

        if ($cleanedCart !== $rawCart) {
            Session::put(self::SESSION_KEY, $cleanedCart);
        }

        $shipping = $subtotal > 0 && $subtotal < 75.00 ? 5.00 : 0.00;
        $total = round($subtotal + $shipping, 2);

        return [
            'items' => $items,
            'total_quantity' => $totalQuantity,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total' => $total,
        ];
    }

    /**
     * Add a product to the cart with strict server-side stock validation.
     *
     * @throws ValidationException
     */
    public function add(Product $product, int $quantity = 1): array
    {
        if (! $product->is_active || $product->stock <= 0) {
            throw ValidationException::withMessages([
                'quantity' => 'Sorry, this product is currently out of stock.',
            ]);
        }

        $cart = $this->getRawCart();
        $currentQty = (int) ($cart[$product->id] ?? 0);
        $newQty = $currentQty + max(1, $quantity);

        if ($newQty > $product->stock) {
            throw ValidationException::withMessages([
                'quantity' => sprintf(
                    'Only %d unit(s) of %s available in stock (you already have %d in your cart).',
                    $product->stock,
                    $product->name,
                    $currentQty
                ),
            ]);
        }

        $cart[$product->id] = $newQty;
        Session::put(self::SESSION_KEY, $cart);

        return $this->getSummary();
    }

    /**
     * Update the quantity of a product already in the cart.
     * Setting quantity to 0 removes the item.
     *
     * @throws ValidationException
     */
    public function update(Product $product, int $quantity): array
    {
        $cart = $this->getRawCart();

        if ($quantity <= 0) {
            unset($cart[$product->id]);
            Session::put(self::SESSION_KEY, $cart);

            return $this->getSummary();
        }

        if (! $product->is_active || $product->stock <= 0) {
            unset($cart[$product->id]);
            Session::put(self::SESSION_KEY, $cart);

            throw ValidationException::withMessages([
                'quantity' => 'This product is no longer available and was removed from your cart.',
            ]);
        }

        if ($quantity > $product->stock) {
            throw ValidationException::withMessages([
                'quantity' => sprintf(
                    'Only %d unit(s) of %s available in stock.',
                    $product->stock,
                    $product->name
                ),
            ]);
        }

        $cart[$product->id] = $quantity;
        Session::put(self::SESSION_KEY, $cart);

        return $this->getSummary();
    }

    /**
     * Remove a product from the cart.
     */
    public function remove(int $productId): array
    {
        $cart = $this->getRawCart();
        unset($cart[$productId]);
        Session::put(self::SESSION_KEY, $cart);

        return $this->getSummary();
    }

    /**
     * Empty the entire cart.
     */
    public function clear(): void
    {
        Session::forget(self::SESSION_KEY);
    }
}
