<?php
// Kini nga logic mo-trigger lang kung i-click ang link nga naay '?action=back'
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
    <title>SoleSphere | Jordan Collection</title>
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
        .category-list a:hover { 
            color: white; 
            padding-left: 8px;
            border-left: 2px solid var(--primary-red);
        }
        .category-list a.active { 
            color: white; 
            font-weight: bold;
            padding-left: 8px;
            border-left: 2px solid var(--primary-red);
        }

        /* 6. PRODUCT GRID */
        .content {
            flex-grow: 1;
        }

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
            display: block;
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
            display: flex;
            align-items: center;
            justify-content: center;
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
        .price { font-weight: 700; margin-top: 10px; font-size: 1.1rem; color: white; }

        /* Floating Badge for Jordan Brand */
        .brand-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: rgba(0,0,0,0.7);
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            z-index: 2;
            border: 1px solid var(--primary-red);
        }

    </style>
</head>
<body>

    <nav>
        <div class="logo">SOLE<span>SPHERE</span></div>
        <div><a href="home.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> Back to Home</a></div>
    </nav>

    <h1 class="page-title">Jordan <span>Collection</span></h1>

    <div class="main-wrapper">
        <div class="sidebar">
            <div class="sidebar-section">
                <h3>Categories</h3>
                <ul class="category-list">
                    <li><a href="lifestyle.php">Lifestyle</a></li>
                    <li><a href="jordan.php" class="active">Jordan</a></li>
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
                <a href="product_details.php?id=1" class="product-item">
                    <span class="brand-badge">Jordan</span>
                    <div class="img-container">
                        <img src="images/jormid1.avif" alt="Jordan 1 Mid" />
                    </div>
                    <div class="product-info">
                        <h3>Air Jordan 1 Mid</h3>
                        <p>Men's Shoes</p>
                        <div class="price">₱7,345</div>
                    </div>
                </a>

                <a href="product_details.php?id=2" class="product-item">
                    <span class="brand-badge">Jordan</span>
                    <div class="img-container">
                        <img src="images/flight.avif" alt="Jordan 4 RM" />
                    </div>
                    <div class="product-info">
                        <h3>Air Jordan 4 RM</h3>
                        <p>Men's Shoes</p>
                        <div class="price">₱8,295</div>
                    </div>
                </a>

                <a href="product_details.php?id=3" class="product-item">
                    <span class="brand-badge">Jordan</span>
                    <div class="img-container">
                        <img src="images/mvp.avif" alt="Jordan 11 Low" />
                    </div>
                    <div class="product-info">
                        <h3>Air Jordan 11 Retro Low</h3>
                        <p>Men's Shoes</p>
                        <div class="price">₱10,295</div>
                    </div>
                </a>

                <a href="product_details.php?id=4" class="product-item">
                    <span class="brand-badge">Jordan</span>
                    <div class="img-container">
                        <img src="images/jor90.avif" alt="Jordan Stadium 90" />
                    </div>
                    <div class="product-info">
                        <h3>Jordan Stadium 90</h3>
                        <p>Men's Shoes</p>
                        <div class="price">₱7,895</div>
                    </div>
                </a>

                <a href="product_details.php?id=5" class="product-item">
                    <span class="brand-badge">Jordan</span>
                    <div class="img-container">
                        <img src="images/spilow.avif" alt="Jordan Spizike Low" />
                    </div>
                    <div class="product-info">
                        <h3>Jordan Spizike Low</h3>
                        <p>Men's Shoes</p>
                        <div class="price">₱8,895</div>
                    </div>
                </a>
            </div>
        </div>
    </div>

</body>
</html>