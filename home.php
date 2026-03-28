<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "ourwebsite");
if (!$conn) { $conn = null; }

/* =========================
   PRODUCTS DATA (Gipun-an og Ratings ug Sold count)
   ========================= */
$shoes_products = [
    201 => [
        "name" => "Nike SB PS8",
        "price" => 9895,
        "images" => ["images/SB.avif"],
        "description" => "Men's Shoes",
        "rating" => 4.8,
        "reviews" => 124,
        "sold" => 542
    ],
    202 => [
        "name" => "Nike Gato LV8",
        "price" => 5806,
        "images" => ["images/GatoLV8.avif"],
        "description" => "Men's Shoes",
        "discount" => "30% off",
        "rating" => 4.5,
        "reviews" => 89,
        "sold" => 210
    ],
    203 => [
        "name" => "Nike Vomero 18",
        "price" => 7895,
        "images" => ["images/Vomero18.avif"],
        "description" => "Women's Road Running Shoes",
        "rating" => 4.9,
        "reviews" => 256,
        "sold" => 1043
    ],
    204 => [
        "name" => "Nike Air Force 1'07 LV8",
        "price" => 5295,
        "images" => ["images/AIRFORCE1'07LV8.avif"],
        "description" => "Men's Shoes",
        "rating" => 4.7,
        "reviews" => 412,
        "sold" => 2300
    ],
    205 => [
        "name" => "Nike Dunk Low Retro",
        "price" => 9895,
        "images" => ["images/dunking.avif"],
        "description" => "Men's Shoes",
        "rating" => 4.6,
        "reviews" => 180,
        "sold" => 890
    ],
];

/* =========================
   ADD TO CART LOGIC
   ========================= */
if (isset($_POST['add_to_cart'])) {
    $productId = $_POST['product_id'];
    if (!isset($_SESSION['cart'])) { $_SESSION['cart'] = []; }

    if (isset($shoes_products[$productId])) {
        $item = $shoes_products[$productId];
        $_SESSION['cart'][] = [
            "id" => $productId,
            "name" => $item['name'],
            "price" => $item['price'],
            "image" => $item['images'][0],
            "size" => "US 8"
        ];
    }
    header("Location: lifestyle.php");
    exit();
}
if (isset($_POST['add_to_cart_db']) && $conn) {
    $pid = intval($_POST['db_product_id']);
    $r = mysqli_query($conn, "SELECT * FROM products WHERE id = $pid LIMIT 1");
    if ($r && mysqli_num_rows($r) === 1) {
        $p = mysqli_fetch_assoc($r);
        if ((int)$p['stock'] > 0) {
            if (!isset($_SESSION['cart'])) { $_SESSION['cart'] = []; }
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
    header("Location: home.php");
    exit();
}

$db_products = [];
if ($conn) {
    $dbq = mysqli_query($conn, "SELECT * FROM products WHERE stock > 0 ORDER BY id DESC LIMIT 24");
    if ($dbq) {
        while($row = mysqli_fetch_assoc($dbq)) { $db_products[] = $row; }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SoleSphere | Premium Collection</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --primary-red: #ff003c;
            --dark-bg: #0f0f0f;
            --card-bg: rgba(255, 255, 255, 0.05);
            --star-color: #ffc107;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body { 
            font-family: 'Poppins', sans-serif; 
            background: linear-gradient(135deg, #0f0f0f 0%, #1a0101 100%);
            color: white;
            min-height: 100vh;
        }

        /* 1. NAVIGATION BAR */
        nav {
            padding: 20px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(10px);
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid rgba(255, 0, 60, 0.2);
        }

        .logo { font-weight: 900; font-size: 24px; letter-spacing: 2px; }
        .logo span { color: var(--primary-red); }

        .nav-icons { display: flex; align-items: center; gap: 20px; }
        .icon-link {
            text-decoration: none;
            color: white;
            position: relative;
            padding: 8px;
            transition: 0.3s;
        }
        .icon-link:hover { color: var(--primary-red); }

        .badge {
            position: absolute;
            top: 0; right: 0;
            background: var(--primary-red);
            color: white;
            font-size: 10px;
            width: 18px; height: 18px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 0 10px var(--primary-red);
        }

        /* 2. SHOP HEADER */
        .shop-header { padding: 40px 5% 20px; }
        .shop-header h2 { font-size: 3rem; text-transform: uppercase; font-weight: 900; }
        .shop-header h2::after { content: '.'; color: var(--primary-red); }

        /* 3. LAYOUT */
        .main-wrapper { display: flex; padding: 0 5% 50px; gap: 40px; }

        /* 4. SIDEBAR STYLING */
        .sidebar { width: 250px; position: sticky; top: 120px; height: fit-content; }
        .sidebar-section h3 { 
            font-size: 14px; 
            text-transform: uppercase; 
            color: var(--primary-red); 
            margin-bottom: 15px; 
            letter-spacing: 2px;
        }
        .category-list { list-style: none; }
        .category-list li { margin-bottom: 12px; }
        .category-list a { 
            text-decoration: none; 
            color: #aaa; 
            font-size: 15px; 
            transition: 0.3s;
        }
        .category-list a:hover { color: white; padding-left: 5px; }

        /* 5. PRODUCT GRID */
        .content { flex: 1; }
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
            display: flex;
            flex-direction: column;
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
            overflow: hidden; 
            border-radius: 10px;
            background: #111;
        }
        .img-container img { 
            width: 100%; 
            height: 100%; 
            object-fit: cover; 
            transition: 0.5s; 
        }
        .product-item:hover img { transform: scale(1.1) rotate(-3deg); }

        .product-info { margin-top: 15px; flex-grow: 1; }
        .product-info h3 { font-size: 18px; font-weight: 700; margin-bottom: 5px; }
        .product-info p { font-size: 13px; color: #888; margin-bottom: 10px; }

        /* RATINGS & SOLD STYLING */
        .rating-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
            font-size: 13px;
        }
        .stars { color: var(--star-color); font-size: 12px; }
        .sold-count { 
            color: #666; 
            border-left: 1px solid #444; 
            padding-left: 8px; 
            font-weight: 400;
        }

        .price-row { 
            display: flex; 
            justify-content: space-between; 
            align-items: center;
            font-weight: 700;
            font-size: 1.1rem;
            margin-top: auto;
        }
        .discount-tag {
            background: var(--primary-red);
            color: white;
            font-size: 11px;
            padding: 2px 8px;
            border-radius: 4px;
            text-transform: uppercase;
        }

    </style>
</head>
<body>

    <nav>
    <div class="logo">SOLE<span>SPHERE</span></div>
    <div class="nav-icons">
        <div class="search-container" style="background: rgba(255,255,255,0.1); padding: 5px 15px; border-radius: 20px;">
            <input type="text" id="searchInput" onkeyup="searchProducts()" placeholder="Search kicks..." style="background:none; border:none; color:white; outline:none;">
            <i class="fa-solid fa-magnifying-glass" style="font-size: 14px; opacity: 0.5;"></i>
        </div>
        
        <a href="cart.php" class="icon-link">
            <i class="fa-solid fa-bag-shopping" style="font-size: 22px;"></i>
            <?php if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
                <span class="badge"><?php echo count($_SESSION['cart']); ?></span>  
            <?php endif; ?>
        </a>

        <a href="logout.php" class="icon-link" title="Logout" style="margin-left: 10px; color: #ff4444;">
            <i class="fa-solid fa-right-from-bracket" style="font-size: 22px;"></i>
        </a>
    </div>
</nav>

    <div class="shop-header">
        <h2>Our Collection</h2>
    </div>

    <div class="main-wrapper">
        <aside class="sidebar">
            <div class="sidebar-section">
                <h3>Categories</h3>
                <ul class="category-list">
                    <li><a href="lifestyle.php">Lifestyle</a></li>
                    <li><a href="jordan.php">Jordan</a></li>
                    <li><a href="running.php">Running</a></li>
                    <li><a href="basketball.php">Basketball</a></li>
                    <li><a href="training&gym.php">Training & Gym</a></li>
                    <li><a href="football.php">Football</a></li>
                    <li><a href="skateboarding.php">Skateboarding</a></li>
                    <li><a href="americanfootball.php">American Football</a></li>
                    <li><a href="golf.php">Golf</a></li>
                    <li><a href="nikebyyou.php">Nike By You</a></li>
                    <li><a href="boots.php">Boots</a></li>
                    <li><a href="tennis.php">Tennis</a></li>
                    <li><a href="athletics.php">Athletics</a></li>
                    <li><a href="sandalsslides.php">Sandals, Slides & Flip Flops</a></li>
                </ul>
            </div>
            <div class="sidebar-section" style="margin-top: 30px;">
                <h3>Account</h3>
                <ul class="category-list">
                    <li><a href="order_history.php">My Orders</a></li>
                </ul>
            </div>
        </aside>

        <main class="content">
            <div class="product-grid">
                <?php foreach ($shoes_products as $id => $product): ?>
                <a href="product_details.php?id=<?= $id ?>" class="product-item">
                    <div class="img-container">
                        <img src="<?= $product['images'][0] ?>" alt="<?= $product['name'] ?>">
                    </div>
                    <div class="product-info">
                        <p><?= $product['description'] ?></p>
                        <h3><?= $product['name'] ?></h3>
                        
                        
                        <div class="rating-row">
                            <div class="stars">
                                <i class="fa-solid fa-star"></i>
                                <span><?= $product['rating'] ?></span>
                            </div>
                            <span class="sold-count"><?= number_format($product['sold']) ?> Sold</span>
                        </div>

                        <div class="price-row">
                            <span>₱<?= number_format($product['price']) ?></span>
                            <?php if (isset($product['discount'])): ?>
                                <span class="discount-tag"><?= $product['discount'] ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
            <?php if (!empty($db_products)): ?>
            <h2 style="margin:30px 0 10px; font-size:22px; font-weight:900;">Staff-Added Products</h2>
            <div class="product-grid">
                <?php foreach ($db_products as $p): ?>
                <div class="product-item">
                    <a href="product_details.php?db=1&id=<?= $p['id'] ?>" style="text-decoration:none; color:inherit;">
                        <div class="img-container">
                            <img src="<?= htmlspecialchars($p['image'] ?? 'images/bg.png') ?>" alt="<?= htmlspecialchars($p['product_name']) ?>">
                        </div>
                    </a>
                    <div class="product-info">
                        <p><?= htmlspecialchars($p['category'] ?? 'General') ?></p>
                        <a href="product_details.php?db=1&id=<?= $p['id'] ?>" style="text-decoration:none; color:inherit;">
                            <h3><?= htmlspecialchars($p['product_name']) ?></h3>
                        </a>
                        <div class="price-row">
                            <span>₱<?= number_format((float)$p['price']) ?></span>
                        </div>
                    </div>
                    <form method="POST" style="margin-top:10px;">
                        <input type="hidden" name="db_product_id" value="<?= $p['id'] ?>">
                        <button type="submit" name="add_to_cart_db" style="width:100%; padding:12px; border:none; border-radius:8px; background:#ff003c; color:#fff; font-weight:800; cursor:pointer;">Add to Cart</button>
                    </form>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </main>
    </div>

    <script>
    function searchProducts() {
        let input = document.getElementById('searchInput').value.toLowerCase();
        let items = document.getElementsByClassName('product-item');
        for (let i = 0; i < items.length; i++) {
            let title = items[i].querySelector('h3').innerText.toLowerCase();
            items[i].style.display = title.includes(input) ? "" : "none";
        }
    }
    </script>
</body>
</html>
