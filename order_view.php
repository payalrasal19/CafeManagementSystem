<?php
include("includes/db_new.php");

if (!isset($_GET['id'])) {
    die("Order ID not provided.");
}

$orderID = intval($_GET['id']);

$query = "SELECT * FROM orders WHERE orderID = $orderID";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    die("Order not found.");
}

$order = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Order Details</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .box {
            width: 400px; padding: 20px; border: 1px solid black; border-radius: 6px;
        }
        .row { margin-bottom: 12px; }
        .label { font-weight: bold; }
    </style>
</head>
<body>

<h2>📄 Order Details</h2>

<div class="box">
    <div class="row"><span class="label">Order ID:</span> <?php echo $order['orderID']; ?></div>
    <div class="row"><span class="label">Customer Name:</span> <?php echo $order['Cust_name']; ?></div>
    <div class="row"><span class="label">Customer ID:</span> <?php echo $order['customer_id']; ?></div>
    <div class="row"><span class="label">Date & Time:</span> <?php echo $order['dateTime']; ?></div>
    <div class="row"><span class="label">Status:</span> <?php echo $order['status']; ?></div>
    <div class="row"><span class="label">Total Amount:</span> ₹<?php echo $order['totalamt']; ?></div>
    <div class="row"><span class="label">Payment Method:</span> <?php echo $order['paymentMethod']; ?></div>
</div>

</body>
</html>
