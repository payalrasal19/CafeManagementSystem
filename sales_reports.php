<?php
include("includes/db_new.php");

// 1. Calculate Sales (Daily, Weekly, Monthly)
// We need to join orders1 and order_items1 because price is in order_items1 and date is in orders1
// Assuming orders1 has 'order_date' or 'created_at'

// Daily Sales
$daily_query = "
    SELECT SUM(oi.price * oi.quantity) as total 
    FROM order_items1 oi
    JOIN orders1 o ON oi.order_id = o.id
    WHERE DATE(o.order_date) = CURDATE()
";
$daily_result = mysqli_query($conn, $daily_query);
$daily_sales = mysqli_fetch_assoc($daily_result)['total'] ?? 0;

// Weekly Sales (Last 7 Days)
$weekly_query = "
    SELECT SUM(oi.price * oi.quantity) as total 
    FROM order_items1 oi
    JOIN orders1 o ON oi.order_id = o.id
    WHERE DATE(o.order_date) >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
";
$weekly_result = mysqli_query($conn, $weekly_query);
$weekly_sales = mysqli_fetch_assoc($weekly_result)['total'] ?? 0;

// Monthly Sales (Last 30 Days)
$monthly_query = "
    SELECT SUM(oi.price * oi.quantity) as total 
    FROM order_items1 oi
    JOIN orders1 o ON oi.order_id = o.id
    WHERE DATE(o.order_date) >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
";
$monthly_result = mysqli_query($conn, $monthly_query);
$monthly_sales = mysqli_fetch_assoc($monthly_result)['total'] ?? 0;


// 2. Most Ordered Food (Pie Chart Data)
$most_ordered_query = "
    SELECT item_name, SUM(quantity) as total_qty 
    FROM order_items1 
    GROUP BY item_name 
    ORDER BY total_qty DESC 
    LIMIT 5
";
$most_ordered_result = mysqli_query($conn, $most_ordered_query);

$food_names = [];
$food_counts = [];
while ($row = mysqli_fetch_assoc($most_ordered_result)) {
    $food_names[] = $row['item_name'];
    $food_counts[] = $row['total_qty'];
}

// 3. Most Liked Food (Proxy: Ratings Distribution from feedback2)
// Since feedback2 doesn't have item names, we show overall satisfaction
$rating_query = "
    SELECT rating, COUNT(*) as count 
    FROM feedback2 
    GROUP BY rating 
    ORDER BY rating DESC
";
$rating_result = mysqli_query($conn, $rating_query);

$ratings = [];
$rating_counts = [];
while ($row = mysqli_fetch_assoc($rating_result)) {
    $ratings[] = $row['rating'] . " Stars";
    $rating_counts[] = $row['count'];
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Reports | Admin</title>
    <link rel="stylesheet" href="css/dashboard_new.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; }
        .stats-container {
            display: flex;
            justify-content: space-between;
            margin: 20px;
            gap: 20px;
            flex-wrap: wrap;
        }
        .stat-card {
            flex: 1 1 280px;
            min-width: 260px;
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            text-align: center;
            border-bottom: 5px solid #e74c3c;
        }
        .stat-card h3 { color: #555; margin-bottom: 10px; font-size: 18px; }
        .stat-card p { font-size: 24px; font-weight: bold; color: #333; margin: 0; }
        
        .charts-container {
            display: flex;
            justify-content: space-between;
            margin: 30px;
            flex-wrap: wrap;
            gap: 20px;
        }
        .chart-box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            width: 45%;
            min-width: 300px;
        }
        .chart-box:first-child {
         padding-right: 0;
         margin-right: auto
          }

        h2 { margin-left: 20px; color: #333; }
        .list-section { margin: 20px; }
        .spaced-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 12px;
            background: white;
            padding: 20px;
            margin:20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .spaced-table th, .spaced-table td {
            padding: 12px 16px;
            text-align: left;
            border: 1px solid #eee;
        }
        .spaced-table th {
            background: #7e6b39ff;
            color: #fff;
        }
        .spaced-table tr {
            background: #faf4ea;
        }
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
    <a href="login_dash.php">Customer Login</a>
    <a href="view_feedback.php">Feedback</a>
    
    <a href="sales_reports.php" class="active">Sales Reports</a> <!-- Updated Link -->
    <a href="gallerypic.php">Gallery</a>
    
</div>

<div class="main">
    <div class="navbar">
        <h1>Sales & Analytics</h1>
        <a href="task3.php" class="logout-btn">Logout</a>
    </div>

    <div class="content-area">
        
        <h2>Sales Overview</h2>
        <div class="stats-container">
            <div class="stat-card">
                <h3>Weekly Sales (7 Days)</h3>
                <p>₹ <?php echo number_format($weekly_sales, 2); ?></p>
            </div>
            <div class="stat-card">
                <h3>Monthly Sales (30 Days)</h3>
                <p>₹ <?php echo number_format($monthly_sales, 2); ?></p>
            </div>
            <div class="stat-card">
                <h3>Daily Sales (Today)</h3>
                <p>₹ <?php echo number_format($daily_sales, 2); ?></p>
            </div>
        </div>

        <div class="charts-container">
            <div class="chart-box">
                <h3 style="text-align:center;">Most Ordered Food</h3>
                <canvas id="orderedChart"></canvas>
            </div>
            <div class="chart-box">
                <h3 style="text-align:center;">Customer Satisfaction (Ratings)</h3>
                <canvas id="likedChart"></canvas>
            </div>
        </div>

        <div class="list-section">
            <h2>Top 5 Most Ordered Items</h2>
            <table class="spaced-table">
                <tr>
                    <th>Item</th>
                    <th>Total Quantity</th>
                </tr>
                <?php
                if (!empty($food_names)) {
                    for ($i = 0; $i < count($food_names); $i++) {
                        echo "<tr>
                                <td>".htmlspecialchars($food_names[$i])."</td>
                                <td>".htmlspecialchars($food_counts[$i])."</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='2'>No data available</td></tr>";
                }
                ?>
            </table>
        </div>

    </div>
</div>

<script>
    // Most Ordered Food Chart
    const ctxOrdered = document.getElementById('orderedChart').getContext('2d');
    new Chart(ctxOrdered, {
        type: 'pie',
        data: {
            labels: <?php echo json_encode($food_names); ?>,
            datasets: [{
                data: <?php echo json_encode($food_counts); ?>,
                backgroundColor: ['#e74c3c', '#3498db', '#f1c40f', '#2ecc71', '#9b59b6'],
            }]
        }
    });

    // Most Liked (Ratings) Chart
    const ctxLiked = document.getElementById('likedChart').getContext('2d');
    new Chart(ctxLiked, {
        type: 'doughnut',
        data: {
            labels: <?php echo json_encode($ratings); ?>,
            datasets: [{
                data: <?php echo json_encode($rating_counts); ?>,
                backgroundColor: ['#27ae60', '#2ecc71', '#f1c40f', '#e67e22', '#e74c3c'],
            }]
        }
    });
</script>

</body>
</html>
