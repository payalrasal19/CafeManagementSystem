<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Update cart quantities
    if (isset($_POST['update_cart'])) {
        foreach ($_POST['quantity'] as $item_id => $quantity) {
            if ($quantity > 0) {
                $_SESSION['cart'][$item_id]['quantity'] = $quantity;
            } else {
                unset($_SESSION['cart'][$item_id]); // Remove item if quantity is zero
            }
        }
    }
    
    // Remove individual item
    if (isset($_POST['remove_item'])) {
        $item_id = $_POST['remove_item'];
        unset($_SESSION['cart'][$item_id]);
    }
}

header("Location: cart.php"); // Redirect back to cart page
exit();
?>
