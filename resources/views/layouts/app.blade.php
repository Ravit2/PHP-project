<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="cart-add-url" content="{{ route('cart.add') }}">
    <title>@yield('title', 'ShopEase — Modern Online Store')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/shopease.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    @php
        $navbarCartCount = array_sum(session('shopease_cart', []));
    @endphp

    {{-- Navigation Bar --}}
    <nav class="navbar navbar-expand-lg sticky-top se-navbar py-3">
        <div class="container">
            <a class="navbar-brand se-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                <span class="se-brand-icon"><i class="bi bi-bag-heart-fill"></i></span>
                <span>Shop<span class="se-gradient-text">Ease</span></span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-1">
                    <li class="nav-item">
                        <a class="nav-link se-nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link se-nav-link {{ request()->routeIs('shop.*') ? 'active' : '' }}" href="{{ route('shop.index') }}">Shop</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link se-nav-link" href="{{ route('home') }}#categories">Categories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link se-nav-link" href="{{ route('home') }}#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link se-nav-link" href="#contact">Contact</a>
                    </li>
                </ul>

                <form method="GET" action="{{ route('shop.index') }}" class="se-search-wrap me-lg-3 my-2 my-lg-0" role="search">
                    <i class="bi bi-search se-search-icon"></i>
                    <input
                        class="form-control se-search-input"
                        type="search"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Search products..."
                        aria-label="Search products"
                    >
                </form>

                <div class="d-flex align-items-center gap-2 mt-2 mt-lg-0">
                    <a href="{{ route('cart.index') }}" class="btn btn-light position-relative rounded-circle p-2 border {{ request()->routeIs('cart.*') ? 'border-primary text-primary' : '' }}" style="width:42px;height:42px;" title="Shopping Cart">
                        <i class="bi bi-cart3 fs-5"></i>
                        <span id="cart-count-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary">{{ $navbarCartCount }}</span>
                    </a>

                    @guest
                        <a href="{{ route('login') }}" class="btn btn-se-outline btn-sm px-3 py-2">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-se-primary btn-sm px-3 py-2">Register</a>
                    @else
                        <div class="dropdown">
                            <button class="btn btn-se-outline btn-sm px-3 py-2 dropdown-toggle d-inline-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle text-primary"></i>
                                <span>{{ auth()->user()->name }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-4 p-2 mt-2">
                                <li class="px-3 py-2 border-bottom mb-1">
                                    <div class="fw-bold small">{{ auth()->user()->name }}</div>
                                    <div class="text-secondary" style="font-size: 0.78rem;">{{ auth()->user()->email }}</div>
                                    <span class="badge {{ auth()->user()->isAdmin() ? 'bg-primary' : 'bg-secondary-subtle text-dark' }} mt-1">
                                        {{ ucfirst(auth()->user()->role) }}
                                    </span>
                                </li>
                                @if (auth()->user()->isAdmin())
                                    <li>
                                        <a class="dropdown-item rounded-3 py-2" href="{{ route('admin.dashboard') }}">
                                            <i class="bi bi-speedometer2 me-2 text-primary"></i>Admin Dashboard
                                        </a>
                                    </li>
                                @endif
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item rounded-3 py-2 text-danger">
                                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    {{-- Flash Notifications --}}
    @if (session('success') || session('error'))
        <div class="container mt-3">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-check-circle-fill"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    {{-- Toast Notification --}}
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="shopeaseToast" class="toast align-items-center text-bg-dark border-0 rounded-4" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body d-flex align-items-center gap-2">
                    <i id="shopeaseToastIcon" class="bi bi-check-circle-fill text-success"></i>
                    <span id="shopeaseToastMsg">Item updated</span>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>

    {{-- Footer --}}
    <footer id="contact" class="se-footer mt-5">
        <div class="container">
            <div class="row g-4 pb-4 border-bottom border-secondary border-opacity-25">
                <div class="col-lg-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="se-brand-icon"><i class="bi bi-bag-heart-fill"></i></span>
                        <span class="fs-4 fw-bold text-white">ShopEase</span>
                    </div>
                    <p class="small text-secondary mb-3">
                        Modern online shopping built with Laravel 12, MySQL, Bootstrap 5, and Fetch API. Fast, secure, and mobile-friendly.
                    </p>
                    <div class="d-flex gap-2">
                        <a href="#" class="se-social-btn" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="se-social-btn" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="se-social-btn" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>
                        <a href="#" class="se-social-btn" aria-label="GitHub"><i class="bi bi-github"></i></a>
                    </div>
                </div>
                <div class="col-6 col-lg-2">
                    <h6 class="text-white fw-bold mb-3">Shop</h6>
                    <ul class="list-unstyled small d-grid gap-2">
                        <li><a href="{{ route('shop.index') }}">All Products</a></li>
                        <li><a href="{{ route('home') }}#featured">Featured Products</a></li>
                        <li><a href="{{ route('home') }}#new-arrivals">New Arrivals</a></li>
                        <li><a href="{{ route('cart.index') }}">Shopping Cart</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-3">
                    <h6 class="text-white fw-bold mb-3">Customer Care</h6>
                    <ul class="list-unstyled small d-grid gap-2">
                        <li><a href="{{ route('shop.index', ['in_stock' => 1]) }}">In-Stock Deals</a></li>
                        <li><a href="{{ route('login') }}">My Account</a></li>
                        <li><a href="{{ route('register') }}">Create Account</a></li>
                        <li><a href="{{ route('home') }}#about">Why ShopEase</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h6 class="text-white fw-bold mb-3">Contact Us</h6>
                    <ul class="list-unstyled small d-grid gap-2 text-secondary">
                        <li><i class="bi bi-geo-alt me-2 text-primary"></i>Phnom Penh, Cambodia</li>
                        <li><i class="bi bi-envelope me-2 text-primary"></i>support@shopease.local</li>
                        <li><i class="bi bi-telephone me-2 text-primary"></i>+855 12 345 678</li>
                    </ul>
                </div>
            </div>
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center pt-4 small text-secondary">
                <span>&copy; {{ date('Y') }} ShopEase Online Store. All rights reserved.</span>
                <span>PHP {{ PHP_VERSION }} &middot; Laravel {{ app()->version() }}</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/shopease.js') }}"></script>
    @stack('scripts')
</body>
</html>
