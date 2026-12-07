<?php
include("includes/db_new.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

   
    $id = mysqli_real_escape_string($conn, $id);

    $query = "DELETE FROM gallery WHERE id = '$id'";

    if (mysqli_query($conn, $query)) {
  
        header("Location: galleryshow.php"); 
    } else {
      
        echo "Error deleting record: " . mysqli_error($conn);
    }
} else {
    echo "Invalid request.";
}

mysqli_close($conn);
?>
