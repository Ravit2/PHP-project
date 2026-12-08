@extends('layouts.app')

@section('title', 'Shopping Cart — ShopEase')

@section('content')
    <section class="py-4 border-bottom bg-light bg-opacity-50">
        <div class="container">
            <nav aria-label="breadcrumb" class="mb-2">
                <ol class="breadcrumb small mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('shop.index') }}" class="text-decoration-none">Shop</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Shopping Cart</li>
                </ol>
            </nav>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h1 class="h3 fw-bold mb-0">Your Shopping Cart</h1>
                <a href="{{ route('shop.index') }}" class="btn btn-se-outline btn-sm px-3">
                    <i class="bi bi-arrow-left me-1"></i>Continue Shopping
                </a>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            @if (count($cart['items']) > 0)
                <div class="row g-4" id="cartContent">
                    {{-- Cart Items List --}}
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                            <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center border-bottom">
                                <span class="fw-bold">
                                    Cart Items (<span id="cartItemsHeadingCount">{{ $cart['total_quantity'] }}</span>)
                                </span>
                                <form method="POST" action="{{ route('cart.clear') }}" onsubmit="return confirm('Clear all items from your cart?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-link btn-sm text-danger text-decoration-none p-0 fw-semibold">
                                        <i class="bi bi-trash me-1"></i>Clear Cart
                                    </button>
                                </form>
                            </div>

                            <div class="divide-y" id="cartItemsContainer">
                                @foreach ($cart['items'] as $item)
                                    @php
                                        $product = $item['product'];
                                    @endphp
                                    <div
                                        class="p-4 border-bottom js-cart-row"
                                        data-product-id="{{ $product->id }}"
                                        data-update-url="{{ route('cart.update', $product) }}"
                                        data-remove-url="{{ route('cart.remove', $product->id) }}"
                                    >
                                        <div class="row g-3 align-items-center">
                                            <div class="col-3 col-sm-2">
                                                <a href="{{ route('shop.show', $product) }}" class="d-block bg-light rounded-3 p-2 text-center">
                                                    <img
                                                        src="{{ $product->primary_image_url }}"
                                                        alt="{{ $product->name }}"
                                                        class="img-fluid"
                                                        style="max-height: 70px; object-fit: contain;"
                                                    >
                                                </a>
                                            </div>

                                            <div class="col-9 col-sm-5">
                                                @if ($product->category !== null)
                                                    <div class="small text-primary fw-semibold">{{ $product->category->name }}</div>
                                                @endif
                                                <a href="{{ route('shop.show', $product) }}" class="fw-bold text-dark text-decoration-none d-block mb-1">
                                                    {{ $product->name }}
                                                </a>
                                                <div class="small text-secondary">
                                                    ${{ number_format($item['unit_price'], 2) }} each &middot; {{ $product->stock }} in stock
                                                </div>
                                            </div>

                                            <div class="col-7 col-sm-3">
                                                <div class="input-group input-group-sm" style="max-width: 132px;">
                                                    <button
                                                        type="button"
                                                        class="btn btn-outline-secondary js-cart-qty-dec"
                                                        aria-label="Decrease quantity"
                                                    >
                                                        <i class="bi bi-dash"></i>
                                                    </button>
                                                    <input
                                                        type="number"
                                                        min="1"
                                                        max="{{ $product->stock }}"
                                                        value="{{ $item['quantity'] }}"
                                                        class="form-control text-center fw-semibold js-cart-qty-input"
                                                        aria-label="Quantity"
                                                    >
                                                    <button
                                                        type="button"
                                                        class="btn btn-outline-secondary js-cart-qty-inc"
                                                        aria-label="Increase quantity"
                                                    >
                                                        <i class="bi bi-plus"></i>
                                                    </button>
                                                </div>
                                            </div>

                                            <div class="col-5 col-sm-2 text-end">
                                                <div class="fw-bold fs-6 mb-1">
                                                    $<span class="js-line-total">{{ number_format($item['line_total'], 2) }}</span>
                                                </div>
                                                <button
                                                    type="button"
                                                    class="btn btn-link btn-sm text-danger text-decoration-none p-0 js-cart-remove"
                                                >
                                                    <i class="bi bi-x-circle me-1"></i>Remove
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- Order Summary --}}
                    <div class="col-lg-4">
                        <div class="card border-0 shadow-sm rounded-4 p-4 sticky-lg-top" style="top: 96px;">
                            <h2 class="h5 fw-bold mb-4">Order Summary</h2>

                            <div class="d-flex justify-content-between mb-2 small">
                                <span class="text-secondary">Subtotal</span>
                                <span class="fw-semibold">$<span id="cartSubtotal">{{ number_format($cart['subtotal'], 2) }}</span></span>
                            </div>

                            <div class="d-flex justify-content-between mb-3 small">
                                <span class="text-secondary">Shipping</span>
                                <span class="fw-semibold" id="cartShippingWrap">
                                    @if ($cart['shipping'] <= 0)
                                        <span class="text-success">Free</span>
                                    @else
                                        $<span id="cartShipping">{{ number_format($cart['shipping'], 2) }}</span>
                                    @endif
                                </span>
                            </div>

                            <div class="small text-secondary bg-light rounded-3 p-2 mb-3">
                                <i class="bi bi-truck text-primary me-1"></i>
                                Free shipping on orders of <strong>$75.00</strong> or more.
                            </div>

                            <hr>

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <span class="fw-bold fs-5">Total</span>
                                <span class="fw-bold fs-4 text-primary">$<span id="cartTotal">{{ number_format($cart['total'], 2) }}</span></span>
                            </div>

                            <button type="button" class="btn btn-se-primary w-100 py-3 fs-6 mb-2" disabled title="Checkout will be enabled in Phase 8">
                                Proceed to Checkout <i class="bi bi-lock-fill ms-1"></i>
                            </button>
                            <div class="text-center small text-secondary">
                                Checkout &amp; order placement will be activated in Phase 8.
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="card border-0 shadow-sm rounded-4 p-5 text-center mx-auto" style="max-width: 560px;">
                    <div class="fs-1 text-primary mb-3"><i class="bi bi-cart-x"></i></div>
                    <h2 class="h4 fw-bold mb-2">Your Cart Is Empty</h2>
                    <p class="text-secondary small mb-4">
                        Looks like you haven't added any items yet. Explore our catalog and add your favorite products.
                    </p>
                    <div>
                        <a href="{{ route('shop.index') }}" class="btn btn-se-primary px-4 py-2">
                            Browse Products <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
