<?php
include("includes/db_new.php");

// --------------------------------------------------
// 1. CHECK IF item_id IS PASSED IN URL
// --------------------------------------------------
if (!isset($_GET['item_id']) || empty($_GET['item_id'])) {
    die("Error: item_id missing in URL");
}

$item_id = intval($_GET['item_id']);

// --------------------------------------------------
// 2. FETCH ITEM DATA
// --------------------------------------------------
$query = mysqli_query($conn, "SELECT * FROM menu1 WHERE item_id = $item_id");

if (!$query || mysqli_num_rows($query) == 0) {
    die("Error: Item not found in menu1 table");
}

$item = mysqli_fetch_assoc($query);

// --------------------------------------------------
// 3. UPDATE ITEM IF FORM SUBMITTED
// --------------------------------------------------
if (isset($_POST['update'])) {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $desc = mysqli_real_escape_string($conn, $_POST['desc']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $cat = mysqli_real_escape_string($conn, $_POST['cat']);

    $update = mysqli_query($conn,
        "UPDATE menu1 SET 
            item_name='$name',
            item_desc='$desc',
            item_price='$price',
            item_category='$cat'
        WHERE item_id=$item_id"
    );

    if ($update) {
        echo "<script>alert('Item updated successfully!'); window.location='update.php';</script>";
    } else {
        echo "Update failed: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Item</title>
</head>
<body>

<h2>Edit Menu Item</h2>

<form method="POST">
    <label>Item Name</label>
    <input type="text" name="name" value="<?= $item['item_name'] ?>" required><br><br>

    <label>Description</label>
    <textarea name="desc" required><?= $item['item_desc'] ?></textarea><br><br>

    <label>Price</label>
    <input type="number" name="price" value="<?= $item['item_price'] ?>" required><br><br>

    <label>Category</label>
    <input type="text" name="cat" value="<?= $item['item_category'] ?>" required><br><br>

    <button type="submit" name="update">Update</button>
</form>

</body>
</html>
