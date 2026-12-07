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
            color: #e74c3c;
            font-size: 36px;
        }
        .about-image img {
            width: 100%;
            max-width: 400px;
            border-radius: 10px;
        }
        .btn.download-btn {
            display: inline-block;
            background: #914421ff;
            color: #fff;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn.download-btn:hover {
            background: #ca6725ff;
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
            color: #96492bff;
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
            color: #9c5f2cff;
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
            color: #9e6729ff;
        }
        .social-media {
            text-align: center;
            padding: 20px;
        }
        .social-media a {
            margin: 0 10px;
            text-decoration: none;
            font-size: 20px;
            color: #965129ff;
        }
        .footer {
            background: #2c3e50;
            color: #fff;
            padding: 40px 20px;
            text-align: center;
        }
        .footer-container {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .footer-links {
            margin-bottom: 20px;
        }
        .footer-links a {
            color: #f1c40f;
            text-decoration: none;
            margin: 0 15px;
            font-weight: bold;
            transition: 0.3s;
        }
        .footer-links a:hover {
            color: #964727ff;
        }
        .footer p {
            margin-top: 10px;
            font-size: 14px;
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
                <li><a href="index.php">Home</a></li>
                <li><a href="menu.php">Menu</a></li>
                <li><a href="gallery.php">Gallery</a></li>
                <li><a href="events.php">Events</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
            <a href="login.php" class="btn">Login</a>
        </nav>
    </header>

    <section class="about">
        <div class="about-container">
            <div class="about-text">
                <h2>Welcome to Cafe Food Talk</h2>
                <p>At <b>Cafe Food Talk</b>, we take pride in serving the best, freshly prepared burgers with top-quality ingredients. Our passion for taste and excellence ensures a delightful experience in every bite.</p>
                <p>Whether you're craving a classic beef burger or a plant-based alternative, we have something for everyone! Our cafe is designed to be a warm and welcoming space where friends and families can gather and enjoy memorable moments together.</p>
                <a href="menu.pdf" download class="btn download-btn">Download Menu</a>
            </div>
            <div class="about-image">
                <img src="Food-Plate.png" alt="Delicious Burger">
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="footer-container">
            <div class="footer-links">
                <a href="index.php">Home</a>
                <a href="about.php">About</a>
                <a href="menu.php">Menu</a>
                <a href="events.php">Events</a>
                <a href="gallery.php">Gallery</a>
                <a href="contact.php">Contact</a>
            </div>
            <p>&copy; 2024 Cafe Food Talk. All Rights Reserved.</p>
            <div class="social-media">
                <a href="#">Facebook</a>
                <a href="#">Instagram</a>
                <a href="#">Twitter</a>
            </div>
        </div>
    </footer>
</body>
</html>
