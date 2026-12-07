<?php
include("includes/db_new.php");
session_start();
$customer = null;
if (isset($_SESSION['customer_id'])) {
    $cid = intval($_SESSION['customer_id']);
    $res = mysqli_query($conn, "SELECT full_name, email, phone, address FROM customers WHERE customer_id=$cid");
    if ($res && mysqli_num_rows($res) === 1) {
        $customer = mysqli_fetch_assoc($res);
    }
}
if (!isset($_SESSION['customer_id'])) {
    header("Location: customer_login.php");
    exit();
}
$total_amount = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $total_amount += floatval($item['price']) * intval($item['quantity']);
    }
}
?>
<?php if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])): ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Place Order</title>
    <style>
        :root { --brown: #8b3e06; --dark-brown: #5a2603; --cream: #f8e9d5; }
        body { font-family: 'Poppins', sans-serif; background: #f3e9dc; margin: 0; padding: 40px 20px; }
        .confirm-card { background: #fff; padding: 24px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); max-width: 680px; margin: 0 auto; }
        h2 { color: var(--brown); margin: 0 0 14px; }
        .detail-row { display: flex; justify-content: space-between; border-bottom: 1px solid #eee; padding: 10px 0; }
        .detail-label { color: var(--brown); font-weight: 600; }
        .amount { font-size: 22px; font-weight: 700; color: var(--dark-brown); text-align: right; margin-top: 10px; }
        .place-btn { background: var(--brown); color: #fff; padding: 12px 24px; border: none; border-radius: 6px; cursor: pointer; width: 100%; font-size: 16px; margin-top: 18px; }
        .place-btn:hover { background: var(--dark-brown); }
        .form-inputs label { display: block; margin: 8px 0 4px; color: var(--brown); font-weight: 600; }
        .form-inputs input, .form-inputs textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; }
    </style>
    </head>
<body>
    <?php if ($customer): ?>
        <div class="confirm-card">
            <h2>Confirm Your Order</h2>
            <div class="detail-row"><span class="detail-label">Name</span><span><?php echo htmlspecialchars($customer['full_name']); ?></span></div>
            <div class="detail-row"><span class="detail-label">Email</span><span><?php echo htmlspecialchars($customer['email']); ?></span></div>
            <div class="detail-row"><span class="detail-label">Phone</span><span><?php echo htmlspecialchars($customer['phone']); ?></span></div>
            <div class="detail-row"><span class="detail-label">Address</span><span><?php echo htmlspecialchars($customer['address']); ?></span></div>
            <div class="amount">Total Amount: ₹<?php echo number_format($total_amount, 2); ?></div>
            <form action="process_order1.php" method="post">
                <input type="hidden" name="name" value="<?php echo htmlspecialchars($customer['full_name']); ?>">
                <input type="hidden" name="email" value="<?php echo htmlspecialchars($customer['email']); ?>">
                <input type="hidden" name="phone" value="<?php echo htmlspecialchars($customer['phone']); ?>">
                <input type="hidden" name="address" value="<?php echo htmlspecialchars($customer['address']); ?>">
                <input type="hidden" name="payment_mode" value="COD">
                <button type="submit" class="place-btn">Place Order</button>
            </form>
        </div>
    <?php else: ?>
        <div class="confirm-card">
            <h2>Enter Your Details</h2>
            <div class="amount">Total Amount: ₹<?php echo number_format($total_amount, 2); ?></div>
            <form action="process_order1.php" method="post" class="form-inputs">
                <label>Name</label>
                <input type="text" name="name" required>
                <label>Email</label>
                <input type="email" name="email" required>
                <label>Address</label>
                <textarea name="address" required></textarea>
                <label>Phone</label>
                <input type="text" name="phone" required>
                <input type="hidden" name="payment_mode" value="COD">
                <button type="submit" class="place-btn">Place Order</button>
            </form>
        </div>
    <?php endif; ?>
    <?php if(isset($_SESSION['order_placed']) && $_SESSION['order_placed'] === true): ?>
        <script>alert('Your order has been placed successfully!');</script>
        <?php unset($_SESSION['order_placed']); ?>
    <?php endif; ?>
</body>
</html>
<?php else: ?>
    <p style="text-align:center">Your cart is empty.</p>
<?php endif; ?>
