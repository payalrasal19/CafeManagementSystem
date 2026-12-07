<?php
include("includes/db_new.php");

// Fetch booking count
$booking_count_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM event_bookings");
$booking_count = mysqli_fetch_assoc($booking_count_query)['total'];

// Fetch customer count
$customer_count_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM customers");
$customer_count = mysqli_fetch_assoc($customer_count_query)['total'];

// Fetch newsletter subscriber count
$subscriber_count_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM newsletter");
$subscriber_count = mysqli_fetch_assoc($subscriber_count_query)['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="css/dashboard_new.css" />
</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2 class="logo">Admin Panel</h2>
        <a href="#" class="active">Dashboard</a>
        <a href="order_list1.php">Orders</a>
        <a href="view_bookings.php">Event Bookings</a>
        <a href="newslettershow.php">Newsletter</a>
        <a href="addxmenu.php">Add Menu</a>
        <a href="update_new1.php?id=26">Update Menu</a>
        <a href="login_dash.php">Customer Login</a>
        <a href="view_feedback.php">Feedback</a>
       
        <a href="sales_reports.php">Sales</a>
        <a href="gallerypic.php">Gallery</a>
  
       
    </div>

    <!-- MAIN PAGE -->
    <div class="main">

        <!-- TOP NAVBAR -->
        <div class="navbar">
            <h1>Dashboard</h1>
            <a href="task3.php" class="logout-btn">Logout</a>
        </div>

        <!-- CONTENT -->
        <div class="content-area">

            <div class="card">
                <h3>Total Orders</h3>
                <p>142</p>
            </div>

            <div class="card">
                <h3>Registered Customers</h3>
                <p><?php echo $customer_count; ?></p>
            </div>

            <div class="card">
                <h3>Pending Reviews</h3>
                <p>12</p>
            </div>

            <div class="card">
                <h3>Menu Items</h3>
                <p>52</p>
            </div>

            <div class="card" style="border-left: 5px solid #e74c3c;">
                <h3>Event Bookings</h3>
                <p><?php echo $booking_count; ?></p>
            </div>

            <div class="card">
                <h3>Newsletter Subs</h3>
                <p><?php echo $subscriber_count; ?></p>
            </div>

        </div>

    </div>

</body>
</html>
