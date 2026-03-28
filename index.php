<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "ourwebsite");

// Include Composer autoloader
require __DIR__ . '/vendor/autoload.php';
use GuzzleHttp\Client;

// API connection for about section
$about_data = [];
try {
    $client = new Client();
    $response = $client->request('GET', 'https://jsonplaceholder.typicode.com/posts/1');
    $about_data = json_decode($response->getBody(), true);
} catch (\Exception $e) {
    $about_data = ['title' => 'Welcome to SoleSphere', 'body' => 'Your premier sport shopping destination'];
}

$error_msg = "";
if(isset($_POST['login'])){
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = $_POST['password'];

    // Gi-apil nato ang 'role' sa SELECT query
    $query = "SELECT * FROM users WHERE username='$user'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);
        
        // Verify password against hash
        if(password_verify($pass, $row['password'])){
            // I-save ang data sa Session
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];

            if($row['role'] == 'admin'){
                header("Location: admin/index.php");
            } elseif ($row['role'] == 'staff') {
                header("Location: staff/index.php");
            } else {
                header("Location: home.php");
            }
            exit();
        } else {
            $error_msg = "Invalid Username or Password!";
        }
    } else {
        $error_msg = "Invalid Username or Password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SoleSphere | Sport Shopping Store</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;700;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-red: #ff003c;
            --dark-bg: #0f0f0f;
            --gradient: linear-gradient(135deg, #0f0f0f 30%, #450101 100%);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }

        html, body {
            height: 100%;
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            background-color: #1a1a1a;
            color: white;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
        }

        /* NAVIGATION BAR */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 8%;
            background: rgba(0,0,0,0.3);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            backdrop-filter: blur(10px);
        }

        .logo { font-weight: 900; font-size: 1.5rem; letter-spacing: 2px; }
        .logo span { color: var(--primary-red); }

        .nav-links { list-style: none; display: flex; gap: 30px; }
        .nav-links a { text-decoration: none; color: white; font-size: 0.9rem; font-weight: 500; text-transform: uppercase; transition: 0.3s; }
        .nav-links a:hover { color: var(--primary-red); }

        /* LOGIN BUTTON TOP-RIGHT */
        .btn-login {
            border: 2px solid var(--primary-red);
            padding: 8px 25px;
            border-radius: 20px;
            color: white;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
            background: transparent;
            cursor: pointer;
        }
        .btn-login:hover { background: var(--primary-red); box-shadow: 0 0 15px var(--primary-red); }

        /* HERO SECTION */
        .hero {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 8%;
            height: 100vh;
            margin-top: 80px;
            position: relative;
        }

        .hero-text h1 { font-size: 6rem; line-height: 1; font-weight: 900; text-transform: uppercase; }
        .hero-text h2 { font-size: 2rem; color: var(--primary-red); margin-bottom: 20px; }
        .hero-text p { max-width: 450px; font-size: 0.9rem; opacity: 0.7; margin-bottom: 30px; }

        .btn-shop {
            background: var(--primary-red);
            color: white;
            padding: 15px 40px;
            text-decoration: none;
            border-radius: 30px;
            font-weight: bold;
            display: inline-block;
        }

        /* SHOE IMAGE (CENTERED LIKE THE IMAGE) */
        .shoe-img {
            position: absolute;
            right: 10%;
            width: 50%;
            transform: rotate(-15deg);
            filter: drop-shadow(0 20px 50px rgba(0,0,0,0.5));
        }

        /* LOGIN MODAL (Mao ni ang mo-gawas ig click) */
        .modal-overlay {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.85);
            backdrop-filter: blur(8px);
            display: <?php echo ($error_msg != "") ? "flex" : "none"; ?>; /* Auto-show if error */
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .login-card {
            background: #1a1a1a;
            padding: 40px;
            width: 380px;
            border-radius: 15px;
            border-top: 5px solid var(--primary-red);
            position: relative;
            text-align: center;
        }

        .login-card h3 { margin-bottom: 25px; font-size: 1.8rem; }
        .login-card input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            background: #252525;
            border: 1px solid #333;
            color: white;
            outline: none;
            border-radius: 5px;
        }

        .login-card button {
            width: 100%;
            padding: 12px;
            background: var(--primary-red);
            border: none;
            color: white;
            font-weight: bold;
            cursor: pointer;
            border-radius: 5px;
        }

        .close-modal {
            position: absolute;
            top: 15px; right: 15px;
            cursor: pointer;
            font-size: 1.2rem;
            color: #666;
        }

        .signup-link { margin-top: 15px; font-size: 0.8rem; }
        .signup-link a { color: var(--primary-red); text-decoration: none; }
    </style>
</head>
<body>

    <nav>
        <div class="logo">SOLE<span>SPHERE</span></div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#service">Service</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
        <button class="btn-login" onclick="openLogin()">LOGIN</button>
    </nav>

    <div class="hero">
        <div class="hero-text">
            <h1>SPORT</h1>
            <h2>SHOPPING STORE</h2>
            <p>Experience premium comfort and performance with SoleSphere. The new season of elite footwear is officially here.</p>
            <a href="#" class="btn-shop">SHOP NOW</a>
        </div>
        
        <img src="images/bg.png" class="shoe-img" alt="Shoe">
    </div>

    <!-- ABOUT SECTION -->
    <section id="about" class="section">
        <div class="container">
            <h2 class="section-title">ABOUT <span>SOLESPHERE</span></h2>
            <div class="about-content">
                <div class="about-text">
                    <p>Welcome to SoleSphere, your premier destination for premium sportswear and athletic footwear. Founded with a passion for excellence, we bring you the latest and greatest in sports fashion.</p>
                    <p>Our mission is to provide athletes and sports enthusiasts with top-quality footwear that combines performance, style, and innovation. From running to basketball, training to lifestyle, we've got you covered.</p>
                    <div class="stats">
                        <div class="stat">
                            <h3>10K+</h3>
                            <p>Happy Customers</p>
                        </div>
                        <div class="stat">
                            <h3>500+</h3>
                            <p>Products</p>
                        </div>
                        <div class="stat">
                            <h3>50+</h3>
                            <p>Brands</p>
                        </div>
                    </div>
                </div>
                <div class="about-image">
                    <img src="images/bg.png" alt="About SoleSphere">
                </div>
            </div>
        </div>
    </section>

    <!-- SERVICE SECTION -->
    <section id="service" class="section dark-section">
        <div class="container">
            <h2 class="section-title">OUR <span>SERVICES</span></h2>
            <div class="services-grid">
                <div class="service-card">
                    <i class="fa-solid fa-truck"></i>
                    <h3>Fast Delivery</h3>
                    <p>Quick and reliable delivery to your doorstep within 2-3 business days.</p>
                </div>
                <div class="service-card">
                    <i class="fa-solid fa-shield-halved"></i>
                    <h3>Secure Payment</h3>
                    <p>Safe and secure payment methods with cash on delivery option.</p>
                </div>
                <div class="service-card">
                    <i class="fa-solid fa-rotate-left"></i>
                    <h3>Easy Returns</h3>
                    <p>30-day return policy for your peace of mind.</p>
                </div>
                <div class="service-card">
                    <i class="fa-solid fa-headset"></i>
                    <h3>24/7 Support</h3>
                    <p>Round-the-clock customer support for all your queries.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CONTACT SECTION -->
    <section id="contact" class="section">
        <div class="container">
            <h2 class="section-title">GET IN <span>TOUCH</span></h2>
            <div class="contact-content">
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fa-solid fa-location-dot"></i>
                        <div>
                            <h4>Address</h4>
                            <p>123 Sports Avenue, Cebu City, Philippines</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fa-solid fa-phone"></i>
                        <div>
                            <h4>Phone</h4>
                            <p>+63 912 345 6789</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fa-solid fa-envelope"></i>
                        <div>
                            <h4>Email</h4>
                            <p>info@solesphere.com</p>
                        </div>
                    </div>
                </div>
                <div class="contact-form">
                    <form>
                        <input type="text" placeholder="Your Name" required>
                        <input type="email" placeholder="Your Email" required>
                        <textarea placeholder="Your Message" rows="5" required></textarea>
                        <button type="submit" class="btn-submit">SEND MESSAGE</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <style>
        /* SECTIONS */
        .section {
            padding: 450px 0 80px 0;
            position: relative;
        }

        .dark-section {
            background: rgba(0, 0, 0, 0.3);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            font-weight: 900;
            margin-bottom: 50px;
            text-transform: uppercase;
        }

        .section-title span {
            color: var(--primary-red);
        }

        /* ABOUT SECTION */
        .about-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .about-text p {
            font-size: 1.1rem;
            line-height: 1.8;
            margin-bottom: 20px;
            color: rgba(255, 255, 255, 0.8);
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            margin-top: 40px;
        }

        .stat {
            text-align: center;
            padding: 20px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .stat h3 {
            font-size: 2rem;
            color: var(--primary-red);
            margin-bottom: 10px;
        }

        .stat p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.9rem;
        }

        .about-image img {
            width: 100%;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        /* SERVICES SECTION */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }

        .service-card {
            background: rgba(255, 255, 255, 0.05);
            padding: 40px 30px;
            border-radius: 15px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: 0.3s;
        }

        .service-card:hover {
            transform: translateY(-10px);
            border-color: var(--primary-red);
            box-shadow: 0 20px 40px rgba(255, 0, 60, 0.2);
        }

        .service-card i {
            font-size: 3rem;
            color: var(--primary-red);
            margin-bottom: 20px;
        }

        .service-card h3 {
            font-size: 1.3rem;
            margin-bottom: 15px;
            text-transform: uppercase;
        }

        .service-card p {
            color: rgba(255, 255, 255, 0.7);
            line-height: 1.6;
        }

        /* CONTACT SECTION */
        .contact-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        .contact-item i {
            font-size: 1.5rem;
            color: var(--primary-red);
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
        }

        .contact-item h4 {
            font-size: 1.1rem;
            margin-bottom: 5px;
        }

        .contact-item p {
            color: rgba(255, 255, 255, 0.7);
        }

        .contact-form {
            background: rgba(255, 255, 255, 0.05);
            padding: 40px;
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .contact-form input,
        .contact-form textarea {
            width: 100%;
            padding: 15px;
            margin-bottom: 20px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            color: white;
            font-family: inherit;
        }

        .contact-form input::placeholder,
        .contact-form textarea::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        .btn-submit {
            width: 100%;
            padding: 15px;
            background: var(--primary-red);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            text-transform: uppercase;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-submit:hover {
            background: white;
            color: var(--primary-red);
            transform: translateY(-2px);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .about-content,
            .contact-content {
                grid-template-columns: 1fr;
            }
            
            .stats {
                grid-template-columns: 1fr;
            }
            
            .services-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="modal-overlay" id="loginModal">
        <div class="login-card">
            <span class="close-modal" onclick="closeLogin()">&times;</span>
            <h3>Member Login</h3>
            
            <?php if($error_msg != ""): ?>
                <p style="color: #ff4d4d; font-size: 0.8rem; margin-bottom: 10px;"><?php echo $error_msg; ?></p>
            <?php endif; ?>

            <form method="POST">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="login">SIGN IN</button>
            </form>
            <div class="signup-link">
                Don't have an account? <a href="signup.php">Sign Up Here</a>
            </div>
        </div>
    </div>

    <script>
        function openLogin() {
            document.getElementById('loginModal').style.display = 'flex';
        }

        function closeLogin() {
            document.getElementById('loginModal').style.display = 'none';
        }

        // Isira ang modal kung mo-click sa gawas sa box
        window.onclick = function(event) {
            let modal = document.getElementById('loginModal');
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    </script>

</body>
</html>
