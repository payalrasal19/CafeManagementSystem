<?php
include("includes/db_new.php");

if (isset($_POST['place_order'])) {

    $name = $_POST['Cust_name'];
    $custID = $_POST['customer_id'];
    $total = $_POST['totalamt'];
    $payment = $_POST['paymentMethod'];
    $dateTime = date("Y-m-d H:i:s");
    $status = "Pending";

    $sql = "INSERT INTO orders (Cust_name, customer_id, dateTime, status, totalamt, paymentMethod) 
            VALUES ('$name', '$custID', '$dateTime', '$status', '$total', '$payment')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Order Placed Successfully!'); window.location='order_success.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Place Order</title>
<style>
body { font-family: Arial; padding: 30px; }
form {
    width: 350px; padding: 20px; border: 1px solid #333; border-radius: 6px;
}
input, select {
    width: 100%; padding: 10px; margin: 10px 0;
}
button {
    padding: 10px; background: green; color: white; border: none; cursor: pointer;
}
</style>
</head>
<body>

<h2>Customer Order Form</h2>

<form method="POST">
    <label>Customer Name</label>
    <input type="text" name="Cust_name" required>

    <label>Customer ID</label>
    <input type="number" name="customer_id" required>

    <label>Total Amount</label>
    <input type="number" name="totalamt" required>

    <label>Payment Method</label>
    <select name="paymentMethod">
        <option>Cash</option>
        <option>UPI</option>
        <option>Card</option>
    </select>

    <button type="submit" name="place_order">Place Order</button>
</form>

</body>
</html>
