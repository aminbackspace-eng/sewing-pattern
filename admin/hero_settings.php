<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!is_admin_logged_in()) {
    redirect('login.php');
}

$pageTitle = "Hero Section Settings";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_hero'])) {
    $badge_text = clean_input($_POST['badge_text']);
    $title_main = clean_input($_POST['title_main']);
    $title_highlight = clean_input($_POST['title_highlight']);
    $title_end = clean_input($_POST['title_end']);
    $description = clean_input($_POST['description']);
    $button1_text = clean_input($_POST['button1_text']);
    $button1_link = clean_input($_POST['button1_link']);
    $button2_text = clean_input($_POST['button2_text']);
    $button2_link = clean_input($_POST['button2_link']);
    $stat1_number = clean_input($_POST['stat1_number']);
    $stat1_label = clean_input($_POST['stat1_label']);
    $stat2_number = clean_input($_POST['stat2_number']);
    $stat2_label = clean_input($_POST['stat2_label']);
    $floating_badge_label = clean_input($_POST['floating_badge_label']);
    $floating_badge_sub = clean_input($_POST['floating_badge_sub']);

    // Get current hero image
    $current_hero = $pdo->query("SELECT hero_image FROM hero_settings WHERE id = 1")->fetch();
    $hero_image = $current_hero->hero_image;

    // Handle image upload
    if (isset($_FILES['hero_image']) && $_FILES['hero_image']['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        $file_type = $_FILES['hero_image']['type'];

        if (in_array($file_type, $allowed_types)) {
            $upload_dir = '../assets/images/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }

            $file_extension = pathinfo($_FILES['hero_image']['name'], PATHINFO_EXTENSION);
            $new_filename = 'hero-' . time() . '.' . $file_extension;
            $upload_path = $upload_dir . $new_filename;

            if (move_uploaded_file($_FILES['hero_image']['tmp_name'], $upload_path)) {
                // Delete old image if it exists and is not the default
                if ($hero_image && $hero_image !== 'assets/images/hero-fashion.png' && file_exists('../' . $hero_image)) {
                    @unlink('../' . $hero_image);
                }
                $hero_image = 'assets/images/' . $new_filename;
            } else {
                $error_message = "Failed to upload image.";
            }
        } else {
            $error_message = "Invalid file type. Only JPG, PNG, GIF, and WebP are allowed.";
        }
    }

    if (!isset($error_message)) {
        $stmt = $pdo->prepare("UPDATE hero_settings SET 
            badge_text = ?, 
            title_main = ?, 
            title_highlight = ?, 
            title_end = ?, 
            description = ?,
            button1_text = ?,
            button1_link = ?,
            button2_text = ?,
            button2_link = ?,
            stat1_number = ?,
            stat1_label = ?,
            stat2_number = ?,
            stat2_label = ?,
            hero_image = ?,
            floating_badge_label = ?,
            floating_badge_sub = ?
            WHERE id = 1");

        if (
            $stmt->execute([
                $badge_text,
                $title_main,
                $title_highlight,
                $title_end,
                $description,
                $button1_text,
                $button1_link,
                $button2_text,
                $button2_link,
                $stat1_number,
                $stat1_label,
                $stat2_number,
                $stat2_label,
                $hero_image,
                $floating_badge_label,
                $floating_badge_sub
            ])
        ) {
            $success_message = "Hero section updated successfully!";
            // Refresh hero data
            $hero = $pdo->query("SELECT * FROM hero_settings WHERE id = 1")->fetch();
        } else {
            $error_message = "Failed to update hero section.";
        }
    }
}

// Fetch current hero settings
$hero = $pdo->query("SELECT * FROM hero_settings WHERE id = 1")->fetch();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hero Settings | Studio Admin</title>
    <link rel="stylesheet" href="admin-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>

    <?php include 'sidebar.php'; ?>

    <div class="card-table">
        <div class="card-header">
            <h2 style="font-size: 1.1rem; font-weight: 700;">Homepage Hero Section</h2>
            <a href="../index.php" target="_blank" class="btn-admin" style="padding: 8px 16px; font-size: 0.85rem;">
                <i class="fas fa-external-link-alt"></i> Preview Homepage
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
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">

                <!-- Left Column -->
                <div>
                    <h3 style="font-size: 1rem; font-weight: 700; margin-bottom: 20px; color: var(--admin-primary);">
                        <i class="fas fa-text-height"></i> Hero Content
                    </h3>

                    <div class="form-group">
                        <label>Badge Text</label>
                        <input type="text" name="badge_text" class="form-control"
                            value="<?php echo htmlspecialchars($hero->badge_text); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Title - Main Part</label>
                        <input type="text" name="title_main" class="form-control"
                            value="<?php echo htmlspecialchars($hero->title_main); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Title - Highlighted Word</label>
                        <input type="text" name="title_highlight" class="form-control"
                            value="<?php echo htmlspecialchars($hero->title_highlight); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Title - End Part</label>
                        <input type="text" name="title_end" class="form-control"
                            value="<?php echo htmlspecialchars($hero->title_end); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" class="form-control" rows="4"
                            required><?php echo htmlspecialchars($hero->description); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Hero Image</label>
                        <div style="margin-bottom: 15px;">
                            <img id="hero-preview" src="<?php echo '../' . htmlspecialchars($hero->hero_image); ?>"
                                alt="Current Hero Image"
                                style="max-width: 100%; max-height: 200px; border-radius: 8px; border: 2px solid var(--admin-border);">
                        </div>
                        <input type="file" name="hero_image" id="hero_image" class="form-control"
                            accept="image/jpeg,image/jpg,image/png,image/gif,image/webp"
                            onchange="previewHeroImage(event)">
                        <small
                            style="color: var(--admin-text-muted); font-size: 0.8rem; display: block; margin-top: 8px;">
                            <i class="fas fa-info-circle"></i> Upload JPG, PNG, GIF, or WebP (Leave empty to keep
                            current image)
                        </small>
                    </div>
                </div>

                <!-- Right Column -->
                <div>
                    <h3 style="font-size: 1rem; font-weight: 700; margin-bottom: 20px; color: var(--admin-primary);">
                        <i class="fas fa-mouse-pointer"></i> Buttons & Stats
                    </h3>

                    <div class="form-group">
                        <label>Button 1 Text</label>
                        <input type="text" name="button1_text" class="form-control"
                            value="<?php echo htmlspecialchars($hero->button1_text); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Button 1 Link</label>
                        <input type="text" name="button1_link" class="form-control"
                            value="<?php echo htmlspecialchars($hero->button1_link); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Button 2 Text</label>
                        <input type="text" name="button2_text" class="form-control"
                            value="<?php echo htmlspecialchars($hero->button2_text); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Button 2 Link</label>
                        <input type="text" name="button2_link" class="form-control"
                            value="<?php echo htmlspecialchars($hero->button2_link); ?>" required>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div class="form-group">
                            <label>Stat 1 Number</label>
                            <input type="text" name="stat1_number" class="form-control"
                                value="<?php echo htmlspecialchars($hero->stat1_number); ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Stat 1 Label</label>
                            <input type="text" name="stat1_label" class="form-control"
                                value="<?php echo htmlspecialchars($hero->stat1_label); ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Stat 2 Number</label>
                            <input type="text" name="stat2_number" class="form-control"
                                value="<?php echo htmlspecialchars($hero->stat2_number); ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Stat 2 Label</label>
                            <input type="text" name="stat2_label" class="form-control"
                                value="<?php echo htmlspecialchars($hero->stat2_label); ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Floating Badge - Main Label</label>
                        <input type="text" name="floating_badge_label" class="form-control"
                            value="<?php echo htmlspecialchars($hero->floating_badge_label); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Floating Badge - Sub Label</label>
                        <input type="text" name="floating_badge_sub" class="form-control"
                            value="<?php echo htmlspecialchars($hero->floating_badge_sub); ?>" required>
                    </div>
                </div>
            </div>

            <div style="margin-top: 30px; padding-top: 30px; border-top: 1px solid var(--admin-border);">
                <button type="submit" name="update_hero" class="btn-admin" style="padding: 14px 40px; font-size: 1rem;">
                    <i class="fas fa-save"></i> Save Hero Settings
                </button>
            </div>
        </form>
    </div>

    </div>

    <script>
        function previewHeroImage(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    document.getElementById('hero-preview').src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        }
    </script>
</body>

</html>