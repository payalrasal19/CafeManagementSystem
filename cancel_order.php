<?php
session_start();

// Clear the cart
unset($_SESSION['cart']);

// Display a confirmation message
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Cancelled</title>
    <style>
        body {
            font-family: sans-serif;
            text-align: center;
            margin-top: 50px;
        }
        .message {
            color: #f44336;
            font-size: 24px;
            margin-bottom: 20px;
        }
        .back-button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="message">Your order has been cancelled.</div>
    <a href="menu_neww.php" class="back-button">Back to Menu</a>
</body>
</html>
