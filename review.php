<?php
session_start();
include("includes/db_new.php");

function generateStarRating($rating) {
    $fullStars = intval($rating);
    $emptyStars = 5 - $fullStars;

    $stars = '';

    for ($i = 0; $i < $fullStars; $i++) {
        $stars .= '<span style="color: gold;">&#9733;</span>';
    }

    for ($i = 0; $i < $emptyStars; $i++) {
        $stars .= '<span style="color: lightgray;">&#9734;</span>';
    }

    return $stars;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .testimonial-container{
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            padding: 20px;
           
        }
        .testimonial-card {
            background-color: #8d4a24ff;
            border: 1px solid #ddd;
            padding: 20px;
            margin-bottom: 10px; /* Add spacing between cards */
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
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
        
    </style>
</head>
<body>
<header class="navbar">
        <nav>
            <a href="#home" class="logo">
                <img src="logo2.png" width="350" height="80"  margin-bottom="90%" alt="">
            </a>
            <ul>
                <li><a href="task3.php">HOME</a></li>
                <li><a href="about.php">ABOUT</a></li>
                <li><a href="menu.php">MENU</a></li>
                <li><a href="event.php">EVENTS</a></li>
                <li><a href="review.php">REVIEW</a></li>
                <li><a href="contact.php">CONTACT</a></li>
            </ul>
            
        </nav>
    </header>

    <section id="testimonials" class="testimonials">
        <h2>What Our Customers Says</h2>
        <div class="testimonial-container">
            <?php
            $sql = "SELECT name, email, rating, comment FROM feedback";
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo '<div class="testimonial-card">'; // Start of card
                   echo "<h2>".$row["name"]."</h2>"  ;
                   
                   
                    echo "<h1>".generateStarRating($row["rating"])."</h1>"  ;
                
                    echo "<h4>".$row["comment"]."</h4><br>";
                    echo '</div>'; // End of card
                }
            } else {
                echo "<p>No feedback found.</p>";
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
                <a href="#specials">Specials</a>
                <a href="#event">Events</a>
                <a href="#testimonials">Review</a>
                <a href="#contact">Contact</a>
            </div>
            <p>&copy; 2024 Burger House.All Rights reserved.</p>
        </div>
    </footer>

</body>
</html>
