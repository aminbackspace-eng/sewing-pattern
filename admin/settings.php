<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!is_admin_logged_in()) {
    redirect('login.php');
}

$pageTitle = "System Configuration";

// Fetch settings
$stmt = $pdo->query("SELECT * FROM settings LIMIT 1");
$settings = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $site_name = clean_input($_POST['site_name']);
    $site_email = clean_input($_POST['site_email']);
    $shipping_fee = (float) $_POST['shipping_fee'];

    if ($settings) {
        $update = $pdo->prepare("UPDATE settings SET site_name = ?, site_email = ?, shipping_fee = ? WHERE id = ?");
        $update->execute([$site_name, $site_email, $shipping_fee, $settings->id]);
    } else {
        $insert = $pdo->prepare("INSERT INTO settings (site_name, site_email, shipping_fee) VALUES (?, ?, ?)");
        $insert->execute([$site_name, $site_email, $shipping_fee]);
    }

    set_flash_message('success', 'System parameters updated successfully.');
    redirect('settings.php');
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings | Studio Admin</title>
    <link rel="stylesheet" href="admin-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>

    <?php include 'sidebar.php'; ?>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; max-width: 1200px;">
        <!-- Global Settings -->
        <div
            style="background: var(--admin-card-bg); padding: 40px; border-radius: var(--radius-lg); border: 1px solid var(--admin-border);">
            <h2 style="font-weight: 800; font-size: 1.5rem; margin-bottom: 30px; color: #ffffff;">Global Parameters</h2>

            <form method="POST">
                <div class="form-group">
                    <label>Enterprise Store Name</label>
                    <input type="text" name="site_name" class="form-control"
                        value="<?php echo $settings->site_name ?? 'sewingpattern.studio'; ?>" required>
                </div>
                <div class="form-group">
                    <label>Official Support Email</label>
                    <input type="email" name="site_email" class="form-control"
                        value="<?php echo $settings->site_email ?? 'support@sewingpattern.studio'; ?>" required>
                </div>
                <div class="form-group">
                    <label>Global Shipping Fee ($)</label>
                    <input type="number" step="0.01" name="shipping_fee" class="form-control"
                        value="<?php echo $settings->shipping_fee ?? '0.00'; ?>" required>
                </div>
                <button type="submit" class="btn-admin" style="margin-top: 20px; padding: 15px 40px; font-weight: 800;">
                    <i class="fas fa-save"></i> Save System Config
                </button>
            </form>
        </div>

        <!-- Security / Info -->
        <div style="display: flex; flex-direction: column; gap: 20px;">
            <div
                style="background: var(--admin-primary-light); border: 1px solid rgba(var(--admin-primary-rgb), 0.1); padding: 30px; border-radius: var(--radius-lg);">
                <h3 style="font-size: 1.1rem; color: var(--admin-primary); margin-bottom: 15px;"><i
                        class="fas fa-shield-alt"></i>
                    Security Status</h3>
                <p style="color: var(--admin-text-muted); font-size: 0.9rem; line-height: 1.6;">Your administrative
                    session is protected
                    by PHP Session shielding and CSRF validation logic. Ensure your admin password is rotated every 90
                    days.</p>
            </div>

            <div
                style="background: var(--admin-success-bg); border: 1px solid rgba(var(--admin-success-rgb), 0.1); padding: 30px; border-radius: var(--radius-lg);">
                <h3 style="font-size: 1.1rem; color: var(--admin-success); margin-bottom: 15px;"><i
                        class="fas fa-server"></i> Server Logic</h3>
                <div
                    style="display: flex; flex-direction: column; gap: 10px; font-size: 0.85rem; color: var(--admin-text-muted);">
                    <div style="display: flex; justify-content: space-between;"><span>PHP Version</span><strong>
                            <?php echo phpversion(); ?>
                        </strong></div>
                    <div style="display: flex; justify-content: space-between;"><span>Database
                            Engine</span><strong>MySQL/PDO</strong></div>
                    <div style="display: flex; justify-content: space-between;"><span>System Status</span><strong
                            style="color: var(--admin-success);">Operational</strong></div>
                </div>
            </div>
        </div>
    </div>

    </div>
</body>

</html>