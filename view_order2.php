<?php
include("includes/db_new.php");

$query = mysqli_query($conn, "
    SELECT o.order_id, o.total_amount, o.order_date,
           c.name, c.email, c.phone, c.address
    FROM orders o
    JOIN customers c ON o.customer_id = c.customer_id
    ORDER BY o.order_id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Orders</title>
</head>
<body>

<h2>All Customer Orders</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Order ID</th>
    <th>Customer Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Total Amount</th>
    <th>Order Date</th>
    <th>View Items</th>
</tr>

<?php while($row = mysqli_fetch_assoc($query)){ ?>
<tr>
    <td><?php echo $row['order_id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['phone']; ?></td>
    <td><?php echo $row['total_amount']; ?></td>
    <td><?php echo $row['order_date']; ?></td>
    <td><a href="view_order_items.php?id=<?php echo $row['order_id']; ?>">View Items</a></td>
</tr>
<?php } ?>

</table>

</body>
</html>
