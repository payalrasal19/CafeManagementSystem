<?php
session_start();

if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    // Calculate total price
    $total_price = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total_price += $item['price'] * $item['quantity'];
    }

    // Retrieve customer information from POST
    $name = isset($_POST['name']) ? htmlspecialchars($_POST['name']) : 'Guest';
    $email = isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '';
    $address = isset($_POST['address']) ? htmlspecialchars($_POST['address']) : '';
    $phone = isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : '';
    $payment_mode = isset($_POST['payment_mode']) ? htmlspecialchars($_POST['payment_mode']) : 'Not specified';

    // Database connection
    include("includes/database.php"); // Assuming database.php establishes $conn

    // Sanitize and prepare cart data for storage
    $cart_json = json_encode($_SESSION['cart']);

    // Insert order data into the database including total_price
    $sql = "INSERT INTO orders (customer_name, customer_email, customer_address, customer_phone, payment_mode, total_price, order_date, order_status, cart_items) 
            VALUES (?, ?, ?, ?, ?, ?, NOW(), 'Pending', ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssss", $name, $email, $address, $phone, $payment_mode, $total_price, $cart_json);

    if ($stmt->execute()) {
        $order_id = $stmt->insert_id; // Get the last inserted order ID

        echo "<!DOCTYPE html>";
        echo "<html lang='en'>";
        echo "<head>";
        echo "<meta charset='UTF-8'>";
        echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
        echo "<title>Order Processed</title>";
        echo "<style>";
        echo "body { font-family: 'Arial', sans-serif; background-color: #f7f7f7; margin: 0; padding: 0; display: flex; justify-content: center; align-items: center; min-height: 100vh; }";
        echo ".container { background-color: #fff; padding: 40px; border-radius: 12px; box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1); width: 90%; max-width: 700px; text-align: center; }";
        echo "h2 { color: #3498db; margin-bottom: 20px; }";
        echo "p { color: #555; line-height: 1.6; margin-bottom: 20px; }";
        echo ".order-details, .customer-info { text-align: left; margin-bottom: 30px; }";
        echo ".order-details h3, .customer-info h3 { color: #333; border-bottom: 2px solid #eee; padding-bottom: 15px; margin-bottom: 20px; }";
        echo ".order-details p, .customer-info p { margin-bottom: 10px; }";
        echo ".total-price { font-weight: bold; text-align: right; margin-top: 20px; color: #e74c3c; }";
        echo ".customer-info strong { display: inline-block; width: 100px; font-weight: bold; color: #333; }";
        echo "</style>";
        echo "</head>";
        echo "<body>";

        echo "<div class='container'>";
        echo "<h2>Order Processed</h2>";
        echo "<p>Thank you for your order!</p>";
        
        echo "<div class='order-details'>";
        echo "<h3>Order Details:</h3>";
        foreach ($_SESSION['cart'] as $item) {
            echo "<p>" . htmlspecialchars($item['name']) . " - ₹" . number_format($item['price'], 2) . " x " . $item['quantity'] . " = ₹" . number_format($item['price'] * $item['quantity'], 2) . "</p>";
        }
        echo "<p class='total-price'>Total: ₹" . number_format($total_price, 2) . "</p>";
        echo "</div>";

        echo "<div class='customer-info'>";
        echo "<h3>Customer Information:</h3>";
        echo "<p><strong>Name:</strong> " . $name . "</p>";
        echo "<p><strong>Email:</strong> " . $email . "</p>";
        echo "<p><strong>Address:</strong> " . $address . "</p>";
        echo "<p><strong>Phone:</strong> " . $phone . "</p>";
        echo "<p><strong>Payment Mode:</strong> " . $payment_mode . "</p>";
        echo "</div>";
  
        unset($_SESSION['cart']);

        echo "</div>";
        echo "</body></html>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();

} else {
    echo "<!DOCTYPE html>";
    echo "<html lang='en'>";
    echo "<head>";
    echo "<meta charset='UTF-8'>";
    echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
    echo "<title>No Order</title>";
    echo "<style> body { font-family: sans-serif; text-align: center; margin: 20px; }</style>";
    echo "</head>";
    echo "<body>";
    echo "<p>No order to process.</p>";
    echo "</body></html>";
}
?>
