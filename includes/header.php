<?php
require_once dirname(__DIR__) . '/config/db.php';
require_once dirname(__DIR__) . '/includes/functions.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Digital Sewing Patterns You Can Download & Sew Today. Professional-grade PDF patterns with instant delivery.">
    <title>
        <?php echo isset($pageTitle) ? $pageTitle . " | sewingpattern.studio" : "sewingpattern.studio | Digital Sewing Patterns"; ?>
    </title>
    <link rel="stylesheet" href="<?php echo $base_url; ?>css/style.css?v=2.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Material Symbols for footer icons -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" />
</head>

<body style="padding-top: 80px;">
    <!-- Navbar -->
    <nav class="navbar" style="position: fixed; top: 0; left: 0; width: 100%; transition: var(--transition);">
        <div class="container nav-container">
            <!-- Left: Logo -->
            <a href="<?php echo $base_url; ?>index.php" class="logo-group">
                <div class="logo-box"><i class="fas fa-layer-group"></i></div>
                <span>Sewing<span style="color: var(--primary-dark);">Studio</span></span>
            </a>

            <!-- Center: Navigation Links -->
            <ul class="nav-links">
                <li><a href="<?php echo $base_url; ?>shop-all.php">Patterns</a></li>
                <li><a href="<?php echo $base_url; ?>bundles.php">Bundle</a></li>
                <li><a href="<?php echo $base_url; ?>sewing-guide.php">Sewing Guide</a></li>
                <li><a href="<?php echo $base_url; ?>about.php">About Us</a></li>
            </ul>

            <!-- Right: Search & Actions -->
            <div class="nav-right">
                <div class="search-input-group">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" id="main-search" placeholder="Search patterns..." autocomplete="off">
                    <div id="search-results" class="search-results-dropdown"></div>
                </div>

                <?php if (is_logged_in()): ?>
                    <a href="<?php echo $base_url; ?>pages/profile.php" class="icon-circle" title="My Account">
                        <i class="fas fa-user icon-user"></i>
                    </a>
                    <a href="<?php echo $base_url; ?>actions/logout.php" class="icon-circle text-red-500 hover:text-red-600"
                        title="Sign Out">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                <?php else: ?>
                    <a href="<?php echo $base_url; ?>pages/login.php" class="icon-circle" title="Sign In">
                        <i class="far fa-user icon-user"></i>
                    </a>
                <?php endif; ?>

                <a href="<?php echo $base_url; ?>pages/cart.php" class="icon-circle">
                    <i class="fas fa-shopping-bag icon-user"></i>
                    <span class="badge" id="nav-cart-count">0</span>
                </a>
            </div>

            <!-- Mobile Toggle -->
            <button class="mobile-toggle" id="mobile-nav-toggle"
                style="display: none; background: none; border: none; font-size: 1.5rem; color: #111827; cursor: pointer; margin-left: 15px;">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </nav>