<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!is_admin_logged_in()) {
    redirect('login.php');
}

$pageTitle = "Collection Management";

// Handle Add Category
if (isset($_POST['add_category'])) {
    $name = clean_input($_POST['name']);
    $subtitle = clean_input($_POST['subtitle']);
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));

    // Handle Image Upload
    $image_path = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $upload_dir = '../assets/images/categories/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        $file_ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $new_filename = $slug . '-' . time() . '.' . $file_ext;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $new_filename)) {
            $image_path = 'assets/images/categories/' . $new_filename;
        }
    }

    // Check if exists
    $check = $pdo->prepare("SELECT id FROM categories WHERE slug = ?");
    $check->execute([$slug]);
    if ($check->fetch()) {
        set_flash_message('danger', 'A collection with this name already exists.');
    } else {
        $stmt = $pdo->prepare("INSERT INTO categories (name, slug, subtitle, image) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $slug, $subtitle, $image_path]);
        set_flash_message('success', "'$name' collection has been created.");
    }
}

// Handle Delete Category
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    // Avoid deleting if patterns are linked (optional logic, but here we just move them to uncategorized if it existed, or just delete)
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    set_flash_message('warning', 'Collection deleted from database.');
    redirect('categories.php');
}

$categories = $pdo->query("SELECT c.*, (SELECT COUNT(*) FROM products WHERE category_id = c.id) as product_count FROM categories c ORDER BY c.name ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories | Studio Admin</title>
    <link rel="stylesheet" href="admin-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>

    <?php include 'sidebar.php'; ?>

    <div style="display: grid; grid-template-columns: 380px 1fr; gap: 30px;">
        <!-- Add Category Form -->
        <div
            style="background: var(--admin-card-bg); padding: 30px; border-radius: var(--radius-lg); border: 1px solid var(--admin-border); height: fit-content;">
            <h2
                style="font-size: 1.2rem; font-weight: 800; margin-bottom: 25px; border-left: 4px solid var(--admin-primary); padding-left: 15px;">
                New Collection</h2>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Collection Name</label>
                    <input type="text" name="name" class="form-control" placeholder="e.g. Summer Patterns" required>
                </div>

                <div class="form-group">
                    <label>Subtitle</label>
                    <input type="text" name="subtitle" class="form-control" placeholder="e.g. Browse All">
                </div>

                <div class="form-group">
                    <label>Cover Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    <small
                        style="color: var(--admin-text-muted); font-size: 0.75rem; display: block; margin-top: 5px;">Recommended
                        size: 600x600px</small>
                </div>

                <button type="submit" name="add_category" class="btn-admin"
                    style="width: 100%; justify-content: center; padding: 15px; font-weight: 800;">
                    <i class="fas fa-layer-group"></i> Create Collection
                </button>
            </form>

            <div style="margin-top: 30px; padding: 20px; background: rgba(59, 130, 246, 0.05); border-radius: 12px;">
                <h4
                    style="font-size: 0.85rem; color: var(--admin-primary); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 10px;">
                    Pro Tip</h4>
                <p style="font-size: 0.8rem; color: #cbd5e1; line-height: 1.5;">Unique collections help customers filter
                    patterns more efficiently based on product types.</p>
            </div>
        </div>

        <!-- Categories List -->
        <div class="card-table">
            <div class="card-header">
                <h2 style="font-size: 1.1rem; font-weight: 700;">Global Hierarchy</h2>
                <span class="badge" style="background: rgba(255,255,255,0.05); color: #ffffff;">
                    <?php echo count($categories); ?> Active
                </span>
            </div>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Collection Name</th>
                        <th>URL Segment</th>
                        <th>Inventory</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $cat): ?>
                        <tr>
                            <td><strong style="font-size: 1rem; color: #ffffff;">
                                    <?php echo $cat->name; ?>
                                </strong></td>
                            <td><code
                                    style="background: rgba(0,0,0,0.2); padding: 3px 8px; border-radius: 4px; font-size: 0.8rem; color: #3b82f6;">/<?php echo $cat->slug; ?></code>
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <span style="font-weight: 800;">
                                        <?php echo $cat->product_count; ?>
                                    </span>
                                    <span style="font-size: 0.8rem; color: var(--admin-text-muted);">Patterns</span>
                                </div>
                            </td>
                            <td style="text-align: right;">
                                <a href="categories.php?delete=<?php echo $cat->id; ?>"
                                    onclick="return confirm('Deleting a collection may un-catalog linked patterns. Continue?')"
                                    class="btn-admin"
                                    style="background: rgba(239, 68, 68, 0.1); color: #ef4444; padding: 10px;">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    </div>
</body>

</html>