<?php
include("includes/db_new.php");

$Cust_Name = $_POST['Cust_Name'];
$customer_id = $_POST['customer_id'];
$totalAmount = $_POST['totalAmount'];
$paymentMethod = isset($_POST['paymentMethod']) ? $_POST['paymentMethod'] : NULL;

$status = "Pending";
$dateTime = date("Y-m-d H:i:s");

$query = "INSERT INTO orders 
(Cust_Name, customer_id, dateTime, status, totalAmount, paymentMethod) 
VALUES 
('$Cust_Name', '$customer_id', '$dateTime', '$status', '$totalAmount', '$paymentMethod')";

if (mysqli_query($conn, $query)) {
    echo "<script>alert('Order Placed Successfully'); window.location='order_page.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
