<?php
include("includes/database.php");

$query = "SELECT * FROM feature";
$data = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
 
  

        .gallery {
            height: 90vh;
            padding: 50px 20px;
            background: linear-gradient(135deg, #854820ff, #f1faee);
            text-align: center;
            height: auto;
        }

        .gallery h2 {
            font-size: 30px;
            margin-bottom: 30px;
            color: #333;
        }

        .gallery-items {
            display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 20px;
  max-width: 1200px;
  margin: 0 auto;
}
        

        .gallery-items img {
            width: 350px;
            height: 300px;
            border-radius: 10px;
            object-fit: cover;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .gallery-items img:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        @media (max-width:768px) {
            .gallery h2 {
                font-size: 28px;
            }
            .gallery-items {
                gap: 15px;
            }
        }
    </style>
</head>
<body>
    <section id="gallery" class="gallery">
        <h2>Featured Food Item</h2>
        <div class="gallery-items">
            <?php
                while ($row = mysqli_fetch_assoc($data)) {
                    ?>
                    <img src="<?php echo $row['file_upload']; ?>" alt="food" class="profile-img">
                    <?php
                }
            ?>
        </div>
    </section>
</body>
</html>
