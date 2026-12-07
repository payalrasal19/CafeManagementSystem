<?php
include("includes/db_new.php");

// ---------- FETCH ITEM ----------
if (!isset($_GET['id'])) {
    die("ID not provided");
}

$id = intval($_GET['id']);
$fetch = mysqli_query($conn, "SELECT * FROM menu1 WHERE item_id=$id");

if (!$fetch || mysqli_num_rows($fetch) == 0) {
    die("Item not found");
}

$row = mysqli_fetch_assoc($fetch);

// ---------- UPDATE ----------
if (isset($_POST['update'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);

    $newImage = $row['file_upload'];

    if (!empty($_FILES['image']['name'])) {
        $imgName = time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $imgName);
        $newImage = $imgName;
    }

    $update = mysqli_query(
        $conn,
        "UPDATE menu1 
         SET name='$name', price='$price', category='$category', file_upload='$newImage'
         WHERE item_id=$id"
    );

    if ($update) {
        echo "<script>alert('Item Updated Successfully'); window.location='menu_list.php';</script>";
    } else {
        echo "<script>alert('Update Failed');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Update Menu Item</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: #f5efe6;
}

/* ---------- NAVBAR ---------- */
.navbar {
    margin-bottom: 0%;
    display:flex;
    background: #6f4e37;
    color: #fff;
    padding: 15px 25px;
    font-size: 20px;
    font-weight: bold;
    position: sticky;
    top: 0;
}

/* ---------- SIDEBAR ---------- */
.sidebar {
    position: fixed;
    top: 60px;
    left: 0;
    width: 220px;
    height: 100%;
    background: #4e342e;
    padding-top: 20px;
}

.sidebar a {
    display: block;
    color: #f5efe6;
    padding: 14px 20px;
    text-decoration: none;
    font-size: 15px;
}

.sidebar a:hover {
    background: #6d4c41;
}

/* ---------- MAIN CONTENT ---------- */
.main {
    margin-left: 240px;
    padding: 30px;
}

.container {
    background: #fff;
    max-width: 450px;
    margin: auto;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 8px 20px rgba(92,58,30,0.3);
}

h2 {
    text-align: center;
    color: #5c3a1e;
}

label {
    font-weight: 600;
    color: #3e2723;
}

input, select {
    width: 100%;
    padding: 10px;
    margin: 8px 0 15px;
    border: 1px solid #c7a17a;
    border-radius: 5px;
}

img {
    border-radius: 6px;
    border: 2px solid #d7b899;
}

/* ---------- BUTTONS ---------- */
button {
    width: 100%;
    background: #8d6e63;
    color: #fff;
    padding: 12px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 15px;
}

button:hover {
    background: #6d4c41;
}

.view-btn {
    margin-top: 12px;
    background: #a0522d;
}

.view-btn:hover {
    background: #7b3f00;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
     Café Management System
</div>

<!-- SIDEBAR -->
<div class="sidebar">
    <a href="dashboard_new.php">Dashboard</a>
    <a href="view_bookings.php">Events</a>
    <a href="addxmenu.php">Add Menu</a>
    <a href="view_feedback.php">Feedback</a>
    <a href="order_list1.php">Orders</a>
    <a href="sales_reports.php">Sales</a>
</div>

<!-- MAIN CONTENT -->
<div class="main">
    <div class="container">
        <h2>Update Menu Item</h2>

        <form method="POST" enctype="multipart/form-data">
            <label>Item Name</label>
            <input type="text" name="name" value="<?php echo $row['name']; ?>" required>

            <label>Price (₹)</label>
            <input type="number" name="price" value="<?php echo $row['price']; ?>" required>

            <label>Category</label>
            <select name="category" required>
                <option value="Coffee" <?php if($row['category']=='Coffee') echo 'selected'; ?>>Coffee</option>
                <option value="Snacks" <?php if($row['category']=='Snacks') echo 'selected'; ?>>Snacks</option>
                <option value="Drinks" <?php if($row['category']=='Drinks') echo 'selected'; ?>>Drinks</option>
            </select>

            <label>Current Image</label>
            <img src="uploads/<?php echo $row['file_upload']; ?>" width="120">

            <label>Upload New Image</label>
            <input type="file" name="image" accept="image/*">

            <button type="submit" name="update">Update Item</button>

            <!-- Redirect Button -->
            <button type="button" class="view-btn"
                onclick="window.location.href='menu_list.php'">
                View Menu List
            </button>
        </form>
    </div>
</div>

</body>
</html>
