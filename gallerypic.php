<?php
include("includes/db_new.php");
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
            background-color: #694625ff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            position:fixed;
            top:0px;
            width: 100%;
        }




nav a {
    text-decoration: none;
    color: #333; /* Example link color */
}

nav a:hover{
color: #99542bff;
}

.btn {
            padding: 15px 30px;
            background-color: transparent;
            border: 2px solid #5e4725ff;
            color: #fff;
            font-weight: bold;
            margin-right:20px;
            text-decoration: none;
        }
        
        .btn:hover {
            background-color: #7c662aff;
            color: #333;
        }

.sidebar {
    box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.1);
    top: 95px;
    width: 180px;
    z-index: 1039;
    background-color: #613c19ff ;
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
            background-color: #ac552dff;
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
    background-color: brown ; /* Green */
    color: white;
    padding: 10px 15px;
    border: none;
    border-radius: 4px;
    cursor: pointer;

}

.btn3:hover{
            background: #925125ff;
        }
   
        .btn2 {
            padding: 5px 10px;
            background-color: #613c19ff;
            border: 2px solid #d69635ff;
            color: #fff;
            font-weight: bold;
            margin-left:90%;
            text-decoration: none;
            border-radius:20px;
        }
        
        .btn2:hover {
            background-color: #d18e29ff;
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
            <a href="dashboard_new.php"><i class="fa fa-dashboard"></i><span>Dashboard</span></a>
        </li>
        <li>
            <a href="view_feedback.php"><i class="fa fa-calendar"></i><span>Customer Feddback</span></a>
        </li>
        <li>
            <a href="order_list1.php"><i class="fa fa-dashboard"></i><span>orders</span></a>
        </li>
        <li>
                    <a href="cateadd.php"><i class="fa fa-calendar-check-o"></i><span>Category</span></a>
                </li>
        <li>
            <a href="newslettershow.php"><i class="fa fa-user-md"></i><span>Newsletters </span></a>
        </li>
        <li>
            <a href="addxmenu.php"><i class="fa fa-user-md"></i><span>Menu Items</span></a>
        </li>
        <li>
            <a href="sales_reports.php"><i class="fa fa-user-md"></i><span>Sales </span></a>
        </li>
        <li class="active">
            <a href="#"><i class="fa fa-user-md"></i><span>Gallery</span></a>
        </li>
      
    </ul>
 </aside>
</div> 
    </header> 
<div class="content">

<div class="contain">
<a href="galleryshow.php" class="btn2">Show</a>
<h2>Gallery Images</h2>

 <div class="form-container">
     
        <form action="" method="POST" enctype="multipart/form-data"> 
            <div class="form-group">
                <label for="food_image">Upload picture</label>
               <input type="file" name="uploadfile" id="food_image" accept="image/*" required>
               <img id="selectedPreview" src="" style="display:none; max-width:300px; border-radius:10px; margin-top:10px; box-shadow:0 2px 6px rgba(0,0,0,0.2);" alt="Selected preview">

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
            const fileInput = document.getElementById('food_image');
            const previewImg = document.getElementById('selectedPreview');
            if (fileInput) {
                fileInput.addEventListener('change', function () {
                    const file = this.files && this.files[0];
                    if (!file) {
                        previewImg.style.display = 'none';
                        previewImg.src = '';
                        return;
                    }
                    const url = URL.createObjectURL(file);
                    previewImg.src = url;
                    previewImg.style.display = 'block';
                });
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



   $query= "INSERT INTO gallery(file_upload) VALUES('$folder')";
   $data = mysqli_query($conn,$query);
   if($data)
   {
    echo "<script>alert('Data is Inserted');</script>";
    echo "<div style='margin:20px 0 40px 20%;'><h3>Uploaded Image Preview</h3><img src='".$folder."' style='max-width:300px; border-radius:10px; box-shadow:0 2px 6px rgba(0,0,0,0.2);' alt='Uploaded image'></div>";
   }
   else{
    echo "Failed" .mysqli_connect_error();
   }
}

}
?>
