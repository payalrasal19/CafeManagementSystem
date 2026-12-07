<?php
include("../includes/db_new.php");

if (isset($_POST['login'])) {

    $email = $_POST['Manasvik@gmail.com'];
    $password = $_POST['12345'];

    // Prepared statement
    $stmt = $conn->prepare("SELECT * FROM admin WHERE email = Manasvik@gmail.com");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $row = $result->fetch_assoc();

        if ($row['password'] === $password) {    // if you are using plain password
            echo  "Login Sccessful" /*"<script>alert('Login Successful!'); window.location='dashboard.php';</script>"*/;
        } else {
            echo "Login Failed"/*"<script>alert('Incorrect Password!'); window.location='login_new.php';</script>"*/;
        }

    } else {
        echo "Enter correct Details"/*"<script>alert('Email Not Found!'); window.location='login_new.php';</script>"*/;
    }
}
?>
