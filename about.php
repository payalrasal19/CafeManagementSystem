<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Cafe Food Talk</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
            color: #333;
        }

        .navbar{
    margin-bottom:0%;
}


        nav ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            margin-right:30%;
        }

        nav li {
            margin-left: 20px;
        }

        nav a {
            text-decoration: none;
            color: white;
            font-weight: 600;
            font-style: italic;
            font-size:18px;
        }

        nav a:hover {
            color: yellow;
        }

        .nav-links {
            display: flex;
            gap: 20px;
        }

        .about-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 50px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }
        .about-text {
            flex: 1;
            padding-right: 50px;
        }
        .about-text h2 {
            color: #a7632cff;
            font-size: 36px;
        }
        .about-image img {
            width: 100%;
            max-width: 400px;
            border-radius: 10px;
        }
        .btn.download-btn {
            display: inline-block;
            background: #c27824ff;
            color: #fff;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn.download-btn:hover {
            background: #aa4a1dff;
        }
        .map-container {
            text-align: center;
            margin: 50px 0;
        }
        .order-steps {
            background: #f1f1f1;
            padding: 50px;
            text-align: center;
        }
        .order-steps h2 {
            color: #be7530ff;
        }
        .order-list {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        .order-box {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            max-width: 250px;
            text-align: center;
        }
        .order-box h3 {
            color: #c75b29ff;
        }
        .reviews {
            text-align: center;
            padding: 50px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            margin: 50px auto;
            width: 80%;
        }
        .reviews h2 {
            color: #cf7328ff;
        }
        .social-media {
            text-align: center;
            padding: 20px;
        }
        .social-media a {
            margin: 0 10px;
            text-decoration: none;
            font-size: 20px;
            color: #be6427ff;
        }

        .events {
    text-align: center;
    padding: 50px;
    background-color: #ffe0cc;
}

.events h2 {
    color: #e76d1cff;
    font-size: 32px;
    margin-bottom: 20px;
}

.event-container {
    display: flex;
    justify-content: center;
    gap: 20px;
}

.event-box {
    background-color: white;
    padding: 20px;
    border-radius: 10px;
    max-width: 300px;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
}

.event-box img {
    width: 100%;
    border-radius: 10px;
}

.event-box h3 {
    color: #bb5f22ff;
    margin-top: 10px;
}

    </style>
</head>
<body>
    <header class="navbar">
        <nav>
            <a href="#home" class="logo">
                <img src="logo2.png" width="350" height="80" alt="Cafe Food Talk Logo">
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

    <section class="about">
        <div class="about-container">
            <div class="about-text">
                <h2>Welcome to Cafe Food Talk</h2>
                <p>At <b>Cafe Food Talk</b>, we take pride in serving the best, freshly prepared burgers with top-quality ingredients. Our passion for taste and excellence ensures a delightful experience in every bite.</p>
                <p>Whether you're craving a classic beef burger or a plant-based alternative, we have something for everyone! Our cafe is designed to be a warm and welcoming space where friends and families can gather and enjoy memorable moments together.</p>
                <a href="Cafe.pdf" download class="btn download-btn">Download Menu</a>
            </div>
            <div class="about-image">
                <img src="Food-Plate.png" alt="Delicious Burger">
            </div>
        </div>
    </section>

    <section class="order-steps">
        <h2>How to Order</h2>
        <div class="order-list">
            <div class="order-box">
                <h3>Step 1</h3>
                <p>Browse our delicious menu and choose your favorite items.</p>
            </div>
            <div class="order-box">
                <h3>Step 2</h3>
                <p>Place your order online or call us at (123) 456-7890.</p>
            </div>
            <div class="order-box">
                <h3>Step 3</h3>
                <p>Relax while we prepare your order with love and care.</p>
            </div>
            <div class="order-box">
                <h3>Step 4</h3>
                <p>Enjoy your meal at our cafe or get it delivered to your doorstep!</p>
            </div>
        </div>
    </section>

    <?php
      include("choose.php");
    include("chef.php");
    ?>

<section id="events" class="events">
        <h2>Celebrate Your Special Moments with Us!</h2>
        <div class="event-container">
            <div class="event-box">
                <img src="birthday-party.jpg" alt="Birthday Party">
                <h3>Birthday Parties</h3>
                <p>Make your birthday memorable with our exclusive party packages and delicious food.</p>
            </div>
            <div class="event-box">
                <img src="corporate-event.jpg" alt="Corporate Event">
                <h3>Corporate Events</h3>
                <p>Host your team gatherings with a fantastic menu and a cozy atmosphere.</p>
            </div>
            <div class="event-box">
                <img src="family-gathering.jpg" alt="Family Gathering">
                <h3>Family Gatherings</h3>
                <p>Spend quality time with loved ones over a delightful meal in our warm setting.</p>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="footer-container">
            <div class="footer-links">
                <a href="task3.php">Home</a>
                <a href="about.php">About</a>
                <a href="menu_neww.php">Menu</a>
                <a href="event.php">Events</a>
                <a href="gallery.php">Gallery</a>
                <a href="feeback2.php">Contact</a>
            </div>
            <p>&copy; 2024 Cafe Food Talk. All Rights Reserved.</p>
        </div>
    </footer>
</body>
</html>
