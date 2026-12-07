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
            background-color: #8d3f27ff;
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
            color: #333;
            font-weight: bold;
            text-decoration: none;
        }

        .btn:hover {
            background-color: #ffca3a;
            color: #6b4d2cff;
        }

        .sidebar {
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.1);
            top: 95px;
            width: 250px;
            z-index: 1039;
            background-color: #805e3aff;
            bottom: 0;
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
            padding: 15px;
            cursor: pointer;
            border-radius: 5px;
            transition: background-color 0.3s;
            list-style: none;
            padding-bottom: 30x;
            font-size: 20px;
        }

        .sidebar li:hover, .sidebar li.active {
            background-color: #a1572cff;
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

        .content {
            margin-left: 15%;
            margin-top: 100px;
            padding: 20px;
        }

        table {
            background-color: white;
            border: none;
            width: 60%;
            margin: 20px auto;
            margin-left: 1%;
        }

        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #f2f2f2;
        }

        .delete {
            align-items: center;
            background: transparent;
            color: red;
            border: 0;
            font-size: 50px;
            outline: none;
            border-radius: 5px;
            width: 100px;
            height: 100px;
            font-weight: bold;
            cursor: pointer;
        }

        .back-button {
            display: inline-block;
            padding: 5px 5px;
            background-color: #f0f0f0;
            color: #333;
            text-decoration: none;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .heading-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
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
                    <a href="menu_neww.php"><i class="fa fa-user-md"></i><span>Menu Items</span></a>
                </li>
                <li>
                    <a href="oder_confirmation.php"><i class="fa fa-user-md"></i><span>Order </span></a>
                </li>
                <li>
            <a href="gallerypic.php"><i class="fa fa-user-md"></i><span>Gallery</span></a>
        </li>
               
            </ul>
        </aside>
    </div> 
    <div class="content">
        <div class="contain">
            <div class="heading-container">
                <h2>Featured Food List</h2>
                <a href="featuredfood.php" class="back-button">←</a>
            </div>
            <?php
            include("includes/db_new.php");
            error_reporting(0);
            $userprofile =$_SESSION['user_name'];
            if($userprofile == true){
            
            }
            else{
                
            }
            
            $query="SELECT * FROM feature";
            
            $data=mysqli_query($conn,$query);
            $total=mysqli_num_rows($data);
            
            
            if($total !=0)
            {
                ?>
                <table>
                    <tr>
                        <th width="2%">#</th>
                        <th width="10%">Image</th>
                        <th width="8%">Remove</th>
                    </tr>
                    <?php 
                    while($result = mysqli_fetch_assoc($data))
                    {
                        echo " <tr>
                                    <td>".$result['id']."</td>
                                    <td><img src='".$result['file_upload']."' height='100px' width='100px' style='border-radius:20px;'></td>
                                    <td>
                                        <a href='fdelete.php?id=$result[id]'><input type='submit' value='X' class='delete' onclick='return checkdelete()'></a>
                                    </td>
                                </tr>";
                    }
                    ?>
                </table>
                <?php
            }
            else{
                echo"No record";
            }
            ?>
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
