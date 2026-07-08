// ================= BASE URL =================
const BASE_URL = '/fashion-store';

// ================= TOAST =================
function showToast(msg, type = 'default') {
    const t = document.getElementById('toast');
    if (!t) return;
    t.textContent = msg;
    t.className = 'toast show ' + type;
    setTimeout(() => { t.className = 'toast'; }, 3000);
}

// ================= WISHLIST =================
async function addToWishlist(productId) {
    try {
        const res = await fetch('/fashion-store/api/wishlist_add.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ product_id: productId })
        });

        const data = await res.json();

        if (data.success) {
            showToast('Added to wishlist ❤️', 'success');
        }

    } catch {
        showToast('Error adding wishlist', 'error');
    }
}

async function removeFromWishlist(id, el) {
    const res = await fetch('/fashion-store/api/wishlist_remove.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id })
    });

    const data = await res.json();

    if (data.success) {
        el.closest('.product-card').remove();
        showToast('Removed from wishlist');
    }
}

// ================= CART BADGE =================
function updateCartBadge(count) {
    const icon = document.querySelector('.cart-icon');
    if (!icon) return;

    let badge = icon.querySelector('.cart-badge');

    if (count > 0) {
        if (!badge) {
            badge = document.createElement('span');
            badge.className = 'cart-badge';
            icon.appendChild(badge);
        }
        badge.textContent = count;
    } else {
        if (badge) badge.remove();
    }
}

// ================= ADD TO CART =================
async function addToCart(productId, size = 'M', quantity = 1) {
    try {
        const res = await fetch(`${BASE_URL}/api/add_to_cart.php`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                product_id: productId,
                size: size,
                quantity: quantity
            })
        });

        const data = await res.json();

        if (data.success) {
            updateCartBadge(data.cartCount);
            showToast('Added to bag!', 'success');
        } else {
            showToast(data.error || 'Error adding to cart', 'error');
        }
    } catch (e) {
        console.error(e);
        showToast('Server error', 'error');
    }
}

// ================= REMOVE ITEM =================
async function removeFromCart(cartId, row) {
    try {
        const res = await fetch(`${BASE_URL}/api/remove_from_cart.php`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ cart_id: cartId })
        });

        const data = await res.json();

        if (data.success) {
            if (row) row.remove();
            updateCartBadge(data.cartCount);
            showToast('Item removed');
            recalcCart();
        }
    } catch (e) {
        showToast('Error removing item', 'error');
    }
}

// ================= UPDATE QTY =================
async function updateCartQty(cartId, qty) {
    try {
        const res = await fetch(`${BASE_URL}/api/update_cart.php`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                cart_id: cartId,
                quantity: qty
            })
        });

        const data = await res.json();

        if (data.success) {
            updateCartBadge(data.cartCount);
            recalcCart();
        }
    } catch (e) {
        showToast('Error updating cart', 'error');
    }
}

// ================= RECALCULATE =================
function recalcCart() {
    let subtotal = 0;

    document.querySelectorAll('[data-item-price]').forEach(row => {
        const price = parseFloat(row.dataset.itemPrice);
        const qtyInput = row.querySelector('input');

        if (!qtyInput) return;

        const qty = parseInt(qtyInput.value) || 1;

        const line = row.querySelector('.line-total');
        if (line) line.textContent = '₹' + (price * qty).toFixed(2);

        subtotal += price * qty;
    });

    const subtotalEl = document.getElementById('subtotal');
    const totalEl = document.getElementById('order-total');

    if (!subtotalEl) return;

    subtotalEl.textContent = '₹' + subtotal.toFixed(2);
    totalEl.textContent = '₹' + subtotal.toFixed(2);
}

// ================= INIT =================
document.addEventListener('DOMContentLoaded', () => {

    // SIZE SELECT
    document.querySelectorAll('.size-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.size-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
        });
    });

    // QTY BUTTONS
    document.querySelectorAll('.qty-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const input = this.parentElement.querySelector('input');
            let val = parseInt(input.value) || 1;

            if (this.dataset.action === 'minus') val = Math.max(1, val - 1);
            else val++;

            input.value = val;
        });
    });

    // MOBILE MENU
    const menuBtn = document.getElementById('mobileMenuBtn');
    const nav = document.getElementById('mainNav');

    if (menuBtn && nav) {
        menuBtn.addEventListener('click', () => {
            nav.classList.toggle('open');
        });
    }

});