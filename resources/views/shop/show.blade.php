@extends('layouts.app')

@section('title', $product->name . ' — ShopEase')

@section('content')
    <section class="py-4 border-bottom bg-light bg-opacity-50">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb small mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('shop.index') }}" class="text-decoration-none">Shop</a></li>
                    @if ($product->category !== null)
                        <li class="breadcrumb-item">
                            <a href="{{ route('shop.index', ['category' => $product->category->slug]) }}" class="text-decoration-none">
                                {{ $product->category->name }}
                            </a>
                        </li>
                    @endif
                    <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row g-5 align-items-start">
                {{-- Left Column: Image Gallery --}}
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm rounded-4 p-4 bg-light text-center mb-3">
                        <img
                            id="mainProductImage"
                            src="{{ $product->primary_image_url }}"
                            alt="{{ $product->name }}"
                            class="img-fluid mx-auto"
                            style="max-height: 420px; object-fit: contain;"
                        >
                    </div>

                    @if ($product->images->count() > 1)
                        <div class="d-flex flex-wrap gap-2">
                            @foreach ($product->images as $index => $image)
                                <button
                                    type="button"
                                    class="btn p-1 border rounded-3 bg-white js-gallery-thumb {{ $index === 0 ? 'border-primary border-2' : '' }}"
                                    data-image-url="{{ $image->url }}"
                                    style="width: 76px; height: 76px;"
                                >
                                    <img
                                        src="{{ $image->url }}"
                                        alt="{{ $product->name }} thumbnail {{ $index + 1 }}"
                                        class="w-100 h-100 rounded-2"
                                        style="object-fit: contain;"
                                    >
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Right Column: Product Information & Purchase Controls --}}
                <div class="col-lg-6">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        @if ($product->category !== null)
                            <a href="{{ route('shop.index', ['category' => $product->category->slug]) }}" class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 text-decoration-none">
                                {{ $product->category->name }}
                            </a>
                        @endif
                        @if ($product->is_featured)
                            <span class="badge bg-warning-subtle text-dark rounded-pill px-3 py-2">
                                <i class="bi bi-star-fill text-warning me-1"></i>Featured
                            </span>
                        @endif
                    </div>

                    <h1 class="h2 fw-bold mb-3">{{ $product->name }}</h1>

                    <div class="d-flex align-items-center gap-3 mb-4">
                        <span class="display-6 fw-bold text-primary">${{ number_format((float) $product->price, 2) }}</span>

                        @if ($product->stock === 0)
                            <span class="badge bg-danger rounded-pill px-3 py-2">Out of Stock</span>
                        @elseif ($product->stock <= 10)
                            <span class="badge bg-warning text-dark rounded-pill px-3 py-2">Low Stock — {{ $product->stock }} remaining</span>
                        @else
                            <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">
                                <i class="bi bi-check-circle-fill me-1"></i>In Stock ({{ $product->stock }} available)
                            </span>
                        @endif
                    </div>

                    <div class="mb-4">
                        <h2 class="h6 fw-bold text-uppercase text-secondary small mb-2">Description</h2>
                        <p class="text-secondary mb-0" style="line-height: 1.75;">
                            {!! nl2br(e($product->description)) !!}
                        </p>
                    </div>

                    @if ($product->isInStock())
                        <div class="card border-0 bg-light rounded-4 p-4 mb-4">
                            <div class="row g-3 align-items-end">
                                <div class="col-sm-4">
                                    <label for="detailQuantity" class="form-label small fw-semibold">Quantity</label>
                                    <input
                                        type="number"
                                        id="detailQuantity"
                                        min="1"
                                        max="{{ $product->stock }}"
                                        value="1"
                                        class="form-control form-control-lg rounded-3"
                                    >
                                </div>
                                <div class="col-sm-8">
                                    <button
                                        type="button"
                                        class="btn btn-se-primary btn-lg w-100 py-2 js-add-to-cart"
                                        data-product-id="{{ $product->id }}"
                                        data-product-name="{{ $product->name }}"
                                        data-quantity-input="detailQuantity"
                                    >
                                        <i class="bi bi-cart-plus me-2"></i>Add to Cart
                                    </button>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-danger border-0 rounded-4 mb-4">
                            <i class="bi bi-exclamation-circle-fill me-2"></i>
                            This item is currently out of stock. Check back soon or explore related items below.
                        </div>
                    @endif

                    <div class="row g-3 pt-3 border-top small text-secondary">
                        <div class="col-sm-6 d-flex align-items-center gap-2">
                            <i class="bi bi-truck text-primary fs-5"></i>
                            <span>Fast dispatch across Cambodia</span>
                        </div>
                        <div class="col-sm-6 d-flex align-items-center gap-2">
                            <i class="bi bi-shield-check text-primary fs-5"></i>
                            <span>Genuine quality guarantee</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Related Products --}}
            @if ($relatedProducts->count() > 0)
                <div class="mt-5 pt-5 border-top">
                    <div class="d-flex justify-content-between align-items-end mb-4">
                        <div>
                            <span class="text-primary fw-bold small text-uppercase">More Like This</span>
                            <h2 class="h4 fw-bold mb-0">Related Products</h2>
                        </div>
                        @if ($product->category !== null)
                            <a href="{{ route('shop.index', ['category' => $product->category->slug]) }}" class="btn btn-se-outline btn-sm px-3">
                                More in {{ $product->category->name }}
                            </a>
                        @endif
                    </div>

                    <div class="row g-4 row-cols-1 row-cols-sm-2 row-cols-lg-4">
                        @foreach ($relatedProducts as $related)
                            <div class="col">
                                @include('partials.product-card', ['product' => $related])
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const mainImg = document.getElementById('mainProductImage');
        const thumbs = document.querySelectorAll('.js-gallery-thumb');

        if (!mainImg || thumbs.length === 0) {
            return;
        }

        thumbs.forEach((thumb) => {
            thumb.addEventListener('click', () => {
                const newSrc = thumb.getAttribute('data-image-url');
                if (newSrc) {
                    mainImg.src = newSrc;
                }
                thumbs.forEach((btn) => btn.classList.remove('border-primary', 'border-2'));
                thumb.classList.add('border-primary', 'border-2');
            });
        });
    });
</script>
@endpush
