<?php
session_start();
include 'config.php';

if (isset($_POST['place_order_btn'])) {
    
    // SIGUROHA NGA NAKA-LOGIN (Kani ang missing logic)
    if (!isset($_SESSION['user_id'])) {
        // Kung wala naka-login, i-redirect sa login page
        header("Location: login.php?error=please_login");
        exit();
    }

    $user_id = $_SESSION['user_id']; // Kani na karon ang saktong ID sa customer
    $status = "Pending";
    
    // ... rest of your calculation logic ...

    $query = "INSERT INTO orders (user_id, total_price, status) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ids", $user_id, $total, $status);
    
    if (mysqli_stmt_execute($stmt)) {
        unset($_SESSION['cart']);
        header("Location: success_order.php");
        exit();
    }
}
?>