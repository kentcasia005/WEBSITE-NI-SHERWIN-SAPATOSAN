<?php
session_start();

// 1. DATABASE CONNECTION
$conn = mysqli_connect("localhost", "root", "", "ourwebsite");

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// 2. UPDATE ACTION LOGIC
if (isset($_POST['update_status'])) {
    $order_id = (int)$_POST['order_id'];
    $new_status = mysqli_real_escape_string($conn, $_POST['status']);
    
    // Siguroha nga ang imong orders table naay column nga 'status'
    $sql_update = "UPDATE orders SET status = '$new_status' WHERE id = $order_id";
    if (mysqli_query($conn, $sql_update)) {
        header("Location: orders.php?msg=updated");
        exit();
    }
}

// 3. FETCH ORDERS WITH NAMES (Kani ang base sa imong database JOIN)
$query = "SELECT orders.*, users.fullname 
          FROM orders 
          LEFT JOIN users ON orders.user_id = users.id 
          ORDER BY orders.id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SoleSphere Admin | Order Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <style>
        :root { --orange: #ee4d2d; --bg: #0b0b0b; --card: #1a1a1a; --sidebar-bg: #000; --text: #fff; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text); margin: 0; display: flex; }

        /* --- SIDEBAR STYLE --- */
        .sidebar { width: 260px; height: 100vh; background: var(--sidebar-bg); position: fixed; border-right: 1px solid #222; overflow-y: auto; }
        .sidebar h2 { color: var(--orange); text-align: left; padding: 25px; margin: 0; font-size: 22px; letter-spacing: 1px; text-transform: uppercase; font-weight: 900; }
        .sidebar h2 span { color: #fff; font-weight: 300; }
        
        .nav-section { padding: 10px 0; }
        .nav-label { color: #444; font-size: 10px; padding: 15px 25px 5px; text-transform: uppercase; font-weight: 800; letter-spacing: 1px; }
        .sidebar a { display: block; padding: 12px 25px; color: #888; text-decoration: none; font-size: 14px; transition: 0.3s; display: flex; align-items: center; }
        .sidebar a i { margin-right: 12px; width: 20px; font-size: 16px; }
        .sidebar a:hover { color: #fff; background: #111; }
        .sidebar a.active { background: #111; color: #fff; border-left: 4px solid var(--orange); }

        /* --- MAIN CONTENT --- */
        .main { margin-left: 260px; padding: 40px; width: calc(100% - 260px); }
        h1 { font-size: 28px; margin-bottom: 5px; font-weight: 800; }
        .subtitle { color: #666; margin-bottom: 30px; font-size: 14px; }

        .table-container { background: var(--card); border-radius: 8px; border: 1px solid #222; overflow: hidden; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; color: #555; padding: 15px; border-bottom: 1px solid #222; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; }
        td { padding: 18px 15px; border-bottom: 1px solid #222; font-size: 14px; vertical-align: middle; }

        /* STATUS BADGES */
        .status-badge { padding: 5px 12px; border-radius: 4px; font-size: 10px; font-weight: bold; text-transform: uppercase; display: inline-block; }
        .status-pending { background: rgba(255, 169, 0, 0.1); color: #ffa900; border: 1px solid rgba(255, 169, 0, 0.3); }
        .status-shipped { background: rgba(0, 123, 255, 0.1); color: #007bff; border: 1px solid rgba(0, 123, 255, 0.3); }
        .status-delivered { background: rgba(0, 200, 81, 0.1); color: #00c851; border: 1px solid rgba(0, 200, 81, 0.3); }
        .status-cancelled { background: rgba(255, 68, 68, 0.1); color: #ff4444; border: 1px solid rgba(255, 68, 68, 0.3); }

        select { background: #000; color: #fff; border: 1px solid #333; padding: 8px; border-radius: 4px; outline: none; font-size: 13px; cursor: pointer; }
        .btn-update { background: var(--orange); border: none; color: #fff; padding: 8px 15px; border-radius: 4px; cursor: pointer; font-weight: bold; font-size: 13px; transition: 0.2s; }
        .btn-update:hover { background: #ff5722; transform: translateY(-1px); }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>SOLE<span>SPHERE</span></h2>
    
    <div class="nav-section">
        <div class="nav-label">Main</div>
        <a href="index.php" class="<?= ($current_page == 'index.php') ? 'active' : '' ?>">
            <i class="fa-solid fa-chart-line"></i> Sales Analytics
        </a>
    </div>

    <div class="nav-section">
        <div class="nav-label">Operations</div>
        <a href="orders.php" class="<?= ($current_page == 'orders.php') ? 'active' : '' ?>">
            <i class="fa-solid fa-file-invoice"></i> Order Management
        </a>
        <a href="user_management.php" class="<?= ($current_page == 'user_management.php') ? 'active' : '' ?>">
            <i class="fa-solid fa-users-gear"></i> User Management
        </a>
    </div>
    <div class="nav-section">
        <div class="nav-label">Moderation</div>
        <a href="reviews.php"><i class="fa-solid fa-comment-dots"></i> Review Moderation</a>
    </div>


    
</div>

<div class="main">
    <h1>Order Management</h1>
    <p class="subtitle">Monitor customer purchases and update delivery status.</p>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer Name</th>
                    <th>Total Amount</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)): 
                    // 1. Fix Status Warning
                    $db_status = $row['status'] ?? 'Pending'; 

                    // 2. Customer display: prefer users.fullname, else orders first/last name, else fallback
                    if (!empty($row['fullname'])) {
                        $customer_display = $row['fullname'];
                    } elseif (!empty($row['first_name']) || !empty($row['last_name'])) {
                        $customer_display = trim(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? ''));
                    } else {
                        $customer_display = (!empty($row['user_id']) ? "User #".$row['user_id'] : "Guest User");
                    }
                ?>
                <tr>
                    <td>#ORD-<?= $row['id'] ?></td>
                    <td><strong><?= htmlspecialchars($customer_display) ?></strong></td>
                    <td>₱<?= number_format($row['total_price'] ?? 0, 2) ?></td>
                    <td>
                        <span class="status-badge status-<?= strtolower($db_status) ?>">
                            <?= $db_status ?>
                        </span>
                    </td>
                    <td>
                        <form method="POST" style="display: flex; gap: 8px;">
                            <input type="hidden" name="order_id" value="<?= $row['id'] ?>">
                            <select name="status">
                                <option value="Pending" <?= $db_status == 'Pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="Shipped" <?= $db_status == 'Shipped' ? 'selected' : '' ?>>Shipped</option>
                                <option value="Delivered" <?= $db_status == 'Delivered' ? 'selected' : '' ?>>Delivered</option>
                                <option value="Cancelled" <?= $db_status == 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
                            </select>
                            <button type="submit" name="update_status" class="btn-update">Update</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
