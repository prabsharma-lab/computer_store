<?php
$title = "Order Details - Computer Store";
require_once 'db.php';
require_once 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: orders.php");
    exit;
}

$order_id = (int) $_GET['id'];
$user_id  = (int) $_SESSION['user_id'];

$sql_order = "SELECT * FROM orders WHERE id = $order_id AND user_id = $user_id";
$order_result = mysqli_query($conn, $sql_order);

if (!$order_result || mysqli_num_rows($order_result) == 0) {
    echo "<p>Order not found.</p>";
    require_once 'includes/footer.php';
    exit;
}

$order = mysqli_fetch_assoc($order_result);

$sql_items = "SELECT 
                order_items.quantity, 
                order_items.price_at_time, 
                products.name
              FROM order_items
              JOIN products ON order_items.product_id = products.id
              WHERE order_items.order_id = $order_id";

$items_result = mysqli_query($conn, $sql_items);
?>

<h2>Order #<?php echo $order['id']; ?></h2>
<p><strong>Date:</strong> <?php echo $order['order_date']; ?></p>
<p><strong>Total:</strong> $<?php echo number_format($order['total_price'], 2); ?></p>

<h4 class="mt-3">Shipping To</h4>
<p>
    <?php echo htmlspecialchars($order['full_name']); ?><br>
    <?php echo htmlspecialchars($order['address']); ?><br>
    <?php echo htmlspecialchars($order['city']); ?>,
    <?php echo htmlspecialchars($order['postal_code']); ?>
</p>

<h4 class="mt-3">Payment</h4>
<p>
    Method: 
    <?php echo $order['payment_method'] === 'card' ? 'Credit / Debit Card' : 'Cash on Delivery'; ?><br>
    <?php if ($order['payment_method'] === 'card' && !empty($order['card_last4'])): ?>
        Card ending in **** **** **** <?php echo htmlspecialchars($order['card_last4']); ?>
    <?php endif; ?>
</p>

<h3 class="mt-4">Items</h3>

<?php if ($items_result && mysqli_num_rows($items_result) > 0): ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Product</th>
                <th>Price at Time</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($item = mysqli_fetch_assoc($items_result)):
            $sub = $item['price_at_time'] * $item['quantity'];
        ?>
            <tr>
                <td><?php echo htmlspecialchars($item['name']); ?></td>
                <td>$<?php echo number_format($item['price_at_time'], 2); ?></td>
                <td><?php echo $item['quantity']; ?></td>
                <td>$<?php echo number_format($sub, 2); ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>No items found for this order.</p>
<?php endif; ?>

<a href="invoice.php?id=<?php echo $order['id']; ?>" class="btn btn-primary mt-3 me-2">
    View / Print Invoice
</a>
<a href="orders.php" class="btn btn-secondary mt-3">Back to My Orders</a>


<?php require_once 'includes/footer.php'; ?>
