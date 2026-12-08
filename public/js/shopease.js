document.addEventListener('DOMContentLoaded', () => {
    const navbar = document.querySelector('.se-navbar');
    if (navbar) {
        window.addEventListener('scroll', () => {
            navbar.classList.toggle('scrolled', window.scrollY > 12);
        });
    }

    // Preview toast helper (will connect to Laravel AJAX Cart API in Phase 7)
    const cartBadge = document.getElementById('cart-count-badge');
    const toastEl = document.getElementById('shopeaseToast');
    const toastMsg = document.getElementById('shopeaseToastMsg');
    let previewCount = Number(cartBadge ? cartBadge.textContent : 0);

    document.querySelectorAll('.js-preview-cart').forEach((btn) => {
        btn.addEventListener('click', () => {
            const name = btn.dataset.productName || 'Product';
            previewCount += 1;
            if (cartBadge) {
                cartBadge.textContent = String(previewCount);
            }
            if (toastEl && toastMsg && window.bootstrap) {
                toastMsg.textContent = `${name} added (UI preview — database cart connects in Phase 7).`;
                const toast = new bootstrap.Toast(toastEl, { delay: 2800 });
                toast.show();
            }
        });
    });
});
