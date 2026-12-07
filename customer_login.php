<?php
session_start();
include("includes/db_new.php");

$error = "";

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // PHP Validations
    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format!";
    } else {
        $email = mysqli_real_escape_string($conn, $email);
        $query = mysqli_query($conn, "SELECT * FROM customers WHERE email='$email'");

        if (mysqli_num_rows($query) == 1) {
            $row = mysqli_fetch_assoc($query);

            // Verify hashed password
            if (password_verify($password, $row['password'])) {
                // Start session
                $_SESSION['customer_id'] = $row['customer_id'];
                $_SESSION['customer_name'] = $row['full_name'];

                header("Location: task3.php");  // redirect after login
                exit();
            } else {
                $error = "Incorrect password!";
            }
        } else {
            $error = "No account found with this email!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Login | Café</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            background: #f3e9dc;
            font-family: 'Poppins', sans-serif;
        }

        .container {
            width: 420px;
            margin: 60px auto;
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border-left: 6px solid #d17b0f;
        }

        h2 {
            text-align: center;
            color: #8a4b14;
        }

        p.subtitle {
            text-align: center;
            margin-top: -10px;
            color: #5d4032;
            font-size: 14px;
        }

        .error-msg {
            color: #721c24;
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        label {
            font-size: 14px;
            font-weight: 600;
            color: #3d2c1d;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #f2d7b6;
            border-radius: 8px;
            margin: 8px 0 18px 0;
            background: #fff5ec;
        }

        .btn {
            width: 100%;
            padding: 12px;
            background: #b8742a;
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        .btn:hover {
            background: #7a491c;
        }

        .signup-link {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
        }

        .signup-link a {
            color: #b8742a;
            font-weight: bold;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Customer Login</h2>
    <p class="subtitle">Welcome back! Please login to your account.</p>

    <?php if ($error): ?>
        <div class="error-msg"><?php echo $error; ?></div>
    <?php endif; ?>

    <form action="" method="POST">
        <label>Email Address</label>
        <input type="email" name="email" placeholder="Enter your email" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="Enter your password" required>

        <button type="submit" name="login" class="btn">Login</button>
    </form>

    <div class="signup-link">
        Don't have an account? <a href="customer_signup.php">Signup here</a>
    </div>
</div>

</body>
</html>
