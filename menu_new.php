<?php
include 'db_new.php';
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_to_cart'])) { 
    // Collect and sanitize item details
    $item_name = $conn->real_escape_string($_POST['item_name']);
    $price = (float)$_POST['item_price'];
    $quantity = (int)$_POST['quantity'];  
    // Collect and sanitize customer details (from hidden fields)
    $customer_name = $conn->real_escape_string($_POST['customer_name'] ?: 'Guest');
    $mobile_no = $conn->real_escape_string($_POST['mobile_no'] ?: 'N/A');
    $status = 'New Order'; // Default status for a new order
    if ($quantity < 1) {
        $quantity = 1;
    }
    // SQL statement using the exact column names: customer_name, itm_nem, status, quantity, price, mobile_no
    $sql = "INSERT INTO orders (customer_name, itm_nem, status, quantity, price, mobile_no) VALUES (?, ?, ?, ?, ?, ?)";
    // Prepare the statement for security
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        // Bind parameters: s=string, s=string, s=string, i=integer, d=double, s=string
        $stmt->bind_param("sssids", $customer_name, $item_name, $status, $quantity, $price, $mobile_no); 
        if ($stmt->execute()) {
            // Success notification
            echo "<script>alert('Order for \"$item_name\" placed successfully for $customer_name!');</script>";
        } else {
            // Error notification
            echo "<script>alert('Error placing order: " . $stmt->error . "');</script>";
        }
        $stmt->close();
    } else {
        echo "<script>alert('Database error: Could not prepare statement.');</script>";
    }
}
// ----------------------------------------------------------------------
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Café Food Talk - Menu</title>
    <!-- Ensure menu_new.css is in the same directory for styling -->
    <link rel="stylesheet" href="css/menu_new.css"> 
</head>
<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <div class="logo">
            <div class="logo-text" style="font-size: 1.5rem; font-weight: bold; color: #ff9800;">
                CAFÉ FOOD TALK
            </div>
        </div>

        <nav>
            <a href="task3.php">HOME</a>
            <a href="abt.php">ABOUT</a>
            <a href="menu_new.php">MENU</a>
            <a href="event.php">EVENTS</a>
            <a href="contact.php">CONTACT</a>
<a href="order_new.php">ORDER</a>
            <a href="customer_login.php" class="login-btn">Login</a>
        </nav>
    </header>


    <!-- MENU SECTION -->
    <section id="menu" class="menu-section">
        <h2 class="menu-title"><span>Our</span> Menu</h2>

        <!-- Customer Input Form for Order Details -->
        <!-- <div class="customer-form">
            <h4>1. Enter Customer Details</h4>
            <label for="customerName">Customer Name</label>
            <input type="text" id="customerName" placeholder="Your Name" required>

            <label for="mobileNumber">Mobile Number</label>
            <input type="text" id="mobileNumber" placeholder="Mobile No. (Optional)">
        </div> -->

        <script>
            // JavaScript to store customer inputs and update hidden fields on all forms
            document.addEventListener('DOMContentLoaded', () => {
                const customerNameInput = document.getElementById('customerName');
                const mobileNumberInput = document.getElementById('mobileNumber');
                
                // Function to update hidden fields in all forms
                const updateHiddenFields = () => {
                    const name = customerNameInput.value.trim();
                    const mobile = mobileNumberInput.value.trim();
                    
                    // Update all hidden fields on the page with customer details
                    document.querySelectorAll('input[name="customer_name"]').forEach(input => input.value = name);
                    document.querySelectorAll('input[name="mobile_no"]').forEach(input => input.value = mobile);
                };

                // Attach listeners to update hidden fields whenever input changes
                customerNameInput.addEventListener('input', updateHiddenFields);
                mobileNumberInput.addEventListener('input', updateHiddenFields);

                // Initial update on page load
                updateHiddenFields();
            });
        </script>
        
        <div class="menu-container">

            <!-- ITEM 1: Classic Beef Burger -->
            <form method="POST" action="">
                <div class="menu-card">
                    <div class="img-box">
                        <img src="https://placehold.co/600x400/795548/fff?text=Beef+Burger" onerror="this.src='gallary_1.jpg'">
                    </div>
                    <h3>Classic Beef Burger</h3>
                    <p>Fresh lettuce, cheese & juicy patty.</p>

                    <!-- Hidden fields for PHP processing -->
                    <input type="hidden" name="item_name" value="Classic Beef Burger">
                    <input type="hidden" name="item_price" value="199.00">
                    <input type="hidden" name="quantity" value="1">
                    <input type="hidden" name="customer_name" value=""> <!-- Populated by JS -->
                    <input type="hidden" name="mobile_no" value=""> <!-- Populated by JS -->

                    <div class="menu-bottom">
                        <span class="price">₹199</span>
                        <button type="submit" name="add_to_cart" class="cart-btn">Add to Cart</button>
                    </div>
                </div>
            </form>

            <!-- ITEM 2: Gen-Z Cheesy Burger -->
            <form method="POST" action="">
                <div class="menu-card">
                    <div class="img-box">
                        <img src="https://placehold.co/600x400/ff9800/fff?text=Cheesy+Burger" onerror="this.src='gallary_2.jpg'">
                    </div>
                    <h3>Gen-Z Cheesy Burger</h3>
                    <p>Extra cheese + secret spicy sauce.</p>

                    <input type="hidden" name="item_name" value="Gen-Z Cheesy Burger">
                    <input type="hidden" name="item_price" value="239.00">
                    <input type="hidden" name="quantity" value="1">
                    <input type="hidden" name="customer_name" value=""> 
                    <input type="hidden" name="mobile_no" value=""> 

                    <div class="menu-bottom">
                        <span class="price">₹239</span>
                        <button type="submit" name="add_to_cart" class="cart-btn">Add to Cart</button>
                    </div>
                </div>
            </form>

            <!-- ITEM 3: Veggie Delight Burger -->
            <form method="POST" action="">
                <div class="menu-card">
                    <div class="img-box">
                        <img src="https://placehold.co/600x400/5d4037/fff?text=Veggie+Burger" onerror="this.src='image/buger.jpg'">
                    </div>
                    <h3>Veggie Delight Burger</h3>
                    <p>Plant-based patty with fresh guacamole.</p>

                    <input type="hidden" name="item_name" value="Veggie Delight Burger">
                    <input type="hidden" name="item_price" value="185.00">
                    <input type="hidden" name="quantity" value="1">
                    <input type="hidden" name="customer_name" value=""> 
                    <input type="hidden" name="mobile_no" value=""> 

                    <div class="menu-bottom">
                        <span class="price">₹185</span>
                        <button type="submit" name="add_to_cart" class="cart-btn">Add to Cart</button>
                    </div>
                </div>
            </form>

            <!-- ITEM 4: Margherita Pizza -->
            <form method="POST" action="">
                <div class="menu-card">
                    <div class="img-box">
                        <img src="https://placehold.co/600x400/5d4037/fff?text=Margherita+Pizza" onerror="this.src='image/pizza.jpg'">
                    </div>
                    <h3>Margherita Pizza</h3>
                    <p>Classic tomato sauce and mozzarella.</p>

                    <input type="hidden" name="item_name" value="Margherita Pizza">
                    <input type="hidden" name="item_price" value="349.00">
                    <input type="hidden" name="quantity" value="1">
                    <input type="hidden" name="customer_name" value=""> 
                    <input type="hidden" name="mobile_no" value=""> 

                    <div class="menu-bottom">
                        <span class="price">₹349</span>
                        <button type="submit" name="add_to_cart" class="cart-btn">Add to Cart</button>
                    </div>
                </div>
            </form>

            <!-- ITEM 5: Red Velvet Slice -->
            <form method="POST" action="">
                <div class="menu-card">
                    <div class="img-box">
                        <img src="https://placehold.co/600x400/795548/fff?text=Cake+Slice" onerror="this.src='cake.jpg'">
                    </div>
                    <h3>Red Velvet Slice</h3>
                    <p>Rich cocoa sponge with cream cheese frosting.</p>

                    <input type="hidden" name="item_name" value="Red Velvet Slice">
                    <input type="hidden" name="item_price" value="149.00">
                    <input type="hidden" name="quantity" value="1">
                    <input type="hidden" name="customer_name" value=""> 
                    <input type="hidden" name="mobile_no" value=""> 

                    <div class="menu-bottom">
                        <span class="price">₹149</span>
                        <button type="submit" name="add_to_cart" class="cart-btn">Add to Cart</button>
                    </div>
                </div>
            </form>

            <!-- ITEM 6: Iced Chocolate Frappe -->
            <form method="POST" action="">
                <div class="menu-card">
                    <div class="img-box">
                        <img src="https://placehold.co/600x400/ff9800/fff?text=Iced+Frappe" onerror="this.src='image/chocolate_Drink.jpg'">
                    </div>
                    <h3>Iced Chocolate Frappe</h3>
                    <p>Rich, cold blend of chocolate and cream.</p>

                    <input type="hidden" name="item_name" value="Iced Chocolate Frappe">
                    <input type="hidden" name="item_price" value="160.00">
                    <input type="hidden" name="quantity" value="1">
                    <input type="hidden" name="customer_name" value=""> 
                    <input type="hidden" name="mobile_no" value=""> 

                    <div class="menu-bottom">
                        <span class="price">₹160</span>
                        <button type="submit" name="add_to_cart" class="cart-btn">Add to Cart</button>
                    </div>
                </div>
            </form>

            <!-- ITEM 7: Signature Hot Chocolate -->
            <form method="POST" action="">
                <div class="menu-card">
                    <div class="img-box">
                        <img src="https://placehold.co/600x400/5d4037/fff?text=Hot+Chocolate" onerror="this.src='image/chocolate.jpg'">
                    </div>
                    <h3>Signature Hot Chocolate</h3>
                    <p>Warm, velvety chocolate with marshmallows.</p>

                    <input type="hidden" name="item_name" value="Signature Hot Chocolate">
                    <input type="hidden" name="item_price" value="140.00">
                    <input type="hidden" name="quantity" value="1">
                    <input type="hidden" name="customer_name" value=""> 
                    <input type="hidden" name="mobile_no" value=""> 

                    <div class="menu-bottom">
                        <span class="price">₹140</span>
                        <button type="submit" name="add_to_cart" class="cart-btn">Add to Cart</button>
                    </div>
                </div>
            </form>

            <!-- ITEM 8: Creamy Alfredo Pasta -->
            <form method="POST" action="">
                <div class="menu-card">
                    <div class="img-box">
                        <img src="https://placehold.co/600x400/795548/fff?text=Alfredo+Pasta" onerror="this.src='gallary_5.jpg'">
                    </div>
                    <h3>Creamy Alfredo Pasta</h3>
                    <p>Fettuccine in a rich Parmesan cream sauce.</p>

                    <input type="hidden" name="item_name" value="Creamy Alfredo Pasta">
                    <input type="hidden" name="item_price" value="260.00">
                    <input type="hidden" name="quantity" value="1">
                    <input type="hidden" name="customer_name" value=""> 
                    <input type="hidden" name="mobile_no" value=""> 

                    <div class="menu-bottom">
                        <span class="price">₹260</span>
                        <button type="submit" name="add_to_cart" class="cart-btn">Add to Cart</button>
                    </div>
                </div>
            </form>

            <!-- ITEM 9: Spicy Arrabbiata Pasta -->
            <form method="POST" action="">
                <div class="menu-card">
                    <div class="img-box">
                        <img src="https://placehold.co/600x400/ff9800/fff?text=Arrabbiata+Pasta" onerror="this.src='gallary_4.jpg'">
                    </div>
                    <h3>Spicy Arrabbiata Pasta</h3>
                    <p>Penne pasta with a fiery tomato sauce.</p>

                    <input type="hidden" name="item_name" value="Spicy Arrabbiata Pasta">
                    <input type="hidden" name="item_price" value="240.00">
                    <input type="hidden" name="quantity" value="1">
                    <input type="hidden" name="customer_name" value=""> 
                    <input type="hidden" name="mobile_no" value=""> 

                    <div class="menu-bottom">
                        <span class="price">₹240</span>
                        <button type="submit" name="add_to_cart" class="cart-btn">Add to Cart</button>
                    </div>
                </div>
            </form>

            <!-- ITEM 10: Masala Maggi -->
            <form method="POST" action="">
                <div class="menu-card">
                    <div class="img-box">
                        <img src="https://placehold.co/600x400/5d4037/fff?text=Masala+Maggi" onerror="this.src='gallary_3.jpg'">
                    </div>
                    <h3>Masala Maggi</h3>
                    <p>Nostalgic 2-minute noodles, spicy and hot.</p>

                    <input type="hidden" name="item_name" value="Masala Maggi">
                    <input type="hidden" name="item_price" value="80.00">
                    <input type="hidden" name="quantity" value="1">
                    <input type="hidden" name="customer_name" value=""> 
                    <input type="hidden" name="mobile_no" value=""> 

                    <div class="menu-bottom">
                        <span class="price">₹80</span>
                        <button type="submit" name="add_to_cart" class="cart-btn">Add to Cart</button>
                    </div>
                </div>
            </form>
        </div>
    </section>


    <!-- FOOTER -->
    <footer class="footer">
        <p>© 2025 Cafe Food Talk | Flavours That Matter.</p>
    </footer>

</body>
</html>
