<?php
$servername ="localhost";
$username = "root";
$password = "";
$db ="manasvi";

$conn = mysqli_connect($servername,$username,$password,$db);

if($conn){
    //echo"connection ok";
}
    else{
        echo"  connection failed";
    }


?>
