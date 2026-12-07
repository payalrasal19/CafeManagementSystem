<?php
include("includes/db_new.php");
session_start();

if (!isset($_SESSION['customer_id'])) {
    header("Location: customer_login.php");
    exit();
}

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    die("<h3 style='text-align:center'>No order to process. <a href='menu_new.php'>Go to Menu</a></h3>");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Customer details
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $payment_mode = mysqli_real_escape_string($conn, $_POST['payment_mode']);

    // Create order_items1 table if not exists
    $create_table_sql = "CREATE TABLE IF NOT EXISTS order_items1 (
        id INT AUTO_INCREMENT PRIMARY KEY,
        order_id INT,
        item_name VARCHAR(255),
        price DECIMAL(10,2),
        quantity INT
    )";
    mysqli_query($conn, $create_table_sql);

    // Insert into orders1 table
    $sql = "INSERT INTO orders1 (name, email, address, phone, payment_mode)
            VALUES ('$name', '$email', '$address', '$phone', '$payment_mode')";

    if (mysqli_query($conn, $sql)) {
        $order_id = mysqli_insert_id($conn);

        // Insert items
        foreach ($_SESSION['cart'] as $item) {
            $item_name = mysqli_real_escape_string($conn, $item['name']);
            $price = floatval($item['price']);
            $quantity = intval($item['quantity']);

            $item_sql = "INSERT INTO order_items1 (order_id, item_name, price, quantity)
                         VALUES ('$order_id', '$item_name', '$price', '$quantity')";
            if (!mysqli_query($conn, $item_sql)) {
                // Log error or handle it? 
                // For now, continue.
            }
        }

        // clear cart
        unset($_SESSION['cart']);
        $_SESSION['order_placed'] = true;

        // Redirect to bill1.php
        header("Location: bill1.php?id=" . $order_id);
        exit();

    } else {
        die("Database Error: " . mysqli_error($conn));
    }
}
?>
