<?php
session_start();

if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Order Confirmation</title>
        <style>
            body {
                font-family: sans-serif;
                margin: 20px;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 20px;
            }
            th, td {
                border: 1px solid #ddd;
                padding: 8px;
                text-align: left;
            }
            th {
                background-color: #f2f2f2;
            }
            .total {
                font-weight: bold;
                text-align: right;
            }
            .order-button, .cancel-button {
                padding: 10px 15px;
                border: none;
                border-radius: 5px;
                cursor: pointer;
                margin-top: 10px;
                display: inline-block;
                margin: 20px 10px;
            }
            .order-button {
                background-color: #4CAF50;
                color: white;
            }
            .cancel-button {
                background-color: #ac5f2bff;
                color: white;
            }
        </style>
    </head>
    <body>
        <h2>Order Confirmation</h2>
        <table>
            <thead>
                <tr>
                    <th>Item Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $total = 0;
                foreach ($_SESSION['cart'] as $item) {
                    $subtotal = $item['price'] * $item['quantity'];
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($item['name']) . "</td>";
                    echo "<td>Rs." . number_format($item['price'], 2) . "</td>";
                    echo "<td>" . $item['quantity'] . "</td>";
                    echo "<td>Rs." . number_format($subtotal, 2) . "</td>";
                    echo "</tr>";
                    $total += $subtotal;
                }
                ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="total">Total:</td>
                    <td class="total">$<?php echo number_format($total, 2); ?></td>
                </tr>
            </tfoot>
        </table>

        <form action="checkout.php" method="post" onsubmit="return confirm('Are you sure you want to confirm your order and proceed to checkout?');">
            <button type="submit" class="order-button">Proceed to Checkout</button>
        </form>
        <form action="cancel_order.php" method="post" onsubmit="return confirm('Are you sure you want to cancel your order?');">
            <button type="submit" class="cancel-button">Cancel Order</button>
        </form>

    </body>
    </html>
    <?php
} else {
    echo "<p>Your cart is empty.</p>";
}
?>
