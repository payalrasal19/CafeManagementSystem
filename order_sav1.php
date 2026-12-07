<?php
include("includes/db_new.php");

$name = $_POST['name'];
$email = $_POST['email'];
$address = $_POST['address'];
$phone = $_POST['phone'];
$payment_mode = isset($_POST['payment_mode']) ? $_POST['payment_mode'] : 'COD';

$query = "INSERT INTO orders1 
(name, email, address, phone, payment_mode) 
VALUES 
('$name', '$email', '$address', '$phone', '$payment_mode')";

if (mysqli_query($conn, $query)) {
    echo "<script>
            alert('Order Placed Successfully');
            window.location='order_page.php';
          </script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>

