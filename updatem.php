<?php
// updateshow.php (FULL WORKING SINGLE FILE)

// DEBUG MODE – remove in production
ini_set('display_errors', 1);
error_reporting(E_ALL);

include("includes/db_new.php");

// ----------------------------------------------------------
// 1. CHECK ID IN URL
// ----------------------------------------------------------
if (!isset($_GET['id'])) {
    die("No menu ID passed. Example: updateshow.php?id=5");
}

$id = intval($_GET['id']);


// ----------------------------------------------------------
// 2. IF FORM SUBMITTED → PROCESS UPDATE
// ----------------------------------------------------------
if (isset($_POST['update'])) {

    $name        = $_POST['name'];
    $description = $_POST['description'];
    $price       = $_POST['price'];
    $category    = $_POST['category'];

    // FILE HANDLING
    $newImage = "";
    $uploadPath = "uploads/";

    if (!empty($_FILES['file_upload']['name'])) {

        $newImage = time() . "_" . basename($_FILES['file_upload']['name']);
        $target = $uploadPath . $newImage;

        if (!move_uploaded_file($_FILES['file_upload']['tmp_name'], $target)) {
            die("Image upload failed!");
        }

        // Fetch old image to delete it
        $oldQ = mysqli_query($conn, "SELECT file_upload FROM menu1 WHERE item_id=$id");
        $old = mysqli_fetch_assoc($oldQ);

        if (!empty($old['file_upload']) && file_exists("uploads/" . $old['file_upload'])) {
            unlink("uploads/" . $old['file_upload']);
        }

        // Update with image
        $sql = "UPDATE menu1 SET 
                    name='$name',
                    description='$description',
                    price='$price',
                    category='$category',
                    file_upload='$newImage'
                WHERE item_id=$id";
    } 
    else {
        // Update without image
        $sql = "UPDATE menu1 SET 
                    name='$name',
                    description='$description',
                    price='$price',
                    category='$category'
                WHERE item_id=$id";
    }

    if (mysqli_query($conn, $sql)) {
        header("Location: menulistshow.php?msg=updated");
        exit;
    } else {
        echo "Error updating: " . mysqli_error($conn);
    }
}


// ----------------------------------------------------------
// 3. FETCH DATA FOR DISPLAY
// ----------------------------------------------------------
$sql = "SELECT * FROM menu1 WHERE item_id = $id";
$res = mysqli_query($conn, $sql);

if (mysqli_num_rows($res) == 0) {
    die("Item not found!");
}

$row = mysqli_fetch_assoc($res);

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Update Menu Item</title>

<style>
    body {
        margin: 0;
        font-family: Arial;
        background: #f8f1e9;
    }

    /* NAVBAR */
    .navbar {
        width: 100%;
        height: 65px;
        background: #3e2723;
        color: white;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 30px;
        position: fixed;
        top: 0;
        z-index: 1000;
    }
    .navbar h2 { margin: 0; }

    /* SIDEBAR */
    .sidebar {
        width: 230px;
        height: 100vh;
        background: #4e342e;
        color: white;
        position: fixed;
        top: 65px;
        left: 0;
        padding-top: 20px;
    }
    .sidebar a {
        display: block;
        padding: 14px 20px;
        color: white;
        text-decoration: none;
        border-bottom: 1px solid #6d4c41;
    }
    .sidebar a:hover { background: #6d4c41; }

    /* CONTENT */
    .content {
        margin-left: 260px;
        margin-top: 95px;
        padding: 20px;
    }
    .form-box {
        width: 100%;
        max-width: 600px;
        background: white;
        padding: 25px;
        border-radius: 10px;
        margin: auto;
        box-shadow: 0 3px 10px rgba(0,0,0,0.2);
    }
    input, textarea {
        width: 100%;
        padding: 10px;
        margin-top: 8px;
        border: 1px solid #bbb;
        border-radius: 5px;
    }
    button {
        background: #8b4513;
        color: white;
        padding: 12px;
        border: none;
        margin-top: 20px;
        width: 100%;
        border-radius: 5px;
        cursor: pointer;
    }
    button:hover { background: #5d3310; }
    img { border-radius: 8px; margin-top: 10px; }
</style>

</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <h2>☕ Café Admin Panel</h2>
    <a href="logout.php" style="color:white;">Logout</a>
</div>

<!-- SIDEBAR -->
<div class="sidebar">
    <a href="dashboard_new.php">Dashboard</a>
    <a href="featuredfood.php">Featured Items</a>
    <a href="cateadd.php">Categories</a>
    <a href="menulistshow.php">Menu List</a>
    <a href="orderpl.php">Orders</a>
    <a href="gallerypic.php">Gallery</a>
</div>

<!-- CONTENT -->
<div class="content">
    <div class="form-box">

        <h2>Update Menu Item</h2>

        <form method="POST" enctype="multipart/form-data">

            <label>Item Name</label>
            <input type="text" name="name" value="<?= $row['name']; ?>" required>

            <label>Description</label>
            <textarea name="description" rows="4" required><?= $row['description']; ?></textarea>

            <label>Price (₹)</label>
            <input type="number" name="price" value="<?= $row['price']; ?>" required>

            <label>Category</label>
            <input type="text" name="category" value="<?= $row['category']; ?>" required>

            <label>Current Image</label>
            <?php if (!empty($row['file_upload']) && file_exists('uploads/' . $row['file_upload'])): ?>
                <img src="uploads/<?= $row['file_upload']; ?>" width="200">
            <?php else: ?>
                <p>No image found</p>
            <?php endif; ?>

            <label>Upload New Image</label>
            <input type="file" name="file_upload">

            <button name="update">Update Item</button>

        </form>

    </div>
</div>

</body>
</html>
