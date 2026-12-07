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
    margin-bottom:95px;
    /* Example navbar color */
    padding: 20px;
    display: flex;
    justify-content: space-between; /* Space items evenly */
    align-items: center; /* Vertically align items */
 
   width:98%;
}



nav a {
    text-decoration: none;
    color: #333; /* Example link color */
}

nav a:hover{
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
    top: 90px;
    width: 200px;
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
.sidebar span{
    transition: all 0.2s ease-in-out 0s;
    display: inline-block;
    margin-left: 10px;
    white-space: nowrap;
}
   

.sidebar li{
    padding: 10px;
    cursor: pointer;
    border-radius: 5px;
    transition: background-color 0.3s;
    list-style: none;
    padding-bottom: 30x;
    font-size:20px;
}

.sidebar li:hover, .sidebar li.active {
            background-color:#e63946;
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
    margin-top: 5%;
}



        </style>
</head>
<body>
 <header class="header">
    <nav>
    <a href="#home" class="logo">
                <img src="logo.png" width="100" height="40" alt=""></a>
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
        <li>
            <a href=""><i class="fa fa-user-md"></i><span>Menu Items</span></a>
        </li>
        <li>
            <a href="orderpl.php"><i class="fa fa-user-md"></i><span>Order </span></a>
        </li>
        <li>
            <a href=""><i class="fa fa-user-md"></i><span>Food Items</span></a>
        </li>
       
    </ul>
 </aside>
</div> 
    </header> 
<div class="content">
    <h1>List</h2>
<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Nesciunt 
    natus asperiores hic sint deserunt animi cum es
    t cumque aliquid tenetur quis rerum dignissimos, totam quos facilis ipsa harum corporis facere.

</p>
<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Nesciunt 
    natus asperiores hic sint deserunt animi cum es
    t cumque aliquid tenetur quis rerum dignissimos, totam quos facilis ipsa harum corporis facere.

</p>
 
</div>
</body>
</html>

