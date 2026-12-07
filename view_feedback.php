<?php
include("includes/db_new.php");

function stars($rating) {
    $output = "";
    for ($i = 1; $i <= 5; $i++) {
        if ($i <= $rating) {
            $output .= "<span style='color: gold; font-size:22px;'>&#9733;</span>";
        } else {
            $output .= "<span style='color: lightgray; font-size:22px;'>&#9733;</span>";
        }
    }
    return $output;
}

$result = mysqli_query($conn, "SELECT * FROM feedback2 ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Feedback</title>

    <style>
        body {
            margin: 0;
            background: #f2f2f2;
            font-family: Arial, sans-serif;
        }
        header nav {
            background-color: #613314ff;
            padding: 15px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        nav ul {
            list-style: none;
            display: flex;
            gap: 20px;
            margin-right: 30%;
        }
        nav ul li a {
            text-decoration: none;
            color: #fff;
            font-size: 18px;
            font-style: italic;
            font-weight: 600;
        }

        .container {
            width: 90%;
            margin: 40px auto;
        }
        h2 {
            text-align: center;
            color: #613314ff;
            margin-bottom: 30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        th {
            background: #8b4922ff;
            color: white;
            padding: 12px;
            font-size: 18px;
        }
        td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #ddd;
            font-size: 16px;
        }
        tr:hover {
            background: #fcefe6;
        }
    </style>
</head>
<body>

<header class="navbar">
    <nav>
        <a href="task3.php" class="logo">
            <img src="logo2.png" width="300" height="70" alt="">
        </a>

        <ul>
            <li><a href="task3.php">HOME</a></li>
            <li><a href="abt.php">ABOUT</a></li>
            <li><a href="menu_neww.php">MENU</a></li>
            <li><a href="event.php">EVENTS</a></li>
            <li><a href="view_feedback.php">REVIEW</a></li>
            <li><a href="feedback2.php">CONTACT</a></li>
        </ul>
    </nav>
</header>

<div class="container">
    <h2>Customer Feedback</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Rating</th>
            <th>Comment</th>
            <th>Date</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?= $row['id']; ?></td>
                <td><?= $row['name']; ?></td>
                <td><?= $row['email']; ?></td>
                <td><?= stars($row['rating']); ?></td>
                <td><?= $row['comment']; ?></td>
                <td><?= $row['created_at']; ?></td>
            </tr>
        <?php } ?>

    </table>
</div>

</body>
</html>
