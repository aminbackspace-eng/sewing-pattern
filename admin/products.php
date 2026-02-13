<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!is_admin_logged_in()) {
    redirect('login.php');
}

$pageTitle = "Pattern Library & Inventory";

// --- Handle Status Toggles (Quick Actions) ---
if (isset($_GET['toggle_featured'])) {
    $id = (int) $_GET['toggle_featured'];
    $pdo->prepare("UPDATE products SET is_featured = NOT is_featured WHERE id = ?")->execute([$id]);
    set_flash_message('success', 'Featured status updated.');
    redirect('products.php');
}

if (isset($_GET['toggle_stock'])) {
    $id = (int) $_GET['toggle_stock'];
    $pdo->prepare("UPDATE products SET stock_status = IF(stock_status='in_stock', 'out_of_stock', 'in_stock') WHERE id = ?")->execute([$id]);
    set_flash_message('success', 'Stock availability updated.');
    redirect('products.php');
}

// Logic for Deletion
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
    set_flash_message('warning', 'Pattern permanently removed from catalog.');
    redirect('products.php');
}

// --- Search & Filter Logic ---
$search = clean_input($_GET['search'] ?? '');
$cat_filter = (int) ($_GET['category'] ?? 0);

$query = "SELECT p.*, c.name as cat_name, 
          (SELECT COUNT(*) FROM order_items WHERE product_id = p.id) as total_sales 
          FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id WHERE 1=1";
$params = [];

if (!empty($search)) {
    $query .= " AND (p.name LIKE ? OR p.id = ?)";
    $params[] = "%$search%";
    $params[] = (int) $search;
}

$cat_slug_filter = $_GET['category_slug'] ?? '';

if ($cat_filter > 0) {
    $query .= " AND p.category_id = ?";
    $params[] = $cat_filter;
} elseif (!empty($cat_slug_filter)) {
    $query .= " AND c.slug = ?";
    $params[] = $cat_slug_filter;
}

$query .= " ORDER BY p.created_at DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Dynamic title enhancement
if ($cat_filter > 0) {
    $c = $pdo->prepare("SELECT name FROM categories WHERE id = ?");
    $c->execute([$cat_filter]);
    $cat_name = $c->fetchColumn();
    if ($cat_name)
        $pageTitle = "$cat_name Patterns";
} elseif (!empty($cat_slug_filter)) {
    $pageTitle = ucfirst($cat_slug_filter) . " Patterns";
}

$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Patterns | Studio Admin</title>
    <link rel="stylesheet" href="admin-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        .filter-bar {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
            background: var(--admin-card-bg);
            padding: 15px;
            border-radius: var(--radius-md);
            border: 1px solid var(--admin-border);
            align-items: center;
        }

        .featured-star {
            cursor: pointer;
            transition: transform 0.2s;
        }

        .featured-star:hover {
            transform: scale(1.2);
        }

        .featured-star.active {
            color: #f59e0b;
        }

        .featured-star.inactive {
            color: #475569;
        }

        .stock-badge {
            cursor: pointer;
            border: none;
            font-family: inherit;
        }
    </style>
</head>

<body>

    <?php include 'sidebar.php'; ?>

    <!-- Search & Filters -->
    <form method="GET" class="filter-bar">
        <div style="flex: 1; position: relative;">
            <i class="fas fa-search"
                style="position: absolute; left: 15px; top: 12px; color: var(--admin-text-muted);"></i>
            <input type="text" name="search" class="form-control" value="<?php echo $search; ?>"
                placeholder="Search by pattern name or ID..." style="padding-left: 45px; margin-bottom: 0;">
        </div>
        <select name="category" class="form-control" style="width: 200px; margin-bottom: 0;">
            <option value="0">All Collections</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?php echo $cat->id; ?>" <?php echo $cat_filter == $cat->id ? 'selected' : ''; ?>>
                    <?php echo $cat->name; ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn-admin"><i class="fas fa-filter"></i> Apply</button>
        <?php if (!empty($search) || $cat_filter > 0): ?>
            <a href="products.php" class="btn-admin"
                style="background: rgba(239, 68, 68, 0.1); color: var(--admin-danger);">Clear</a>
        <?php endif; ?>
    </form>

    <div class="card-table">
        <div class="card-header">
            <h2 style="font-size: 1.1rem; font-weight: 700;">Global Pattern Catalog</h2>
            <div style="display: flex; gap: 10px;">
                <span
                    style="font-size: 0.85rem; color: var(--admin-text-muted); align-self: center; margin-right: 15px;">Total
                    Results: <?php echo count($products); ?></span>
                <a href="add_product.php" class="btn-admin"><i class="fas fa-plus"></i> Add New Pattern</a>
            </div>
        </div>
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 40px;">★</th>
                    <th>Pattern Asset</th>
                    <th>Inventory Status</th>
                    <th>Performance</th>
                    <th>Price</th>
                    <th>Last Updated</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                    <tr>
                        <td style="text-align: center;">
                            <a href="products.php?toggle_featured=<?php echo $p->id; ?>"
                                class="featured-star <?php echo $p->is_featured ? 'active' : 'inactive'; ?>">
                                <i class="<?php echo $p->is_featured ? 'fas' : 'far'; ?> fa-star"></i>
                            </a>
                        </td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 15px;">
                                <img src="<?php echo str_starts_with($p->image, 'http') ? $p->image : '../' . $p->image; ?>"
                                    style="width: 45px; height: 60px; object-fit: contain; background: rgba(255,255,255,0.02); border-radius: 6px; border: 1px solid var(--admin-border);">
                                <div>
                                    <div style="font-weight: 700; color: #ffffff;"><?php echo $p->name; ?></div>
                                    <div style="font-size: 0.75rem; color: var(--admin-text-muted);">
                                        <?php echo $p->cat_name; ?> • <?php echo $p->level; ?>
                                    </div>
                                    <?php if ($p->on_sale): ?>
                                        <span class="badge badge-completed"
                                            style="font-size: 0.65rem; padding: 2px 6px; margin-top: 4px; background: rgba(var(--admin-success-rgb), 0.2); color: var(--admin-success); border: 1px solid var(--admin-success);">ON
                                            SALE</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                        <td>
                            <a href="products.php?toggle_stock=<?php echo $p->id; ?>"
                                class="badge stock-badge <?php echo $p->stock_status == 'in_stock' ? 'badge-completed' : 'badge-cancelled'; ?>"
                                style="text-decoration: none;">
                                <i
                                    class="fas <?php echo $p->stock_status == 'in_stock' ? 'fa-check-circle' : 'fa-times-circle'; ?>"></i>
                                <?php echo $p->stock_status == 'in_stock' ? 'In Stock' : 'Out of Stock'; ?>
                            </a>
                        </td>
                        <td>
                            <div style="display: flex; flex-direction: column;">
                                <span style="font-weight: 700;"><?php echo $p->total_sales; ?> Sales</span>
                                <span
                                    style="font-size: 0.75rem; color: var(--admin-success); font-weight: 600;">$<?php echo number_format($p->total_sales * $p->price, 2); ?>
                                    Rev</span>
                            </div>
                        </td>
                        <td>
                            <?php if ($p->on_sale && $p->sale_price > 0): ?>
                                <div style="display: flex; flex-direction: column;">
                                    <strong
                                        style="font-size: 1.05rem; color: var(--admin-success);">$<?php echo number_format($p->sale_price, 2); ?></strong>
                                    <span
                                        style="font-size: 0.8rem; text-decoration: line-through; color: var(--admin-text-muted);">$<?php echo number_format($p->price, 2); ?></span>
                                </div>
                            <?php else: ?>
                                <strong style="font-size: 1.05rem;">$<?php echo number_format($p->price, 2); ?></strong>
                            <?php endif; ?>
                        </td>
                        <td style="color: var(--admin-text-muted); font-size: 0.85rem;">
                            <?php echo date('M d, Y', strtotime($p->created_at)); ?>
                        </td>
                        <td>
                            <div style="display: flex; gap: 8px;">
                                <a href="edit_product.php?id=<?php echo $p->id; ?>" class="btn-admin"
                                    style="background: rgba(59, 130, 246, 0.1); color: #3b82f6; padding: 8px;"><i
                                        class="fas fa-edit"></i></a>
                                <a href="products.php?delete=<?php echo $p->id; ?>"
                                    onclick="return confirm('WARNING: Permanently delete this pattern?')" class="btn-admin"
                                    style="background: rgba(239, 68, 68, 0.1); color: var(--admin-danger); padding: 8px;"><i
                                        class="fas fa-trash-alt"></i></a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($products)): ?>
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 50px; color: var(--admin-text-muted);">No
                            patterns found matching your logic.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    </div>
</body>

</html>