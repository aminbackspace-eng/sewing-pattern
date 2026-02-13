<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

// Get POST data
$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['ids']) || !is_array($input['ids']) || empty($input['ids'])) {
    echo json_encode([]);
    exit;
}

$ids = array_map('intval', $input['ids']);
$placeholders = implode(',', array_fill(0, count($ids), '?'));

try {
    $stmt = $pdo->prepare("SELECT id, name, price, sale_price, on_sale, image, level, slug FROM products WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Adjust price if on sale
    foreach ($products as &$p) {
        $p['original_price'] = $p['price'];
        if ($p['on_sale'] && $p['sale_price'] > 0) {
            $p['price'] = $p['sale_price'];
        }
    }

    echo json_encode($products);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error']);
}
?>