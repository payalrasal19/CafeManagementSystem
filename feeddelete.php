<?php
include("includes/database.php");
$id = $_GET['id'];

$query="DELETE FROM feedback where id='$id'";
$data= mysqli_query($conn,$query);


if($data)
{
    echo "<script>alert('Deleted Successfully!');</script>";
    header("Location: feedbackshow.php");
exit;
    ?>
  
    <?php
}
else{
    echo "<script>alert('Failed to delete');</script>";
}
?>
