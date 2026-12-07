<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cafe Specialities</title>
    <style>
        body {
            font-family: sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #ad5827ff, #f1faee);
        }

        .container {
            width: 90%;
            margin: 20px auto;
        }

        .speciality {
            background-color:rgba(134, 93, 39, 1);
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center; /* Center vertically */
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .speciality:nth-child(even) {
            flex-direction: row-reverse; /* Image on the right for even items */
        }

        .speciality:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .speciality img {
            max-width: 10%; /* Adjust image width */
            height: 10%;
            border-radius: 4px;
            margin: 0 20px; /* Space between image and text */
        }

        .speciality p {
            flex-grow: 1; /* Allow paragraph to take up remaining space */
            line-height: 1.6;
        }

        b {
            font-size:28px;
           font-weight:200px
        }

        /*Responsive images*/
        .speciality img{
          display: block;
          max-width: 300px;
          height: 300px;

        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
        }

    </style>
</head>
<body>
    <div class="container">
        <h1>Our Chief</h1>
        <div class="speciality">
            <img src="chef1.png" alt="Pizza">
          
          
            <p>  <b>Paneer Paradise by Vikram</b><br>Vikram's passion for paneer stems from his childhood in Punjab, where fresh dairy products are a staple. He meticulously crafts homemade 
                paneer, marinating it in a blend of traditional spices that reflect the rich culinary heritage of his region. His vegetarian pizzas and 
                pastas are a testament to his dedication to creating flavorful and satisfying dishes for all palates. He is committed to using sustainable
                 practices and highlighting the versatility of paneer in contemporary cuisine.</p>
        </div>

        <div class="speciality">
            <img src="chef2.png" alt="Burger">
            
            <p><b>Spice Street Burgers by Anika</b><br>Anika's culinary inspiration comes from the bustling street food stalls of Kolkata, where she learned to create bold and vibrant flavors. 
                She brings the essence of Indian street food to our burgers, using her signature chutneys and spice mixes to create a unique and
                
                tangy experience. Her commitment to authenticity and innovation has earned her a loyal following. She believes food should be
                 an adventure, and invites you to embark on a flavorful journey with her creations.</p>
                        </div>

        <div class="speciality">
   
            <img src="chef3.jpg" alt="Cold Coffee">
            
  
            <p>   <b>Curry Crust Pizza by Deepak</b><br>Deepak's culinary innovation is a testament to his passion for blending Italian and Indian cuisines. His unique curry-infused pizza crust
                 is a labor of love, crafted with a blend of aromatic spices that tantalize the taste buds. With years of experience in both Italian and 
                 Indian kitchens, he has perfected the art of fusion cooking. His pizzas are a celebration of flavor, inviting you to experience the
                  harmonious blend of two distinct culinary traditions.</p>
                        </div>
    </div>
</body>
</html>
