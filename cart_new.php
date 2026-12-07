<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Your Shopping Cart - FoodTalk Café</title>

<!-- GOOGLE FONT -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
    }

    body {
        background: #f4f0e8;
    }

    /* NAVBAR */
    .navbar {
        background: #9e5e34ff; 
        padding: 15px 50px;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 3px 10px rgba(0,0,0,0.2);
    }

    .navbar .logo {
        font-size: 28px;
        font-weight: 600;
        letter-spacing: 1px;
    }

    .navbar ul {
        list-style: none;
        display: flex;
        gap: 25px;
    }

    .navbar ul li a {
        text-decoration: none;
        color: white;
        font-weight: 500;
        transition: 0.3s ease;
    }

    .navbar ul li a:hover {
        color: #fcebd7;
    }

    /* CART CONTAINER */
    .cart-container {
        width: 70%;
        margin: 40px auto;
        background: white;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 3px 15px rgba(0,0,0,0.15);
    }

    .cart-title {
        font-size: 26px;
        font-weight: 600;
        color: #6d482cff;
        margin-bottom: 20px;
        text-align: center;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }

    table th {
        background: #7e5940ff;
        color: white;
        padding: 12px;
        font-size: 15px;
    }

    table td {
        padding: 15px;
        text-align: center;
        color: #5a3b19;
        border-bottom: 1px solid #e8d4c3;
    }

    .total {
        font-size: 20px;
        font-weight: bold;
        margin-top: 20px;
        color: #6d482dff;
    }

    /* BUTTONS */
    .btn {
        display: block;
        width: 100%;
        padding: 12px;
        margin: 12px 0;
        border-radius: 8px;
        border: none;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        text-align: center;
        text-decoration: none;
        transition: 0.3s ease;
    }

    .btn-update {
        background: #7a5238ff;
        color: white;
    }

    .btn-update:hover {
        background: #83593dff;
    }

    .btn-checkout {
        background: #996c49ff;
        color: white;
    }

    .btn-checkout:hover {
        background: #613e24ff;
    }

    .btn-continue {
        background: #745038ff;
        color: white;
    }

    .btn-continue:hover {
        background: #744020ff;
    }

    /* EMPTY CART MESSAGE */
    .empty-msg {
        text-align: center;
        padding: 25px 0;
        color: #7a441bff;
        font-size: 17px;
        font-weight: 500;
    }

</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">FoodTalk Café</div>
    <ul>
        <li><a href="task3.php">Home</a></li>
        <li><a href="menu_neww.php">Menu</a></li>
        <li><a href="event.php">Events</a></li>
        <li><a href="contact.php">Contact</a></li>
    </ul>
</div>

<!-- CART SECTION -->
<div class="cart-container">

    <h2 class="cart-title">YOUR SHOPPING CART</h2>

    <table>
        <tr>
            <th>Item</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Subtotal</th>
            <th>Action</th>
        </tr>

        <!-- SHOW EMPTY MESSAGE (You can replace with PHP loop later) -->
        <tr>
            <td colspan="5" class="empty-msg">Your cart is empty.</td>
        </tr>

    </table>

    <div class="total">Total: Rs.0.00</div>

    <button class="btn btn-update">Update Cart</button>

    <a href="checkout.php" class="btn btn-checkout">Proceed to Checkout</a>
    <a href="menu.php" class="btn btn-continue">Continue Shopping</a>

</div>

</body>
</html>
