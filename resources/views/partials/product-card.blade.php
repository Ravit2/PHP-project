<div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden se-product-card">
    <a href="{{ route('shop.show', $product) }}" class="position-relative d-block bg-light text-decoration-none p-3" style="height: 220px;">
        <img
            src="{{ $product->primary_image_url }}"
            alt="{{ $product->name }}"
            class="w-100 h-100"
            style="object-fit: contain;"
            loading="lazy"
        >
        @if ($product->stock === 0)
            <span class="position-absolute top-0 start-0 m-3 badge bg-danger rounded-pill px-3 py-2">Out of Stock</span>
        @elseif ($product->is_featured)
            <span class="position-absolute top-0 start-0 m-3 badge bg-primary rounded-pill px-3 py-2">Featured</span>
        @endif
    </a>

    <div class="card-body d-flex flex-column p-3">
        <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
            @if ($product->category !== null)
                <a href="{{ route('shop.index', ['category' => $product->category->slug]) }}" class="text-primary small fw-semibold text-decoration-none">
                    {{ $product->category->name }}
                </a>
            @endif
            @if ($product->stock > 0 && $product->stock <= 10)
                <span class="badge bg-warning-subtle text-dark rounded-pill" style="font-size: 0.7rem;">
                    Only {{ $product->stock }} left
                </span>
            @endif
        </div>

        <h3 class="h6 fw-bold mb-2">
            <a href="{{ route('shop.show', $product) }}" class="text-dark text-decoration-none stretched-link-title">
                {{ $product->name }}
            </a>
        </h3>

        <p class="small text-secondary mb-3">
            {{ Str::limit($product->description, 75) }}
        </p>

        <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center gap-2">
            <div>
                <div class="fs-5 fw-bold text-dark lh-1">${{ number_format((float) $product->price, 2) }}</div>
                <small class="text-secondary" style="font-size: 0.72rem;">
                    {{ $product->stock > 0 ? $product->stock . ' in stock' : 'Unavailable' }}
                </small>
            </div>

            <div class="d-flex gap-1">
                <a href="{{ route('shop.show', $product) }}" class="btn btn-light border btn-sm rounded-3 px-2" title="View Details">
                    <i class="bi bi-eye"></i>
                </a>
                @if ($product->isInStock())
                    <button
                        type="button"
                        class="btn btn-se-primary btn-sm px-3 js-add-to-cart"
                        data-product-id="{{ $product->id }}"
                        data-product-name="{{ $product->name }}"
                    >
                        <i class="bi bi-cart-plus me-1"></i>Add
                    </button>
                @else
                    <button type="button" class="btn btn-secondary btn-sm px-3" disabled>
                        Sold Out
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>
