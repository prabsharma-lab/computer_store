<?php
// admin/product_edit.php

require_once '../db.php';
require_once 'admin_auth.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    header("Location: products.php");
    exit;
}

// Load existing product
$sql = "SELECT * FROM products WHERE id = $id";
$res = mysqli_query($conn, $sql);
$product = mysqli_fetch_assoc($res);
if (!$product) {
    header("Location: products.php");
    exit;
}

$errors = [];
$name        = $product['name'];
$description = $product['description'];
$category    = $product['category'] ?? '';
$price       = $product['price'];
$image       = $product['image'];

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
            "UPDATE products
             SET name = ?, description = ?, price = ?, image = ?, category = ?
             WHERE id = ?"
        );
        mysqli_stmt_bind_param($stmt, "ssdssi",
            $name, $description, $price, $image, $category, $id
        );
        if (mysqli_stmt_execute($stmt)) {
            header("Location: products.php?msg=updated");
            exit;
        } else {
            $errors[] = "Error updating product: " . mysqli_error($conn);
        }
    }
}

$title = "Edit Product";
require_once '../includes/header.php';
?>

<h1 class="h3 mb-3">Edit Product</h1>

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
               value="<?php echo htmlspecialchars($image); ?>">
        <div class="form-text">
            Relative path, e.g. <code>images/products/...</code>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">Update Product</button>
    <a href="products.php" class="btn btn-secondary ms-2">Cancel</a>
</form>

<?php require_once '../includes/footer.php'; ?>
