<?php
include("includes/db_new.php");

if (!isset($_GET['id'])) {
    die("Booking ID not provided");
}

$bookingID = intval($_GET['id']);

$query = "SELECT * FROM event_bookings WHERE id='$bookingID'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    die("Booking not found");
}

$booking = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation Bill</title>
    <style>
        body {
            font-family: 'Georgia', serif; /* More classic/bill look */
            background-color: #f4ece4; /* Light beige background */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            color: #4e342e; /* Dark brown text */
        }
        .bill-container {
            background: #fff;
            padding: 40px;
            width: 100%;
            max-width: 600px;
            border: 2px solid #8d6e63; /* Brown border */
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(93, 64, 55, 0.2);
            position: relative;
        }
        /* Decorative corners */
        .bill-container::before {
            content: '';
            position: absolute;
            top: 10px;
            left: 10px;
            right: 10px;
            bottom: 10px;
            border: 1px dashed #a1887f;
            pointer-events: none;
        }
        
        h1 {
            text-align: center;
            color: #3e2723; /* Very dark brown */
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 2px;
            border-bottom: 2px solid #8d6e63;
            padding-bottom: 15px;
        }
        
        .cafe-info {
            text-align: center;
            margin-bottom: 30px;
            font-style: italic;
        }
        
        .bill-details {
            margin-bottom: 30px;
        }
        
        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            border-bottom: 1px dotted #d7ccc8;
            padding-bottom: 5px;
        }
        
        .detail-label {
            font-weight: bold;
            color: #5d4037;
        }
        
        .detail-value {
            color: #3e2723;
            text-align: right;
        }
        
        .footer-note {
            text-align: center;
            margin-top: 30px;
            font-size: 0.9em;
            color: #795548;
        }
        
        .actions {
            margin-top: 30px;
            display: flex;
            gap: 15px;
            justify-content: center;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-family: sans-serif;
            text-decoration: none;
            transition: background 0.3s;
            font-weight: bold;
        }
        
        .print-btn {
            background-color: #5d4037;
            color: #fff;
        }
        
        .print-btn:hover {
            background-color: #3e2723;
        }
        
        .home-btn {
            background-color: transparent;
            border: 1px solid #5d4037;
            color: #5d4037;
        }
        
        .home-btn:hover {
            background-color: #efebe9;
        }

        @media print {
            body {
                background: white;
            }
            .bill-container {
                box-shadow: none;
                border: 2px solid #000;
            }
            .actions {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="bill-container">
    <h1>Booking Receipt</h1>
    
    <div class="cafe-info">
        <p>Cafe Food Talk</p>
        <p>Thank you for celebrating with us!</p>
    </div>

    <div class="bill-details">
        <div class="detail-row">
            <span class="detail-label">Booking ID:</span>
            <span class="detail-value">#<?php echo str_pad($booking['id'], 5, '0', STR_PAD_LEFT); ?></span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Customer Name:</span>
            <span class="detail-value"><?php echo htmlspecialchars($booking['customer_name']); ?></span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Email:</span>
            <span class="detail-value"><?php echo htmlspecialchars($booking['email']); ?></span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Phone:</span>
            <span class="detail-value"><?php echo htmlspecialchars($booking['phone']); ?></span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Event Type:</span>
            <span class="detail-value"><?php echo ucwords(str_replace('_', ' ', $booking['event_type'])); ?></span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Event Date:</span>
            <span class="detail-value"><?php echo date('F j, Y', strtotime($booking['booking_date'])); ?></span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Number of Guests:</span>
            <span class="detail-value"><?php echo $booking['number_of_guests']; ?></span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Booking Date:</span>
            <span class="detail-value"><?php echo date('d/m/Y H:i', strtotime($booking['created_at'])); ?></span>
        </div>
    </div>

    <div class="footer-note">
        <p>Please present this receipt upon arrival.</p>
        <p>For any changes, contact us at (123) 456-7890.</p>
    </div>

    <div class="actions">
        <button onclick="window.print()" class="btn print-btn">Print Receipt</button>
        <a href="task3.php" class="btn home-btn">Back to Home</a>
    </div>
</div>

</body>
</html>
