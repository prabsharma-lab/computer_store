<?php
$adminTitle = "Add Product";
$activePage = "products";
require 'admin_header.php';
require_once '../db.php';

$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price       = floatval($_POST['price'] ?? 0);
    $category    = trim($_POST['category'] ?? '');
    $stock       = intval($_POST['stock'] ?? 0);
    $image       = trim($_POST['image'] ?? '');  // relative path e.g. images/products/laptop_hp_pavilion14.jpg

    if ($name === '')        $errors[] = "Name is required.";
    if ($price <= 0)         $errors[] = "Price must be greater than 0.";
    if ($category === '')    $errors[] = "Category is required.";
    if ($image === '')       $errors[] = "Image path is required (e.g. images/products/xxx.jpg).";

    if (empty($errors)) {
        $stmt = mysqli_prepare($conn,
            "INSERT INTO products (name, description, price, image, category, stock) 
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, "ssdssi",
            $name, $description, $price, $image, $category, $stock
        );

        if (mysqli_stmt_execute($stmt)) {
            $success = "Product added successfully.";
        } else {
            $errors[] = "Database error: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    }
}
?>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Add New Product</h5>
            </div>
            <div class="card-body">

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $e): ?>
                                <li><?php echo htmlspecialchars($e); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <?php echo htmlspecialchars($success); ?>
                        <a href="products.php" class="ms-2">Back to products</a>
                    </div>
                <?php endif; ?>

                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control"
                               value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"><?php
                            echo htmlspecialchars($_POST['description'] ?? '');
                        ?></textarea>
                    </div>

                    <div class="row">
                        <div class="mb-3 col-md-4">
                            <label class="form-label">Price ($)</label>
                            <input type="number" step="0.01" min="0" name="price"
                                   class="form-control"
                                   value="<?php echo htmlspecialchars($_POST['price'] ?? ''); ?>" required>
                        </div>

                        <div class="mb-3 col-md-4">
                            <label class="form-label">Stock</label>
                            <input type="number" min="0" name="stock" class="form-control"
                                   value="<?php echo htmlspecialchars($_POST['stock'] ?? '0'); ?>">
                        </div>

                        <div class="mb-3 col-md-4">
                            <label class="form-label">Category</label>
                            <input type="text" name="category"
                                   class="form-control"
                                   placeholder="Laptops / Monitors / Accessories..."
                                   value="<?php echo htmlspecialchars($_POST['category'] ?? ''); ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Image path</label>
                        <input type="text" name="image" class="form-control"
                               placeholder="images/products/your_image.jpg"
                               value="<?php echo htmlspecialchars($_POST['image'] ?? ''); ?>" required>
                        <div class="form-text">
                            Tip: put your jpg/png file in <code>/images/products/</code> and enter the path here.
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Save Product</button>
                    <a href="products.php" class="btn btn-link">Cancel</a>
                </form>

            </div>
        </div>
    </div>
</div>

<?php require 'admin_footer.php'; ?>
