<?php
$host = "localhost";      // your server name
$user = "root";           // your database username
$pass = "";               // your database password (XAMPP default is empty)
$db   = "manasvi"; // your database name

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>



