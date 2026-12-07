<?php
include("includes/db_new.php");

// Insert feedback
if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $rating = mysqli_real_escape_string($conn, $_POST['rating']);
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);

    if (!empty($name) && !empty($email) && !empty($rating) && !empty($comment)) {

        $sql = "INSERT INTO feedback2 (name, email, rating, comment) 
                VALUES ('$name', '$email', '$rating', '$comment')";

        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Feedback Sent Successfully!');</script>";
        } else {
            echo "<script>alert('Error: Could not send feedback');</script>";
        }

    } else {
        echo "<script>alert('All fields are required!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback - Cafe Food Talk</title>

    <style>
        body {
            margin: 0;
            background: #f9f7f4;
            font-family: Arial, sans-serif;
        }

        /* Navbar */
        header nav {
            background-color: #613314ff;
            padding: 15px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        nav .logo img {
            height: 70px;
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 20px;
            margin-right: 30%;
        }

        nav ul li a {
            text-decoration: none;
            color: #fff;
            font-size: 18px;
            font-style: italic;
            font-weight: 600;
        }

        /* Main Feedback Section */
        .feedback-section {
            padding: 50px;
            text-align: center;
        }

        .feedback-section h2 {
            font-size: 32px;
            color: #613314ff;
            margin-bottom: 30px;
        }

        .feedback-box {
            background: white;
            max-width: 600px;
            margin: auto;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        label {
            font-weight: bold;
            display: block;
            text-align: left;
            margin-bottom: 5px;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ccc;
            margin-bottom: 15px;
        }

        textarea {
            resize: vertical;
        }

        /* Star rating */
        .rating {
            display: flex;
            flex-direction: row-reverse;
            justify-content: left;
            margin-bottom: 15px;
        }
        .rating input {
            display: none;
        }
        .rating label {
            width: 32px;
            height: 32px;
            background-size: cover;
            cursor: pointer;
            background-image: url('data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="%23ddd"%3E%3Cpath d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/%3E%3C/svg%3E');
        }

        .rating label:hover,
        .rating label:hover ~ label,
        .rating input:checked ~ label {
            background-image: url('data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="%23ffc107"%3E%3Cpath d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/%3E%3C/svg%3E');
        }

        .submit-btn {
            width: 100%;
            padding: 12px;
            background-color: #8b4922ff;
            border: none;
            font-size: 18px;
            border-radius: 8px;
            color: white;
            cursor: pointer;
            transition: 0.3s ease;
        }

        .submit-btn:hover {
            background-color: #623015ff;
        }
    </style>

</head>
<body>

<!-- NAVBAR -->
<header class="navbar">
    <nav>
        <a href="task3.php" class="logo">
            <img src="logo2.png" alt="Logo">
        </a>

        <ul>
            <li><a href="task3.php">HOME</a></li>
            <li><a href="abt.php">ABOUT</a></li>
            <li><a href="menu_neww.php">MENU</a></li>
            <li><a href="event.php">EVENTS</a></li>
            <li><a href="view_feedback.php">REVIEW</a></li>
            <li><a href="feedback2.php">CONTACT</a></li>
        </ul>
    </nav>
</header>

<!-- FEEDBACK FORM SECTION -->
<section class="feedback-section">
    <h2>We Value Your Feedback</h2>

    <div class="feedback-box">
        <form action="" method="post">

            <label>Name:</label>
            <input type="text" name="name" required>

            <label>Email:</label>
            <input type="email" name="email" required>

            <label>Rating:</label>
            <div class="rating">
                <input type="radio" id="star5" name="rating" value="5"><label for="star5"></label>
                <input type="radio" id="star4" name="rating" value="4"><label for="star4"></label>
                <input type="radio" id="star3" name="rating" value="3"><label for="star3"></label>
                <input type="radio" id="star2" name="rating" value="2"><label for="star2"></label>
                <input type="radio" id="star1" name="rating" value="1"><label for="star1"></label>
            </div>

            <label>Comment:</label>
            <textarea name="comment" rows="4" required></textarea>

            <button type="submit" name="submit" class="submit-btn">Send Feedback</button>
       

        </form>
    </div>
</section>

</body>
</html>
