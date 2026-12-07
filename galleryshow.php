<?php
session_start();
include("includes/db_new.php");
error_reporting(0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <!-- SweetAlert (FIXED) -->
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

    <link rel="stylesheet" href="css/style.css">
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
            background-color: #6b502cff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            position: fixed;
            top: 0;
            width: 100%;
        }

        nav a {
            text-decoration: none;
            color: #333;
        }

        .btn {
            padding: 15px 30px;
            background-color: transparent;
            border: 2px solid #a37d2bff;
            color: #333;
            font-weight: bold;
            text-decoration: none;
        }

        .btn:hover {
            background-color: #b88130ff;
        }

        .sidebar {
            top: 95px;
            width: 180px;
            background-color: #684028ff;
            bottom: 0;
            position: fixed;
            left: 0;
            padding: 20px;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
        }

        .sidebar li {
            padding: 15px;
            font-size: 20px;
        }

        .sidebar li:hover,
        .sidebar li.active {
            background-color: #af5d2dff;
        }

        ul li a {
            color: white;
            font-weight: bold;
            font-size: 18px;
        }

        .content {
            margin-left: 15%;
            margin-top: 110px;
            padding: 20px;
        }

        table {
            background-color: white;
            width: 60%;
            margin-left: 1%;
        }

        th, td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #f2f2f2;
        }

        .delete {
            background: transparent;
            color: red;
            border: none;
            font-size: 40px;
            cursor: pointer;
        }

        .back-button {
            padding: 5px 10px;
            background-color: #f0f0f0;
            border: 1px solid #ccc;
            border-radius: 4px;
            text-decoration: none;
            color: #333;
        }

        .heading-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
    </style>
</head>

<body>

<header>
    <nav>
        <a href="#">
            <img src="logo2.png" width="350" height="80" alt="Logo">
        </a>
        <a href="task3.php" class="btn">Logout</a>
    </nav>
</header>

<div class="sidebar">
    <aside>
        <ul>
            <li><a href="dashboard_new.php">Dashboard</a></li>
            <li><a href="feedback2.php">Contact Form</a></li>
        
            <li><a href="newslettershow.php">Newsletters</a></li>
            <li><a href="addxmenu.php">Menu Items</a></li>
            <li><a href="order_list1.php">Order</a></li>
            <li class="active"><a href="gallerypic.php">Gallery</a></li>
        </ul>
    </aside>
</div>

<div class="content">
    <div class="heading-container">
        <h2>Gallery</h2>
        <a href="gallerypic.php" class="back-button">←</a>
    </div>

    <?php
    $query = "SELECT * FROM gallery";
    $data  = mysqli_query($conn, $query);
    $total = mysqli_num_rows($data);

    if ($total > 0) {
    ?>
        <table>
            <tr>
                <th>Id</th>
                <th>Image</th>
                <th>Remove</th>
            </tr>

            <?php while ($result = mysqli_fetch_assoc($data)) { ?>
                <tr>
                    <td><?php echo $result['id']; ?></td>

                    <td>
                        <?php
                        $path = $result['file_upload'];
                        $src = $path;
                        if (!preg_match('/^(uploads|image)\//', $path)) {
                            if (file_exists('uploads/'.$path)) {
                                $src = 'uploads/'.$path;
                            } elseif (file_exists('image/'.$path)) {
                                $src = 'image/'.$path;
                            }
                        }
                        ?>
                        <img 
                            src="<?php echo htmlspecialchars($src); ?>"
                            height="100"
                            width="100"
                            style="border-radius:20px;"
                            alt="Gallery Image">
                    </td>

                    <td>
                        <a href="gdelete.php?id=<?php echo $result['id']; ?>"
                           onclick="return checkdelete();">
                            <button class="delete">X</button>
                        </a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    <?php
    } else {
        echo "<p>No record found</p>";
    }
    ?>
</div>

<script>
function checkdelete() {
    return confirm("Are you sure you want to delete this image?");
}
</script>

</body>
</html>
