<?php
$title = "Products - Computer Store";
require_once 'db.php';
require_once 'includes/header.php';

// Optional category filter
$categoryFilter = null;
if (isset($_GET['category']) && $_GET['category'] !== '') {
    $categoryFilter = $_GET['category'];
}

// Build SQL query
if ($categoryFilter) {
    $sql = "SELECT * FROM products WHERE category = ? ORDER BY id DESC";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $categoryFilter);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $sql = "SELECT * FROM products ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);
}
?>

<h2 class="mb-3 text-center">
    <?php echo $categoryFilter ? htmlspecialchars($categoryFilter) . " Products" : "All Products"; ?>
</h2>

<!-- Category pills -->
<div class="mb-4 text-center">
    <div class="d-flex flex-wrap justify-content-center gap-2">
        <a href="products.php" class="btn btn-outline-secondary btn-sm category-pill">All</a>
        <a href="products.php?category=Laptops" class="btn btn-outline-secondary btn-sm category-pill">Laptops</a>
        <a href="products.php?category=Monitors" class="btn btn-outline-secondary btn-sm category-pill">Monitors</a>
        <a href="products.php?category=Keyboards" class="btn btn-outline-secondary btn-sm category-pill">Keyboards</a>
        <a href="products.php?category=Mice" class="btn btn-outline-secondary btn-sm category-pill">Mice</a>
        <a href="products.php?category=Headphones" class="btn btn-outline-secondary btn-sm category-pill">Headphones</a>
        <a href="products.php?category=Storage" class="btn btn-outline-secondary btn-sm category-pill">Storage</a>
        <a href="products.php?category=Printers" class="btn btn-outline-secondary btn-sm category-pill">Printers</a>
    </div>
</div>

<div class="row">

    <?php if (mysqli_num_rows($result) === 0): ?>
        <p class="text-center text-muted">No products found in this category.</p>
    <?php endif; ?>

    <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <div class="col-md-3 mb-4">
            <div class="card product-card h-100">

                <!-- Product Image -->
                <img src="<?php echo htmlspecialchars($row['image']); ?>" 
                     class="card-img-top" 
                     alt="<?php echo htmlspecialchars($row['name']); ?>" 
                     style="height: 210px; object-fit: cover;">

                <div class="card-body d-flex flex-column">

                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h5 class="card-title mb-0">
                            <?php echo htmlspecialchars($row['name']); ?>
                        </h5>

                        <?php if (!empty($row['category'])): ?>
                            <span class="badge product-category-badge ms-2">
                                <?php echo htmlspecialchars($row['category']); ?>
                            </span>
                        <?php endif; ?>
                    </div>

                    <p class="card-text text-muted text-truncate-2 mb-2">
                        <?php echo htmlspecialchars($row['description']); ?>
                    </p>

                    <div class="mt-auto">
                        <h6 class="text-primary fw-bold mb-3">
                            $<?php echo number_format($row['price'], 2); ?>
                        </h6>
                        <a href="add_to_cart.php?id=<?php echo $row['id']; ?>" 
                           class="btn btn-outline-primary w-100">
                            Add to Cart
                        </a>
                    </div>
                </div>

            </div>
        </div>
    <?php endwhile; ?>

</div>

<?php require_once 'includes/footer.php'; ?>
