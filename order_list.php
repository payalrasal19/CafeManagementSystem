<?php
include("includes/db_new.php");

// Fetch all orders
$query = "SELECT * FROM orders ORDER BY orderID DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Order List</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid black; }
        th, td { padding: 10px; text-align: center; }
        .btn-view {
            padding: 5px 12px; background: green; color: white; text-decoration: none; border-radius: 4px;
        }
    </style>
</head>
<body>

<h2>📦 All Orders</h2>

<table>
    <tr>
        <th>Order ID</th>
        <th>Customer Name</th>
        <th>Customer ID</th>
        <th>Date & Time</th>
        <th>Status</th>
        <th>Total Amount</th>
        <th>Payment Method</th>
        <th>Action</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['orderID']; ?></td>
            <td><?php echo $row['Cust_name']; ?></td>
            <td><?php echo $row['customer_id']; ?></td>
            <td><?php echo $row['dateTime']; ?></td>
            <td><?php echo $row['status']; ?></td>
            <td>₹<?php echo $row['totalamt']; ?></td>
            <td><?php echo $row['paymentMethod']; ?></td>
            <td>
                <a class="btn-view" href="order_view.php?id=<?php echo $row['orderID']; ?>">View</a>
            </td>
        </tr>
    <?php } ?>

</table>

</body>
</html>
