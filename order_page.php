<?php
include("includes/db_new.php");
$result = mysqli_query($conn, "SELECT * FROM orders1 ORDER BY orderID DESC");
?>
<!DOCTYPE html>
<html>

<head>
    <title>Place Order</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
        }

        .box {
            width: 400px;
            margin: 40px auto;
            background: #fff;
            padding: 20px;
        }

        input,
        select,
        button {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
        }

        button {
            background: #7a512fff;
            color: white;
            border: none;
        }
    </style>
</head>

<body>
    <div class="box">
        <h2>Confirm Order</h2>
        <form method="post" action="order_sav1.php">
            <!-- <input type="text" name="Cust_Name" placeholder="Customer Name" required>
            <input type="number" name="customer_id" placeholder="Customer ID" required>
            <input type="number" name="total_amount" placeholder="Total Amount" required>
             <input type="number" name="payment_method" placeholder="Payment Method" required> -->

             <input type="int" name="id" placeholder="Customer id" required>
            <input type="varchar" name="name" placeholder="Customer name" required>
            <input type="varchar" name="email" placeholder="Customer email" required>
            <input type="varchar" name="address" placeholder="Customer address" required>
            <input type="varchar" name="phone" placeholder="Customer phone" required>
            <input type="varchar" name="payment_mode" placeholder="Payment Mode" required>
            <select name="payment_method" required>
                <option value="">Select Payment</option>
                <option>Cash</option>
                <option>UPI</option>
                <option>Card</option>
            </select>
            <button type="submit">Place Order</button>
            <a href="bill.php?orderID=<?= $row['orderID'] ?>">View Bill</a>
        

        </form>
    </div>
</body>
<?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <a href="bill.php?orderID=<?= $row['orderID'] ?>">View Bill</a>
<?php } ?>

</html>
