<?php
include("includes/db_new.php");

// Fetch all customers
$query = "SELECT * FROM customers ORDER BY customer_id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registered Customers | Admin</title>
    <link rel="stylesheet" href="css/dashboard_new.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; }
        .table-container { padding: 20px; background: white; margin: 20px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        h2 { color: #333; border-bottom: 2px solid #8d5d30ff; padding-bottom: 10px; display: inline-block; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #975529ff; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        tr:hover { background-color: #ddd; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2 class="logo">Admin Panel</h2>
    <a href="dashboard_new.php">Dashboard</a>
    <a href="order_list1.php">Orders</a>
    <a href="view_bookings.php">Event Bookings</a>
    <a href="newslettershow.php">Newsletter</a>
    <a href="addxmenu.php">Add Menu</a>
    <a href="update_new1.php?id=26">Update Menu</a>
    <a href="login_dash.php" class="active">Customer Login</a>
    <a href="view_feedback.php">Feedback</a>
    
    <a href="sales_reports.php">Sales</a>
    <a href="gallerypic.php">Gallery</a>
   
</div>

<div class="main">
    <div class="navbar">
        <h1>Registered Customers</h1>
        <a href="task3.php" class="logout-btn">Logout</a>
    </div>

    <div class="content-area">
        <div class="table-container">
            <h2>Customer Details</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Address</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            // Handle potential column name differences
                            $name = isset($row['full_name']) ? $row['full_name'] : (isset($row['name']) ? $row['name'] : 'N/A');
                            $address = isset($row['address']) ? $row['address'] : 'N/A';
                            
                            echo "<tr>
                                <td>{$row['customer_id']}</td>
                                <td>{$name}</td>
                                <td>{$row['email']}</td>
                                <td>{$row['phone']}</td>
                                <td>{$address}</td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' style='text-align:center;'>No customers found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
