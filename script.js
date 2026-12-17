
// ANAND SUPERMARKET - PRODUCT DATA

const products = [
    {
        name: "Fresh Tomatoes",
        price: 80,
        category: "Vegetables",
        image: "https://images.unsplash.com/photo-1546094096-0df4bcaaa337?w=500"
    },
    {
        name: "Fresh Apples",
        price: 150,
        category: "Fruits",
        image: "https://images.unsplash.com/photo-1560806887-1e4cd0b6cbd6?w=500"
    },
    {
        name: "Fresh Milk",
        price: 70,
        category: "Dairy",
        image: "https://images.unsplash.com/photo-1563636619-e9143da7973b?w=500"
    },
    {
        name: "Fresh Bread",
        price: 65,
        category: "Bakery",
        image: "https://images.unsplash.com/photo-1509440159596-0249088772ff?w=500"
    },
    {
        name: "Orange Juice",
        price: 120,
        category: "Drinks",
        image: "https://images.unsplash.com/photo-1600271886742-f049cd451bba?w=500"
    },
    {
        name: "Cooking Oil",
        price: 250,
        category: "Household",
        image: "https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?w=500"
    }

// SHOPPING CART
let cart = [];

// DISPLAY PRODUCTS
function displayProducts(items = products) {

    const productList = document.getElementById("product-list");

    if (!productList) return;

    productList.innerHTML = "";

    if (items.length === 0) {
        productList.innerHTML = "<p>No products found.</p>";
        return;
    }

    items.forEach(product => {

        const index = products.indexOf(product);

        productList.innerHTML += `
            <div class="product-card">

                <img src="${product.image}"
                     alt="${product.name}"
                     onerror="this.src='https://placehold.co/400x300?text=Product'">

                <h3>${product.name}</h3>

                <p>${product.category}</p>

                <h4>KSh ${product.price.toLocaleString()}</h4>

                <button onclick="addToCart(${index})">
                    Add To Cart 🛒
                </button>

            </div>
        `;
    });
}

// FILTER BY CATEGORY
function filterCategory(category) {

    if (category === "All") {
        displayProducts(products);
    } else {
        const filtered = products.filter(product =>
            product.category === category
        );

        displayProducts(filtered);
    }

    document.getElementById("products").scrollIntoView({
        behavior: "smooth"
    });
}

// SEARCH PRODUCTS
function searchProducts() {

    const searchValue = document
        .getElementById("search-input")
        .value.toLowerCase();

    const filtered = products.filter(product =>
        product.name.toLowerCase().includes(searchValue) ||
        product.category.toLowerCase().includes(searchValue)
    );

    displayProducts(filtered);
}

// ADD TO CART

function getCart() {
    return JSON.parse(localStorage.getItem("anandCart")) || [];
}

function saveCart(cart) {
    localStorage.setItem("anandCart", JSON.stringify(cart));
}

function addToCart(name, price) {
    let cart = getCart();
    let existing = cart.find(item => item.name === name);

    if (existing) {
        existing.quantity++;
    } else {
        cart.push({name, price, quantity: 1});
    }

    saveCart(cart);
    renderCart();

    alert(name + " added successfully!");
}

function renderCart() {
    let cart = getCart();
    let container = document.getElementById("cart-items");
    let total = 0;

    if (!container) return;

    if (cart.length === 0) {
        container.innerHTML = "Your cart is empty.";
    } else {
        container.innerHTML = cart.map((item, index) => {
            total += item.price * item.quantity;

            return `
                <div class="cart-item">
                    <div>
                        <strong>${item.name}</strong><br>
                        KSh ${item.price} × ${item.quantity}
                    </div>
                    <button onclick="removeItem(${index})">
                        Remove
                    </button>
                </div>
            `;
        }).join("");
    }

    document.getElementById("cart-total").textContent =
        total.toLocaleString();
}

function removeItem(index) {
    let cart = getCart();
    cart.splice(index, 1);
    saveCart(cart);
    renderCart();
}

function clearCart() {
    localStorage.removeItem("anandCart");
    renderCart();
}

function checkout() {
    if (getCart().length === 0) {
        alert("Your shopping cart is empty!");
        return;
    }

    alert("Your cart is ready for checkout!");
}

document.addEventListener("DOMContentLoaded", renderCart);


// UPDATE CART COUNT
function updateCart() {

    const cartCount = document.getElementById("cart-count");

    const totalItems = cart.reduce(
        (total, item) => total + item.quantity,
        0
    );

    if (cartCount) {
        cartCount.textContent = totalItems;
    }

    console.log("Current cart:", cart);
}

// LOAD PRODUCTS WHEN PAGE OPENS
document.addEventListener("DOMContentLoaded", function() {
    displayProducts(products);
});

];

// SHOPPING CART
let cart = [];

// DISPLAY PRODUCTS
function displayProducts() {

    const productList = document.getElementById("product-list");

    if (!productList) return;

    productList.innerHTML = "";

    products.forEach((product, index) => {

        productList.innerHTML += `
            <div class="product-card">

                <img src="${product.image}"
                     alt="${product.name}">

                <h3>${product.name}</h3>

                <p>${product.category}</p>

                <h4>KSh ${product.price}</h4>

                <button onclick="addToCart(${index})">
                    Add To Cart
                </button>

            </div>
        `;
    });
}

// ADD PRODUCTS TO CART
function addToCart(index) {


const products = [

    // UNGA AND CEREALS
    {
        name: "Jogoo Maize Flour 2kg",
        price: 180,
        category: "Unga & Cereals",
        image: "https://images.unsplash.com/photo-1601593768792-1b9a7c7f6d6b?w=500"
    },
    {
        name: "Pembe Maize Flour 2kg",
        price: 175,
        category: "Unga & Cereals",
        image: "https://images.unsplash.com/photo-1574323347407-f5e1ad6d020b?w=500"
    },
    {
        name: "Wheat Flour 2kg",
        price: 190,
        category: "Unga & Cereals",
        image: "https://images.unsplash.com/photo-1627485937980-221c88ac04f9?w=500"
    },
    {
        name: "Ngano (Wheat Grains) 1kg",
        price: 120,
        category: "Unga & Cereals",
        image: "https://images.unsplash.com/photo-1574323347407-f5e1ad6d020b?w=500"
    },
    {
        name: "Sorghum Flour 1kg",
        price: 150,
        category: "Unga & Cereals",
        image: "https://images.unsplash.com/photo-1601593768792-1b9a7c7f6d6b?w=500"
    },

    // RICE AND GRAINS
    {
        name: "Pishori Rice 2kg",
        price: 350,
        category: "Rice & Grains",
        image: "https://images.unsplash.com/photo-1586201375761-83865001e31c?w=500"
    },
    {
        name: "Basmati Rice 2kg",
        price: 420,
        category: "Rice & Grains",
        image: "https://images.unsplash.com/photo-1516684732162-798a0062be99?w=500"
    },
    {
        name: "White Rice 2kg",
        price: 280,
        category: "Rice & Grains",
        image: "https://images.unsplash.com/photo-1586201375761-83865001e31c?w=500"
    },
    {
        name: "Green Grams 1kg",
        price: 180,
        category: "Rice & Grains",
        image: "https://images.unsplash.com/photo-1515543904379-3d757afe72e4?w=500"
    },
    {
        name: "Dry Beans 1kg",
        price: 160,
        category: "Rice & Grains",
        image: "https://images.unsplash.com/photo-1551462147-ff29053bfc14?w=500"
    },

    // VEGETABLES
    {
        name: "Fresh Tomatoes 1kg",
        price: 80,
        category: "Vegetables",
        image: "https://images.unsplash.com/photo-1546094096-0df4bcaaa337?w=500"
    },
    {
        name: "Fresh Potatoes 1kg",
        price: 100,
        category: "Vegetables",
        image: "https://images.unsplash.com/photo-1518977676601-b53f82aba655?w=500"
    },
    {
        name: "Fresh Onions 1kg",
        price: 120,
        category: "Vegetables",
        image: "https://images.unsplash.com/photo-1508747703725-719777637510?w=500"
    },

    // FRUITS
    {
        name: "Fresh Apples",
        price: 150,
        category: "Fruits",
        image: "https://images.unsplash.com/photo-1560806887-1e4cd0b6cbd6?w=500"
    },
    {
        name: "Bananas 1kg",
        price: 100,
        category: "Fruits",
        image: "https://images.unsplash.com/photo-1571771894821-ce9b6c11b08e?w=500"
    },

    // DAIRY
    {
        name: "Fresh Milk 500ml",
        price: 65,
        category: "Dairy",
        image: "https://images.unsplash.com/photo-1563636619-e9143da7973b?w=500"
    },
    {
        name: "Margarine 500g",
        price: 180,
        category: "Dairy",
        image: "https://images.unsplash.com/photo-1589985270826-4b7bb135bc9d?w=500"
    },

    // DRINKS
    {
        name: "Orange Juice 1L",
        price: 150,
        category: "Drinks",
        image: "https://images.unsplash.com/photo-1600271886742-f049cd451bba?w=500"
    },
    {
        name: "Mineral Water 1L",
        price: 60,
        category: "Drinks",
        image: "https://images.unsplash.com/photo-1564419320461-6870880221ad?w=500"
    },

    // HOUSEHOLD
    {
        name: "Cooking Oil 1L",
        price: 280,
        category: "Household",
        image: "https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?w=500"
    },
    {
        name: "White Sugar 1kg",
        price: 170,
        category: "Household",
        image: "https://images.unsplash.com/photo-1581441363689-1f3c3c414635?w=500"
    },
    {
        name: "Laundry Detergent",
        price: 220,
        category: "Household",
        image: "https://images.unsplash.com/photo-1604335399105-a0c585fd81a1?w=500"
    }
];


// UPDATE CART
function updateCart() {

    const cartCount = document.getElementById("cart-count");

    const totalItems = cart.reduce(
        (total, item) => total + item.quantity, 0
    );

    if (cartCount) {
        cartCount.textContent = totalItems;
    }

    console.log("Shopping Cart:", cart);
}

// SEARCH PRODUCTS
function searchProducts() {

    const searchInput = document.getElementById("search-input");

    if (!searchInput) return;

    const searchValue = searchInput.value.toLowerCase();

    const filteredProducts = products.filter(product =>
        product.name.toLowerCase().includes(searchValue) ||
        product.category.toLowerCase().includes(searchValue)
    );

    const productList = document.getElementById("product-list");

    productList.innerHTML = "";

    filteredProducts.forEach(product => {

        const index = products.indexOf(product);

        productList.innerHTML += `
            <div class="product-card">
                <img src="${product.image}" alt="${product.name}">
                <h3>${product.name}</h3>
                <p>${product.category}</p>
                <h4>KSh ${product.price}</h4>
                <button onclick="addToCart(${index})">
                    Add To Cart
                </button>
            </div>
        `;
    });
}

// START WEBSITE
document.addEventListener("DOMContentLoaded", function() {

    displayProducts();

    console.log("ANAND SUPERMARKET website is running!");

});

// DEMO ORDER TRACKING

const sampleOrders = {
    "ANAND1001": {
        status: "Order Confirmed",
        message: "Your order has been received successfully."
    },

    "ANAND1002": {
        status: "Preparing Order",
        message: "Our team is packing your shopping."
    },

    "ANAND1003": {
        status: "Out for Delivery",
        message: "Your shopping is on its way!"
    },

    "ANAND1004": {
        status: "Delivered",
        message: "Your order has been delivered. Thank you!"
    }
};

function trackOrder() {

    const orderInput = document.getElementById("orderNumber");
    const result = document.getElementById("tracking-result");

    const orderNumber = orderInput.value.trim().toUpperCase();

    if (orderNumber === "") {
        result.innerHTML = "Please enter your order number.";
        return;
    }

    const order = sampleOrders[orderNumber];

    if (order) {

        result.innerHTML = `
            <h3>Order: ${orderNumber}</h3>
            <h2>${order.status}</h2>
            <p>${order.message}</p>
            <p>Thank you for shopping with ANAND SUPERMARKET!</p>
        `;

    } else {

        result.innerHTML = `
            <p style="color:red;">
                Order not found. Please check your order number.
            </p>
        `;
    }
}

function calculateDelivery() {

    const location = document.getElementById("delivery-location");

    const deliveryFee = Number(location.value || 0);

    document.getElementById("delivery-price").textContent =
        "KSh " + deliveryFee.toLocaleString("en-KE");

    document.getElementById("final-delivery").textContent =
        "KSh " + deliveryFee.toLocaleString("en-KE");
}
