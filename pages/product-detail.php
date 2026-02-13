<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

// Get Product ID
$product_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Fetch Product Data
$stmt = $pdo->prepare("
    SELECT p.*, c.name as category_name, c.slug as category_slug 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    WHERE p.id = ?
");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

// Handle Invalid Product
if (!$product) {
    header("Location: ../shop-all.php");
    exit;
}

// Page Title
$pageTitle = $product->name;
$base_url = "../"; // Fix for header include
include '../includes/header.php';

// Image Path Handling
$imageSrc = $product->image;
if (!filter_var($imageSrc, FILTER_VALIDATE_URL)) {
    // If it's a local path, ensure it handles the relative path from pages/ directory
    // Standard path in DB is "images/patterns/file.jpg"
    // From pages/, we need "../images/patterns/file.jpg"
    $imageSrc = "../" . ltrim($imageSrc, '/');
}
?>

<style>
    /* Product Detail Specific Styles */
    .product-detail-page {
        padding: 50px 0 100px;
        background-color: var(--bg-main);
    }

    .pd-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 60px;
        align-items: start;
    }

    /* Image Gallery Section */
    .pd-gallery {
        position: sticky;
        top: 100px;
    }

    .pd-main-image {
        width: 100%;
        border-radius: var(--border-radius-lg);
        overflow: hidden;
        background: var(--bg-alt);
        box-shadow: var(--shadow-md);
        position: relative;
        aspect-ratio: 4/5;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .pd-main-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        /* Cover for uniformity, contain if whole pattern needs to be seen */
        transition: transform 0.5s ease;
    }

    .pd-main-image:hover img {
        transform: scale(1.05);
    }

    /* Product Info Section */
    .pd-info {
        padding-top: 10px;
    }

    .pd-breadcrumb {
        font-size: 0.9rem;
        color: var(--text-muted);
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .pd-breadcrumb a {
        color: var(--text-muted);
        text-decoration: none;
        transition: color 0.2s;
    }

    .pd-breadcrumb a:hover {
        color: var(--primary-color);
    }

    .pd-category-badge {
        display: inline-block;
        background: var(--bg-alt);
        color: var(--primary-dark);
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        padding: 6px 12px;
        border-radius: 6px;
        margin-bottom: 15px;
    }

    .pd-title {
        font-size: 3rem;
        font-weight: 900;
        line-height: 1.1;
        margin-bottom: 15px;
        color: var(--text-main);
    }

    .pd-price-row {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 30px;
    }

    .pd-price {
        font-size: 2rem;
        font-weight: 800;
        color: var(--text-main);
    }

    .pd-level-tag {
        font-size: 0.9rem;
        padding: 6px 15px;
        border-radius: 30px;
        border: 1px solid var(--border-color);
        font-weight: 600;
        color: var(--text-muted);
    }

    .pd-description {
        font-size: 1.05rem;
        line-height: 1.8;
        color: var(--text-muted);
        margin-bottom: 40px;
        border-bottom: 1px solid var(--border-color);
        padding-bottom: 40px;
    }

    /* Actions */
    .pd-actions {
        display: flex;
        gap: 20px;
        align-items: center;
        margin-bottom: 30px;
    }

    .quantity-selector {
        display: flex;
        align-items: center;
        border: 1px solid var(--border-color);
        border-radius: var(--border-radius-md);
        overflow: hidden;
        height: 56px;
    }

    .qty-btn {
        width: 50px;
        height: 100%;
        border: none;
        background: white;
        font-size: 1.2rem;
        color: var(--text-main);
        cursor: pointer;
        transition: background 0.2s;
    }

    .qty-btn:hover {
        background: var(--bg-alt);
    }

    .qty-input {
        width: 50px;
        /* Reduced from 60px */
        height: 100%;
        border: none;
        text-align: center;
        font-size: 1.1rem;
        font-weight: 700;
        appearance: none;
        -moz-appearance: textfield;
    }

    .qty-input::-webkit-outer-spin-button,
    .qty-input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    .btn-add-cart {
        flex: 1;
        height: 56px;
        background: var(--primary-color);
        color: var(--text-main);
        border: none;
        border-radius: var(--border-radius-md);
        font-size: 1rem;
        font-weight: 800;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-add-cart:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(241, 185, 46, 0.3);
    }

    /* Meta Info */
    .pd-meta {
        display: grid;
        gap: 12px;
        font-size: 0.9rem;
        color: var(--text-muted);
    }

    .pd-meta-item strong {
        color: var(--text-main);
        font-weight: 700;
        margin-right: 8px;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .pd-grid {
            grid-template-columns: 1fr;
            gap: 40px;
        }

        .pd-gallery {
            position: static;
        }

        .pd-title {
            font-size: 2.2rem;
        }
    }

    @media (max-width: 576px) {
        .pd-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .quantity-selector {
            width: 100%;
            justify-content: space-between;
        }

        .qty-input {
            flex: 1;
        }
    }
</style>

<div class="product-detail-page">
    <div class="container">

        <!-- Breadcrumb -->
        <div class="pd-breadcrumb">
            <a href="../index.php">Home</a>
            <i class="fas fa-chevron-right" style="font-size: 0.7rem;"></i>
            <a href="../shop-all.php">Patterns</a>
            <i class="fas fa-chevron-right" style="font-size: 0.7rem;"></i>
            <span><?php echo htmlspecialchars($pageTitle); ?></span>
        </div>

        <div class="pd-grid">
            <!-- Left: Gallery -->
            <div class="pd-gallery">
                <div class="pd-main-image">
                    <img id="mainImage" src="<?php echo htmlspecialchars($imageSrc); ?>"
                        alt="<?php echo htmlspecialchars($product->name); ?>"
                        onerror="this.src='../images/placeholder-pattern.png'">
                </div>
            </div>

            <!-- Right: Info -->
            <div class="pd-info">
                <?php if ($product->category_name): ?>
                    <div class="pd-category-badge">
                        <?php echo htmlspecialchars($product->category_name); ?>
                    </div>
                <?php endif; ?>

                <h1 class="pd-title"><?php echo htmlspecialchars($product->name); ?></h1>

                <div class="pd-price-row">
                    <?php if ($product->on_sale && $product->sale_price > 0): ?>
                        <div class="pd-price sale-price">$<?php echo number_format($product->sale_price, 2); ?></div>
                        <div class="original-price">$<?php echo number_format($product->price, 2); ?></div>
                    <?php else: ?>
                        <div class="pd-price">$<?php echo number_format($product->price, 2); ?></div>
                    <?php endif; ?>
                    <div class="pd-level-tag">
                        <i class="fas fa-layer-group"></i> <?php echo htmlspecialchars($product->level); ?>
                    </div>
                </div>

                <div class="pd-description">
                    <?php echo nl2br(htmlspecialchars($product->description)); ?>
                </div>

                <div class="pd-actions">
                    <div class="quantity-selector">
                        <button class="qty-btn" onclick="updateQty(-1)">-</button>
                        <input type="number" id="qtyInput" class="qty-input" value="1" min="1" max="10">
                        <button class="qty-btn" onclick="updateQty(1)">+</button>
                    </div>
                    <button class="btn-add-cart" onclick="addToCart()">
                        <i class="fas fa-shopping-bag"></i> Add to Bag
                    </button>
                </div>

                <div class="pd-meta">
                    <div class="pd-meta-item">
                        <strong>SKU:</strong> PAT-<?php echo str_pad($product->id, 6, '0', STR_PAD_LEFT); ?>
                    </div>
                    <div class="pd-meta-item flex items-center gap-2">
                        <strong>Format:</strong> Digital PDF Download
                        <a href="../actions/download_pattern.php?id=<?php echo $product->id; ?>"
                            class="ml-2 text-yellow-600 hover:text-yellow-700 transition-colors font-bold text-xs flex items-center gap-1">
                            <i class="fas fa-download"></i> Sample PDF
                        </a>
                    </div>
                    <div class="pd-meta-item">
                        <strong>Availability:</strong> Instant Access
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    // Quantity Logic
    function updateQty(change) {
        const input = document.getElementById('qtyInput');
        let val = parseInt(input.value) + change;
        if (val < 1) val = 1;
        if (val > 10) val = 10;
        input.value = val;
    }

    // Add to Cart Logic
    function addToCart() {
        const product = {
            id: <?php echo $product->id; ?>,
            name: "<?php echo addslashes($product->name); ?>",
            price: <?php echo ($product->on_sale && $product->sale_price > 0) ? $product->sale_price : $product->price; ?>,
            image: "<?php echo addslashes($product->image); ?>", // Store original DB path/URL
            level: "<?php echo addslashes($product->level); ?>"
        };

        const qty = parseInt(document.getElementById('qtyInput').value);

        // Get existing cart
        let cart = JSON.parse(localStorage.getItem('cart')) || [];

        // Check if item exists
        const existingItem = cart.find(item => item.id === product.id);

        if (existingItem) {
            existingItem.quantity += qty;
        } else {
            product.quantity = qty;
            cart.push(product);
        }

        // Save back to localStorage
        localStorage.setItem('cart', JSON.stringify(cart));

        // Trigger cart update event (if main.js listens for it, otherwise alert)
        // We'll dispatch a custom event that main.js *should* listen to if we updated it,
        // but for now we'll use a visual feedback

        const btn = document.querySelector('.btn-add-cart');
        const originalText = btn.innerHTML;

        btn.innerHTML = '<i class="fas fa-check"></i> Added!';
        btn.style.background = '#10b981'; // Green

        // Update navbar count if function exists in global scope (from main.js)
        if (typeof updateNavbarCounts === 'function') {
            updateNavbarCounts();
        } else {
            // Fallback: Dispatch event for other scripts
            window.dispatchEvent(new Event('storage'));
        }

        setTimeout(() => {
            btn.innerHTML = originalText;
            btn.style.background = ''; // Revert
        }, 2000);
    }
</script>

<?php include '../includes/footer.php'; ?>