<?php
header('Content-Type: application/json');
require_once '../config/db.php';

try {
    $limit = isset($_GET['limit']) ? (int) $_GET['limit'] : 0;

    $sql = "SELECT p.*, c.name as category FROM products p JOIN categories c ON p.category_id = c.id";
    // Optional: filter by featured or sale if needed
    // $sql .= " WHERE p.is_featured = 1";

    $sql .= " ORDER BY p.created_at DESC";

    if ($limit > 0) {
        $sql .= " LIMIT " . $limit;
    }

    $stmt = $pdo->query($sql);
    $patterns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($patterns);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>