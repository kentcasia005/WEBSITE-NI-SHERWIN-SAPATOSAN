<?php
$conn = mysqli_connect("localhost", "root", "", "ourwebsite");

$msg = "";
$msg_type = "";

if(isset($_POST['register'])){
    // Proteksyon batok sa SQL Injection
    $name = mysqli_real_escape_string($conn, $_POST['fullname']);
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);

    $query = "INSERT INTO users (fullname, username, password) VALUES ('$name', '$user', '$pass')";
    
    if(mysqli_query($conn, $query)){
        $msg = "Account created successfully! You can now log in.";
        $msg_type = "success";
    } else {
        $msg = "Error: " . mysqli_error($conn);
        $msg_type = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join SoleSphere | Premium Registration</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;700;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-red: #ff003c;
            --dark-bg: #0f0f0f;
            --gradient: linear-gradient(135deg, #0f0f0f 30%, #450101 100%);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }

        body {
            background: var(--gradient);
            color: white;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        /* Branding sa Background */
        .bg-text {
            position: absolute;
            font-size: 12rem;
            font-weight: 900;
            color: rgba(255, 255, 255, 0.03);
            z-index: 0;
            user-select: none;
            text-transform: uppercase;
        }

        .container {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            padding: 50px 40px;
            width: 400px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 25px 50px rgba(0,0,0,0.5);
            z-index: 1;
            text-align: center;
        }

        .container h2 {
            font-size: 2rem;
            font-weight: 900;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .container p.subtitle {
            font-size: 0.85rem;
            margin-bottom: 30px;
            opacity: 0.6;
        }

        input {
            width: 100%;
            padding: 15px;
            margin-bottom: 15px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            color: white;
            outline: none;
            transition: 0.3s;
        }

        input:focus {
            border-color: var(--primary-red);
            background: rgba(255, 255, 255, 0.15);
        }

        button {
            width: 100%;
            padding: 15px;
            background: var(--primary-red);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            font-size: 1rem;
            text-transform: uppercase;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }

        button:hover {
            background: #d40032;
            box-shadow: 0 0 20px rgba(255, 0, 60, 0.4);
            transform: translateY(-2px);
        }

        .message {
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 0.85rem;
        }
        .success { background: rgba(40, 167, 69, 0.2); color: #28a745; border: 1px solid #28a745; }
        .error { background: rgba(220, 53, 69, 0.2); color: #dc3545; border: 1px solid #dc3545; }

        .footer-link {
            margin-top: 25px;
            font-size: 0.85rem;
            opacity: 0.8;
        }

        .footer-link a {
            color: var(--primary-red);
            text-decoration: none;
            font-weight: bold;
        }

        .footer-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="bg-text">JUST DO IT</div>

    <div class="container">
        <h2>Join the Club</h2>
        <p class="subtitle">Create your SoleSphere Member profile.</p>

        <?php if($msg != ""): ?>
            <div class="message <?php echo $msg_type; ?>">
                <?php echo $msg; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="fullname" placeholder="Full Name" required>
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="register">Create Account</button>
        </form>

        <p class="footer-link">Already a member? <a href="index.php">Sign In.</a></p>
    </div>

</body>
</html>