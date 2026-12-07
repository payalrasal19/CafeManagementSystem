<?php
include("includes/db_new.php");

$success = $error = "";

if (isset($_POST['signup'])) {

    $name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password_raw = $_POST['password'];

    // PHP Validations
    if (empty($name) || empty($email) || empty($phone) || empty($password_raw)) {
        $error = "All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format!";
    } elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
        $error = "Phone number must be 10 digits!";
    } elseif (strlen($password_raw) < 6) {
        $error = "Password must be at least 6 characters!";
    } else {
        $name = mysqli_real_escape_string($conn, $name);
        $email = mysqli_real_escape_string($conn, $email);
        $phone = mysqli_real_escape_string($conn, $phone);
        $password = password_hash($password_raw, PASSWORD_DEFAULT);

        // Check if email exists
        $check = mysqli_query($conn, "SELECT * FROM customers WHERE email='$email'");
        if (mysqli_num_rows($check) > 0) {
            $error = "Email already registered!";
        } else {
            $sql = "INSERT INTO customers(full_name, email, phone, password)
                    VALUES ('$name', '$email', '$phone', '$password')";

            if (mysqli_query($conn, $sql)) {
                $success = "Account created successfully! <a href='customer_login.php'>Login here</a>";
            } else {
                $error = "Signup failed. Try again!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Signup | Café</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            background: #f3e9dc;
            font-family: 'Poppins', sans-serif;
        }

        .container {
            width: 420px;
            margin: 50px auto;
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

        .error-msg {
            color: #721c24;
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .success-msg {
            color: #155724;
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .btn {
            width: 100%;
            padding: 12px;
            background: #593A21;
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        .btn:hover {
            background: #402816;
        }

        .login {
            text-align: center;
            margin-top: 10px;
        }

        .login a {
            color: #a05a16;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Customer Signup</h2>

    <?php if ($error): ?>
        <div class="error-msg"><?php echo $error; ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="success-msg"><?php echo $success; ?></div>
    <?php endif; ?>

    <form action="" method="POST" id="signupForm">
        <label>Full Name</label>
        <input type="text" name="full_name" placeholder="Enter full name" required>

        <label>Email Address</label>
        <input type="email" name="email" placeholder="Enter email" required>

        <label>Phone Number</label>
        <input type="text" name="phone" id="phone" placeholder="Enter 10-digit phone" required>

        <label>Password</label>
        <input type="password" name="password" id="password" placeholder="Enter password (min 6 chars)" required>

        <button type="submit" name="signup" class="btn">Create Account</button>
    </form>

    <div class="login">
        Already have an account? <a href="customer_login.php">Login here</a>
    </div>
</div>

<script>
document.getElementById('signupForm').onsubmit = function(e) {
    let phone = document.getElementById('phone').value;
    let password = document.getElementById('password').value;
    let errorMsg = "";

    if (!/^[0-9]{10}$/.test(phone)) {
        errorMsg += "Phone number must be exactly 10 digits.\n";
    }
    if (password.length < 6) {
        errorMsg += "Password must be at least 6 characters long.\n";
    }

    if (errorMsg) {
        alert(errorMsg);
        return false;
    }
    return true;
};
</script>

</body>
</html>
