<?php
// Reusable functions for the application

/**
 * Redirect to a given URL
 */
function redirect($url)
{
    header("Location: $url");
    exit();
}

/**
 * Flash messages (set/get)
 */
function set_flash_message($type, $message)
{
    $_SESSION['flash'] = [
        'type' => $type, // success, danger, info, warning
        'message' => $message
    ];
}

function display_flash_message()
{
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo "<div class='alert alert-{$flash['type']}' style='padding: 15px; margin-bottom: 20px; border-radius: 4px; background: " . ($flash['type'] == 'success' ? '#d4edda' : '#f8d7da') . "; color: " . ($flash['type'] == 'success' ? '#155724' : '#721c24') . ";'>{$flash['message']}</div>";
    }
}

/**
 * Check if user is logged in
 */
function is_logged_in()
{
    return isset($_SESSION['user_id']);
}

/**
 * Check if admin is logged in
 */
function is_admin_logged_in()
{
    return isset($_SESSION['admin_id']);
}

/**
 * Clean input data
 */
function clean_input($data)
{
    return htmlspecialchars(stripslashes(trim($data)));
}

/**
 * Get patterns from database (can be filtered)
 */
function get_patterns($pdo, $category_id = null, $featured = false, $limit = null)
{
    $sql = "SELECT p.*, c.name as cat_name FROM products p JOIN categories c ON p.category_id = c.id";
    $params = [];
    $where = [];

    if ($category_id) {
        $where[] = "p.category_id = ?";
        $params[] = $category_id;
    }

    if ($featured) {
        $where[] = "p.is_featured = 1";
    }

    if (!empty($where)) {
        $sql .= " WHERE " . implode(" AND ", $where);
    }

    $sql .= " ORDER BY p.created_at DESC";

    if ($limit) {
        $sql .= " LIMIT " . (int) $limit;
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}
