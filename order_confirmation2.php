<?php
session_start();
include("includes/db_new.php"); // your DB connect file

// Make sure cart is not empty
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<p>Your cart is empty.</p>";
    exit;
}

// -----------------------------
// 1. CALCULATE TOTAL AMOUNT
// -----------------------------
$total_amount = 0;
foreach ($_SESSION['cart'] as $item) {
    $total_amount += $item['price'] * $item['quantity'];
}

// -----------------------------
// 2. INSERT ORDER INTO DATABASE
// -----------------------------

// Insert into orders table
$insertOrder = mysqli_query($conn, "
    INSERT INTO orders(total_amount)
    VALUES('$total_amount')
");

$order_id = mysqli_insert_id($conn); // newly created order ID

// -----------------------------
// 3. INSERT EACH ITEM INTO order_items TABLE
// -----------------------------
foreach ($_SESSION['cart'] as $item) {
    $itemName = mysqli_real_escape_string($conn, $item['name']);
    $price = $item['price'];
    $qty = $item['quantity'];

    mysqli_query($conn, "
        INSERT INTO order_items(order_id, item_name, quantity, price)
        VALUES('$order_id', '$itemName', '$qty', '$price')
    ");
}

// -----------------------------
// 4. CLEAR CART AFTER PLACING ORDER
// -----------------------------
unset($_SESSION['cart']);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmed</title>

    <style>
        body {
            font-family: sans-serif;
            margin: 20px;
        }
        .box {
            padding: 20px;
            background: #f3f3f3;
            border-radius: 10px;
            width: 60%;
            margin: auto;
            text-align: center;
        }
        h2 {
            color: #4CAF50;
        }
        .btn {
            display: inline-block;
            padding: 10px 15px;
            background: #ac5f2bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
        .btn:hover {
            opacity: 0.8;
        }
    </style>

</head>
<body>

<div class="box">
    <h2>Your Order Has Been Placed Successfully!</h2>

    <p>Order ID: <strong><?php echo $order_id; ?></strong></p>
    <p>Total Amount: <strong>$<?php echo number_format($total_amount, 2); ?></strong></p>

    <br>

    <a href="index.php" class="btn">Continue Shopping</a>
    <a href="view_order2.php" class="btn">View Orders (Admin)</a>
</div>

</body>
</html>
