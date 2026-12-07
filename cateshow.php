<?php
session_start();
include("includes/db_new.php");

error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Category Food List</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <!-- SweetAlert -->
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

    <style>
        body {
            font-family: sans-serif;
            margin: 0;
            background: #fff;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 5px 20px;
            background-color: #a76426ff;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }

        .btn {
            padding: 10px 20px;
            border: 2px solid #e49227ff;
            text-decoration: none;
            color: #fff;
            font-weight: bold;
        }

        .sidebar {
            position: fixed;
            top: 95px;
            left: 0;
            width: 230px;
            bottom: 0;
            background: #86592eff;
            padding: 20px;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
        }

        .sidebar li {
            padding: 12px;
            font-size: 18px;
        }

        .sidebar li a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .sidebar li.active,
        .sidebar li:hover {
            background: #ca7631ff;
            border-radius: 5px;
        }

        .content {
            margin-left: 260px;
            margin-top: 120px;
            padding: 20px;
        }

        h2 {
            margin-bottom: 10px;
        }

        table {
            width: 90%;
            border-collapse: collapse;
            background: #fff;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #f2f2f2;
        }

        img {
            border-radius: 20px;
        }

        .delete {
            background: none;
            border: none;
            color: red;
            font-size: 30px;
            cursor: pointer;
        }
    </style>
</head>

<body>

<!-- HEADER -->
<nav>
    <img src="logo2.png" width="300" height="70" alt="Logo">
    <a href="task3.php" class="btn">Logout</a>
</nav>

<!-- SIDEBAR -->
<div class="sidebar">
    <ul>
        <li><a href="dashboard_new.php">Dashboard</a></li>
        <li><a href="feedbackshow.php">Contact Form</a></li>
        <li class="active"><a href="cateadd.php">Category</a></li>
        <li><a href="newslettershow.php">Newsletter</a></li>
        <li><a href="addxmenu.php">Menu Items</a></li>
        <li><a href="order_list1.php">Orders</a></li>
        <li><a href="gallerypic.php">Gallery</a></li>
    </ul>
</div>

<!-- CONTENT -->
<div class="content">
    <h2>Category Food List</h2>

<?php
$query = "SELECT * FROM order_items1";
$data  = mysqli_query($conn, $query);

if (!$data) {
    die("Database Error: " . mysqli_error($conn));
}

if (mysqli_num_rows($data) > 0) {
?>
    <table>
        <tr>
            <th>ID</th>
            <th>Category Name</th>
            <th>Image</th>
            <th>Action</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($data)) { 
            $path = $row['image/file_upload'];
            $src = $path;
            if (!preg_match('/^(uploads|image)\//', $path)) {
                if (file_exists('uploads/'.$path)) {
                    $src = 'uploads/'.$path;
                } elseif (file_exists('image/'.$path)) {
                    $src = 'image/'.$path;
                }
            }
        ?>
            <tr>
                <td><?php echo $row['category_id']; ?></td>
                <td><?php echo htmlspecialchars($row['cname']); ?></td>
                <td>
                    <img src="<?php echo htmlspecialchars($src); ?>"
                         width="100" height="100"
                         alt="Category Image">
                </td>
                <td>
                    <a href="cdelete.php?id=<?php echo $row['category_id']; ?>"
                       onclick="return confirmDelete();">
                        <button class="delete">X</button>
                    </a>
                </td>
            </tr>
        <?php } ?>
    </table>
<?php
} else {
    echo "<p>No records found</p>";
}
?>
</div>

<script>
function confirmDelete() {
    return confirm("Are you sure you want to delete this item?");
}
</script>

</body>
</html>
