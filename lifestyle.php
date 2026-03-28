<?php
session_start();

/* =========================
    PRODUCTS DATA
   ========================= */
$products = [
    91 => [
        "name" => "Nike Air Force 1 '07",
        "price" => 5495,
        "image" => "images/NAF107.avif",
        "category" => "Lifestyle"
    ],
    92 => [
        "name" => "Nike Air Max 90",
        "price" => 6895,
        "image" => "images/max90.avif",
        "category" => "Lifestyle"
    ],
    93 => [
        "name" => "Nike Air Max 270",
        "price" => 8395,
        "image" => "images/max270.avif",
        "category" => "Lifestyle"
    ],
    94 => [
        "name" => "Air Jordan 1 Low",
        "price" => 6195,
        "image" => "images/low1.avif",
        "category" => "Lifestyle"
    ],
    95 => [
        "name" => "Nike Dunk Low Retro",
        "price" => 5495,
        "image" => "images/dunklow.avif",
        "category" => "Lifestyle"
    ]
];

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
                "image" => $item['image'],
                "size" => "US 8"
            ];
        }
    }
    header("Location: lifestyle.php");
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
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>SoleSphere | Lifestyle Shoes</title>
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

/* 3. MAIN LAYOUT */
.main-wrapper {
    display: flex;
    padding: 40px 5%;
    gap: 40px; 
    align-items: flex-start;
}

/* 4. SIDEBAR STYLING */
.sidebar {
    width: 260px;
    min-width: 260px; 
    position: sticky;
    top: 100px;
    height: fit-content;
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
    position: relative;
    overflow: hidden;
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

.product-item:hover img { transform: scale(1.1) rotate(-3deg); }

.product-info { padding: 15px 0 0; }
.product-info h3 { margin: 0; font-size: 18px; font-weight: 700; color: white; }
.product-info p { margin: 5px 0; color: #888; font-size: 13px; }
.price { font-weight: 700; font-size: 1.1rem; color: white; margin-top: 10px; }

/* ADD TO CART BUTTON - Styled like the Red/Black theme */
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
    box-shadow: 0 0 20px white;
}

/* Header Text */
.page-title {
    font-size: 3rem;
    font-weight: 900;
    text-transform: uppercase;
    margin-bottom: 10px;
    padding: 0 5%;
    margin-top: 20px;
}
.page-title span { color: var(--primary-red); }

</style>
</head>
<body>

<nav>
    <div class="logo">SOLE<span>SPHERE</span></div>
    <div><a href="home.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> Back to Home</a></div>
</nav>

<h1 class="page-title">Lifestyle <span>Collection</span></h1>

<div class="main-wrapper">
    <div class="sidebar">
        <div class="sidebar-section">
            <h3>Categories</h3>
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
            <?php foreach($products as $id => $p): ?>
            <div class="product-item">
                <div class="img-container">
                    <a href="product_details.php?id=<?= $id ?>">
                        <img src="<?= $p['image'] ?>" alt="<?= htmlspecialchars($p['name']) ?>" />
                    </a>
                    
                    <form method="POST">
                        <input type="hidden" name="product_id" value="<?= $id ?>" />
                        <button type="submit" name="add_to_cart" class="add-to-cart-btn" title="Add to Bag">
                            <i class="fa-solid fa-plus"></i>
                        </button>
                    </form>
                </div>
                
                <div class="product-info">
                    <h3><?= $p['name'] ?></h3>
                    <p><?= $p['category'] ?> Shoes</p>
                    <div class="price">₱<?= number_format($p['price']) ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

</body>
</html>