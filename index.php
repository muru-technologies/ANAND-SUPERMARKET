
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.css">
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

<!-- ANAND SUPERMARKET HERO -->
<section class="anand-hero">
    <div class="anand-hero-content">
        <h1>Healthy Week Specials</h1>
        <p>
            Fresh groceries, quality products and amazing
            prices delivered straight to your doorstep.
        </p>
        <a href="#products" class="anand-shop-btn">
            Shop Now →
        </a>
    </div>
</section>

<!-- SHOP BY CATEGORY -->
<section class="anand-section">
    <div class="anand-heading">
        <h2>Shop By Category</h2>
    </div>

    <div class="anand-categories">

        <div class="anand-category">
            <img src="https://images.unsplash.com/photo-1610832958506-aa56368176cf?w=400"
                 alt="Fresh fruits">
            <h3>Fresh Fruits</h3>
        </div>

        <div class="anand-category">
            <img src="https://images.unsplash.com/photo-1540420773420-3366772f4999?w=400"
                 alt="Fresh vegetables">
            <h3>Vegetables</h3>
        </div>

        <div class="anand-category">
            <img src="https://images.unsplash.com/photo-1509440159596-0249088772ff?w=400"
                 alt="Bakery products">
            <h3>Bakery</h3>
        </div>

        <div class="anand-category">
            <img src="https://images.unsplash.com/photo-1550583724-b2692b85b150?w=400"
                 alt="Milk products">
            <h3>Dairy Products</h3>
        </div>

        <div class="anand-category">
            <img src="https://images.unsplash.com/photo-1551754655-cd27e38d2076?w=400"
                 alt="Groceries">
            <h3>Groceries</h3>
        </div>

        <div class="anand-category">
            <img src="https://images.unsplash.com/photo-1607623814075-e51df1bdc82f?w=400"
                 alt="Fresh meat">
            <h3>Fresh Meat</h3>
        </div>

    </div>
</section>

<!-- SPECIAL OFFER -->
<section class="anand-section">
    <div class="anand-offer">
        <div>
            <h2>Freshness You Can Trust!</h2>
            <p>
                Shop your everyday essentials at ANAND
                SUPERMARKET. Quality shopping made easy.
            </p>
        </div>

        <a href="#products" class="anand-shop-btn">
            <a href="tracking.php">Track Order</a>
            Explore Products →
        </a>
    </div>
</section>

<!-- ANAND FRESH MARKET GALLERY -->

<section class="anand-section">

    <div class="anand-heading">
        <h2>Explore Our Fresh Market</h2>
    </div>

    <div class="anand-gallery">

        <div class="anand-gallery-card">
            <img src="https://images.unsplash.com/photo-1610832958506-aa56368176cf?w=600" alt="Fresh fruits">
            <div class="anand-gallery-info">
                <h3>Fresh Fruits</h3>
                <p>Fresh and delicious everyday.</p>
            </div>
        </div>

        <div class="anand-gallery-card">
            <img src="https://images.unsplash.com/photo-1540420773420-3366772f4999?w=600" alt="Vegetables">
            <div class="anand-gallery-info">
                <h3>Fresh Vegetables</h3>
                <p>Healthy choices for your family.</p>
            </div>
        </div>

        <div class="anand-gallery-card">
            <img src="https://images.unsplash.com/photo-1607623814075-e51df1bdc82f?w=600" alt="Meat">
            <div class="anand-gallery-info">
                <h3>Fresh Meat</h3>
                <p>Quality meat products.</p>
            </div>
        </div>

        <div class="anand-gallery-card">
            <img src="https://images.unsplash.com/photo-1509440159596-0249088772ff?w=600" alt="Bread">
            <div class="anand-gallery-info">
                <h3>Bakery</h3>
                <p>Freshly baked goodness.</p>
            </div>
        </div>

        <div class="anand-gallery-card">
            <img src="https://images.unsplash.com/photo-1550583724-b2692b85b150?w=600" alt="Milk">
            <div class="anand-gallery-info">
                <h3>Dairy Products</h3>
                <p>Milk and dairy essentials.</p>
            </div>
        </div>

        <div class="anand-gallery-card">
            <img src="https://images.unsplash.com/photo-1551754655-cd27e38d2076?w=600" alt="Corn">
            <div class="anand-gallery-info">
                <h3>Grains & Cereals</h3>
                <p>Everyday kitchen essentials.</p>
            </div>
        </div>

        <div class="anand-gallery-card">
            <img src="https://images.unsplash.com/photo-1543255006-d6395b6f1171?w=600" alt="Groceries">
            <div class="anand-gallery-info">
                <h3>Daily Groceries</h3>
                <p>Everything you need in one place.</p>
            </div>
        </div>

        <div class="anand-gallery-card">
            <img src="https://images.unsplash.com/photo-1532634896-26909d0d4b0a?w=600" alt="Beverages">
            <div class="anand-gallery-info">
                <h3>Drinks & Beverages</h3>
                <p>Refresh yourself every day.</p>
            </div>
        </div>

    </div>
</section>



<!-- PRODUCTS -->
<div class="search-container">
    <input type="text" id="search-input"
    placeholder="🔍 Search for products...">

<section class="products-section" id="products">
    <h2>Shop Our Products</h2>
    <p>Everything you need, all in one place.</p>

    <input type="text" id="search-input"
    placeholder="🔍 Search products...">

    <div class="categories">
        <button onclick="filterProducts('All')">All</button>
        <button onclick="filterProducts('Food')">Food</button>
        <button onclick="filterProducts('Drinks')">Drinks</button>
        <button onclick="filterProducts('Dairy')">Dairy</button>
        <button onclick="filterProducts('Snacks')">Snacks</button>
        <button onclick="filterProducts('Household')">Household</button>
        <button onclick="filterProducts('Personal Care')">Personal Care</button>
        <button onclick="filterProducts('Fruits & Vegetables')">Fresh Produce</button>
    </div>

    <div class="product-grid" id="product-grid"></div>
</section>

<section class="cart-section" id="cart">
    <h2>🛒 My Shopping Cart</h2>

    <div id="cart-items">
        <p>Your shopping cart is empty.</p>
    </div>

    <div class="cart-total">
        <h3>Total: KSh <span id="cart-total">0</span></h3>
    </div>

    <button onclick="clearCart()" class="clear-btn">
        Clear Cart
    </button>

    <a href="checkout.php" class="checkout-btn">
        Proceed to Checkout →
    </a>
</section>


<script>
const products = [
    {name:"Jogoo Maize Flour 2kg",price:180,category:"Food"},
    {name:"Soko Maize Flour 2kg",price:175,category:"Food"},
    {name:"Pembe Maize Flour 2kg",price:170,category:"Food"},
    {name:"Wheat Flour 2kg",price:190,category:"Food"},
    {name:"Pishori Rice 2kg",price:350,category:"Food"},
    {name:"Basmati Rice 2kg",price:420,category:"Food"},
    {name:"Sugar 2kg",price:340,category:"Food"},
    {name:"Salt 1kg",price:60,category:"Food"},
    {name:"Cooking Oil 1L",price:280,category:"Food"},
    {name:"Green Grams 1kg",price:180,category:"Food"},
    {name:"Beans 1kg",price:160,category:"Food"},
    {name:"Tea Leaves 500g",price:250,category:"Food"},
    {name:"Tomato Paste",price:100,category:"Food"},
    {name:"Spaghetti 500g",price:120,category:"Food"},

    {name:"Fresh Milk 500ml",price:65,category:"Dairy"},
    {name:"Fresh Milk 1L",price:110,category:"Dairy"},
    {name:"Mala 500ml",price:100,category:"Dairy"},
    {name:"Yoghurt 500ml",price:150,category:"Dairy"},
    {name:"Butter 250g",price:220,category:"Dairy"},

    {name:"Bread",price:70,category:"Food"},
    {name:"Brown Bread",price:80,category:"Food"},
    {name:"Eggs Tray",price:450,category:"Food"},
    {name:"Digestive Biscuits",price:120,category:"Snacks"},
    {name:"Potato Crisps",price:80,category:"Snacks"},
    {name:"Chocolate Bar",price:100,category:"Snacks"},
    {name:"Sweets",price:30,category:"Snacks"},

    {name:"Coca-Cola 500ml",price:80,category:"Drinks"},
    {name:"Fanta 500ml",price:80,category:"Drinks"},
    {name:"Sprite 500ml",price:80,category:"Drinks"},
    {name:"Bottled Water 1L",price:60,category:"Drinks"},
    {name:"Orange Juice 1L",price:180,category:"Drinks"},

    {name:"Tomatoes 1kg",price:100,category:"Fruits & Vegetables"},
    {name:"Onions 1kg",price:120,category:"Fruits & Vegetables"},
    {name:"Potatoes 1kg",price:100,category:"Fruits & Vegetables"},
    {name:"Carrots 1kg",price:100,category:"Fruits & Vegetables"},
    {name:"Bananas 1kg",price:120,category:"Fruits & Vegetables"},
    {name:"Apples 1kg",price:250,category:"Fruits & Vegetables"},
    {name:"Sukuma Wiki",price:30,category:"Fruits & Vegetables"},

    {name:"Omo Detergent 1kg",price:250,category:"Household"},
    {name:"Sunlight Soap",price:100,category:"Household"},
    {name:"Dishwashing Liquid",price:150,category:"Household"},
    {name:"Toilet Tissue Pack",price:180,category:"Household"},
    {name:"Bleach 1L",price:150,category:"Household"},

    {name:"Colgate Toothpaste",price:150,category:"Personal Care"},
    {name:"Toothbrush",price:80,category:"Personal Care"},
    {name:"Body Lotion",price:250,category:"Personal Care"},
    {name:"Petroleum Jelly",price:120,category:"Personal Care"},
    {name:"Shampoo",price:250,category:"Personal Care"},
    {name:"Sanitary Towels",price:150,category:"Personal Care"},
    {name:"Deodorant",price:280,category:"Personal Care"}
];

let selectedCategory = "All";

function displayProducts() {
    const search = document.getElementById("search-input").value.toLowerCase();
    const grid = document.getElementById("product-grid");

  
const icons = {
    "Food": "🌾",
    "Dairy": "🥛",
    "Snacks": "🍿",
    "Drinks": "🥤",
    "Household": "🧹",
    "Personal Care": "🧴",
    "Fruits & Vegetables": "🥑"
};

grid.innerHTML = filtered.length ? filtered.map(product => `
    <div class="product-card">
        <div class="product-image">
            ${icons[product.category] || "🛒"}
        </div>

        <span class="product-category">${product.category}</span>

        <h3>${product.name}</h3>

        <p class="product-price">
            KSh ${product.price}
        </p>

        <button onclick="addToCart('${product.name}',${product.price})">
            🛒 Add to Cart
        </button>
    </div>
`).join("") : "<p>No matching products found.</p>";
 

function filterProducts(category) {
    selectedCategory = category;
    displayProducts();
}

document.getElementById("search-input").addEventListener("input", displayProducts);

displayProducts();
</script>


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

function saveCart() {
    localStorage.setItem("anandCart", JSON.stringify(cart));
}

function addToCart(name, price) {
    let item = cart.find(p => p.name === name);

    if (item) {
        item.quantity++;
    } else {
        cart.push({
            name: name,
            price: price,
            quantity: 1
        });
    }

    saveCart();
    displayCart();
    alert(name + " added to cart!");
}

function displayCart() {
    const container = document.getElementById("cart-items");
    const totalDisplay = document.getElementById("cart-total");

    if (!container || !totalDisplay) return;

    if (cart.length === 0) {
        container.innerHTML = "<p>Your shopping cart is empty.</p>";
        totalDisplay.textContent = "0";
        return;
    }

    let total = 0;

    container.innerHTML = cart.map((item, index) => {
        total += item.price * item.quantity;

        return `
        <div class="cart-item">
            <strong>${item.name}</strong>
            <p>KSh ${item.price} each</p>

            <button onclick="changeQuantity(${index}, -1)">−</button>
            <span>${item.quantity}</span>
            <button onclick="changeQuantity(${index}, 1)">+</button>

            <button onclick="removeItem(${index})">Remove</button>
        </div>
        `;
    }).join("");

    totalDisplay.textContent = total.toLocaleString();
}

function changeQuantity(index, amount) {
    cart[index].quantity += amount;

    if (cart[index].quantity <= 0) {
        cart.splice(index, 1);
    }

    saveCart();
    displayCart();
}

function removeItem(index) {
    cart.splice(index, 1);
    saveCart();
    displayCart();
}

function clearCart() {
    cart = [];
    saveCart();
    displayCart();
}

displayCart();
   
}
<script>
document.addEventListener("DOMContentLoaded", function () {

    const searchInput = document.getElementById("search-input");

    searchInput.addEventListener("input", function () {

        let searchValue = this.value.toLowerCase();

        const products = document.querySelectorAll(".product-card");

        products.forEach(function(product) {

            let productName = product.innerText.toLowerCase();

            if (productName.includes(searchValue)) {
                product.style.display = "";
            } else {
                product.style.display = "none";
            }

        });

    });

});

let cart = JSON.parse(localStorage.getItem("anandCart")) || [];

function saveCart() {
    localStorage.setItem("anandCart", JSON.stringify(cart));
}

function addToCart(name, price) {
    let item = cart.find(p => p.name === name);

    if (item) {
        item.quantity++;
    } else {
        cart.push({
            name: name,
            price: price,
            quantity: 1
        });
    }

    saveCart();
    displayCart();
    alert(name + " added to cart!");
}

function displayCart() {
    const container = document.getElementById("cart-items");
    const totalDisplay = document.getElementById("cart-total");

    if (!container || !totalDisplay) return;

    if (cart.length === 0) {
        container.innerHTML = "<p>Your shopping cart is empty.</p>";
        totalDisplay.textContent = "0";
        return;
    }

    let total = 0;

    container.innerHTML = cart.map((item, index) => {
        total += item.price * item.quantity;

        return `
        <div class="cart-item">
            <strong>${item.name}</strong>
            <p>KSh ${item.price} each</p>
            <button onclick="changeQuantity(${index}, -1)">−</button>
            <span>${item.quantity}</span>
            <button onclick="changeQuantity(${index}, 1)">+</button>
            <button onclick="removeItem(${index})">Remove</button>
        </div>`;
    }).join("");

    totalDisplay.textContent = total.toLocaleString();
}

function changeQuantity(index, amount) {
    cart[index].quantity += amount;

    if (cart[index].quantity <= 0) {
        cart.splice(index, 1);
    }

    saveCart();
    displayCart();
}

function removeItem(index) {
    cart.splice(index, 1);
    saveCart();
    displayCart();
}

function clearCart() {
    cart = [];
    saveCart();
    displayCart();
}

displayCart();

</script>
</body>
</html>
