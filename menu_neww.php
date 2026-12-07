<?php
include("includes/db_new.php");
$sql = "SELECT * FROM menu1";
$data = mysqli_query($conn, $sql);
if (!$data) {
    die("Database query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Our Café Menu</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* --- General Setup & Colors --- */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            /* Use a lighter version of the hero section's background for the menu content */
            background-color: #f5f5f5; 
            color: #69442eff;
            /* Padding to account for the fixed navbar height */
            padding-top: 80px; 
        }

        /* --- Custom Navbar Styling (Matching Screenshot) --- */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background-color: #3b2f2f; /* Dark brown background */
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
            color: #ffcc00; /* Gold/yellow accent color */
            font-size: 18px;
            display: block;
            line-height: 1;
        }

        .nav-links {
            display: flex;
            flex-grow: 1; /* Pushes the login buttons to the right */
        }

        .nav-links a {
            color: #fff;
            text-decoration: none;
            padding: 10px 15px;
            font-size: 16px;
            transition: color 0.3s;
        }

        .nav-links a:hover, .nav-links a.active {
            color: #ffcc00; /* Gold/yellow on hover */
        }

        .login-buttons a {
            text-decoration: none;
            padding: 10px 20px;
            margin-left: 10px;
            border-radius: 5px;
            font-weight: bold;
            transition: background-color 0.3s;
        }

        .login-buttons .admin {
            background-color: #8d6e63; /* Brown/Tan button */
            color: white;
            border: 2px solid #8d6e63;
        }

        .login-buttons .customer {
            background-color: transparent;
            color: #ffcc00; /* Gold border and text */
            border: 2px solid #ffcc00; 
        }

        /* --- Menu Card Styles (Retained from previous response) --- */
        .container {
            width: 90%;
            margin: auto;
            max-width: 1200px;
        }

        h1 {
            text-align: center;
            color: #774b3cff; 
            margin-bottom: 30px;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .menu-card {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden; 
            transition: transform 0.3s;
        }

        .menu-card:hover {
            transform: translateY(-5px); 
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        .card-image img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            display: block;
        }

        .card-content {
            padding: 15px;
        }

        .card-content h3 {
            margin-top: 0;
            color: #5a3d2fff;
            font-size: 20px;
        }

        .card-content p.description {
            font-size: 14px;
            color: #666;
            height: 40px; 
            overflow: hidden;
            margin-bottom: 15px;
        }

        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 15px 15px;
        }

        .price {
            font-size: 22px;
            color: #b58963;
            font-weight: bold;
        }

        .add-to-cart {
            background-color: #8d6e63;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .add-to-cart:hover {
            background-color: #6d4c41;
        }
    </style>
</head>
<body>

<div class="navbar">
    
    <div class="logo-text">
   <img src="logo2.png" width="330" height="60"  margin-bottom="90%" alt="">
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
       
        <a href="Customer_Login.php" class="customer" style="right-margin:5px">Customer Login</a>
    </div>
</div>

<div class="main-content">
    <div class="container">
        <h1> Our Signature Menu </h1>
        
        <div class="menu-grid">
            
            <?php while ($item = mysqli_fetch_assoc($data)): ?>
            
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
                    
                    <a href="singlecart_new.php?item_id=<?php echo $item['item_id']; ?>" 
                       class="add-to-cart">
                       🛒 Add to Cart
                    </a>
                </div>
            </div>

            <?php 
            endwhile; 
            mysqli_close($conn);
            ?>

        </div> </div> </div>

</body>
</html>
