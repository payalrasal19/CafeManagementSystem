<?php
session_start();

// Check if the cart exists in the session
if (isset($_SESSION['cart'])) {
    // Return the cart as a JSON response
    header('Content-Type: application/json');
    echo json_encode($_SESSION['cart']);
} else {
    // Return an empty array if the cart is empty or doesn't exist
    header('Content-Type: application/json');
    echo json_encode(array());
}
?>
