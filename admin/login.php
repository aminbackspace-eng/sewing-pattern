<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (is_admin_logged_in()) {
    redirect('dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = clean_input($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin->password)) {
        $_SESSION['admin_id'] = $admin->id;
        $_SESSION['admin_username'] = $admin->username;
        $_SESSION['admin_role'] = $admin->role;
        redirect('dashboard.php');
    } else {
        $error = "Incorrect username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal Login</title>
    <link rel="stylesheet" href="admin-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body class="login-body">
    <div class="login-card">
        <div class="brand-logo-large"><i class="fas fa-cut"></i></div>
        <h2 class="text-center" style="font-weight: 800; font-size: 1.5rem; margin-bottom: 8px;">Admin Login</h2>
        <p class="text-center" style="color: var(--admin-text-muted); font-size: 0.9rem; margin-bottom: 30px;">Studio
            CMS v2.0</p>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required placeholder="Enter admin username"
                    autofocus>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required placeholder="••••••••">
            </div>
            <button type="submit" class="btn-admin"
                style="width: 100%; justify-content: center; padding: 15px; font-size: 1rem; margin-top: 10px;">
                Sign In <i class="fas fa-sign-in-alt" style="margin-left: 8px;"></i>
            </button>
        </form>
    </div>
</body>

</html>