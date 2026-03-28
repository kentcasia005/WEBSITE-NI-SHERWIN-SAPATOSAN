<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff') {
    header("Location: ../index.php");
    exit();
}
$conn = mysqli_connect("localhost", "root", "", "ourwebsite");
if (!$conn) {
    die("DB error");
}
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(150) NOT NULL,
    price DECIMAL(10,2) NOT NULL DEFAULT 0,
    category VARCHAR(50),
    image VARCHAR(255),
    stock INT NOT NULL DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
// Ensure columns exist even if an older products table is present
$columns = [
    'product_name' => 'VARCHAR(150) NOT NULL',
    'price' => 'DECIMAL(10,2) NOT NULL DEFAULT 0',
    'category' => 'VARCHAR(50) NULL',
    'image' => 'VARCHAR(255) NULL',
    'stock' => 'INT NOT NULL DEFAULT 0'
];
foreach ($columns as $col => $def) {
    $check = mysqli_query($conn, "SELECT COUNT(*) AS c 
        FROM INFORMATION_SCHEMA.COLUMNS 
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products' AND COLUMN_NAME = '$col'");
    if ($check && ($row = mysqli_fetch_assoc($check)) && (int)$row['c'] === 0) {
        @mysqli_query($conn, "ALTER TABLE products ADD $col $def");
    }
}
$msg = "";
if (isset($_POST['add_product'])) {
    $name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $price = floatval($_POST['price']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $stock = intval($_POST['stock']);
    $imgPath = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $dir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'products';
        if (!is_dir($dir)) { mkdir($dir, 0777, true); }
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $fname = uniqid('prod_', true) . '.' . strtolower($ext);
        $target = $dir . DIRECTORY_SEPARATOR . $fname;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            $imgPath = 'uploads/products/' . $fname;
        }
    }
    $stmt = mysqli_prepare($conn, "INSERT INTO products (product_name, price, category, image, stock) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sdssi", $name, $price, $category, $imgPath, $stock);
    if (mysqli_stmt_execute($stmt)) {
        $msg = "Product added";
    } else {
        $msg = "Error: " . mysqli_error($conn);
    }
}
if (isset($_POST['import_seed'])) {
    $inserted = 0;
    $seed = [
        ['name'=>"Air Jordan 1 Mid", 'price'=>7345, 'cat'=>"Jordan", 'img'=>"images/jormid1.avif"],
        ['name'=>"Air Jordan 4 RM", 'price'=>8295, 'cat'=>"Jordan", 'img'=>"images/flight.avif"],
        ['name'=>"Air Jordan 11 Retro Low", 'price'=>10295, 'cat'=>"Jordan", 'img'=>"images/mvp.avif"],
        ['name'=>"Jordan Stadium 90", 'price'=>7895, 'cat'=>"Jordan", 'img'=>"images/jor90.avif"],
        ['name'=>"Jordan Spizike Low", 'price'=>8895, 'cat'=>"Jordan", 'img'=>"images/spilow.avif"],
        ['name'=>"LeBron XXI \"Dragon Pearl\"", 'price'=>10895, 'cat'=>"Basketball", 'img'=>"images/lebron.avif"],
        ['name'=>"Kevin Durant KD17", 'price'=>8895, 'cat'=>"Basketball", 'img'=>"images/kd.avif"],
        ['name'=>"Sabrina 2 \"Conductor\"", 'price'=>7345, 'cat'=>"Basketball", 'img'=>"images/sab.avif"],
        ['name'=>"Jordan Tatum 2", 'price'=>6895, 'cat'=>"Basketball", 'img'=>"images/tatum.avif"],
        ['name'=>"Giannis Freak 6", 'price'=>7895, 'cat'=>"Basketball", 'img'=>"images/gian.avif"],

        ['name'=>"Nike Air Force 1 '07", 'price'=>5495, 'cat'=>"Lifestyle", 'img'=>"images/NAF107.avif"],
        ['name'=>"Nike Air Max 90", 'price'=>6895, 'cat'=>"Lifestyle", 'img'=>"images/max90.avif"],
        ['name'=>"Nike Air Max 270", 'price'=>8395, 'cat'=>"Lifestyle", 'img'=>"images/max270.avif"],
        ['name'=>"Air Jordan 1 Low", 'price'=>6195, 'cat'=>"Lifestyle", 'img'=>"images/low1.avif"],
        ['name'=>"Nike Dunk Low Retro", 'price'=>5495, 'cat'=>"Lifestyle", 'img'=>"images/dunklow.avif"],

        ['name'=>"Nike SB Dunk Low Pro", 'price'=>6195, 'cat'=>"Skateboarding", 'img'=>"images/lowpro.avif"],
        ['name'=>"Nike SB Stefan Janoski OG+", 'price'=>5295, 'cat'=>"Skateboarding", 'img'=>"images/og.avif"],
        ['name'=>"Nike SB Ishod 2", 'price'=>5895, 'cat'=>"Skateboarding", 'img'=>"images/ishod.avif"],
        ['name'=>"Nike SB Nyjah 3", 'price'=>5495, 'cat'=>"Skateboarding", 'img'=>"images/sb4.avif"],
        ['name'=>"Nike SB Blazer Low Pro GT", 'price'=>4595, 'cat'=>"Skateboarding", 'img'=>"images/blaze.avif"],

        ['name'=>"Nike Victori One", 'price'=>1595, 'cat'=>"Sandals & Slides", 'img'=>"images/one.avif"],
        ['name'=>"Nike Air Max Cirro", 'price'=>2495, 'cat'=>"Sandals & Slides", 'img'=>"images/cirro.avif"],
        ['name'=>"Nike Calm Slide", 'price'=>2695, 'cat'=>"Sandals & Slides", 'img'=>"images/calm.avif"],
        ['name'=>"Nike On Deck", 'price'=>1195, 'cat'=>"Sandals & Slides", 'img'=>"images/deck.avif"],
        ['name'=>"Nike ACG Air Deschutz+", 'price'=>4095, 'cat'=>"Sandals & Slides", 'img'=>"images/acg.avif"],

        ['name'=>"Nike SB PS8", 'price'=>9895, 'cat'=>"Skateboarding", 'img'=>"images/SB.avif"],
        ['name'=>"Nike Gato LV8", 'price'=>5806, 'cat'=>"Lifestyle", 'img'=>"images/GatoLV8.avif"],
        ['name'=>"Nike Vomero 18", 'price'=>7895, 'cat'=>"Running", 'img'=>"images/Vomero18.avif"],
        ['name'=>"Nike Air Force 1'07 LV8", 'price'=>5295, 'cat'=>"Lifestyle", 'img'=>"images/AIRFORCE1'07LV8.avif"],
        ['name'=>"Nike Dunk Low Retro (Men's Shoes)", 'price'=>9895, 'cat'=>"Lifestyle", 'img'=>"images/dunking.avif"],
    ];
    foreach ($seed as $it) {
        $n = mysqli_real_escape_string($conn, $it['name']);
        $c = mysqli_real_escape_string($conn, $it['cat']);
        $p = (float)$it['price'];
        $img = mysqli_real_escape_string($conn, $it['img']);
        $dup = mysqli_query($conn, "SELECT id FROM products WHERE product_name='$n' AND category='$c' LIMIT 1");
        if ($dup && mysqli_num_rows($dup)>0) continue;
        $st = 10;
        $stmt = mysqli_prepare($conn, "INSERT INTO products (product_name, price, category, image, stock) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sdssi", $n, $p, $c, $img, $st);
        if (mysqli_stmt_execute($stmt)) { $inserted++; }
    }
    $msg = "Imported $inserted items to catalog";
}
if (isset($_POST['restock'])) {
    $id = intval($_POST['product_id']);
    $qty = max(0, intval($_POST['quantity']));
    $stmt = mysqli_prepare($conn, "UPDATE products SET stock = stock + ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $qty, $id);
    mysqli_stmt_execute($stmt);
    header("Location: products.php?ok=1");
    exit();
}
$cat = isset($_GET['cat']) ? mysqli_real_escape_string($conn, $_GET['cat']) : '';
$where = $cat ? "WHERE category = '$cat'" : "";
$res = mysqli_query($conn, "SELECT * FROM products $where ORDER BY id DESC");
$lowq = mysqli_query($conn, "SELECT product_name, stock FROM products WHERE stock < 5 ORDER BY stock ASC LIMIT 10");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SoleSphere Staff | Products</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <style>
        :root { --orange: #ee4d2d; --bg: #0b0b0b; --card: #1a1a1a; --text: #fff; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text); margin: 0; display: flex; }
        .sidebar { width: 260px; height: 100vh; background: #000; position: fixed; border-right: 1px solid #222; }
        .sidebar h2 { color: var(--orange); padding: 25px; margin: 0; font-size: 22px; font-weight: 900; }
        .sidebar h2 span { color: #fff; font-weight: 300; }
        .sidebar a { display: block; padding: 12px 25px; color: #888; text-decoration: none; font-size: 14px; transition: 0.3s; }
        .sidebar a:hover { color: #fff; background: #111; }
        .sidebar a.active { background: #111; color: #fff; border-left: 4px solid var(--orange); }
        .main { margin-left: 260px; padding: 40px; width: calc(100% - 260px); }
        .grid { display: grid; grid-template-columns: 1fr; gap: 20px; }
        .card { background: var(--card); border: 1px solid #222; border-radius: 12px; padding: 20px; }
        .row { display: grid; grid-template-columns: 1fr 2fr; gap: 20px; }
        label { display:block; font-size: 12px; color:#aaa; margin-bottom:6px; }
        input, select { width:100%; padding:10px; border-radius:8px; background:#0f0f0f; border:1px solid #222; color:#fff; }
        .btn { background: var(--orange); border:none; color:#fff; padding:10px 16px; border-radius:8px; cursor:pointer; font-weight:700; }
        table { width:100%; border-collapse: collapse; }
        th, td { padding:12px; border-bottom:1px solid #222; font-size:14px; }
        th { text-align:left; color:#777; font-size:12px; text-transform:uppercase; letter-spacing:1px; }
        .thumb { width:70px; height:70px; border-radius:6px; object-fit:cover; background:#000; border:1px solid #222; }
        .badge { padding:4px 8px; border-radius:6px; font-size:11px; border:1px solid #333; }
        .stock { color:#0f0; border-color:#0f0; }
        .low { color:#ffcc00; border-color:#ffcc00; }
        .out { color:#ff4444; border-color:#ff4444; }
        .actions { display:flex; gap:8px; align-items:center; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>SOLE<span>SPHERE</span></h2>
        <a href="products.php" class="active"><i class="fa-solid fa-boxes-stacked"></i> Products</a>
        <a href="../logout.php" style="color:#ff4444;"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>
    <div class="main">
        <div class="grid">
            <div class="card">
                <h2 style="margin-top:0">Add Product</h2>
                <?php if($msg): ?><div style="color:#28a745; margin-bottom:10px;"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
                <?php if($lowq && mysqli_num_rows($lowq)>0): ?>
                    <div style="margin:10px 0 20px; padding:12px; border:1px solid #333; border-radius:8px;">
                        <strong style="color:#ffcc00;">Low stock alerts</strong>
                        <div style="margin-top:8px; display:flex; flex-wrap:wrap; gap:10px;">
                            <?php while($l = mysqli_fetch_assoc($lowq)): ?>
                                <span class="badge low"><?= htmlspecialchars($l['product_name']) ?> (<?= (int)$l['stock'] ?>)</span>
                            <?php endwhile; ?>
                        </div>
                    </div>
                <?php endif; ?>
                <form method="POST" style="margin-bottom:15px;">
                    <button class="btn" name="import_seed" style="background:#333; border:1px solid #444;">Import All Category Products</button>
                </form>
                <form method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div>
                            <label>Name</label>
                            <input type="text" name="product_name" required>
                        </div>
                        <div>
                            <label>Price (₱)</label>
                            <input type="number" step="0.01" name="price" required>
                        </div>
                        <div>
                            <label>Category</label>
                            <select name="category">
                                <option value="Lifestyle">Lifestyle</option>
                                <option value="Jordan">Jordan</option>
                                <option value="Running">Running</option>
                                <option value="Basketball">Basketball</option>
                                <option value="Training & Gym">Training & Gym</option>
                                <option value="Football">Football</option>
                                <option value="Skateboarding">Skateboarding</option>
                                <option value="Golf">Golf</option>
                                <option value="Tennis">Tennis</option>
                                <option value="Athletics">Athletics</option>
                                <option value="Sandals & Slides">Sandals & Slides</option>
                                <option value="Boots">Boots</option>
                            </select>
                        </div>
                        <div>
                            <label>Initial Stock</label>
                            <input type="number" name="stock" min="0" value="0" required>
                        </div>
                        <div>
                            <label>Image</label>
                            <input type="file" name="image" accept="image/*" required>
                        </div>
                    </div>
                    <div style="margin-top:12px;">
                        <button class="btn" name="add_product">Save Product</button>
                    </div>
                </form>
            </div>
            <div class="card">
                <h2 style="margin-top:0">Inventory</h2>
                <form method="GET" style="margin-bottom:12px; display:flex; gap:8px; align-items:center;">
                    <select name="cat" onchange="this.form.submit()" style="padding:10px; border-radius:8px; background:#0f0f0f; border:1px solid #222; color:#fff;">
                        <option value="">All Categories</option>
                        <?php 
                        $cats = ['Lifestyle','Jordan','Running','Basketball','Training & Gym','Football','Skateboarding','Golf','Tennis','Athletics','Sandals & Slides','Boots'];
                        foreach($cats as $c): ?>
                            <option value="<?= $c ?>" <?= ($cat===$c?'selected':'') ?>><?= $c ?></option>
                        <?php endforeach; ?>
                    </select>
                </form>
                <table>
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($res && mysqli_num_rows($res)>0): ?>
                            <?php while($p = mysqli_fetch_assoc($res)): 
                                $s = intval($p['stock']);
                                $cls = $s<=0 ? 'out' : ($s<5 ? 'low' : 'stock');
                            ?>
                            <tr>
                                <td>
                                    <div style="display:flex; align-items:center; gap:12px;">
                                        <img src="../<?= htmlspecialchars($p['image'] ?? '') ?>" class="thumb" alt="">
                                        <div>
                                            <div style="font-weight:700;"><?= htmlspecialchars($p['product_name']) ?></div>
                                            <div style="font-size:12px; color:#777;">#<?= $p['id'] ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td><?= htmlspecialchars($p['category'] ?? '-') ?></td>
                                <td>₱<?= number_format((float)$p['price'], 2) ?></td>
                                <td><span class="badge <?= $cls ?>"><?= $s ?></span></td>
                                <td>
                                    <form method="POST" class="actions">
                                        <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                                        <input type="number" name="quantity" min="1" value="1" style="width:90px;">
                                        <button class="btn" name="restock">Restock</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="5" style="text-align:center; color:#777;">No products yet</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
