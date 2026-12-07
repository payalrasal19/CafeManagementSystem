<?php
include("includes/db_new.php");


if (!isset($_GET['$name'])) {
    die("Order ID not provided");
}


$orderID = $_GET['orderID'];


$query = "SELECT * FROM orders WHERE orderID='$orderID'";
$result = mysqli_query($conn, $query);


if (mysqli_num_rows($result) == 0) {
    die("Order not found");
}



$order = mysqli_fetch_assoc($result);
echo "OrderID received: " . $_GET['orderID'];
?>

<!DOCTYPE html>
<html>

<head>
    <title>Customer Bill</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
        }

        .invoice {
            width: 500px;
            margin: 40px auto;
            background: #fff;
            padding: 20px;
            border: 1px solid #ccc;
        }

        h2,
        h3 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        td {
            padding: 8px;
        }

        .total {
            font-weight: bold;
            font-size: 18px;
        }

        button {
            margin-top: 20px;
            width: 100%;
            padding: 10px;
            background: #7a512fff;
            color: white;
            border: none;
        }
    </style>
</head>

<body>
    <div class="invoice">
        <h2>INVOICE</h2>
        <h3>Your Company Name</h3>


        <table>
            <tr>
                <td>Order ID</td>
                <td><?= $order['orderID'] ?></td>
            </tr>
            <tr>
                <td>Customer</td>
                <td><?= $order['Cust_Name'] ?></td>
            </tr>
            <tr>
                <td>Customer ID</td>
                <td><?= $order['customer_id'] ?></td>
            </tr>
            <tr>
                <td>Date</td>
                <td><?= $order['dateTime'] ?></td>
            </tr>
            <tr>
                <td>Payment</td>
                <td><?= $order['paymentMethod'] ?></td>
            </tr>
            <tr>
                <td>Status</td>
                <td><?= $order['status'] ?></td>
            </tr>
            <tr class="total">
                <td>Total Amount</td>
                <td>₹ <?= $order['totalAmount'] ?></td>
            </tr>
        </table>


        <button onclick="window.print()">Print Bill</button>
    </div>
</body>

</html>
