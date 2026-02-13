<?php
session_start();
require_once '../config/db.php';
require_once '../includes/functions.php';

// Check if admin is logged in
if (!is_admin_logged_in()) {
    header('Location: login.php');
    exit;
}

$pageTitle = "About Us Details";
$current_page = 'about.php';

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Iterate through posted sections
        foreach ($_POST['sections'] as $key => $data) {

            // Handle Image Upload
            $image_field_name = "image_" . $key;
            $final_image = $data['existing_image'] ?? '';

            if (isset($_FILES['sections']['name'][$key]['image']) && $_FILES['sections']['error'][$key]['image'] === UPLOAD_ERR_OK) {
                $file_tmp = $_FILES['sections']['tmp_name'][$key]['image'];
                $file_name = $_FILES['sections']['name'][$key]['image'];
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                $allowed = ['jpg', 'jpeg', 'png', 'webp'];

                if (in_array($file_ext, $allowed)) {
                    $new_filename = uniqid('about_' . $key . '_') . '.' . $file_ext;
                    $upload_dir = '../assets/images/';
                    if (!is_dir($upload_dir))
                        mkdir($upload_dir, 0777, true);

                    if (move_uploaded_file($file_tmp, $upload_dir . $new_filename)) {
                        $final_image = 'assets/images/' . $new_filename;
                    }
                }
            }

            // Prepare Update
            $sql = "UPDATE about_us_content SET 
                    title = ?, 
                    subtitle = ?, 
                    content = ?, 
                    image_url = ? 
                    WHERE section_key = ?";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $data['title'] ?? '',
                $data['subtitle'] ?? '',
                $data['content'] ?? '',
                $final_image,
                $key
            ]);
        }

        set_flash_message('success', 'About Us content updated successfully.');
        header('Location: about.php');
        exit;

    } catch (PDOException $e) {
        set_flash_message('danger', 'Error updating content: ' . $e->getMessage());
    }
}

// Fetch Current Content
$sections = [];
try {
    $stmt = $pdo->query("SELECT * FROM about_us_content");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $sections[$row['section_key']] = $row;
    }
} catch (PDOException $e) {
    // Handle error
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage About Us - Admin Panel</title>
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

        .current-image {
            max-width: 150px;
            margin-top: 15px;
            border-radius: var(--radius-md);
            display: block;
            border: 2px solid var(--admin-border);
            padding: 5px;
            background: rgba(255, 255, 255, 0.02);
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

        .main-content {
            padding: 10px;
        }
    </style>
</head>

<body>

    <?php include 'sidebar.php'; ?>

    <main class="main-content">
        <header class="top-bar">
            <h1>About Us Management</h1>
            <a href="../about.php" target="_blank" class="btn-primary"
                style="text-decoration: none; font-size: 0.9rem;"><i class="fas fa-external-link-alt"></i> View Page</a>
        </header>

        <div class="content-wrapper">
            <?php display_flash_message(); ?>

            <form action="about.php" method="POST" enctype="multipart/form-data">

                <!-- Hero Section -->
                <div class="form-section">
                    <h3><i class="fas fa-image"></i> Hero Section</h3>
                    <div class="form-group">
                        <label>Main Headline</label>
                        <input type="text" name="sections[hero][title]" class="form-control"
                            value="<?php echo htmlspecialchars($sections['hero']['title'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>Subtitle / Introduction</label>
                        <textarea name="sections[hero][subtitle]"
                            class="form-control"><?php echo htmlspecialchars($sections['hero']['subtitle'] ?? ''); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Background Image</label>
                        <input type="file" name="sections[hero][image]" class="form-control" accept="image/*">
                        <input type="hidden" name="sections[hero][existing_image]"
                            value="<?php echo htmlspecialchars($sections['hero']['image_url'] ?? ''); ?>">
                        <?php if (!empty($sections['hero']['image_url'])): ?>
                            <img src="../<?php echo htmlspecialchars($sections['hero']['image_url']); ?>"
                                class="current-image">
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Our Story Section -->
                <div class="form-section">
                    <h3><i class="fas fa-book-open"></i> Our Story</h3>
                    <div class="form-group">
                        <label>Section Title</label>
                        <input type="text" name="sections[story][title]" class="form-control"
                            value="<?php echo htmlspecialchars($sections['story']['title'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>Main Content</label>
                        <textarea name="sections[story][content]" class="form-control"
                            style="min-height: 150px;"><?php echo htmlspecialchars($sections['story']['content'] ?? ''); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Side Image</label>
                        <input type="file" name="sections[story][image]" class="form-control" accept="image/*">
                        <input type="hidden" name="sections[story][existing_image]"
                            value="<?php echo htmlspecialchars($sections['story']['image_url'] ?? ''); ?>">
                        <?php if (!empty($sections['story']['image_url'])): ?>
                            <img src="../<?php echo htmlspecialchars($sections['story']['image_url']); ?>"
                                class="current-image">
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Studio Section -->
                <div class="form-section">
                    <h3><i class="fas fa-building"></i> Digital Studio</h3>
                    <div class="form-group">
                        <label>Title</label>
                        <input type="text" name="sections[studio][title]" class="form-control"
                            value="<?php echo htmlspecialchars($sections['studio']['title'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="sections[studio][content]"
                            class="form-control"><?php echo htmlspecialchars($sections['studio']['content'] ?? ''); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Background Image</label>
                        <input type="file" name="sections[studio][image]" class="form-control" accept="image/*">
                        <input type="hidden" name="sections[studio][existing_image]"
                            value="<?php echo htmlspecialchars($sections['studio']['image_url'] ?? ''); ?>">
                        <?php if (!empty($sections['studio']['image_url'])): ?>
                            <img src="../<?php echo htmlspecialchars($sections['studio']['image_url']); ?>"
                                class="current-image">
                        <?php endif; ?>
                    </div>
                </div>

                <div class="form-group" style="margin-top: 30px;">
                    <button type="submit" class="btn-primary" style="width: 100%; padding: 15px; font-size: 1.1rem;"><i
                            class="fas fa-save"></i> Save Changes</button>
                </div>
            </form>
        </div>
    </main>

    <script>
        // Simple script to toggle sidebar if needed, or rely on included scripts
    </script>
</body>

</html>