<?php
include("includes/db_new.php"); // Include your database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['item_id']) && isset($_POST['status'])) {
    $orderId = $_POST['item_id'];
    $status = $_POST['status'];

    $sql = "UPDATE orders SET order_status = '$status' WHERE order_id = $orderId";

    if ($conn->query($sql) === TRUE) {
        echo "success";
    } else {
        echo "error";
    }
} else {
    echo "invalid request";
}

$conn->close();
?>
