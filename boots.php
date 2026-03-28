<?php
session_start();

/* =========================
    PRODUCTS DATA
   ========================= */
$boots_products = [
    61 => [
        "name" => "Nike ACG Mountain Fly 2 Low",
        "price" => 8895,
        "images" => ["images/flylow.avif"],
        "description" => "All-Conditions Boots",
        "new_arrival" => true
    ],
    62 => [
        "name" => "Nike SFB Field 2 8\"",
        "price" => 9295,
        "images" => ["images/field.avif"],
        "description" => "Tactical Boots"
    ],
    63 => [
        "name" => "Nike Air Max Goaterra 2.0",
        "price" => 7895,
        "images" => ["images/2.0.avif"],
        "description" => "Men's Boots"
    ],
    64 => [
        "name" => "Nike Manoa Leather",
        "price" => 4995,
        "images" => ["images/leather.avif"],
        "description" => "Lifestyle Boots"
    ],
    65 => [
        "name" => "Nike ACG Gaiadome GORE-TEX",
        "price" => 12495,
        "images" => ["images/retro.avif"],
        "description" => "Heavy-Duty Boots"
    ],
];

// Unified variable for cart logic consistency
$products = $boots_products;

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
    // Refresh to same page
    header("Location: boots.php");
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
    <title>SoleSphere | Boots Collection</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <style>
        /* THEME SETUP - Dark Rugged Design */
        :root {
            --primary-red: #ff003c;
            --dark-bg: #0d0d0d;
            --card-bg: #161616;
            --text-gray: #a0a0a0;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body { 
            font-family: 'Poppins', 'Helvetica Neue', Arial, sans-serif; 
            background-color: var(--dark-bg);
            color: #fff;
            line-height: 1.6;
        }

        /* NAVIGATION */
        nav {
            padding: 20px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(0, 0, 0, 0.95);
            backdrop-filter: blur(10px);
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid rgba(255, 0, 60, 0.2);
        }
        .logo { font-weight: 900; font-size: 24px; text-transform: uppercase; letter-spacing: 2px; }
        .logo span { color: var(--primary-red); }
        .back-link { text-decoration: none; color: #fff; font-size: 14px; transition: 0.3s; font-weight: 500; }
        .back-link:hover { color: var(--primary-red); }

        /* SECTION HEADER */
        .collection-header {
            padding: 60px 5% 20px;
            background: linear-gradient(to bottom, #1a1a1a, var(--dark-bg));
        }
        .collection-header h1 { 
            font-size: 3rem; 
            font-weight: 900; 
            text-transform: uppercase; 
        }
        .collection-header h1 span { color: var(--primary-red); }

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
            top: 110px; 
            height: fit-content;
        }
        .sidebar-section { 
            margin-bottom: 35px; 
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        .sidebar-section h3 { 
            font-size: 12px; 
            text-transform: uppercase; 
            letter-spacing: 2px; 
            color: var(--primary-red); 
            margin-bottom: 20px;
        }
        .category-list { list-style: none; }
        .category-list li { margin-bottom: 12px; }
        .category-list a { 
            text-decoration: none; 
            color: var(--text-gray); 
            font-size: 15px; 
            transition: 0.3s;
        }
        .category-list a:hover, .category-list a.active { 
            color: #fff; 
            padding-left: 10px;
            border-left: 2px solid var(--primary-red);
            font-weight: 600;
        }

        /* PRODUCT GRID */
        .content { flex-grow: 1; }
        .product-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); 
            gap: 25px; 
        }

        .product-item { 
            background: var(--card-bg);
            border-radius: 4px;
            padding: 15px;
            transition: 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            text-decoration: none;
            color: inherit;
            position: relative;
        }

        .product-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.5);
        }

        .img-container { 
            background-color: #000; 
            width: 100%; 
            aspect-ratio: 1 / 1; 
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .img-container img { 
            width: 100%; 
            height: auto; 
            transition: 0.8s ease;
        }

        .product-item:hover img { transform: scale(1.1); }

        .product-info { padding: 20px 5px; }
        .new-arrival-tag { color: #ff8c00; font-size: 12px; font-weight: 700; text-transform: uppercase; margin-bottom: 5px; }
        .product-info h3 { font-size: 18px; font-weight: 700; margin-bottom: 8px; text-transform: uppercase; }
        .product-info p { color: var(--text-gray); font-size: 14px; margin-bottom: 15px; }
        .price { font-size: 1.2rem; font-weight: 800; color: #fff; }

        /* ADD BUTTON */
        .add-btn {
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
            transform: translateY(10px);
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            z-index: 5;
        }

        .product-item:hover .add-btn {
            opacity: 1;
            transform: translateY(0);
        }
        .add-btn:hover { background: #fff; color: var(--primary-red); }

    </style>
</head>
<body>

    <nav>
        <div class="logo">SOLE<span>SPHERE</span></div>
        <div><a href="home.php" class="back-link"><i class="fa-solid fa-chevron-left"></i> BACK TO EXPLORE</a></div>
    </nav>

    <div class="collection-header">
        <h1>BOOTS <span>COLLECTION</span></h1>
    </div>

    <div class="main-wrapper">
        <aside class="sidebar">
            <div class="sidebar-section">
                <h3>Category</h3>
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
                    <li><a href="boots.php" class="active">Boots</a></li>
                    <li><a href="tennis.php">Tennis</a></li>
                    <li><a href="athletics.php">Athletics</a></li>
                    <li><a href="sandalsslides.php">Sandals & Slides</a></li>
                </ul>
            </div>
        </aside>

        <main class="content">
            <div class="product-grid">
                <?php foreach ($boots_products as $id => $product): ?>
                <div class="product-item">
                    <form method="POST">
                        <input type="hidden" name="product_id" value="<?= $id ?>">
                        <button type="submit" name="add_to_cart" class="add-btn">
                            <i class="fa-solid fa-cart-plus"></i>
                        </button>
                    </form>

                    <a href="product_details.php?id=<?= $id ?>" style="text-decoration:none; color:inherit;">
                        <div class="img-container">
                            <img src="<?= $product['images'][0] ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                        </div>
                        <div class="product-info">
                            <?php if (isset($product['new_arrival']) && $product['new_arrival']): ?>
                                <div class="new-arrival-tag">New Arrival</div>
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