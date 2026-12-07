<?php
session_start();
include("includes/db_new.php");

/* -----------------------------------------
   AUTO-CREATE ADMIN ONLY IF TABLE IS EMPTY
------------------------------------------*/
$check = mysqli_query($conn, "SELECT * FROM admin_users LIMIT 1");

if (mysqli_num_rows($check) == 0) {
    $hash = password_hash("12345", PASSWORD_DEFAULT);

    mysqli_query($conn, "
        INSERT INTO admin_users (admin_name, admin_email, admin_password)
        VALUES ('Admin', 'admin@cafe.com', '$hash')
    ");
}

/* -----------------------------------------
            LOGIN PROCESS
------------------------------------------*/
$error = "";

if (isset($_POST['login'])) {

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_query($conn,
        "SELECT * FROM admin_users WHERE admin_email='$email' LIMIT 1"
    );

    if (mysqli_num_rows($query) == 1) {
        $row = mysqli_fetch_assoc($query);

        if (password_verify($password, $row['admin_password'])) {

            $_SESSION['admin_id']   = $row['admin_id'];
            $_SESSION['admin_name'] = $row['admin_name'];

            header("Location: dashboard_new.php");
            exit();
        } 
        else {
            $error = "Incorrect password!";
        }
    } 
    else {
        $error = "Admin not found!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Food Talk Café</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            background: linear-gradient(to right, #a3561c, #d4b38c);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Poppins', sans-serif;
        }

        .login-box {
            width: 420px;
            background: #fff4ea;
            padding: 30px;
            border-radius: 20px;
            border: 2px solid #f7d7a6;
            box-shadow: 0 4px 25px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            color: #b36b00;
            font-size: 28px;
            margin-bottom: 10px;
        }

        .tagline {
            text-align: center;
            color: #8a4b14;
            font-size: 15px;
            margin-bottom: 25px;
        }

        label {
            font-size: 14px;
            font-weight: 600;
            color: #5a3b1e;
            display: block;
            margin-bottom: 6px;
        }

        input {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: 1px solid #f2d3b0;
            background: #fffaf4;
            margin-bottom: 16px;
            font-size: 14px;
        }

        .btn {
            width: 100%;
            padding: 12px;
            background: #8a4b14;
            border: 2px solid orange;
            border-radius: 10px;
            color: white;
            font-size: 16px;
            cursor: pointer;
            margin-top: 5px;
            transition: 0.3s;
        }

        .btn:hover {
            background: #633715;
        }

        .error {
            text-align: center;
            color: red;
            font-weight: 600;
            margin-bottom: 10px;
        }

    </style>
</head>

<body>

<div class="login-box">

    <h2>Admin Login</h2>
    <p class="tagline">Food Talk Café — Admin Portal</p>

    <?php if ($error) echo "<p class='error'>$error</p>"; ?>

    <form method="POST" autocomplete="off">

        <label>Email Address</label>
        <input type="email" name="email" placeholder="Enter email" required autocomplete="email" inputmode="email" value="">

        <label>Password</label>
        <input type="password" name="password" placeholder="Enter password" required autocomplete="new-password" value="">

        <button class="btn" name="login">Login</button>
    </form>

</div>

</body>
</html>
