<?php
// admin/product_add.php

require_once '../db.php';
require_once 'admin_auth.php';

$errors = [];
$name = $description = $category = $image = '';
$price = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category    = trim($_POST['category'] ?? '');
    $image       = trim($_POST['image'] ?? '');
    $price       = trim($_POST['price'] ?? '');

    if ($name === '')        $errors[] = "Name is required.";
    if ($price === '' || !is_numeric($price)) $errors[] = "Valid price is required.";
    if ($category === '')    $errors[] = "Category is required.";

    if (empty($errors)) {
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO products (name, description, price, image, category) VALUES (?, ?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, "ssdss", $name, $description, $price, $image, $category);
        if (mysqli_stmt_execute($stmt)) {
            header("Location: products.php?msg=added");
            exit;
        } else {
            $errors[] = "Error adding product: " . mysqli_error($conn);
        }
    }
}

$title = "Add Product";
require_once '../includes/header.php';
?>

<h1 class="h3 mb-3">Add New Product</h1>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
        <?php foreach ($errors as $e): ?>
            <li><?php echo htmlspecialchars($e); ?></li>
        <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" class="card shadow-sm p-3">
    <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control"
               value="<?php echo htmlspecialchars($name); ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3"><?php
            echo htmlspecialchars($description);
        ?></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Category</label>
        <input type="text" name="category" class="form-control"
               placeholder="e.g. Laptops, Monitors, Accessories"
               value="<?php echo htmlspecialchars($category); ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Price</label>
        <input type="number" step="0.01" min="0" name="price" class="form-control"
               value="<?php echo htmlspecialchars($price); ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Image Path</label>
        <input type="text" name="image" class="form-control"
               placeholder="images/products/your_image.jpg"
               value="<?php echo htmlspecialchars($image); ?>">
        <div class="form-text">
            You can use an existing file from <code>images/products/</code>.
        </div>
    </div>

    <button type="submit" class="btn btn-primary">Save Product</button>
    <a href="products.php" class="btn btn-secondary ms-2">Cancel</a>
</form>

<?php require_once '../includes/footer.php'; ?>
