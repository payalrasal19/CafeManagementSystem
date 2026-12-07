<?php
// view_order.php
include 'db_new.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<div style='color:red'>Invalid order id</div>";
    exit;
}

$id = (int)$_GET['id'];

$stmt = mysqli_prepare($conn, "SELECT * FROM orders WHERE order_id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$order = mysqli_fetch_assoc($res);

if (!$order) {
    echo "<div style='color:red'>Order not found</div>";
    exit;
}

// If order_items is JSON, decode and render nicely:
$items_html = "";
$items = json_decode($order['order_items'], true);
if (is_array($items)) {
    $items_html .= "<ul>";
    foreach ($items as $it) {
        $n = htmlspecialchars($it['name'] ?? $it['item'] ?? '');
        $q = intval($it['qty'] ?? $it['quantity'] ?? 1);
        $p = number_format(floatval($it['price'] ?? 0),2);
        $items_html .= "<li>{$n} &times; {$q} — ₹{$p}</li>";
    }
    $items_html .= "</ul>";
} else {
    $items_html = "<pre style='white-space:pre-wrap;'>".htmlspecialchars($order['order_items'])."</pre>";
}

?>
<h2 style="color:#6e552f;margin-top:0;">Order #<?= $order['order_id'] ?></h2>
<p><strong>Placed:</strong> <?= date("d M Y, H:i", strtotime($order['created_at'])) ?></p>
<p><strong>Customer:</strong> <?= htmlspecialchars($order['customer_name']) ?> &nbsp; | &nbsp; <strong>Phone:</strong> <?= htmlspecialchars($order['phone']) ?></p>
<p><strong>Address:</strong><br><small><?= nl2br(htmlspecialchars($order['address'])) ?></small></p>

<hr>
<h3>Items</h3>
<?= $items_html ?>

<hr>
<p><strong>Total:</strong> ₹ <?= number_format($order['total_amount'],2) ?></p>
<p><strong>Status:</strong> <?= htmlspecialchars($order['status']) ?></p>

<div style="margin-top:12px;">
  <form method="post" action="change_status.php" style="display:inline-block;">
    <input type="hidden" name="order_id" value="<?= $order['order_id'] ?>">
    <select name="status">
      <option <?= $order['status']=='Pending'?'selected':'' ?>>Pending</option>
      <option <?= $order['status']=='Processing'?'selected':'' ?>>Processing</option>
      <option <?= $order['status']=='Completed'?'selected':'' ?>>Completed</option>
      <option <?= $order['status']=='Cancelled'?'selected':'' ?>>Cancelled</option>
    </select>
    <button type="submit" style="margin-left:8px;padding:6px 8px;background:#be8632;border:0;color:#fff;border-radius:6px;">Change Status</button>
  </form>
</div>
