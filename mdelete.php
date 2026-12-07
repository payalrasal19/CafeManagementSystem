<?php
include("includes/database.php");
$id = $_GET['item_id'];

$query="DELETE FROM menu_items where item_id='$id'";
$data= mysqli_query($conn,$query);


if($data)
{
    echo "<script>alert('Menu Deleted');</script>";
    header("Location: menulistshow.php");
exit;
    ?>
  
    <?php
}
else{
    echo "<script>alert('Failed to delete');</script>";
}
?>
