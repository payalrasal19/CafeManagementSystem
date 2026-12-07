<?php
include("includes/db_new.php"); // Ensure database connection

// Fetch total earnings
$totalEarningsQuery = "SELECT COALESCE(SUM(total_price), 0) AS total_earnings FROM orders WHERE order_status = 'Completed'";
$totalEarningsResult = $conn->query($totalEarningsQuery);
if (!$totalEarningsResult) {
    die("Query Error: " . $conn->error);
}
$totalEarnings = $totalEarningsResult->fetch_assoc()['total_earnings'] ?? 0;

// Fetch total orders
$totalOrdersQuery = "SELECT COUNT(order_id) AS total_orders FROM orders";
$totalOrdersResult = $conn->query($totalOrdersQuery);
$totalOrders = $totalOrdersResult->fetch_assoc()['total_orders'] ?? 0;

// Fetch completed orders
$completedOrdersQuery = "SELECT COUNT(order_id) AS completed_orders FROM orders WHERE order_status = 'Completed'";
$completedOrdersResult = $conn->query($completedOrdersQuery);
$completedOrders = $completedOrdersResult->fetch_assoc()['completed_orders'] ?? 0;

// Fetch pending orders
$pendingOrdersQuery = "SELECT COUNT(order_id) AS pending_orders FROM orders WHERE order_status = 'Pending'";
$pendingOrdersResult = $conn->query($pendingOrdersQuery);
$pendingOrders = $pendingOrdersResult->fetch_assoc()['pending_orders'] ?? 0;

// Fetch cancelled orders
$cancelledOrdersQuery = "SELECT COUNT(order_id) AS cancelled_orders FROM orders WHERE order_status = 'Cancelled'";
$cancelledOrdersResult = $conn->query($cancelledOrdersQuery);
$cancelledOrders = $cancelledOrdersResult->fetch_assoc()['cancelled_orders'] ?? 0;

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="css/https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
    font-family: sans-serif; /* Choose a suitable font */
    margin: 0;
    padding: 0;
    background-color:white; /* Example background color */
   
}
nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px;
    background-color: #9c5c27ff;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}




nav a {
    text-decoration: none;
    color: #333; /* Example link color */
}

nav a:hover{
color: blue;
}

.btn {
            padding: 15px 30px;
            background-color: transparent;
            border: 2px solid #ffca3a;
            color: #fff;
            font-weight: bold;
            text-decoration: none;
        }
        
        .btn:hover {
            background-color: #ffca3a;
            color: #333;
        }

.sidebar {
    box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.1);
    top: 100px;
    width: 270px;
    z-index: 1039;
    background-color: grey;
    bottom: 0;
    margin-top: 0px;
    position: fixed;
    left: 0;
    transition: all 0.2;
    padding: 20px;
}

.sidebar ul {
    list-style: none;
    padding: 0;
}
.sidebar span{
    transition: all 0.2s ease-in-out 0s;
    display: inline-block;
    margin-left: 10px;
    white-space: nowrap;
}
   

.sidebar li{
    padding: 10px;
    cursor: pointer;
    border-radius: 5px;
    transition: background-color 0.3s;
    list-style: none;
    padding-bottom: 30x;
    font-size:20px;
}

.sidebar li:hover, .sidebar li.active {
            background-color:#e63946;
        }

ul li a{
    color: white;
    font-weight: bold;
    font-size:18px;
}

ul li a:hover{
    color:black;
    text-decoration: none;
}


.content{
    margin-left:50%;
    margin-top: 0%;
}



        </style>
</head>
<body class="bg-light">
<header class="header">
    <nav>
    <a href="#home" class="logo">
                <img src="logo2.png" width="350" height="80"  margin-bottom="90%" alt="">
            </a>
            <a href="task3.php" class="btn">Logout</a>
    </nav>
 </header> 
<div class="sidebar">
  <aside>
    <ul>
        <li>
            <a href="dashboard.php"><i class="fa fa-dashboard"></i><span>Dashboard</span></a>
        </li>
        <li>
            <a href="feedbackshow.php"><i class="fa fa-calendar"></i><span>Contact Form</span></a>
        </li>
        <li>
            <a href="featuredfood.php"><i class="fa fa-user-md"></i><span>Featured</span></a>
        </li>
        <li >
                    <a href="cateadd.php"><i class="fa fa-calendar-check-o"></i><span>Category</span></a>
                </li>
        <li>
            <a href="newslettershow.php"><i class="fa fa-user-md"></i><span>Newsletters </span></a>
        </li>
        <li>
            <a href="addxmenu.php"><i class="fa fa-user-md"></i><span>Menu Items</span></a>
        </li>
        <li>
            <a href="orderpl.php"><i class="fa fa-user-md"></i><span>Order </span></a>
        </li>
        <li>
            <a href="gallerypic.php"><i class="fa fa-user-md"></i><span>Gallery</span></a>
        </li>
       
    </ul>
 </aside>
</div> 
<div class="content">
<div class="container mt-5">
    <h2 >Admin Dashboard</h2>
    
    <div class="row">
        <!-- Total Earnings -->
        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-header">Total Earnings</div>
                <div class="card-body">
                    <h4 class="card-title">Rs <?php echo number_format($totalEarnings, 2); ?></h4>
                </div>
            </div>
        </div>

        <!-- Total Orders -->
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
                <div class="card-header">Total Orders</div>
                <div class="card-body">
                    <h4 class="card-title"><?php echo $totalOrders; ?></h4>
                </div>
            </div>
        </div>

        <!-- Completed Orders -->
        <div class="col-md-4">
            <div class="card text-dark bg-warning mb-3">
                <div class="card-header">Completed Orders</div>
                <div class="card-body">
                    <h4 class="card-title"><?php echo $completedOrders; ?></h4>
                </div>
            </div>
        </div>

        <!-- Pending Orders -->
        <div class="col-md-4">
            <div class="card text-dark bg-info mb-3">
                <div class="card-header">Pending Orders</div>
                <div class="card-body">
                    <h4 class="card-title"><?php echo $pendingOrders; ?></h4>
                </div>
            </div>
        </div>

        <!-- Cancelled Orders -->
        <div class="col-md-4">
            <div class="card text-white bg-danger mb-3">
                <div class="card-header">Cancelled Orders</div>
                <div class="card-body">
                    <h4 class="card-title"><?php echo $cancelledOrders; ?></h4>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
