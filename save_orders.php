<?php
include("includes/db_new.php");

// Get customer data
$name    = $_POST['name'];
$email   = $_POST['email'];
$phone   = $_POST['phone'];
$address = $_POST['address'];

// Save customer
mysqli_query($conn, "INSERT INTO customers(name, email, phone, address)
                     VALUES('$name', '$email', '$phone', '$address')");

$customer_id = mysqli_insert_id($conn); // latest customer id

// Calculate total amount
$total_amount = 0;
for ($i = 0; $i < count($_POST['price']); $i++) {
    $total_amount += $_POST['price'][$i] * $_POST['quantity'][$i];
}

// Save order
mysqli_query($conn, "INSERT INTO orders(customer_id, total_amount)
                     VALUES('$customer_id', '$total_amount')");

$order_id = mysqli_insert_id($conn);

// Save items
for ($i = 0; $i < count($_POST['item_name']); $i++) {

    $item_name = $_POST['item_name'][$i];
    $qty       = $_POST['quantity'][$i];
    $price     = $_POST['price'][$i];

    mysqli_query($conn, "INSERT INTO order_items(order_id, item_name, quantity, price)
                         VALUES('$order_id', '$item_name', '$qty', '$price')");
}

echo "<h2>ORDER STORED SUCCESSFULLY!</h2>";
echo "<a href='view_orders.php'>View All Orders</a>";
?>
