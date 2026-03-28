<?php
session_start();

/* =========================
    PRODUCTS DATA
   ========================= */
// Gi-combine nako ang structure para dali basahon sa PHP
$running_products = [
    101 => [
        "name" => "Nike Pegasus 41",
        "price" => 7345,
        "images" => ["images/pega41.avif"],
        "description" => "Road Running Shoes",
    ],
    102 => [
        "name" => "Nike Air Zoom Vomero 17",
        "price" => 8895,
        "images" => ["images/vomero5.avif"],
        "description" => "Men's Road Running Shoes",
    ],
    103 => [
        "name" => "Nike ZoomX Vaporfly",
        "price" => 13295,
        "images" => ["images/fly6.avif"],
        "description" => "Racing Shoes",
    ],
    104 => [
        "name" => "Nike Invincible 3",
        "price" => 9895,
        "images" => ["images/vomero.avif"],
        "description" => "Men's Road Running Shoes",
        "recycled" => true,
    ],
    105 => [
        "name" => "Nike Air Zoom Alphafly",
        "price" => 14595,
        "images" => ["images/alpha3.avif"],
        "description" => "Marathon Racing Shoes",
    ]
];

// Mapping para sa add to cart logic
$products = $running_products;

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
                "image" => $item['images'][0], // Adjusted since images is an array
                "size" => "US 8"
            ];
        }
    }
    header("Location: running.php");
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
    <title>SoleSphere | Running Collection</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <style>
        /* 1. GENERAL SETUP - Dark Mode Theme */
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
            overflow-x: hidden;
        }

        /* 2. NAVIGATION BAR */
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
        .back-link { 
            text-decoration: none; 
            color: white; 
            font-weight: 500; 
            font-size: 14px; 
            transition: 0.3s;
        }
        .back-link:hover { color: var(--primary-red); }

        /* 3. PAGE TITLE */
        .page-title {
            font-size: 3rem;
            font-weight: 900;
            text-transform: uppercase;
            margin-bottom: 10px;
            padding: 0 5%;
            margin-top: 30px;
        }
        .page-title span { color: var(--primary-red); }

        /* 4. MAIN LAYOUT */
        .main-wrapper {
            display: flex;
            padding: 40px 5%;
            gap: 40px; 
            align-items: flex-start;
        }

        /* 5. SIDEBAR STYLING */
        .sidebar {
            width: 260px;
            min-width: 260px; 
            position: sticky;
            top: 100px;
            height: fit-content;
            flex-shrink: 0;
        }

        .sidebar-section {
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding-bottom: 30px;
            margin-bottom: 30px;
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
            color: #aaa; 
            font-size: 15px; 
            transition: 0.3s; 
            font-weight: 500;
        }
        .category-list a:hover, .category-list a.active { 
            color: white; 
            padding-left: 8px;
            border-left: 2px solid var(--primary-red);
        }

        /* 6. PRODUCT GRID */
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
            position: relative;
            overflow: hidden;
            display: block;
        }

        .product-item:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-10px);
            border-color: rgba(255, 0, 60, 0.3);
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        }

        .img-container { 
            width: 100%; 
            aspect-ratio: 1 / 1; 
            overflow: hidden;
            border-radius: 10px;
            background: #111;
            position: relative;
        }

        .img-container img { 
            width: 100%; 
            height: 100%; 
            object-fit: cover; 
            transition: 0.5s ease;
        }

        .product-item:hover img { transform: scale(1.1) rotate(2deg); }

        .product-info { padding: 15px 0 0; }
        .product-info h3 { margin: 0; font-size: 18px; font-weight: 700; color: white; }
        .product-info p { margin: 5px 0; color: #888; font-size: 13px; }
        .price { font-weight: 700; font-size: 1.1rem; color: white; margin-top: 10px; }
        
        .recycled { 
            color: #00ff88; 
            font-weight: 600; 
            font-size: 11px; 
            text-transform: uppercase;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* ADD TO CART BUTTON */
        .add-to-cart-btn {
            position: absolute;
            bottom: 20px;
            right: 20px;
            background: var(--primary-red);
            color: white;
            border: none;
            border-radius: 50%;
            width: 45px;
            height: 45px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            transition: 0.3s;
            box-shadow: 0 5px 15px rgba(255, 0, 60, 0.3);
            z-index: 5;
            opacity: 0;
            transform: translateY(20px);
        }

        .product-item:hover .add-to-cart-btn {
            opacity: 1;
            transform: translateY(0);
        }

        .add-to-cart-btn:hover { 
            background: white; 
            color: var(--primary-red);
            transform: scale(1.1);
        }

    </style>
</head>
<body>

    <nav>
        <div class="logo">SOLE<span>SPHERE</span></div>
        <div><a href="home.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> Back to Home</a></div>
    </nav>

    <h1 class="page-title">Running <span>Collection</span></h1>

    <div class="main-wrapper">
        <div class="sidebar">
            <div class="sidebar-section">
                <h3>Categories</h3>
                <ul class="category-list">
                    <li><a href="lifestyle.php">Lifestyle</a></li>
                    <li><a href="jordan.php">Jordan</a></li>
                    <li><a href="running.php" class="active">Running</a></li>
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
                    <li><a href="sandalsslides.php">Sandals & Slides</a></li>
                </ul>
            </div>
        </div>

        <div class="content">
            <div class="product-grid">
                <?php foreach ($running_products as $id => $product): ?>
                <div class="product-item">
                    <div class="img-container">
                        <a href="product_details.php?id=<?= $id ?>">
                            <img src="<?= $product['images'][0] ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                        </a>
                        
                        <form method="POST">
                            <input type="hidden" name="product_id" value="<?= $id ?>" />
                            <button type="submit" name="add_to_cart" class="add-to-cart-btn">
                                <i class="fa-solid fa-cart-plus"></i>
                            </button>
                        </form>
                    </div>
                    
                    <div class="product-info">
                        <?php if (isset($product['recycled']) && $product['recycled']): ?>
                            <div class="recycled"><i class="fa-solid fa-leaf"></i> Sustainable Materials</div>
                        <?php endif; ?>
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