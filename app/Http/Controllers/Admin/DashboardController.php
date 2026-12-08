<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalCustomers = User::where('role', User::ROLE_CUSTOMER)->count();
        $totalOrders = Order::count();

        // Exclude cancelled orders from total sales revenue
        $totalSales = (float) Order::where('status', '!=', Order::STATUS_CANCELLED)
            ->sum('total_amount');

        $statusCounts = [];
        foreach (Order::STATUSES as $status) {
            $statusCounts[$status] = Order::where('status', $status)->count();
        }

        $recentOrders = Order::with('user')
            ->withCount('items')
            ->latest()
            ->take(8)
            ->get();

        $lowStockProducts = Product::with('category')
            ->where('stock', '<=', 10)
            ->orderBy('stock')
            ->take(6)
            ->get();

        return view('admin.dashboard', [
            'totalProducts' => $totalProducts,
            'totalCategories' => $totalCategories,
            'totalCustomers' => $totalCustomers,
            'totalOrders' => $totalOrders,
            'totalSales' => $totalSales,
            'statusCounts' => $statusCounts,
            'recentOrders' => $recentOrders,
            'lowStockProducts' => $lowStockProducts,
        ]);
    }
}
