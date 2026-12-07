<?php
include("includes/db_new.php");

// Fetch data
$sql = "SELECT * FROM menu1";
$data = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Menu List</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #3b2f2f;
            color: #f5e6d3;
        }

        /* Navbar */
        .navbar {
            background: #4e342e;
            color: #fff;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
        }

        .navbar h1 {
            margin: 0;
            font-size: 22px;
        }

        .navbar a {
            background: #8d6e63;
            color: #fff;
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 5px;
        }

        /* Sidebar */
        .sidebar {
            width: 200px;
            background: #6d4c41;
            height: 100vh;
            position: fixed;
            top: 60px;
            left: 0;
            padding-top: 20px;
        }

        .sidebar a {
            display: block;
            color: #fff;
            padding: 12px 20px;
            text-decoration: none;
            margin: 5px 0;
            border-radius: 4px;
        }

        .sidebar a.active, .sidebar a:hover {
            background: #8d6e63;
        }

        /* Main content */
        .main {
            margin-left: 200px;
            padding: 80px 20px 20px 20px;
        }

        h2 {
            text-align: center;
            background: #4e3e3e;
            padding: 15px;
            border-radius: 10px;
            color: #f5e6d3;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
            background: #4a3b3b;
            border-radius: 12px;
            overflow: hidden;
        }

        th {
            background: #5c4343;
            padding: 12px;
            font-size: 17px;
        }

        td {
            padding: 12px;
            text-align: center;
        }

        tr:nth-child(even) {
            background: #574747;
        }

        .update, .delete {
            padding: 7px 15px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }

        .update {
            background: #b58963;
            color: black;
        }

        .update:hover {
            background: #d1a97c;
        }

        .delete {
            background: #b84c4c;
            color: white;
        }

        .delete:hover {
            background: #e06666;
        }

        img {
            border-radius: 10px;
        }
    </style>

    <script>
        function checkdelete() {
            return confirm("Are you sure you want to delete this item?");
        }
    </script>
</head>

<body>

<div class="navbar">
    <a><img src="logo2.png" width="280" height=45px></a>
    <a href="task3.php">Logout</a>
</div>

<div class="sidebar">
    <a href="dashboard_new.php">Dashboard</a>
    <a href="contact_form.php">Contact Form</a>
    <a href="featured.php">Featured</a>
    <a href="cateadd.php">Category</a>
    <a href="newslettershow.php">Newsletters</a>
    <a href="menu_neww.php" class="active">Menu Items</a>
    <a href="order_list1.php">Order</a>
    <a href="gallerypic.php">Gallery</a>
</div>

<div class="main">
    <h2>Menu Items</h2>
    <p><?php echo mysqli_num_rows($data); ?> items found.</p>

    <table border="1">
        <tr>
            <th>Item ID</th>
            <th>Image</th>
            <th>Name</th>
            <th>Description</th>
            <th>Price (₹)</th>
            <th>Category</th>
            <th>Actions</th>
        </tr>

        <?php while ($result = mysqli_fetch_assoc($data)): ?>
        <tr>
            <td><?php echo $result['item_id']; ?></td>
            <td><img src="uploads/<?php echo $result['file_upload']; ?>" height="60" width="60"></td>
            <td><?php echo $result['name']; ?></td>
            <td><?php echo $result['description']; ?></td>
            <td><?php echo $result['price']; ?></td>
            <td><?php echo $result['category']; ?></td>
            <td>
                <a href="update_new1.php?id=26"<?php echo $result['item_id']; ?>">
                    <button class="update">Update</button>
                </a>
                <a href="delete_menu.php?id=<?php echo $result['item_id']; ?>" onclick="return checkdelete()">
                    <button class="delete">Delete</button>
                </a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>
