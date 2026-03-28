<?php
session_start();

// Siguraduhon nga naay cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Remove item logic
if (isset($_GET['remove'])) {
    $index = $_GET['remove'];
    unset($_SESSION['cart'][$index]);
    $_SESSION['cart'] = array_values($_SESSION['cart']);
    header("Location: cart.php");
    exit();
}

// Compute total
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SoleSphere | Your Bag</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --primary-red: #ff003c;
            --dark-bg: #0a0a0a;
            --card-bg: #121212;
            --text-muted: #888;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Poppins', Helvetica, Arial, sans-serif;
            background-color: var(--dark-bg);
            color: #fff;
            line-height: 1.6;
        }

        /* NAVIGATION (Same as Home/Details) */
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
        .logo { font-weight: 900; font-size: 24px; text-transform: uppercase; letter-spacing: 2px; text-decoration: none; color: white; }
        .logo span { color: var(--primary-red); }
        .cart-icon { color: white; font-size: 20px; text-decoration: none; position: relative; }
        .cart-count { background: var(--primary-red); color: white; font-size: 10px; padding: 2px 6px; border-radius: 50%; position: absolute; top: -10px; right: -10px; }

        /* BACK LINK */
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 30px;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
        }
        .back-link:hover { color: var(--primary-red); }

        /* LAYOUT */
        .cart-container {
            max-width: 1200px;
            margin: 40px auto;
            display: grid;
            grid-template-columns: 1.5fr 0.8fr;
            gap: 60px;
            padding: 0 5%;
        }

        h2 { font-size: 28px; font-weight: 800; text-transform: uppercase; margin-bottom: 30px; }
        h2 span { color: var(--primary-red); }

        /* CART ITEM */
        .cart-item {
            display: flex;
            gap: 25px;
            padding-bottom: 30px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            margin-bottom: 30px;
            background: var(--card-bg);
            padding: 20px;
            border-radius: 8px;
            transition: 0.3s;
        }
        .cart-item:hover { border-color: rgba(255, 0, 60, 0.3); }

        .item-img {
            width: 160px;
            height: 160px;
            background: #000;
            border-radius: 4px;
            overflow: hidden;
            flex-shrink: 0;
        }
        .item-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .item-details { flex-grow: 1; }

        .item-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 10px;
        }
        .item-header h3 {
            font-size: 18px;
            font-weight: 700;
            text-transform: uppercase;
        }
        .item-price {
            font-weight: 700;
            color: white;
            font-size: 18px;
        }

        .item-info {
            color: var(--text-muted);
            font-size: 14px;
            margin-bottom: 20px;
        }
        .item-info strong { color: #fff; }

        .item-actions {
            display: flex;
            gap: 25px;
            align-items: center;
        }
        .action-link {
            cursor: pointer;
            font-size: 18px;
            color: var(--text-muted);
            text-decoration: none;
            transition: 0.3s;
        }
        .action-link:hover { color: var(--primary-red); }

        /* SUMMARY SECTION */
        .summary-box {
            background: var(--card-bg);
            padding: 30px;
            border-radius: 8px;
            height: fit-content;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .summary-title {
            font-size: 22px;
            font-weight: 800;
            text-transform: uppercase;
            margin-bottom: 30px;
            border-bottom: 1px solid var(--primary-red);
            padding-bottom: 10px;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            font-size: 15px;
            color: var(--text-muted);
        }
        .summary-row.total-row {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 20px;
            margin-top: 10px;
            font-weight: 800;
            color: #fff;
            font-size: 18px;
        }

        /* BUTTONS */
        .btn {
            width: 100%;
            padding: 18px;
            border-radius: 50px;
            border: none;
            font-size: 14px;
            font-weight: 800;
            text-transform: uppercase;
            cursor: pointer;
            margin-top: 15px;
            transition: 0.3s;
        }
        .btn-checkout {
            background: var(--primary-red);
            color: white;
        }
        .btn-checkout:hover {
            background: white;
            color: var(--primary-red);
            transform: translateY(-3px);
        }
        .btn-guest {
            background: transparent;
            border: 1px solid #333;
            color: white;
        }
        .btn-guest:hover { border-color: white; }

        /* EMPTY STATE */
        .empty-bag {
            text-align: center;
            padding: 50px 0;
            color: var(--text-muted);
        }

        @media (max-width: 900px) {
            .cart-container { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body>

<nav>
    <a href="home.php" class="logo">SOLE<span>SPHERE</span></a>
    <a href="cart.php" class="cart-icon">
        <i class="fa-solid fa-bag-shopping"></i>
        <?php if(count($_SESSION['cart']) > 0): ?>
            <span class="cart-count"><?= count($_SESSION['cart']) ?></span>
        <?php endif; ?>
    </a>
</nav>

<div class="cart-container">

    <div>
        <a href="home.php" class="back-link">
            <i class="fa-solid fa-arrow-left"></i> CONTINUE SHOPPING
        </a>

        <h2>Your <span>Bag</span></h2>

        <?php if (empty($_SESSION['cart'])): ?>
            <div class="empty-bag">
                <i class="fa-solid fa-cart-shopping" style="font-size: 50px; margin-bottom: 20px; opacity: 0.2;"></i>
                <p>Your bag is currently empty.</p>
                <a href="home.php" class="btn btn-checkout" style="display:inline-block; width: auto; padding: 15px 40px; margin-top: 20px;">Shop Now</a>
            </div>
        <?php else: ?>
            <?php foreach ($_SESSION['cart'] as $index => $item): ?>
                <div class="cart-item">
                    <div class="item-img">
                        <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                    </div>

                    <div class="item-details">
                        <div class="item-header">
                            <h3><?= htmlspecialchars($item['name']) ?></h3>
                            <span class="item-price">₱<?= number_format($item['price']) ?></span>
                        </div>

                        <div class="item-info">
                            <div>Premium Collection</div>
                            <div style="margin-top: 5px;">
                                Size: <strong><?= isset($item['size']) ? $item['size'] : 'N/A' ?></strong>
                            </div>
                        </div>

                        <div class="item-actions">
                            <a href="cart.php?remove=<?= $index ?>" class="action-link" title="Remove Item">
                                <i class="fa-regular fa-trash-can"></i>
                            </a>
                            <a href="#" class="action-link" title="Add to Favorites">
                                <i class="fa-regular fa-heart"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

  <aside>
    <div class="summary-box">
        <div class="summary-title">Summary</div>

        <div class="summary-row">
            <span>Subtotal</span>
            <span>₱<?= number_format($total) ?></span>
        </div>

        <div class="summary-row">
            <span>Estimated Delivery</span>
            <span style="color: #00ff88;">Free</span>
        </div>

        <div class="summary-row total-row">
            <span>Total</span>
            <span style="color: var(--primary-red);">₱<?= number_format($total) ?></span>
        </div>

        <a href="checkout.php" style="text-decoration: none;">
            <button class="btn btn-checkout">Member Checkout</button>
        </a>
        
        <a href="checkout.php" style="text-decoration: none;">
            <button class="btn btn-guest">Guest Checkout</button>
        </a>
    </div>
</aside>

</div>

</body>
</html>