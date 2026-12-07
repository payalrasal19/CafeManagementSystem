<?php
session_start();
include("includes/db_new.php");
$message = "";

if (isset($_POST['admin_login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Assuming you have a separate table for admins like `admin_login`
    $sql = "SELECT * FROM admin WHERE email = '$email' AND password = '$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $_SESSION['admin_email'] = $email;
        $message = "✅ Admin login successful!";
        header("location:dashboard.php");
    } else {
        $message = "❌ Invalid admin credentials!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Login</title>
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif;
    }
    body {
      margin: 0;
      background: linear-gradient(135deg, #bb622eff, #f1faee);
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }
    .container {
      background: white;
      padding: 40px;
      border-radius: 15px;
      width: 350px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
      transition: 0.3s;
    }
    h2 {
      text-align: center;
      color: #333;
    }
    input {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 8px;
    }
    .button {
      background-color: #8b451cff;
      color: white;
      border: none;
      padding: 12px;
      border-radius: 8px;
      cursor: pointer;
      width: 100%;
      margin-top: 10px;
    }
    .button:hover {
      background-color: #a05225ff ;
    }
    .message {
      text-align: center;
      color: #a05225ff ;
      font-weight: bold;
      margin-bottom: 10px;
    }
    .success {
      color: green;
    }
  </style>
</head>
<body>
<div class="container">
  <h2>Admin Login</h2>
  <?php if ($message): ?>
    <div class="message <?= strpos($message, '✅') !== false ? 'success' : '' ?>">
      <?= $message ?>
    </div>
  <?php endif; ?>
  <form method="POST">
    <input type="email" name="email" placeholder="Admin Email" required />
    <input type="password" name="password" placeholder="Password" required />
    <input type="submit" name="admin_login" value="Login" class="button" />
  </form>
</div>
</body>
</html>
