<?php
session_start();

/* =========================
    PRODUCTS DATA
   ========================= */
$training_products = [
    30 => [
        "name" => "Nike Metcon 9",
        "price" => 7895,
        "images" => ["images/metcon.avif"],
        "description" => "Workout Shoes"
    ],
    31 => [
        "name" => "Nike Free Metcon 6",
        "price" => 6895,
        "images" => ["images/metcon6.avif"],
        "description" => "Men's Training Shoes"
    ],
    32 => [
        "name" => "Nike Romaleos 4",
        "price" => 10295,
        "images" => ["images/reax.avif"],
        "description" => "Weightlifting Shoes"
    ],
    34 => [
        "name" => "Nike Versair",
        "price" => 7345,
        "images" => ["images/versair.avif"],
        "description" => "Men's Workout Shoes"
    ],
    35 => [
        "name" => "Nike Legend Essential 3 NN",
        "price" => 3495,
        "images" => ["images/legend.avif"],
        "description" => "Training Shoes"
    ],
];

// Mapping to products for the cart logic
$products = $training_products;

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
    header("Location: training&gym.php");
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
    <title>SoleSphere | Training & Gym Collection</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <style>
        /* 1. THEME SETUP */
        :root {
            --primary-red: #ff003c;
            --dark-bg: #0f0f0f;
            --card-bg: rgba(255, 255, 255, 0.05);
            --iron-grey: #2a2a2a;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body { 
            font-family: 'Poppins', 'Helvetica Neue', Arial, sans-serif; 
            background: radial-gradient(circle at top, #1a1a1a 0%, #0a0a0a 100%);
            color: white;
            min-height: 100vh;
        }

        /* 2. NAVIGATION */
        nav {
            padding: 20px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(0, 0, 0, 0.95);
            backdrop-filter: blur(15px);
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid rgba(255, 0, 60, 0.3);
        }
        .logo { font-weight: 900; font-size: 24px; text-transform: uppercase; letter-spacing: 2px; }
        .logo span { color: var(--primary-red); }
        .back-link { text-decoration: none; color: white; font-size: 14px; transition: 0.3s; font-weight: 500; }
        .back-link:hover { color: var(--primary-red); }

        /* 3. LAYOUT */
        .page-header { padding: 50px 5% 0; }
        .page-title { font-size: 3.5rem; font-weight: 900; text-transform: uppercase; font-style: italic; }
        .page-title span { color: var(--primary-red); text-shadow: 0 0 20px rgba(255, 0, 60, 0.4); }

        .main-wrapper {
            display: flex;
            padding: 40px 5%;
            gap: 50px;
        }

        /* 4. SIDEBAR */
        .sidebar { width: 260px; flex-shrink: 0; position: sticky; top: 110px; height: fit-content; }
        .sidebar-section { border-bottom: 1px solid rgba(255, 255, 255, 0.05); padding-bottom: 30px; margin-bottom: 30px; }
        .sidebar-section h3 { font-size: 13px; text-transform: uppercase; color: var(--primary-red); letter-spacing: 3px; margin-bottom: 25px; }
        
        .category-list { list-style: none; }
        .category-list li { margin-bottom: 15px; }
        .category-list a { text-decoration: none; color: #888; font-size: 15px; transition: 0.3s; display: block; }
        .category-list a:hover, .category-list a.active { color: white; transform: translateX(10px); font-weight: bold; border-left: 3px solid var(--primary-red); padding-left: 10px; }

        /* 5. PRODUCT GRID */
        .content { flex-grow: 1; }
        .product-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); 
            gap: 30px; 
        }

        .product-item { 
            background: linear-gradient(180deg, rgba(255,255,255,0.03) 0%, rgba(255,255,255,0.01) 100%);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            padding: 25px;
            transition: 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            text-decoration: none;
            color: inherit;
            display: block;
            position: relative;
        }

        .product-item:hover {
            background: rgba(255, 255, 255, 0.07);
            transform: scale(1.02);
            border-color: var(--primary-red);
            box-shadow: 0 25px 50px rgba(0,0,0,0.5);
        }

        .img-container { 
            width: 100%; 
            aspect-ratio: 1/1; 
            background: #111; 
            border-radius: 15px; 
            overflow: hidden; 
            display: flex; 
            align-items: center; 
            justify-content: center;
            position: relative;
        }

        .img-container img { width: 90%; height: auto; transition: 0.6s; filter: drop-shadow(0 10px 20px rgba(0,0,0,0.5)); }
        .product-item:hover img { transform: translateY(-10px) scale(1.1); }

        .product-info { padding-top: 20px; }
        .product-info h3 { font-size: 19px; margin-bottom: 8px; font-weight: 800; }
        .product-info p { color: #666; font-size: 14px; margin-bottom: 15px; }
        .price { font-size: 1.3rem; font-weight: 900; color: white; }
        
        /* 6. BUTTONS & UI */
        .add-to-cart-btn {
            position: absolute;
            bottom: 25px;
            right: 25px;
            background: var(--primary-red);
            color: white;
            border: none;
            width: 45px;
            height: 45px;
            border-radius: 12px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: 0.3s;
            box-shadow: 0 10px 20px rgba(255, 0, 60, 0.3);
        }

        .add-to-cart-btn:hover { background: white; color: var(--primary-red); transform: rotate(90deg); }

    </style>
</head>
<body>

    <nav>
        <div class="logo">SOLE<span>SPHERE</span></div>
        <div><a href="home.php" class="back-link"><i class="fa-solid fa-chevron-left"></i> BACK TO HOME</a></div>
    </nav>

    <div class="page-header">
        <h1 class="page-title">TRAINING <span>& GYM</span></h1>
    </div>

    <div class="main-wrapper">
        <div class="sidebar">
            <div class="sidebar-section">
                <h3>CATEGORIES</h3>
                <ul class="category-list">
                    <li><a href="lifestyle.php" class="active">Lifestyle</a></li>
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
                <li><a href="sandalsslides.php">Sandals & Slides</a></li>
                </ul>
            </div>
        </div>

        <div class="content">
            <div class="product-grid">
                <?php foreach ($training_products as $id => $product): ?>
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