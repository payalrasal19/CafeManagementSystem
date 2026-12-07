<?php
include("includes/database.php");
$id = $_GET['id'];

$query="DELETE FROM newsletter where id='$id'";
$data= mysqli_query($conn,$query);


if($data)
{
    echo "<script>alert('Record Deleted');</script>";
    header("Location: newslettershow.php");
exit;
    ?>
  
    <?php
}
else{
    echo "<script>alert('Failed to delete');</script>";
}
?>
