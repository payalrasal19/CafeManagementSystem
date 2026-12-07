<?php

session_start();

// Initialize the cart if it doesn't exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

include("includes/database.php");

$query = "SELECT * FROM menu_items";
$data = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Menu</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            font-family: sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        nav ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            margin-right:30%;
        }

        nav a {
            text-decoration: none;
            color: white;
            font-weight: 600;
            font-style: italic;
            font-size:18px;
        }

        .menu {
            padding: 20px;
            text-align: center;
            height: auto;
        }

        .menu h2 {
            margin-bottom: 20px;
            color: #333;
        }

        .menu-items {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            max-width: 1200px;
            margin: 0 auto;
        }

        .menu-item {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            width: 500px;
            margin: 10px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .menu-item .item-details {
            width: 100%;
        }

        .menu-item img {
            width: 100%;
            height: auto;
            object-fit: cover;
            border-radius: 8px;
            margin-top: 15px;
        }

        .menu-item h3 {
            margin-bottom: 5px;
            color: #333;
        }

        .menu-item p {
            margin-bottom: 10px;
            color: #666;
        }

        .quantity-input {
            width: 50px;
            padding: 5px;
            margin-top: 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .order-button {
            background-color: #e74c3c;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 10px;
        }

        .order-button:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>
<header class="navbar">
    <nav>
        <a href="#home" class="logo">
            <img src="logo2.png" width="350" height="80" alt="">
        </a>
        <ul>
            <li><a href="task3.php">HOME</a></li>
            <li><a href="about.php">ABOUT</a></li>
            <li><a href="menu.php">MENU</a></li>
            <li><a href="gallery.php">GALLERY</a></li>
            <li><a href="review.php">REVIEW</a></li>
            <li><a href="contact.php">CONTACT</a></li>
        </ul>
      
    </nav>
</header>

<section id="menu" class="menu">
    <h2>Our Menu</h2>
    <div class="menu-items">
        <?php
        while ($row = mysqli_fetch_assoc($data)) {
            ?>
            <div class="menu-item">
                <div class="item-details">
                <img src="<?php echo $row['file_upload']; ?>" alt="food">
                    <h3><?php echo $row['name']; ?></h3>
                    <p><?php echo $row['description']; ?></p>
                    <p>Rs.<?php echo $row['price']; ?></p>
                    <form action="add_to_carts.php" method="post">
                        <input type="hidden" name="item_id" value="<?php echo $row['item_id']; ?>">
                        <input type="hidden" name="item_name" value="<?php echo $row['name']; ?>">
                        <input type="hidden" name="item_price" value="<?php echo $row['price']; ?>">
                        <label for="quantity">Quantity:</label>
                        <input type="number" name="quantity" class="quantity-input" value="1" min="1">
                        <button type="submit" class="order-button">Add to Order</button>
                    </form>
                </div>
              
            </div>
            <?php
        }
        ?>
    </div>
</section>
</body>
</html>
