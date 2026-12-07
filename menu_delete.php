<?php
include("includes/db_new.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $delete = mysqli_query($conn, "DELETE FROM menu1 WHERE item_id='$id'");

    if ($delete) {
        header("Location: menu_list.php");
        exit();
    } else {
        echo "Delete failed: " . mysqli_error($conn);
    }
} else {
    echo "Invalid request";
}
?>
