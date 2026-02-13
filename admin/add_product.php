<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!is_admin_logged_in()) {
    redirect('login.php');
}

$pageTitle = "Inventory Management";
$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // AUTO-FIX: Ensure pdf_file column exists
    try {
        $stmt = $pdo->query("SHOW COLUMNS FROM products LIKE 'pdf_file'");
        if ($stmt->rowCount() == 0) {
            $pdo->exec("ALTER TABLE products ADD COLUMN pdf_file VARCHAR(255) DEFAULT NULL AFTER image");
        }
    } catch (PDOException $e) {
        // Continue if check fails, though it shouldn't
    }

    $name = clean_input($_POST['name']);
    $price = (float) $_POST['price'];
    $category_id = (int) $_POST['category_id'];
    $level = $_POST['level'];
    $description = clean_input($_POST['description']);
    $on_sale = isset($_POST['on_sale']) ? 1 : 0;
    $sale_price = (!empty($_POST['sale_price'])) ? (float) $_POST['sale_price'] : null;
    $base_slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
    $slug = $base_slug;

    // Ensure slug is unique
    $counter = 1;
    while (true) {
        $stmt = $pdo->prepare("SELECT id FROM products WHERE slug = ?");
        $stmt->execute([$slug]);
        if ($stmt->rowCount() == 0) {
            break;
        }
        $slug = $base_slug . '-' . $counter;
        $counter++;
    }

    // Image Upload Logic
    $image_path = "";
    $upload_dir = '../images/patterns/';
    if (!is_dir($upload_dir))
        mkdir($upload_dir, 0777, true);

    // Check Primary Input
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $filename = time() . '_' . basename($_FILES['image']['name']);
        if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $filename)) {
            $image_path = 'images/patterns/' . $filename;
        }
    }
    // Fallback to placeholder if no image uploaded
    else {
        $image_path = 'images/placeholder-pattern.png';
    }

    // PDF File Upload Logic
    $pdf_path = null;
    $pdf_upload_dir = '../files/patterns/';
    if (!is_dir($pdf_upload_dir))
        mkdir($pdf_upload_dir, 0777, true);

    // Check PDF Input
    if (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] === 0) {
        $pdf_ext = strtolower(pathinfo($_FILES['pdf_file']['name'], PATHINFO_EXTENSION));
        if ($pdf_ext === 'pdf') {
            $pdf_filename = time() . '_' . preg_replace('/[^a-zA-Z0-9_-]/', '', basename($_FILES['pdf_file']['name'], '.pdf')) . '.pdf';
            if (move_uploaded_file($_FILES['pdf_file']['tmp_name'], $pdf_upload_dir . $pdf_filename)) {
                $pdf_path = 'files/patterns/' . $pdf_filename;
            }
        }
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO products (name, slug, price, sale_price, on_sale, category_id, level, description, image, pdf_file) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $slug, $price, $sale_price, $on_sale, $category_id, $level, $description, $image_path, $pdf_path]);

        set_flash_message('success', 'New pattern successfully indexed in system.');
        redirect('products.php');
    } catch (PDOException $e) {
        $error = "DB Persistence Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product | Studio Admin</title>
    <link rel="stylesheet" href="admin-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>

    <?php include 'sidebar.php'; ?>

    <div class="admin-card" style="max-width: 950px;">
        <div class="admin-card-header">
            <div>
                <h2 style="font-weight: 800; font-size: 1.6rem; color: #ffffff;">Create Commercial Asset</h2>
                <p style="color: var(--admin-text-muted); font-size: 0.9rem;">Register a new digital pattern in the
                    global catalog.</p>
            </div>
            <a href="products.php" style="color: var(--admin-text-muted); text-decoration: none; font-weight: 600;"><i
                    class="fas fa-arrow-left"></i> Return to Catalog</a>
        </div>

        <?php if (isset($error)): ?>
            <div
                style="background: rgba(239, 68, 68, 0.1); color: #ef4444; padding: 15px; border-radius: 8px; margin-bottom: 25px; border: 1px solid rgba(239, 68, 68, 0.2);">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="admin-grid admin-grid-2-1">
                <!-- Main Info -->
                <div style="display: flex; flex-direction: column; gap: 20px;">
                    <div class="form-group">
                        <label>Pattern Nomenclature (Name)</label>
                        <input type="text" name="name" class="form-control" required
                            placeholder="e.g. Victorian High-Collar Dress">
                    </div>
                    <div class="form-group">
                        <label>Technical Description</label>
                        <textarea name="description" rows="8" class="form-control" required
                            placeholder="Provide full details about the pattern, silhouette, and required materials..."></textarea>
                    </div>
                </div>

                <!-- Secondary Config -->
                <div style="display: flex; flex-direction: column; gap: 20px;">
                    <div class="form-group">
                        <label>Regular Price ($)</label>
                        <input type="number" step="0.01" name="price" class="form-control" required placeholder="0.00">
                    </div>
                    <div class="form-group">
                        <label>Assigned Collection</label>
                        <select name="category_id" class="form-control" required>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat->id; ?>"><?php echo $cat->name; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Difficulty Tier</label>
                        <select name="level" class="form-control">
                            <option value="BEGINNER">Lvl 1: Beginner</option>
                            <option value="INTERMEDIATE">Lvl 2: Intermediate</option>
                            <option value="ADVANCED">Lvl 3: Advanced</option>
                        </select>
                    </div>
                    <div class="form-group"
                        style="background: rgba(var(--admin-success-rgb), 0.05); padding: 15px; border-radius: 8px; border: 1px solid rgba(var(--admin-success-rgb), 0.1);">
                        <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                            <input type="checkbox" name="on_sale" value="1" style="width: 20px; height: 20px;">
                            <span style="font-weight: 700; color: #ffffff;">Mark as On Sale</span>
                        </label>
                    </div>
                    <div class="form-group">
                        <label>Sale Price ($) <small style="color: var(--admin-text-muted);">(Optional)</small></label>
                        <input type="number" step="0.01" name="sale_price" class="form-control" placeholder="0.00">
                    </div>
                </div>
            </div>

            <div
                style="margin-top: 30px; padding: 30px; background: rgba(255, 255, 255, 0.02); border-radius: 12px; border: 1px solid var(--admin-border);">
                <div class="form-group" style="margin-bottom: 20px;">
                    <label>Product Image (Upload)</label>
                    <input type="file" name="image" accept="image/*" class="form-control"
                        style="background: rgba(0,0,0,0.2);">
                    <small style="color: var(--admin-text-muted); font-size: 0.8rem; display: block; margin-top: 8px;">
                        <i class="fas fa-info-circle"></i> Upload JPG, PNG, GIF, or WebP image
                    </small>
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label>Pattern PDF File (Upload)</label>
                    <input type="file" name="pdf_file" accept="application/pdf" class="form-control"
                        style="background: rgba(0,0,0,0.2);">
                    <small style="color: var(--admin-text-muted); font-size: 0.8rem; display: block; margin-top: 8px;">
                        <i class="fas fa-file-pdf"></i> Upload the downloadable PDF pattern file (Optional)
                    </small>
                </div>
            </div>

            <div
                style="margin-top: 40px; border-top: 1px solid var(--admin-border); padding-top: 30px; display: flex; justify-content: flex-end;">
                <button type="submit" class="btn-admin"
                    style="padding: 15px 50px; font-size: 1rem; font-weight: 800; letter-spacing: 0.5px;">
                    <i class="fas fa-plus-circle"></i> Commit to Catalog
                </button>
            </div>
        </form>
    </div>

    </div>
</body>

</html>