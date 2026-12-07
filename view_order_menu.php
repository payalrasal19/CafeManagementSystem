<?php
include("includes/db_new.php");

$order_id = $_GET['id'];

$order_items = mysqli_query($conn, "SELECT * FROM order_items WHERE order_id=$order_id");

$customer_order = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT o.total_amount, o.order_date,
           c.name, c.email, c.phone, c.address
    FROM orders o
    JOIN customers c ON o.customer_id = c.customer_id
    WHERE o.order_id=$order_id
"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Order Items</title>
</head>
<body>

<h2>Order #<?php echo $order_id; ?> Details</h2>

<p><strong>Name:</strong> <?php echo $customer_order['name']; ?></p>
<p><strong>Email:</strong> <?php echo $customer_order['email']; ?></p>
<p><strong>Phone:</strong> <?php echo $customer_order['phone']; ?></p>
<p><strong>Address:</strong> <?php echo $customer_order['address']; ?></p>
<p><strong>Total Amount:</strong> <?php echo $customer_order['total_amount']; ?></p>
<p><strong>Date:</strong> <?php echo $customer_order['order_date']; ?></p>

<h3>Items</h3>

<table border="1" cellpadding="10">
<tr>
    <th>Item</th>
    <th>Qty</th>
    <th>Price</th>
</tr>

<?php while($item = mysqli_fetch_assoc($order_items)){ ?>
<tr>
    <td><?php echo $item['item_name']; ?></td>
    <td><?php echo $item['quantity']; ?></td>
    <td><?php echo $item['price']; ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>
