<?php
session_start();
include("includes/db_new.php");

$event_type = isset($_GET['event']) ? $_GET['event'] : '';
$event_type_display = ucwords(str_replace('_', ' ', $event_type));

// If user is logged in, pre-fill details
$name = "";
$email = "";
if(isset($_SESSION['customer_id'])) {
    $name = $_SESSION['customer_name'];
    // We would need to fetch email from DB if we want to prefill it, 
    // but session only has name and ID based on customer_login.php
    // Let's fetch email for better UX
    $cust_id = $_SESSION['customer_id'];
    $cust_query = mysqli_query($conn, "SELECT email, phone FROM customers WHERE customer_id='$cust_id'");
    if($cust_row = mysqli_fetch_assoc($cust_query)){
        $email = $cust_row['email'];
        $phone = $cust_row['phone'] ?? '';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Event - <?php echo $event_type_display; ?></title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            padding: 20px;
        }
        .booking-container {
            max-width: 600px;
            margin: 40px auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border-top: 5px solid #e74c3c;
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #e74c3c;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background: #c0392b;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #555;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="booking-container">
    <h2>Book Event: <?php echo $event_type_display; ?></h2>
    
    <form action="process_event_booking.php" method="POST">
        <input type="hidden" name="event_type" value="<?php echo htmlspecialchars($event_type_display); ?>">
        
        <label for="name">Your Name</label>
        <input type="text" name="customer_name" id="name" required value="<?php echo htmlspecialchars($name); ?>">

        <label for="email">Email Address</label>
        <input type="email" name="email" id="email" required value="<?php echo htmlspecialchars($email); ?>">

        <label for="phone">Phone Number</label>
        <input type="tel" name="phone" id="phone" required value="<?php echo isset($phone) ? htmlspecialchars($phone) : ''; ?>">

        <label for="date">Event Date</label>
        <input type="date" name="booking_date" id="date" required min="<?php echo date('Y-m-d'); ?>">

        <label for="guests">Number of Guests</label>
        <input type="number" name="number_of_guests" id="guests" required min="1" placeholder="e.g. 50">

        <button type="submit" name="book_event">Confirm Booking</button>
    </form>
    
    <a href="event.php" class="back-link">Back to Events</a>
</div>

</body>
</html>
