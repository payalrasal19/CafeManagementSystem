<?php
include("includes/db_new.php");

// ---------------- FETCH ITEM ----------------
if (!isset($_GET['id'])) {
    die("ID not provided in URL");
}

$id = intval($_GET['id']);

$fetch = mysqli_query($conn, "SELECT * FROM menu1 WHERE item_id=$id");

if (!$fetch || mysqli_num_rows($fetch) == 0) {
    die("Item not found");
}

$row = mysqli_fetch_assoc($fetch);

// ---------------- UPDATE ----------------
if (isset($_POST['update'])) {

    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $cat = $_POST['category'];

    $query = "UPDATE menu1 SET name=?, description=?, price=?, category=? WHERE item_id=?";

    $stmt = $conn->prepare($query);

    if (!$stmt) {
        die("Prepare failed: " . $conn->error); // <-- SHOW REAL ERROR
    }

    $stmt->bind_param("ssdsi", $name, $desc, $price, $cat, $item_id);

    if ($stmt->execute()) {
        echo "<script>alert('Menu updated successfully'); window.location='updateshow.php';</script>";
    } else {
        echo "Error updating: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <title>Update Menu</title>

    <style>
        body { font-family: sans-serif; margin: 0; padding: 0; background: #f7f7f7; }

        nav {
            display: flex; justify-content: space-between; align-items: center;
            padding: 10px; background-color: #755836; color: white;
            position: fixed; top: 0; width: 100%; z-index: 1000;
        }

        .btn { padding: 10px 20px; border: 2px solid #d1b38d; color: white;
               font-weight: bold; background: transparent; text-decoration: none;
               border-radius: 5px; }

        .btn:hover { background: #ffca3a; color: black; }

        .sidebar {
            background-color: #6d4b3d; width: 230px; position: fixed; top: 70px;
            bottom: 0; padding: 20px; color: white;
        }

        .sidebar ul { list-style: none; padding: 0; }
        .sidebar li { padding: 12px 0; font-size: 18px; border-bottom: 1px solid #82604c; }
        .sidebar a { color: white; text-decoration: none; }

        .sidebar li:hover, .active { background:#a86b4a; padding-left: 10px; transition: 0.2s; }

        .content {
            margin-left: 260px; margin-top: 90px; padding: 20px;
        }

        .container {
            background:white; padding: 25px; width: 90%;
            border-radius: 8px; box-shadow:0 3px 8px rgba(0,0,0,0.2);
            margin:auto;
        }

        form label { display:block; margin-top:12px; font-weight: bold; }
        form input, form textarea, form select {
            width:100%; padding:10px; border-radius:4px;
            border:1px solid #ccc; margin-top:5px;
        }

        .btn2 {
            background:#8b4513; color:white;
            margin-top:20px; padding:10px 15px; border:none;
            border-radius:4px; cursor:pointer; font-size:16px;
        }

        .btn2:hover { background:#ffca3a; color:black; }

        img {
            width: 150px;
            margin-top: 10px;
            border-radius: 10px;
            border:2px solid #d1b38d;
        }

        .btn3 {
            float:right; padding:6px 14px; background:#8b4513;
            border:2px solid #ffca3a; color:white; border-radius:20px;
        }

        .btn3:hover { background:#ffca3a; color:black; }
    </style>

</head>

<body>

    <!-- NAVBAR -->
    <nav>
        <img src="logo2.png" width="250">
        <a href="task3.php" class="btn">Logout</a>
    </nav>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <ul>
            <li><a href="dashboard_new.php">Dashboard</a></li>
            <li><a href="feedbackshow.php">Contact Form</a></li>
            <li><a href="featuredfood.php">Featured</a></li>
            <li><a href="cateadd.php">Category</a></li>
            <li><a href="newslettershow.php">Newsletters</a></li>
            <li><a href="menulistshow.php">Menu Items</a></li>
            <li><a href="orderpl.php">Orders</a></li>
            <li><a href="gallerypic.php">Gallery</a></li>
        </ul>
    </div>

    <!-- MAIN CONTENT -->
    <div class="content">
        <div class="container">
            <a href="menulistshow.php" class="btn3">Back</a>
            <h2>Update Menu Item</h2>

            <form action="" method="post" enctype="multipart/form-data">

                <label>Item Name</label>
                <input type="text" name="name" value="<?= $row['name'] ?>" required>

                <label>Description</label>
                <textarea name="description" rows="4" required><?= $row['description'] ?></textarea>

                <label>Price (₹)</label>
                <input type="number" name="price" value="<?= $row['price'] ?>" required>

                <label>Category</label>
                <select name="category" required>
                    <option value="<?= $row['category'] ?>" selected><?= $row['category'] ?></option>
                    <option value="Cake">Cake</option>
                    <option value="Ice Cream">Ice Cream</option>
                    <option value="Pasta">Pasta</option>
                    <option value="Sandwich">Sandwich</option>
                    <option value="Spanchi">Spanchi</option>
                    <option value="Others">Others</option>
                </select>

                <label>Existing Image</label><br>
                <img src="uploads/<?= $row['file_upload'] ?>">

                <label>Upload New Image (Optional)</label>
                <input type="file" name="file_upload">

                <button type="submit" name="update" class="btn2">Update Menu</button>

            </form>

        </div>
    </div>

</body>
</html>
