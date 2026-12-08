@extends('layouts.app')

@section('title', 'ShopEase — Modern Online Store')

@section('content')
    {{-- Hero Section --}}
    <section class="py-5" style="background: radial-gradient(circle at top right, #eef2ff 0%, #f8fafc 45%, #ffffff 100%);">
        <div class="container py-lg-4">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-3 fw-semibold">
                        <i class="bi bi-stars me-1"></i> {{ $totalActiveProducts }} Curated Products Live
                    </span>
                    <h1 class="display-5 fw-extrabold mb-3" style="letter-spacing: -0.02em;">
                        Elevate Your Everyday with <span class="se-gradient-text">ShopEase</span>
                    </h1>
                    <p class="lead text-secondary mb-4">
                        Discover modern electronics, minimalist workspace gear, lifestyle fashion, and daily carry essentials — backed by fast checkout and reliable delivery.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('shop.index') }}" class="btn btn-se-primary btn-lg px-4 py-3">
                            Shop Collection <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                        <a href="#categories" class="btn btn-se-outline btn-lg px-4 py-3">
                            Browse Categories
                        </a>
                    </div>

                    <div class="row g-3 mt-4 pt-3 border-top">
                        <div class="col-4">
                            <div class="fw-bold fs-5 text-dark">Free Shipping</div>
                            <small class="text-secondary">On orders over $75</small>
                        </div>
                        <div class="col-4">
                            <div class="fw-bold fs-5 text-dark">Live Stock</div>
                            <small class="text-secondary">Real-time inventory</small>
                        </div>
                        <div class="col-4">
                            <div class="fw-bold fs-5 text-dark">Secure Pay</div>
                            <small class="text-secondary">Protected checkout</small>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    @if ($heroProduct !== null)
                        <div class="card border-0 shadow-lg rounded-4 overflow-hidden bg-white p-4 position-relative">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">
                                    Spotlight Pick
                                </span>
                                <span class="fw-bold text-primary fs-5">
                                    ${{ number_format((float) $heroProduct->price, 2) }}
                                </span>
                            </div>
                            <a href="{{ route('shop.show', $heroProduct) }}" class="d-block text-center bg-light rounded-4 p-4 mb-3">
                                <img
                                    src="{{ $heroProduct->primary_image_url }}"
                                    alt="{{ $heroProduct->name }}"
                                    class="img-fluid"
                                    style="max-height: 290px; object-fit: contain;"
                                >
                            </a>
                            <div class="d-flex justify-content-between align-items-center gap-3">
                                <div>
                                    <div class="small text-secondary">{{ $heroProduct->category?->name }}</div>
                                    <h2 class="h5 fw-bold mb-0">{{ $heroProduct->name }}</h2>
                                </div>
                                <a href="{{ route('shop.show', $heroProduct) }}" class="btn btn-se-primary px-4">
                                    View Item
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Categories Section --}}
    <section id="categories" class="py-5">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <span class="text-primary fw-bold small text-uppercase">Departments</span>
                    <h2 class="h3 fw-bold mb-0">Shop by Category</h2>
                </div>
                <a href="{{ route('shop.index') }}" class="btn btn-se-outline btn-sm px-3">
                    Explore All Products <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="row g-3 g-lg-4 row-cols-2 row-cols-md-3 row-cols-lg-5">
                @forelse ($categories as $category)
                    <div class="col">
                        <a href="{{ route('shop.index', ['category' => $category->slug]) }}" class="card border-0 shadow-sm rounded-4 h-100 text-decoration-none text-dark p-3 text-center se-category-card">
                            <div class="bg-light rounded-4 p-3 mb-3 d-flex align-items-center justify-content-center" style="height: 120px;">
                                <img
                                    src="{{ $category->image_url }}"
                                    alt="{{ $category->name }}"
                                    class="img-fluid"
                                    style="max-height: 95px; object-fit: contain;"
                                    loading="lazy"
                                >
                            </div>
                            <h3 class="h6 fw-bold mb-1">{{ $category->name }}</h3>
                            <span class="small text-secondary">
                                {{ $category->products_count }} {{ Str::plural('item', $category->products_count) }}
                            </span>
                        </a>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-light border rounded-4 text-center py-4">No categories available yet.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Featured Products --}}
    <section id="featured" class="py-5 bg-light bg-opacity-50">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <span class="text-primary fw-bold small text-uppercase">Top Picks</span>
                    <h2 class="h3 fw-bold mb-0">Featured Products</h2>
                </div>
                <a href="{{ route('shop.index') }}" class="btn btn-se-outline btn-sm px-3">
                    View Full Catalog <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="row g-4 row-cols-1 row-cols-sm-2 row-cols-lg-4">
                @forelse ($featuredProducts as $product)
                    <div class="col">
                        @include('partials.product-card', ['product' => $product])
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-light border rounded-4 text-center py-4">No featured products available yet.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Promo Banner --}}
    <section id="promo" class="py-5">
        <div class="container">
            <div class="rounded-4 p-4 p-lg-5 text-white shadow-sm" style="background: linear-gradient(135deg, #4f46e5, #7c3aed);">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <span class="badge bg-white text-primary rounded-pill px-3 py-2 mb-3 fw-bold">Season Highlight</span>
                        <h2 class="h2 fw-bold mb-2">Upgrade Your Tech &amp; Home Workspace</h2>
                        <p class="mb-0 opacity-75">
                            Filter by category, budget, and live stock availability to find the exact gear you need in seconds.
                        </p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="{{ route('shop.index', ['in_stock' => 1]) }}" class="btn btn-light text-primary fw-bold btn-lg rounded-3 px-4">
                            Shop In-Stock Now <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- New Arrivals --}}
    <section id="new-arrivals" class="py-5">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <span class="text-primary fw-bold small text-uppercase">Just Added</span>
                    <h2 class="h3 fw-bold mb-0">New Arrivals</h2>
                </div>
                <a href="{{ route('shop.index', ['sort' => 'newest']) }}" class="btn btn-se-outline btn-sm px-3">
                    See Latest <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="row g-4 row-cols-1 row-cols-sm-2 row-cols-lg-4">
                @foreach ($newArrivals as $product)
                    <div class="col">
                        @include('partials.product-card', ['product' => $product])
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Why ShopEase / About --}}
    <section id="about" class="py-5 bg-light bg-opacity-50">
        <div class="container">
            <div class="row g-4 text-center">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                        <div class="fs-2 text-primary mb-2"><i class="bi bi-truck"></i></div>
                        <h3 class="h6 fw-bold">Fast Local &amp; Nationwide Delivery</h3>
                        <p class="small text-secondary mb-0">Reliable dispatch with clear order tracking from confirmation to delivery.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                        <div class="fs-2 text-primary mb-2"><i class="bi bi-shield-check"></i></div>
                        <h3 class="h6 fw-bold">Verified Inventory &amp; Pricing</h3>
                        <p class="small text-secondary mb-0">Every product reflects real-time stock quantities directly from our catalog.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                        <div class="fs-2 text-primary mb-2"><i class="bi bi-arrow-repeat"></i></div>
                        <h3 class="h6 fw-bold">Easy Returns &amp; Support</h3>
                        <p class="small text-secondary mb-0">Friendly customer assistance and transparent order cancellation handling.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
