<?php
require_once 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: products.php");
    exit;
}

$user_id    = (int) $_SESSION['user_id'];
$product_id = (int) $_GET['id'];

// Check if already in cart
$sql_check = "SELECT * FROM cart WHERE user_id = $user_id AND product_id = $product_id";
$result = mysqli_query($conn, $sql_check);

if ($result && mysqli_num_rows($result) > 0) {
    // Increase quantity
    $sql_update = "UPDATE cart 
                   SET quantity = quantity + 1 
                   WHERE user_id = $user_id AND product_id = $product_id";
    mysqli_query($conn, $sql_update);
} else {
    // Insert new row
    $sql_insert = "INSERT INTO cart (user_id, product_id, quantity)
                   VALUES ($user_id, $product_id, 1)";
    mysqli_query($conn, $sql_insert);
}

header("Location: cart.php");
exit;
