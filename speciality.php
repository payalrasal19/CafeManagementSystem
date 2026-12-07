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
   
        }

        .container {
            width: 90%;
            margin: 20px auto;
        }

        .speciality {
            background-color:rgba(155, 108, 54, 1);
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
            max-width: 100%; /* Adjust image width */
            height: 100%;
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
        <h1>Our Specialities</h1>
        <div class="speciality">
            <img src="pizza.jpg" alt="Pizza">
          
            <p><b>Cheezy pizza -</b><br>Experience the taste of Italy with our handcrafted pizzas. We use only the freshest ingredients, from vine-ripened tomatoes to locally sourced mozzarella. Our dough is proofed for 24 hours to ensure a light and airy crust. Choose from classic Margherita, spicy Pepperoni, or our gourmet Four Cheese. Each pizza is baked in our stone oven for a perfectly crispy crust and melted cheese. We also offer gluten-free and vegan options. Our pizza sauce is made from a secret family recipe, passed down through generations. We pride ourselves on creating a truly authentic pizza experience. Pair your pizza with a side of garlic knots or a fresh salad. Enjoy our special pizza of the month, featuring seasonal ingredients and unique flavor combinations. We are passionate about pizza and strive to bring you the best in town. Our pizza chefs are experts in their craft, ensuring every pizza is made with care and attention to detail. We invite you to taste the difference at our cafe.</p>
        </div>

        <div class="speciality">
            <img src="buger.jpg" alt="Burger">
            <p><b>Gourmet Burgers -</b><br>Sink your teeth into our juicy gourmet burgers, made with 100% Angus beef. Our burgers are seasoned with our signature blend of spices and grilled to perfection. Try our classic Cheeseburger, loaded with cheddar cheese, lettuce, tomato, and our special sauce. Or indulge in our BBQ Burger, topped with crispy bacon, onion rings, and tangy BBQ sauce. We also offer vegetarian and vegan burger options, made with plant-based patties that are just as delicious. Our burgers are served on toasted brioche buns with a side of crispy fries. Customize your burger with a variety of toppings, from caramelized onions to avocado. We believe in using high-quality ingredients to create the ultimate burger experience. Our burger creations are inspired by global flavors, bringing you unique and exciting combinations. We are committed to serving the best burgers in the city.</p>
        </div>

        <div class="speciality">
   
            <img src="chocolate_drink.jpg" alt="Cold Coffee">
            
            <p><b>Cold Coffee -</b><br>Cool down with our refreshing cold coffee, made with freshly brewed espresso and chilled milk. Our cold coffee is the perfect pick-me-up on a hot day. Choose from our classic Iced Latte, creamy Mocha, or indulgent Caramel Macchiato. We also offer dairy-free and sugar-free options to cater to all preferences. Our cold coffee is blended with ice for a smooth and frothy texture. We use only the finest coffee beans to ensure a rich and flavorful drink. Add a shot of your favorite syrup or a dollop of whipped cream for an extra treat. Our cold coffee is the perfect way to start your day or enjoy a mid-afternoon break. Our baristas are skilled in creating the perfect cold coffee, ensuring every cup is made to your liking. We are passionate about coffee and strive to bring you the best in town.</p>
        </div>

          <div class="speciality">
   
            <img src="cake.jpg" alt="Cake">
            
            <p><b>Cake -</b><br>Cool down with our refreshing cold coffee, made with freshly brewed espresso and chilled milk. Our cold coffee is the perfect pick-me-up on a hot day. Choose from our classic Iced Latte, creamy Mocha, or indulgent Caramel Macchiato. We also offer dairy-free and sugar-free options to cater to all preferences. Our cold coffee is blended with ice for a smooth and frothy texture. We use only the finest coffee beans to ensure a rich and flavorful drink. Add a shot of your favorite syrup or a dollop of whipped cream for an extra treat. Our cold coffee is the perfect way to start your day or enjoy a mid-afternoon break. Our baristas are skilled in creating the perfect cold coffee, ensuring every cup is made to your liking. We are passionate about coffee and strive to bring you the best in town.</p>
        </div>

         <div class="speciality">
   
            <img src="chocolate.jpg" alt="Cold Coffee">
            
            <p><b>Chocalate -</b><br>Cool down with our refreshing cold coffee, made with freshly brewed espresso and chilled milk. Our cold coffee is the perfect pick-me-up on a hot day. Choose from our classic Iced Latte, creamy Mocha, or indulgent Caramel Macchiato. We also offer dairy-free and sugar-free options to cater to all preferences. Our cold coffee is blended with ice for a smooth and frothy texture. We use only the finest coffee beans to ensure a rich and flavorful drink. Add a shot of your favorite syrup or a dollop of whipped cream for an extra treat. Our cold coffee is the perfect way to start your day or enjoy a mid-afternoon break. Our baristas are skilled in creating the perfect cold coffee, ensuring every cup is made to your liking. We are passionate about coffee and strive to bring you the best in town.</p>
        </div>

         <div class="speciality">
   
            <img src="Hot_dog.jpg" alt="Cold Coffee">
            
            <p><b>Hotdog -</b><br>Cool down with our refreshing cold coffee, made with freshly brewed espresso and chilled milk. Our cold coffee is the perfect pick-me-up on a hot day. Choose from our classic Iced Latte, creamy Mocha, or indulgent Caramel Macchiato. We also offer dairy-free and sugar-free options to cater to all preferences. Our cold coffee is blended with ice for a smooth and frothy texture. We use only the finest coffee beans to ensure a rich and flavorful drink. Add a shot of your favorite syrup or a dollop of whipped cream for an extra treat. Our cold coffee is the perfect way to start your day or enjoy a mid-afternoon break. Our baristas are skilled in creating the perfect cold coffee, ensuring every cup is made to your liking. We are passionate about coffee and strive to bring you the best in town.</p>
        </div>
        
         <div class="speciality">
   
            <img src="ice_cream.jpg" alt="Cold Coffee">
            
            <p><b>Ice cream -</b><br>Cool down with our refreshing cold coffee, made with freshly brewed espresso and chilled milk. Our cold coffee is the perfect pick-me-up on a hot day. Choose from our classic Iced Latte, creamy Mocha, or indulgent Caramel Macchiato. We also offer dairy-free and sugar-free options to cater to all preferences. Our cold coffee is blended with ice for a smooth and frothy texture. We use only the finest coffee beans to ensure a rich and flavorful drink. Add a shot of your favorite syrup or a dollop of whipped cream for an extra treat. Our cold coffee is the perfect way to start your day or enjoy a mid-afternoon break. Our baristas are skilled in creating the perfect cold coffee, ensuring every cup is made to your liking. We are passionate about coffee and strive to bring you the best in town.</p>
        </div>

         <div class="speciality">
   
            <img src="juse.jpg" alt="Cold Coffee">
            
            <p><b>Juise -</b><br>Cool down with our refreshing cold coffee, made with freshly brewed espresso and chilled milk. Our cold coffee is the perfect pick-me-up on a hot day. Choose from our classic Iced Latte, creamy Mocha, or indulgent Caramel Macchiato. We also offer dairy-free and sugar-free options to cater to all preferences. Our cold coffee is blended with ice for a smooth and frothy texture. We use only the finest coffee beans to ensure a rich and flavorful drink. Add a shot of your favorite syrup or a dollop of whipped cream for an extra treat. Our cold coffee is the perfect way to start your day or enjoy a mid-afternoon break. Our baristas are skilled in creating the perfect cold coffee, ensuring every cup is made to your liking. We are passionate about coffee and strive to bring you the best in town.</p>
        </div>

         <div class="speciality">
   
            <img src="lasagna.webp" alt="Cold Coffee">
            
            <p><b>lasagna -</b><br>Cool down with our refreshing cold coffee, made with freshly brewed espresso and chilled milk. Our cold coffee is the perfect pick-me-up on a hot day. Choose from our classic Iced Latte, creamy Mocha, or indulgent Caramel Macchiato. We also offer dairy-free and sugar-free options to cater to all preferences. Our cold coffee is blended with ice for a smooth and frothy texture. We use only the finest coffee beans to ensure a rich and flavorful drink. Add a shot of your favorite syrup or a dollop of whipped cream for an extra treat. Our cold coffee is the perfect way to start your day or enjoy a mid-afternoon break. Our baristas are skilled in creating the perfect cold coffee, ensuring every cup is made to your liking. We are passionate about coffee and strive to bring you the best in town.</p>
        </div>
    </div>
</body>
</html>
