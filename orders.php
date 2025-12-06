<?php
$title = "My Orders - Computer Store";
require_once 'db.php';
require_once 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];

$sql = "SELECT * FROM orders WHERE user_id = $user_id ORDER BY order_date DESC";
$result = mysqli_query($conn, $sql);
?>

<h2>My Orders</h2>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success">Order placed successfully!</div>
<?php endif; ?>

<?php if ($result && mysqli_num_rows($result) > 0): ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Total</th>
                <th>Date</th>
                <th>Details</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($order = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo $order['id']; ?></td>
                <td>$<?php echo number_format($order['total_price'], 2); ?></td>
                <td><?php echo $order['order_date']; ?></td>
                <td>
                    <a href="order_details.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-info">
                        View
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>You have no orders yet.</p>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
