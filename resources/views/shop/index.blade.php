@extends('layouts.app')

@section('title', ($activeCategory !== null ? $activeCategory->name . ' — ' : '') . 'Shop Catalog — ShopEase')

@section('content')
    <section class="py-4 border-bottom bg-light bg-opacity-50">
        <div class="container">
            <nav aria-label="breadcrumb" class="mb-2">
                <ol class="breadcrumb small mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item {{ $activeCategory === null ? 'active' : '' }}">
                        @if ($activeCategory !== null)
                            <a href="{{ route('shop.index') }}" class="text-decoration-none">Shop</a>
                        @else
                            Shop
                        @endif
                    </li>
                    @if ($activeCategory !== null)
                        <li class="breadcrumb-item active" aria-current="page">{{ $activeCategory->name }}</li>
                    @endif
                </ol>
            </nav>

            <div class="d-flex flex-wrap justify-content-between align-items-end gap-2">
                <div>
                    <h1 class="h3 fw-bold mb-1">
                        {{ $activeCategory !== null ? $activeCategory->name : 'All Products' }}
                    </h1>
                    <p class="text-secondary small mb-0">
                        {{ $activeCategory?->description ?? 'Browse our complete catalog, filter by price or category, and sort results instantly.' }}
                    </p>
                </div>
                <div class="small text-secondary fw-semibold">
                    Showing {{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }} of {{ $products->total() }} products
                </div>
            </div>
        </div>
    </section>

    <section class="py-4 py-lg-5">
        <div class="container">
            <div class="row g-4">
                {{-- Left Filter Sidebar --}}
                <div class="col-lg-3">
                    <div class="card border-0 shadow-sm rounded-4 p-4 sticky-lg-top" style="top: 96px;">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h2 class="h6 fw-bold mb-0"><i class="bi bi-sliders me-2 text-primary"></i>Filters</h2>
                            @if ($search !== '' || $selectedCategory !== '' || $minPrice || $maxPrice || $inStockOnly || $sort !== 'newest')
                                <a href="{{ route('shop.index') }}" class="small text-primary text-decoration-none fw-semibold">Reset</a>
                            @endif
                        </div>

                        <form method="GET" action="{{ route('shop.index') }}">
                            <div class="mb-3">
                                <label for="q" class="form-label small fw-semibold">Search Keyword</label>
                                <input
                                    type="search"
                                    id="q"
                                    name="q"
                                    value="{{ $search }}"
                                    class="form-control rounded-3"
                                    placeholder="Headphones, backpack..."
                                >
                            </div>

                            <div class="mb-3">
                                <label for="category" class="form-label small fw-semibold">Category</label>
                                <select id="category" name="category" class="form-select rounded-3">
                                    <option value="">All Categories</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->slug }}" @selected($selectedCategory === $category->slug)>
                                            {{ $category->name }} ({{ $category->products_count }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Price Range (USD)</label>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <input
                                            type="number"
                                            step="0.01"
                                            min="0"
                                            name="min_price"
                                            value="{{ $minPrice }}"
                                            class="form-control rounded-3"
                                            placeholder="Min $"
                                        >
                                    </div>
                                    <div class="col-6">
                                        <input
                                            type="number"
                                            step="0.01"
                                            min="0"
                                            name="max_price"
                                            value="{{ $maxPrice }}"
                                            class="form-control rounded-3"
                                            placeholder="Max $"
                                        >
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="sort" class="form-label small fw-semibold">Sort By</label>
                                <select id="sort" name="sort" class="form-select rounded-3">
                                    <option value="newest" @selected($sort === 'newest')>Newest Arrivals</option>
                                    <option value="price_asc" @selected($sort === 'price_asc')>Price: Low to High</option>
                                    <option value="price_desc" @selected($sort === 'price_desc')>Price: High to Low</option>
                                    <option value="name_asc" @selected($sort === 'name_asc')>Name: A to Z</option>
                                </select>
                            </div>

                            <div class="form-check form-switch mb-4">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    id="in_stock"
                                    name="in_stock"
                                    value="1"
                                    @checked($inStockOnly)
                                >
                                <label class="form-check-label small fw-semibold" for="in_stock">
                                    In-stock items only
                                </label>
                            </div>

                            <button type="submit" class="btn btn-se-primary w-100 py-2">
                                Apply Filters
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Right Product Grid --}}
                <div class="col-lg-9">
                    @if ($products->count() > 0)
                        <div class="row g-4 row-cols-1 row-cols-sm-2 row-cols-xl-3">
                            @foreach ($products as $product)
                                <div class="col">
                                    @include('partials.product-card', ['product' => $product])
                                </div>
                            @endforeach
                        </div>

                        @if ($products->hasPages())
                            <div class="mt-5 d-flex justify-content-center">
                                {{ $products->links() }}
                            </div>
                        @endif
                    @else
                        <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
                            <div class="fs-1 text-secondary mb-3"><i class="bi bi-search"></i></div>
                            <h2 class="h5 fw-bold mb-2">No Products Found</h2>
                            <p class="text-secondary small mb-4">
                                We could not find any products matching your current filters. Try widening your price range or clearing your search.
                            </p>
                            <div>
                                <a href="{{ route('shop.index') }}" class="btn btn-se-primary px-4">
                                    Clear All Filters
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
