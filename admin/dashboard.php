<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!is_admin_logged_in()) {
    redirect('login.php');
}

$pageTitle = "Enterprise Dashboard";

// --- Advanced Stats ---
$productCount = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$userCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$orderCount = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalRevenue = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE status = 'completed'")->fetchColumn() ?: 0;
$pendingOrders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();

// Sales this month
$monthlyRevenue = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE status = 'completed' AND MONTH(created_at) = MONTH(CURRENT_DATE())")->fetchColumn() ?: 0;
// Average Order Value
$avgOrderValue = $orderCount > 0 ? ($totalRevenue / $orderCount) : 0;

// --- Chart Data (Last 7 Days) ---
$chartLabels = [];
$chartData = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $chartLabels[] = date('D', strtotime($date));
    $dailySales = $pdo->prepare("SELECT SUM(total_amount) FROM orders WHERE status = 'completed' AND DATE(created_at) = ?");
    $dailySales->execute([$date]);
    $chartData[] = $dailySales->fetchColumn() ?: 0;
}

// --- Top Selling Patterns ---
$topPatterns = $pdo->query("SELECT p.name, p.image, COUNT(oi.id) as sales_count, SUM(oi.price * oi.quantity) as revenue
                            FROM products p
                            JOIN order_items oi ON p.id = oi.product_id
                            GROUP BY p.id
                            ORDER BY sales_count DESC
                            LIMIT 5")->fetchAll();

// --- Recent Customers ---
$recentCustomers = $pdo->query("SELECT first_name, last_name, email, created_at FROM users ORDER BY created_at DESC LIMIT 5")->fetchAll();

// --- Recent Orders ---
$recentOrders = $pdo->query("SELECT o.*, u.first_name, u.last_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 6")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enterprise Admin Dashboard</title>
    <link rel="stylesheet" href="admin-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .dashboard-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 25px;
            margin-bottom: 25px;
        }

        .mini-card {
            background: var(--admin-card-bg);
            padding: 20px;
            border-radius: var(--radius-lg);
            border: 1px solid var(--admin-border);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .mini-icon {
            width: 45px;
            height: 45px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }
    </style>
</head>

<body>

    <?php include 'sidebar.php'; ?>

    <!-- Top Row Stats -->
    <div class="stats-grid">
        <div class="stat-card primary">
            <div class="stat-icon"><i class="fas fa-chart-line"></i></div>
            <h3>Revenue (MTD)</h3>
            <p>$<?php echo number_format($monthlyRevenue, 2); ?></p>
            <span style="font-size: 0.75rem; color: var(--admin-success);"><i class="fas fa-caret-up"></i> 12% from last
                month</span>
        </div>
        <div class="stat-card success">
            <div class="stat-icon"><i class="fas fa-hand-holding-usd"></i></div>
            <h3>Avg. Order Value</h3>
            <p>$<?php echo number_format($avgOrderValue, 2); ?></p>
            <span style="font-size: 0.75rem; color: #cbd5e1;">Global Lifetime Average</span>
        </div>
        <div class="stat-card warning">
            <div class="stat-icon"><i class="fas fa-shuttle-van"></i></div>
            <h3>Active Shipments</h3>
            <p><?php echo $pendingOrders; ?></p>
            <span style="font-size: 0.75rem; color: var(--admin-warning);">Needs fulfillment attention</span>
        </div>
        <div class="stat-card danger">
            <div class="stat-icon"><i class="fas fa-users"></i></div>
            <h3>User Base</h3>
            <p><?php echo $userCount; ?></p>
            <span style="font-size: 0.75rem; color: var(--admin-success);"><i class="fas fa-user-plus"></i>
                +<?php echo count($recentCustomers); ?> new today</span>
        </div>
    </div>

    <!-- Main Analytics Row -->
    <div class="dashboard-grid">
        <!-- Sales Chart -->
        <div
            style="background: var(--admin-card-bg); padding: 25px; border-radius: var(--radius-lg); border: 1px solid var(--admin-border);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <h2 style="font-size: 1.1rem; font-weight: 700;">Sales Performance (7D)</h2>
                <span
                    style="font-size: 0.8rem; background: rgba(59, 130, 246, 0.1); color: #3b82f6; padding: 5px 12px; border-radius: 50px;">Real-time</span>
            </div>
            <canvas id="salesChart" height="120"></canvas>
        </div>

        <!-- Top Selling -->
        <div
            style="background: var(--admin-card-bg); padding: 25px; border-radius: var(--radius-lg); border: 1px solid var(--admin-border);">
            <h2 style="font-size: 1.1rem; font-weight: 700; margin-bottom: 20px;">Top Patterns</h2>
            <div style="display: flex; flex-direction: column; gap: 15px;">
                <?php foreach ($topPatterns as $p): ?>
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <img src="<?php echo str_starts_with($p->image, 'http') ? $p->image : '../' . $p->image; ?>"
                            style="width: 40px; height: 50px; object-fit: contain; border-radius: 6px; background: rgba(255,255,255,0.02);">
                        <div style="flex: 1;">
                            <div style="font-size: 0.9rem; font-weight: 700;"><?php echo $p->name; ?></div>
                            <div style="font-size: 0.75rem; color: var(--admin-text-muted);"><?php echo $p->sales_count; ?>
                                Sales</div>
                        </div>
                        <div style="font-weight: 800; color: var(--admin-success);">
                            $<?php echo number_format($p->revenue, 2); ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Bottom Row: Recent Orders & New Users -->
    <div class="dashboard-grid">
        <div class="card-table">
            <div class="card-header">
                <h2 style="font-size: 1.1rem; font-weight: 700;">Recent Business Activity</h2>
                <a href="orders.php" class="btn-admin" style="font-size: 0.75rem; padding: 8px 15px;">Audit All</a>
            </div>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Status</th>
                        <th>Amount</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentOrders as $order): ?>
                        <tr>
                            <td><strong>#<?php echo $order->order_number; ?></strong></td>
                            <td><span
                                    class="badge badge-<?php echo $order->status; ?>"><?php echo ucfirst($order->status); ?></span>
                            </td>
                            <td><strong>$<?php echo number_format($order->total_amount, 2); ?></strong></td>
                            <td style="color: var(--admin-text-muted); font-size: 0.8rem;">
                                <?php echo date('M d, H:i', strtotime($order->created_at)); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div
            style="background: var(--admin-card-bg); padding: 25px; border-radius: var(--radius-lg); border: 1px solid var(--admin-border);">
            <h2 style="font-size: 1.1rem; font-weight: 700; margin-bottom: 20px;">New Customers</h2>
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <?php foreach ($recentCustomers as $customer): ?>
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div
                            style="width: 35px; height: 35px; background: #3b82f6; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.8rem;">
                            <?php echo substr($customer->first_name, 0, 1); ?>
                            <?php echo substr($customer->last_name, 0, 1); ?>
                        </div>
                        <div style="flex: 1;">
                            <div style="font-size: 0.85rem; font-weight: 700;">
                                <?php echo $customer->first_name . ' ' . $customer->last_name; ?></div>
                            <div style="font-size: 0.75rem; color: var(--admin-text-muted);"><?php echo $customer->email; ?>
                            </div>
                        </div>
                        <div style="font-size: 0.7rem; color: var(--admin-text-muted);">
                            <?php echo date('M d', strtotime($customer->created_at)); ?></div>
                    </div>
                <?php endforeach; ?>
                <a href="users.php"
                    style="text-align: center; font-size: 0.85rem; color: #3b82f6; text-decoration: none; font-weight: 600; margin-top: 10px;">Connect
                    with CRM →</a>
            </div>
        </div>
    </div>

    </div> <!-- main-wrapper end -->

    <script>
        const ctx = document.getElementById('salesChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($chartLabels); ?>,
                datasets: [{
                    label: 'Sales ($)',
                    data: <?php echo json_encode($chartData); ?>,
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointBackgroundColor: '#3b82f6'
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(255, 255, 255, 0.05)' },
                        ticks: { color: '#94a3b8', font: { size: 10 } }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: '#94a3b8', font: { size: 10 } }
                    }
                }
            }
        });
    </script>

</body>

</html>