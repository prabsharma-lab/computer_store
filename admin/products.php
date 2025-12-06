<?php
$adminTitle = "Products";
$activePage = "products";
require 'admin_header.php';
require_once '../db.php';

$result = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">All Products</h5>
    <a href="add_product.php" class="btn btn-primary btn-sm">+ Add Product</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th style="width:80px;">Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th class="text-end">Price</th>
                    <th class="text-center">Stock</th>
                    <th class="text-end">Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td>
                            <img src="../<?php echo $row['image']; ?>"
                                 alt=""
                                 class="img-fluid rounded"
                                 style="max-height: 60px; object-fit: cover;">
                        </td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['category']); ?></td>
                        <td class="text-end">$<?php echo number_format($row['price'], 2); ?></td>
                        <td class="text-center"><?php echo (int)$row['stock']; ?></td>
                        <td class="text-end">
                            <a href="edit_product.php?id=<?php echo $row['id']; ?>"
                               class="btn btn-sm btn-outline-secondary">Edit</a>
                            <a href="delete_product.php?id=<?php echo $row['id']; ?>"
                               class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Delete this product?');">
                                Delete
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require 'admin_footer.php'; ?>
