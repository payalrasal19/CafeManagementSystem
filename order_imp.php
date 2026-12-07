<?php
include("includes/db_new.php");
$result = mysqli_query($conn, "SELECT * FROM orders ORDER BY orderID DESC");
?>
<!DOCTYPE html>
<html>

<head>
    <title>Order List</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }

        th {
            background: #7c512fff;
            color: #fff;
        }
    </style>
</head>

<body>
    <h2>All Orders</h2>
    <table>
        <tr>
            <th>Order ID</th>
            <th>Name</th>
            <th>Customer ID</th>
            <th>Date</th>
            <th>Status</th>
            <th>Total</th>
            <th>Payment</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?= $row['orderID'] ?></td>
                <td><?= $row['Cust_Name'] ?></td>
                <td><?= $row['customer_id'] ?></td>
                <td><?= $row['dateTime'] ?></td>
                <td><?= $row['status'] ?></td>
                <td><?= $row['totalAmount'] ?></td>
                <td><?= $row['paymentMethod'] ?></td>
                <td><a href="bill.php?orderID=<?= $row['orderID'] ?>">View Bill</a></td>
            </tr>
        <?php } ?>
    </table>
</body>

</html>
