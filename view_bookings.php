<?php
include("includes/db_new.php");

$query = "SELECT * FROM event_bookings ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Bookings | Admin</title>
    <link rel="stylesheet" href="css/dashboard_new.css"> <!-- Reusing dashboard styles -->
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; }
        .table-container { padding: 20px; background: white; margin: 20px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        h2 { color: #333; border-bottom: 2px solid #e74c3c; padding-bottom: 10px; display: inline-block; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #e74c3c; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        tr:hover { background-color: #ddd; }
        .back-btn { display: inline-block; margin-bottom: 15px; padding: 10px 15px; background: #333; color: white; text-decoration: none; border-radius: 5px; }
        .back-btn:hover { background: #555; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2 class="logo">Admin Panel</h2>
    <a href="dashboard_new.php">Dashboard</a>
    <a href="order_list1.php">Orders</a>
    <a href="view_bookings.php" class="active">Event Bookings</a>
    <a href="newslettershow.php">Newsletter</a>
    <a href="addxmenu.php">Add Menu</a>
    <a href="update_new1.php?id=26">Update Menu</a>
    <a href="login_dash.php">Customer Login</a>
    <a href="view_feedback.php">Feedback</a>
    
    <a href="sales_reports.php">Sales</a>
    <a href="gallerypic.php">Gallery</a>
    
    
</div>

<div class="main">
    <div class="navbar">
        <h1>Event Bookings</h1>
        <a href="task3.php" class="logout-btn">Logout</a>
    </div>

    <div class="content-area">
        <div class="table-container">
            <h2>All Bookings</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Event Type</th>
                        <th>Booking Date</th>
                        <th>Guests</th>
                        <th>Booked On</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>
                                <td>{$row['id']}</td>
                                <td>{$row['customer_name']}</td>
                                <td>{$row['email']}</td>
                                <td>{$row['phone']}</td>
                                <td>{$row['event_type']}</td>
                                <td>{$row['booking_date']}</td>
                                <td>{$row['number_of_guests']}</td>
                                <td>{$row['created_at']}</td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='8' style='text-align:center;'>No bookings found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
