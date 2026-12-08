@extends('layouts.app')

@section('title', 'Admin Dashboard — ShopEase')

@section('content')
    <section class="py-5">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-2">
                        <i class="bi bi-shield-check me-1"></i> Protected Admin Area
                    </span>
                    <h1 class="h3 fw-bold mb-0">ShopEase Admin Dashboard</h1>
                </div>
                <div class="text-secondary small">
                    Signed in as <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->email }})
                </div>
            </div>

            <div class="row g-4">
                <div class="col-sm-6 col-lg-3">
                    <div class="card border-0 shadow-sm rounded-4 p-4">
                        <div class="text-secondary small fw-semibold mb-1">Total Products</div>
                        <div class="h2 fw-bold text-primary mb-0">{{ $totalProducts }}</div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="card border-0 shadow-sm rounded-4 p-4">
                        <div class="text-secondary small fw-semibold mb-1">Total Categories</div>
                        <div class="h2 fw-bold text-primary mb-0">{{ $totalCategories }}</div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="card border-0 shadow-sm rounded-4 p-4">
                        <div class="text-secondary small fw-semibold mb-1">Total Customers</div>
                        <div class="h2 fw-bold text-primary mb-0">{{ $totalCustomers }}</div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="card border-0 shadow-sm rounded-4 p-4">
                        <div class="text-secondary small fw-semibold mb-1">Total Orders</div>
                        <div class="h2 fw-bold text-primary mb-0">{{ $totalOrders }}</div>
                    </div>
                </div>
            </div>

            <div class="alert alert-info border-0 rounded-4 shadow-sm mt-4 mb-0">
                <i class="bi bi-check-circle-fill me-2"></i>
                <strong>Phase 3 Verified:</strong> Server-side <code>auth</code> and <code>admin</code> middleware are active. In Phase 4, this page will expand into the full Admin Dashboard layout with sidebar navigation, revenue analytics, and recent orders.
            </div>
        </div>
    </section>
@endsection
