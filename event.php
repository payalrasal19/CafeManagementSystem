<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events - Cafe Food Talk</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .events-container {
            max-width: 1200px;
            margin: 50px auto;
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .events-container h2 {
            color: #e74c3c;
            font-size: 36px;
            margin-bottom: 20px;
        }
        .event {
            background: #f1f1f1;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: left;
        }
        .event h3 {
            color: #e74c3c;
        }
        .event p {
            margin: 10px 0;
        }
        .btn {
            display: inline-block;
            background: #e74c3c;
            color: #fff;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn:hover {
            background: #c0392b;
        }
    </style>
</head>
<body>
    <header class="navbar">
        <nav>
            <a href="index.php" class="logo">
                <img src="logo2.png" width="350" height="80" alt="Cafe Food Talk Logo">
            </a>
            <ul>
                <li><a href="task3.php">Home</a></li>
                <li><a href="menu_neww.php">Menu</a></li>
                <li><a href="abt.php">About</a></li>
                <li><a href="event.php">Events</a></li>
                <li><a href="feedback2.php">Contact</a></li>
            </ul>
            <a href="customer_login.php" class="btn">Login</a>
        </nav>
    </header>

    <section class="events-container">
        <h2>Upcoming Events</h2>
        <div class="event">
            <h3>Birthday Party Package</h3>
            <p>Celebrate your special day with us! Enjoy customized decorations, delicious food, and an unforgettable experience.</p>
            <p><strong>Date:</strong> Available on Booking | <strong>Venue:</strong> Cafe Food Talk</p>
            <a href="event_booking.php?event=birthday_party" class="btn">Book Now</a>
        </div>
        <div class="event">
            <h3>Live Music Night</h3>
            <p>Join us for an evening of live music, great food, and amazing company. Featuring talented local artists.</p>
            <p><strong>Date:</strong> Every Friday | <strong>Time:</strong> 7 PM - 10 PM</p>
            <a href="event_booking.php?event=live_music" class="btn">Reserve Your Spot</a>
        </div>
        <div class="event">
            <h3>Food Tasting Festival</h3>
            <p>Indulge in a variety of mouth-watering dishes and explore our new menu items.</p>
            <p><strong>Date:</strong> Monthly Event | <strong>Location:</strong> Cafe Food Talk</p>
            <a href="event_booking.php?event=food_festival" class="btn">Join Now</a>
        </div>
    </section>

    <footer class="footer">
        <div class="footer-container">
            <div class="footer-links">
                <a href="task3.php">Home</a>
                <a href="abt.php">About</a>
                <a href="menu_neww.php">Menu</a>
                <a href="event.php">Events</a>
                <a href="gallery.php">Gallery</a>
                <a href="feedback2.php">Contact</a>
            </div>
            <p>&copy; 2025 Cafe Food Talk. All Rights Reserved.</p>
            <div class="social-media">
                <a href="#">Facebook</a>
                <a href="#">Instagram</a>
                <a href="#">Twitter</a>
            </div>
        </div>
    </footer>
</body>
</html>
