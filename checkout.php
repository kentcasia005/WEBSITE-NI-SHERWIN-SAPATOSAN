<?php
session_start();
// Database configuration
$host = 'localhost';
$dbname = 'ourwebsite';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
// Compute total para sa summary
$total = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'];
    }
}

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order_btn'])) {
    $user_id = $_SESSION['user_id'];
    $sql = "INSERT INTO orders (user_id, total_price, status) VALUES ('$user_id', '$total', 'Pending')";
    
    try {
        $pdo->exec($sql);
        // Clear cart after successful order
        unset($_SESSION['cart']);
        // Redirect to success page or show success message
        header("Location: home.php?order_success=1");
        exit();
    } catch(PDOException $e) {
        echo "Error creating order: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SoleSphere | Checkout</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root {
            --primary-red: #ff003c;
            --dark-bg: #0a0a0a;
            --card-bg: #121212;
            --input-bg: #1a1a1a;
            --text-muted: #888;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body { 
            font-family: 'Poppins', Helvetica, Arial, sans-serif; 
            background-color: var(--dark-bg); 
            color: #fff;
            line-height: 1.6;
        }

        /* --- NAV --- */
        nav {
            padding: 20px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(0, 0, 0, 0.9);
            border-bottom: 1px solid rgba(255, 0, 60, 0.2);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .logo { font-weight: 900; font-size: 24px; text-transform: uppercase; letter-spacing: 2px; text-decoration: none; color: white; }
        .logo span { color: var(--primary-red); }

        /* --- LAYOUT --- */
        .checkout-container {
            max-width: 1200px;
            margin: 40px auto;
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 60px;
            padding: 0 5%;
        }

        h2 { font-size: 24px; font-weight: 800; text-transform: uppercase; margin-bottom: 25px; }
        h2 span { color: var(--primary-red); }
        h3 { font-size: 18px; font-weight: 700; margin: 30px 0 15px 0; text-transform: uppercase; color: var(--primary-red); }

        /* --- FORMS & INPUTS --- */
        .delivery-options { display: flex; gap: 15px; margin-bottom: 30px; }
        .option-card {
            flex: 1;
            padding: 20px;
            border: 1px solid #333;
            background: var(--card-bg);
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: 0.3s;
            color: var(--text-muted);
        }
        .option-card i { font-size: 20px; margin-bottom: 8px; display: block; }
        .option-card.active { border-color: var(--primary-red); color: white; background: rgba(255, 0, 60, 0.05); }

        .input-group { margin-bottom: 20px; }
        input[type="text"], input[type="email"], input[type="tel"] {
            width: 100%;
            padding: 16px;
            background: var(--input-bg);
            border: 1px solid #333;
            border-radius: 4px;
            font-size: 14px;
            color: white;
            outline: none;
            transition: 0.3s;
        }
        input:focus { border-color: var(--primary-red); }

        .sub-text { font-size: 12px; color: var(--text-muted); margin-top: 8px; }
        .sub-text a { color: var(--primary-red); text-decoration: none; }
        .manual-entry { color: white; text-decoration: underline; font-size: 13px; cursor: pointer; display: block; margin-top: 10px; opacity: 0.7; }

        /* --- SHIPPING METHODS --- */
        .method-card {
            display: flex;
            justify-content: space-between;
            padding: 20px;
            border: 1px solid #333;
            background: var(--card-bg);
            border-radius: 8px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: 0.3s;
        }
        .method-card.active { border-color: var(--primary-red); }

        /* --- PAYMENT --- */
        .payment-option {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 20px;
            border: 1px solid var(--primary-red);
            background: rgba(255, 0, 60, 0.05);
            border-radius: 8px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* --- ORDER SUMMARY --- */
        .order-summary { 
            position: sticky; 
            top: 100px; 
            background: var(--card-bg); 
            padding: 30px; 
            border-radius: 8px; 
            border: 1px solid rgba(255, 255, 255, 0.05);
            height: fit-content;
        }
        .summary-row { display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 15px; color: var(--text-muted); }
        .total-row { border-top: 1px solid #333; padding-top: 20px; margin-top: 20px; font-weight: 800; font-size: 18px; color: #fff; }
        
        .item-preview { display: flex; gap: 15px; margin-top: 30px; padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.05); }
        .preview-img { width: 80px; height: 80px; background: #000; border-radius: 4px; overflow: hidden; flex-shrink: 0; }
        .preview-img img { width: 100%; height: 100%; object-fit: cover; }
        .preview-info { font-size: 13px; color: var(--text-muted); }
        .preview-info strong { color: white; display: block; font-size: 14px; margin-bottom: 4px; text-transform: uppercase; }

        .btn-place-order {
            width: 100%;
            padding: 20px;
            background: var(--primary-red);
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 800;
            text-transform: uppercase;
            cursor: pointer;
            margin-top: 30px;
            transition: 0.3s;
            letter-spacing: 1px;
        }
        .btn-place-order:hover { transform: translateY(-3px); background: white; color: var(--primary-red); }

        .free-shipping-bar {
            color: #00ff88; font-size: 13px; margin-bottom: 20px; border-top: 1px solid #333; padding-top: 15px;
        }
        .progress-bg { height: 4px; background: #222; width: 100%; margin-top: 8px; border-radius: 2px; }
        .progress-fill { height: 100%; background: #00ff88; width: 100%; border-radius: 2px; }

        .btn-apply { 
            padding: 10px 20px; background: transparent; border: 1px solid #333; color: white; border-radius: 4px; cursor: pointer; font-weight: 600; 
        }
    </style>
</head>
<body>

    <nav>
        <a href="home.php" class="logo">SOLE<span>SPHERE</span></a>
        <a href="cart.php" style="color:white; text-decoration:none;"><i class="fa-solid fa-bag-shopping"></i></a>
    </nav>

    <div class="checkout-container">
        
        <form action="process_order.php" method="POST">
            <div class="checkout-forms">
                <h2>Delivery <span>Options</span></h2>
                <p style="color: var(--text-muted); margin-bottom: 20px;">How would you like to get your order?</p>
                
                <div class="delivery-options">
                    <div class="option-card active">
                        <i class="fa-solid fa-box"></i>
                        <span>Deliver It</span>
                    </div>
                    <div class="option-card">
                        <i class="fa-solid fa-location-dot"></i>
                        <span>Pick It Up</span>
                    </div>
                </div>

                <div class="input-group">
                    <input type="email" name="email" placeholder="Email *" required>
                    <div class="sub-text">Become a SoleSphere Member for exclusive benefits. <a href="#">Log in</a> or <a href="#">Sign up</a></div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="input-group">
                        <input type="text" name="first_name" placeholder="First Name *" required>
                    </div>
                    <div class="input-group">
                        <input type="text" name="last_name" placeholder="Last Name *" required>
                    </div>
                </div>

                <div class="input-group">
                    <input type="text" name="address" placeholder="Street Address *" required>
                    <div class="sub-text">We do not ship to P.O. boxes</div>
                    <span class="manual-entry">Enter address manually</span>
                </div>

                <div class="input-group">
                    <input type="tel" name="phone" placeholder="Phone Number *" required>
                    <div class="sub-text">A carrier might contact you to confirm delivery.</div>
                </div>

                <label style="display: flex; gap: 12px; align-items: center; cursor: pointer; font-size: 14px; margin-bottom: 30px;">
                    <input type="checkbox" checked style="width: 18px; height: 18px; accent-color: var(--primary-red);">
                    Billing matches shipping address
                </label>

                <h3>Shipping <span>Method</span></h3>
                <div class="method-card active">
                    <div style="display: flex; flex-direction: column;">
                        <span style="font-weight: 600;">Standard Delivery</span>
                        <span style="font-size: 13px; color: var(--text-muted);">Arrives Wed, Jan 28 - Mon, Feb 9</span>
                    </div>
                    <span style="color: #00ff88;">Free</span>
                </div>

                <h3>Payment <span>Details</span></h3>
                <div class="input-group" style="display: flex; gap: 10px;">
                    <input type="text" placeholder="Promo Code" style="flex: 2;">
                    <button type="button" class="btn-apply">Apply</button>
                </div>

                <p style="color: var(--text-muted); margin-bottom: 15px;">Selected Payment Method:</p>
                <div class="payment-option">
                    <i class="fa-solid fa-money-bill-wave"></i>
                    <span>Cash On Delivery</span>
                </div>

                <div style="margin-top: 30px; font-size: 12px; color: var(--text-muted);">
                    By clicking Place Order, you agree to our <a href="#" style="color: white; text-decoration: underline;">Terms and Conditions</a>.
                </div>

                <button type="submit" name="place_order_btn" class="btn-place-order">Place Order</button>
            </div>
        </form>
        <aside class="order-summary">
            <h2>Order <span>Summary</span></h2>
            <div class="summary-row">
                <span>Subtotal</span>
                <span>₱<?= number_format($total) ?></span>
            </div>
            <div class="summary-row">
                <span>Delivery/Shipping</span>
                <span>Free</span>
            </div>
            <div class="free-shipping-bar">
                You qualify for free shipping!
                <div class="progress-bg"><div class="progress-fill"></div></div>
            </div>
            <div class="summary-row total-row">
                <span>Total</span>
                <span style="color: var(--primary-red);">₱<?= number_format($total) ?></span>
            </div>

            <p style="margin-top: 40px; font-weight: 700; font-size: 14px; text-transform: uppercase;">In Your Bag</p>
            
            <?php if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])): ?>
                <?php foreach($_SESSION['cart'] as $item): ?>
                <div class="item-preview">
                    <div class="preview-img">
                        <img src="<?= htmlspecialchars($item['image']) ?>" alt="Item">
                    </div>
                    <div class="preview-info">
                        <strong><?= htmlspecialchars($item['name']) ?></strong>
                        Qty 1<br>
                        Size: <?= htmlspecialchars($item['size']) ?><br>
                        <span style="color: white; font-weight: 600;">₱<?= number_format($item['price']) ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="font-size: 13px; color: var(--text-muted); margin-top: 10px;">No items in bag.</p>
            <?php endif; ?>
        </aside>

    </div>
</body>
</html>