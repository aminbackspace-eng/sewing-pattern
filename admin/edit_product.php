<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!is_admin_logged_in()) {
    redirect('login.php');
}

if (!isset($_GET['id'])) {
    redirect('products.php');
}

$id = (int) $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    redirect('products.php');
}

$pageTitle = "Edit Pattern: " . $product->name;
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = clean_input($_POST['name']);
    $price = (float) $_POST['price'];
    $category_id = (int) $_POST['category_id'];
    $level = $_POST['level'];
    $description = clean_input($_POST['description']);
    $on_sale = isset($_POST['on_sale']) ? 1 : 0;
    $sale_price = (!empty($_POST['sale_price'])) ? (float) $_POST['sale_price'] : null;
    $base_slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
    $slug = $base_slug;

    // Ensure slug is unique, excluding current product
    $counter = 1;
    while (true) {
        $stmt = $pdo->prepare("SELECT id FROM products WHERE slug = ? AND id != ?");
        $stmt->execute([$slug, $id]);
        if ($stmt->rowCount() == 0) {
            break;
        }
        $slug = $base_slug . '-' . $counter;
        $counter++;
    }

    // Image Handling
    $image_path = $product->image;
    $upload_dir = '../images/patterns/';
    if (!is_dir($upload_dir))
        mkdir($upload_dir, 0777, true);

    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $filename = time() . '_' . basename($_FILES['image']['name']);
        if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $filename)) {
            $image_path = 'images/patterns/' . $filename;
        }
    }

    // PDF File Handling
    $pdf_path = $product->pdf_file;
    $pdf_upload_dir = '../files/patterns/';
    if (!is_dir($pdf_upload_dir))
        mkdir($pdf_upload_dir, 0777, true);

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
        $stmt = $pdo->prepare("UPDATE products SET name = ?, slug = ?, price = ?, sale_price = ?, on_sale = ?, category_id = ?, level = ?, description = ?, image = ?, pdf_file = ? WHERE id = ?");
        $stmt->execute([$name, $slug, $price, $sale_price, $on_sale, $category_id, $level, $description, $image_path, $pdf_path, $id]);

        set_flash_message('success', 'Pattern updated successfully!');
        redirect('products.php');
    } catch (PDOException $e) {
        $error = "Update Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pattern | Studio Admin</title>
    <link rel="stylesheet" href="admin-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>

    <?php include 'sidebar.php'; ?>

    <div class="admin-card" style="max-width: 900px;">
        <div class="admin-card-header">
            <div style="display: flex; align-items: center; gap: 15px;">
                <a href="products.php" style="color: var(--admin-text-muted); text-decoration: none;"><i
                        class="fas fa-arrow-left"></i> Back to Catalog</a>
                <h2 style="font-weight: 800; font-size: 1.5rem; color: #ffffff;">Edit Pattern Details</h2>
            </div>
        </div>

        <?php if (isset($error)): ?>
            <div
                style="background: rgba(239, 68, 68, 0.1); color: #ef4444; padding: 15px; border-radius: 8px; margin-bottom: 25px; border: 1px solid rgba(239, 68, 68, 0.2);">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="admin-grid admin-grid-1-1">
                <div class="form-group">
                    <label>Pattern Name</label>
                    <input type="text" name="name" class="form-control" value="<?php echo $product->name; ?>" required>
                </div>
                <div class="form-group">
                    <label>Regular Price ($)</label>
                    <input type="number" step="0.01" name="price" class="form-control"
                        value="<?php echo $product->price; ?>" required>
                </div>
            </div>

            <div class="admin-grid admin-grid-1-1" style="margin-top: -15px;">
                <div class="form-group">
                    <label>Collection</label>
                    <select name="category_id" class="form-control" required>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat->id; ?>" <?php echo $product->category_id == $cat->id ? 'selected' : ''; ?>>
                                <?php echo $cat->name; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Sewing Expertise</label>
                    <select name="level" class="form-control">
                        <option value="BEGINNER" <?php echo $product->level == 'BEGINNER' ? 'selected' : ''; ?>>Beginner
                            (Level 1)</option>
                        <option value="INTERMEDIATE" <?php echo $product->level == 'INTERMEDIATE' ? 'selected' : ''; ?>>
                            Intermediate (Level 2)</option>
                        <option value="ADVANCED" <?php echo $product->level == 'ADVANCED' ? 'selected' : ''; ?>>Advanced
                            (Level 3)</option>
                    </select>
                </div>
            </div>

            <div class="admin-grid admin-grid-1-1" style="margin-top: -15px;">
                <div class="form-group"
                    style="background: rgba(var(--admin-success-rgb), 0.05); padding: 15px; border-radius: 8px; border: 1px solid rgba(var(--admin-success-rgb), 0.1); align-self: end;">
                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                        <input type="checkbox" name="on_sale" value="1" style="width: 20px; height: 20px;" <?php echo $product->on_sale ? 'checked' : ''; ?>>
                        <span style="font-weight: 700; color: #ffffff;">Mark as On Sale</span>
                    </label>
                </div>
                <div class="form-group">
                    <label>Sale Price ($) <small style="color: var(--admin-text-muted);">(Optional)</small></label>
                    <input type="number" step="0.01" name="sale_price" class="form-control"
                        value="<?php echo $product->sale_price; ?>" placeholder="0.00">
                </div>
            </div>

            <div class="form-group">
                <label>Pattern Description</label>
                <textarea name="description" rows="6" class="form-control"
                    required><?php echo $product->description; ?></textarea>
            </div>

            <div
                style="display: flex; gap: 20px; flex-wrap: wrap; margin-top: 20px; padding: 25px; background: rgba(255, 255, 255, 0.02); border-radius: 12px; align-items: center; border: 1px solid var(--admin-border);">
                <div style="width: 100px;">
                    <label
                        style="display: block; margin-bottom: 8px; font-size: 0.8rem; color: var(--admin-text-muted);">Current</label>
                    <img src="<?php echo str_starts_with($product->image, 'http') ? $product->image : '../' . $product->image; ?>"
                        style="width: 100%; height: auto; border-radius: 8px;">
                </div>
                <div class="form-group" style="margin-bottom: 0; flex: 1; min-width: 250px;">
                    <label>Replace Image (Optional)</label>
                    <input type="file" name="image" accept="image/*" class="form-control"
                        style="background: rgba(0,0,0,0.2);">
                    <small style="color: var(--admin-text-muted); font-size: 0.8rem; display: block; margin-top: 8px;">
                        <i class="fas fa-info-circle"></i> Leave empty to keep current image
                    </small>
                </div>
            </div>

            <div
                style="margin-top: 20px; padding: 25px; background: rgba(255, 255, 255, 0.02); border-radius: 12px; border: 1px solid var(--admin-border);">
                <div class="form-group" style="margin-bottom: 0;">
                    <label>Pattern PDF File</label>
                    <?php if ($product->pdf_file): ?>
                        <div
                            style="margin-bottom: 10px; padding: 10px; background: rgba(34, 197, 94, 0.1); border-radius: 6px; border: 1px solid rgba(34, 197, 94, 0.2);">
                            <i class="fas fa-file-pdf" style="color: #22c55e;"></i>
                            <span style="color: #22c55e; margin-left: 8px;">PDF Attached:
                                <?php echo basename($product->pdf_file); ?></span>
                        </div>
                    <?php else: ?>
                        <div
                            style="margin-bottom: 10px; padding: 10px; background: rgba(251, 146, 60, 0.1); border-radius: 6px; border: 1px solid rgba(251, 146, 60, 0.2);">
                            <i class="fas fa-info-circle" style="color: #fb923c;"></i>
                            <span style="color: #fb923c; margin-left: 8px;">No PDF file attached</span>
                        </div>
                    <?php endif; ?>
                    <input type="file" name="pdf_file" accept="application/pdf" class="form-control"
                        style="background: rgba(0,0,0,0.2);">
                    <small style="color: var(--admin-text-muted); font-size: 0.8rem; display: block; margin-top: 8px;">
                        <i class="fas fa-file-pdf"></i> Upload or replace the downloadable PDF pattern file (Optional)
                    </small>
                </div>
            </div>

            <div
                style="margin-top: 40px; border-top: 1px solid var(--admin-border); padding-top: 30px; display: flex; justify-content: flex-end;">
                <button type="submit" class="btn-admin" style="padding: 15px 40px; font-size: 1rem;">
                    <i class="fas fa-save"></i> Save Changes
                </button>
            </div>
        </form>
    </div>

    </div>
</body>

</html>