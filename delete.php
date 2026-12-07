<?php
include("includes/database.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Sanitize the input (important for security)
    $id = mysqli_real_escape_string($conn, $id);

    $query = "DELETE FROM menu_items WHERE item_id = '$id'";

    if (mysqli_query($conn, $query)) {
        // Deletion successful
        header("Location: menulistshow.php"); // Redirect back to the menu list
        exit();
    } else {
        // Deletion failed
        echo "Error deleting record: " . mysqli_error($conn);
    }
} else {
    echo "Invalid request.";
}

mysqli_close($conn);
?>
