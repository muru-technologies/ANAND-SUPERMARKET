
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

$total = $_SESSION['cart_total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ANAND SUPERMARKET | Checkout</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .checkout-box {
            max-width: 650px;
            margin: 40px auto;
            padding: 30px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px #0002;
        }
        .checkout-box input,
        .checkout-box select {
            width: 100%;
            padding: 13px;
            margin: 10px 0 18px;
            border: 1px solid #ddd;
            border-radius: 8px;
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
        }
        .total {
            background: #e9f8ef;
            padding: 15px;
            margin: 15px 0;
            border-radius: 8px;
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
               placeholder="07XXXXXXXX" pattern="0[17][0-9]{8}"
               required>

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

        <div class="total">
            <p>Products Total: KSh <span id="productsTotal">
                <?php echo number_format($total, 2); ?>
            </span></p>
            <p>Delivery Fee: KSh <span id="deliveryFee">0</span></p>
            <h3>Grand Total: KSh <span id="grandTotal">
                <?php echo number_format($total, 2); ?>
            </span></h3>
        </div>

        <input type="hidden" name="delivery_fee" id="feeInput">
        <button type="submit">PLACE MY ORDER</button>

    </form>
</div>

<script>
const fees = <?php echo json_encode($deliveryFees); ?>;
const productsTotal = <?php echo (float)$total; ?>;

document.getElementById("location").addEventListener("change", function() {
    let fee = fees[this.value] || 0;

    document.getElementById("deliveryFee").textContent = fee;
    document.getElementById("grandTotal").textContent =
        (productsTotal + fee).toFixed(2);

    document.getElementById("feeInput").value = fee;
});
</script>

</body>
</html>
