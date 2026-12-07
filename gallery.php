<?php
include("includes/database.php");

$query = "SELECT * FROM gallery";
$data = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery - Cafe Food Talk</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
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

         .gallery {
            height: 90vh;
            padding: 50px 20px;
            background: linear-gradient(135deg, #a77326ff, #f1faee);
            text-align: center;
            height: auto;
        }

        .gallery h2 {
            font-size: 30px;
            margin-bottom: 30px;
            color: #333;
        }

        .gallery-items {
            display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 20px;
  max-width: 1200px;
  margin: 0 auto;
}
        

        .gallery-items img {
            width: 350px;
            height: 300px;
            border-radius: 10px;
            object-fit: cover;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .gallery-items img:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        @media (max-width:768px) {
            .gallery h2 {
                font-size: 28px;
            }
            .gallery-items {
                gap: 15px;
            }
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

    <section id="gallery" class="gallery">
        <h2>Gallery</h2>
        <div class="gallery-items">
            <?php
                while ($row = mysqli_fetch_assoc($data)) {
                    ?>
                    <img src="<?php echo $row['file_upload']; ?>" alt="food" class="profile-img">
                    <?php
                }
            ?>
        </div>
    </section>

    <footer class="footer">
        <div class="footer-container">
            <div class="footer-links">
                <a href="#home">Home</a>
                <a href="#about">About</a>
                <a href="#menu">Menu</a>
                <a href="#gallery">Gallery</a>
                <a href="#testimonials">Review</a>
                <a href="#contact">Contact</a>
            </div>
            <p>&copy; 2024 Cafe Food Talk. All Rights Reserved.</p>
        </div>
    </footer>
</body>
</html>
