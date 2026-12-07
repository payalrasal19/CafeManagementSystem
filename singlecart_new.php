<?php
session_start();
include("includes/db_new.php"); // Assuming this file establishes $conn

// --- PART 1: HANDLE ADD TO CART ACTION ---
$item_id = filter_input(INPUT_GET, 'item_id', FILTER_SANITIZE_NUMBER_INT);
$action = filter_input(INPUT_GET, 'action', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

if ($action == 'add' && $item_id) {
    // 1. Fetch item details securely
    $sql_item = "SELECT item_id, name, price FROM menu1 WHERE item_id = ?";
    $stmt = mysqli_prepare($conn, $sql_item);
    mysqli_stmt_bind_param($stmt, "i", $item_id);
    mysqli_stmt_execute($stmt);
    $result_item = mysqli_stmt_get_result($stmt);
    $item = mysqli_fetch_assoc($result_item);
    mysqli_stmt_close($stmt);

    if ($item) {
        // 2. Initialize cart if needed
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // 3. Add or increment item quantity
        if (array_key_exists($item_id, $_SESSION['cart'])) {
            $_SESSION['cart'][$item_id]['quantity']++;
        } else {
            $_SESSION['cart'][$item_id] = [
                'name' => $item['name'],
                'price' => $item['price'],
                'quantity' => 1,
            ];
        }
    }
    // Redirect to clear the GET parameters and prevent double submission
    header("Location: singlecart_new.php");
    exit();
}

// --- PART 2: FETCH MENU DATA FOR DISPLAY ---
$sql_menu = "SELECT * FROM menu1";
$data_menu = mysqli_query($conn, $sql_menu);

if (!$data_menu) {
    die("Database query failed: " . mysqli_error($conn));
}

// --- PART 3: CART CALCULATION LOGIC ---
$cart_items = $_SESSION['cart'] ?? [];
$subtotal = 0;
$tax_rate = 0.05; // 5% Tax rate

// Calculate subtotal
foreach ($cart_items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}

$tax = $subtotal * $tax_rate;
$grand_total = $subtotal + $tax;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Café Menu & Cart</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* --- General Setup & Layout --- */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f5f5f5;
            color: #333;
            padding-top: 80px;
        }

        .container {
            width: 90%;
            margin: auto;
            max-width: 1200px;
            display: flex;
            gap: 30px;
        }

        .menu-area {
            flex: 3;
        }

        /* Menu takes up 3/4 of space */
        .cart-area {
            flex: 1;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        /* Cart takes up 1/4 of space */

        h1,
        h2 {
            color: #6d4c41;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
        }

        /* --- Navbar Styles (As per screenshot) --- */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background-color: #3b2f2f;
            display: flex;
            align-items: center;
            padding: 10px 5%;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            z-index: 1000;
        }

        .logo-text {
            color: #fff;
            font-size: 24px;
            font-weight: bold;
            margin-right: 40px;
        }

        .logo-text .food-talk {
            color: #ffcc00;
            font-size: 18px;
            display: block;
            line-height: 1;
        }

        .nav-links {
            display: flex;
            flex-grow: 1;
        }

        .nav-links a {
            color: #fff;
            text-decoration: none;
            padding: 10px 15px;
            font-size: 16px;
            transition: color 0.3s;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: #ffcc00;
        }

        .login-buttons a {
            text-decoration: none;
            padding: 10px 20px;
            margin-left: 10px;
            border-radius: 5px;
            font-weight: bold;
        }

        .login-buttons .admin {
            background-color: #8d6e63;
            color: white;
            border: 2px solid #8d6e63;
        }

        .login-buttons .customer {
            background-color: transparent;
            color: #ffcc00;
            border: 2px solid #ffcc00;
        }

        /* --- Menu Card Styles (Retained) --- */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .menu-card {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.3s;
        }

        .card-image img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            display: block;
        }

        .card-content {
            padding: 15px;
        }

        .card-content h3 {
            margin-top: 0;
            color: #4e342e;
            font-size: 18px;
        }

        .card-content p.description {
            font-size: 13px;
            color: #666;
            height: 35px;
            overflow: hidden;
            margin-bottom: 10px;
        }

        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 15px 15px;
        }

        .price {
            font-size: 20px;
            color: #b58963;
            font-weight: bold;
        }

        .add-to-cart {
            background-color: #8d6e63;
            color: white;
            padding: 8px 12px;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .add-to-cart:hover {
            background-color: #6d4c41;
        }

        /* --- Cart Table Styles --- */
        .cart-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        .cart-table th,
        .cart-table td {
            padding: 8px 5px;
            text-align: left;
            font-size: 13px;
        }

        .cart-table th {
            background-color: #efefef;
        }

        .cart-table td:nth-child(2),
        .cart-table td:nth-child(3) {
            text-align: right;
        }

        /* Align numbers */

        .total-summary {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 2px solid #ddd;
        }

        .total-summary p {
            margin: 5px 0;
            display: flex;
            justify-content: space-between;
            font-size: 14px;
        }

        .total-summary h3 {
            margin-top: 10px;
            display: flex;
            justify-content: space-between;
            color: #4e342e;
        }

        .pdf-button {
            background-color: #b58963;
            color: white;
            padding: 10px;
            width: 100%;
            border: none;
            border-radius: 5px;
            margin-top: 15px;
            cursor: pointer;
        }
    </style>
</head>

<body>

    <div class="navbar">
        <div class="logo-text">
            CAFE <span style="color:#e06666;">FOOD</span>TALK
            <span class="food-talk">Flavors That Matter!</span>
        </div>
        <div class="nav-links">
            <a href="task3.php">HOME</a>
            <a href="abt.php">ABOUT</a>
            <a href="menu_neww.php" class="active">MENU</a>
            <a href="event.php">EVENTS</a>
            <a href="view_feedback.php">REVIEW</a>
            <a href="feedback2.php">CONTACT</a>
            <a href="order_confirmation.php">ORDER</a>
        </div>
        <div class="login-buttons">
            <a href="login_new.php" class="admin">Admin Login</a>
            <a href="customer_login.php" class="customer">Customer Login</a>
        </div>
    </div>

    <div class="container">

        <div class="menu-area">
            <h2>Menu Items</h2>
            <div class="menu-grid">

                <?php while ($item = mysqli_fetch_assoc($data_menu)): ?>

                    <div class="menu-card">
                        <div class="card-image">
                            <img src="uploads/<?php echo htmlspecialchars($item['file_upload']); ?>"
                                alt="<?php echo htmlspecialchars($item['name']); ?>">
                        </div>

                        <div class="card-content">
                            <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                            <p class="description"><?php echo htmlspecialchars($item['description']); ?></p>
                        </div>

                        <div class="card-footer">
                            <span class="price">₹ <?php echo htmlspecialchars(number_format($item['price'], 2)); ?></span>

                            <a href="?action=add&item_id=<?php echo $item['item_id']; ?>" class="add-to-cart">
                                🛒 Add
                            </a>
                        </div>
                    </div>

                <?php endwhile; ?>

            </div>
        </div>
        <div class="cart-area">
            <h2>Your Cart (Bill)</h2>

            <?php if (empty($cart_items)): ?>
                <p style="text-align: center; color: #999;">Your cart is empty. Add some items!</p>
            <?php else: ?>
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Qty</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart_items as $item): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['name']); ?></td>
                                <td><?php echo $item['quantity']; ?></td>
                                <td><?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div class="total-summary">
                    <p><span>Subtotal:</span> <span>₹ <?php echo number_format($subtotal, 2); ?></span></p>
                    <p><span>Tax (<?php echo $tax_rate * 100; ?>%):</span> <span>₹
                            <?php echo number_format($tax, 2); ?></span></p>
                    <h3><span>Grand Total:</span> <span>₹ <?php echo number_format($grand_total, 2); ?></span></h3>
                </div>

                <a href="generate_pdf.php" target="_blank">
                    
                </a>

            <?php endif; ?>
        </div>
    </div>
    <?php
    // Close database connection
    mysqli_close($conn);
    ?>
</body>

</html>
