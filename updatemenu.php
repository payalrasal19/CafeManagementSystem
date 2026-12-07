<?php
include("includes/db_new.php");

// Fetch existing data if ID is provided
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $id = mysqli_real_escape_string($conn, $id);

    $query = "SELECT * FROM menu_items WHERE item_id = '$id'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
    } else {
        echo "Record not found.";
        exit();
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['item_id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];

    // Sanitize inputs (important for security)
    $id = mysqli_real_escape_string($conn, $id);
    $name = mysqli_real_escape_string($conn, $name);
    $description = mysqli_real_escape_string($conn, $description);
    $price = mysqli_real_escape_string($conn, $price);
    $category = mysqli_real_escape_string($conn, $category);

    $query = "UPDATE menu_items SET name = '$name', description = '$description', price = '$price', category = '$category' WHERE item_id = '$id'";

    if (mysqli_query($conn, $query)) {
        // Update successful
        header("Location: menulistshow.php"); // Redirect back to the menu list
        exit();
    } else {
        // Update failed
        echo "Error updating record: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Menu Item</title>
    <style>
        body {
            font-family: sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        form {
            width: 50%;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input[type="text"],
        textarea {
            width: calc(100% - 12px);
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }

        textarea {
            height: 100px;
        }

        input[type="submit"] {
            background-color: red;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100px;
            display: block;
            margin: 20px auto 0;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <h2>Update Menu Item</h2>
    <form method="POST">
        <input type="hidden" name="item_id" value="<?php echo $row['item_id']; ?>">
        <label for="name">Name:</label>
        <input type="text" name="name" value="<?php echo $row['name']; ?>" id="name" required><br>
        <label for="description">Description:</label>
        <textarea name="description" id="description"><?php echo $row['description']; ?></textarea><br>
        <label for="price">Price:</label>
        <input type="text" name="price" value="<?php echo $row['price']; ?>" id="price" required><br>
        <label for="category">Category:</label>
        <input type="text" name="category" value="<?php echo $row['category']; ?>" id="category" required><br>
        <input type="submit" value="Update">
    </form>
</body>
</html>

<?php
mysqli_close($conn);
?>
