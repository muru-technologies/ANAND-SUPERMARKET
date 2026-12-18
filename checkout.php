
<?php
session_start();

$deliveryFees = [
    "Voi Town" => 100,
    "Mbuyuni" => 150,
    "Mwatate" => 250,
    "Taveta" => 350,
    "Wundanyi" => 300,
    "Other" => 400
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ANAND SUPERMARKET | Checkout</title>

    <link rel="stylesheet" href="style.css">

    <!-- Leaflet Map CSS -->
    <link rel="stylesheet"
    href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <style>
        body {
            background: #f3f5f9;
            font-family: Arial, sans-serif;
        }

        .checkout-box {
            max-width: 650px;
            margin: 40px auto;
            padding: 30px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px #0002;
        }

        .checkout-box h1 {
            color: #071d49;
            margin-bottom: 5px;
        }

        .checkout-box label {
            display: block;
            margin-top: 15px;
        }

        .checkout-box input,
        .checkout-box select {
            width: 100%;
            padding: 13px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-sizing: border-box;
        }

        .delivery-map-section {
            background: white;
            padding: 18px;
            margin: 20px 0;
            border-radius: 12px;
            box-shadow: 0 4px 15px #0001;
        }

        .delivery-map-section h3 {
            color: #1769aa;
        }

        .map-search {
            display: flex;
            gap: 10px;
            margin: 15px 0;
        }

        .map-search input {
            flex: 1;
            min-width: 0;
        }

        .map-search button {
            width: 100px;
            background: #1769aa;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        #deliveryMap {
            height: 350px;
            width: 100%;
            border-radius: 12px;
            margin-top: 15px;
            z-index: 1;
        }

        #searchResults {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .location-result {
            width: 100%;
            background: #f3f7fc;
            color: #173653;
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
            cursor: pointer;
            border-radius: 6px;
        }

        #selectedLocation {
            color: #279b59;
            font-weight: bold;
            margin-top: 15px;
            overflow-wrap: anywhere;
        }

        .payment-summary {
            background: #f1f6ff;
            padding: 20px;
            margin: 20px 0;
            border-radius: 10px;
        }

        .payment-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            gap: 15px;
        }

        .grand-total {
            color: #ed3038;
            font-size: 21px;
            font-weight: bold;
        }

        .checkout-box button.place-order {
            width: 100%;
            padding: 15px;
            background: #087443;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
        }

        .checkout-box button.place-order:hover {
            background: #065b34;
        }

        @media(max-width: 600px) {
            .checkout-box {
                margin: 12px;
                padding: 18px;
            }

            #deliveryMap {
                height: 300px;
            }
        }
    </style>
</head>

<body>

<div class="checkout-box">

    <h1>ANAND SUPERMARKET</h1>
    <h2>Customer Checkout</h2>
    <p>Please provide your delivery information.</p>

    <form action="place_order.php" method="POST">

        <label>Customer Full Name</label>
        <input type="text" name="customer_name"
               placeholder="Enter your full name" required>

        <label>Phone Number</label>
        <input type="tel" name="phone"
               placeholder="07XXXXXXXX"
               pattern="0[17][0-9]{8}" required>

        <label>Delivery Location</label>

        <select name="location" id="location" required>
            <option value="">Select your location</option>

            <?php foreach ($deliveryFees as $location => $fee): ?>
                <option value="<?php echo htmlspecialchars($location); ?>">
                    <?php echo htmlspecialchars($location); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <!-- DELIVERY MAP -->
        <div class="delivery-map-section">

            <h3>📍 Select Your Delivery Location</h3>

            <p>Search for your area or click on the map.</p>

            <div class="map-search">

                <input type="text"
                       id="locationSearch"
                       placeholder="Search Voi, Mwatate, Mbuyuni...">

                <button type="button" onclick="searchLocation()">
                    Search
                </button>

            </div>

            <div id="searchResults"></div>

            <div id="deliveryMap"></div>

            <p id="selectedLocation">
                No delivery location selected yet.
            </p>

            <input type="hidden" name="latitude" id="latitude">
            <input type="hidden" name="longitude" id="longitude">

        </div>

        <!-- PAYMENT -->
        <label>Payment Method</label>

        <select name="payment_method" required>
            <option value="MPESA">M-Pesa</option>
            <option value="Cash">Cash on Delivery</option>
        </select>

        <!-- PAYMENT SUMMARY -->
        <div class="payment-summary">

            <h2>Order Payment Summary</h2>

            <div class="payment-row">
                <span>Products Subtotal</span>
                <strong>KSh <span id="products-subtotal">0.00</span></strong>
            </div>

            <div class="payment-row">
                <span>Delivery Fee</span>
                <strong>KSh <span id="delivery-fee">0.00</span></strong>
            </div>

            <hr>

            <div class="payment-row grand-total">
                <span>GRAND TOTAL</span>
                <strong>KSh <span id="grand-total">0.00</span></strong>
            </div>

        </div>

        <!-- ORDER DATA -->
        <input type="hidden" name="products_total" id="subtotalInput">
        <input type="hidden" name="delivery_fee" id="feeInput">
        <input type="hidden" name="grand_total" id="grandTotalInput">
        <input type="hidden" name="cart_data" id="cartData">

        <button type="submit" class="place-order">
            PLACE MY ORDER
        </button>

    </form>

</div>

<!-- LEAFLET LIBRARY -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>

// DELIVERY FEES
const fees = {
    "Voi Town": 100,
    "Mbuyuni": 150,
    "Mwatate": 250,
    "Taveta": 350,
    "Wundanyi": 300,
    "Other": 400
};

// SHOPPING CART
const cart = JSON.parse(localStorage.getItem("anandCart") || "[]");

const productsTotal = cart.reduce((sum, item) => {
    return sum + (Number(item.price) * Number(item.quantity));
}, 0);

// CALCULATE CHECKOUT
function calculateCheckout() {

    const location = document.getElementById("location").value;

    const fee = fees[location] || 0;

    const grandTotal = productsTotal + fee;

    document.getElementById("products-subtotal").textContent =
        productsTotal.toLocaleString("en-KE", {
            minimumFractionDigits: 2
        });

    document.getElementById("delivery-fee").textContent =
        fee.toLocaleString("en-KE", {
            minimumFractionDigits: 2
        });

    document.getElementById("grand-total").textContent =
        grandTotal.toLocaleString("en-KE", {
            minimumFractionDigits: 2
        });

    document.getElementById("subtotalInput").value = productsTotal;
    document.getElementById("feeInput").value = fee;
    document.getElementById("grandTotalInput").value = grandTotal;

    document.getElementById("cartData").value =
        JSON.stringify(cart);
}

document.getElementById("location").addEventListener(
    "change", calculateCheckout
);

// PREVENT EMPTY ORDERS
document.querySelector("form").addEventListener("submit", function(event) {

    if (cart.length === 0) {
        event.preventDefault();
        alert("Your shopping cart is empty. Please add products first.");
        return;
    }

    if (!document.getElementById("location").value) {
        event.preventDefault();
        alert("Please select your delivery location.");
        return;
    }

    calculateCheckout();
});

calculateCheckout();


// INITIALIZE MAP
let map;
let marker;

document.addEventListener("DOMContentLoaded", function() {

    map = L.map("deliveryMap").setView([-3.396, 38.556], 12);

    L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    marker = L.marker([-3.396, 38.556], {
        draggable: true
    }).addTo(map);

    updateLocation(-3.396, 38.556);

    map.on("click", function(event) {

        marker.setLatLng(event.latlng);

        updateLocation(event.latlng.lat, event.latlng.lng);

    });

    marker.on("dragend", function() {

        const position = marker.getLatLng();

        updateLocation(position.lat, position.lng);

    });

    setTimeout(function() {
        map.invalidateSize();
    }, 500);

});


// UPDATE DELIVERY COORDINATES
function updateLocation(lat, lng) {

    document.getElementById("latitude").value = lat.toFixed(6);

    document.getElementById("longitude").value = lng.toFixed(6);

    document.getElementById("selectedLocation").textContent =
        "Selected coordinates: " +
        lat.toFixed(5) + ", " + lng.toFixed(5);

}


// SEARCH DELIVERY LOCATION
async function searchLocation() {

    const query = document.getElementById("locationSearch").value.trim();

    const results = document.getElementById("searchResults");

    if (!query) {
        results.textContent = "Please enter a location.";
        return;
    }

    results.textContent = "Searching locations...";

    try {

        const url = "https://photon.komoot.io/api/?q=" +
            encodeURIComponent(query + ", Kenya") +
            "&limit=5&lat=-3.396&lon=38.556";

        const response = await fetch(url);

        if (!response.ok) {
            throw new Error("Location search failed");
        }

        const data = await response.json();

        results.innerHTML = "";

        if (!data.features.length) {
            results.textContent = "No locations found. Try another name.";
            return;
        }

        data.features.forEach(place => {

            const button = document.createElement("button");

            button.type = "button";
            button.className = "location-result";

            button.textContent = [
                place.properties.name,
                place.properties.city,
                place.properties.state
            ].filter(Boolean).join(", ");

            button.addEventListener("click", function() {

                const [lng, lat] = place.geometry.coordinates;

                marker.setLatLng([lat, lng]);

                map.setView([lat, lng], 15);

                updateLocation(lat, lng);

                results.textContent = "Selected: " + button.textContent;

            });

            results.appendChild(button);

        });

    } catch (error) {

        results.textContent =
            "Search unavailable. Check your internet connection.";

    }

}

</script>

</body>
</html>
