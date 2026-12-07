<?php
include("includes/db_new.php");

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM menu1 WHERE item_id=$id");

echo "<script>alert('Deleted Successfully');window.location='menulistshow.php';</script>";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <title>update Menu</title>

    <style>
        body { font-family: sans-serif; margin: 0; padding: 0; background: white; }

        nav {
            display: flex; justify-content: space-between; align-items: center;
            padding: 5px; background-color: #755836ff; position: fixed; top: 0;
            width: 100%; z-index: 1000;
        }

        .btn { padding: 10px 20px; border: 2px solid #644e31ff; color: white;
               font-weight: bold; background: transparent; text-decoration: none; }

        .btn:hover { background: #ffca3a; color: #724226ff; }

        .sidebar {
            background-color: #794e35ff; width: 250px; position: fixed; top: 95px;
            bottom: 0; padding: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        .sidebar ul { list-style: none; padding: 0; }
        .sidebar li { padding: 10px 0; font-size: 20px; }
        .sidebar li:hover, .active { background:#a04d34ff; }

        .sidebar a { color:white; font-weight:bold; text-decoration:none; }

        .content {
            margin-left: 270px; margin-top: 100px; padding: 20px;
        }

        .container {
            padding:20px; background:white; width:90%;
            margin:auto; border-radius:5px;
            box-shadow:0 2px 5px rgba(0,0,0,0.2);
        }

        form label { display:block; margin-top:10px; }
        form input, form textarea, form select {
            width:100%; padding:10px; border-radius:4px; border:1px solid #ccc;
        }

        .btn2 {
            background:#8b4513; color:white; margin-top:15px;
            padding:10px 15px; border:none; border-radius:4px; cursor:pointer;
        }

        .btn2:hover { background:#ffca3a; color:#333; }

        .btn3 {
            float:right; padding:6px 12px; background:#8b4513; 
            border:2px solid #ffca3a; color:white; border-radius:20px;
        }

        .btn3:hover { background:#ffca3a; color:black; }
    </style>
</head>

<body>

    <nav>
        <a><img src="logo2.png" width="300"></a>
        <a href="task3.php" class="btn">Logout</a>
    </nav>

    <div class="sidebar">
        <ul>
            <li><a href="dashboard_new.php">Dashboard</a></li>
            <li><a href="feedbackshow.php">Contact Form</a></li>
            <li><a href="featuredfood.php">Featured</a></li>
            <li><a href="cateadd.php">Category</a></li>
            <li><a href="newslettershow.php">Newsletters</a></li>
            <li class="active"><a href="menu_neww.php">Menu Items</a></li>
            <li><a href="order_confirmation.php">Order</a></li>
            <li><a href="gallerypic.php">Gallery</a></li>
        </ul>
    </div>

    <div class="content">
        <div class="container">

            <a href="menulistshow.php" class="btn3">Show</a>
            <h2>Update Menu Item</h2>

            <form action="" method="post" enctype="multipart/form-data">

                <label>Item Name</label>
                <input type="text" name="name" required>

                <label>Description</label>
                <textarea name="description" rows="4" required></textarea>

                <label>Price</label>
                <input type="number" name="price" required>

                <label>Category</label>
                <select name="category" required>
                    <option value="Cake">Cake</option>
                    <option value="Ice Cream">Ice Cream</option>
                    <option value="Pasta">Pasta</option>
                    <option value="Sandwich">Sandwich</option>
                    <option value="Spanchi">Spanchi</option>
                </select>

                <label>Image</label>
                <input type="file" name="uploadfile">

                <a href="updateshow.php" type="submit" name="submit" class="btn2">show</a>

            </form>

        </div>
    </div>

</body>
</html>

