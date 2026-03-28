<?php
session_start();


// 1. Database Connection (Usba ang db name kung gikinahanglan)
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "solesphere_db";

$conn = mysqli_connect("localhost", "root", "", "ourwebsite");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// 2. Check kung gi-click ba ang Place Order button
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Kuhaa ang data gikan sa Form
    $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
    $last_name  = mysqli_real_escape_string($conn, $_POST['last_name']);
    $address    = mysqli_real_escape_string($conn, $_POST['address']);
    $phone      = mysqli_real_escape_string($conn, $_POST['phone']);
    
    // I-compute ang total
    $total = 0;
    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $total += $item['price'];
        }
    }

    // 3. I-insert ang main Order details (apil user_id ug status)
    $user_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;
    $stmt = mysqli_prepare($conn, "INSERT INTO orders (user_id, first_name, last_name, address, phone, total_price, status, created_at) VALUES (?, ?, ?, ?, ?, ?, 'Pending', NOW())");
    mysqli_stmt_bind_param($stmt, "issssd", $user_id, $first_name, $last_name, $address, $phone, $total);
    if (mysqli_stmt_execute($stmt)) {
        $order_id = mysqli_insert_id($conn); // Kuhaa ang ID sa bag-ong order

        // 4. I-insert ang matag item sa cart ngadto sa order_items table
        foreach ($_SESSION['cart'] as $item) {
            $p_name = mysqli_real_escape_string($conn, $item['name']);
            $p_size = mysqli_real_escape_string($conn, $item['size']);
            $p_price = $item['price'];

            $item_query = "INSERT INTO order_items (order_id, product_name, size, price) 
                           VALUES ('$order_id', '$p_name', '$p_size', '$p_price')";
            mysqli_query($conn, $item_query);

            // Reduce stock for DB products
            if (isset($item['db_id'])) {
                $dbid = (int)$item['db_id'];
                $stmt = mysqli_prepare($conn, "UPDATE products SET stock = CASE WHEN stock > 0 THEN stock - 1 ELSE 0 END WHERE id = ?");
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, "i", $dbid);
                    mysqli_stmt_execute($stmt);
                }
            } elseif (is_string($item['id']) && strpos($item['id'], 'db-') === 0) {
                $dbid = (int)substr($item['id'], 3);
                $stmt = mysqli_prepare($conn, "UPDATE products SET stock = CASE WHEN stock > 0 THEN stock - 1 ELSE 0 END WHERE id = ?");
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, "i", $dbid);
                    mysqli_stmt_execute($stmt);
                }
            }
        }

        // 5. Clear ang Session Cart paghuman
        unset($_SESSION['cart']);

        // 6. Success Feedback (Dark Theme Style)
        echo "
        <!DOCTYPE html>
        <html>
        <head>
            <link href='https://fonts.googleapis.com/css2?family=Poppins:wght@400;700;900&display=swap' rel='stylesheet'>
            <style>
                body { 
                    background-color: #0a0a0a; 
                    color: white; 
                    font-family: 'Poppins', sans-serif; 
                    display: flex; 
                    justify-content: center; 
                    align-items: center; 
                    height: 100vh; 
                    margin: 0; 
                }
                .success-card {
                    background: #121212;
                    padding: 50px;
                    border-radius: 15px;
                    text-align: center;
                    border: 1px solid #ff003c;
                    box-shadow: 0 10px 30px rgba(255, 0, 60, 0.2);
                }
                h1 { color: #ff003c; font-weight: 900; text-transform: uppercase; margin-bottom: 10px; }
                p { color: #888; margin-bottom: 30px; }
                .btn-home {
                    background: #ff003c;
                    color: white;
                    padding: 15px 35px;
                    text-decoration: none;
                    border-radius: 50px;
                    font-weight: 700;
                    text-transform: uppercase;
                    transition: 0.3s;
                }
                .btn-home:hover { background: white; color: #ff003c; }
            </style>
        </head>
        <body>
            <div class='success-card'>
                <div style='font-size: 60px; margin-bottom: 20px;'>✔️</div>
                <h1>ORDER PLACED!</h1>
                <p>Thank you for shopping at SoleSphere. Your shoes are on the way!</p>
                <a href='home.php' class='btn-home'>Back to Shop</a>
            </div>
        </body>
        </html>
        ";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
