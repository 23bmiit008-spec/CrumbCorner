<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add to Cart</title>

    <!-- Internal CSS -->
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fff5f7;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #f67280;
            color: white;
            text-align: center;
            padding: 15px;
            font-size: 22px;
            font-weight: bold;
        }

        .container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            padding: 30px;
            gap: 20px;
        }

        .product {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
            padding: 15px;
            width: 220px;
            text-align: center;
        }

        .product img {
            width: 100%;
            border-radius: 10px;
            height: 180px;
            object-fit: cover;
        }

        .product h3 {
            color: #2f4858;
            margin: 10px 0 5px;
        }

        .product p {
            font-weight: bold;
            color: #f67280;
        }

        .product button {
            background-color: #ffb6b9;
            border: none;
            padding: 10px 15px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        }

        .product button:hover {
            background-color: #f67280;
            color: white;
        }

        .cart {
            position: fixed;
            right: 0;
            top: 0;
            height: 100%;
            width: 320px;
            background: #fff;
            box-shadow: -2px 0 10px rgba(0, 0, 0, 0.2);
            padding: 20px;
            overflow-y: auto;
        }

        .cart h2 {
            text-align: center;
            color: #2f4858;
            border-bottom: 2px solid #f67280;
            padding-bottom: 10px;
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 15px 0;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }

        .cart-item h4 {
            margin: 0;
            font-size: 16px;
            color: #2f4858;
        }

        .cart-item .qty {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .cart-item button {
            background-color: #f67280;
            color: white;
            border: none;
            padding: 3px 8px;
            border-radius: 5px;
            cursor: pointer;
        }

        .total {
            text-align: center;
            font-weight: bold;
            color: #2f4858;
            margin-top: 15px;
        }
    </style>
</head>

<body>

    <header>🛒 Add to Cart </header>

    <div class="container">
        <div class="product">
            <img src="images\addcake.webp" alt="Cake">
            <h3>Chocolate Cake</h3>
            <p>₹250</p>
            <button onclick="addToCart('Chocolate Cake', 250)">Add to Cart</button>
        </div>
        <div class="product">
            <img src="images\strawberry-prosecco-cupcakes-3.jpg" alt="Cupcake">
            <h3>Strawberry Cupcake</h3>
            <p>₹80</p>
            <button onclick="addToCart('Strawberry Cupcake', 80)">Add to Cart</button>
        </div>
        <div class="product">
            <img src="images\Gemini_Generated_Image_fec3szfec3szfec3.png" alt="Cookies">
            <h3>Cookies Pack</h3>
            <p>₹120</p>
            <button onclick="addToCart('Cookies Pack', 120)">Add to Cart</button>
        </div>
        <div class="product">
            <img src="https://via.placeholder.com/200x150?text=Muffins" alt="Muffins">
            <h3>Muffins</h3>
            <p>₹150</p>
            <button onclick="addToCart('Muffins', 150)">Add to Cart</button>
        </div>
    </div>

    <div class="cart" id="cart">
        <h2>Your Cart</h2>
        <div id="cart-items"></div>
        <div class="total" id="total">Total: ₹0</div>
    </div>

    <!-- JavaScript -->
    <script>
        let cart = JSON.parse(localStorage.getItem('cart')) || [];

        function updateCart() {
            const cartContainer = document.getElementById('cart-items');
            const totalContainer = document.getElementById('total');
            cartContainer.innerHTML = '';
            let total = 0;

            cart.forEach((item, index) => {
                total += item.price * item.qty;
                cartContainer.innerHTML += `
                <div class="cart-item">
                    <h4>${item.name}</h4>
                    <div class="qty">
                        <button onclick="changeQty(${index}, -1)">-</button>
                        <span>${item.qty}</span>
                        <button onclick="changeQty(${index}, 1)">+</button>
                        <button onclick="removeItem(${index})">❌</button>
                    </div>
                </div>
            `;
            });

            totalContainer.innerText = "Total: ₹" + total;
            localStorage.setItem('cart', JSON.stringify(cart));
        }

        function addToCart(name, price) {
            const existing = cart.find(item => item.name === name);
            if (existing) {
                existing.qty++;
            } else {
                cart.push({
                    name,
                    price,
                    qty: 1
                });
            }
            updateCart();
        }

        function changeQty(index, delta) {
            if (cart[index].qty + delta <= 0) {
                removeItem(index);
            } else {
                cart[index].qty += delta;
            }
            updateCart();
        }

        function removeItem(index) {
            cart.splice(index, 1);
            updateCart();
        }

        updateCart();
    </script>

</body>

</html>