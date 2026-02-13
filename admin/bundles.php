<?php
session_start();
require_once '../config/db.php';
require_once '../includes/functions.php';

// Check if admin is logged in
if (!is_admin_logged_in()) {
    header('Location: login.php');
    exit;
}

$pageTitle = "Manage Bundles Page";
$current_page = 'bundles.php';

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // 1. Update Hero Section
        $hero_title = clean_input($_POST['hero_title']);
        $hero_subtitle = clean_input($_POST['hero_subtitle']);

        // Image Handling
        $final_hero_image = $_POST['existing_hero_image'];
        if (isset($_FILES['hero_image']) && $_FILES['hero_image']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            $file_ext = strtolower(pathinfo($_FILES['hero_image']['name'], PATHINFO_EXTENSION));
            if (in_array($file_ext, $allowed)) {
                $new_filename = uniqid('bundle_hero_') . '.' . $file_ext;
                $upload_dir = '../assets/images/';
                if (!is_dir($upload_dir))
                    mkdir($upload_dir, 0777, true);
                if (move_uploaded_file($_FILES['hero_image']['tmp_name'], $upload_dir . $new_filename)) {
                    $final_hero_image = 'assets/images/' . $new_filename;
                }
            }
        }

        $stmt = $pdo->prepare("UPDATE bundles_content SET title = ?, subtitle = ?, image_url = ? WHERE section_key = 'hero'");
        $stmt->execute([$hero_title, $hero_subtitle, $final_hero_image]);


        // 2. Update Value Props (JSON)
        $props = [];
        for ($i = 0; $i < 3; $i++) {
            $props[] = [
                'icon' => clean_input($_POST['prop_icon'][$i]),
                'title' => clean_input($_POST['prop_title'][$i]),
                'desc' => clean_input($_POST['prop_desc'][$i])
            ];
        }
        $json_props = json_encode($props);

        $stmt = $pdo->prepare("UPDATE bundles_content SET extra_data = ? WHERE section_key = 'value_props'");
        $stmt->execute([$json_props]);


        set_flash_message('success', 'Bundles page content updated successfully.');
        header('Location: bundles.php');
        exit;

    } catch (PDOException $e) {
        set_flash_message('danger', 'Error updating content: ' . $e->getMessage());
    }
}

// Fetch Current Data
$content = [];
$stmt = $pdo->query("SELECT * FROM bundles_content");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $content[$row['section_key']] = $row;
}

$hero = $content['hero'] ?? [];
$value_props = json_decode($content['value_props']['extra_data'] ?? '[]', true);

// Ensure 3 empty props if none exist
while (count($value_props) < 3) {
    $value_props[] = ['icon' => '', 'title' => '', 'desc' => ''];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bundles - Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin-style.css">
    <style>
        .form-section {
            background: var(--admin-card-bg);
            border-radius: var(--radius-lg);
            padding: 30px;
            margin-bottom: 30px;
            border: 1px solid var(--admin-border);
            box-shadow: var(--shadow-sm);
        }

        .form-section h3 {
            margin-top: 0;
            margin-bottom: 25px;
            color: var(--admin-text-main);
            font-size: 1.2rem;
            font-weight: 800;
            border-bottom: 1px solid var(--admin-border);
            padding-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .form-section h3 i {
            color: var(--admin-primary);
        }

        .btn-primary {
            background: var(--admin-primary);
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: var(--radius-md);
            cursor: pointer;
            font-weight: 700;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 6px rgba(59, 130, 246, 0.2);
        }

        .btn-primary:hover {
            background: var(--admin-primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 6px 10px rgba(59, 130, 246, 0.3);
        }

        .icon-select {
            font-family: 'Font Awesome 5 Free', 'Inter', sans-serif;
            font-weight: 900;
        }

        .prop-item {
            background: rgba(255, 255, 255, 0.02);
            padding: 20px;
            border-radius: var(--radius-md);
            margin-bottom: 15px;
            border: 1px solid var(--admin-border);
            transition: all 0.2s;
        }

        .prop-item:hover {
            border-color: var(--admin-primary);
            background: rgba(255, 255, 255, 0.04);
        }
    </style>
</head>

<body>

    <?php include 'sidebar.php'; ?>

    <main class="main-content">
        <header class="top-bar">
            <h1>Bundles Page Management</h1>
            <a href="../bundles.php" target="_blank" class="btn-primary"
                style="text-decoration: none; font-size: 0.9rem;"><i class="fas fa-external-link-alt"></i> View Live
                Page</a>
        </header>

        <div class="content-wrapper">
            <?php display_flash_message(); ?>

            <form action="bundles.php" method="POST" enctype="multipart/form-data">

                <!-- Hero Section -->
                <div class="form-section">
                    <h3><i class="fas fa-image"></i> Hero Banner</h3>
                    <div class="form-group">
                        <label>Main Headline</label>
                        <input type="text" name="hero_title" class="form-control"
                            value="<?php echo htmlspecialchars($hero['title'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Subtitle / Description</label>
                        <textarea name="hero_subtitle"
                            class="form-control"><?php echo htmlspecialchars($hero['subtitle'] ?? ''); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Background Image</label>
                        <input type="file" name="hero_image" class="form-control" accept="image/*">
                        <input type="hidden" name="existing_hero_image"
                            value="<?php echo htmlspecialchars($hero['image_url'] ?? ''); ?>">
                        <?php if (!empty($hero['image_url'])): ?>
                            <div style="margin-top: 10px;">
                                <img src="../<?php echo htmlspecialchars($hero['image_url']); ?>"
                                    style="max-height: 100px; border-radius: 4px;">
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Value Props Section -->
                <div class="form-section">
                    <h3><i class="fas fa-list-ul"></i> Value Propositions (Why Buy?)</h3>
                    <p style="color: #666; font-size: 0.9rem; margin-bottom: 15px;">Configure the 3 key benefits shown
                        below the hero.</p>

                    <div class="grid"
                        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px;">
                        <?php foreach ($value_props as $index => $prop): ?>
                            <div class="prop-item">
                                <h4 style="margin-top: 0; margin-bottom: 10px; font-size: 0.95rem;">Benefit #
                                    <?php echo $index + 1; ?>
                                </h4>
                                <div class="form-group">
                                    <label>Icon (FontAwesome Class Name, e.g., 'gift')</label>
                                    <input type="text" name="prop_icon[]" class="form-control"
                                        value="<?php echo htmlspecialchars($prop['icon']); ?>"
                                        placeholder="e.g. percentage">
                                </div>
                                <div class="form-group">
                                    <label>Title</label>
                                    <input type="text" name="prop_title[]" class="form-control"
                                        value="<?php echo htmlspecialchars($prop['title']); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Short Description</label>
                                    <input type="text" name="prop_desc[]" class="form-control"
                                        value="<?php echo htmlspecialchars($prop['desc']); ?>">
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="form-group" style="margin-top: 30px;">
                    <button type="submit" class="btn-primary" style="width: 100%; padding: 15px; font-size: 1.1rem;"><i
                            class="fas fa-save"></i> Save All Changes</button>
                </div>
            </form>
        </div>
    </main>

    <script>
        // Optional JS for icon preview or validation could go here
    </script>
</body>

</html>