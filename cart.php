<?php
$title = "My Cart - Computer Store";
require_once 'db.php';
require_once 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    echo "<p>Please <a href='login.php'>login</a> to view your cart.</p>";
    require_once 'includes/footer.php';
    exit;
}

$user_id = (int) $_SESSION['user_id'];

$sql = "SELECT cart.id AS cart_id, products.name, products.price, cart.quantity
        FROM cart
        JOIN products ON cart.product_id = products.id
        WHERE cart.user_id = $user_id";

$result = mysqli_query($conn, $sql);

$total = 0;
?>

<h2 class="mb-4">My Cart</h2>

<?php if ($result && mysqli_num_rows($result) > 0): ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Product</th>
                <th>Price (each)</th>
                <th>Quantity</th>
                <th>Subtotal</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)):
            $subtotal = $row['price'] * $row['quantity'];
            $total += $subtotal;
        ?>
            <tr>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td>$<?php echo number_format($row['price'], 2); ?></td>
                <td><?php echo $row['quantity']; ?></td>
                <td>$<?php echo number_format($subtotal, 2); ?></td>
                <td>
                    <a href="remove_from_cart.php?id=<?php echo $row['cart_id']; ?>"
                       class="btn btn-sm btn-danger">
                        Remove
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

    <h4>Total: $<?php echo number_format($total, 2); ?></h4>
    <a href="checkout.php" class="btn btn-success mt-3">Proceed to Checkout</a>


<?php else: ?>
    <p>Your cart is empty.</p>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
