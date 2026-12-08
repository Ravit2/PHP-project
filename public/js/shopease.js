(() => {
    'use strict';

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const cartAddUrl = document.querySelector('meta[name="cart-add-url"]')?.getAttribute('content') || '/cart/add';
    const cartBadge = document.getElementById('cart-count-badge');

    const showToast = (message, isError = false) => {
        const toastEl = document.getElementById('shopeaseToast');
        const toastMsg = document.getElementById('shopeaseToastMsg');
        const toastIcon = document.getElementById('shopeaseToastIcon');

        if (!toastEl || !toastMsg || typeof bootstrap === 'undefined') {
            return;
        }

        toastMsg.textContent = message;

        if (toastIcon) {
            toastIcon.className = isError
                ? 'bi bi-exclamation-circle-fill text-danger'
                : 'bi bi-check-circle-fill text-success';
        }

        const toast = bootstrap.Toast.getOrCreateInstance(toastEl, { delay: 3000 });
        toast.show();
    };

    const updateCartBadge = (count) => {
        if (cartBadge) {
            cartBadge.textContent = String(count);
        }
        const headingCount = document.getElementById('cartItemsHeadingCount');
        if (headingCount) {
            headingCount.textContent = String(count);
        }
    };

    const updateSummaryTotals = (data) => {
        const subtotalEl = document.getElementById('cartSubtotal');
        const shippingWrap = document.getElementById('cartShippingWrap');
        const totalEl = document.getElementById('cartTotal');

        if (subtotalEl && data.subtotal !== undefined) {
            subtotalEl.textContent = Number(data.subtotal).toFixed(2);
        }
        if (shippingWrap && data.shipping !== undefined) {
            const shipVal = Number(data.shipping);
            shippingWrap.innerHTML = shipVal <= 0
                ? '<span class="text-success">Free</span>'
                : `$<span id="cartShipping">${shipVal.toFixed(2)}</span>`;
        }
        if (totalEl && data.total !== undefined) {
            totalEl.textContent = Number(data.total).toFixed(2);
        }
    };

    const apiRequest = async (url, method, body = null) => {
        const options = {
            method,
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
            },
        };

        if (body !== null) {
            options.headers['Content-Type'] = 'application/json';
            options.body = JSON.stringify(body);
        }

        const response = await fetch(url, options);
        const data = await response.json().catch(() => ({}));

        if (!response.ok) {
            const firstError = data?.errors
                ? Object.values(data.errors).flat()[0]
                : (data?.message || 'Unable to update cart. Please try again.');
            throw new Error(firstError);
        }

        return data;
    };

    // 1. Add-to-Cart Buttons (Homepage, Catalog, Product Detail)
    document.addEventListener('click', async (event) => {
        const button = event.target.closest('.js-add-to-cart');
        if (!button) {
            return;
        }

        event.preventDefault();

        const productId = Number(button.getAttribute('data-product-id'));
        const qtyInputId = button.getAttribute('data-quantity-input');
        let quantity = 1;

        if (qtyInputId) {
            const qtyInput = document.getElementById(qtyInputId);
            if (qtyInput) {
                quantity = Math.max(1, parseInt(qtyInput.value, 10) || 1);
            }
        }

        const originalHtml = button.innerHTML;
        button.disabled = true;
        button.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';

        try {
            const data = await apiRequest(cartAddUrl, 'POST', {
                product_id: productId,
                quantity,
            });

            updateCartBadge(data.cart_count);
            showToast(data.message || 'Added to cart.');
        } catch (error) {
            showToast(error.message, true);
        } finally {
            button.disabled = false;
            button.innerHTML = originalHtml;
        }
    });

    // 2. Cart Page Quantity Update & Remove Controls
    const syncRowQuantity = async (row, newQty) => {
        const updateUrl = row.getAttribute('data-update-url');
        const qtyInput = row.querySelector('.js-cart-qty-input');
        const lineTotalEl = row.querySelector('.js-line-total');

        if (!updateUrl || !qtyInput) {
            return;
        }

        const previousQty = qtyInput.defaultValue || qtyInput.value;

        try {
            const data = await apiRequest(updateUrl, 'PATCH', { quantity: newQty });

            updateCartBadge(data.cart_count);
            updateSummaryTotals(data);

            if (data.removed) {
                row.remove();
            } else {
                qtyInput.value = String(data.item_quantity);
                qtyInput.defaultValue = String(data.item_quantity);
                if (lineTotalEl) {
                    lineTotalEl.textContent = Number(data.line_total).toFixed(2);
                }
            }

            showToast(data.message || 'Cart updated.');

            if (data.cart_count === 0) {
                window.location.reload();
            }
        } catch (error) {
            qtyInput.value = previousQty;
            showToast(error.message, true);
        }
    };

    document.addEventListener('click', async (event) => {
        const decBtn = event.target.closest('.js-cart-qty-dec');
        const incBtn = event.target.closest('.js-cart-qty-inc');
        const removeBtn = event.target.closest('.js-cart-remove');

        if (decBtn || incBtn) {
            const row = (decBtn || incBtn).closest('.js-cart-row');
            const qtyInput = row?.querySelector('.js-cart-qty-input');
            if (!row || !qtyInput) {
                return;
            }

            const current = parseInt(qtyInput.value, 10) || 1;
            const max = parseInt(qtyInput.getAttribute('max') || '100', 10);
            const next = decBtn ? Math.max(0, current - 1) : Math.min(max, current + 1);

            await syncRowQuantity(row, next);
            return;
        }

        if (removeBtn) {
            const row = removeBtn.closest('.js-cart-row');
            const removeUrl = row?.getAttribute('data-remove-url');
            if (!row || !removeUrl) {
                return;
            }

            try {
                const data = await apiRequest(removeUrl, 'DELETE');
                row.remove();
                updateCartBadge(data.cart_count);
                updateSummaryTotals(data);
                showToast(data.message || 'Item removed.');

                if (data.cart_count === 0) {
                    window.location.reload();
                }
            } catch (error) {
                showToast(error.message, true);
            }
        }
    });

    document.addEventListener('change', async (event) => {
        const qtyInput = event.target.closest('.js-cart-qty-input');
        if (!qtyInput) {
            return;
        }

        const row = qtyInput.closest('.js-cart-row');
        if (!row) {
            return;
        }

        const parsed = parseInt(qtyInput.value, 10);
        const nextQty = Number.isNaN(parsed) ? 1 : Math.max(0, parsed);
        await syncRowQuantity(row, nextQty);
    });
})();
