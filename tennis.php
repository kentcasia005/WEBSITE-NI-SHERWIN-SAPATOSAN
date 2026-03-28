<?php
session_start();

/* =========================
    PRODUCTS DATA
   ========================= */
$tennis_products = [
    66 => [
        "name" => "NikeCourt Air Zoom Vapor 11",
        "price" => 9295,
        "images" => ["images/zoom.avif"],
        "description" => "Men's Tennis Shoes",
        "surface_tag" => "Hard Court"
    ],
    67 => [
        "name" => "NikeCourt Air Zoom GP Turbo",
        "price" => 8595,
        "images" => ["images/turbo.avif"],
        "description" => "Naomi Osaka Collection"
    ],
    68 => [
        "name" => "NikeCourt Zoom Vapor Pro 2",
        "price" => 6895,
        "images" => ["images/pro.avif"],
        "description" => "Men's Tennis Shoes",
        "surface_tag" => "All-Court"
    ],
    69 => [
        "name" => "NikeCourt Air Zoom NXT",
        "price" => 7895,
        "images" => ["images/nxt.avif"],
        "description" => "Hard Court Tennis Shoes"
    ],
    70 => [
        "name" => "NikeCourt Lite 4",
        "price" => 3895,
        "images" => ["images/lite4.avif"],
        "description" => "Men's Tennis Shoes"
    ],
];

// Unified variable for cart logic consistency
$products = $tennis_products;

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
    header("Location: tennis.php");
    exit();
}

/* =========================
    BACK TO HOME LOGIC
   ========================= */
if (isset($_GET['action']) && $_GET['action'] == 'back') {
    header("Location: home.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SoleSphere | Tennis Collection</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <style>
        /* THEME SETUP - Dark Pro Court Style */
        :root {
            --primary-red: #ff003c;
            --dark-bg: #0a0a0a;
            --card-bg: #121212;
            --text-muted: #888;
            --court-green: #00ff85; /* Pro tennis vibe accent */
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body { 
            font-family: 'Poppins', 'Helvetica Neue', Arial, sans-serif; 
            background-color: var(--dark-bg);
            color: #fff;
        }

        /* NAVIGATION */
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
        .back-link { text-decoration: none; color: #fff; font-size: 14px; transition: 0.3s; }
        .back-link:hover { color: var(--primary-red); }

        /* HERO HEADER */
        .page-header { padding: 40px 5% 10px; }
        .page-title { font-size: 2.5rem; font-weight: 900; text-transform: uppercase; }
        .page-title span { color: var(--primary-red); }

        /* LAYOUT */
        .main-wrapper {
            display: flex;
            padding: 20px 5% 80px;
            gap: 40px;
        }

        /* SIDEBAR */
        .sidebar { 
            width: 260px; 
            flex-shrink: 0; 
            position: sticky; 
            top: 100px; 
            height: fit-content;
        }
        .sidebar-section { 
            border-bottom: 1px solid rgba(255, 255, 255, 0.05); 
            padding-bottom: 25px; 
            margin-bottom: 25px; 
        }
        .sidebar-section h3 { 
            font-size: 14px; 
            text-transform: uppercase; 
            color: var(--primary-red); 
            letter-spacing: 2px; 
            margin-bottom: 20px; 
        }
        
        .category-list { list-style: none; }
        .category-list li { margin-bottom: 12px; }
        .category-list a { 
            text-decoration: none; 
            color: var(--text-muted); 
            font-size: 15px; 
            transition: 0.3s; 
        }
        .category-list a:hover, .category-list a.active { 
            color: white; 
            border-left: 3px solid var(--primary-red); 
            padding-left: 10px; 
            font-weight: bold; 
        }

        /* PRODUCT GRID */
        .content { flex-grow: 1; }
        .product-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); 
            gap: 20px; 
        }

        .product-item { 
            background: var(--card-bg);
            border: 1px solid rgba(255, 255, 255, 0.05);
            padding: 15px;
            transition: 0.4s ease;
            text-decoration: none;
            color: inherit;
            display: block;
            position: relative;
        }

        .product-item:hover {
            transform: translateY(-8px);
            border-color: var(--primary-red);
            box-shadow: 0 10px 30px rgba(255, 0, 60, 0.1);
        }

        .img-container { 
            width: 100%; 
            aspect-ratio: 1/1; 
            background: #000; 
            overflow: hidden; 
            display: flex; 
            align-items: center; 
            justify-content: center;
        }

        .img-container img { 
            width: 100%; 
            transition: 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        .product-item:hover img { transform: scale(1.1); }

        /* TAGS & INFO */
        .product-info { padding: 20px 5px 10px; }
        .surface-tag { 
            color: var(--court-green); 
            font-weight: 700; 
            font-size: 12px; 
            margin-bottom: 8px; 
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .product-info h3 { font-size: 17px; margin-bottom: 5px; font-weight: 600; text-transform: uppercase; }
        .product-info p { color: var(--text-muted); font-size: 14px; margin-bottom: 12px; }
        .price { font-size: 1.1rem; font-weight: 800; color: #fff; }

        /* CART BUTTON */
        .cart-btn {
            position: absolute;
            top: 25px;
            right: 25px;
            background: var(--primary-red);
            color: white;
            border: none;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            cursor: pointer;
            opacity: 0;
            transform: scale(0.5);
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            z-index: 10;
        }

        .product-item:hover .cart-btn { opacity: 1; transform: scale(1); }
        .cart-btn:hover { background: white; color: var(--primary-red); }

    </style>
</head>
<body>

    <nav>
        <div class="logo">SOLE<span>SPHERE</span></div>
        <div><a href="home.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> Back to All Shoes</a></div>
    </nav>

    <div class="page-header">
        <h1 class="page-title">Tennis <span>Court Elite</span></h1>
    </div>

    <div class="main-wrapper">
        <aside class="sidebar">
            <div class="sidebar-section">
                <h3>Collections</h3>
                <ul class="category-list">
                    <li><a href="lifestyle.php">Lifestyle</a></li>
                    <li><a href="jordan.php">Jordan</a></li>
                    <li><a href="running.php">Running</a></li>
                    <li><a href="basketball.php">Basketball</a></li>
                    <li><a href="training&gym.php">Training & Gym</a></li>
                    <li><a href="football.php">Football</a></li>
                    <li><a href="skateboarding.php">Skateboarding</a></li>
                    <li><a href="american_football.php">American Football</a></li>
                    <li><a href="golf.php">Golf</a></li>
                    <li><a href="nikebyyou.php">Nike By You</a></li>
                    <li><a href="boots.php">Boots</a></li>
                    <li><a href="tennis.php" class="active">Tennis</a></li>
                    <li><a href="athletics.php">Athletics</a></li>
                    <li><a href="sandalsslides.php">Sandals & Slides</a></li>
                </ul>
            </div>
        </aside>

        <main class="content">
            <div class="product-grid">
                <?php foreach ($tennis_products as $id => $product): ?>
                <div class="product-item">
                    <form method="POST">
                        <input type="hidden" name="product_id" value="<?= $id ?>">
                        <button type="submit" name="add_to_cart" class="cart-btn">
                            <i class="fa-solid fa-cart-plus"></i>
                        </button>
                    </form>

                    <a href="product_details.php?id=<?= $id ?>" style="text-decoration:none; color:inherit;">
                        <div class="img-container">
                            <img src="<?= $product['images'][0] ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                        </div>
                        <div class="product-info">
                            <?php if (isset($product['surface_tag'])): ?>
                                <div class="surface-tag"><?= htmlspecialchars($product['surface_tag']) ?></div>
                            <?php else: ?>
                                <div class="surface-tag" style="visibility:hidden;">Pro Court</div>
                            <?php endif; ?>
                            
                            <h3><?= htmlspecialchars($product['name']) ?></h3>
                            <p><?= htmlspecialchars($product['description']) ?></p>
                            <div class="price">₱<?= number_format($product['price']) ?></div>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </main>
    </div>

</body>
</html>