<?php
include "connection.php";

$customer_name = $_POST['customer_name'];
$email = $_POST['email'];
$product_name = $_POST['product_name'];
$quantity = $_POST['quantity'];
$price = $_POST['price'];

// Simple validation
if (empty($customer_name) || empty($email) || empty($product_name) ||
    empty($quantity) || empty($price) || $quantity <= 0 || $price <= 0) {
    header("Location: order.php?error=1");
    exit();
}

// Insert into database
$sql = "INSERT INTO orders (customer_name, email, product_name, quantity, price)
        VALUES ('$customer_name', '$email', '$product_name', '$quantity', '$price')";

if ($conn->query($sql) === TRUE) {
    header("Location: order.php?success=1");
} else {
    header("Location: order.php?error=1");
}

$conn->close();
exit();
?>
