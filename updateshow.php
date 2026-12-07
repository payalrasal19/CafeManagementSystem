<?php

$servername = "localhost";
$username = "root";
$password = "Manasvi";
$dbname = "manasvi";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch menu items from menu1 table
$result = $conn->query("SELECT * FROM menu1 ORDER BY item_id DESC");

// Check for query success to prevent errors if the table/query fails
if ($result === FALSE) {
    echo "<p style='color: red;'>Error fetching data: " . $conn->error . "</p>";
    // Create an empty result set to avoid the while loop error
    $result = new stdClass(); 
    $result->num_rows = 0; 
}
// Note: We don't close the connection yet, as we need $result for the while loop below
?>

<!DOCTYPE html>
<html>
<head>
    <title>Show Menu Items</title>
    <style>
        /* --- Base Styles --- */
        body { font-family: sans-serif; margin: 0; background: #f4f4f4; }
        
        /* --- Theme Colors --- */
        :root {
            --nav-bg: #755836ff;
            --sidebar-bg: #794e35ff;
            --sidebar-hover: #9e7b5e; /* Lighter shade for hover */
            --accent-gold: #FFC107;
            --text-light: white;
            --table-header: #8b4513; /* Saddle Brown */
        }

        /* --- Layout: Navbar (Fixed Header) --- */
        nav {
            display: flex; justify-content: space-between; align-items: center;
            padding: 5px 20px; background-color: var(--nav-bg); 
            position: fixed; top: 0; width: 100%; z-index: 1000;
        }
        
        /* --- Layout: Sidebar (Fixed Menu) --- */
        .sidebar {
            background-color: var(--sidebar-bg); width: 250px; 
            position: fixed; top: 95px; /* Adjust based on your logo height */
            bottom: 0; padding: 20px 0; /* Padding adjustments */
            z-index: 900;
        }
        
        /* --- Sidebar Menu Styling --- */
        .sidebar-menu a {
            padding: 12px 20px;
            color: var(--text-light);
            text-decoration: none;
            display: block;
            border-left: 3px solid transparent;
            transition: background-color 0.3s, border-left-color 0.3s;
        }

        .sidebar-menu a:hover {
            background-color: var(--sidebar-hover);
            border-left-color: var(--accent-gold);
        }
        
        /* Highlight the active link (Menu Items page) */
        .sidebar-menu a.active {
            background-color: var(--sidebar-hover);
            border-left-color: var(--accent-gold);
            font-weight: bold;
        }
        
        /* --- Content Area --- */
        .content {
            margin-left: 270px; /* Offset for the sidebar */
            margin-top: 110px; /* Offset for the fixed nav bar */
            padding: 20px;
        }

        /* --- Table Styling --- (Already well-defined in your original code) */
        table {
            width: 100%; border-collapse: collapse;
            background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        th {
            background: var(--table-header); color: white; padding: 10px; font-size: 18px;
        }

        td {
            padding: 10px; border-bottom: 1px solid #ddd;
            text-align: center;
        }

        img {
            width: 90px; height: 90px; object-fit: cover; border-radius: 5px;
        }

        .btn { padding: 6px 12px; border-radius: 5px; color: white; text-decoration: none; }

        .edit-btn { background: #ffca3a; color: black; }
        .delete-btn { background: #b22222; }
    </style>
</head>

<body>

<nav>
    <img src="logo2.png" width="270" alt="Cafe Logo">
    <a href="logout.php" class="btn edit-btn" style="color: black;">Logout</a>
</nav>

<div class="sidebar">
    <div class="sidebar-menu">
        <a href="dashboard_new.php">Dashboard</a>
        <a href="contact.php">Contact Form</a>
        <a href="featured.php">Featured</a>
        <a href="newsletters.php">Newsletters</a>
        <a href="category.php">Category</a>
        <a href="addxmenu.php" class="active">Menu Items</a> 
        <a href="orderpl.php">Order</a>
        <a href="gallerypic.php">Gallery</a>
    </div>
</div>

<div class="content">
    <h2>Menu Items</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Name</th>
            <th>Description</th>
            <th>Price</th>
            <th>Category</th>
            <th>Actions</th>
        </tr>

        <?php 
        // Use a counter or check if $result is valid before the loop
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) { 
        ?>
        <tr>
            <td><?php echo htmlspecialchars($row['item_id']); ?></td>

            <td>
                <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
            </td>

            <td><?php echo htmlspecialchars($row['name']); ?></td>

            <td><?php echo htmlspecialchars($row['description']); ?></td>

            <td>₹<?php echo htmlspecialchars($row['price']); ?></td>

            <td><?php echo htmlspecialchars($row['category']); ?></td>

            <td>
                <a class="btn edit-btn" href="update_menu.php?item_id=<?php echo htmlspecialchars($row['item_id']); ?>">Edit</a>
                <a class="btn delete-btn" href="delete_menu.php?item_id=<?php echo htmlspecialchars($row['item_id']); ?>" onclick="return confirm('Are you sure you want to delete this item?');">Delete</a>
            </td>

        </tr>
        <?php 
            }
        } else {
            echo "<tr><td colspan='7'>No menu items found.</td></tr>";
        }
        
        // Close connection after the loop is complete
        $conn->close();
        ?>

    </table>
    <p style="margin-top: 20px;"><a class="btn edit-btn" href="addxmenu.php" style="color: black;">Add New Menu Item</a></p>

</div>

</body>
</html>
