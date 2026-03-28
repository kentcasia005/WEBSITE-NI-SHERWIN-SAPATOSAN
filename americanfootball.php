<?php
session_start();

/* =========================
    PRODUCTS DATA
   ========================= */
$american_products = [
    46 => [
        "name" => "Nike Vapor Edge Pro 360 2",
        "price" => 7495,
        "images" => ["images/vapor.avif"],
        "description" => "American Football Cleats"
    ],
    47 => [
        "name" => "Nike Alpha Menace Elite 4",
        "price" => 11295,
        "images" => ["images/train.avif"],
        "description" => "Football Cleats"
    ],
    48 => [
        "name" => "Jordan 1 Mid TD",
        "price" => 8595,
        "images" => ["images/1mid.avif"],
        "description" => "American Football Cleats"
    ],
    49 => [
        "name" => "Nike Force Savage Elite 2",
        "price" => 10895,
        "images" => ["images/savage.avif"],
        "description" => "Lineman Cleats"
    ],
    50 => [
        "name" => "Nike Vapor Edge Shark 2",
        "price" => 3895,
        "images" => ["images/shark.avif"],
        "description" => "Youth Football Cleats"
    ],
];

// Unified products access for the cart logic
$products = $american_products;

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
    header("Location: american_football.php");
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
    <title>SoleSphere | American Football</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <style>
        /* 1. THEME SETUP - Dark Mode with Red Accents */
        :root {
            --primary-red: #ff003c;
            --dark-bg: #0a0a0a;
            --card-bg: rgba(255, 255, 255, 0.03);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body { 
            font-family: 'Poppins', 'Helvetica Neue', Arial, sans-serif; 
            background-color: var(--dark-bg);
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
        .page-title { font-size: 2.5rem; font-weight: 900; text-transform: uppercase; }
        .page-title span { color: var(--primary-red); }

        .main-wrapper {
            display: flex;
            padding: 40px 5%;
            gap: 40px;
            align-items: flex-start;
        }

        /* 4. SIDEBAR */
        .sidebar { width: 260px; flex-shrink: 0; position: sticky; top: 100px; height: fit-content; }
        .sidebar-section { border-bottom: 1px solid rgba(255, 255, 255, 0.05); padding-bottom: 30px; margin-bottom: 30px; }
        .sidebar-section h3 { font-size: 14px; text-transform: uppercase; color: var(--primary-red); letter-spacing: 2px; margin-bottom: 20px; }
        
        .category-list { list-style: none; }
        .category-list li { margin-bottom: 12px; }
        .category-list a { text-decoration: none; color: #777; font-size: 15px; transition: 0.3s; }
        .category-list a:hover, .category-list a.active { color: white; border-left: 3px solid var(--primary-red); padding-left: 10px; font-weight: bold; }

        /* 5. PRODUCT GRID */
        .content { flex-grow: 1; }
        .product-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); 
            gap: 20px; 
        }

        .product-item { 
            background: var(--card-bg);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            padding: 20px;
            transition: 0.4s ease;
            text-decoration: none;
            color: inherit;
            display: block;
            position: relative;
        }

        .product-item:hover {
            background: rgba(255, 255, 255, 0.07);
            transform: translateY(-8px);
            border-color: var(--primary-red);
        }

        .img-container { 
            width: 100%; 
            aspect-ratio: 1/1; 
            background: #111; 
            border-radius: 8px; 
            overflow: hidden; 
            display: flex; 
            align-items: center; 
            justify-content: center;
            position: relative;
        }

        .img-container img { width: 100%; height: 100%; object-fit: cover; transition: 0.6s ease; }
        .product-item:hover img { transform: scale(1.1); }

        .product-info { padding-top: 15px; }
        .product-info h3 { font-size: 16px; margin-bottom: 5px; font-weight: 600; }
        .product-info p { color: #666; font-size: 14px; margin-bottom: 10px; }
        .price { font-size: 1.1rem; font-weight: 700; color: white; }
        
        /* 6. ADD TO CART BUTTON (Hover Style) */
        .add-to-cart-btn {
            position: absolute;
            bottom: 20px;
            right: 20px;
            background: var(--primary-red);
            color: white;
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
        .add-to-cart-btn:hover { background: white; color: var(--primary-red); }

    </style>
</head>
<body>

    <nav>
        <div class="logo">SOLE<span>SPHERE</span></div>
        <div><a href="home.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> Back to All Shoes</a></div>
    </nav>

    <div class="page-header">
        <h1 class="page-title">American <span>Football</span></h1>
    </div>

    <div class="main-wrapper">
        <div class="sidebar">
            <div class="sidebar-section">
                <h3>Collections</h3>
                <ul class="category-list">
                    <li><a href="lifestyle.php">Lifestyle</a></li>
                    <li><a href="jordan.php">Jordan</a></li>
                    <li><a href="running.php">Running</a></li>
                    <li><a href="basketball.php">Basketball</a></li>
                    <li><a href="training.php">Training & Gym</a></li>
                    <li><a href="football.php">Football</a></li>
                    <li><a href="skateboarding.php">Skateboarding</a></li>
                    <li><a href="american_football.php" class="active">American Football</a></li>
                    <li><a href="golf.php">Golf</a></li>
                    <li><a href="nike_by_you.php">Nike By You</a></li>
                    <li><a href="boots.php">Boots</a></li>
                    <li><a href="tennis.php">Tennis</a></li>
                    <li><a href="athletics.php">Athletics</a></li>
                    <li><a href="sandals_slides.php">Sandals & Slides</a></li>
                </ul>
            </div>
        </div>

        <div class="content">
            <div class="product-grid">
                <?php foreach ($american_products as $id => $product): ?>
                <div class="product-item">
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
        </div>
    </div>

</body>
</html>