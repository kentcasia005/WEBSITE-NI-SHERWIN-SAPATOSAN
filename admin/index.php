<?php
session_start();

// 1. Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php"); 
    exit();
}

// 2. Database Connection
$conn = mysqli_connect("localhost", "root", "", "ourwebsite");

// 3. Functions (Preserving your original functions)
function getCount($conn, $query) {
    $result = @mysqli_query($conn, $query);
    if ($result) {
        $row = mysqli_fetch_array($result);
        return $row[0] ?? 0;
    }
    return 0;
}

// --- DATA FETCHING ---
$total_sales = getCount($conn, "SELECT SUM(total_price) FROM orders");
$total_orders = getCount($conn, "SELECT COUNT(*) FROM orders");
$total_products = getCount($conn, "SELECT COUNT(*) FROM products");
$total_customers = getCount($conn, "SELECT COUNT(*) FROM users WHERE role = 'user'");

// --- WEEKLY SALES DATA FOR GRAPH ---
$days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
$sales_data = [0, 0, 0, 0, 0, 0, 0];
$units_data = [0, 0, 0, 0, 0, 0, 0];

$weekly_query = "SELECT DAYNAME(created_at) as day, SUM(total_price) as total 
                 FROM orders 
                 WHERE YEARWEEK(created_at, 1) = YEARWEEK(CURDATE(), 1) 
                 GROUP BY DAYNAME(created_at)";

$weekly_res = mysqli_query($conn, $weekly_query);
if ($weekly_res) {
    while ($row = mysqli_fetch_assoc($weekly_res)) {
        $index = array_search($row['day'], $days);
        if ($index !== false) {
            $sales_data[$index] = (float)$row['total'];
        }
    }
}
// Units sold per day (count of order_items grouped by order created_at day)
$weekly_units_query = "SELECT DAYNAME(o.created_at) AS day, COUNT(oi.id) AS units
                       FROM orders o
                       JOIN order_items oi ON oi.order_id = o.id
                       WHERE YEARWEEK(o.created_at, 1) = YEARWEEK(CURDATE(), 1)
                       GROUP BY DAYNAME(o.created_at)";
$units_res = mysqli_query($conn, $weekly_units_query);
if ($units_res) {
    while ($row = mysqli_fetch_assoc($units_res)) {
        $index = array_search($row['day'], $days);
        if ($index !== false) {
            $units_data[$index] = (int)$row['units'];
        }
    }
}
$json_sales_data = json_encode($sales_data, JSON_NUMERIC_CHECK);
$json_units_data = json_encode($units_data, JSON_NUMERIC_CHECK);

// Today's stats
$today_revenue = getCount($conn, "SELECT COALESCE(SUM(total_price),0) FROM orders WHERE DATE(created_at) = CURDATE()");
$today_units = getCount($conn, "SELECT COALESCE(COUNT(oi.id),0)
                                FROM orders o 
                                JOIN order_items oi ON oi.order_id = o.id 
                                WHERE DATE(o.created_at) = CURDATE()");

// --- LOW STOCK ALERTS ---
$low_stock_items = [];
$stock_res = @mysqli_query($conn, "SELECT product_name, category, stock FROM products WHERE stock < 5 ORDER BY stock ASC, product_name ASC LIMIT 8");
if ($stock_res) {
    while($row = mysqli_fetch_assoc($stock_res)) {
        $low_stock_items[] = ['name' => $row['product_name'], 'category' => $row['category'] ?? '-', 'stock' => $row['stock']];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SoleSphere Admin | Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        :root { --main-orange: #ee4d2d; --bg: #0b0b0b; --card: #1a1a1a; --text: #fff; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text); margin: 0; display: flex; }
        
        .sidebar { width: 260px; height: 100vh; background: #000; position: fixed; border-right: 1px solid #222; }
        .sidebar h2 { color: var(--main-orange); text-align: center; padding: 20px 0; border-bottom: 1px solid #222; }
        .sidebar .nav-label { color: #444; font-size: 11px; padding: 20px 25px 5px; text-transform: uppercase; letter-spacing: 1px; }
        .sidebar a { display: block; padding: 12px 25px; color: #888; text-decoration: none; transition: 0.3s; font-size: 14px; cursor: pointer; }
        .sidebar a:hover, .sidebar a.active { background: #111; color: #fff; border-left: 4px solid var(--main-orange); }
        .sidebar i { width: 25px; }

        .main { margin-left: 260px; padding: 30px; width: calc(100% - 260px); }
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: var(--card); padding: 20px; border-radius: 12px; border: 1px solid #222; }
        .stat-card i { color: var(--main-orange); font-size: 20px; margin-bottom: 10px; }
        .stat-card h3 { margin: 5px 0; font-size: 24px; }
        .stat-card p { color: #888; font-size: 13px; margin: 0; }

        .mid-section { display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-bottom: 30px; }
        .chart-box, .stock-box { background: var(--card); padding: 20px; border-radius: 12px; border: 1px solid #222; }

        .order-section { background: var(--card); padding: 20px; border-radius: 12px; border: 1px solid #222; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { text-align: left; color: #888; padding: 12px; border-bottom: 1px solid #333; font-size: 13px; }
        td { padding: 12px; border-bottom: 1px solid #222; font-size: 14px; }
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: bold; }
        .badge-success { background: #00c85122; color: #00c851; }
        .badge-low { background: #ff444422; color: #ff4444; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>SOLE<span>SPHERE</span></h2>
    
    <div class="nav-section">
        <div class="nav-label">Main</div>
        <a href="index.php" class="active">
            <i class="fa-solid fa-chart-line"></i> Sales Analytics
        </a>
    </div>

    <div class="nav-section">
        <div class="nav-label">Operations</div>
        <a href="orders.php"><i class="fa-solid fa-file-invoice"></i> Order Management</a>
        <a href="user_management.php"><i class="fa-solid fa-users-gear"></i> User Management</a>
    </div>

    <div class="nav-section">
        <div class="nav-label">Moderation</div>
        <a href="reviews.php"><i class="fa-solid fa-comment-dots"></i> Review Moderation</a>
      
    </div>

   <div class="nav-section">
    <div class="nav-label">System</div>
    <a href="../logout.php" style="color: #ff4444;">
        <i class="fa-solid fa-right-from-bracket"></i> Logout
    </a>
</div>
</div>

<div class="main">
    <h1 style="margin-bottom: 25px;">Admin Control Panel</h1>

    <div class="stats-grid">
        <div class="stat-card">
            <i class="fa-solid fa-money-bill-trend-up"></i>
            <h3>₱<?= number_format($total_sales, 2) ?></h3>
            <p>Total Revenue</p>
        </div>
        <div class="stat-card">
            <i class="fa-solid fa-truck-fast"></i>
            <h3><?= $total_orders ?></h3>
            <p>Total Orders</p>
        </div>
        <div class="stat-card">
            <i class="fa-solid fa-shoe-prints"></i>
            <h3><?= $total_products ?></h3>
            <p>Live Products</p>
        </div>
        <div class="stat-card">
            <i class="fa-solid fa-user-check"></i>
            <h3><?= $total_customers ?></h3>
            <p>Active Customers</p>
        </div>
    </div>

    <div class="mid-section">
        <div class="chart-box">
            <h4 style="margin-top:0">Weekly Sales Performance</h4>
            <div style="font-size:12px; color:#888; margin:5px 0 10px;">
                Today: <strong>₱<?= number_format($today_revenue, 2) ?></strong> • Units: <strong><?= (int)$today_units ?></strong>
            </div>
            <canvas id="salesChart" height="150"></canvas>
        </div>

        <div class="stock-box">
            <h4 style="margin-top:0">Low Stock Alerts</h4>
            <?php if(empty($low_stock_items)): ?>
                <p style="color:#666; font-size:13px;">All products are well stocked.</p>
            <?php else: ?>
                <?php foreach($low_stock_items as $item): ?>
                    <div style="margin-bottom: 15px; font-size: 13px; display:flex; justify-content:space-between; gap:10px;">
                        <div>
                            <strong><?= htmlspecialchars($item['name']) ?></strong>
                            <span style="color:#888; font-size:12px;"> • <?= htmlspecialchars($item['category']) ?></span>
                        </div>
                        <span class="badge badge-low"><?= (int)$item['stock'] ?> left</span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="order-section">
        <h4 style="margin-top:0">Latest Order Activities</h4>
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Amount</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $recent_query = "SELECT orders.id, users.fullname, orders.total_price 
                                 FROM orders 
                                 JOIN users ON orders.user_id = users.id 
                                 ORDER BY orders.id DESC LIMIT 5";
                $recent_res = mysqli_query($conn, $recent_query);
                if($recent_res && mysqli_num_rows($recent_res) > 0):
                    while($row = mysqli_fetch_assoc($recent_res)): ?>
                        <tr>
                            <td>#ORD-<?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['fullname']) ?></td>
                            <td>₱<?= number_format($row['total_price'], 2) ?></td>
                            <td><span class="badge badge-success">Completed</span></td>
                        </tr>
                    <?php endwhile;
                else: ?>
                    <tr><td colspan="4" style="text-align:center; color:#666;">No recent activities found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    // Sales Chart Logic
    const ctx = document.getElementById('salesChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            datasets: [
                {
                    type: 'line',
                    label: 'Sales (₱)',
                    data: <?= $json_sales_data ?>, 
                    borderColor: '#ee4d2d',
                    backgroundColor: 'rgba(238, 77, 45, 0.1)',
                    yAxisID: 'y1',
                    fill: true,
                    tension: 0.4
                },
                {
                    type: 'bar',
                    label: 'Units Sold',
                    data: <?= $json_units_data ?>,
                    backgroundColor: 'rgba(0, 200, 81, 0.3)',
                    borderColor: '#00c851',
                    yAxisID: 'y2'
                }
            ]
        },
        options: {
            plugins: { legend: { display: true } },
            scales: {
                y1: { 
                    beginAtZero: true, 
                    grid: { color: '#222' }, 
                    ticks: { color: '#888', callback: (v)=> '₱'+v.toLocaleString() } 
                },
                y2: { 
                    beginAtZero: true, 
                    position: 'right', 
                    grid: { display: false }, 
                    ticks: { color: '#888', precision: 0 } 
                },
                x: { grid: { display: false }, ticks: { color: '#888' } }
            }
        }
    });

    // Logout Confirmation logic
    function logoutConfirm() {
        Swal.fire({
            title: 'Are you sure?',
            text: "Do you really want to logout from the admin panel?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ee4d2d',
            cancelButtonColor: '#333',
            confirmButtonText: 'Yes, Logout!',
            cancelButtonText: 'Cancel',
            background: '#1a1a1a',
            color: '#fff'
        }).then((result) => {
            if (result.isConfirmed) {
                // Redirects to logout.php in the root folder
                window.location.href = '../logout.php';
            }
        })
    }
</script>

</body>
</html>
