<?php
include("includes/db_new.php");

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    $query = "DELETE FROM categories WHERE category_id = '$id'";

    if (mysqli_query($conn, $query)) {
        header("Location: cateshow.php"); // Redirect back to the category list
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
} else {
    echo "Invalid request.";
}

mysqli_close($conn);
?>
