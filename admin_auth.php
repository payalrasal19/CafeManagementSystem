<?php
session_start();
include("includes/db_new.php");

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    // Prepared statement
    $stmt = $conn->prepare("SELECT * FROM admin WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $row = $result->fetch_assoc();

        // Plain password check
        if ($row['password'] === $password) {

            // ✅ Create session
            $_SESSION['admin'] = $row['email'];

            // ✅ Redirect to dashboard

             header("Location: dashboard_new.php");
            exit();

        } else {
            echo "<script>alert('Incorrect Password!'); window.location='login_new.php';</script>";
        }

    } else {
        echo "<script>alert('Email Not Found!'); window.location='login_new.php';</script>";
    }
}
?>



