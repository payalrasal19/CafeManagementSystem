<?php
session_start();

if (!isset($_SESSION['customer_id'])) {
    header("Location: customer_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Dashboard</title>
</head>
<style>
</style>
<body>
    <h2>Welcome, <?php echo $_SESSION['customer_name']; ?>!</h2>
    <p>You are successfully logged in.</p>
    <a href="task3.php" style="display:inline-block; width:120px; height:40px; background:#c49a6c; text-align:center; line-height:40px; color:white; text-decoration:none;">
    Click Me
</a>

</body>
</html>
