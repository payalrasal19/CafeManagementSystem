<?php
include("includes/db_new.php");

// Fetch menu items
$query = mysqli_query($conn, "SELECT * FROM menu1 ORDER BY item_id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Café Menu Management</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            background: #f5efe6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 30px;
        }

        h2 {
            text-align: center;
            color: #5c3a1e;
            margin-bottom: 25px;
        }

        table {
            width: 95%;
            margin: auto;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 8px 20px rgba(92, 58, 30, 0.3);
            border-radius: 10px;
            overflow: hidden;
        }

        th {
            background: #6f4e37;
            color: #fff;
            padding: 14px;
            font-size: 16px;
        }

        td {
            padding: 12px;
            text-align: center;
            color: #3e2723;
            border-bottom: 1px solid #ddd;
        }

        tr:hover {
            background: #f0e4d7;
        }

        img {
            width: 80px;
            height: 60px;
            object-fit: cover;
            border-radius: 6px;
            border: 2px solid #d7b899;
        }

        .btn {
            padding: 7px 14px;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            margin: 2px;
            display: inline-block;
        }

        .btn-edit {
            background: #8d6e63;
            color: #fff;
        }

        .btn-edit:hover {
            background: #6d4c41;
        }

        .btn-delete {
            background: #a0522d;
            color: #fff;
        }

        .btn-delete:hover {
            background: #7b3f00;
        }

        .no-data {
            text-align: center;
            padding: 20px;
            color: #8b5a2b;
            font-size: 18px;
        }
    </style>

    <script>
        function confirmDelete(id) {
            if (confirm("Are you sure you want to delete this menu item?")) {
                window.location.href = "menu_delete.php?id=" + id;
            }
        }
    </script>
</head>

<body>

<h2>☕ Café Menu Items</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Image</th>
        <th>Item Name</th>
        <th>Price (₹)</th>
        <th>Category</th>
        <th>Actions</th>
    </tr>

    <?php
    if (mysqli_num_rows($query) > 0) {
        while ($row = mysqli_fetch_assoc($query)) {

            $img = !empty($row['file_upload']) ? $row['file_upload'] : "default.png";

            echo "
            <tr>
                <td>{$row['item_id']}</td>
                <td><img src='uploads/$img'></td>
                <td>{$row['name']}</td>
                <td>{$row['price']}</td>
                <td>{$row['category']}</td>
                <td>
                    <a href='update_new1.php?id={$row['item_id']}' class='btn btn-edit'>Edit</a>
                    <button class='btn btn-delete' onclick='confirmDelete({$row['item_id']})'>
                        Delete
                    </button>
                </td>
            </tr>";
        }
    } else {
        echo "<tr><td colspan='6' class='no-data'>No menu items found</td></tr>";
    }
    ?>
</table>

</body>
</html>
