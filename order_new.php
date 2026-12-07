<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Place Order | Food Talk Café</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', Arial, sans-serif;
            background: linear-gradient(to right, #b36a37, #f3e0c7);
        }

        .header {
            width: 100%;
            padding: 18px 40px;
            background: #8B4513;
            color: white;
            font-size: 26px;
            font-weight: bold;
            letter-spacing: 1px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.3);
        }

        .container {
            width: 40%;
            background: #fff;
            margin: 40px auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0px 6px 20px rgba(0,0,0,0.2);
            animation: fadeIn 0.8s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h2 {
            text-align: center;
            color: #8B4513;
            margin-bottom: 25px;
            font-size: 28px;
        }

        label {
            font-weight: bold;
            color: #8B4513;
            font-size: 15px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            margin-top: 6px;
            margin-bottom: 18px;
            border: 2px solid #d5c2a3;
            border-radius: 8px;
            font-size: 15px;
            transition: 0.3s;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #b36a37;
            outline: none;
            box-shadow: 0px 0px 6px #b36a37;
        }

        button {
            width: 100%;
            padding: 14px;
            background: #8B4513;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            cursor: pointer;
            transition: 0.3s ease;
        }

        button:hover {
            background: #b36a37;
        }

        .footer-text {
            text-align: center;
            margin-top: 18px;
            color: #6d4b30;
        }
    </style>
</head>
<body>

<div class="header">
    🍔 Food Talk Café – Place New Order
</div>

<div class="container">

    <h2>Customer Order Form</h2>

    <form>

        <label>Customer Name</label>
        <input type="text" placeholder="Enter customer name" required>

        <label>Email</label>
        <input type="email" placeholder="Enter customer email" required>

        <label>Phone</label>
        <input type="text" placeholder="Enter phone number" required>

        <label>Select Food Item</label>
        <select required>
            <option value="">-- Choose Item --</option>
            <option value="Burger">Burger</option>
            <option value="Veg Pizza">Veg Pizza</option>
            <option value="French Fries">French Fries</option>
            <option value="Cold Coffee">Cold Coffee</option>
            <option value="Pasta">Pasta</option>
        </select>

        <label>Quantity</label>
        <input type="number" placeholder="Enter quantity" min="1" required>

        <label>Special Notes</label>
        <textarea rows="3" placeholder="Any special instructions?"></textarea>

        <label>Payment Method</label>
        <select required>
            <option value="">-- Select Payment --</option>
            <option value="Cash">Cash</option>
            <option value="UPI">UPI</option>
            <option value="Card">Card</option>
        </select>

        <button type="submit">Place Order</button>

    </form>

    <p class="footer-text">Thank you for choosing Food Talk Café! ❤️</p>
</div>

</body>
</html>
