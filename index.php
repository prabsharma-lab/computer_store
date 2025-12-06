<?php
$title = "Home - Computer Store";
require_once 'db.php';
require_once 'includes/header.php';

// Get 4 random featured products
$sql = "SELECT * FROM products ORDER BY RAND() LIMIT 4";
$result = mysqli_query($conn, $sql);
?>

<!-- Hero Section -->
<div class="p-5 mb-4 hero-gradient rounded-4 shadow-sm">
    <div class="container-fluid py-4">
        <div class="row align-items-center">
            <div class="col-md-7">
                <p class="hero-highlight mb-2">Student Tech Deals</p>
                <h1 class="display-5 fw-bold">Build your perfect setup.</h1>
                <p class="col-md-10 fs-5 mt-3">
                    Laptops, monitors, accessories and more –
                    everything you need for coding, gaming, and assignments in one place.
                </p>
                <a href="products.php" class="btn btn-primary btn-lg mt-3">
                    Shop Now
                </a>
            </div>
            <div class="col-md-5 text-center mt-4 mt-md-0">
                <img src="images/products/laptop_dell_inspiron15.jpg"
                     class="img-fluid rounded-3 shadow-sm"
                     alt="Featured laptop">
            </div>
        </div>
    </div>
</div>

<!-- Categories Row -->
<div class="mb-4 text-center">
    <h2 class="h4 mb-3">Browse by Category</h2>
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

<!-- Featured Products Section -->
<h2 class="mb-4 text-center">Featured Products</h2>

<div class="row">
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

<!-- View All Products Button -->
<div class="text-center mt-3 mb-5">
    <a href="products.php" class="btn btn-primary">
        View All Products
    </a>
</div>

<?php require_once 'includes/footer.php'; ?>
