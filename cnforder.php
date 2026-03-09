<?php
session_start();
include 'db.php';
$email = $_SESSION['email'];

if (isset($_POST['submit'])) {
    $query = "SELECT * FROM carts WHERE email='$email'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    $user_id = $row['users_id'];
    $username = $row['username'];
    $email    = $row['email'];
    $phone    = $row['phone'];
    $address  = $row['address'];
    $name     = $row['food_name'];
    $fprice    = $row['price'];
    $qty      = $row['quantity'];


    $sql = "INSERT INTO orders 
            (users_id, username, email, phone, address, food_name, price, quantity)
            VALUES
            ('$user_id', '$username', '$email', '$phone', '$address', '$name', '$fprice', '$qty')";
}
if (mysqli_query($conn, $sql)) {

    if (isset($_POST['submit'])) {
        $table = $_POST['table_nm'];
        $col_nm = $_POST['col_nm'];
        $id = $_POST['id'];

        if (empty($table) || empty($col_nm) || empty($id)) {
            echo "<script>alert('Invalid request');window.location='index.php';</script>";
            exit;
        }

        $sql = "DELETE FROM `$table` WHERE $col_nm = '$id'";
        mysqli_query($conn, $sql);
        echo "<script>alert('Item placed to oreder successfully');window.location='index.php';</script>";
    }
} else {
    die("Order Failed: " . mysqli_error($conn));
}
