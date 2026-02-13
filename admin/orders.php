<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!is_admin_logged_in()) {
    redirect('login.php');
}

$pageTitle = "Orders Fulfillment";

// Handle Status Updates
if (isset($_POST['update_status'])) {
    $order_id = (int) $_POST['order_id'];
    $status = $_POST['status'];
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$status, $order_id]);
    set_flash_message('success', "Order #$order_id status updated to $status.");
}

$orders = $pdo->query("SELECT o.*, u.first_name, u.last_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders | Studio Admin</title>
    <link rel="stylesheet" href="admin-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>

    <?php include 'sidebar.php'; ?>

    <div class="card-table">
        <div class="card-header">
            <h2 style="font-size: 1.1rem; font-weight: 700;">Global Sales & Transactions</h2>
            <div style="display: flex; gap: 10px;">
                <button class="btn-admin"
                    style="background: rgba(255,255,255,0.03); color: #ffffff; border: 1px solid var(--admin-border);">
                    <i class="fas fa-file-export"></i> Master Export
                </button>
            </div>
        </div>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Ref Number</th>
                    <th>Customer Name</th>
                    <th>Ordered Date</th>
                    <th>Revenue</th>
                    <th>Fulfillment</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $o): ?>
                    <tr>
                        <td><strong style="font-family: monospace; color: #3b82f6;">#
                                <?php echo $o->order_number; ?>
                            </strong></td>
                        <td>
                            <div style="font-weight: 700; color: #ffffff;">
                                <?php echo $o->first_name . ' ' . $o->last_name; ?>
                            </div>
                        </td>
                        <td style="color: var(--admin-text-muted); font-size: 0.85rem;">
                            <?php echo date('M d, Y • H:i', strtotime($o->created_at)); ?>
                        </td>
                        <td><strong style="font-size: 1.05rem; color: var(--admin-success);">$
                                <?php echo number_format($o->total_amount, 2); ?>
                            </strong></td>
                        <td>
                            <form method="POST" style="display: inline-block;">
                                <input type="hidden" name="order_id" value="<?php echo $o->id; ?>">
                                <select name="status" onchange="this.form.submit()"
                                    class="badge badge-<?php echo $o->status; ?>"
                                    style="border: none; cursor: pointer; padding: 6px 12px; font-weight: 800; font-family: inherit; font-size: 0.7rem; text-transform: uppercase;">
                                    <option value="pending" <?php echo $o->status == 'pending' ? 'selected' : ''; ?>>Pending
                                    </option>
                                    <option value="processing" <?php echo $o->status == 'processing' ? 'selected' : ''; ?>>
                                        Processing</option>
                                    <option value="completed" <?php echo $o->status == 'completed' ? 'selected' : ''; ?>>
                                        Completed</option>
                                    <option value="cancelled" <?php echo $o->status == 'cancelled' ? 'selected' : ''; ?>>
                                        Cancelled</option>
                                </select>
                                <input type="hidden" name="update_status" value="1">
                            </form>
                        </td>
                        <td>
                            <a href="view_order.php?id=<?php echo $o->id; ?>" class="btn-admin"
                                style="background: rgba(255,255,255,0.03); color: white; padding: 8px 12px;">
                                <i class="fas fa-eye"></i> View Detail
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($orders)): ?>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 60px; color: var(--admin-text-muted);">No orders
                            found in the database.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    </div>
</body>

</html>