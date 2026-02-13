<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!is_admin_logged_in()) {
    redirect('login.php');
}

$pageTitle = "Sewing Guide Settings";

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_sewing_guide'])) {

    // Helper to update a section
    function updateSection($pdo, $key, $postData)
    {
        $title = clean_input($postData[$key . '_title']);
        $subtitle = isset($postData[$key . '_subtitle']) ? clean_input($postData[$key . '_subtitle']) : '';
        $content = isset($postData[$key . '_content']) ? clean_input($postData[$key . '_content']) : '';

        // Handle Image Upload if exists
        $image_url_field = $key . '_image_current';
        $existing_image = isset($postData[$image_url_field]) ? $postData[$image_url_field] : '';
        $final_image = $existing_image;

        if (isset($_FILES[$key . '_image']) && $_FILES[$key . '_image']['error'] === UPLOAD_ERR_OK) {
            $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            $file_type = $_FILES[$key . '_image']['type'];

            if (in_array($file_type, $allowed_types)) {
                $upload_dir = '../assets/images/';
                if (!is_dir($upload_dir))
                    mkdir($upload_dir, 0755, true);

                $file_extension = pathinfo($_FILES[$key . '_image']['name'], PATHINFO_EXTENSION);
                $new_filename = 'guide-' . $key . '-' . time() . '.' . $file_extension;
                $upload_path = $upload_dir . $new_filename;

                if (move_uploaded_file($_FILES[$key . '_image']['tmp_name'], $upload_path)) {
                    // Try to delete old image if local
                    if ($existing_image && strpos($existing_image, 'assets/images/') !== false && file_exists('../' . $existing_image)) {
                        @unlink('../' . $existing_image);
                    }
                    $final_image = 'assets/images/' . $new_filename;
                }
            }
        }

        $stmt = $pdo->prepare("UPDATE sewing_guide_content SET title = ?, subtitle = ?, content = ?, image_url = ? WHERE section_key = ?");
        return $stmt->execute([$title, $subtitle, $content, $final_image, $key]);
    }

    $keys = ['hero', 'measurements', 'symbols', 'fabric', 'tools'];
    $success = true;

    foreach ($keys as $key) {
        if (!updateSection($pdo, $key, $_POST)) {
            $success = false;
        }
    }

    if ($success) {
        $success_message = "Sewing Guide updated successfully!";
    } else {
        $error_message = "Failed to update some sections.";
    }
}

// Fetch all sections
$sections = [];
$stmt = $pdo->query("SELECT * FROM sewing_guide_content");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $sections[$row['section_key']] = $row;
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sewing Guide Settings | Studio Admin</title>
    <link rel="stylesheet" href="admin-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>

    <?php include 'sidebar.php'; ?>

    <div class="card-table">
        <div class="card-header">
            <h2 style="font-size: 1.1rem; font-weight: 700;">Sewing Guide Content</h2>
            <a href="../sewing-guide.php" target="_blank" class="btn-admin"
                style="padding: 8px 16px; font-size: 0.85rem;">
                <i class="fas fa-external-link-alt"></i> Preview Page
            </a>
        </div>

        <?php if (isset($success_message)): ?>
            <div
                style="background: var(--admin-success-bg); color: var(--admin-success); padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid rgba(var(--admin-success-rgb), 0.2);">
                <i class="fas fa-check-circle"></i>
                <?php echo $success_message; ?>
            </div>
        <?php endif; ?>

        <?php if (isset($error_message)): ?>
            <div
                style="background: var(--admin-danger-bg); color: var(--admin-danger); padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid rgba(var(--admin-danger-rgb), 0.2);">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" style="padding: 30px;">

            <!-- Hero Section -->
            <div style="border-bottom: 1px solid var(--admin-border); padding-bottom: 30px; margin-bottom: 30px;">
                <h3 style="color: var(--admin-primary); margin-bottom: 20px;">1. Hero Header</h3>
                <div class="form-group">
                    <label>Main Title</label>
                    <input type="text" name="hero_title" class="form-control"
                        value="<?php echo htmlspecialchars($sections['hero']['title'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label>Subtitle / Description</label>
                    <textarea name="hero_subtitle" class="form-control"
                        rows="3"><?php echo htmlspecialchars($sections['hero']['subtitle'] ?? ''); ?></textarea>
                </div>
                <div class="form-group">
                    <label>Hero Image</label>
                    <?php if (!empty($sections['hero']['image_url'])): ?>
                        <div style="margin: 10px 0;"><img
                                src="<?php echo strpos($sections['hero']['image_url'], 'http') === 0 ? $sections['hero']['image_url'] : '../' . $sections['hero']['image_url']; ?>"
                                style="height: 100px; border-radius: 8px;"></div>
                    <?php endif; ?>
                    <input type="hidden" name="hero_image_current"
                        value="<?php echo htmlspecialchars($sections['hero']['image_url'] ?? ''); ?>">
                    <input type="file" name="hero_image" class="form-control" accept="image/*">
                </div>
            </div>

            <!-- Measurements Section -->
            <div style="border-bottom: 1px solid var(--admin-border); padding-bottom: 30px; margin-bottom: 30px;">
                <h3 style="color: var(--admin-primary); margin-bottom: 20px;">2. Measurements Section</h3>
                <div class="form-group">
                    <label>Section Title</label>
                    <input type="text" name="measurements_title" class="form-control"
                        value="<?php echo htmlspecialchars($sections['measurements']['title'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label>Content Description</label>
                    <textarea name="measurements_content" class="form-control"
                        rows="3"><?php echo htmlspecialchars($sections['measurements']['content'] ?? ''); ?></textarea>
                </div>
                <div class="form-group">
                    <label>Side Image</label>
                    <?php if (!empty($sections['measurements']['image_url'])): ?>
                        <div style="margin: 10px 0;"><img
                                src="<?php echo strpos($sections['measurements']['image_url'], 'http') === 0 ? $sections['measurements']['image_url'] : '../' . $sections['measurements']['image_url']; ?>"
                                style="height: 100px; border-radius: 8px;"></div>
                    <?php endif; ?>
                    <input type="hidden" name="measurements_image_current"
                        value="<?php echo htmlspecialchars($sections['measurements']['image_url'] ?? ''); ?>">
                    <input type="file" name="measurements_image" class="form-control" accept="image/*">
                </div>
            </div>

            <!-- Symbols Section -->
            <div style="border-bottom: 1px solid var(--admin-border); padding-bottom: 30px; margin-bottom: 30px;">
                <h3 style="color: var(--admin-primary); margin-bottom: 20px;">3. Pattern Symbols Section</h3>
                <div class="form-group">
                    <label>Section Title</label>
                    <input type="text" name="symbols_title" class="form-control"
                        value="<?php echo htmlspecialchars($sections['symbols']['title'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label>Intro Content</label>
                    <textarea name="symbols_content" class="form-control"
                        rows="2"><?php echo htmlspecialchars($sections['symbols']['content'] ?? ''); ?></textarea>
                </div>
            </div>

            <!-- Fabric Section -->
            <div style="border-bottom: 1px solid var(--admin-border); padding-bottom: 30px; margin-bottom: 30px;">
                <h3 style="color: var(--admin-primary); margin-bottom: 20px;">4. Fabric Guide Section</h3>
                <div class="form-group">
                    <label>Section Title</label>
                    <input type="text" name="fabric_title" class="form-control"
                        value="<?php echo htmlspecialchars($sections['fabric']['title'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label>Content Description</label>
                    <textarea name="fabric_content" class="form-control"
                        rows="3"><?php echo htmlspecialchars($sections['fabric']['content'] ?? ''); ?></textarea>
                </div>
                <div class="form-group">
                    <label>Side Image</label>
                    <?php if (!empty($sections['fabric']['image_url'])): ?>
                        <div style="margin: 10px 0;"><img
                                src="<?php echo strpos($sections['fabric']['image_url'], 'http') === 0 ? $sections['fabric']['image_url'] : '../' . $sections['fabric']['image_url']; ?>"
                                style="height: 100px; border-radius: 8px;"></div>
                    <?php endif; ?>
                    <input type="hidden" name="fabric_image_current"
                        value="<?php echo htmlspecialchars($sections['fabric']['image_url'] ?? ''); ?>">
                    <input type="file" name="fabric_image" class="form-control" accept="image/*">
                </div>
            </div>

            <!-- Tools Section -->
            <div style="margin-bottom: 30px;">
                <h3 style="color: var(--admin-primary); margin-bottom: 20px;">5. Tools Section</h3>
                <div class="form-group">
                    <label>Section Title</label>
                    <input type="text" name="tools_title" class="form-control"
                        value="<?php echo htmlspecialchars($sections['tools']['title'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label>Intro Content</label>
                    <textarea name="tools_content" class="form-control"
                        rows="2"><?php echo htmlspecialchars($sections['tools']['content'] ?? ''); ?></textarea>
                </div>
            </div>

            <div style="margin-top: 30px; padding-top: 30px; border-top: 1px solid var(--admin-border);">
                <button type="submit" name="update_sewing_guide" class="btn-admin"
                    style="padding: 14px 40px; font-size: 1rem;">
                    <i class="fas fa-save"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
</body>

</html>