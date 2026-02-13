<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo"><i class="fas fa-cut"></i></div>
        <h2 style="font-size: 1.1rem; letter-spacing: 0.5px; color: #ffffff;">Studio Admin</h2>
    </div>

    <nav class="nav-menu">
        <a href="dashboard.php" class="nav-item <?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
            <i class="fas fa-th-large"></i> Dashboard
        </a>
        <a href="products.php"
            class="nav-item <?php echo (in_array($current_page, ['products.php', 'add_product.php', 'edit_product.php']) && !isset($_GET['category_slug'])) ? 'active' : ''; ?>">
            <i class="fas fa-shapes"></i> All Patterns
        </a>

        <a href="categories.php" class="nav-item <?php echo $current_page == 'categories.php' ? 'active' : ''; ?>">
            <i class="fas fa-tags"></i> Categories
        </a>
        <a href="orders.php"
            class="nav-item <?php echo in_array($current_page, ['orders.php', 'view_order.php']) ? 'active' : ''; ?>">
            <i class="fas fa-shopping-bag"></i> Orders
        </a>
        <a href="users.php" class="nav-item <?php echo $current_page == 'users.php' ? 'active' : ''; ?>">
            <i class="fas fa-user-friends"></i> Customers
        </a>
        <a href="sewing_guide.php" class="nav-item <?php echo $current_page == 'sewing_guide.php' ? 'active' : ''; ?>">
            <i class="fas fa-book-open"></i> Sewing Guide
        </a>
        <a href="bundles.php" class="nav-item <?php echo $current_page == 'bundles.php' ? 'active' : ''; ?>">
            <i class="fas fa-box-open"></i> Bundles
        </a>
        <a href="patterns.php" class="nav-item <?php echo $current_page == 'patterns.php' ? 'active' : ''; ?>">
            <i class="fas fa-edit"></i> Patterns Page
        </a>
        <a href="hero_settings.php"
            class="nav-item <?php echo $current_page == 'hero_settings.php' ? 'active' : ''; ?>">
            <i class="fas fa-home"></i> Hero Section
        </a>
        <a href="about.php" class="nav-item <?php echo $current_page == 'about.php' ? 'active' : ''; ?>">
            <i class="fas fa-info-circle"></i> About Us
        </a>
        <a href="settings.php" class="nav-item <?php echo $current_page == 'settings.php' ? 'active' : ''; ?>">
            <i class="fas fa-sliders-h"></i> Settings
        </a>
    </nav>

    <div style="padding: 20px; border-top: 1px solid rgba(255,255,255,0.05);">
        <a href="logout.php" class="nav-item" style="color: #ef4444; margin-top: 10px;">
            <i class="fas fa-sign-out-alt"></i> Logout Session
        </a>
    </div>
</aside>

<!-- Overlay for mobile sidebar -->
<div class="sidebar-overlay" id="sidebar-overlay"></div>

<div class="main-wrapper">
    <header class="top-bar">
        <div style="display: flex; align-items: center; gap: 15px;">
            <button id="sidebar-toggle" class="sidebar-toggle-btn" style="display: none;">
                <i class="fas fa-bars"></i>
            </button>
            <div>
                <h1 style="font-size: 1.5rem; font-weight: 800; color: #ffffff; margin: 0;">
                    <?php echo $pageTitle ?? 'Dashboard'; ?>
                </h1>
                <p style="color: var(--admin-text-muted); font-size: 0.875rem; margin: 0;">Welcome back,
                    <?php echo $_SESSION['admin_username'] ?? 'Admin'; ?>
                </p>
            </div>
        </div>

        <div class="user-profile">
            <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['admin_username'] ?? 'A', 0, 1)); ?></div>
            <span class="user-name-desktop"
                style="font-weight: 600; font-size: 0.9rem; color: #ffffff;"><?php echo $_SESSION['admin_username'] ?? 'Admin User'; ?></span>
            <i class="fas fa-chevron-down" style="font-size: 0.7rem; color: var(--admin-text-muted);"></i>
        </div>
    </header>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggle = document.getElementById('sidebar-toggle');
            const sidebar = document.querySelector('.sidebar');
            const overlay = document.getElementById('sidebar-overlay');

            if (toggle && sidebar) {
                toggle.addEventListener('click', function () {
                    sidebar.classList.toggle('active');
                    overlay.classList.toggle('active');
                    document.body.style.overflow = sidebar.classList.contains('active') ? 'hidden' : '';
                });

                overlay.addEventListener('click', function () {
                    sidebar.classList.remove('active');
                    overlay.classList.remove('active');
                    document.body.style.overflow = '';
                });
            }
        });
    </script>
    <?php display_flash_message(); ?>