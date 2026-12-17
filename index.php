
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ANAND SUPERMARKET | Online Shopping</title>

    <meta name="description"
          content="Shop groceries, food, drinks and household essentials online at ANAND SUPERMARKET.">

    <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- PROMOTIONAL TOP BAR -->
<div class="top-bar">
    <p>🛒 Welcome to ANAND SUPERMARKET!</p>
    <p>Fresh Shopping. Better Prices. Delivered to You.</p>
</div>

<!-- HEADER -->
<header class="main-header">

    <a href="#" class="logo">
        <span class="logo-icon">A</span>
        <span>ANAND <strong>SUPERMARKET</strong></span>
    </a>

    <nav class="navigation">
        <a href="#">Home</a>
        <a href="#categories">Categories</a>
        <a href="#products">Shop</a>
        <a href="#offers">Offers</a>
        <a href="#tracking">Track Order</a>
        <a href="#contact">Contact</a>
    </nav>

    <a href="#products" class="cart-button">
        🛒 My Cart
        <span id="cart-count">0</span>
    </a>

</header>

<!-- HERO SECTION -->
<section class="hero">

    <div class="hero-content">

        <span class="hero-tag">YOUR ONLINE SUPERMARKET</span>

        <h1>
            Everything You Need.
            <span>Delivered To Your Door.</span>
        </h1>

        <p>
            Shop your favourite groceries, cereals, fresh food,
            beverages and household essentials from the comfort
            of your home.
        </p>

        <div class="hero-buttons">

            <a href="#products" class="primary-btn">
                Shop Now →
            </a>

            <a href="#categories" class="secondary-btn">
                Explore Categories
            </a>

        </div>

        <div class="hero-benefits">
            <span>✓ Quality Products</span>
            <span>✓ Convenient Shopping</span>
            <span>✓ Home Delivery</span>
        </div>

    </div>

    <div class="hero-image">
        <img
        src="https://images.unsplash.com/photo-1542838132-92c53300491e?w=1000"
        alt="Fresh supermarket groceries">
    </div>

</section>

<!-- SERVICE BENEFITS -->
<section class="benefits">

    <div class="benefit">
        <span>🚚</span>
        <div>
            <h3>Home Delivery</h3>
            <p>Shopping delivered to you</p>
        </div>
    </div>

    <div class="benefit">
        <span>🥬</span>
        <div>
            <h3>Quality Products</h3>
            <p>Carefully selected products</p>
        </div>
    </div>

    <div class="benefit">
        <span>💰</span>
        <div>
            <h3>Great Prices</h3>
            <p>Value for your money</p>
        </div>
    </div>

    <div class="benefit">
        <span>🔒</span>
        <div>
            <h3>Easy Shopping</h3>
            <p>Convenient online ordering</p>
        </div>
    </div>

</section>

<!-- CATEGORIES -->
<section class="section" id="categories">

    <div class="section-heading">
        <span>EXPLORE OUR STORE</span>
        <h2>Shop By Category</h2>
        <p>Find everything your household needs.</p>
    </div>

    <div class="categories">

        <button class="category"
                onclick="filterCategory('All')">
            <span>🛒</span>
            <h3>All Products</h3>
        </button>

        <button class="category"
                onclick="filterCategory('Unga & Cereals')">
            <span>🌾</span>
            <h3>Unga & Cereals</h3>
        </button>

        <button class="category"
                onclick="filterCategory('Rice & Grains')">
            <span>🍚</span>
            <h3>Rice & Grains</h3>
        </button>

        <button class="category"
                onclick="filterCategory('Vegetables')">
            <span>🥦</span>
            <h3>Vegetables</h3>
        </button>

        <button class="category"
                onclick="filterCategory('Fruits')">
            <span>🍎</span>
            <h3>Fruits</h3>
        </button>

        <button class="category"
                onclick="filterCategory('Dairy')">
            <span>🥛</span>
            <h3>Dairy</h3>
        </button>

        <button class="category"
                onclick="filterCategory('Drinks')">
            <span>🥤</span>
            <h3>Drinks</h3>
        </button>

        <button class="category"
                onclick="filterCategory('Household')">
            <span>🧴</span>
            <h3>Household</h3>
        </button>

    </div>

</section>

<!-- SPECIAL OFFERS -->
<section class="offers" id="offers">

    <div>
        <span>SPECIAL SHOPPING EXPERIENCE</span>
        <h2>Great Products. Great Value.</h2>
        <p>
            Discover everyday essentials and enjoy convenient
            online shopping with ANAND SUPERMARKET.
        </p>

        <a href="#products" class="offer-btn">
            Explore Products →
        </a>
    </div>

    <div class="offer-icon">🛍️</div>

</section>

<!-- PRODUCTS -->

<section class="products-section" id="products">
    <div class="section-heading">
        <span>OUR BEST SELECTION</span>
        <h2>Popular Products</h2>
        <p>Fresh groceries and household essentials at great prices.</p>
    </div>

    <div class="product-grid">

        <div class="product-card">
            <span class="discount">HOT DEAL</span>
            <img src="https://images.unsplash.com/photo-1574323347407-f5e1ad6d020b?w=500" alt="Maize flour">
            <div class="product-info">
                <small>Unga & Cereals</small>
                <h3>Jogoo Maize Flour 2kg</h3>
                <p class="price">KSh 160</p>
                <button onclick="addToCart('Jogoo Maize Flour 2kg',160)">Add to Cart +</button>
            </div>
        </div>

        <div class="product-card">
            <img src="https://images.unsplash.com/photo-1518977676601-b53f82aba655?w=500" alt="Rice">
            <div class="product-info">
                <small>Rice & Grains</small>
                <h3>Pishori Rice 2kg</h3>
                <p class="price">KSh 350</p>
                <button onclick="addToCart('Pishori Rice 2kg',350)">Add to Cart +</button>
            </div>
        </div>

        <div class="product-card">
            <img src="https://images.unsplash.com/photo-1547592180-85f173990554?w=500" alt="Beans">
            <div class="product-info">
                <small>Legumes</small>
                <h3>Dry Beans 1kg</h3>
                <p class="price">KSh 180</p>
                <button onclick="addToCart('Dry Beans 1kg',180)">Add to Cart +</button>
            </div>
        </div>

        <div class="product-card">
            <img src="https://images.unsplash.com/photo-1540420773420-3366772f4999?w=500" alt="Vegetables">
            <div class="product-info">
                <small>Vegetables</small>
                <h3>Fresh Vegetables Pack</h3>
                <p class="price">KSh 120</p>
                <button onclick="addToCart('Fresh Vegetables Pack',120)">Add to Cart +</button>
            </div>
        </div>

        <div class="product-card">
            <img src="https://images.unsplash.com/photo-1550583724-b2692b85b150?w=500" alt="Milk">
            <div class="product-info">
                <small>Dairy</small>
                <h3>Fresh Milk 1 Litre</h3>
                <p class="price">KSh 75</p>
                <button onclick="addToCart('Fresh Milk 1 Litre',75)">Add to Cart +</button>
            </div>
        </div>

        <div class="product-card">
            <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?w=500" alt="Groceries">
            <div class="product-info">
                <small>Fresh Produce</small>
                <h3>Fresh Grocery Basket</h3>
                <p class="price">KSh 250</p>
                <button onclick="addToCart('Fresh Grocery Basket',250)">Add to Cart +</button>
            </div>
        </div>

    </div>
</section>

<section class="cart-section" id="cart">
    <h2>My Shopping Cart 🛒</h2>

    <div id="cart-items">
        Your cart is empty.
    </div>

    <div class="cart-summary">
        <h3>Total: KSh <span id="cart-total">0</span></h3>
        <button onclick="clearCart()">Clear Cart</button>
        <button onclick="checkout()">Proceed to Checkout →</button>
    </div>
</section>


<!-- TRACKING -->
<section class="tracking-section" id="tracking">

    <div class="tracking-container">

        <span class="section-tag">ORDER TRACKING</span>

        <h2>Track Your Order</h2>

        <p>
            Already placed an order? Enter your order number
            to check its progress.
        </p>

        <div class="tracking-form">

            <input
                type="text"
                id="orderNumber"
                placeholder="Enter your order number"
            >

            <button onclick="trackOrder()">
                Track My Order
            </button>

        </div>

        <div id="tracking-result"></div>

    </div>

</section>

<!-- DELIVERY CALCULATOR -->
<section class="delivery-calculator" id="delivery-fee">

    <div class="delivery-box">

        <span class="section-tag">HOME DELIVERY</span>

        <h2>Calculate Delivery Fee</h2>

        <p>Find out your delivery charge before ordering.</p>

        <label for="delivery-location">
            Select Delivery Location
        </label>

        <select id="delivery-location"
                onchange="calculateDelivery()">

            <option value="">Choose location</option>
            <option value="100">Within Town - KSh 100</option>
            <option value="200">Nearby Areas - KSh 200</option>
            <option value="350">Outside Town - KSh 350</option>
            <option value="0">Customer Pickup - FREE</option>

        </select>

        <div class="fee-result">
            <h3>Delivery Fee</h3>
            <h2 id="delivery-price">KSh 0</h2>
        </div>

    </div>

</section>

<!-- FOOTER -->
<footer id="contact">

    <div class="footer-content">

        <div class="footer-about">
            <h2>ANAND <span>SUPERMARKET</span></h2>

            <p>
                Your trusted online shopping destination.
                Quality products, convenience and great value
                for every household.
            </p>
        </div>

        <div>
            <h3>Quick Links</h3>
            <a href="#">Home</a>
            <a href="#categories">Categories</a>
            <a href="#products">Shop Products</a>
            <a href="#tracking">Track Order</a>
        </div>

        <div>
            <h3>Customer Services</h3>
            <a href="#delivery-fee">Delivery Information</a>
            <a href="#products">Online Shopping</a>
            <a href="#contact">Contact Us</a>
        </div>

    </div>

    <div class="footer-bottom">
        <p>© 2026 ANAND SUPERMARKET. All Rights Reserved.</p>
        <p>Fresh Shopping. Better Living.</p>
    </div>

</footer>

<script src="script.js"></script>

function addToCart(name, price) {
    let cart = JSON.parse(localStorage.getItem("anandCart")) || [];

    let existing = cart.find(item => item.name === name);

    if (existing) {
        existing.quantity++;
    } else {
        cart.push({
            name: name,
            price: price,
            quantity: 1
        });
    }

    localStorage.setItem("anandCart", JSON.stringify(cart));

    alert(name + " added to your shopping cart!");
}

</body>
</html>
