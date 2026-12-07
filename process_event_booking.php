<?php
session_start();
include("includes/db_new.php");

if (isset($_POST['book_event'])) {
    $customer_name = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $event_type = mysqli_real_escape_string($conn, $_POST['event_type']);
    $booking_date = mysqli_real_escape_string($conn, $_POST['booking_date']);
    $number_of_guests = intval($_POST['number_of_guests']);

    // Ensure table exists
    $create_table_sql = "CREATE TABLE IF NOT EXISTS event_bookings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        customer_name VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        phone VARCHAR(20) NOT NULL,
        event_type VARCHAR(100) NOT NULL,
        booking_date DATE NOT NULL,
        number_of_guests INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    mysqli_query($conn, $create_table_sql);

    $sql = "INSERT INTO event_bookings (customer_name, email, phone, event_type, booking_date, number_of_guests)
            VALUES ('$customer_name', '$email', '$phone', '$event_type', '$booking_date', '$number_of_guests')";

    if (mysqli_query($conn, $sql)) {
        $booking_id = mysqli_insert_id($conn);
        header("Location: booking_bill.php?id=" . $booking_id);
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    header("Location: event.php");
    exit();
}
?>
