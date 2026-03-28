<?php
session_start();


/* =========================
   PRODUCTS DATA (Jordan + others)
   ========================= */
$products = [
   1 => [
        "name" => "Air Jordan 1 Mid",
        "price" => 7345,
        "images" => ["images/jormid1.avif"]
    ],
    2 => [
        "name" => "Air Jordan 4 RM",
        "price" => 8295,
        "images" => ["images/flight.avif"]
    ],
    3 => [
        "name" => "Air Jordan 11 Retro Low",
        "price" => 10295,
        "images" => ["images/mvp.avif"]
    ],
    4 => [
        "name" => "Jordan Stadium 90",
        "price" => 7895,
        "images" => ["images/jor90.avif"]
    ],
    5 => [
        "name" => "Jordan Spizike Low",
        "price" => 8895,
        "images" => ["images/spilow.avif"]
    ],

    // Lifestyle products from original list (6 to 10)
    91 => [
        "name" => "Nike Air Force 1 '07",
        "price" => 5495,
        "images" => ["images/NAF107.avif"]
    ],
    92 => [
        "name" => "Nike Air Max 90",
        "price" => 6895,
        "images" => ["images/max90.avif"]
    ],
    93 => [
        "name" => "Nike Air Max 270",
        "price" => 8395,
        "images" => ["images/max270.avif"]
    ],
    94 => [
        "name" => "Air Jordan 1 Low",
        "price" => 6195,
        "images" => ["images/low1.avif"]
    ],
    95 => [
        "name" => "Nike Dunk Low Retro",
        "price" => 5495,
        "images" => ["images/dunklow.avif"]
    ],

    // Other detailed products (11 to 15) from your detailed products list
    11 => [
        "name" => "Nike SB PS8",
        "price" => 9895,
        "images" => [
            "images/SB.avif",
            "images/sideSB.avif",
            "images/topSB.avif"
        ]
    ],

    12 => [
        "name" => "Nike Gato LV8",
        "price" => 5806,
        "images" => [
            "images/GatoLV8.avif",
            "images/sidegato.avif",
            "images/topgato.avif"
        ]
    ],

    13 => [
        "name" => "Nike Vomero 18",
        "price" => 7895,
        "images" => [
            "images/Vomero18.avif",
            "images/sidevomero.avif",
            "images/topvomero.avif"
        ]
    ],

    14 => [
        "name" => "Nike Air Force 1 '07 LV8",
        "price" => 5295,
        "images" => [
            "images/AIRFORCE1'07LV8.avif",
            "images/sideAF.avif",
            "images/topAF.avif"
        ]
    ],

    15 => [
        "name" => "Nike Dunk Low Retro",
        "price" => 9895,
        "images" => [
            "images/dunking.avif",
            "images/dunk2.avif",
            "images/dunk3.avif"
        ]
    ],
    101 => [
        "name" => "Nike Pegasus 41",
        "price" => 7345,
        "images" => ["images/pega41.avif"],
        "description" => "Road Running Shoes",
    ],
    102 => [
        "name" => "Nike Air Zoom Vomero 17",
        "price" => 8895,
        "images" => ["images/vomero5.avif"],
        "description" => "Men's Road Running Shoes",
    ],
    103 => [
        "name" => "Nike ZoomX Vaporfly",
        "price" => 13295,
        "images" => ["images/fly6.avif"],
        "description" => "Racing Shoes",
    ],
    104 => [
        "name" => "Nike Invincible 3",
        "price" => 9895,
        "images" => ["images/vomero.avif"],
        "description" => "Men's Road Running Shoes",
        "recycled" => true,
    ],
    105 => [
        "name" => "Nike Air Zoom Alphafly",
        "price" => 14595,
        "images" => ["images/alpha3.avif"],
        "description" => "Marathon Racing Shoes",
    ],
    16 => [
        "name" => 'LeBron XXI "Dragon Pearl"',
        "price" => 10895,
        "images" => ["images/lebron.avif"],
        "description" => "Basketball Shoes"
    ],
    17 => [
        "name" => "Kevin Durant KD17",
        "price" => 8895,
        "images" => ["images/kd.avif"],
        "description" => "Basketball Shoes"
    ],
    18 => [
        "name" => 'Sabrina 2 "Conductor"',
        "price" => 7345,
        "images" => ["images/sab.avif"],
        "description" => "Basketball Shoes"
    ],
    19 => [
        "name" => "Jordan Tatum 2",
        "price" => 6895,
        "images" => ["images/tatum.avif"],
        "description" => "Basketball Shoes"
    ],
    20 => [
        "name" => "Giannis Freak 6",
        "price" => 7895,
        "images" => ["images/gian.avif"],
        "description" => "Basketball Shoes",
        "promo" => "Just In"
    ],
     21 => [
        "name" => "Nike Pegasus 41",
        "price" => 7345,
        "images" => ["images/pega41.avif"],
        "description" => "Road Running Shoes",
    ],
    22 => [
        "name" => "Nike Air Zoom Vomero 17",
        "price" => 8895,
        "images" => ["images/vomero5.avif"],
        "description" => "Men's Road Running Shoes",
    ],
    23 => [
        "name" => "Nike ZoomX Vaporfly",
        "price" => 13295,
        "images" => ["images/fly6.avif"],
        "description" => "Racing Shoes",
    ],
    24 => [
        "name" => "Nike Invincible 3",
        "price" => 9895,
        "images" => ["images/vomero.avif"],
        "description" => "Men's Road Running Shoes",
        "recycled" => true,
    ],
    25 => [
        "name" => "Nike Air Zoom Alphafly",
        "price" => 14595,
        "images" => ["images/alpha3.avif"],
        "description" => "Marathon Racing Shoes",
    ],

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
    36 => [
        "name" => "Mercurial Superfly 10 Elite",
        "price" => 14595,
        "images" => ["images/10.avif"],
        "description" => "Firm-Ground Football Boot",
        "tag" => "Elite Performance"
    ],
    37 => [
        "name" => "Nike Phantom Luna II Elite",
        "price" => 13895,
        "images" => ["images/super.avif"],
        "description" => "Firm-Ground Football Boot"
    ],
    38 => [
        "name" => "Nike Tiempo Legend 10 Elite",
        "price" => 12295,
        "images" => ["images/elite.avif"],
        "description" => "Soft-Ground Football Boot"
    ],
    39 => [
        "name" => "Mercurial Vapor 16 Academy",
        "price" => 4395,
        "images" => ["images/acad.avif"],
        "description" => "Multi-Ground Football Boot"
    ],
    40 => [
        "name" => "Nike Phantom GX II Academy",
        "price" => 4895,
        "images" => ["images/low6.avif"],
        "description" => "Low-Top Football Boot"
    ],
     41 => [
        "name" => "Nike SB Dunk Low Pro",
        "price" => 6195,
        "images" => ["images/lowpro.avif"],
        "description" => "Skate Shoes"
    ],
    42 => [
        "name" => "Nike SB Stefan Janoski OG+",
        "price" => 5295,
        "images" => ["images/og.avif"],
        "description" => "Skate Shoes"
    ],
    43 => [
        "name" => "Nike SB Ishod 2",
        "price" => 5895,
        "images" => ["images/ishod.avif"],
        "description" => "Men's Skate Shoes"
    ],
    44 => [
        "name" => "Nike SB Nyjah 3",
        "price" => 5495,
        "images" => ["images/sb4.avif"],
        "description" => "Skate Shoes"
    ],
    45 => [
        "name" => "Nike SB Blazer Low Pro GT",
        "price" => 4595,
        "images" => ["images/blaze.avif"],
        "description" => "Skate Shoes"
    ],
    46 => [
        "name" => "Nike Vapor Edge Pro 360 2",
        "price" => 7495,
        "images" => ["images/vapor.avif"],
        "description" => "American Football Cleats"
    ],
    47 => [
        "name" => "Nike Alpha Menace Elite 4",
        "price" => 11295,
        "images" => ["images/train.avif"],
        "description" => "Football Cleats"
    ],
    48 => [
        "name" => "Jordan 1 Mid TD",
        "price" => 8595,
        "images" => ["images/1mid.avif"],
        "description" => "American Football Cleats"
    ],
    49 => [
        "name" => "Nike Force Savage Elite 2",
        "price" => 10895,
        "images" => ["images/savage.avif"],
        "description" => "Lineman Cleats"
    ],
    50 => [
        "name" => "Nike Vapor Edge Shark 2",
        "price" => 3895,
        "images" => ["images/shark.avif"],
        "description" => "Youth Football Cleats"
    ],
     51 => [
        "name" => "Air Jordan 1 High G",
        "price" => 9895,
        "images" => ["images/high.avif"],
        "description" => "Golf Shoes"
    ],
    52 => [
        "name" => "Nike Tiger Woods '13",
        "price" => 12895,
        "images" => ["images/tiger.avif"],
        "description" => "Men's Golf Shoes"
    ],
    53 => [
        "name" => "Air Zoom Victory Tour 3",
        "price" => 10295,
        "images" => ["images/victor.avif"],
        "description" => "Golf Shoes"
    ],
    54 => [
        "name" => "Nike Infinity G",
        "price" => 3895,
        "images" => ["images/infinite.avif"],
        "description" => "Waterproof Golf Shoes"
    ],
    55 => [
        "name" => "Nike Roshe G",
        "price" => 4395,
        "images" => ["images/roshe.avif"],
        "description" => "Men's Golf Shoes"
    ],
    56 => [
        "name" => "Nike Dunk Low Unlocked By You",
        "price" => 8295,
        "images" => ["images/dunklow.avif"],
        "description" => "Custom Men's Shoes",
        "custom" => true
    ],
    57 => [
        "name" => "Nike Air Force 1 High By You",
        "price" => 7495,
        "images" => ["images/high1.avif"],
        "description" => "Custom Men's Shoes",
        "custom" => true
    ],
    58 => [
        "name" => "Nike Air Max 90 By You",
        "price" => 8895,
        "images" => ["images/air90.avif"],
        "description" => "Custom Shoes",
        "custom" => true
    ],
    59 => [
        "name" => "Nike Mercurial Vapor 16 By You",
        "price" => 15295,
        "images" => ["images/vapor16.avif"],
        "description" => "Custom Football Boots",
        "custom" => true
    ],
    60 => [
        "name" => "Nike Air Zoom Pegasus 41 By You",
        "price" => 8895,
        "images" => ["images/41.avif"],
        "description" => "Custom Running Shoes",
        "custom" => true
    ],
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
    66 => [
        "name" => "NikeCourt Air Zoom Vapor 11",
        "price" => 9295,
        "images" => ["images/zoom.avif"],
        "description" => "Men's Tennis Shoes",
        "surface_tag" => "Hard Court"
    ],
    67 => [
        "name" => "NikeCourt Air Zoom GP Turbo",
        "price" => 8595,
        "images" => ["images/turbo.avif"],
        "description" => "Naomi Osaka Collection"
    ],
    68 => [
        "name" => "NikeCourt Zoom Vapor Pro 2",
        "price" => 6895,
        "images" => ["images/pro.avif"],
        "description" => "Men's Tennis Shoes",
        "surface_tag" => "All-Court"
    ],
    69 => [
        "name" => "NikeCourt Air Zoom NXT",
        "price" => 7895,
        "images" => ["images/nxt.avif"],
        "description" => "Hard Court Tennis Shoes"
    ],
    70 => [
        "name" => "NikeCourt Lite 4",
        "price" => 3895,
        "images" => ["images/lite4.avif"],
        "description" => "Men's Tennis Shoes"
    ],
    71 => [
        "name" => "Nike Air Zoom Maxfly 2",
        "price" => 9895,
        "images" => ["images/maxfly.avif"],
        "description" => "Track & Field Spikes",
        "event_tag" => "Sprinting"
    ],
    72 => [
        "name" => "Nike Air Zoom Victory 2",
        "price" => 9295,
        "images" => ["images/victory.avif"],
        "description" => "Track & Field Spikes",
        "event_tag" => "Middle Distance"
    ],
    73 => [
        "name" => "Nike Zoom Rival S 9",
        "price" => 3895,
        "images" => ["images/s9.avif"],
        "description" => "Multi-Event Track Spikes"
    ],
    74 => [
        "name" => "Nike ZoomX Dragonfly 2",
        "price" => 8895,
        "images" => ["images/dragon.avif"],
        "description" => "Track & Field Spikes",
        "event_tag" => "Long Distance"
    ],
    75 => [
        "name" => "Nike Zoom Rotational 6",
        "price" => 5295,
        "images" => ["images/ration.avif"],
        "description" => "Shot Put/Discus Shoes",
        "event_tag" => "Throwing Events"
    ],
     76 => [
        "name" => "Nike Victori One",
        "price" => 1595,
        "images" => ["images/one.avif"],
        "description" => "Men's Slides"
    ],
    77 => [
        "name" => "Nike Air Max Cirro",
        "price" => 2495,
        "images" => ["images/cirro.avif"],
        "description" => "Men's Slides"
    ],
    78 => [
        "name" => "Nike Calm Slide",
        "price" => 2695,
        "images" => ["images/calm.avif"],
        "description" => "Men's Slides"
    ],
    79 => [
        "name" => "Nike On Deck",
        "price" => 1195,
        "images" => ["images/deck.avif"],
        "description" => "Flip Flops"
    ],
    80 => [
        "name" => "Nike ACG Air Deschutz+",
        "price" => 4095,
        "images" => ["images/acg.avif"],
        "description" => "Outdoor Sandals"
    ],
    201 => [
        "name" => "Nike SB PS8",
        "price" => 9895,
        "images" => ["images/SB.avif"],
        "description" => "Men's Shoes"
    ],
    202 => [
        "name" => "Nike Gato LV8",
        "price" => 5806,
        "images" => ["images/GatoLV8.avif"],
        "description" => "Men's Shoes",
        "discount" => "30% off"
    ],
    203 => [
        "name" => "Nike Vomero 18",
        "price" => 7895,
        "images" => ["images/Vomero18.avif"],
        "description" => "Women's Road Running Shoes"
    ],
    204 => [
        "name" => "Nike Air Force 1'07 LV8",
        "price" => 5295,
        "images" => ["images/AIRFORCE1'07LV8.avif"],
        "description" => "Men's Shoes"
    ],
    205 => [
        "name" => "Nike Dunk Low Retro",
        "price" => 9895,
        "images" => ["images/dunking.avif"],
        "description" => "Men's Shoes"
    ],


];


$isDbProduct = (isset($_GET['db']) && (int)$_GET['db'] === 1);
$id = isset($_GET['id']) ? (int)$_GET['id'] : 101;
$product = null;

if ($isDbProduct) {
    $dbId = $id;
    $dbc = @mysqli_connect("localhost", "root", "", "ourwebsite");
    if ($dbc) {
        $res = mysqli_query($dbc, "SELECT * FROM products WHERE id = $dbId LIMIT 1");
        if ($res && mysqli_num_rows($res) === 1) {
            $row = mysqli_fetch_assoc($res);
            $product = [
                'name' => $row['product_name'],
                'price' => (float)$row['price'],
                'images' => [!empty($row['image']) ? $row['image'] : 'images/bg.png'],
                'description' => $row['category'] ?? 'Premium Collection',
                'stock' => isset($row['stock']) ? (int)$row['stock'] : 0,
                'db_id' => (int)$row['id']
            ];
        }
    }
    if (!$product) { die("Product not found"); }
} else {
    if (!isset($products[$id])) die("Product not found");
    $product = $products[$id];
}

/* =========================
   REVIEW LOGIC (No changes to functionality)
   ========================= */
   
if (!isset($_SESSION['reviews'][$id])) {
    $_SESSION['reviews'][$id] = []; 
}
$conn = mysqli_connect("localhost", "root", "", "ourwebsite");

if (isset($_POST['submit_review'])) {
    $rating = (int)$_POST['rating'];
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);
    
    // Siguraduha nga kini nga mga variables nakuha gikan sa taas
    $prod_id = (int)$id; 
    $prod_name = mysqli_real_escape_string($conn, $product['name']);
    
    // Check user session
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;
    $date = date("Y-m-d H:i:s");

    // 1. SAVE TO DATABASE - Gi-fix ang variable names
    $sql = "INSERT INTO reviews (user_id, product_id, product_name, rating, comment, status, created_at) 
            VALUES ($user_id, $prod_id, '$prod_name', $rating, '$comment', 'Pending', '$date')";
    
    if(mysqli_query($conn, $sql)) {
        echo "<script>alert('Review submitted to database! Waiting for approval.');</script>";
    } else {
        // Kani makatabang nimo kung ngano nag error (e.g. missing column)
        echo "<script>alert('Database Error: " . mysqli_error($conn) . "');</script>";
    }

    // 2. SAVE TO SESSION (Para makita dayon sa current page)
    if (!isset($_SESSION['reviews'][$id])) { $_SESSION['reviews'][$id] = []; }
    $_SESSION['reviews'][$id][] = [
        "user" => (isset($_SESSION['username']) ? $_SESSION['username'] : "u***" . rand(10, 99)),
        "rating" => $rating,
        "comment" => $comment,
        "date" => $date,
        "image" => "" // Dugangi logic kung gusto ka naay image upload
    ];
}
if (isset($_POST['add_to_bag'])) {
    $size = $_POST['selected_size'] ?? '';
    
    if (empty($size)) {
        echo "<script>alert('Please select a size first!');</script>";
    } else {
        $cart_item = [
            'id' => $isDbProduct ? ('db-'.$product['db_id']) : $id,
            'name' => $product['name'],
            'price' => $product['price'],
            'image' => $product['images'][0],
            'size' => $size,
            'qty' => 1
        ];
        if ($isDbProduct) { $cart_item['db_id'] = $product['db_id']; }

        // I-save sa session cart
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        $_SESSION['cart'][] = $cart_item;
        echo "<script>alert('Added to Bag!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SoleSphere | <?= htmlspecialchars($product['name']) ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <style>
        :root { 
            --shopee-orange: #ee4d2d; 
            --dark-bg: #000000; 
            --card-grey: #121212;
            --border-color: #222;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; }
        body { background-color: var(--dark-bg); color: #fff; padding-bottom: 50px; }

        /* NAVIGATION */
        nav {
            padding: 20px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #000;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .logo { font-weight: 900; font-size: 22px; text-transform: uppercase; letter-spacing: 1px; }
        .logo span { color: var(--shopee-orange); }
        .back-link { color: #fff; text-decoration: none; font-size: 14px; }

        /* PRODUCT MAIN SECTION */
        .product-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 40px;
            padding: 40px 20px;
        }
        .product-image img { width: 100%; border-radius: 4px; background: #f6f6f6; }
        
        .product-info h3 { color: var(--shopee-orange); font-size: 14px; margin-bottom: 10px; text-transform: uppercase; }
        .product-info h1 { font-size: 36px; margin-bottom: 10px; font-weight: 700; }
        .product-info .price { font-size: 24px; margin-bottom: 30px; font-weight: 500; }

        /* SIZE SELECTION */
        .size-section { margin-bottom: 30px; }
        .size-header { display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 14px; }
        .size-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; }
        .size-btn {
            background: transparent;
            border: 1px solid #333;
            color: #fff;
            padding: 12px;
            text-align: center;
            cursor: pointer;
            border-radius: 4px;
            transition: 0.2s;
        }
        .size-btn:hover { border-color: #fff; }
        .size-btn.active { border-color: var(--shopee-orange); color: var(--shopee-orange); }

        .add-btn {
            width: 100%;
            padding: 18px;
            background: #fff;
            color: #000;
            border: none;
            border-radius: 30px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            margin-bottom: 15px;
        }

        /* RATINGS & REVIEWS SECTION (SHOPEE STYLE) */
        .reviews-container {
            max-width: 1200px;
            margin: 50px auto;
            padding: 20px;
        }
        .section-title { font-size: 20px; margin-bottom: 20px; border-top: 1px solid #222; padding-top: 40px; }

        .rating-summary-box {
            background: #111;
            padding: 30px;
            display: flex;
            align-items: center;
            gap: 40px;
            border-radius: 4px;
            margin-bottom: 30px;
        }
        .avg-rating { text-align: center; }
        .avg-rating h2 { font-size: 30px; color: var(--shopee-orange); }
        .avg-rating .stars-row { color: var(--shopee-orange); font-size: 18px; margin: 5px 0; }
        
        .filter-tags { display: flex; flex-wrap: wrap; gap: 10px; }
        .filter-tag {
            padding: 8px 20px;
            border: 1px solid #333;
            background: #000;
            font-size: 14px;
            cursor: pointer;
        }
        .filter-tag.active { border-color: var(--shopee-orange); color: var(--shopee-orange); }

        /* REVIEW ITEMS */
        .review-card {
            display: flex;
            gap: 15px;
            padding: 25px 0;
            border-bottom: 1px solid #222;
        }
        .user-avatar {
            width: 45px;
            height: 45px;
            background: #222;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #555;
            flex-shrink: 0;
        }
        .review-content .username { font-size: 13px; color: #ccc; margin-bottom: 4px; }
        .review-content .stars { color: var(--shopee-orange); font-size: 12px; margin-bottom: 8px; }
        .review-content .date { font-size: 11px; color: #666; margin-bottom: 12px; }
        .review-content .comment { font-size: 15px; line-height: 1.5; margin-bottom: 15px; }
        .review-img { width: 120px; border: 1px solid #333; border-radius: 4px; }

        /* WRITE REVIEW FORM */
        .write-review {
            background: #111;
            padding: 25px;
            border-radius: 8px;
            margin-bottom: 40px;
        }
        .form-control {
            width: 100%;
            background: #000;
            border: 1px solid #333;
            color: #fff;
            padding: 15px;
            margin: 15px 0;
            border-radius: 4px;
        }
        .post-btn {
            background: var(--shopee-orange);
            color: #fff;
            border: none;
            padding: 12px 30px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
        }
        
        .empty-msg { text-align: center; color: #666; padding: 40px; }
    </style>
</head>
<body>

<nav>
    <div class="logo">SOLE<span>SPHERE</span></div>
 <a href="javascript:history.back()" class="back-btn">
            <i class="fa-solid fa-chevron-left"></i> Back to Shop
        </a>
    </nav>

<div class="product-container">
    <div class="product-image">
        <img src="<?= $product['images'][0] ?>" alt="<?= $product['name'] ?>">
    </div>

   <div class="product-info">
    <h3><?= $product['description'] ?? 'Premium Collection' ?></h3>
    <h1><?= $product['name'] ?></h1>
    <div class="price">₱<?= number_format($product['price']) ?></div>
    <?php if (!empty($product['stock']) || isset($product['db_id'])): ?>
        <div style="margin: 10px 0 20px; color: <?= (isset($product['stock']) && $product['stock'] <= 0) ? '#ff4444' : '#00c853' ?>;">
            <?= isset($product['stock']) ? max(0, (int)$product['stock']) : '0' ?> in stock
        </div>
    <?php endif; ?>

    <form method="POST" id="addToBagForm">
        <div class="size-section">
            <div class="size-header">
                <span>Select Size</span>
                <span style="color: #666; cursor:pointer;">Size Guide</span>
            </div>
            
            <input type="hidden" name="selected_size" id="sizeInput" value="">

            <div class="size-grid">
                <?php $sizes = ["US 7", "US 7.5", "US 8", "US 8.5", "US 9", "US 9.5", "US 10", "US 11", "US 12"]; 
                foreach($sizes as $s): ?>
                    <button type="button" class="size-btn" onclick="selectSize('<?= $s ?>')"><?= $s ?></button>
                <?php endforeach; ?>
            </div>
        </div>

        <button type="submit" name="add_to_bag" class="add-btn">Add to Bag</button>
        <button type="button" class="add-btn" style="background: transparent; border: 1px solid #333; color: #fff;">
            Favourite <i class="fa-regular fa-heart"></i>
        </button>
    </form>
</div>

<div class="reviews-container">
    <h2 class="section-title">Product Ratings</h2>

    <div class="write-review">
        <h4 style="margin-bottom: 10px; font-weight: 400;">Write a Review</h4>
        <form method="POST" enctype="multipart/form-data">
            <select name="rating" class="form-control" style="width: auto;">
                <option value="5">5 Stars - Excellent</option>
                <option value="4">4 Stars - Good</option>
                <option value="3">3 Stars - Fair</option>
                <option value="2">2 Stars - Poor</option>
                <option value="1">1 Star - Terrible</option>
            </select>
            <textarea name="comment" class="form-control" rows="3" placeholder="Share your thoughts about this product..." required></textarea>
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <input type="file" name="review_image" style="font-size: 12px; color: #888;">
                <button type="submit" name="submit_review" class="post-btn">Submit Review</button>    
            </div>
        </form>
    </div>

    <div class="rating-summary-box">
        <div class="avg-rating">
            <h2>4.9 <span style="font-size: 16px; color: #555;">out of 5</span></h2>
            <div class="stars-row">★★★★★</div>
        </div>
        <div class="filter-tags">
            <div class="filter-tag active">All</div>
            <div class="filter-tag">5 Star (<?= count($_SESSION['reviews'][$id]) ?>)</div>
            <div class="filter-tag">4 Star (0)</div>
            <div class="filter-tag">With Comments</div>
            <div class="filter-tag">With Media</div>
        </div>
    </div>

    <div class="review-list">
    <?php 
    // I-fetch ang APPROVED reviews gikan sa database para sa kani nga product
    $prod_id = (int)$id;
    $db_reviews = mysqli_query($conn, "SELECT * FROM reviews WHERE product_id = '$prod_id' AND status = 'Approved' ORDER BY created_at DESC");

    if (mysqli_num_rows($db_reviews) == 0): ?>
        <div class="empty-msg">
            <i class="fa-regular fa-comment-dots" style="font-size: 40px; margin-bottom: 15px; display: block;"></i>
            No approved ratings yet.
        </div>
    <?php else: ?>
        <?php while ($rev = mysqli_fetch_assoc($db_reviews)): ?>
            <div class="review-card">
                <div class="user-avatar"><i class="fa-solid fa-user"></i></div>
                <div class="review-content">
                    <div class="username">User #<?= $rev['user_id'] ?></div>
                    <div class="stars">
                        <?php for($i=0; $i<$rev['rating']; $i++) echo '★'; ?>
                    </div>
                    <div class="date"><?= $rev['created_at'] ?></div>
                    <div class="comment"><?= htmlspecialchars($rev['comment']) ?></div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php endif; ?>
</div>

<script>
    function selectSize(size) {
        // 1. I-update ang value ng hidden input
        document.getElementById('sizeInput').value = size;

        // 2. Visual feedback (yung active class)
        const sizeBtns = document.querySelectorAll('.size-btn');
        sizeBtns.forEach(btn => {
            btn.classList.remove('active');
            if (btn.innerText === size) {
                btn.classList.add('active');
            }
        });
    }

    // Validation bago mag-submit
    document.getElementById('addToBagForm').onsubmit = function() {
        if (document.getElementById('sizeInput').value === "") {
            alert("Please select a size before adding to bag.");
            return false; // Hindi itutuloy ang submit
        }
        return true;
    };
</script>

</body>
</html>
