<?php
include("includes/database.php");
session_start();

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
            font-family: sans-serif;
            margin: 0;
            padding: 0;
            background-color: white;
        }
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 5px;
            background-color: #a16d29ff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            position:fixed;
            top:0px;
            width: 100%;
        }
        nav a {
            text-decoration: none;
            color: #333;
        }
        nav a:hover {
            color: blue;
        }
        .btn {
            padding: 15px 30px;
            background-color: transparent;
            border: 2px solid #ffca3a;
            color: #fff;
            font-weight: bold;
            text-decoration: none;
        }
        
        .btn:hover {
            background-color: #ffca3a;
            color: #333;
        }

        .sidebar {
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.1);
    top: 95px;
    width: 250px;
    z-index: 1039;
    background-color: grey;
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
        .sidebar span {
            transition: all 0.2s ease-in-out 0s;
            display: inline-block;
            margin-left: 10px;
            white-space: nowrap;
        }
        .sidebar li {
            padding: 5px;
            cursor: pointer;
            border-radius: 5px;
            transition: background-color 0.3s;
            list-style: none;
            padding-bottom: 30px;
            font-size: 20px;
        }
        .sidebar li:hover, .sidebar li.active {
            background-color: #885526ff;
        }
        ul li a {
            color: white;
            font-weight: bold;
            font-size: 18px;
        }
        ul li a:hover {
            color: black;
            text-decoration: none;
        }


.content{
    margin-left: 15%;
    margin-top: 8%;
   
}
h2 {
            margin-top: 0;
        }
.contain{
        flex-grow: 1;
    padding: 20px;
}
/*list*/

            table{
                background-color:white;
                border:none;
                text-align:center;
            }
            .update{
                background:green;
                color:white;
                border:0;
                outline:none;
                border-radius:5px;
                width:80px;
            height:25px;
            font-weight:bold;
            cursor: pointer;   
            }

            .delete{
                background:red;
                color:white;
                border:0;
                outline:none;
                border-radius:5px;
                width:80px;
            height:25px;
            font-weight:bold;
            cursor: pointer;   
            }
          
            .back-button {
    display: inline-block;
    padding: 8px 15px;
    background-color: #f0f0f0;
    color: #333;
    float: right;
    text-decoration: none;
    border: 1px solid #ccc;
    border-radius: 4px;
    margin-top: 10px;
    margin-right:20%;
}


        </style>
</head>
<body>
 <header class="header">
 <nav>
 <a href="#home" class="logo">
                <img src="logo2.png" width="350" height="80"  margin-bottom="90%" alt="">
            </a>
            <a href="index.php" class="btn">Logout</a>
        </nav>
 </header> 
 <div class="sidebar">
        <aside>
            <ul>
                <li>
                    <a href=""><i class="fa fa-dashboard"></i><span>Dashboard</span></a>
                </li>
                <li>
                    <a href="feedbackshow.php"><i class="fa fa-calendar"></i><span>Contact Form</span></a>
                </li>
                <li>
                    <a href="featuredfood.php"><i class="fa fa-user-md"></i><span>Featured</span></a>
                </li>
                <li >
                    <a href="cateadd.php"><i class="fa fa-calendar-check-o"></i><span>Category</span></a>
                </li>
                <li>
                    <a href="newslettershow.php"><i class="fa fa-user-md"></i><span>Newsletters </span></a>
                </li>
                <li class="active">
                    <a href="addxmenu.php"><i class="fa fa-user-md"></i><span>Menu Items</span></a>
                </li>
                <li>
                    <a href="orderpl.php"><i class="fa fa-user-md"></i><span>Order </span></a>
                </li>
                <li>
                    <a href=""><i class="fa fa-user-md"></i><span>Food Items</span></a>
                </li>
                <li >
                    <a href=""><i class="fa fa-calendar-check-o"></i><span>Profile</span></a>
                </li>
            </ul>
        </aside>
    </div>
   
   
<div class="content">
    <div class="contain">
    <a href="addxmenu.php" class="back-button">←</a>
<h2>Menu's List</h2> 
        <?php
        include("includes/database.php");
        error_reporting(0);
        $userprofile =$_SESSION['user_name'];
        if($userprofile == true){
        
        }
        else{
          
        }
        
        $query="SELECT * FROM menu_items";
        
        $data=mysqli_query($conn,$query);
        $total=mysqli_num_rows($data);
        
        
        if($total !=0)
        {
            ?>
  
       
            
         <table border="1" cellspacing="7" width="70%">
            <tr>
            <th width="5%">ID</th>
            <th width="5%">Image</th>
            <th width="20%">Name</th>
            <th width="28%">Description</th>
            <th width="8%">Price</th>
            <th width="10%">Category</th>
            
            
            <th width="30%">Operations</th>
        </tr>
        
        
        
           <?php 
          while($result = mysqli_fetch_assoc($data))
          {
            echo " <tr>
                           <td>".$result['item_id']."</td>
                            <td><img src='".$result['file_upload']."' height='50px' width='50px' border-radius='20px'></td>
                         <td>".$result['name']."</td>
                            <td>".$result['description']."</td>
                         <td>".$result['price']."</td>
                         <td>".$result['category']."</td>
                      
                        
                          <td><a href='updatemenu.php?id=$result[item_id]'><input type='submit' value='Update' 
                         class='update'></a>
        
                        <a href='delete.php?id=$result[item_id]'><input type='submit' value='Delete' 
                         class='delete' onclick='return checkdelete()'></a></td>
                    </tr>";
          }
        }
        else{
           echo"No record";
        }
        ?>
        </table>
      
        
       
        <script>
        
            function checkdelete()
            {
                return confirm('Are you sure?');
            }
        </script>
        
        </div>
</div>
</body>
</html>

