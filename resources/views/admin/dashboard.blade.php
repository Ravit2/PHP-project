@extends('layouts.admin')

@section('title', 'Admin Dashboard — ShopEase')
@section('page_title', 'Dashboard Overview')

@section('content')
    {{-- KPI Metric Cards --}}
    <div class="row g-3 g-lg-4 mb-4">
        <div class="col-sm-6 col-xl">
            <div class="admin-stat-card">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="text-secondary small fw-semibold">Total Sales</span>
                    <span class="admin-stat-icon bg-success-subtle text-success"><i class="bi bi-currency-dollar"></i></span>
                </div>
                <div class="h3 fw-bold mb-1">${{ number_format($totalSales, 2) }}</div>
                <div class="small text-secondary">Excludes cancelled orders</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl">
            <div class="admin-stat-card">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="text-secondary small fw-semibold">Total Orders</span>
                    <span class="admin-stat-icon bg-primary-subtle text-primary"><i class="bi bi-receipt"></i></span>
                </div>
                <div class="h3 fw-bold mb-1">{{ $totalOrders }}</div>
                <div class="small text-secondary">{{ $statusCounts['pending'] ?? 0 }} pending review</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl">
            <div class="admin-stat-card">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="text-secondary small fw-semibold">Total Products</span>
                    <span class="admin-stat-icon bg-info-subtle text-info"><i class="bi bi-box-seam"></i></span>
                </div>
                <div class="h3 fw-bold mb-1">{{ $totalProducts }}</div>
                <div class="small text-secondary">Catalog inventory</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl">
            <div class="admin-stat-card">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="text-secondary small fw-semibold">Total Categories</span>
                    <span class="admin-stat-icon bg-warning-subtle text-warning"><i class="bi bi-tags"></i></span>
                </div>
                <div class="h3 fw-bold mb-1">{{ $totalCategories }}</div>
                <div class="small text-secondary">Store departments</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl">
            <div class="admin-stat-card">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="text-secondary small fw-semibold">Total Customers</span>
                    <span class="admin-stat-icon bg-secondary-subtle text-dark"><i class="bi bi-people"></i></span>
                </div>
                <div class="h3 fw-bold mb-1">{{ $totalCustomers }}</div>
                <div class="small text-secondary">Registered buyers</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Recent Orders Table --}}
        <div class="col-lg-8">
            <div class="admin-card h-100">
                <div class="admin-card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="h6 fw-bold mb-0">Recent Orders</h2>
                        <small class="text-secondary">Latest customer purchases across ShopEase</small>
                    </div>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-primary rounded-3">
                        View All Orders
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light small text-uppercase text-secondary">
                            <tr>
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Items</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentOrders as $order)
                                <tr>
                                    <td class="fw-semibold">{{ $order->order_number }}</td>
                                    <td>
                                        <div class="fw-semibold small">{{ $order->customer_name }}</div>
                                        <div class="text-secondary" style="font-size: 0.78rem;">{{ $order->customer_email }}</div>
                                    </td>
                                    <td>{{ $order->items_count }}</td>
                                    <td class="fw-bold">${{ number_format((float) $order->total_amount, 2) }}</td>
                                    <td>
                                        <span class="badge rounded-pill {{ $order->statusBadgeClass() }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-light border rounded-3">
                                            Manage
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-secondary py-4">No orders placed yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Right Column: Order Status Breakdown & Low Stock Alerts --}}
        <div class="col-lg-4 d-flex flex-column gap-4">
            <div class="admin-card">
                <div class="admin-card-header">
                    <h2 class="h6 fw-bold mb-0">Order Status Breakdown</h2>
                </div>
                <div class="p-3 d-grid gap-2">
                    @foreach ($statusCounts as $status => $count)
                        <a href="{{ route('admin.orders.index', ['status' => $status]) }}" class="d-flex justify-content-between align-items-center text-decoration-none text-dark p-2 rounded-3 bg-light">
                            <span class="fw-semibold small">{{ ucfirst($status) }}</span>
                            <span class="badge bg-dark rounded-pill">{{ $count }}</span>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="admin-card">
                <div class="admin-card-header">
                    <h2 class="h6 fw-bold mb-0">Low &amp; Out-of-Stock Alerts</h2>
                </div>
                <div class="list-group list-group-flush">
                    @forelse ($lowStockProducts as $product)
                        <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <div>
                                <div class="fw-semibold small">{{ $product->name }}</div>
                                <div class="text-secondary" style="font-size: 0.78rem;">{{ $product->category?->name }}</div>
                            </div>
                            <span class="badge {{ $product->stock === 0 ? 'bg-danger' : 'bg-warning text-dark' }} rounded-pill">
                                {{ $product->stock === 0 ? 'Out of Stock' : $product->stock . ' left' }}
                            </span>
                        </div>
                    @empty
                        <div class="p-4 text-center text-secondary small">All products are well stocked.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
