<?php
session_start();
// 1. DATABASE CONNECTION
$conn = mysqli_connect("localhost", "root", "", "ourwebsite");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['create_staff'])) {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $role = 'staff';
    $stmt = mysqli_prepare($conn, "INSERT INTO users (fullname, username, password, role) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssss", $fullname, $username, $password, $role);
    mysqli_stmt_execute($stmt);
    header("Location: user_management.php?msg=staff_created");
    exit();
}

// 2. DELETE USER LOGIC
if (isset($_GET['delete_id'])) {
    $id = (int)$_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM users WHERE id = $id");
    header("Location: user_management.php?msg=deleted");
    exit();
}

// 3. FETCH ALL USERS
$query = "SELECT * FROM users ORDER BY role ASC, fullname ASC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SoleSphere Admin | User Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <style>
        :root { --orange: #ee4d2d; --bg: #0b0b0b; --card: #1a1a1a; --sidebar-bg: #000; --text: #fff; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text); margin: 0; display: flex; }

        /* SIDEBAR (Consistent with your Orders Page) */
        .sidebar { width: 260px; height: 100vh; background: var(--sidebar-bg); position: fixed; border-right: 1px solid #222; }
        .sidebar h2 { color: var(--orange); padding: 25px; margin: 0; font-size: 22px; font-weight: 900; }
        .sidebar h2 span { color: #fff; font-weight: 300; }
        .nav-label { color: #444; font-size: 10px; padding: 15px 25px 5px; text-transform: uppercase; font-weight: 800; }
        .sidebar a { display: block; padding: 12px 25px; color: #888; text-decoration: none; font-size: 14px; transition: 0.3s; }
        .sidebar a:hover { color: #fff; background: #111; }
        .sidebar a.active { background: #111; color: #fff; border-left: 4px solid var(--orange); }

        /* MAIN CONTENT */
        .main { margin-left: 260px; padding: 40px; width: calc(100% - 260px); }
        .header-flex { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 30px; }
        h1 { font-size: 28px; margin: 0; font-weight: 800; }
        .subtitle { color: #666; font-size: 14px; margin-top: 5px; }

        /* TABLE DESIGN */
        .table-container { background: var(--card); border-radius: 12px; border: 1px solid #222; overflow: hidden; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; color: #555; padding: 18px 20px; border-bottom: 1px solid #222; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; }
        td { padding: 15px 20px; border-bottom: 1px solid #222; font-size: 14px; }
        tr:hover { background: #222; }

        /* AVATAR CIRCLE */
        .user-info { display: flex; align-items: center; gap: 12px; }
        .avatar { width: 35px; height: 35px; background: #333; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--orange); font-weight: bold; border: 1px solid #444; }

        /* ROLE BADGES */
        .badge { padding: 4px 10px; border-radius: 4px; font-size: 11px; font-weight: 800; text-transform: uppercase; }
        .badge-admin { background: rgba(238, 77, 45, 0.1); color: var(--orange); border: 1px solid var(--orange); }
        .badge-user { background: rgba(0, 123, 255, 0.1); color: #007bff; border: 1px solid #007bff; }

        /* ACTIONS */
        .btn-delete { color: #ff4444; text-decoration: none; font-size: 18px; transition: 0.3s; }
        .btn-delete:hover { color: #ff0000; transform: scale(1.1); }
        
        .empty-msg { padding: 40px; text-align: center; color: #555; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>SOLE<span>SPHERE</span></h2>
    
    <div class="nav-section">
        <div class="nav-label">Main</div>
        <a href="index.php" class="<?= ($current_page == 'index.php') ? 'active' : '' ?>">
            <i class="fa-solid fa-chart-line"></i> Sales Analytics
        </a>
    </div>

    <div class="nav-section">
        <div class="nav-label">Operations</div>
        <a href="orders.php" class="<?= ($current_page == 'orders.php') ? 'active' : '' ?>">
            <i class="fa-solid fa-file-invoice"></i> Order Management
        </a>
        <a href="user_management.php" class="<?= ($current_page == 'user_management.php') ? 'active' : '' ?>">
            <i class="fa-solid fa-users-gear"></i> User Management
        </a>
    </div>
    <div class="nav-section">
        <div class="nav-label">Moderation</div>
        <a href="reviews.php"><i class="fa-solid fa-comment-dots"></i> Review Moderation</a>
    </div>


   
</div>
<div class="main">
    <div class="header-flex">
        <div>
            <h1>User Management</h1>
            <p class="subtitle">Manage and monitor registered accounts on the platform.</p>
        </div>
    </div>
    <?php if(isset($_GET['msg']) && $_GET['msg']=='staff_created'): ?>
        <div style="background: rgba(40,167,69,0.2); color:#28a745; padding:10px 20px; border-left:4px solid #28a745; border-radius:8px; margin-bottom:15px;">Staff account created</div>
    <?php endif; ?>
    <div class="table-container" style="margin-bottom:20px; padding:20px;">
        <form method="POST" style="display:grid; grid-template-columns: 1fr 1fr 1fr auto; gap:12px; align-items:end;">
            <div>
                <label style="font-size:12px; color:#888;">Full Name</label>
                <input type="text" name="fullname" required style="width:100%; padding:10px; background:#0f0f0f; border:1px solid #222; border-radius:8px; color:#fff;">
            </div>
            <div>
                <label style="font-size:12px; color:#888;">Username</label>
                <input type="text" name="username" required style="width:100%; padding:10px; background:#0f0f0f; border:1px solid #222; border-radius:8px; color:#fff;">
            </div>
            <div>
                <label style="font-size:12px; color:#888;">Password</label>
                <input type="text" name="password" required style="width:100%; padding:10px; background:#0f0f0f; border:1px solid #222; border-radius:8px; color:#fff;">
            </div>
            <div>
                <button name="create_staff" style="padding:12px 20px; background:#ee4d2d; border:none; color:#fff; border-radius:8px; font-weight:800; cursor:pointer;">Add Staff</button>
            </div>
        </form>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>User Profile</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Password (Hashed/Raw)</th>
                    <th style="text-align: center;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if(mysqli_num_rows($result) > 0): ?>
                    <?php while($user = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td>
                            <div class="user-info">
                                <div class="avatar"><?= strtoupper(substr($user['fullname'], 0, 1)) ?></div>
                                <strong><?= htmlspecialchars($user['fullname']) ?></strong>
                            </div>
                        </td>
                        <td style="color: #aaa;"><?= htmlspecialchars($user['username']) ?></td>
                        <td>
                            <span class="badge <?= ($user['role'] == 'admin') ? 'badge-admin' : 'badge-user' ?>">
                                <?= $user['role'] ?>
                            </span>
                        </td>
                        <td style="font-family: monospace; color: #555;">••••••••</td>
                        <td style="text-align: center;">
                            <?php if($user['role'] != 'admin'): // Safety: Don't let admins delete other admins easily ?>
                                <a href="user_management.php?delete_id=<?= $user['id'] ?>" 
                                   class="btn-delete" 
                                   onclick="return confirm('Sigurado ka i-delete ni nimo?')">
                                    <i class="fa-solid fa-trash-can"></i>
                                </a>
                            <?php else: ?>
                                <i class="fa-solid fa-lock" style="color: #333;"></i>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="empty-msg">Walay nakit-an nga users sa database.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
