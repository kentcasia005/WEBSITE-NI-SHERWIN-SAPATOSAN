<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: home.php");
    exit();
}

// Database configuration
$host = 'localhost';
$dbname = 'ourwebsite';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$user_id = $_SESSION['user_id'];

// Fetch user's orders
$orders = [];
try {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$user_id]);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $error = "Error fetching orders: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SoleSphere | Order History</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root {
            --primary-red: #ff003c;
            --dark-bg: #0a0a0a;
            --card-bg: #121212;
            --input-bg: #1a1a1a;
            --text-muted: #888;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body { 
            font-family: 'Poppins', Helvetica, Arial, sans-serif; 
            background-color: var(--dark-bg); 
            color: #fff;
            line-height: 1.6;
        }

        /* --- NAV --- */
        nav {
            padding: 20px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(0, 0, 0, 0.9);
            border-bottom: 1px solid rgba(255, 0, 60, 0.2);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .logo { font-weight: 900; font-size: 24px; text-transform: uppercase; letter-spacing: 2px; text-decoration: none; color: white; }
        .logo span { color: var(--primary-red); }

        /* --- CONTAINER --- */
        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 5%;
        }

        h1 { 
            font-size: 32px; 
            font-weight: 800; 
            text-transform: uppercase; 
            margin-bottom: 30px; 
            text-align: center;
        }
        h1 span { color: var(--primary-red); }

        /* --- ORDER CARDS --- */
        .order-card {
            background: var(--card-bg);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 25px;
            transition: 0.3s;
        }
        .order-card:hover {
            border-color: rgba(255, 0, 60, 0.3);
            transform: translateY(-2px);
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .order-id {
            font-size: 14px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .order-status {
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .status-pending {
            background: rgba(255, 193, 7, 0.2);
            color: #ffc107;
            border: 1px solid rgba(255, 193, 7, 0.3);
        }

        .status-completed {
            background: rgba(0, 255, 136, 0.2);
            color: #00ff88;
            border: 1px solid rgba(0, 255, 136, 0.3);
        }

        .order-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .detail-item {
            display: flex;
            flex-direction: column;
        }

        .detail-label {
            font-size: 12px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .detail-value {
            font-size: 16px;
            font-weight: 600;
            color: white;
        }

        .order-total {
            text-align: right;
            font-size: 24px;
            font-weight: 800;
            color: var(--primary-red);
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* --- EMPTY STATE --- */
        .empty-state {
            text-align: center;
            padding: 80px 20px;
        }

        .empty-state i {
            font-size: 80px;
            color: var(--text-muted);
            margin-bottom: 20px;
        }

        .empty-state h2 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 15px;
            color: white;
        }

        .empty-state p {
            color: var(--text-muted);
            margin-bottom: 30px;
        }

        .btn-shop {
            display: inline-block;
            padding: 15px 40px;
            background: var(--primary-red);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: 0.3s;
        }

        .btn-shop:hover {
            background: white;
            color: var(--primary-red);
            transform: translateY(-3px);
        }

        .nav-links {
            display: flex;
            gap: 20px;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s;
        }

        .nav-links a:hover {
            color: var(--primary-red);
        }
    </style>
</head>
<body>

    <nav>
        <a href="home.php" class="logo">SOLE<span>SPHERE</span></a>
        <div class="nav-links">
            <a href="home.php"><i class="fa-solid fa-home"></i> Home</a>
            <a href="cart.php"><i class="fa-solid fa-bag-shopping"></i> Cart</a>
            <a href="order_history.php"><i class="fa-solid fa-clock-rotate-left"></i> Orders</a>
            <a href="logout.php"><i class="fa-solid fa-sign-out-alt"></i> Logout</a>
        </div>
    </nav>

    <div class="container">
        <h1>Order <span>History</span></h1>

        <?php if (isset($error)): ?>
            <div style="background: rgba(255, 0, 60, 0.1); border: 1px solid var(--primary-red); color: var(--primary-red); padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <?php if (empty($orders)): ?>
            <div class="empty-state">
                <i class="fa-solid fa-box-open"></i>
                <h2>No Orders Yet</h2>
                <p>You haven't placed any orders yet. Start shopping to see your order history here!</p>
                <a href="home.php" class="btn-shop">Start Shopping</a>
            </div>
        <?php else: ?>
            <?php foreach ($orders as $order): ?>
                <div class="order-card">
                    <div class="order-header">
                        <div>
                            <div class="order-id">Order #<?php echo $order['id']; ?></div>
                            <div style="margin-top: 5px; color: var(--text-muted); font-size: 14px;">
                                <i class="fa-solid fa-calendar"></i> 
                                <?php echo date('F j, Y g:i A', strtotime($order['created_at'])); ?>
                            </div>
                        </div>
                        <div class="order-status status-<?php echo strtolower($order['status']); ?>">
                            <?php echo $order['status']; ?>
                        </div>
                    </div>

                    <div class="order-details">
                        <div class="detail-item">
                            <span class="detail-label">Payment Method</span>
                            <span class="detail-value">
                                <i class="fa-solid fa-money-bill-wave"></i> Cash on Delivery
                            </span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Delivery Method</span>
                            <span class="detail-value">
                                <i class="fa-solid fa-truck"></i> Standard Delivery
                            </span>
                        </div>
                    </div>

                    <div class="order-total">
                        Total: ₱<?php echo number_format($order['total_price'], 2); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

</body>
</html>
