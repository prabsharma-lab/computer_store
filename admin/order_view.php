<?php
// admin/order_view.php
session_start();

require_once '../db.php';
require_once '../admin/admin_header.php';   // use the public header instead
       // your admin header

// 1) Validate order id
$order_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($order_id <= 0) {
    header('Location: orders.php');
    exit;
}

// 2) Handle status update (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $new_status = $_POST['status'] ?? 'Pending';

    // Optional: allow-list of valid statuses
    $allowed_statuses = ['Pending', 'Processing', 'Completed', 'Cancelled'];
    if (!in_array($new_status, $allowed_statuses, true)) {
        $new_status = 'Pending';
    }

    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param('si', $new_status, $order_id);
    $stmt->execute();
    $stmt->close();

    // redirect so refresh doesn't resubmit the form
    header("Location: order_view.php?id=" . $order_id . "&updated=1");
    exit;
}

// 3) Load order + user info
$sqlOrder = "
    SELECT 
        o.*,
        u.name  AS customer_name,
        u.email AS customer_email
    FROM orders o
    JOIN users u ON o.user_id = u.id
    WHERE o.id = ?
";

$stmt = $conn->prepare($sqlOrder);
$stmt->bind_param('i', $order_id);
$stmt->execute();
$orderResult = $stmt->get_result();
$order = $orderResult->fetch_assoc();
$stmt->close();

if (!$order) {
    echo "<div class='container mt-4'><div class='alert alert-danger'>
            Order not found.
          </div></div>";
    require_once 'footer.php';
    exit;
}

// 4) Load order items
$sqlItems = "
    SELECT 
        oi.*,
        p.name  AS product_name,
        p.image AS product_image
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = ?
";

$stmt = $conn->prepare($sqlItems);
$stmt->bind_param('i', $order_id);
$stmt->execute();
$itemsResult = $stmt->get_result();
$items = [];

$calculatedTotal = 0;

while ($row = $itemsResult->fetch_assoc()) {
    // Use 0 as safe default if price or quantity is missing
    $price    = isset($row['price'])    ? (float)$row['price']    : 0;
    $quantity = isset($row['quantity']) ? (int)$row['quantity']   : 0;

    $lineTotal = $price * $quantity;
    $row['line_total'] = $lineTotal;

    $calculatedTotal += $lineTotal;

    $items[] = $row;
}
$stmt->close();

// fallback values to avoid undefined index warnings
$customerName  = $order['customer_name']            ?? 'Unknown';
$customerEmail = $order['customer_email']           ?? 'N/A';
$fullName      = $order['full_name']                ?? $customerName;
$address       = $order['address']                  ?? '';
$city          = $order['city']                     ?? '';
$postal_code   = $order['postal_code']              ?? '';
$status        = $order['status']                   ?? 'Pending';
$created_at    = $order['created_at']               ?? 'Not recorded';

// Use DB total if it exists, otherwise our calculated one
$orderTotal = isset($order['total']) ? (float)$order['total'] : $calculatedTotal;
?>

<div class="container-fluid px-4 my-4">

    <?php if (isset($_GET['updated'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Order status updated successfully.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 mb-0">Order #<?php echo htmlspecialchars($order_id); ?></h2>
        <a href="orders.php" class="btn btn-outline-secondary btn-sm">
            &larr; Back to Orders
        </a>
    </div>

    <div class="row g-4">

        <!-- LEFT: Order info + status -->
        <div class="col-lg-4">
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Order Info</h5>
                </div>
                <div class="card-body">

                    <p class="mb-1"><strong>Customer:</strong> <?php echo htmlspecialchars($fullName); ?></p>
                    <p class="mb-1"><strong>Email:</strong> <?php echo htmlspecialchars($customerEmail); ?></p>
                    <p class="mb-1"><strong>Total:</strong> $<?php echo number_format($orderTotal, 2); ?></p>
                    <p class="mb-1"><strong>Created:</strong> <?php echo htmlspecialchars($created_at); ?></p>

                    <hr>

                    <h6 class="fw-bold">Shipping Address</h6>
                    <p class="mb-0">
                        <?php echo nl2br(htmlspecialchars(trim($address . "\n" . $city . " " . $postal_code))); ?>
                    </p>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Status</h5>
                </div>
                <div class="card-body">
                    <form method="post">
                        <div class="mb-3">
                            <label for="status" class="form-label">Order Status</label>
                            <select name="status" id="status" class="form-select">
                                <option value="Pending"    <?php if ($status === 'Pending')    echo 'selected'; ?>>Pending</option>
                                <option value="Processing" <?php if ($status === 'Processing') echo 'selected'; ?>>Processing</option>
                                <option value="Completed"  <?php if ($status === 'Completed')  echo 'selected'; ?>>Completed</option>
                                <option value="Cancelled"  <?php if ($status === 'Cancelled')  echo 'selected'; ?>>Cancelled</option>
                            </select>
                        </div>
                        <button type="submit" name="update_status" class="btn btn-primary w-100">
                            Update
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- RIGHT: Items list -->
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Items</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Product</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Price</th>
                                    <th class="text-end">Line Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($items)): ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">
                                            No items found for this order.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($items as $item): ?>
                                        <?php
                                            $itemName  = $item['product_name'] ?? 'Unknown product';
                                            $itemImg   = $item['product_image'] ?? '';
                                            $qty       = isset($item['quantity']) ? (int)$item['quantity'] : 0;
                                            $price     = isset($item['price'])    ? (float)$item['price']    : 0;
                                            $lineTotal = $item['line_total'] ?? ($price * $qty);
                                        ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <?php if ($itemImg): ?>
                                                        <img src="../<?php echo htmlspecialchars($itemImg); ?>"
                                                             alt="<?php echo htmlspecialchars($itemName); ?>"
                                                             class="rounded me-2"
                                                             style="width:48px; height:48px; object-fit:cover;">
                                                    <?php else: ?>
                                                        <div class="bg-light rounded me-2 d-flex align-items-center justify-content-center"
                                                             style="width:48px; height:48px;">
                                                            <span class="text-muted small">No image</span>
                                                        </div>
                                                    <?php endif; ?>
                                                    <span><?php echo htmlspecialchars($itemName); ?></span>
                                                </div>
                                            </td>
                                            <td class="text-center"><?php echo $qty; ?></td>
                                            <td class="text-end">$<?php echo number_format($price, 2); ?></td>
                                            <td class="text-end">$<?php echo number_format($lineTotal, 2); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                            <?php if (!empty($items)): ?>
                                <tfoot class="table-light">
                                    <tr>
                                        <th colspan="3" class="text-end">Calculated total:</th>
                                        <th class="text-end">
                                            $<?php echo number_format($calculatedTotal, 2); ?>
                                        </th>
                                    </tr>
                                </tfoot>
                            <?php endif; ?>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div> <!-- /.row -->
</div> <!-- /.container-fluid -->

<?php require_once '../admin/admin_footer.php';
?>
