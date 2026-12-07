<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login_new.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>
<body>
    <h2>Welcome, <?php echo $_SESSION['admin_name']; ?> (Admin)</h2>
    <p>Admin logged in successfully.</p>

    <a href="logout_admin.php">Logout</a>
</body>
</html>
