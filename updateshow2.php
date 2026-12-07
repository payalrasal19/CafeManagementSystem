<?php
// DB Connection
$servername = "localhost";
$username = "root";
$password = "Manasvi";
$dbname = "manasvi";

$conn = new mysqli($servername, $username, $password, $dbname);

// Fetch menu items from menu1 table
$result = $conn->query("SELECT * FROM menu1 ORDER BY item_id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Show Menu Items</title>
    <style>
        body { font-family: sans-serif; margin: 0; background: white; }

        nav {
            display: flex; justify-content: space-between; align-items: center;
            padding: 5px; background-color: #755836ff; position: fixed; top: 0;
            width: 100%; z-index: 1000;
        }

        .sidebar {
            background-color: #794e35ff; width: 250px; position: fixed; top: 95px;
            bottom: 0; padding: 20px;
        }

        .content {
            margin-left: 270px; margin-top: 110px; padding: 20px;
        }

        table {
            width: 100%; border-collapse: collapse;
            background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        th {
            background: #8b4513; color: white; padding: 10px; font-size: 18px;
        }

        td {
            padding: 10px; border-bottom: 1px solid #ddd;
            text-align: center;
        }

        img {
            width: 90px; height: 90px; object-fit: cover; border-radius: 5px;
        }

        .btn { padding: 6px 12px; border-radius: 5px; color: white; text-decoration: none; }

        .edit-btn { background: #ffca3a; color: black; }
        .delete-btn { background: #b22222; }
    </style>
</head>

<body>

<nav>
    <img src="logo2.png" width="270">
</nav>

<div class="sidebar"></div>

<div class="content">
    <h2>Menu Items</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Name</th>
            <th>Description</th>
            <th>Price</th>
            <th>Category</th>
            <th>Actions</th>
        </tr>

        <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['item_id']; ?></td>

            <td>
                <img src="uploads/<?php echo $row['image']; ?>" alt="Food">
            </td>

            <td><?php echo $row['name']; ?></td>

            <td><?php echo $row['description']; ?></td>

            <td>₹<?php echo $row['price']; ?></td>

            <td><?php echo $row['category']; ?></td>

            <td>
                <a class="btn edit-btn" href="update_menu.php?item_id=<?php echo $row['item_id']; ?>">Edit</a>
            </td>

        </tr>
        <?php } ?>

    </table>

</div>

</body>
</html>
