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
            background-color: #6b4e2dff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            position:fixed;
            top:0px;
            width: 100%;
}



nav a {
    text-decoration: none;
    color: #914c25ff; /* Example link color */
}

nav a:hover{
color: blue;
}

.btn {
            padding: 15px 30px;
            background-color: transparent;
            border: 2px solid #bb7d36ff;
            color: #fff;
            font-weight: bold;
            text-decoration: none;
        }
        
        .btn:hover {
            background-color: #9b662bff;
            color: #914c25ff;
        }

.sidebar {
    box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.1);
    top: 95px;
    width: 180px;
    z-index: 1039;
    background-color: #683c23ff;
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
            background-color: #914c25ff;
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
    margin-top: 8%;
}


table{
                background-color:white;
                border:none;
                text-align:center;
            }
            
            .delete{
                align-items: center;
                background:transparent;
                color: #914c25ff;
                border:0;
                font-size:50px;
                outline:none;
                border-radius:5px;
                width:100px;
            height:100px;
            font-weight:bold;
            cursor: pointer;  
           
           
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
        <li  class="active">
            <a href="#"><i class="fa fa-calendar"></i><span>Contact Form</span></a>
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
<h2>Feedback List</h2> 
        <?php
        include("includes/db_new.php");
        error_reporting(0);
        $userprofile =$_SESSION['user_name'];
        if($userprofile == true){
        
        }
        else{
          
        }
        
        $query="SELECT * FROM feedback";
        
        $data=mysqli_query($conn,$query);
        $total=mysqli_num_rows($data);
        
        
        if($total !=0)
        {
            ?>
  
       
            
        <table border="1" cellspacing="3" width="80%">
            <tr>
            <th width="2%">#</th>
            <th width="15%" border-radius="5px">Name</th>
            <th width="10%">Email</th>
            <th width="15%">Rating</th>
            
            <th width="30%">Comments</th>
            <th width="8%">Operation</th>
        </tr>
        
        
           <?php 
          while($result = mysqli_fetch_assoc($data))
          {
            echo " <tr>
                           <td>".$result['id']."</td>
                           <td>".$result['name']."</td>
                              <td>".$result['email']."</td>
                                 <td>".$result['rating']."</td>
                           <td>".$result['comment']."</td>
                        
                         <td>
                       
        
                        <a href='feeddelete.php?id=$result[id]'><input type='submit' value='X' 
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

