<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!is_admin_logged_in()) {
    redirect('login.php');
}

$pageTitle = "Customer Database";

$users = $pdo->query("SELECT u.*, 
                    (SELECT COUNT(*) FROM orders WHERE user_id = u.id) as order_count,
                    (SELECT SUM(total_amount) FROM orders WHERE user_id = u.id AND status = 'completed') as ltv
                    FROM users u 
                    ORDER BY u.created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customers | Studio Admin</title>
    <link rel="stylesheet" href="admin-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>

    <?php include 'sidebar.php'; ?>

    <div class="card-table">
        <div class="card-header">
            <h2 style="font-size: 1.1rem; font-weight: 700;">Customer Directory (CRM)</h2>
            <span style="font-size: 0.85rem; color: var(--admin-text-muted);">Total Active Users:
                <?php echo count($users); ?>
            </span>
        </div>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Customer Identity</th>
                    <th>Email Contact</th>
                    <th>Address</th>
                    <th>Transaction Count</th>
                    <th>Lifetime Value</th>
                    <th>Member Since</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <div
                                    style="width: 40px; height: 40px; background: rgba(59, 130, 246, 0.1); color: #3b82f6; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; border: 1px solid rgba(59, 130, 246, 0.2);">
                                    <?php echo strtoupper(substr($u->first_name, 0, 1) . substr($u->last_name, 0, 1)); ?>
                                </div>
                                <div style="font-weight: 700; color: #ffffff;">
                                    <?php echo $u->first_name . ' ' . $u->last_name; ?>
                                </div>
                            </div>
                        </td>
                        <td><span style="color: #cbd5e1; font-size: 0.85rem;">
                                <?php echo $u->email; ?>
                            </span></td>
                        <td>
                            <div style="font-size: 0.8rem; color: var(--admin-text-muted); line-height: 1.4;">
                                <?php echo $u->city . ', ' . $u->state; ?><br>
                                <?php echo $u->phone ?: 'No phone listed'; ?>
                            </div>
                        </td>
                        <td><strong style="color: white;">
                                <?php echo $u->order_count; ?> Orders
                            </strong></td>
                        <td><strong style="color: var(--admin-success); font-size: 1.05rem;">$
                                <?php echo number_format($u->ltv ?: 0, 2); ?>
                            </strong></td>
                        <td style="color: var(--admin-text-muted); font-size: 0.85rem;">
                            <?php echo date('M d, Y', strtotime($u->created_at)); ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    </div>
</body>

</html>