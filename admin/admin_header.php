<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect non-admin users
if (!isset($_SESSION['user_id']) || $_SESSION['is_admin'] != 1) {
    header("Location: ../login.php");
    exit;
}

$adminTitle = $adminTitle ?? "Admin Panel";
$activePage = $activePage ?? "";
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Local Bootstrap CSS -->
    <link rel="stylesheet" href="/computer_store/css/bootstrap.min.css">

    <title><?php echo $adminTitle; ?> - Admin</title>

    <style>
        body {
            background: #f5f6fa;
        }

        .sidebar {
            width: 240px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #343a40;
            padding-top: 20px;
        }

        .sidebar a {
            color: #dcdcdc;
            padding: 12px 20px;
            display: block;
            font-size: 15px;
            text-decoration: none;
        }

        .sidebar a:hover,
        .sidebar .active {
            background: #495057;
            color: #fff;
        }

        .content-container {
            margin-left: 240px;
            padding: 25px;
        }

        .topbar {
            margin-left: 240px;
            background: #fff;
            padding: 14px 22px;
            border-bottom: 1px solid #ddd;
        }
    </style>
</head>

<body>

<!-- Sidebar -->
<div class="sidebar">
    <h4 class="text-light text-center mb-4">Admin Panel</h4>

    <a href="index.php" class="<?php echo ($activePage === 'dashboard') ? 'active' : ''; ?>">
        🏠 Dashboard
    </a>

    <a href="products.php" class="<?php echo ($activePage === 'products') ? 'active' : ''; ?>">
        🛒 Manage Products
    </a>

    <a href="users.php" class="<?php echo ($activePage === 'users') ? 'active' : ''; ?>">
        👥 Users
    </a>

    <a href="orders.php" class="<?php echo ($activePage === 'orders') ? 'active' : ''; ?>">
        📦 Orders
    </a>

    <a href="../logout.php" class="mt-4">
        🚪 Logout
    </a>
</div>

<!-- Top Navigation Bar -->
<div class="topbar">
    <h5 class="mb-0"><?php echo $adminTitle; ?></h5>
</div>

<!-- Page Content Wrapper -->
<div class="content-container">
