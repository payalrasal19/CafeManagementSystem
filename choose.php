<!DOCTYPE html>
<html lang="en">
<head>
  
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Why Choose Us - Cafe Management System</title>
    <style>
        .feature-card {
            display: flex;
            flex-direction: column; /* Stack icon and heading vertically */
            align-items: center; /* Center horizontally */
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 50px;
            background-color:#e63946;
            margin-bottom: 60px;
            width: 200px; /* Adjust width as needed */
            text-align: center; /* Center the heading text */
            transition: transform 0.3s ease, box-shadow 0.3s ease; /* Add transition */
        }

        .feature-card:hover {
            transform: translateY(-5px); /* Slight lift on hover */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .feature-icon {
            width: 60px; /* Increased icon size */
            height: 60px;
            background-color: #f0f0f0;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 15px; /* Space between icon and heading */
            font-size: 2.5em; /* Increased icon font size */
        }

        .feature-card h3 {
            margin: 0;
            font-size: 1.1em;
        }

        /* Example icon styles (replace with your icons) */
        .icon-clock::before { content: "⏱️"; }
        
        
        .icon-support::before { content: "📞"; }
        .icon-food::before { content: "🍎"; }
       
        .icon-birthday::before { content: "🎂"; }
        .icon-review::before { content: "⭐"; }

        .card-container {
            display: flex;
            flex-wrap: wrap;
            
            justify-content: center;
            gap: 20px;
            padding: 20px;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
        }

        body{
            font-family: sans-serif;
            background: linear-gradient(135deg, #9c4d28ff, #f1faee);
        }

    </style>
</head>



<body>
    <h1>Why Choose Our Cafe ?</h1>
    <div class="card-container">
        <div class="feature-card">
            <div class="feature-icon icon-clock"></div>
            <h3>Efficient Order Management</h3>
        </div>


       

        <div class="feature-card">
            <div class="feature-icon icon-support"></div>
            <h3>Dedicated Support</h3>
        </div>

        <div class="feature-card">
            <div class="feature-icon icon-food"></div>
            <h3>Fresh Food </h3>
        </div>

<br>
        <div class="feature-card">
            <div class="feature-icon icon-birthday"></div>
            <h3>Birthday Celebrations</h3>
        </div>

        <div class="feature-card">
            <div class="feature-icon icon-review"></div>
            <h3> 456 Rating </h3>
        </div>
    </div>
</body>
</html>
