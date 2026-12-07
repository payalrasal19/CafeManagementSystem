<?php
session_start();
include("includes/database.php");

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<script>alert('Your cart is empty!'); window.location.href='menu.php';</script>";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $total_price = 0;
    
    foreach ($_SESSION['cart'] as $item) {
        $total_price += $item['item_price'] * $item['quantity'];
    }
    
    $query = "INSERT INTO orders (customer_name, email, address, total_price) VALUES ('$name', '$email', '$address', '$total_price')";
    
    if (mysqli_query($conn, $query)) {
        $_SESSION['cart'] = [];
        echo "<script>alert('Order placed successfully!'); window.location.href='menu.php';</script>";
    } else {
        echo "<script>alert('Order failed, try again!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <h2>Checkout</h2>
</header>

<section>
    <h3>Order Summary</h3>
    <ul>
        <?php
        $total = 0;
        foreach ($_SESSION['cart'] as $item) {
            echo "<li>{$item['item_name']} - Quantity: {$item['quantity']} - $" . ($item['item_price'] * $item['quantity']) . "</li>";
            $total += $item['item_price'] * $item['quantity'];
        }
        ?>
    </ul>
    <p><strong>Total Price: $<?php echo $total; ?></strong></p>
</section>

<section>
    <h3>Enter Your Details</h3>
    <form method="post">
        <label>Name:</label>
        <input type="text" name="name" required>
        <label>Email:</label>
        <input type="email" name="email" required>
        <label>Address:</label>
        <textarea name="address" required></textarea>
        <button type="submit">Place Order</button>
    </form>
</section>
</body>
</html>
