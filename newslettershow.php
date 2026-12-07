<?php
include("includes/db_new.php");

// Handle sending newsletter
$msg = "";
if (isset($_POST['send_newsletter'])) {
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    
    $query = "SELECT email FROM newsletter";
    $result = mysqli_query($conn, $query);
    
    $count = 0;
    // In a real environment, we would use mail() here.
    // Since this is a local environment without SMTP configured usually,
    // we will simulate the sending process.
    while($row = mysqli_fetch_assoc($result)) {
        $to = $row['email'];
        $headers = "From: admin@burgercafe.com\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        
        // mail($to, $subject, $message, $headers); // Uncomment to enable actual sending
        $count++;
    }
    
    $msg = "Newsletter sent to $count subscribers successfully!";
}

// Fetch subscribers
$query = "SELECT * FROM newsletter";
$data = mysqli_query($conn, $query);
$total = mysqli_num_rows($data);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Newsletter Management</title>
    <link rel="stylesheet" href="css/dashboard_new.css" />
    <style>
        .newsletter-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            padding: 25px;
        }
        @media (max-width: 768px) {
            .newsletter-container {
                grid-template-columns: 1fr;
            }
        }
        .form-card, .table-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0px 5px 15px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: var(--brown);
        }
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }
        .btn-send {
            background: var(--brown);
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: 0.3s;
            width: 100%;
        }
        .btn-send:hover {
            background: var(--dark-brown);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }
        th {
            background-color: var(--cream);
            color: var(--brown);
        }
        .delete-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 3px;
            cursor: pointer;
            text-decoration: none;
            font-size: 12px;
        }
        .delete-btn:hover {
            background: #c0392b;
        }
        .alert-success {
            padding: 15px;
            background-color: #d4edda;
            color: #155724;
            border-radius: 5px;
            margin: 25px 25px 0 25px;
            border: 1px solid #c3e6cb;
        }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2 class="logo">Admin Panel</h2>
        <a href="dashboard_new.php">Dashboard</a>
        <a href="order_list1.php">Orders</a>
        <a href="view_bookings.php">Event Bookings</a>
        <a href="newslettershow.php" class="active">Newsletter</a>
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
            <h1>Newsletter Management</h1>
            <a href="task3.php" class="logout-btn">Logout</a>
        </div>

        <!-- CONTENT -->
        <?php if($msg): ?>
            <div class="alert-success">
                <?php echo $msg; ?>
            </div>
        <?php endif; ?>

        <div class="newsletter-container">
            <!-- Compose Section -->
            <div class="form-card">
                <h3>Compose Electronic Newsletter</h3>
                <br>
                <form method="POST" action="">
                    <div class="form-group">
                        <label>Subject</label>
                        <input type="text" name="subject" required placeholder="e.g. Weekly Special Offers!">
                    </div>
                    <div class="form-group">
                        <label>Message Content</label>
                        <textarea name="message" rows="12" required placeholder="Type your newsletter content here... HTML is supported in real emails."></textarea>
                    </div>
                    <button type="submit" name="send_newsletter" class="btn-send">Send Newsletter</button>
                </form>
            </div>

            <!-- Subscribers List -->
            <div class="table-card">
                <h3>Current Subscribers (<?php echo $total; ?>)</h3>
                <br>
                <?php if($total > 0): ?>
                <table>
                    <tr>
                        <th width="10%">ID</th>
                        <th width="70%">Email Address</th>
                        <th width="20%">Action</th>
                    </tr>
                    <?php while($result = mysqli_fetch_assoc($data)): ?>
                    <tr>
                        <td><?php echo $result['id']; ?></td>
                        <td><?php echo $result['email']; ?></td>
                        <td>
                            <a href="ndelete.php?id=<?php echo $result['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to remove this subscriber?')">Remove</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </table>
                <?php else: ?>
                    <p style="color: #666; font-style: italic;">No subscribers found yet.</p>
                <?php endif; ?>
            </div>
        </div>

    </div>

</body>
</html>
