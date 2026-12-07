<?php
// Assuming you have a database connection established in 'database.php'
include("includes/db_new.php");

// Fetch categories from the database
$query = "SELECT * FROM categories"; // Replace 'categories' with your table name
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Database query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories</title>
    <style>
        body {
            font-family: sans-serif;
            margin: 0;
            padding: 0;
   
        }

        .container {
            width: 80%;
            margin: 20px auto;
            background: linear-gradient(135deg, #e63946, #f1faee);
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
        }

        .category-list {
            list-style: none;
            padding: 0;
            display: flex; /* Use flexbox to arrange items horizontally */
            flex-wrap: wrap; /* Allow items to wrap onto multiple lines */
            justify-content: space-around; /* Distribute space evenly around items */
        }

        .category-item {
            text-align: center;
            margin: 10px;
            padding: 10px;
            width: 200px; /* Adjust as needed */
            box-sizing: border-box; /* Include padding and border in the element's total width and height */
        }

        .category-image {
            width: 250px; /* Constant width */
            height: 250px; /* Constant height */
            object-fit: cover; /* Maintain aspect ratio and cover the container */
            border-radius: 4px;
            margin-bottom: 10px;
        }

        .category-item a {
            text-decoration: none;
            color: #333;
            font-size:30px;
            font-style:bold;
            text-align:center;
        }

        .category-item a:hover {
            color: #007bff;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Categories</h1>
        <ul class="category-list">
            <?php
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<li class='category-item'>";
                echo "<img src='" . htmlspecialchars($row['file_upload']) . "' alt='" . htmlspecialchars($row['cname']) . "' class='category-image'>";
                echo "<a href='category_products.php?category_id=" . $row['category_id'] . "'>" . htmlspecialchars($row['cname']) . "</a>";
                echo "</li>";
            }
            ?>
        </ul>
    </div>
</body>
</html>

<?php
mysqli_close($conn);
?>
