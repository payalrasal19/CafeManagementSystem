<?php
include("includes/db_new.php");

// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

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

if (isset($_POST['submit'])) {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $rating = $_POST["rating"];
    $comment = $_POST["comment"]; // Corrected variable name

    if (empty($name) || empty($email) || empty($rating) || empty($comment)) {
        echo "<p style='color: red;'>Please fill in all required fields.</p>";
    } else {
        // Sanitize input
        $name = mysqli_real_escape_string($conn, $name);
        $email = mysqli_real_escape_string($conn, $email);
        $comment = mysqli_real_escape_string($conn, $comment);

        $sql = "INSERT INTO feedback (name, email, rating, comment) VALUES ('$name', '$email', '$rating', '$comment')";

        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Feedback Send Successfully!');</script>";
        } else {
            echo "Failed: " . mysqli_error($conn);
        }
    }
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
        /* ... (Your existing CSS) ... */
 header nav{
    background-color:613314ff !important ;
}
    
.contact {
 padding: 80px;
    background: linear-gradient(135deg, £613314ff, #f1faee);
    text-align: center;
}

.contact h2 {
    color: #333;
}

.contact-container {
    display: flex;
    gap: 40px;
    max-width: 1000px;
    margin: 0 auto;
    flex-wrap: wrap;
}

.contact-info {
    flex: 1;
    min-height: 250px;
    text-align: left;
}

.contact-info p {
    font-size: 18px;
    margin-bottom: 15px;
    color: #555;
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

.contact-btn {
    padding: 15px;
    border: none;
    border-radius: 5px;
    background-color: #8b4922ff;
    color: #fff;
    font-size: 18px;
    
    cursor: pointer;
    transition: background-color 0.3s ease, transform 0.3s ease;
}

.contact-btn:hover {
    background-color: #693a1aff;
    transform: scale(1.05);
}

.feedback-form {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            margin: 0 auto;
        }
.form-group {
            margin-bottom: 0px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="email"],
        textarea,
        select {
            width: calc(100% - 22px); /* Adjusted for padding and border */
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }

        textarea {
            resize: vertical;
        }

        .rating {
            display: flex;
            flex-direction: row-reverse;
            justify-content: left;
        }

        .rating input {
            display: none;
        }

        .rating label {
            position: relative;
            width: 30px;
            height: 30px;
            background: url('data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="%23ddd"%3E%3Cpath d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/%3E%3C/svg%3E') center/cover;
            cursor: pointer;
            transition: transform 0.2s ease-in-out;
        }

        .rating label:hover,
        .rating label:hover ~ label,
        .rating input:checked ~ label {
            background-image: url('data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="%23ffc107"%3E%3Cpath d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/%3E%3C/svg%3E');
        }
        .button {
            background-color: red;
            color: #fff;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-top:0px;
            background-color:#aa5822ff !important ;
        }

        .button:hover {
            background-color: yellow;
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
                <li><a href="abt.php">ABOUT</a></li>
                <li><a href="menu_neww.php">MENU</a></li>
                <li><a href="event.php">EVENTS</a></li>
                <li><a href="review.php">REVIEW</a></li>
                <li><a href="contact.php">CONTACT</a></li>
            </ul>
   
        </nav>
    </header>

    <section id="contact" class="contact">
        <h2>Contact Us</h2>
        <div class="contact-container">
            <div class="contact-info">
                <p><strong>Email:</strong> contact@cafefoodtalk.com</p>
                <p><strong>Phone:</strong> 9864377282</p>
                <p><strong>Address:</strong>123 Burger Lane, Flavour Town, Sangli</p>
            </div>

            <div class="contact-form">
                <form action="#" method="post">
                    <div class="form-group">
                        <label for="name">Name:</label>
                        <input type="text" id="name" name="name" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label>Rating:</label>
                        <div class="rating">
                            <input type="radio" id="star5" name="rating" value="5">
                            <label for="star5"></label>
                            <input type="radio" id="star4" name="rating" value="4">
                            <label for="star4"></label>
                            <input type="radio" id="star3" name="rating" value="3">
                            <label for="star3"></label>
                            <input type="radio" id="star2" name="rating" value="2">
                            <label for="star2"></label>
                            <input type="radio" id="star1" name="rating" value="1">
                            <label for="star1"></label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="comments">Comments:</label>
                        <textarea id="comments" name="comment" rows="4"></textarea>
                    </div>
                    <input type="submit" value="Send Feedback" name="submit" class="button">
                </form>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="footer-container">
            <div class="footer-links">
                <a href="#home">Home</a>
                <a href="#about">About</a>
                <a href="#menu">Menu</a>
                <a href="#specials">Specials</a>
                <a href="#Event">Events</a>
                <a href="#testimonials">Review</a>
                <a href="#contact">Contact</a>
            </div>
            <p>&copy; 2024 Burger House.All Rights reserved.</p>
        </div>
    </footer>
</body>
</html>
