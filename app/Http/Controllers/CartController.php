<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\Cart\AddToCartRequest;
use App\Http\Requests\Cart\UpdateCartRequest;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(
        private readonly CartService $cartService
    ) {
    }

    public function index(): View
    {
        return view('cart.index', [
            'cart' => $this->cartService->getSummary(),
        ]);
    }

    public function add(AddToCartRequest $request): JsonResponse|RedirectResponse
    {
        $product = Product::findOrFail((int) $request->validated('product_id'));
        $quantity = (int) ($request->validated('quantity') ?? 1);

        $summary = $this->cartService->add($product, $quantity);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => sprintf('Added "%s" to your cart.', $product->name),
                'cart_count' => $summary['total_quantity'],
                'subtotal' => number_format($summary['subtotal'], 2, '.', ''),
                'shipping' => number_format($summary['shipping'], 2, '.', ''),
                'total' => number_format($summary['total'], 2, '.', ''),
            ]);
        }

        return redirect()
            ->route('cart.index')
            ->with('success', sprintf('Added "%s" to your cart.', $product->name));
    }

    public function update(UpdateCartRequest $request, Product $product): JsonResponse|RedirectResponse
    {
        $quantity = (int) $request->validated('quantity');
        $summary = $this->cartService->update($product, $quantity);

        $lineItem = collect($summary['items'])->first(
            fn (array $item): bool => $item['product']->id === $product->id
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $quantity === 0
                    ? sprintf('Removed "%s" from your cart.', $product->name)
                    : 'Cart quantity updated.',
                'removed' => $lineItem === null,
                'item_quantity' => $lineItem['quantity'] ?? 0,
                'line_total' => number_format((float) ($lineItem['line_total'] ?? 0), 2, '.', ''),
                'cart_count' => $summary['total_quantity'],
                'subtotal' => number_format($summary['subtotal'], 2, '.', ''),
                'shipping' => number_format($summary['shipping'], 2, '.', ''),
                'total' => number_format($summary['total'], 2, '.', ''),
            ]);
        }

        return redirect()
            ->route('cart.index')
            ->with('success', 'Cart updated.');
    }

    public function remove(Request $request, int $productId): JsonResponse|RedirectResponse
    {
        $summary = $this->cartService->remove($productId);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Item removed from your cart.',
                'cart_count' => $summary['total_quantity'],
                'subtotal' => number_format($summary['subtotal'], 2, '.', ''),
                'shipping' => number_format($summary['shipping'], 2, '.', ''),
                'total' => number_format($summary['total'], 2, '.', ''),
            ]);
        }

        return redirect()
            ->route('cart.index')
            ->with('success', 'Item removed from your cart.');
    }

    public function clear(Request $request): JsonResponse|RedirectResponse
    {
        $this->cartService->clear();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Shopping cart cleared.',
                'cart_count' => 0,
                'subtotal' => '0.00',
                'shipping' => '0.00',
                'total' => '0.00',
            ]);
        }

        return redirect()
            ->route('cart.index')
            ->with('success', 'Shopping cart cleared.');
    }
}
