<?php
include("includes/db_new.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <link rel="stylesheet" href="css/style.css">

    <style>
        body {
            font-family: sans-serif;
            margin: 0;
            background-color: white;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 5px;
            background-color: #8a5524ff;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
        }

        .btn {
            padding: 15px 30px;
            border: 2px solid #b16b2bff;
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .btn:hover {
            background-color: #9b6029ff;
        }

        .sidebar {
            width: 250px;
            background-color: #684525ff;
            position: fixed;
            top: 95px;
            bottom: 0;
            padding: 20px;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
        }

        .sidebar li {
            padding: 15px;
            font-size: 18px;
        }

        .sidebar li:hover,
        .sidebar li.active {
            background-color: #9b6029ff;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .content {
            margin-left: 280px;
            margin-top: 130px;
            padding: 20px;
        }

        .form-container {
            background: #fff;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            width: 60%;
        }

        .form-container h2 {
            margin-bottom: 20px;
        }

        input[type="text"],
        input[type="file"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
        }

        .btn3 {
            background-color: #9b6029ff;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
        }

        .btn3:hover {
            background-color: #a55d33ff;
        }

        .btn2 {
            background-color: #912525ff;
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            text-decoration: none;
            margin-left: 20px;
            font-size: 14px;
        }

        .btn2:hover {
            background-color: #bd8a2aff;
        }
    </style>
</head>

<body>

<nav>
    <img src="logo2.png" width="300" height="70">
    <a href="task3.php" class="btn">Logout</a>
</nav>

<div class="sidebar">
    <ul>
        <li><a href="dashboard_new.php">Dashboard</a></li>
        <li class="active"><a href="cateadd.php">Category</a></li>
        <li><a href="gallerypic.php">Gallery</a></li>
    </ul>
</div>

<div class="content">
    <div class="form-container">
        <h2>Add New Category
            <a href="cateshow.php" class="btn2">Show</a>
        </h2>

        <form method="POST" enctype="multipart/form-data">
            <label>Category Name</label>
            <input type="text" name="cname" required>

            <label>Upload Image</label>
            <input type="file" name="uploadfile" required>

            <input type="submit" name="submit" value="Submit" class="btn3">
        </form>
    </div>
</div>

<script>
    function checkdelete() {
        return confirm('Want to logout?');
    }
</script>

</body>
</html>

<?php
if (isset($_POST['submit'])) {

    $cname = $_POST['cname'];
    $filename = $_FILES['uploadfile']['name'];
    $tempname = $_FILES['uploadfile']['tmp_name'];

    $folder = "image/" . $filename;

    if (move_uploaded_file($tempname, $folder)) {

        // Store ONLY filename in DB
        $query = "INSERT INTO categories (cname, file_upload)
                  VALUES ('$cname', '$filename')";

        if (mysqli_query($conn, $query)) {
            header("Location: cateshow.php");
            exit();
        } else {
            echo "Database error!";
        }

    } else {
        echo "Image upload failed!";
    }
}
?>
