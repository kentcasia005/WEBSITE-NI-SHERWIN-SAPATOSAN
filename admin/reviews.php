<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "ourwebsite");

if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }

// UPDATE STATUS LOGIC
if (isset($_POST['update_review'])) {
    $review_id = (int)$_POST['review_id'];
    $new_status = mysqli_real_escape_string($conn, $_POST['status']);
    mysqli_query($conn, "UPDATE reviews SET status = '$new_status' WHERE id = $review_id");
    header("Location: reviews.php?msg=updated");
    exit();
}

// FETCH ALL REVIEWS
$query = "SELECT r.*, u.username 
          FROM reviews r 
          LEFT JOIN users u ON r.user_id = u.id 
          ORDER BY r.created_at DESC";
$result = mysqli_query($conn, $query);
$current_page = basename($_SERVER['PHP_SELF']); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SoleSphere Admin | Review Moderation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap');
        :root { --orange: #ee4d2d; --bg: #0b0b0b; --card: #161616; --sidebar-bg: #000; --text: #eee; --border: #222; }
        
        body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text); margin: 0; display: flex; }

        /* SIDEBAR */
        .sidebar { width: 260px; height: 100vh; background: var(--sidebar-bg); position: fixed; border-right: 1px solid var(--border); overflow-y: auto; }
        .sidebar h2 { color: var(--orange); padding: 25px; margin: 0; font-size: 22px; font-weight: 900; letter-spacing: -1px; }
        .sidebar h2 span { color: #fff; font-weight: 300; }
        .nav-label { color: #444; font-size: 10px; padding: 20px 25px 5px; text-transform: uppercase; font-weight: 800; letter-spacing: 1px; }
        .sidebar a { display: flex; align-items: center; gap: 12px; padding: 12px 25px; color: #888; text-decoration: none; font-size: 14px; transition: 0.3s; }
        .sidebar a i { width: 20px; }
        .sidebar a:hover { color: #fff; background: #111; }
        .sidebar a.active { background: #111; color: #fff; border-left: 4px solid var(--orange); }

        /* MAIN CONTENT AREA */
        .main-content { margin-left: 260px; padding: 40px; width: 100%; min-height: 100vh; box-sizing: border-box; }
        .header-section { margin-bottom: 30px; }
        h1 { font-size: 28px; margin: 0; font-weight: 800; }
        .subtitle { color: #666; font-size: 14px; margin-top: 5px; }

        /* TABLE STYLING */
        .table-container { background: var(--card); border-radius: 12px; border: 1px solid var(--border); overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; color: #555; padding: 18px 20px; border-bottom: 1px solid var(--border); font-size: 11px; text-transform: uppercase; letter-spacing: 1px; background: #111; }
        td { padding: 20px; border-bottom: 1px solid var(--border); font-size: 14px; vertical-align: middle; }
        tr:hover { background: #1d1d1d; }

        /* REVIEWS DECOR */
        .prod-tag { background: #222; color: var(--orange); padding: 3px 8px; border-radius: 4px; font-size: 10px; font-weight: bold; text-transform: uppercase; display: inline-block; margin-top: 5px; }
        .stars { color: #ffc107; font-size: 12px; margin-bottom: 5px; letter-spacing: 2px; }
        .comment { color: #bbb; font-style: italic; font-size: 13px; line-height: 1.5; }

        /* STATUS BADGES */
        .badge { padding: 5px 10px; border-radius: 6px; font-size: 10px; font-weight: 800; text-transform: uppercase; display: inline-block; }
        .badge-pending { background: rgba(255, 193, 7, 0.1); color: #ffc107; border: 1px solid rgba(255, 193, 7, 0.3); }
        .badge-approved { background: rgba(40, 167, 69, 0.1); color: #28a745; border: 1px solid rgba(40, 167, 69, 0.3); }
        .badge-hidden { background: rgba(220, 53, 69, 0.1); color: #dc3545; border: 1px solid rgba(220, 53, 69, 0.3); }

        /* FORM ELEMENTS */
        select { background: #000; color: #fff; border: 1px solid #333; padding: 8px; border-radius: 6px; font-size: 12px; outline: none; }
        .btn-save { background: var(--orange); border: none; color: #fff; padding: 8px 15px; border-radius: 6px; cursor: pointer; font-size: 11px; font-weight: bold; transition: 0.2s; }
        .btn-save:hover { background: #d43f21; transform: translateY(-1px); }

        .success-msg { background: rgba(40, 167, 69, 0.2); color: #28a745; padding: 10px 20px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #28a745; font-size: 14px; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>SOLE<span>SPHERE</span></h2>
        
        <div class="nav-label">Main</div>
        <a href="index.php" class="<?= ($current_page == 'index.php') ? 'active' : '' ?>">
            <i class="fa-solid fa-chart-line"></i> Sales Analytics
        </a>

        <div class="nav-label">Operations</div>
        <a href="orders.php" class="<?= ($current_page == 'orders.php') ? 'active' : '' ?>">
            <i class="fa-solid fa-file-invoice"></i> Order Management
        </a>
        <a href="user_management.php" class="<?= ($current_page == 'user_management.php') ? 'active' : '' ?>">
            <i class="fa-solid fa-users-gear"></i> User Management
        </a>

        <div class="nav-label">Moderation</div>
        <a href="reviews.php" class="active">
            <i class="fa-solid fa-comment-dots"></i> Review Moderation
        </a>
    </div>

    <div class="main-content">
        <div class="header-section">
            <h1>Review Moderation</h1>
            <p class="subtitle">Check and manage customer feedback for your products.</p>
        </div>

        <?php if(isset($_GET['msg']) && $_GET['msg'] == 'updated'): ?>
            <div class="success-msg"><i class="fa-solid fa-circle-check"></i> Review status updated successfully!</div>
        <?php endif; ?>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th width="250">Customer & Product</th>
                        <th>Rating & Comment</th>
                        <th width="120">Status</th>
                        <th width="200">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <?php while($rev = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td>
                                <strong style="color: #fff; font-size: 15px;">
                                    <?= (!empty($rev['username'])) ? htmlspecialchars($rev['username']) : 'Guest Customer'; ?>
                                </strong><br>
                                <span class="prod-tag">
                                    <?= htmlspecialchars($rev['product_name'] ?? 'Unknown Product'); ?>
                                </span>
                            </td>
                            <td>
                                <div class="stars">
                                    <?php for($i=1; $i<=5; $i++) echo ($i <= $rev['rating']) ? '★' : '☆'; ?>
                                </div>
                                <div class="comment">"<?= htmlspecialchars($rev['comment']) ?>"</div>
                            </td>
                            <td>
                                <span class="badge badge-<?= strtolower($rev['status']) ?>"><?= $rev['status'] ?></span>
                            </td>
                            <td>
                                <form method="POST" style="display:flex; gap: 8px; align-items: center;">
                                    <input type="hidden" name="review_id" value="<?= $rev['id'] ?>">
                                    <select name="status">
                                        <option value="Pending" <?= $rev['status']=='Pending'?'selected':'' ?>>Pending</option>
                                        <option value="Approved" <?= $rev['status']=='Approved'?'selected':'' ?>>Approve</option>
                                        <option value="Hidden" <?= $rev['status']=='Hidden'?'selected':'' ?>>Hide</option>
                                    </select>
                                    <button type="submit" name="update_review" class="btn-save">Save</button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align:center; padding: 80px; color: #555;">
                                <i class="fa-solid fa-comment-slash" style="font-size: 40px; margin-bottom: 15px; display: block;"></i>
                                Walay reviews nga nakit-an sa database.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div> </body>
</html>