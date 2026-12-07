<?php
include("includes/db_new.php");
$sql = "SELECT * FROM orders1 ORDER BY order_date DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders | Admin</title>
    <link rel="stylesheet" href="css/dashboard_new.css">
    <style>
        .table-wrap {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0px 5px 15px rgba(0,0,0,0.1);
        }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        th { background-color: var(--brown); color: white; }
        tr:nth-child(even) { background: #faf4ea; }
    </style>
    </head>
<body>
    <div class="sidebar">
        <h2 class="logo">Admin Panel</h2>
        <a href="dashboard_new.php">Dashboard</a>
        <a href="order_list1.php" class="active">Orders</a>
        <a href="view_bookings.php">Event Bookings</a>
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
            <h1>Orders</h1>
            <a href="task3.php" class="logout-btn">Logout</a>
        </div>
        <div class="content-area">
            <div class="table-wrap">
                <h3 style="color: var(--brown); margin-bottom: 10px;">Order List</h3>
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Address</th>
                        <th>Phone</th>
                        <th>Payment Mode</th>
                        <th>Order Date</th>
                    </tr>
                    <?php
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>
                                <td>{$row['id']}</td>
                                <td>{$row['name']}</td>
                                <td>{$row['email']}</td>
                                <td>{$row['address']}</td>
                                <td>{$row['phone']}</td>
                                <td>{$row['payment_mode']}</td>
                                <td>{$row['order_date']}</td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='7'>No Orders Found</td></tr>";
                    }
                    ?>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
