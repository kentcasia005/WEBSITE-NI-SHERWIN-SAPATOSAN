<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff') {
    header("Location: ../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SoleSphere Staff | Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <style>
        :root { --orange: #ee4d2d; --bg: #0b0b0b; --card: #1a1a1a; --sidebar-bg: #000; --text: #fff; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text); margin: 0; display: flex; }
        .sidebar { width: 260px; height: 100vh; background: var(--sidebar-bg); position: fixed; border-right: 1px solid #222; }
        .sidebar h2 { color: var(--orange); padding: 25px; margin: 0; font-size: 22px; font-weight: 900; }
        .sidebar h2 span { color: #fff; font-weight: 300; }
        .nav-label { color: #444; font-size: 10px; padding: 15px 25px 5px; text-transform: uppercase; font-weight: 800; }
        .sidebar a { display: block; padding: 12px 25px; color: #888; text-decoration: none; font-size: 14px; transition: 0.3s; }
        .sidebar a:hover { color: #fff; background: #111; }
        .sidebar a.active { background: #111; color: #fff; border-left: 4px solid var(--orange); }
        .main { margin-left: 260px; padding: 40px; width: calc(100% - 260px); }
        .card-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px; }
        .card { background: var(--card); border: 1px solid #222; border-radius: 12px; padding: 20px; }
        h1 { margin-top: 0; }
        .logout { color: #ff4444; }
    </style>
    </head>
<body>
    <div class="sidebar">
        <h2>SOLE<span>SPHERE</span></h2>
        <div class="nav-label">Operations</div>
        <a href="products.php" class="active"><i class="fa-solid fa-boxes-stacked"></i> Products</a>
        <div class="nav-label">System</div>
        <a href="../logout.php" class="logout"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>
    <div class="main">
        <h1>Staff Dashboard</h1>
        <p>Manage products and inventory.</p>
        <div class="card-grid">
            <div class="card">
                <h3><i class="fa-solid fa-plus"></i> Add Products</h3>
                <p>Create new products with image, price, stock.</p>
            </div>
            <div class="card">
                <h3><i class="fa-solid fa-rotate"></i> Restock</h3>
                <p>Update stock levels for existing products.</p>
            </div>
        </div>
    </div>
</body>
</html>

