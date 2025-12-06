<?php
$adminTitle = "Edit Product";
$activePage = "products";
require 'admin_header.php';
require_once '../db.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: products.php");
    exit();
}

$errors = [];
$success = "";

// Load existing product
$stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$product = mysqli_stmt_get_result($stmt)->fetch_assoc();
mysqli_stmt_close($stmt);

if (!$product) {
    echo "<div class='alert alert-danger'>Product not found.</div>";
    require 'admin_footer.php';
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price       = floatval($_POST['price'] ?? 0);
    $category    = trim($_POST['category'] ?? '');
    $stock       = intval($_POST['stock'] ?? 0);
    $image       = trim($_POST['image'] ?? '');

    if ($name === '')        $errors[] = "Name is required.";
    if ($price <= 0)         $errors[] = "Price must be greater than 0.";
    if ($category === '')    $errors[] = "Category is required.";
    if ($image === '')       $errors[] = "Image path is required.";

    if (empty($errors)) {
        $stmt = mysqli_prepare($conn,
            "UPDATE products 
             SET name = ?, description = ?, price = ?, image = ?, category = ?, stock = ?
             WHERE id = ?"
        );
        mysqli_stmt_bind_param($stmt, "ssdssii",
            $name, $description, $price, $image, $category, $stock, $id
        );

        if (mysqli_stmt_execute($stmt)) {
            $success = "Product updated.";
            // refresh data
            $product['name']        = $name;
            $product['description'] = $description;
            $product['price']       = $price;
            $product['category']    = $category;
            $product['stock']       = $stock;
            $product['image']       = $image;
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
                <h5 class="mb-0">Edit Product #<?php echo $product['id']; ?></h5>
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
                    </div>
                <?php endif; ?>

                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control"
                               value="<?php echo htmlspecialchars($product['name']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"><?php
                            echo htmlspecialchars($product['description']);
                        ?></textarea>
                    </div>

                    <div class="row">
                        <div class="mb-3 col-md-4">
                            <label class="form-label">Price ($)</label>
                            <input type="number" step="0.01" min="0" name="price"
                                   class="form-control"
                                   value="<?php echo htmlspecialchars($product['price']); ?>" required>
                        </div>

                        <div class="mb-3 col-md-4">
                            <label class="form-label">Stock</label>
                            <input type="number" min="0" name="stock" class="form-control"
                                   value="<?php echo htmlspecialchars($product['stock']); ?>">
                        </div>

                        <div class="mb-3 col-md-4">
                            <label class="form-label">Category</label>
                            <input type="text" name="category" class="form-control"
                                   value="<?php echo htmlspecialchars($product['category']); ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Image path</label>
                        <input type="text" name="image" class="form-control"
                               value="<?php echo htmlspecialchars($product['image']); ?>" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Save Changes</button>
                    <a href="products.php" class="btn btn-link">Back</a>
                </form>

            </div>
        </div>
    </div>
</div>

<?php require 'admin_footer.php'; ?>
