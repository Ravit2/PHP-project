<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount([
            'products' => fn ($query) => $query->where('is_active', true),
        ])
            ->orderBy('name')
            ->get();

        $featuredProducts = Product::with(['category', 'primaryImage'])
            ->where('is_active', true)
            ->where('is_featured', true)
            ->latest()
            ->take(8)
            ->get();

        $newArrivals = Product::with(['category', 'primaryImage'])
            ->where('is_active', true)
            ->latest()
            ->take(4)
            ->get();

        $heroProduct = $featuredProducts->first() ?? $newArrivals->first();

        return view('home', [
            'categories' => $categories,
            'featuredProducts' => $featuredProducts,
            'newArrivals' => $newArrivals,
            'heroProduct' => $heroProduct,
            'totalActiveProducts' => Product::where('is_active', true)->count(),
        ]);
    }
}
