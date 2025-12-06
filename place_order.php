<?php
require_once 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: checkout.php");
    exit;
}

// Shipping info
$full_name   = mysqli_real_escape_string($conn, $_POST['full_name']);
$address     = mysqli_real_escape_string($conn, $_POST['address']);
$city        = mysqli_real_escape_string($conn, $_POST['city']);
$postal_code = mysqli_real_escape_string($conn, $_POST['postal_code']);

// Payment info
$payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
$card_last4     = null;

if ($payment_method === 'card') {
    // VERY SIMPLE VALIDATION (for demo only)
    $card_number = preg_replace('/\D/', '', $_POST['card_number'] ?? '');
    if (strlen($card_number) < 12 || strlen($card_number) > 19) {
        die("Invalid test card number. Go back and try again (use fake number).");
    }
    $card_last4 = substr($card_number, -4);
    // DO NOT store full card number or CVV in real systems!
}

// Get cart items
$sql_cart = "SELECT * FROM cart WHERE user_id = $user_id";
$cart_items = mysqli_query($conn, $sql_cart);

if (!$cart_items || mysqli_num_rows($cart_items) == 0) {
    header("Location: cart.php");
    exit;
}

// Calculate total and gather items
$total = 0;
$items = [];
while ($item = mysqli_fetch_assoc($cart_items)) {
    $pid = $item['product_id'];
    $qty = $item['quantity'];

    $pRow = mysqli_fetch_assoc(mysqli_query($conn, "SELECT price FROM products WHERE id = $pid"));
    $price = $pRow['price'];

    $total += $price * $qty;

    $items[] = [
        'product_id' => $pid,
        'quantity'   => $qty,
        'price'      => $price
    ];
}

// Insert into orders (with shipping + payment)
$sql_order = "INSERT INTO orders 
    (user_id, total_price, full_name, address, city, postal_code, payment_method, card_last4)
    VALUES 
    ($user_id, $total, '$full_name', '$address', '$city', '$postal_code', '$payment_method', "
    . ($card_last4 ? "'$card_last4'" : "NULL") . ")";

mysqli_query($conn, $sql_order);

$order_id = mysqli_insert_id($conn);

// Insert order items
foreach ($items as $it) {
    $pid   = $it['product_id'];
    $qty   = $it['quantity'];
    $price = $it['price'];

    mysqli_query($conn, "INSERT INTO order_items (order_id, product_id, quantity, price_at_time)
                         VALUES ($order_id, $pid, $qty, $price)");
}

// Clear cart
mysqli_query($conn, "DELETE FROM cart WHERE user_id = $user_id");

header("Location: orders.php?success=1");
exit;
