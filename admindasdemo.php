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

.logo {
font-weight: bold;
font-size: 1.5rem;
color: #333;
text-decoration: underline;
text-shadow: 0px 2px 4px #007bff;
align-items: center;
display: flex;
height: 50px;
justify-content: center;
}
.logo span {
color: #0059ff;

}

nav a {
    text-decoration: none;
    color: #333; /* Example link color */
}

nav a:hover{
color: blue;
}

.btn {
    display: inline-block;
    padding: 10px 20px;
    background-color: #007bff;
    color: #fff;
    text-decoration: none;
    border-radius: 5px;
    transition: background-color 0.3s ease;
}

.btn:hover {
    background-color: #0056b3; /* Darker color on hover */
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
    padding: 20px;
    cursor: pointer;
    border-radius: 5px;
    transition: background-color 0.3s;
    list-style: none;
    padding-bottom: 30x;
    font-size:20px;
}

.sidebar li:hover, .sidebar li.active {
            background-color: #f0f0f0;
        }

ul li a{
    color: white;
    font-weight: bold;
}

ul li a:hover{
    color: skyblue;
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
        <a href="web.php" class="btn">Logout</a>
    </nav>
 </header> 
<div class="sidebar">
  <aside>
    <ul>
        <li>
            <a href=""><i class="fa fa-dashboard"></i><span>Dashboard</span></a>
        </li><br>
        <li>
            <a href=""><i class="fa fa-calendar"></i><span>Appointments</span></a>
        </li><br>
        <li>
            <a href=""><i class="fa fa-user-md"></i><span>Doctors List</span></a>
        </li><br>
        <li class="active">
            <a href=""><i class="fa fa-calendar-check-o"></i><span>Add Doctor</span></a>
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

