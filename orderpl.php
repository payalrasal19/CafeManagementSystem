<?php
session_start();
include("includes/db_new.php");

$sql = "SELECT * FROM orders ORDER BY order_date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: sans-serif;
            margin: 0;
            padding: 0;
            background-color: white;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 5px;
            background-color: #745e3dff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            width: 100%;
            position: fixed;
            top: 0;
            z-index: 1000;
        }

        nav a {
            text-decoration: none;
            color: #744d3eff;
        }

        nav a:hover {
            color: blue;
        }

        .btn {
            padding: 15px 30px;
            background-color: transparent;
            border: 2px solid #ffca3a;
            color: #7e6847ff;
            font-weight: bold;
            text-decoration: none;
            margin-right: 15px;
        }

        .btn:hover {
            background-color: #ffca3a;
            color: #816336ff;
        }

        .sidebar {
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.1);
            top: 95px;
            width: 180px;
            z-index: 1039;
            background-color: #7c603cff;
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

        .sidebar span {
            transition: all 0.2s ease-in-out 0s;
            display: inline-block;
            margin-left: 10px;
            white-space: nowrap;
        }

        .sidebar li {
            padding: 5px;
            cursor: pointer;
            border-radius: 5px;
            transition: background-color 0.3s;
            list-style: none;
            padding-bottom: 30px;
            font-size: 20px;
        }

        .sidebar li:hover,
        .sidebar li.active {
            background-color: #85724bff;
        }

        ul li a {
            color: white;
            font-weight: bold;
            font-size: 18px;
        }

        ul li a:hover {
            color: black;
            text-decoration: none;
        }

        .content {
            margin-left: 16%;
            margin-top: 100px;
            padding: 20px;
        }

        h2 {
            margin-top: 0;
        }

        table {
            background-color: white;
            border-collapse: collapse;
            width: 100%;
        }

        table,
        th,
        td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }

        .delete {
            background: red;
            color: white;
            border: 0;
            outline: none;
            border-radius: 5px;
            width: 80px;
            height: 25px;
            font-weight: bold;
            cursor: pointer;
        }

        .action-icons {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .action-icons img {
            width: 20px;
            height: 20px;
            margin: 0 5px;
            cursor: pointer;
        }

        .completed {
            color: green;
        }

        .cancelled {
            color: red;
        }

        .accept {
            background-color: #e6f7e6;
            border: 1px solid #99e299;
            padding: 5px 10px;
            margin-right: 5px;
            cursor: pointer;
        }

        .cancel {
            background-color: #ffe6e6;
            border: 1px solid #e29999;
            padding: 5px 10px;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <header class="header">

        <nav>
            <a href="#home" class="logo">
                <img src="logo2.png" width="350" height="80" margin-bottom="90%" alt="">
            </a>
            <a href="task3.php" class="btn">Logout</a>
        </nav>

    </header>
    <div class="sidebar">
        <aside>
            <ul>
                <li><a href="dashboard_new.php"><i class="fa fa-dashboard"></i><span>Dashboard</span></a></li>
                <li><a href="feedbackshow.php"><i class="fa fa-calendar"></i><span>Contact Form</span></a></li>
                <li><a href="featuredfood.php"><i class="fa fa-user-md"></i><span>Featured</span></a></li>
                <li><a href="newslettershow.php"><i class="fa fa-user-md"></i><span>Newsletters</span></a></li>
                <li>
                    <a href="cateadd.php"><i class="fa fa-calendar-check-o"></i><span>Category</span></a>
                </li>
                <li><a href="addxmenu.php"><i class="fa fa-user-md"></i><span>Menu Items</span></a></li>
                <li class="active"><a href="#"><i class="fa fa-user-md"></i><span>Order</span></a></li>
                <li>
                    <a href="gallerypic.php"><i class="fa fa-user-md"></i><span>Gallery</span></a>
                </li>

            </ul>
        </aside>
    </div>
    <div class="content">
        <h2>All Orders</h2>
        <?php if ($result->num_rows > 0): ?>
            <table>
                <tr>
                    <th>Order ID</th>
                    <th>Customer Name</th>
                    <th>Email</th>
                    <th>Address</th>
                    <th>Phone</th>
                    <th>Payment Mode</th>
                    <th>Order Date</th>
                    <th>Cart Items</th>
                    <th>Order Status</th>
                </tr>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['order_id']; ?></td>
                        <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['customer_email']); ?></td>
                        <td><?php echo htmlspecialchars($row['customer_address']); ?></td>
                        <td><?php echo htmlspecialchars($row['customer_phone']); ?></td>
                        <td><?php echo $row['payment_mode']; ?></td>
                        <td><?php echo $row['order_date']; ?></td>
                        <td>
                            <?php
                            $cartItems = json_decode($row['cart_items'], true);
                            if ($cartItems) {
                                echo "<ul>";
                                foreach ($cartItems as $item) {
                                    echo "<li>" . htmlspecialchars($item['name']) . " (Qty: " . $item['quantity'] . ") - Rs." . $item['price'] * $item['quantity'] . "</li>";
                                }
                                echo "</ul>";
                            } else {
                                echo "Invalid Cart Data";
                            }
                            ?>
                        </td>
                        <td>
                            <?php
                            if ($row['order_status'] == 'completed') {
                                echo "<span class='completed'>Completed</span>";
                            } elseif ($row['order_status'] == 'cancelled') {
                                echo "<span class='cancelled'>Cancelled</span>";
                            } else {
                                echo "Pending";
                                ?>
                                <br>
                                <button class="accept"
                                    onclick="updateOrderStatus(<?php echo $row['order_id']; ?>, 'completed')">✔️</button>
                                <button class="cancel"
                                    onclick="updateOrderStatus(<?php echo $row['order_id']; ?>, 'cancelled')">❌</button>
                                <?php
                            }
                            ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p>No orders found.</p>
        <?php endif; ?>
    </div>

    <script>
        function updateOrderStatus(orderId, status) {
            var xhr = new XMLHttpRequest();
            xhr.open("POST", "update_order_status.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
            xhr.onreadystatechange = function () {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    if (xhr.responseText === "success") {
                        alert("Order status updated successfully.");
                        location.reload();
                    } else {
                        alert("Failed to update order status.");
                    }
                }
            };
            xhr.send("id=" + orderId + "&status=" + status);
        }

        function checkdelete() {
            return confirm('Are you sure?');
        }
    </script>
</body>

</html>
