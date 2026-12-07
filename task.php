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
        .navbar{
    margin-bottom:0%;
}

     nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0px;
            background-color: #e63946;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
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
            font-weight: 800;
            font-style: italic;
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
            background: linear-gradient(135deg, #e63946, #f1faee);
            color: #fff;
            box-sizing: border-box; /* Added to include padding/border in width */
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
            background-color: #ffca3a;
            color: #333;
        }

        .primary-btn:hover {
            background-color: #f1c40f;
        }

        .secondary-btn {
            background-color: transparent;
            border: 2px solid #ffca3a;
            color: #fff;
        }

        .secondary-btn:hover {
            background-color: #ffca3a;
            color: #333;
        }

        .hero-image {
            margin-bottom: 100px;
            max-width: 45%;
            animation: fadeInRight 1.5s ease-in-out;
        }

        .hero-image img {
            width: 90%;
            margin-right: 0; /* Changed to 0 to minimize potential overflow */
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
    </style>
</head>

<body>
    <header class="navbar">
        <nav>
            <a href="#home" class="logo">
                <img src="logo2.png" width="350" height="80"  margin-bottom="90%" alt="">
            </a>
            <ul>
                <li><a href="#home">HOME</a></li>
                <li><a href="about.php">ABOUT</a></li>
                <li><a href="menu.php">MENU</a></li>
                <li><a href="gallery.php">GALLERY</a></li>
                <li><a href="review.php">REVIEW</a></li>
                <li><a href="contact.php">CONTACT</a></li>
            </ul>
            <a href="login.php" class="btn">logout</a>
        </nav>
    </header>

    <section id="home" class="hero">
        <div class="hero-content">
            <h1>Craving Something <span>Delicious?</span></h1>
            <p>Enjoy our handcrafted burgers made with the freshest ingredients and loads of love!</p>
            <div class="hero-buttons">
                <a href="menu.php" class="btn primary-btn">Order Now</a>
                <a href="about.php" class="btn secondary-btn">Learn More</a>
            </div>
        </div>
        <div class="hero-image">
            <img src="main_img.png" alt="Juicy Burger">
        </div>
    </section>
    <?php
      include("category.php");
    include("featured.php");
    include("speciality.php");
    include("newsletter.php");
    ?>

    <footer class="footer">
        <div class="footer-container">
            <div class="footer-links">
                <a href="#home">Home</a>
                <a href="#about">About</a>
                <a href="#menu">Menu</a>
                <a href="#specials">Specials</a>
                <a href="#gallery">Gallery</a>
                <a href="#testimonials">Review</a>
                <a href="#contact">Contact</a>
            </div>
            <p>&copy; 2024 Burger House.All Rights reserved.</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>

</html>
