<?php
session_start();

// Initialize the cart if it doesn't exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

include("includes/db_new.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['item_id'], $_POST['item_name'], $_POST['item_price'], $_POST['quantity'])) {
        $item_id = $_POST['item_id'];
        $item_name = $_POST['item_name'];
        $item_price = $_POST['item_price'];
        $quantity = $_POST['quantity'];

        // Check if the item is already in the cart
        $item_exists = false;
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['item_id'] == $item_id) {
                $item['quantity'] += $quantity;
                $item_exists = true;
                break;
            }
        }

        // If the item is not in the cart, add it
        if (!$item_exists) {
            $item = array(
                'item_id' => $item_id,
                'name' => $item_name,
                'price' => $item_price,
                'quantity' => $quantity
            );
            $_SESSION['cart'][] = $item;
        }

        $returnUrl = isset($_POST['return']) ? $_POST['return'] : 'menu.php';
        header("Location: " . $returnUrl);
        exit();
    }
}
?>
