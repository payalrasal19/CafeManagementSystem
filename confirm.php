<?php
session_start();

// Check if the cart is not empty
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
            .order-button {
                background-color: #4CAF50;
                color: white;
                padding: 10px 15px;
                border: none;
                border-radius: 5px;
                cursor: pointer;
                margin-top: 10px;
                display: block;
                margin: 20px auto;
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
                </tr>
            </thead>
            <tbody>
                <?php
                $total = 0;
                foreach ($_SESSION['cart'] as $item) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($item['name']) . "</td>";
                    echo "<td>$" . number_format($item['price'], 2) . "</td>";
                    echo "</tr>";
                    $total += $item['price'];
                }
                ?>
            </tbody>
            <tfoot>
                <tr>
                    <td class="total">Total:</td>
                    <td class="total">$<?php echo number_format($total, 2); ?></td>
                </tr>
            </tfoot>
        </table>

        <form action="process_orders.php" method="post">
            <button type="submit" class="order-button">Confirm Order</button>
        </form>

    </body>
    </html>
    <?php
} else {
    echo "<p>Your cart is empty.</p>";
}
?>
