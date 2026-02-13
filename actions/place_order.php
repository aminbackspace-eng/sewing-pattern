<?php
header('Content-Type: application/json');

// Error logging setup
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);

require_once '../config/db.php';
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
        $first_name = clean_input($_POST['first_name'] ?? '');
        $last_name = clean_input($_POST['last_name'] ?? '');
        $email = clean_input($_POST['email'] ?? '');

        $full_name = trim($first_name . ' ' . $last_name);

        $cart_raw = $_POST['cart_data'] ?? '[]';
        $cart_data = json_decode($cart_raw, true);
        $total_amount = (float) ($_POST['total_amount'] ?? 0);

        if (empty($cart_data)) {
            echo json_encode(['status' => 'error', 'message' => 'Cart is empty. Please add patterns to your bag.']);
            exit;
        }

        $pdo->beginTransaction();

        $order_number = "ST-" . strtoupper(uniqid());

        // 1. Create Order
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, guest_name, guest_email, order_number, total_amount, status, payment_status) VALUES (?, ?, ?, ?, ?, 'pending', 'paid')");
        $stmt->execute([
            $user_id,
            $full_name ?: null,
            $email ?: null,
            $order_number,
            $total_amount
        ]);

        $order_id = $pdo->lastInsertId();

        // 2. Add Order Items
        $itemStmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, price, quantity) VALUES (?, ?, ?, ?)");

        foreach ($cart_data as $item) {
            // Validate product_id existence
            $p_id = isset($item['id']) ? $item['id'] : (isset($item['product_id']) ? $item['product_id'] : null);
            if (!$p_id)
                continue;

            $itemStmt->execute([
                $order_id,
                $p_id,
                $item['price'] ?? 0,
                $item['quantity'] ?? 1
            ]);
        }

        $pdo->commit();
        echo json_encode(['status' => 'success', 'order_number' => $order_number]);
        exit;

    } catch (PDOException $e) {
        if (isset($pdo) && $pdo->inTransaction()) {
            $pdo->rollBack();
        }
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
        exit;
    } catch (Throwable $e) {
        if (isset($pdo) && $pdo->inTransaction()) {
            $pdo->rollBack();
        }
        echo json_encode(['status' => 'error', 'message' => 'System error: ' . $e->getMessage()]);
        exit;
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit;
}
?>