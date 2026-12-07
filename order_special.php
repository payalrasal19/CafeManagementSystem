<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Café Specials & Discounts</title>

<style>
    /* ---------- GLOBAL ---------- */
    body {
        margin: 0;
        padding: 0;
        font-family: Poppins, sans-serif;
        background: #f3e8d8; 
    }

    /* ---------- NAVBAR ---------- */
    .navbar {
        width: 100%;
        background: #5a3b1e;
        padding: 15px 40px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: sticky;
        top: 0;
        z-index: 10;
        box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    }

    .navbar .logo {
        font-size: 26px;
        font-weight: 600;
        color: #ffffff;
        letter-spacing: 1px;
    }

    .navbar .logo span {
        color: #b87333;
    }

    .nav-links a {
        color: #fff;
        margin-left: 10px;
        text-decoration: none;
        font-size: 16px;
        font-weight: 500;
        transition: 0.3s;
        right: 50px;
    }

    .nav-links a:hover {
        color: #b87333;
    }

    /* ---------- HEADER ---------- */
    .header { 
        padding: 20px 30px;
        text-align: center;
        color: #fff;
        font-size: 28px;
        font-weight: 600;
        letter-spacing: 1px;
        margin-top: 5px;
    }

     .header span {
        color: #5a3c20ff;
    } 

    /* ---------- GRID ---------- */
    .container {
        width: 90%;
        margin: 40px auto;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 25px;
    }

    /* ---------- ITEM CARD ---------- */
    .card {
        background: #ffffff;
        border-radius: 16px;
        overflow: hidden;
        position: relative;
        box-shadow: 0 4px 18px rgba(0,0,0,0.2);
        transition: transform 0.3s ease;
        border-left: 6px solid #b87333;
    }

    .card:hover {
        transform: translateY(-8px);
    }

    .card img {
        width: 100%;
        height: 180px;
        object-fit: cover;
    }

    .content {
        padding: 15px;
        color: #5a3b1e;
    }

    .content h3 {
        margin: 5px 0;
        font-size: 22px;
        font-weight: 600;
    }

    .desc {
        font-size: 14px;
        opacity: 0.8;
    }

    .price-box {
        margin-top: 10px;
        font-size: 18px;
        font-weight: bold;
    }

    .old-price {
        text-decoration: line-through;
        color: #a57a5a;
        margin-right: 8px;
    }

    .new-price {
        color: #b87333;
    }

    /* ---------- BUTTON ---------- */
    .order-btn {
        display: block;
        width: 100%;
        padding: 12px;
        background: #5a3b1e;
        color: #fff;
        text-align: center;
        font-size: 16px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        border-radius: 0 0 14px 14px;
        transition: 0.2s;
    }

    .order-btn:hover {
        background: #3a2411;
    }

    /* ---------- DISCOUNT TAG ---------- */
    .discount-badge {
        position: absolute;
        top: 12px;
        right: 12px;
        background: #b87333;
        color: #fff;
        padding: 6px 10px;
        font-size: 13px;
        font-weight: bold;
        border-radius: 5px;
    }
</style>

</head>
<body>

<!-- ⭐ NAVBAR -->
<div class="navbar">
    <div class="logo">FoodTalk <span>Café</span></div>

    <div class="nav-links">
        <a href="task3.php">Home</a>
        <a href="menu_neww.php">Menu</a>
        <a href="event.php">Events</a>
        
        
    </div>
</div>

<!-- HEADER -->
<div class="header">
     <span>Today’s Special Items & Discounts</span>  ☕
</div>

<!-- SPECIAL ITEMS -->
<div class="container">

    <!-- ITEM 1 -->
    <div class="card">
        <span class="discount-badge">20% OFF</span>
        <img src="https://images.unsplash.com/photo-1600891964599-f61ba0e24092" alt="Burger">
        <div class="content">
            <h3>Classic Café Burger</h3>
            <p class="desc">Grilled patty, cheese, onions & café-style dressing.</p>
            <div class="price-box">
                <span class="old-price">₹220</span>
                <span class="new-price">₹176</span>
            </div>
        </div>
        <form action="add_to_cart.php" method="post">
            <input type="hidden" name="item_id" value="special_burger">
            <input type="hidden" name="item_name" value="Classic Café Burger">
            <input type="hidden" name="item_price" value="176">
            <input type="hidden" name="quantity" value="1">
            <input type="hidden" name="return" value="checkout.php">
            <button type="submit" class="order-btn">Order Now</button>
        </form>
    </div>

    <!-- ITEM 2 -->
    <div class="card">
        <span class="discount-badge">30% OFF</span>
        <img src="https://images.unsplash.com/photo-1540189549336-e6e99c3679fe" alt="Coffee">
        <div class="content">
            <h3>Caramel Latte</h3>
            <p class="desc">A smooth blend with sweet caramel drizzle.</p>
            <div class="price-box">
                <span class="old-price">₹180</span>
                <span class="new-price">₹126</span>
            </div>
        </div>
        <form action="add_to_cart.php" method="post">
            <input type="hidden" name="item_id" value="special_latte">
            <input type="hidden" name="item_name" value="Caramel Latte">
            <input type="hidden" name="item_price" value="126">
            <input type="hidden" name="quantity" value="1">
            <input type="hidden" name="return" value="checkout.php">
            <button type="submit" class="order-btn">Order Now</button>
        </form>
    </div>

    <!-- ITEM 3 -->
    <div class="card">
        <span class="discount-badge">15% OFF</span>
        <img src="pasta.jpg" alt="Pasta">
        <div class="content">
            <h3>Italian White Sauce Pasta</h3>
            <p class="desc">Creamy, cheesy & café-style seasoning.</p>
            <div class="price-box">
                <span class="old-price">₹260</span>
                <span class="new-price">₹221</span>
            </div>
        </div>
        <form action="add_to_cart.php" method="post">
            <input type="hidden" name="item_id" value="special_pasta">
            <input type="hidden" name="item_name" value="Italian White Sauce Pasta">
            <input type="hidden" name="item_price" value="221">
            <input type="hidden" name="quantity" value="1">
            <input type="hidden" name="return" value="checkout.php">
            <button type="submit" class="order-btn">Order Now</button>
        </form>
    </div>

    <!-- ITEM 4 -->
    <div class="card">
        <span class="discount-badge">25% OFF</span>
        <img src="image/Sandwich.jpg" alt="Sandwich">
        <div class="content">
            <h3>Grilled Veg Sandwich</h3>
            <p class="desc">Served with café green chutney & cheese.</p>
            <div class="price-box">
                <span class="old-price">₹150</span>
                <span class="new-price">₹112</span>
            </div>
        </div>
        <form action="add_to_cart.php" method="post">
            <input type="hidden" name="item_id" value="special_sandwich">
            <input type="hidden" name="item_name" value="Grilled Veg Sandwich">
            <input type="hidden" name="item_price" value="112">
            <input type="hidden" name="quantity" value="1">
            <input type="hidden" name="return" value="checkout.php">
            <button type="submit" class="order-btn">Order Now</button>
        </form>

    </div>

    <!-- ITEM 5 -->
    <div class="card">
        <span class="discount-badge">40% OFF</span>
        <img src="image/cheesyfries.png" alt="Cheesy Fries">
        <div class="content">
            <h3>Loaded Cheesy Fries</h3>
            <p class="desc">Golden fries topped with cheese & herbs.</p>
            <div class="price-box">
                <span class="old-price">₹200</span>
                <span class="new-price">₹120</span>
            </div>
        </div>
        <form action="add_to_cart.php" method="post">
            <input type="hidden" name="item_id" value="special_fries">
            <input type="hidden" name="item_name" value="Loaded Cheesy Fries">
            <input type="hidden" name="item_price" value="120">
            <input type="hidden" name="quantity" value="1">
            <input type="hidden" name="return" value="checkout.php">
            <button type="submit" class="order-btn">Order Now</button>
        </form>
    </div>

    <!-- ITEM 6 -->
    <div class="card">
        <span class="discount-badge">35% OFF</span>
        <img src="image/brownie.png" alt="Brownie Sundae">
        <div class="content">
            <h3>Brownie Ice-Cream Sundae</h3>
            <p class="desc">Warm brownie, vanilla scoop, chocolate drizzle.</p>
            <div class="price-box">
                <span class="old-price">₹240</span>
                <span class="new-price">₹156</span>
            </div>
        </div>
        <form action="add_to_cart.php" method="post">
            <input type="hidden" name="item_id" value="special_brownie">
            <input type="hidden" name="item_name" value="Brownie Ice-Cream Sundae">
            <input type="hidden" name="item_price" value="156">
            <input type="hidden" name="quantity" value="1">
            <input type="hidden" name="return" value="checkout.php">
            <button type="submit" class="order-btn">Order Now</button>
        </form>
    </div>

</div>

</body>
</html>
