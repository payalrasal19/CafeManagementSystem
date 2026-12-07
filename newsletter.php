<?php
// Include your database connection file (database.php in your case)
include("includes/database.php");

// Initialize a variable to store messages
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['email'])) {
    $email = $_POST['email'];

    // Basic email validation (you can add more robust validation)
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Check if the email already exists in the database
        $check_query = "SELECT * FROM newsletter WHERE email = '$email'";
        $check_result = mysqli_query($conn, $check_query);

        if (mysqli_num_rows($check_result) > 0) {
            $message = "Email already subscribed.";
        } else {
            // Insert the email into the database
            $insert_query = "INSERT INTO newsletter (email) VALUES ('$email')";
            if (mysqli_query($conn, $insert_query)) {
                $message = "Subscription successful!";
            } else {
                $message = "Error: " . mysqli_error($conn);
            }
        }
    } else {
        $message = "Invalid email format.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Newsletter Signup</title>
    <style>
        .newsletter-container {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 30%;
            margin-left: 35%;
        }

        .newsletter-container input[type="email"] {
            padding: 10px;
            margin-right: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            width: 250px;
        }

        .newsletter-container button[type="submit"] {
            padding: 10px 20px;
            background-color: #e63946;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .newsletter-container button[type="submit"]:hover {
            background-color: red;
        }

        .message {
            margin-top: 10px;
            font-weight: bold;
        }

    </style>
</head>
<body>
    <div class="container">
        <h1>Newsletter</h1><br><br><br>
        <div class="newsletter-container">
            <form method="post">
                <input type="email" name="email" placeholder="Enter your email" required><br><br>
                <button type="submit">Subscribe</button>
            </form>
            <?php if (!empty($message)) { ?>
                <p class="message"><?php echo $message; ?></p>
            <?php } ?>
        </div>
        <br><br><br>
    </div>
</body>
</html>
