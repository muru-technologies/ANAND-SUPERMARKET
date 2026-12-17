
<?php
session_start();

// Delivery fees by location
$deliveryFees = [
    "Voi Town" => 100,
    "Mbuyuni" => 150,
    "Mwatate" => 250,
    "Taveta" => 350,
    "Wundanyi" => 300,
    "Other" => 400
];

// Products subtotal
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ANAND SUPERMARKET | Checkout</title>
    <link rel="stylesheet" href="style.css">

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
        }

        .checkout-box input,
        .checkout-box select {
            width: 100%;
            padding: 13px;
            margin: 10px 0 18px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-sizing: border-box;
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

        .checkout-box button {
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

        .checkout-box button:hover {
            background: #065b34;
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

        <label>Payment Method</label>
        <select name="payment_method" required>
            <option value="MPESA">M-Pesa</option>
            <option value="Cash">Cash on Delivery</option>
        </select>

      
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
 

        <input type="hidden" name="delivery_fee" id="feeInput" value="0">
        <input type="hidden" name="products_total" value="<?php echo number_format(0.00, 2); ?>">
        <input type="hidden" name="products_total" id="subtotalInput">
<input type="hidden" name="delivery_fee" id="feeInput">
<input type="hidden" name="grand_total" id="grandTotalInput">
<input type="hidden" name="cart_data" id="cartData">

        <button type="submit">PLACE MY ORDER</button>

    </form>

</div>

<script>
const fees = {
    "Voi Town": 100,
    "Mbuyuni": 150,
    "Mwatate": 250,
    "Taveta": 350,
    "Wundanyi": 300,
    "Other": 400
};

// Read products from the shopping cart
const cart = JSON.parse(localStorage.getItem("anandCart") || "[]");

// Calculate products subtotal
const productsTotal = cart.reduce((sum, item) => {
    return sum + (Number(item.price) * Number(item.quantity));
}, 0);

function calculateCheckout() {
    const location = document.getElementById("location").value;
    const fee = fees[location] || 0;
    const grandTotal = productsTotal + fee;

    document.getElementById("productsTotal").textContent =
        productsTotal.toLocaleString("en-KE");

    document.getElementById("products-subtotal").textContent =
        productsTotal.toLocaleString("en-KE");

    document.getElementById("deliveryFee").textContent =
        fee.toLocaleString("en-KE");

    document.getElementById("delivery-fee").textContent =
        fee.toLocaleString("en-KE");

    document.getElementById("grandTotal").textContent =
        grandTotal.toLocaleString("en-KE");

    document.getElementById("grand-total").textContent =
        grandTotal.toLocaleString("en-KE");

    document.getElementById("subtotalInput").value = productsTotal;
    document.getElementById("feeInput").value = fee;
    document.getElementById("grandTotalInput").value = grandTotal;
    document.getElementById("cartData").value = JSON.stringify(cart);
}

document.getElementById("location").addEventListener(
    "change", calculateCheckout
);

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
</script>


</body>
</html>
