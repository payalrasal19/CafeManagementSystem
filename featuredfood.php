<?php
include("includes/database.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" >
    <link href="https://unpkg.com/sweetalert/dist/sweetalert.min.js">
    <link rel="stylesheet" href="css/style.css">
    <title>Admin Dashboard</title>
    <style>
        body {
    font-family: sans-serif; /* Choose a suitable font */
    margin: 0;
    padding: 0;
    background-color:white; /* Example background color */
   
}
nav {
    display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 5px;
            background-color: #6e452dff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            position:fixed;
            top:0px;
            width: 100%;
        }




nav a {
    text-decoration: none;
    color: #704329ff; /* Example link color */
}

nav a:hover{
color: blue;
}

.btn {
            padding: 15px 30px;
            background-color: transparent;
            border: 2px solid #9b6f36ff;
            color: #fff;
            font-weight: bold;
            text-decoration: none;
        }
        
        .btn:hover {
            background-color: #ce8a30ff;
            color: #333;
        }

.sidebar {
    box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.1);
    top: 95px;
    width: 250px;
    z-index: 1039;
    background-color: #6e432aff;
    bottom: 0;
    margin-top: 0px;
    position: fixed;
    left: 0;
    transition: all 0.2;
    padding: 20px;
}

.sidebar ul {
    list-style: none;
    padding: 0;
}
.sidebar span{
    transition: all 0.2s ease-in-out 0s;
    display: inline-block;
    margin-left: 10px;
    white-space: nowrap;
}
   

.sidebar li{
    padding: 15px;
    cursor: pointer;
    border-radius: 5px;
    transition: background-color 0.3s;
    list-style: none;
    padding-bottom: 30x;
    font-size:20px;
}

.sidebar li:hover, .sidebar li.active {
            background-color: #a3712eff;
        }

ul li a{
    color: white;
    font-weight: bold;
    font-size:18px;
}

ul li a:hover{
    color:black;
    text-decoration: none;
}


.content{
    margin-left: 20%;
    margin-top: 10%;
}


        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        

        .form-container {
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
        
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .form-container h2 {
            margin-bottom: 20px;
        }

        .form-container label {
            display: block;
            margin-bottom: 5px;
        }

        .form-container input,
        .form-container select,
        .form-container textarea {
            width: calc(100% - 22px);
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        .form-container .form-row {
            display: flex;
            justify-content: space-between;
        }

        .form-container .form-row > div {
            width: 48%; /* Adjust as needed */
        }


        .form-container .form-button {
        width:12%;
        }
        .form-container h2 {
            margin-top: 120px;
        }
                

    
.btn3 {
    background-color: #914c25ff ; /* Green */
    color: white;
    padding: 10px 15px;
    border: none;
    border-radius: 4px;
    cursor: pointer;

}

.btn3:hover{
            background: #b46030ff;
        }
   
        .btn2 {
            padding: 5px 10px;
            background-color:  #914c25ff;
            border: 2px solid #c08538ff;
            color: #fff;
            font-weight: bold;
            margin-left:90%;
            text-decoration: none;
            border-radius:20px;
        }
        
        .btn2:hover {
            background-color: #d17e31ff;
            color: #333;
        }
       

        </style>
</head>
<body>
 <header class="header">
    <nav>
    <a href="#home" class="logo">
                <img src="logo2.png" width="350" height="80"  margin-bottom="90%" alt="">
            </a>
            <a href="task3.php" class="btn">Logout</a>
    </nav>
 </header> 
<div class="sidebar">
  <aside>
    <ul>
        <li>
            <a href="dashboard.php"><i class="fa fa-dashboard"></i><span>Dashboard</span></a>
        </li>
        <li>
            <a href="feedbackshow.php"><i class="fa fa-calendar"></i><span>Contact Form</span></a>
        </li>
        <li class="active">
            <a href="featuredfood.php"><i class="fa fa-user-md"></i><span>Featured</span></a>
        </li>
        <li >
                    <a href="cateadd.php"><i class="fa fa-calendar-check-o"></i><span>Category</span></a>
                </li>
        <li>
            <a href="newslettershow.php"><i class="fa fa-user-md"></i><span>Newsletters </span></a>
        </li>
        <li>
            <a href="addxmenu.php"><i class="fa fa-user-md"></i><span>Menu Items</span></a>
        </li>
        <li>
            <a href="orderpl.php"><i class="fa fa-user-md"></i><span>Order </span></a>
        </li>
        <li>
            <a href="gallerypic.php"><i class="fa fa-user-md"></i><span>Gallery</span></a>
        </li>
      
    </ul>
 </aside>
</div> 
    </header> 
<div class="content">

<div class="contain">
<a href="featuredshow.php" class="btn2">Show</a>
<h2>Add Food</h2>

 <div class="form-container">
     
        <form action="" method="POST" enctype="multipart/form-data"> 
            <div class="form-group">
                <label for="food_image">Upload picture</label>
                <input type="file" name="uploadfile" id="food_image">
            </div>
  
            <div class="form-button">
            <div class="form_group">
            <input type="submit" value="submit" name="submit" class="btn3">
            </div>
            </div>
        </form>
    </div>
    </div>
</div>
</body>
</html>

<script>
        
            function checkdelete()
            {
                return confirm('Want to logout?');
            }
        </script>

<?php

if (isset($_POST['submit']))
{

$filename = $_FILES["uploadfile"]["name"];
$tempname = $_FILES["uploadfile"]["tmp_name"];
$folder ="image/".$filename;

move_uploaded_file($tempname,$folder);
{



   $query= "INSERT INTO feature(file_upload) VALUES('$folder')";
   $data = mysqli_query($conn,$query);
   if($data)
   {
    echo "<script>alert('Data is Inserted');</script>";
   }
   else{
    echo "Failed" .mysqli_connect_error();
   }
}

}
?>
