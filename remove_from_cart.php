<?php
require_once 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: cart.php");
    exit;
}

$cart_id = (int) $_GET['id'];
$user_id = (int) $_SESSION['user_id'];

$sql = "DELETE FROM cart WHERE id = $cart_id AND user_id = $user_id";
mysqli_query($conn, $sql);

header("Location: cart.php");
exit;
