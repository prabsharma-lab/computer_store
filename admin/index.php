<?php
$adminTitle = "Dashboard";
$activePage = "dashboard";
require 'admin_header.php';
require_once '../db.php';

// Simple counts
$totalProducts = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM products"))[0] ?? 0;
$totalUsers    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM users"))[0] ?? 0;
$totalOrders   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM orders"))[0] ?? 0;
?>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-uppercase text-muted small mb-1">Products</h6>
                <h3 class="fw-bold mb-0"><?php echo $totalProducts; ?></h3>
                <p class="text-muted small mb-0">Total products in the store</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-uppercase text-muted small mb-1">Users</h6>
                <h3 class="fw-bold mb-0"><?php echo $totalUsers; ?></h3>
                <p class="text-muted small mb-0">Registered customers</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-uppercase text-muted small mb-1">Orders</h6>
                <h3 class="fw-bold mb-0"><?php echo $totalOrders; ?></h3>
                <p class="text-muted small mb-0">Total orders placed</p>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white">
        <h6 class="mb-0">Quick Links</h6>
    </div>
    <div class="card-body">
        <a href="products.php" class="btn btn-primary me-2 mb-2">Manage Products</a>
        <a href="orders.php" class="btn btn-outline-secondary me-2 mb-2">View Orders</a>
        <a href="users.php" class="btn btn-outline-secondary mb-2">View Users</a>
    </div>
</div>

<?php require 'admin_footer.php'; ?>
