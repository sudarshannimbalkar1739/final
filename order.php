<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'db.php';

if (!isset($_SESSION['users_id'])) {
    echo "<script>alert('Please login to place an order'); window.location='index.php';</script>";
    exit;
}

$user_id = $_SESSION['users_id'];

$userQuery = mysqli_query($conn, "SELECT * FROM users WHERE users_id='$user_id'");
$user = mysqli_fetch_assoc($userQuery);

if (!$user) {
    echo "<script>alert('User not found'); window.location='index.php';</script>";
    exit;
}

$username = mysqli_real_escape_string($conn, $user['username']);
$email    = mysqli_real_escape_string($conn, $user['email']);
$phone    = mysqli_real_escape_string($conn, $user['phone']);
$address  = mysqli_real_escape_string($conn, $user['address']);

$cartData = isset($_POST['cartData']) ? trim($_POST['cartData']) : '';

if (empty($cartData)) {
    echo "<script>alert('Cart is empty'); window.location='index.php';</script>";
    exit;
}

$items = explode(",", $cartData);

foreach ($items as $item) {
    $parts = explode("|", $item);

    if (count($parts) !== 3) {
        continue;
    }

    $name  = mysqli_real_escape_string($conn, trim($parts[0]));
    $price = (float) trim($parts[1]);
    $qty   = (int) trim($parts[2]);

    if ($qty <= 0) {
        continue;
    }

    $fprice = $price * $qty;

    $sql = "INSERT INTO orders 
            (users_id, username, email, phone, address, food_name, price, quantity)
            VALUES
            ('$user_id', '$username', '$email', '$phone', '$address', '$name', '$fprice', '$qty')";

    if (!mysqli_query($conn, $sql)) {
        die("Order Failed: " . mysqli_error($conn));
    }
}

echo "<script>alert('Order placed successfully!'); window.location='index.php';</script>";
exit;
