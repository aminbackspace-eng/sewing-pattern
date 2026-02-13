<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!is_admin_logged_in()) {
    redirect('login.php');
}

if (!isset($_GET['id'])) {
    redirect('orders.php');
}

$id = (int) $_GET['id'];
// Fetch Order with User details
$stmt = $pdo->prepare("SELECT o.*, u.first_name, u.last_name, u.email, u.phone, u.address, u.city, u.state, u.zip_code 
                       FROM orders o 
                       JOIN users u ON o.user_id = u.id 
                       WHERE o.id = ?");
$stmt->execute([$id]);
$order = $stmt->fetch();

if (!$order) {
    redirect('orders.php');
}

// Fetch Order Items
$itemStmt = $pdo->prepare("SELECT oi.*, p.name, p.image FROM order_items oi 
                           JOIN products p ON oi.product_id = p.id 
                           WHERE oi.order_id = ?");
$itemStmt->execute([$id]);
$items = $itemStmt->fetchAll();

$pageTitle = "Order Details: #" . $order->order_number;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details | Studio Admin</title>
    <link rel="stylesheet" href="admin-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>

    <?php include 'sidebar.php'; ?>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
        <div class="card-table">
            <div class="card-header">
                <h2 style="font-size: 1.1rem; font-weight: 700;">Order Items</h2>
            </div>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <img src="<?php echo str_starts_with($item->image, 'http') ? $item->image : '../' . $item->image; ?>"
                                        style="width: 40px; height: 50px; object-fit: contain; border-radius: 4px; background: rgba(255, 255, 255, 0.02); border: 1px solid var(--admin-border);">
                                    <strong>
                                        <?php echo $item->name; ?>
                                    </strong>
                                </div>
                            </td>
                            <td>$
                                <?php echo number_format($item->price, 2); ?>
                            </td>
                            <td>
                                <?php echo $item->quantity; ?>
                            </td>
                            <td><strong>$
                                    <?php echo number_format($item->price * $item->quantity, 2); ?>
                                </strong></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" style="text-align: right; padding: 20px;"><strong>Order Total:</strong></td>
                        <td style="padding: 20px; font-size: 1.2rem; color: var(--admin-primary);"><strong>$
                                <?php echo number_format($order->total_amount, 2); ?>
                            </strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div>
            <!-- Customer Info -->
            <div
                style="background: var(--admin-sidebar); padding: 25px; border-radius: var(--radius-lg); border: 1px solid var(--admin-border); margin-bottom: 30px;">
                <h3
                    style="font-size: 1rem; font-weight: 800; margin-bottom: 20px; text-transform: uppercase; color: #ffffff;">
                    Customer Information</h3>
                <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 20px;">
                    <div
                        style="width: 45px; height: 45px; background: var(--admin-primary); color: #ffffff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800;">
                        <?php echo strtoupper(substr($order->first_name, 0, 1) . substr($order->last_name, 0, 1)); ?>
                    </div>
                    <div>
                        <div style="font-weight: 700; color: #ffffff;">
                            <?php echo $order->first_name . ' ' . $order->last_name; ?>
                        </div>
                        <div style="font-size: 0.85rem; color: var(--admin-text-muted);">
                            <?php echo $order->email; ?>
                        </div>
                    </div>
                </div>
                <div style="font-size: 0.9rem; line-height: 1.6; color: #cbd5e1;">
                    <p><strong style="color: #ffffff;">Phone:</strong>
                        <?php echo $order->phone ?: 'N/A'; ?>
                    </p>
                    <p style="margin-top: 10px;"><strong style="color: #ffffff;">Shipping Address:</strong><br>
                        <?php echo $order->address; ?><br>
                        <?php echo $order->city; ?>,
                        <?php echo $order->state; ?>
                        <?php echo $order->zip_code; ?>
                    </p>
                </div>
            </div>

            <!-- Order Status Update -->
            <div
                style="background: var(--admin-card-bg); padding: 25px; border-radius: var(--radius-lg); border: 1px solid var(--admin-border);">
                <h3
                    style="font-size: 1rem; font-weight: 800; margin-bottom: 20px; text-transform: uppercase; color: var(--admin-text-muted);">
                    Manage Fulfillment</h3>
                <form method="POST" action="orders.php">
                    <input type="hidden" name="order_id" value="<?php echo $order->id; ?>">
                    <input type="hidden" name="update_status" value="1">
                    <div class="form-group">
                        <label>Current Status</label>
                        <select name="status" class="form-control">
                            <option value="pending" <?php echo $order->status == 'pending' ? 'selected' : ''; ?>>Pending
                            </option>
                            <option value="processing" <?php echo $order->status == 'processing' ? 'selected' : ''; ?>>
                                Processing</option>
                            <option value="completed" <?php echo $order->status == 'completed' ? 'selected' : ''; ?>>
                                Completed</option>
                            <option value="cancelled" <?php echo $order->status == 'cancelled' ? 'selected' : ''; ?>>
                                Cancelled</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-admin"
                        style="width: 100%; justify-content: center; padding: 12px;">Update Status</button>
                </form>
            </div>
        </div>
    </div>

    </div>
</body>

</html>