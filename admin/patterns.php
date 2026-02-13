<?php
session_start();
require_once '../config/db.php';
require_once '../includes/functions.php';

// Check if admin is logged in
if (!is_admin_logged_in()) {
    header('Location: login.php');
    exit;
}

$pageTitle = "Manage Patterns Page";
$current_page = 'patterns.php';

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_patterns_content'])) {
    try {
        $badge_text = clean_input($_POST['badge_text']);
        $title_main = clean_input($_POST['title_main']);
        $title_highlight = clean_input($_POST['title_highlight']);
        $title_end = clean_input($_POST['title_end']);
        $description = clean_input($_POST['description']);

        // Image Handling
        $final_image = $_POST['existing_image_url'];
        if (isset($_FILES['hero_image']) && $_FILES['hero_image']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            $file_ext = strtolower(pathinfo($_FILES['hero_image']['name'], PATHINFO_EXTENSION));
            if (in_array($file_ext, $allowed)) {
                $new_filename = uniqid('patterns_hero_') . '.' . $file_ext;
                $upload_dir = '../assets/images/';
                if (!is_dir($upload_dir))
                    mkdir($upload_dir, 0755, true);
                if (move_uploaded_file($_FILES['hero_image']['tmp_name'], $upload_dir . $new_filename)) {
                    $final_image = 'assets/images/' . $new_filename;
                }
            }
        }

        $stmt = $pdo->prepare("UPDATE patterns_page_content SET 
            badge_text = ?, 
            title_main = ?, 
            title_highlight = ?, 
            title_end = ?, 
            description = ?, 
            image_url = ? 
            WHERE section_key = 'hero'");

        $stmt->execute([
            $badge_text,
            $title_main,
            $title_highlight,
            $title_end,
            $description,
            $final_image
        ]);

        set_flash_message('success', 'Patterns page content updated successfully.');
        header('Location: patterns.php');
        exit;

    } catch (PDOException $e) {
        set_flash_message('danger', 'Error updating content: ' . $e->getMessage());
    }
}

// Fetch Current Data
try {
    $stmt = $pdo->query("SELECT * FROM patterns_page_content WHERE section_key = 'hero'");
    $hero = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $hero = [];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Patterns Page | Studio Admin</title>
    <link rel="stylesheet" href="admin-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        .form-section {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--admin-border);
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 30px;
        }

        .form-section h3 {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 20px;
            color: var(--admin-primary);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .preview-container {
            margin-top: 15px;
            padding: 10px;
            border: 2px dashed var(--admin-border);
            border-radius: 8px;
            display: inline-block;
        }

        .preview-img {
            max-width: 100%;
            max-height: 200px;
            border-radius: 4px;
        }
    </style>
</head>

<body>

    <?php include 'sidebar.php'; ?>

    <div class="admin-card" style="max-width: 1000px;">
        <div class="admin-card-header">
            <div>
                <h2 style="font-weight: 800; font-size: 1.6rem; color: #ffffff;">Patterns Page Content</h2>
                <p style="color: var(--admin-text-muted); font-size: 0.9rem;">Manage the hero section of the main
                    patterns catalog.</p>
            </div>
            <div style="display: flex; gap: 10px;">
                <a href="add_product.php" class="btn-admin"
                    style="text-decoration: none; background: var(--admin-success); color: white;">
                    <i class="fas fa-plus-circle"></i> Add New Pattern
                </a>
                <a href="../shop-all.php" target="_blank" class="btn-admin" style="text-decoration: none;">
                    <i class="fas fa-external-link-alt"></i> View Live Page
                </a>
            </div>
        </div>

        <form method="POST" enctype="multipart/form-data">
            <div class="form-section">
                <h3><i class="fas fa-heading"></i> Hero Headline & Intro</h3>
                <div class="admin-grid admin-grid-2">
                    <div class="form-group">
                        <label>Badge Text</label>
                        <input type="text" name="badge_text" class="form-control"
                            value="<?php echo htmlspecialchars($hero['badge_text'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" class="form-control" rows="3"
                            required><?php echo htmlspecialchars($hero['description'] ?? ''); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Headline - Main Part</label>
                        <input type="text" name="title_main" class="form-control"
                            value="<?php echo htmlspecialchars($hero['title_main'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Headline - Highlighted</label>
                        <input type="text" name="title_highlight" class="form-control"
                            value="<?php echo htmlspecialchars($hero['title_highlight'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Headline - End Part</label>
                        <input type="text" name="title_end" class="form-control"
                            value="<?php echo htmlspecialchars($hero['title_end'] ?? ''); ?>">
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3><i class="fas fa-image"></i> Hero Visuals</h3>
                <div class="form-group">
                    <label>Background Image</label>
                    <input type="file" name="hero_image" class="form-control" accept="image/*"
                        onchange="previewImage(event)">
                    <input type="hidden" name="existing_image_url"
                        value="<?php echo htmlspecialchars($hero['image_url'] ?? ''); ?>">

                    <div class="preview-container">
                        <img id="image-preview"
                            src="<?php echo strpos($hero['image_url'], 'http') === 0 ? $hero['image_url'] : '../' . $hero['image_url']; ?>"
                            class="preview-img" alt="Hero Preview">
                    </div>
                    <small style="color: var(--admin-text-muted); display: block; margin-top: 10px;">
                        <i class="fas fa-info-circle"></i> Recommended size: 1920x800px. Upload overrides the current
                        image.
                    </small>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; margin-top: 20px;">
                <button type="submit" name="update_patterns_content" class="btn-admin"
                    style="padding: 15px 40px; font-weight: 800;">
                    <i class="fas fa-save"></i> Save Page Content
                </button>
            </div>
        </form>
    </div>

    <script>
        function previewImage(event) {
            const input = event.target;
            const preview = document.getElementById('image-preview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>

</body>

</html>