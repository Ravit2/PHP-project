<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $categorySlug = trim((string) $request->query('category', ''));
        $minPrice = $request->query('min_price');
        $maxPrice = $request->query('max_price');
        $inStockOnly = $request->boolean('in_stock');
        $sort = (string) $request->query('sort', 'newest');

        $productsQuery = Product::with(['category', 'primaryImage'])
            ->where('is_active', true);

        if ($search !== '') {
            $productsQuery->where(function ($query) use ($search): void {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $activeCategory = null;
        if ($categorySlug !== '') {
            $activeCategory = Category::where('slug', $categorySlug)->first();
            if ($activeCategory !== null) {
                $productsQuery->where('category_id', $activeCategory->id);
            }
        }

        if ($minPrice !== null && $minPrice !== '' && is_numeric($minPrice)) {
            $productsQuery->where('price', '>=', max(0, (float) $minPrice));
        }

        if ($maxPrice !== null && $maxPrice !== '' && is_numeric($maxPrice)) {
            $productsQuery->where('price', '<=', max(0, (float) $maxPrice));
        }

        if ($inStockOnly) {
            $productsQuery->where('stock', '>', 0);
        }

        match ($sort) {
            'price_asc' => $productsQuery->orderBy('price', 'asc'),
            'price_desc' => $productsQuery->orderBy('price', 'desc'),
            'name_asc' => $productsQuery->orderBy('name', 'asc'),
            default => $productsQuery->latest(),
        };

        $categories = Category::withCount([
            'products' => fn ($query) => $query->where('is_active', true),
        ])
            ->orderBy('name')
            ->get();

        return view('shop.index', [
            'products' => $productsQuery->paginate(12)->withQueryString(),
            'categories' => $categories,
            'activeCategory' => $activeCategory,
            'search' => $search,
            'selectedCategory' => $categorySlug,
            'minPrice' => $minPrice,
            'maxPrice' => $maxPrice,
            'inStockOnly' => $inStockOnly,
            'sort' => $sort,
        ]);
    }

    public function show(Product $product): View
    {
        if (! $product->is_active) {
            abort(404);
        }

        $product->load(['category', 'images']);

        $relatedProducts = Product::with(['category', 'primaryImage'])
            ->where('is_active', true)
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->latest()
            ->take(4)
            ->get();

        return view('shop.show', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
        ]);
    }
}
