@extends('layouts.app')

@section('title', 'ShopEase — Modern Online Store')

@section('content')
    @php
        $categories = [
            ['name' => 'Electronics', 'count' => '24 items', 'image' => 'images/categories/electronics.png'],
            ['name' => 'Fashion', 'count' => '18 items', 'image' => 'images/categories/fashion.png'],
            ['name' => 'Home & Living', 'count' => '15 items', 'image' => 'images/categories/home-living.png'],
            ['name' => 'Sports', 'count' => '12 items', 'image' => 'images/categories/sports.png'],
            ['name' => 'Accessories', 'count' => '20 items', 'image' => 'images/categories/accessories.png'],
        ];

        $featuredProducts = [
            ['name' => 'Studio Pro Wireless Headphones', 'category' => 'Electronics', 'price' => 149.00, 'stock' => 18, 'badge' => 'Best Seller', 'image' => 'images/products/headphones.png'],
            ['name' => 'Pulse Smart Watch Series 5', 'category' => 'Electronics', 'price' => 199.00, 'stock' => 12, 'badge' => 'Featured', 'image' => 'images/products/smartwatch.png'],
            ['name' => 'AeroRun Performance Sneakers', 'category' => 'Sports', 'price' => 119.50, 'stock' => 9, 'badge' => 'Trending', 'image' => 'images/products/sneakers.png'],
            ['name' => 'Urban Tech Commuter Backpack', 'category' => 'Accessories', 'price' => 79.00, 'stock' => 25, 'badge' => 'In Stock', 'image' => 'images/products/backpack.png'],
            ['name' => 'KeyCraft Mechanical Keyboard', 'category' => 'Electronics', 'price' => 129.00, 'stock' => 7, 'badge' => 'Popular', 'image' => 'images/products/keyboard.png'],
            ['name' => 'SonicPods ANC Earbuds', 'category' => 'Electronics', 'price' => 89.00, 'stock' => 30, 'badge' => 'Save 15%', 'image' => 'images/products/earbuds.png'],
            ['name' => 'Lumina Minimalist Desk Lamp', 'category' => 'Home & Living', 'price' => 54.00, 'stock' => 14, 'badge' => 'In Stock', 'image' => 'images/products/lamp.png'],
            ['name' => 'Nova Polarized Sunglasses', 'category' => 'Accessories', 'price' => 65.00, 'stock' => 0, 'badge' => 'Out of Stock', 'image' => 'images/products/sunglasses.png'],
        ];

        $newArrivals = [
            ['name' => 'BrewMaster Compact Espresso Maker', 'category' => 'Home & Living', 'price' => 249.00, 'stock' => 10, 'image' => 'images/products/coffee-maker.png'],
            ['name' => 'Nordic Lightweight Wind Jacket', 'category' => 'Fashion', 'price' => 94.00, 'stock' => 16, 'image' => 'images/products/jacket.png'],
            ['name' => 'EchoMini Bluetooth Speaker', 'category' => 'Electronics', 'price' => 59.00, 'stock' => 22, 'image' => 'images/products/speaker.png'],
            ['name' => 'HydroPeak Insulated Bottle 750ml', 'category' => 'Sports', 'price' => 32.00, 'stock' => 40, 'image' => 'images/products/bottle.png'],
        ];
    @endphp

    {{-- Hero Banner --}}
    <section class="se-hero">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <span class="se-hero-pill mb-3">
                        <i class="bi bi-stars"></i> New Season Collection 2026
                    </span>
                    <h1 class="se-hero-title mb-3">
                        Elevate Your Everyday with <span class="se-gradient-text">ShopEase</span>
                    </h1>
                    <p class="lead text-secondary mb-4">
                        Discover curated electronics, modern fashion, and minimalist essentials—delivered fast with secure Cash on Delivery checkout.
                    </p>
                    <div class="d-flex flex-wrap gap-3 mb-4">
                        <a href="#featured" class="btn btn-se-primary btn-lg px-4">
                            Shop Now <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                        <a href="#categories" class="btn btn-se-outline btn-lg px-4">
                            Browse Categories
                        </a>
                    </div>
                    <div class="d-flex flex-wrap gap-4 pt-2 text-secondary small fw-semibold">
                        <span><i class="bi bi-check-circle-fill text-primary me-1"></i> 100% Authentic Products</span>
                        <span><i class="bi bi-check-circle-fill text-primary me-1"></i> Fast Local Delivery</span>
                        <span><i class="bi bi-check-circle-fill text-primary me-1"></i> Easy 30-Day Returns</span>
                    </div>
                </div>
                <div class="col-lg-6">
                    <img src="{{ asset('images/banners/hero-showcase.png') }}" alt="ShopEase Featured Collection" class="se-hero-img">
                </div>
            </div>
        </div>
    </section>

    {{-- Trust Highlights --}}
    <section id="about" class="py-5">
        <div class="container">
            <div class="row g-3">
                <div class="col-md-6 col-lg-3">
                    <div class="se-trust-item">
                        <div class="se-trust-icon"><i class="bi bi-truck"></i></div>
                        <div>
                            <div class="fw-bold small">Free Shipping</div>
                            <div class="text-secondary small">On orders over $50</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="se-trust-item">
                        <div class="se-trust-icon"><i class="bi bi-shield-check"></i></div>
                        <div>
                            <div class="fw-bold small">Secure Checkout</div>
                            <div class="text-secondary small">Protected transactions</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="se-trust-item">
                        <div class="se-trust-icon"><i class="bi bi-arrow-repeat"></i></div>
                        <div>
                            <div class="fw-bold small">30-Day Returns</div>
                            <div class="text-secondary small">Hassle-free guarantee</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="se-trust-item">
                        <div class="se-trust-icon"><i class="bi bi-headset"></i></div>
                        <div>
                            <div class="fw-bold small">24/7 Support</div>
                            <div class="text-secondary small">Always here to help</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Popular Categories --}}
    <section id="categories" class="py-4">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <span class="text-primary fw-bold small text-uppercase">Browse by Department</span>
                    <h2 class="fw-bold mb-0">Popular Categories</h2>
                </div>
                <a href="#featured" class="text-decoration-none fw-semibold text-primary">
                    View all <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-4">
                @foreach ($categories as $category)
                    <div class="col">
                        <a href="#featured" class="se-category-card">
                            <div class="overflow-hidden">
                                <img src="{{ asset($category['image']) }}" alt="{{ $category['name'] }}" class="se-category-img">
                            </div>
                            <div class="p-3 text-center">
                                <div class="fw-bold">{{ $category['name'] }}</div>
                                <div class="text-secondary small">{{ $category['count'] }}</div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Featured Products --}}
    <section id="featured" class="py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <span class="text-primary fw-bold small text-uppercase">Handpicked for You</span>
                    <h2 class="fw-bold mb-0">Featured Products</h2>
                </div>
                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">
                    UI Preview &middot; Database connects in Phase 2–6
                </span>
            </div>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
                @foreach ($featuredProducts as $product)
                    <div class="col">
                        <div class="se-product-card">
                            <div class="se-product-thumb">
                                <img src="{{ asset($product['image']) }}" alt="{{ $product['name'] }}">
                                @if ($product['stock'] === 0)
                                    <span class="se-badge-float bg-danger text-white">Out of Stock</span>
                                @else
                                    <span class="se-badge-float bg-white text-primary shadow-sm">{{ $product['badge'] }}</span>
                                @endif
                            </div>
                            <div class="p-3 d-flex flex-column flex-grow-1">
                                <div class="small text-secondary mb-1">{{ $product['category'] }}</div>
                                <h3 class="h6 fw-bold mb-2">{{ $product['name'] }}</h3>
                                <div class="d-flex justify-content-between align-items-center mt-auto pt-2">
                                    <span class="se-price">${{ number_format($product['price'], 2) }}</span>
                                    @if ($product['stock'] > 0)
                                        <span class="small text-success fw-semibold">{{ $product['stock'] }} in stock</span>
                                    @else
                                        <span class="small text-danger fw-semibold">Unavailable</span>
                                    @endif
                                </div>
                                <button
                                    type="button"
                                    class="btn {{ $product['stock'] > 0 ? 'btn-se-primary js-preview-cart' : 'btn-secondary' }} w-100 mt-3 py-2"
                                    data-product-name="{{ $product['name'] }}"
                                    @disabled($product['stock'] === 0)
                                >
                                    <i class="bi bi-cart-plus me-1"></i>
                                    {{ $product['stock'] > 0 ? 'Add to Cart' : 'Out of Stock' }}
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Promotional Section --}}
    <section id="promo" class="py-4">
        <div class="container">
            <div class="se-promo-banner p-4 p-lg-5">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <span class="badge bg-warning text-dark rounded-pill px-3 py-2 mb-3 fw-bold">LIMITED TIME OFFER</span>
                        <h2 class="display-6 fw-bold mb-3">Save Up to 30% on Smart Tech &amp; Lifestyle Gear</h2>
                        <p class="text-white-50 mb-4 fs-5">
                            Upgrade your workspace and daily carry with our newest arrivals. Fast delivery straight to your door.
                        </p>
                        <a href="#new-arrivals" class="btn btn-light btn-lg fw-bold px-4 rounded-3 text-primary">
                            Explore New Arrivals <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                    <div class="col-lg-5 text-center">
                        <img src="{{ asset('images/banners/promo-sale.png') }}" alt="Seasonal Sale" class="img-fluid rounded-4 shadow">
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- New Arrivals --}}
    <section id="new-arrivals" class="py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <span class="text-primary fw-bold small text-uppercase">Just Dropped</span>
                    <h2 class="fw-bold mb-0">New Arrivals</h2>
                </div>
            </div>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
                @foreach ($newArrivals as $product)
                    <div class="col">
                        <div class="se-product-card">
                            <div class="se-product-thumb">
                                <img src="{{ asset($product['image']) }}" alt="{{ $product['name'] }}">
                                <span class="se-badge-float bg-primary text-white">New</span>
                            </div>
                            <div class="p-3 d-flex flex-column flex-grow-1">
                                <div class="small text-secondary mb-1">{{ $product['category'] }}</div>
                                <h3 class="h6 fw-bold mb-2">{{ $product['name'] }}</h3>
                                <div class="d-flex justify-content-between align-items-center mt-auto pt-2">
                                    <span class="se-price">${{ number_format($product['price'], 2) }}</span>
                                    <span class="small text-success fw-semibold">{{ $product['stock'] }} in stock</span>
                                </div>
                                <button
                                    type="button"
                                    class="btn btn-se-outline w-100 mt-3 py-2 js-preview-cart"
                                    data-product-name="{{ $product['name'] }}"
                                >
                                    <i class="bi bi-cart-plus me-1"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
