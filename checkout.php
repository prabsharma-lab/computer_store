<?php
$title = "Checkout - Computer Store";
require_once 'db.php';
require_once 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];

// Get total from cart
$sql = "SELECT SUM(products.price * cart.quantity) AS total
        FROM cart
        JOIN products ON cart.product_id = products.id
        WHERE cart.user_id = $user_id";

$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$total = $row['total'] ?? 0;
?>

<h2>Checkout</h2>

<?php if ($total > 0): ?>
    <p>Total Amount: <strong>$<?php echo number_format($total, 2); ?></strong></p>

    <h4 class="mt-4">Shipping Information</h4>

    <form method="POST" action="place_order.php" class="col-md-6" id="checkoutForm">
        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="full_name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Address</label>
            <input type="text" name="address" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">City</label>
            <input type="text" name="city" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Postal Code</label>
            <input type="text" name="postal_code" class="form-control" required>
        </div>

        <h4 class="mt-4">Payment Method</h4>

        <div class="mb-3">
            <select name="payment_method" id="payment_method" class="form-select" required>
                <option value="" disabled selected>Select a payment method</option>
                <option value="card">Credit / Debit Card</option>
                <option value="cod">Cash on Delivery</option>
            </select>
        </div>

        <div id="cardSection" style="display:none;">
            <div class="mb-3">
                <label class="form-label">Card Number</label>
                <input type="text" name="card_number" id="card_number" class="form-control"
                       placeholder="16-digit card number (test only)">
            </div>

            <div class="mb-3">
                <label class="form-label">Expiry (MM/YY)</label>
                <input type="text" name="card_expiry" id="card_expiry" class="form-control"
                       placeholder="MM/YY">
            </div>

            <div class="mb-3">
                <label class="form-label">CVV</label>
                <input type="password" name="card_cvv" id="card_cvv" class="form-control"
                       placeholder="3-digit CVV">
            </div>
        </div>

        <button type="submit" class="btn btn-primary mt-2">Confirm Order</button>
    </form>

    <script>
        const paymentSelect = document.getElementById('payment_method');
        const cardSection   = document.getElementById('cardSection');

        paymentSelect.addEventListener('change', function () {
            if (this.value === 'card') {
                cardSection.style.display = 'block';
                document.getElementById('card_number').setAttribute('required', 'required');
                document.getElementById('card_expiry').setAttribute('required', 'required');
                document.getElementById('card_cvv').setAttribute('required', 'required');
            } else {
                cardSection.style.display = 'none';
                document.getElementById('card_number').removeAttribute('required');
                document.getElementById('card_expiry').removeAttribute('required');
                document.getElementById('card_cvv').removeAttribute('required');
            }
        });
    </script>

<?php else: ?>
    <p>Your cart is empty.</p>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
