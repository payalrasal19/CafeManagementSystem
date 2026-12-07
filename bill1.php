<?php
include("includes/db_new.php");

if (!isset($_GET['id'])) {
    die("Order ID not provided");
}

$orderID = intval($_GET['id']);

$query = "SELECT * FROM orders1 WHERE id='$orderID'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    die("Order not found");
}

$order = mysqli_fetch_assoc($result);

$items_query = "SELECT * FROM order_items1 WHERE order_id='$orderID'";
$items_result = mysqli_query($conn, $items_query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Confirmation Bill</title>
    <style>
        body { font-family: 'Georgia', serif; background-color: #f4ece4; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; color: #4e342e; }
        .bill-container { background: #fff; padding: 40px; width: 100%; max-width: 700px; border: 2px solid #8d6e63; border-radius: 8px; box-shadow: 0 4px 15px rgba(93, 64, 55, 0.2); position: relative; }
        .bill-container::before { content: ''; position: absolute; top: 10px; left: 10px; right: 10px; bottom: 10px; border: 1px dashed #a1887f; pointer-events: none; }
        h1 { text-align: center; color: #3e2723; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 2px; border-bottom: 2px solid #8d6e63; padding-bottom: 15px; }
        .cafe-info { text-align: center; margin-bottom: 24px; font-style: italic; }
        .bill-details { margin-bottom: 20px; }
        .detail-row { display: flex; justify-content: space-between; margin-bottom: 10px; border-bottom: 1px dotted #d7ccc8; padding-bottom: 6px; }
        .detail-label { font-weight: bold; color: #5d4037; }
        .detail-value { color: #3e2723; text-align: right; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border-bottom: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #efe6dc; color: #3e2723; }
        .total { text-align: right; font-weight: bold; font-size: 20px; color: #5d4037; margin-top: 12px; }
        .footer-note { text-align: center; margin-top: 20px; font-size: 0.95em; color: #795548; }
        .actions { margin-top: 24px; display: flex; gap: 15px; justify-content: center; }
        .btn { padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-family: sans-serif; text-decoration: none; transition: background 0.3s; font-weight: bold; }
        .print-btn { background-color: #5d4037; color: #fff; }
        .print-btn:hover { background-color: #3e2723; }
        .home-btn { background-color: transparent; border: 1px solid #5d4037; color: #5d4037; }
        .home-btn:hover { background-color: #efebe9; }
        @media print { body { background: white; } .bill-container { box-shadow: none; border: 2px solid #000; } .actions { display: none; } }
    </style>
</head>
<body>

<div class="bill-container">
    <h1>Order Receipt</h1>
    <div class="cafe-info">
        <p>Cafe Food Talk</p>
        <p>Thank you for your order!</p>
    </div>
    <div class="bill-details">
        <div class="detail-row"><span class="detail-label">Order ID</span><span class="detail-value">#<?php echo str_pad($order['id'], 5, '0', STR_PAD_LEFT); ?></span></div>
        <div class="detail-row"><span class="detail-label">Customer Name</span><span class="detail-value"><?php echo htmlspecialchars($order['name']); ?></span></div>
        <div class="detail-row"><span class="detail-label">Email</span><span class="detail-value"><?php echo htmlspecialchars($order['email']); ?></span></div>
        <div class="detail-row"><span class="detail-label">Phone</span><span class="detail-value"><?php echo htmlspecialchars($order['phone']); ?></span></div>
        <div class="detail-row"><span class="detail-label">Address</span><span class="detail-value"><?php echo htmlspecialchars($order['address']); ?></span></div>
        <div class="detail-row"><span class="detail-label">Payment Mode</span><span class="detail-value"><?php echo htmlspecialchars($order['payment_mode']); ?></span></div>
        <?php if(isset($order['order_date'])): ?>
        <div class="detail-row"><span class="detail-label">Date</span><span class="detail-value"><?php echo htmlspecialchars($order['order_date']); ?></span></div>
        <?php endif; ?>
    </div>
    <table>
        <tr>
            <th>Item</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Subtotal</th>
        </tr>
        <?php 
        $total_price = 0;
        if ($items_result && mysqli_num_rows($items_result) > 0) {
            while ($item = mysqli_fetch_assoc($items_result)):
                $subtotal = $item['price'] * $item['quantity'];
                $total_price += $subtotal;
        ?>
        <tr>
            <td><?php echo htmlspecialchars($item['item_name']); ?></td>
            <td>₹<?php echo number_format($item['price'], 2); ?></td>
            <td><?php echo $item['quantity']; ?></td>
            <td>₹<?php echo number_format($subtotal, 2); ?></td>
        </tr>
        <?php endwhile; } ?>
    </table>
    <p class="total">Total: ₹<?php echo number_format($total_price, 2); ?></p>
    <div class="footer-note">
        <p>Please keep this receipt for your records.</p>
        <p>For any queries, contact us at support@cafefoodtalk.com.</p>
    </div>
    <div class="actions">
        <button onclick="window.print()" class="btn print-btn">Print Receipt</button>
        <a href="task3.php" class="btn home-btn">Back to Home</a>
    </div>
</div>

</body>
</html>
