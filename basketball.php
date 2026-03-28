<?php
session_start();

// DB connection for staff-added products
$conn = mysqli_connect("localhost", "root", "", "ourwebsite");
if (!$conn) { $conn = null; }

/* =========================
    PRODUCTS DATA
   ========================= */
$basketball_products = [
    16 => [
        "name" => 'LeBron XXI "Dragon Pearl"',
        "price" => 10895,
        "images" => ["images/lebron.avif"],
        "description" => "Basketball Shoes"
    ],
    17 => [
        "name" => "Kevin Durant KD17",
        "price" => 8895,
        "images" => ["images/kd.avif"],
        "description" => "Basketball Shoes"
    ],
    18 => [
        "name" => 'Sabrina 2 "Conductor"',
        "price" => 7345,
        "images" => ["images/sab.avif"],
        "description" => "Basketball Shoes"
    ],
    19 => [
        "name" => "Jordan Tatum 2",
        "price" => 6895,
        "images" => ["images/tatum.avif"],
        "description" => "Basketball Shoes"
    ],
    20 => [
        "name" => "Giannis Freak 6",
        "price" => 7895,
        "images" => ["images/gian.avif"],
        "description" => "Basketball Shoes",
        "promo" => "Just In"
    ],
];

// Mapping to products for the cart logic
$products = $basketball_products;

/* =========================
    ADD TO CART LOGIC
   ========================= */
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_POST['add_to_cart'])) {
    $productId = $_POST['product_id'];
    if (isset($products[$productId])) {
        $item = $products[$productId];

        $exists = false;
        foreach ($_SESSION['cart'] as $cartItem) {
            if ($cartItem['id'] == $productId && $cartItem['size'] == 'US 8') {
                $exists = true;
                break;
            }
        }

        if (!$exists) {
            $_SESSION['cart'][] = [
                "id" => $productId,
                "name" => $item['name'],
                "price" => $item['price'],
                "image" => $item['images'][0],
                "size" => "US 8"
            ];
        }
    }
    header("Location: basketball.php");
    exit();
}

// Add to cart for DB products
if (isset($_POST['add_to_cart_db']) && $conn) {
    $pid = intval($_POST['db_product_id']);
    $r = mysqli_query($conn, "SELECT * FROM products WHERE id = $pid LIMIT 1");
    if ($r && mysqli_num_rows($r) === 1) {
        $p = mysqli_fetch_assoc($r);
        if ((int)$p['stock'] > 0) {
            $_SESSION['cart'][] = [
                "id" => "db-".$p['id'],
                "db_id" => (int)$p['id'],
                "name" => $p['product_name'],
                "price" => (float)$p['price'],
                "image" => $p['image'] ? $p['image'] : 'images/bg.png',
                "size" => "US 8"
            ];
        }
    }
    header("Location: basketball.php");
    exit();
}

/* =========================
    BACK TO HOME LOGIC
   ========================= */
if (isset($_GET['action']) && $_GET['action'] == 'back') {
    header("Location: home.php");
    exit();
}

// Fetch staff-added Basketball products
$db_products = [];
if ($conn) {
    $q = mysqli_query($conn, "SELECT * FROM products WHERE category = 'Basketball' AND stock >= 0 ORDER BY id DESC");
    if ($q) { while($row = mysqli_fetch_assoc($q)) { $db_products[] = $row; } }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SoleSphere | Basketball Collection</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <style>
        /* 1. THEME SETUP */
        :root {
            --primary-red: #ff003c;
            --dark-bg: #0f0f0f;
            --card-bg: rgba(255, 255, 255, 0.05);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body { 
            font-family: 'Poppins', 'Helvetica Neue', Arial, sans-serif; 
            background: linear-gradient(135deg, #0f0f0f 0%, #1a0101 100%);
            color: white;
            min-height: 100vh;
        }

        /* 2. NAVIGATION */
        nav {
            padding: 20px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(0, 0, 0, 0.9);
            backdrop-filter: blur(10px);
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid rgba(255, 0, 60, 0.2);
        }
        .logo { font-weight: 900; font-size: 24px; text-transform: uppercase; letter-spacing: 2px; }
        .logo span { color: var(--primary-red); }
        .back-link { text-decoration: none; color: white; font-size: 14px; transition: 0.3s; }
        .back-link:hover { color: var(--primary-red); }

        /* 3. LAYOUT */
        .page-header { padding: 40px 5% 0; }
        .page-title { font-size: 3rem; font-weight: 900; text-transform: uppercase; }
        .page-title span { color: var(--primary-red); }

        .main-wrapper {
            display: flex;
            padding: 40px 5%;
            gap: 40px;
        }

        /* 4. SIDEBAR */
        .sidebar { width: 260px; flex-shrink: 0; position: sticky; top: 100px; height: fit-content; }
        .sidebar-section { border-bottom: 1px solid rgba(255, 255, 255, 0.1); padding-bottom: 30px; margin-bottom: 30px; }
        .sidebar-section h3 { font-size: 14px; text-transform: uppercase; color: var(--primary-red); letter-spacing: 2px; margin-bottom: 20px; }
        
        .category-list { list-style: none; }
        .category-list li { margin-bottom: 12px; }
        .category-list a { text-decoration: none; color: #aaa; font-size: 15px; transition: 0.3s; }
        .category-list a:hover, .category-list a.active { color: white; padding-left: 8px; border-left: 2px solid var(--primary-red); font-weight: bold; }

        /* 5. PRODUCT GRID */
        .content { flex-grow: 1; }
        .product-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); 
            gap: 25px; 
        }

        .product-item { 
            background: var(--card-bg);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            padding: 20px;
            transition: 0.4s;
            text-decoration: none;
            color: inherit;
            display: block;
            position: relative;
        }

        .product-item:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-10px);
            border-color: rgba(255, 0, 60, 0.3);
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        }

        .img-container { 
            width: 100%; 
            aspect-ratio: 1/1; 
            background: #111; 
            border-radius: 10px; 
            overflow: hidden; 
            display: flex; 
            align-items: center; 
            justify-content: center;
            position: relative;
        }

        .img-container img { width: 100%; height: 100%; object-fit: cover; transition: 0.5s; }
        .product-item:hover img { transform: scale(1.15) rotate(-3deg); }

        .product-info { padding-top: 15px; }
        .product-info h3 { font-size: 18px; margin-bottom: 5px; }
        .product-info p { color: #888; font-size: 13px; margin-bottom: 10px; }
        .price { font-size: 1.2rem; font-weight: 700; }
        
        .promo-tag {
            position: absolute;
            top: 15px;
            left: 15px;
            background: var(--primary-red);
            color: white;
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            z-index: 2;
        }

        /* 6. BUTTONS */
        .add-to-cart-btn {
            position: absolute;
            bottom: 20px;
            right: 20px;
            background: white;
            color: black;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: 0.3s;
            opacity: 0;
            transform: scale(0.5);
        }

        .product-item:hover .add-to-cart-btn { opacity: 1; transform: scale(1); }
        .add-to-cart-btn:hover { background: var(--primary-red); color: white; }

    </style>
</head>
<body>

    <nav>
        <div class="logo">SOLE<span>SPHERE</span></div>
        <div><a href="home.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> Back to All Shoes</a></div>
    </nav>

    <div class="page-header">
        <h1 class="page-title">Basketball <span>Court</span></h1>
    </div>

    <div class="main-wrapper">
        <div class="sidebar">
            <div class="sidebar-section">
                <h3>Categories</h3>
                <ul class="category-list">
                    <li><a href="lifestyle.php">Lifestyle</a></li>
                    <li><a href="jordan.php">Jordan</a></li>
                    <li><a href="running.php">Running</a></li>
                    <li><a href="basketball.php" class="active">Basketball</a></li>
                    <li><a href="training&gym.php">Training & Gym</a></li>
                    <li><a href="football.php">Football</a></li>
                    <li><a href="skateboarding.php">Skateboarding</a></li>
                    <li><a href="americanfootball.php">American Football</a></li>
                    <li><a href="golf.php">Golf</a></li>
                    <li><a href="nikebyyou.php">Nike By You</a></li>
                    <li><a href="boots.php">Boots</a></li>
                    <li><a href="tennis.php">Tennis</a></li>
                    <li><a href="athletics.php">Athletics</a></li>
                    <li><a href="sandalsslides.php">Sandals & Slides</a></li>
                </ul>
            </div>
        </div>

        <div class="content">
            <div class="product-grid">
                <?php foreach ($basketball_products as $id => $product): ?>
                <div class="product-item">
                    <?php if (isset($product['promo'])): ?>
                        <div class="promo-tag"><?= htmlspecialchars($product['promo']) ?></div>
                    <?php endif; ?>
                    
                    <div class="img-container">
                        <a href="product_details.php?id=<?= $id ?>">
                            <img src="<?= $product['images'][0] ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                        </a>
                        
                        <form method="POST">
                            <input type="hidden" name="product_id" value="<?= $id ?>">
                            <button type="submit" name="add_to_cart" class="add-to-cart-btn">
                                <i class="fa-solid fa-plus"></i>
                            </button>
                        </form>
                    </div>

                    <div class="product-info">
                        <h3><?= htmlspecialchars($product['name']) ?></h3>
                        <p><?= htmlspecialchars($product['description']) ?></p>
                        <div class="price">₱<?= number_format($product['price']) ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php if (!empty($db_products)): ?>
            <h2 style="margin:30px 0 10px; font-size:22px; font-weight:900;">Staff-Added Basketball</h2>
            <div class="product-grid">
                <?php foreach ($db_products as $p): 
                    $out = ((int)$p['stock']) <= 0;
                ?>
                <div class="product-item">
                    <div class="img-container">
                        <a href="product_details.php?db=1&id=<?= $p['id'] ?>">
                            <img src="<?= htmlspecialchars($p['image'] ?? 'images/bg.png') ?>" alt="<?= htmlspecialchars($p['product_name']) ?>">
                        </a>
                        <?php if($out): ?>
                            <div style="position:absolute;top:10px;left:10px;background:#ff4444;color:#fff;padding:4px 8px;border-radius:4px;font-size:10px;font-weight:800;">Out of Stock</div>
                        <?php else: ?>
                            <div style="position:absolute;top:10px;left:10px;background:#00c853;color:#fff;padding:4px 8px;border-radius:4px;font-size:10px;font-weight:800;"><?= (int)$p['stock'] ?> in stock</div>
                        <?php endif; ?>
                    </div>
                    <div class="product-info">
                        <a href="product_details.php?db=1&id=<?= $p['id'] ?>" style="text-decoration:none; color:inherit;">
                            <h3><?= htmlspecialchars($p['product_name']) ?></h3>
                        </a>
                        <p>Basketball</p>
                        <div class="price">₱<?= number_format((float)$p['price']) ?></div>
                    </div>
                    <form method="POST" style="margin-top:10px;">
                        <input type="hidden" name="db_product_id" value="<?= $p['id'] ?>">
                        <button type="submit" name="add_to_cart_db" class="add-to-cart-btn" style="position:static; width:auto; height:auto; border-radius:8px; padding:10px 14px; opacity:1; transform:none; <?= $out ? 'pointer-events:none;opacity:0.5;' : '' ?>">
                            <i class="fa-solid fa-cart-plus"></i> Add to Cart
                        </button>
                    </form>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>
