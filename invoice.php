<?php
// invoice.php
$title = "Invoice - Computer Store";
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

// Fetch order (ensure it belongs to logged-in user)
$sql_order = "SELECT * FROM orders WHERE id = $order_id AND user_id = $user_id";
$order_result = mysqli_query($conn, $sql_order);

if (!$order_result || mysqli_num_rows($order_result) == 0) {
    echo "<p>Invoice not found.</p>";
    require_once 'includes/footer.php';
    exit;
}

$order = mysqli_fetch_assoc($order_result);

// Fetch items
$sql_items = "SELECT 
                order_items.quantity, 
                order_items.price_at_time, 
                products.name
              FROM order_items
              JOIN products ON order_items.product_id = products.id
              WHERE order_items.order_id = $order_id";

$items_result = mysqli_query($conn, $sql_items);
?>

<style>
    /* Make invoice look nice and print-friendly */
    .invoice-box {
        max-width: 800px;
        margin: 20px auto;
        padding: 20px;
        border: 1px solid #eee;
        box-shadow: 0 0 10px rgba(0,0,0,0.15);
        font-size: 16px;
        line-height: 24px;
        font-family: "Helvetica Neue", "Helvetica", Arial, sans-serif;
        color: #555;
        background-color: #fff;
    }
    .invoice-header {
        border-bottom: 1px solid #eee;
        margin-bottom: 20px;
        padding-bottom: 10px;
    }
    .invoice-header h2 {
        margin: 0;
    }
    .invoice-section-title {
        font-weight: bold;
        margin-top: 20px;
        margin-bottom: 5px;
        text-transform: uppercase;
        font-size: 13px;
        color: #999;
    }
    .invoice-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }
    .invoice-table th,
    .invoice-table td {
        border: 1px solid #ddd;
        padding: 8px;
    }
    .invoice-table th {
        background-color: #f9f9f9;
        text-align: left;
    }
    .invoice-total-row td {
        font-weight: bold;
    }

    @media print {
        /* Hide navbar & buttons when printing */
        nav, .btn-print, .btn-back {
            display: none !important;
        }
        body {
            background: #fff;
        }
    }
</style>

<div class="invoice-box">
    <div class="invoice-header d-flex justify-content-between">
        <div>
            <h2>Computer Store</h2>
            <p>
                Online Computer Store<br>
                Brampton, Ontario<br>
                support@computerstore.com
            </p>
        </div>
        <div class="text-end">
            <h4>Invoice #<?php echo $order['id']; ?></h4>
            <p>
                Date: <?php echo $order['order_date']; ?><br>
                Order ID: <?php echo $order['id']; ?>
            </p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="invoice-section-title">Billed To</div>
            <p>
                <?php echo htmlspecialchars($order['full_name']); ?><br>
                <?php echo htmlspecialchars($order['address']); ?><br>
                <?php echo htmlspecialchars($order['city']); ?>,
                <?php echo htmlspecialchars($order['postal_code']); ?>
            </p>
        </div>
        <div class="col-md-6 text-md-end">
            <div class="invoice-section-title">Payment</div>
            <p>
                Method: 
                <?php echo $order['payment_method'] === 'card' ? 'Credit / Debit Card' : 'Cash on Delivery'; ?><br>
                <?php if ($order['payment_method'] === 'card' && !empty($order['card_last4'])): ?>
                    Card ending in **** **** **** <?php echo htmlspecialchars($order['card_last4']); ?>
                <?php endif; ?>
            </p>
        </div>
    </div>

    <div class="invoice-section-title">Order Items</div>

    <table class="invoice-table">
        <thead>
            <tr>
                <th>Product</th>
                <th>Price (each)</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
        <?php 
        $total = 0;
        if ($items_result && mysqli_num_rows($items_result) > 0):
            while ($item = mysqli_fetch_assoc($items_result)):
                $sub = $item['price_at_time'] * $item['quantity'];
                $total += $sub;
        ?>
            <tr>
                <td><?php echo htmlspecialchars($item['name']); ?></td>
                <td>$<?php echo number_format($item['price_at_time'], 2); ?></td>
                <td><?php echo $item['quantity']; ?></td>
                <td>$<?php echo number_format($sub, 2); ?></td>
            </tr>
        <?php 
            endwhile;
        endif;
        ?>
            <tr class="invoice-total-row">
                <td colspan="3" class="text-end">Total</td>
                <td>$<?php echo number_format($total, 2); ?></td>
            </tr>
        </tbody>
    </table>

    <p class="mt-3">
        Thank you for shopping with Computer Store!
    </p>

    <button class="btn btn-primary btn-print" onclick="window.print()">Print / Save as PDF</button>
    <a href="orders.php" class="btn btn-secondary btn-back">Back to My Orders</a>
</div>

<?php require_once 'includes/footer.php'; ?>
