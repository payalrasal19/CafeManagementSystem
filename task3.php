<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            padding: 0;
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background-color: #fdfdfd;
        }

        h2 {
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 20px;
            color: #333;
        }

        .navbar {
            margin-bottom: 0%;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0px;
            background-color: #8a3b1cff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            position: sticky;
        }

        nav ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
        }

        nav li {
            margin-left: 20px;
        }

        nav a {
            text-decoration: none;
            color: white;
            font-weight: 600;
            font-style: italic;
            font-size: 18px;
        }

        nav a:hover {
            color: yellow;
        }

        .nav-links {
            display: flex;
            gap: 20px;
        }

        .btn {
            padding: 15px 30px;
            background-color: transparent;
            border: 2px solid #ffca3a;
            color: #fff;
            font-weight: bold;
            text-decoration: none;
        }

        .btn:hover {
            background-color: #ffca3a;
            color: #333;
        }

        .hero {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 50px 20px;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #a05225ff, #f1faee);
            color: #fff;
            box-sizing: border-box;
            /* Added to include padding/border in width */
        }

        .hero-content {
            height: 90vh;
            max-width: 50%;
            animation: slideInLeft 1.2s ease-in-out;
        }

        .hero-content h1 {
            font-size: 64px;
            line-height: 1.2;
            font-weight: 700;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.2);
        }

        .hero-content h1 span {
            color: #ffca3a;
        }

        .hero-content p {
            font-size: 18px;
            margin-bottom: 30px;
            text-align: center;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
            margin-left: 30%;
        }

        .hero-buttons .btn {
            padding: 15px 30px;
            border-radius: 30px;
            font-weight: bold;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .primary-btn {
            background-color: #8f4b24ff;
            color: #333;
        }

        .primary-btn:hover {
            background-color: #975128ff;
        }

        .secondary-btn {
            background-color: transparent;
            border: 2px solid #834623ff;
            color: #fff;
        }

        .secondary-btn:hover {
            background-color: #914b22ff;
            color: #333;
        }

        .hero-image {
            margin-bottom: 100px;
            max-width: 45%;
            animation: fadeInRight 1.5s ease-in-out;
        }

        .hero-image img {
            width: 90%;
            margin-right: 0;
            /* Changed to 0 to minimize potential overflow */
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
        }

        @keyframes slideInLeft {
            0% {
                opacity: 0;
                transform: translateX(-100px);
            }

            100% {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes fadeInRight {
            0% {
                opacity: 0;
                transform: translateX(100px);
            }

            100% {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @media (max-width: 768px) {
            .hero {
                flex-direction: column;
                text-align: center;
                padding: 50px;
            }

            .hero-content {
                max-width: 100%;
                margin-bottom: 30px;
            }

            .hero-image {
                max-width: 80%;
            }
        }

        /* User Icon Styles */
        .user-container {
            position: relative;
            display: inline-block;
            margin-right: 20px;
        }

        .user-icon {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            cursor: pointer;
            border: 2px solid #ffca3a;
            transition: transform 0.2s;
            object-fit: cover;
            background: white;
        }

        .user-icon:hover {
            transform: scale(1.1);
        }

        /* Tooltip on Hover */
        .user-container:hover::after {
            content: "Logout";
            position: absolute;
            bottom: -30px;
            left: 50%;
            transform: translateX(-50%);
            background: #333;
            color: #fff;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 12px;
            white-space: nowrap;
            z-index: 1001;
        }

        /* Dropdown on Click */
        .user-dropdown {
            display: none;
            position: absolute;
            right: 0;
            top: 60px;
            background-color: #fff;
            min-width: 220px;
            box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
            z-index: 1000;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            border-top: 5px solid #8a3b1cff;
        }

        .user-dropdown.show {
            display: block;
        }

        .user-name {
            color: #8a3b1cff;
            font-weight: bold;
            font-size: 18px;
            margin-bottom: 15px;
            display: block;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }

        .logout-btn-dropdown {
            display: inline-block;
            padding: 10px 25px;
            background: #d9534f;
            color: white !important;
            text-decoration: none;
            border-radius: 25px;
            font-size: 14px;
            font-weight: bold;
            transition: background 0.3s;
        }

        .logout-btn-dropdown:hover {
            background: #c9302c;
            color: white;
        }
    </style>
</head>

<body>
    <header class="navbar">
        <nav>
            <a href="#home" class="logo">
                <img src="logo2.png" width="350" height="80" margin-bottom="90%" alt="">
            </a>
            <ul>
                <li><a href="#home">HOME</a></li>
                <li><a href="abt.php">ABOUT</a></li>
                <li><a href="menu_neww.php">MENU</a></li>
                <li><a href="event.php">EVENTS</a></li>
                <li><a href="view_feedback.php">REVIEW</a></li>
                <li><a href="feedback2.php">CONTACT</a></li>
            </ul>
            <a href="login_new.php" class="btn">AdminLogin</a>

            <?php if (isset($_SESSION['customer_id'])): ?>
                <div class="user-container">
                    <img src="image/user_icon.png" alt="User" class="user-icon" onclick="toggleUserMenu()">
                    <div class="user-dropdown" id="userDropdown">
                        <span class="user-name">Hello, <?= htmlspecialchars($_SESSION['customer_name']) ?></span>
                        <a href="customer_logout.php" class="logout-btn-dropdown">Logout</a>
                    </div>
                </div>
            <?php else: ?>
                <a href="customer_login.php" class="btn">CustomerLogin</a>
            <?php endif; ?>

        </nav>
    </header>

    <section id="home" class="hero">
        <div class="hero-content">
            <h1>Craving Something <span>Delicious?</span></h1>
            <p>Enjoy our handcrafted Snacks made with the freshest ingredients and loads of love!</p>
            <div class="hero-buttons">
                <a href="order_special.php" class="btn primary-btn">Discount</a>
                <a href="abt.php" class="btn secondary-btn">Learn More</a>
            </div>
        </div>
        <div class="hero-image">
            <img src="main_img.png" alt="Juicy Burger">
        </div>
    </section>
    <?php
    include("includes/db_new.php");
    // include("categories.php");
    // include("featured.php");
    // include("speciality.php");
    // include("newsletter.php");
    ?>

    <footer class="footer">
        <div class="footer-container">
            <div class="footer-links">
                <a href="#home">Home</a>
                <a href="abt.php">About</a>
                <a href="menu_neww.php">Menu</a>
                <a href="event.php">Specials</a>
                <a href="gallerypic.php">Gallery</a>
                <a href="view_feedback.php">Review</a>
                <a href="feedback2.php">Contact</a>
            </div>
            <p>&copy; 2025 cafe food Talk.All Rights reserved.</p>
        </div>
    </footer>

    <script src="script.js"></script>
    <script>
        function toggleUserMenu() {
            var dropdown = document.getElementById("userDropdown");
            dropdown.classList.toggle("show");
        }

        // Close the dropdown if the user clicks outside of it
        window.onclick = function (event) {
            if (!event.target.matches('.user-icon')) {
                var dropdowns = document.getElementsByClassName("user-dropdown");
                for (var i = 0; i < dropdowns.length; i++) {
                    var openDropdown = dropdowns[i];
                    if (openDropdown.classList.contains('show')) {
                        openDropdown.classList.remove('show');
                    }
                }
            }
        }
    </script>
</body>

</html>
