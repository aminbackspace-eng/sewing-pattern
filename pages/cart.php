<?php
$base_url = "../";
$pageTitle = "Your Shopping Bag";
include '../includes/header.php';
?>

<div class="cart-page">
    <div class="container">
        <h1 class="page-title">Shopping <span>Bag</span></h1>

        <div id="cart-loading" style="text-align: center; padding: 60px;">
            <i class="fas fa-spinner fa-spin" style="font-size: 2rem; color: var(--primary-color);"></i>
        </div>

        <div class="cart-layout" id="cart-layout" style="display: none;">
            <!-- Cart Items List -->
            <div class="cart-items" id="cart-container">
                <!-- Items injected via JS -->
            </div>

            <!-- Order Summary Sidebar -->
            <div class="cart-sidebar">
                <div class="summary-card">
                    <h3>Order Summary</h3>

                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span id="cart-subtotal">$0.00</span>
                    </div>

                    <div class="summary-row">
                        <span>Delivery</span>
                        <span class="text-success">FREE (Digital)</span>
                    </div>

                    <div class="summary-divider"></div>

                    <div class="summary-row total">
                        <span>Total</span>
                        <span id="cart-total">$0.00</span>
                    </div>

                    <a href="checkout.php" class="btn-checkout">
                        Proceed to Checkout <i class="fas fa-lock"></i>
                    </a>

                    <div class="secure-badge">
                        <i class="fas fa-shield-alt"></i> Secure SSL Encryption
                    </div>
                </div>
            </div>
        </div>

        <!-- Empty State -->
        <div id="empty-cart" class="empty-state" style="display: none;">
            <div class="empty-icon">
                <i class="fas fa-shopping-bag"></i>
            </div>
            <h2>Your bag is currently empty</h2>
            <p>Ready to start your next sewing project?</p>
            <a href="../shop-all.php" class="btn-main">Explore Patterns</a>
        </div>
    </div>
</div>

<style>
    .cart-page {
        padding: 60px 0 100px;
        background-color: var(--bg-main);
        min-height: 80vh;
    }

    .page-title {
        font-size: 2.5rem;
        font-weight: 900;
        margin-bottom: 40px;
        color: var(--text-main);
    }

    .page-title span {
        color: var(--primary-color);
    }

    .cart-layout {
        display: grid;
        grid-template-columns: 1fr 380px;
        gap: 40px;
    }

    /* Cart Items */
    .cart-items {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .cart-item {
        display: flex;
        gap: 20px;
        padding: 20px;
        background: white;
        border: 1px solid var(--border-color);
        border-radius: var(--border-radius-md);
        align-items: center;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .cart-item:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-sm);
    }

    .item-img {
        width: 100px;
        height: 120px;
        border-radius: 8px;
        overflow: hidden;
        background: var(--bg-alt);
        flex-shrink: 0;
    }

    .item-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .item-details {
        flex: 1;
    }

    .item-name {
        font-size: 1.1rem;
        font-weight: 800;
        margin-bottom: 6px;
        color: var(--text-main);
    }

    .item-name a {
        text-decoration: none;
        color: inherit;
        transition: color 0.2s;
    }

    .item-name a:hover {
        color: var(--primary-color);
    }

    .item-meta {
        font-size: 0.85rem;
        color: var(--text-muted);
        margin-bottom: 12px;
    }

    .item-controls {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .qty-control {
        display: flex;
        align-items: center;
        border: 1px solid var(--border-color);
        border-radius: 30px;
        padding: 4px;
        background: var(--bg-alt);
    }

    .qty-btn {
        width: 28px;
        height: 28px;
        border: none;
        background: white;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
        color: var(--text-main);
        transition: background 0.2s;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .qty-btn:hover {
        background: var(--primary-color);
        color: white;
    }

    .qty-val {
        font-weight: 700;
        min-width: 30px;
        text-align: center;
        font-size: 0.95rem;
    }

    .btn-remove {
        color: #ef4444;
        font-size: 0.85rem;
        font-weight: 600;
        text-decoration: underline;
        cursor: pointer;
        border: none;
        background: none;
    }

    .btn-remove:hover {
        color: #dc2626;
    }

    .item-price {
        text-align: right;
        min-width: 100px;
    }

    .price-val {
        font-size: 1.25rem;
        font-weight: 900;
        color: var(--text-main);
    }

    /* Summary Sidebar */
    .summary-card {
        background: white;
        padding: 30px;
        border-radius: var(--border-radius-lg);
        border: 1px solid var(--border-color);
        box-shadow: var(--shadow-lg);
        position: sticky;
        top: 100px;
    }

    .summary-card h3 {
        font-weight: 800;
        font-size: 1.2rem;
        margin-bottom: 24px;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 16px;
        font-size: 0.95rem;
        color: var(--text-muted);
    }

    .summary-row.total {
        color: var(--text-main);
        font-weight: 900;
        font-size: 1.4rem;
        margin-bottom: 24px;
    }

    .summary-divider {
        height: 1px;
        background: var(--border-color);
        margin: 20px 0;
    }

    .text-success {
        color: #10b981;
        font-weight: 700;
    }

    .btn-checkout {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        width: 100%;
        padding: 16px;
        background: var(--text-main);
        color: white;
        border-radius: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-checkout:hover {
        background: var(--primary-color);
        color: black;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        transform: translateY(-2px);
    }

    .secure-badge {
        margin-top: 20px;
        text-align: center;
        font-size: 0.8rem;
        color: var(--text-muted);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 100px 20px;
        max-width: 500px;
        margin: 0 auto;
    }

    .empty-icon {
        width: 80px;
        height: 80px;
        background: var(--bg-alt);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        color: var(--text-muted);
        margin: 0 auto 24px;
    }

    .empty-state h2 {
        font-weight: 900;
        margin-bottom: 10px;
    }

    .empty-state p {
        color: var(--text-muted);
        margin-bottom: 30px;
    }

    /* Responsive */
    @media (max-width: 900px) {
        .cart-layout {
            grid-template-columns: 1fr;
        }

        .summary-card {
            position: static;
        }
    }

    @media (max-width: 600px) {
        .cart-item {
            flex-direction: column;
            align-items: flex-start;
            position: relative;
        }

        .item-img {
            width: 80px;
            height: 96px;
        }

        .item-row {
            display: flex;
            gap: 15px;
            width: 100%;
        }

        .item-price {
            position: absolute;
            top: 20px;
            right: 20px;
        }

        .item-controls {
            width: 100%;
            justify-content: space-between;
            margin-top: 15px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', async () => {
        const loading = document.getElementById('cart-loading');
        const layout = document.getElementById('cart-layout');
        const emptyMsg = document.getElementById('empty-cart');
        const container = document.getElementById('cart-container');
        const subtotalEl = document.getElementById('cart-subtotal');
        const totalEl = document.getElementById('cart-total');

        // Get cart from storage
        let localCart = JSON.parse(localStorage.getItem('cart')) || [];

        if (localCart.length === 0) {
            showEmpty();
            return;
        }

        try {
            // Fetch fresh data from backend
            const itemIds = localCart.map(i => i.id);
            const response = await fetch('../actions/get_cart_items.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ ids: itemIds })
            });

            const products = await response.json();

            // Merge fresh data with local quantities
            const cartItems = localCart.map(localItem => {
                const product = products.find(p => p.id == localItem.id);
                if (!product) return null; // Product might have been deleted

                return {
                    ...product,
                    quantity: localItem.quantity
                };
            }).filter(item => item !== null);

            // Update local cart if items were removed/invalid
            if (cartItems.length !== localCart.length) {
                localStorage.setItem('cart', JSON.stringify(cartItems));
                updateNavbarCounts(); // Assuming this global function exists
            }

            if (cartItems.length === 0) {
                showEmpty();
                return;
            }

            renderItems(cartItems);
            loading.style.display = 'none';
            layout.style.display = 'grid';

        } catch (error) {
            console.error('Error loading cart:', error);
            loading.innerHTML = '<p style="color:red">Failed to load cart data. Please try again.</p>';
        }

        function showEmpty() {
            loading.style.display = 'none';
            layout.style.display = 'none';
            emptyMsg.style.display = 'block';
        }

        function renderItems(items) {
            let subtotal = 0;

            container.innerHTML = items.map(item => {
                const itemTotal = item.price * item.quantity;
                subtotal += itemTotal;

                // Smart Image Path Handling
                // If absolute URL (http...), use as is. 
                // If local path (images/...), prepend ../ since we are in pages/
                let imgSrc = item.image;
                if (!imgSrc.startsWith('http')) {
                    imgSrc = '../' + imgSrc.replace(/^\//, ''); // Remove leading slash if any, add ../
                }

                return `
                <div class="cart-item">
                    <div class="item-img">
                        <img src="${imgSrc}" 
                             alt="${item.name}" 
                             onerror="this.src='../images/placeholder-pattern.png'">
                    </div>
                    
                    <div class="item-details">
                        <h4 class="item-name">
                            <a href="product-detail.php?id=${item.id}">${item.name}</a>
                        </h4>
                        <div class="item-meta">
                            <span class="badge" style="background:var(--bg-alt); color:var(--text-muted); padding:2px 6px; border-radius:4px; font-size:0.75rem;">${item.level}</span>
                            • Digital PDF
                        </div>
                        
                        <div class="item-controls">
                            <div class="qty-control">
                                <button class="qty-btn" onclick="updateCartQty(${item.id}, -1)">
                                    <i class="fas fa-minus" style="font-size:0.7rem;"></i>
                                </button>
                                <span class="qty-val">${item.quantity}</span>
                                <button class="qty-btn" onclick="updateCartQty(${item.id}, 1)">
                                    <i class="fas fa-plus" style="font-size:0.7rem;"></i>
                                </button>
                            </div>
                            <button class="btn-remove" onclick="removeCartItem(${item.id})">Remove</button>
                        </div>
                    </div>
                    
                    <div class="item-price">
                        <div class="price-val">$${itemTotal.toFixed(2)}</div>
                        <div style="display: flex; flex-direction: column; align-items: flex-end;">
                            ${item.on_sale && item.on_sale != '0' ? `
                                <div style="font-size:0.85rem; font-weight:700; color:#ef4444;">$${parseFloat(item.price).toFixed(2)} <span style="font-size:0.7rem; color:var(--text-muted); text-decoration:line-through;">$${parseFloat(item.original_price).toFixed(2)}</span> / ea</div>
                            ` : `
                                <div style="font-size:0.8rem; color:var(--text-muted);">$${parseFloat(item.price).toFixed(2)} / ea</div>
                            `}
                        </div>
                    </div>
                </div>
            `;
            }).join('');

            subtotalEl.textContent = `$${subtotal.toFixed(2)}`;
            totalEl.textContent = `$${subtotal.toFixed(2)}`;
        }

        // Expose functions globally for onclick events
        window.updateCartQty = (id, delta) => {
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            const item = cart.find(i => parseInt(i.id) === id);
            if (item) {
                item.quantity += delta;
                if (item.quantity <= 0) {
                    cart = cart.filter(i => parseInt(i.id) !== id);
                }
                localStorage.setItem('cart', JSON.stringify(cart));
                location.reload(); // Simple reload to re-fetch and re-render
            }
        };

        window.removeCartItem = (id) => {
            if (!confirm('Remove this item from your bag?')) return;
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            cart = cart.filter(i => parseInt(i.id) !== id);
            localStorage.setItem('cart', JSON.stringify(cart));
            location.reload();
        };
    });
</script>

<?php include '../includes/footer.php'; ?>