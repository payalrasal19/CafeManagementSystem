<?php
session_start();
include("includes/database.php");
$message = "";

if (isset($_POST['signup'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $checkEmail = "SELECT * FROM clogin WHERE email = '$email'";
    $result = $conn->query($checkEmail);

    if ($result->num_rows > 0) {
        $message = "⚠️ Email already exists!";
    } else {
        $insertQuery = "INSERT INTO clogin(username, email, password) VALUES ('$username', '$email', '$password')";
        if ($conn->query($insertQuery) === TRUE) {
            $message = "✅ Account created successfully!";
        } else {
            $message = "❌ Error: " . $conn->error;
        }
    }
}

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $sql = "SELECT * FROM clogin WHERE email = '$email' AND password = '$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $_SESSION['email'] = $email;
        $message = "✅ Logged in successfully!";
        header("location:task.php");
    } else {
        $message = "❌ Invalid credentials!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login / Signup</title>
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif;
    }
    body {
      margin: 0;
      background:  linear-gradient(135deg, #af5623ff, #f1faee);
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
      background-color:  #8f4418ff;
      color: white;
      border: none;
      padding: 12px;
      border-radius: 8px;
      cursor: pointer;
      width: 100%;
      margin-top: 10px;
    }
    .button:hover {
      background-color:#a05225ff  ;
    }
    .form-switch {
      text-align: center;
      margin-top: 15px;
    }
    .form-switch span {
      color: black;
      cursor: pointer;
      text-decoration: underline;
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
  <div id="form-area">
    <h2 id="form-title">Login</h2>
    <?php if ($message): ?>
      <div class="message <?= strpos($message, '✅') !== false ? 'success' : '' ?>">
        <?= $message ?>
      </div>
    <?php endif; ?>
    <form method="POST" id="auth-form">
      <div id="username-field" style="display:none;">
        <input type="text" name="username" placeholder="Username" />
      </div>
      <input type="email" name="email" placeholder="Email" required />
      <input type="password" name="password" placeholder="Password" required />
      <input type="submit" name="login" value="Login" class="button" id="login-btn" />
      <input type="submit" name="signup" value="Create Account" class="button" style="display:none;" id="signup-btn" />
    </form>
    <p class="form-switch">
      <span id="toggle-form">Don't have an account? Create One</span><br>
      <a href="adminlog.php" >Login as Admin?</a>
    </p>
  </div>
</div>

<script>
  const toggle = document.getElementById('toggle-form');
  const formTitle = document.getElementById('form-title');
  const usernameField = document.getElementById('username-field');
  const loginBtn = document.getElementById('login-btn');
  const signupBtn = document.getElementById('signup-btn');

  let isLogin = true;

  toggle.onclick = () => {
    isLogin = !isLogin;
    if (isLogin) {
      formTitle.innerText = 'Login';
      usernameField.style.display = 'none';
      loginBtn.style.display = 'block';
      signupBtn.style.display = 'none';
      toggle.innerText = "Don't have an account? Create One";
    } else {
      formTitle.innerText = 'Create Account';
      usernameField.style.display = 'block';
      loginBtn.style.display = 'none';
      signupBtn.style.display = 'block';
      toggle.innerText = "Already have an account? Login";
    }
  };
</script>
</body>
</html>
