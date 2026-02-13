<?php
$base_url = "../";
$pageTitle = "My Favorites";
include '../includes/header.php';
?>

<div class="container" style="padding: 80px 20px;">
    <!-- Wishlist Header -->
    <div class="wishlist-header reveal" style="text-align: center; margin-bottom: 60px;">
        <nav class="breadcrumbs" style="justify-content: center; margin-bottom: 20px;">
            <a href="../index.php">Home</a>
            <i class="fas fa-chevron-right" style="font-size: 0.7rem; align-self: center; margin: 0 10px;"></i>
            <span>My Favorites</span>
        </nav>
        <h1 style="font-size: 3.5rem; font-weight: 900; letter-spacing: -1.5px; margin-bottom: 10px;">Your Curated
            <span>Collection</span></h1>
        <p style="color: var(--text-muted); font-size: 1.1rem;">A space for the patterns you've fallen in love with.</p>
    </div>

    <!-- Wishlist Grid -->
    <div class="pattern-grid" id="wishlist-grid">
        <!-- Wishlist items injected here -->
    </div>

    <!-- Empty State -->
    <div id="empty-wishlist" style="display: none; text-align: center; padding: 120px 0;" class="reveal">
        <div class="empty-icon-box"
            style="width: 100px; height: 100px; background: var(--bg-alt); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 30px;">
            <i class="far fa-heart" style="font-size: 2.5rem; color: #ced4da;"></i>
        </div>
        <h2 style="font-size: 2rem; font-weight: 800; margin-bottom: 15px;">Your favorites list is empty</h2>
        <p
            style="color: var(--text-muted); margin-bottom: 40px; max-width: 450px; margin-left: auto; margin-right: auto;">
            Save the patterns you love for later. When you're ready to sew, they'll be waiting for you right here.</p>
        <a href="../shop-all.php" class="btn-main" style="display: inline-flex; padding: 18px 40px;">Explore All
            Patterns <i class="fas fa-arrow-right" style="margin-left: 10px;"></i></a>
    </div>
</div>

<style>
    .wishlist-header h1 span {
        color: var(--primary-color);
        position: relative;
    }

    .wishlist-header h1 span::after {
        content: '';
        position: absolute;
        bottom: 8px;
        left: 0;
        width: 100%;
        height: 10px;
        background: rgba(241, 185, 46, 0.15);
        z-index: -1;
    }

    .wishlist-item-card {
        border-radius: var(--border-radius-lg);
        background: white;
        transition: var(--transition);
        position: relative;
    }

    .wishlist-remove-float {
        position: absolute;
        top: 20px;
        right: 20px;
        z-index: 10;
        width: 35px;
        height: 35px;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ef4444;
        box-shadow: var(--shadow-sm);
        cursor: pointer;
        opacity: 0;
        transform: translateY(-10px);
        transition: var(--transition);
    }

    .wishlist-item-card:hover .wishlist-remove-float {
        opacity: 1;
        transform: translateY(0);
    }

    .wishlist-remove-float:hover {
        background: #ef4444;
        color: white;
        transform: scale(1.1) !important;
    }

    .quick-add-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        padding: 20px;
        background: linear-gradient(to top, rgba(255, 255, 255, 1), rgba(255, 255, 255, 0));
        transform: translateY(100%);
        transition: var(--transition);
    }

    .wishlist-item-card:hover .quick-add-overlay {
        transform: translateY(0);
    }
</style>

<script type="module" defer>
    import { patterns } from '../js/data.js';

    const grid = document.getElementById('wishlist-grid');
    const emptyMsg = document.getElementById('empty-wishlist');

    function getWishlist() {
        return JSON.parse(localStorage.getItem('wishlist')) || [];
    }

    function renderWishlist() {
        const wishlistIds = getWishlist();
        const wishlistItems = patterns.filter(p => wishlistIds.includes(p.id));

        if (wishlistItems.length === 0) {
            grid.innerHTML = '';
            grid.style.display = 'none';
            emptyMsg.style.display = 'block';
            emptyMsg.classList.add('active');
            return;
        }

        emptyMsg.style.display = 'none';
        grid.style.display = 'grid';
        grid.innerHTML = wishlistItems.map((p, index) => `
            <div class="pattern-card wishlist-item-card reveal" style="transition-delay: ${index * 0.1}s">
                <div class="wishlist-remove-float remove-btn" data-id="${p.id}" title="Remove from Favorites">
                    <i class="fas fa-times"></i>
                </div>
                <div class="pattern-image">
                    <span class="pattern-badge">${p.level}</span>
                    <img src="${p.image.startsWith('http') ? p.image : '../' + p.image}" alt="${p.name}">
                    <div class="pattern-actions">
                        <button class="action-btn" onclick="window.location.href='product-detail.php?id=${p.id}'" title="Quick View">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="action-btn bag-btn" data-id="${p.id}" title="Add to Bag">
                            <i class="fas fa-shopping-bag"></i>
                        </button>
                    </div>
                </div>
                <div class="pattern-info">
                    <div class="pattern-meta">
                        <h3 class="pattern-name">${p.name}</h3>
                        <span class="pattern-price">$${p.price.toFixed(2)}</span>
                    </div>
                    <div class="pattern-download-tag">
                        <i class="fas fa-file-pdf"></i> Instant PDF Download
                    </div>
                </div>
            </div>
        `).join('');

        // Trigger reveal animations
        setTimeout(() => {
            const reveals = document.querySelectorAll('.reveal');
            reveals.forEach(el => el.classList.add('active'));
        }, 100);

        attachEventListeners(wishlistItems);
    }

    function attachEventListeners(items) {
        // Remove Logic
        document.querySelectorAll('.remove-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const id = parseInt(e.currentTarget.dataset.id);
                let wishlist = getWishlist();
                wishlist = wishlist.filter(itemId => itemId !== id);
                localStorage.setItem('wishlist', JSON.stringify(wishlist));

                // Add a small exit animation before re-rendering
                const card = e.currentTarget.closest('.wishlist-item-card');
                card.style.opacity = '0';
                card.style.transform = 'scale(0.9)';

                setTimeout(() => {
                    renderWishlist();
                    if (typeof updateNavbarCounts === 'function') updateNavbarCounts();
                }, 400);
            });
        });

        // Bag Logic
        document.querySelectorAll('.bag-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const id = parseInt(e.currentTarget.dataset.id);
                const product = items.find(p => p.id === id);

                let cart = JSON.parse(localStorage.getItem('cart')) || [];
                const existing = cart.find(item => item.id === id);

                if (existing) {
                    existing.quantity += 1;
                } else {
                    cart.push({ ...product, quantity: 1 });
                }

                localStorage.setItem('cart', JSON.stringify(cart));

                // Toast notification (simple version)
                const toast = document.createElement('div');
                toast.style.cssText = 'position:fixed; bottom:30px; left:50%; transform:translateX(-50%); background:#1a1a1b; color:white; padding:15px 30px; border-radius:30px; font-weight:700; z-index:9000; box-shadow:0 10px 30px rgba(0,0,0,0.3); animation: fadeInUp 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275)';
                toast.innerHTML = `<i class="fas fa-check-circle" style="color:var(--primary-color); margin-right:10px;"></i> Added to Bag!`;
                document.body.appendChild(toast);

                setTimeout(() => {
                    toast.style.opacity = '0';
                    toast.style.transform = 'translate(-50%, 20px)';
                    setTimeout(() => toast.remove(), 400);
                }, 2500);

                if (typeof updateNavbarCounts === 'function') updateNavbarCounts();
            });
        });
    }

    renderWishlist();
</script>

<?php include '../includes/footer.php'; ?>