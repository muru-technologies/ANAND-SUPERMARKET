
<?php
session_start();

$orderNumber = $_SESSION["last_order"] ?? "";

if ($orderNumber === "") {
    exit("No recent order found. Please place an order first.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Order Confirmed | ANAND Supermarket</title>

<style>
* {
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    margin: 0;
    background: #f3f6fb;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    padding: 20px;
}

.confirmation {
    background: white;
    max-width: 550px;
    width: 100%;
    padding: 40px 30px;
    text-align: center;
    border-radius: 16px;
    box-shadow: 0 8px 30px #10264b15;
}

.check {
    background: #e0f7e9;
    color: #168b58;
    width: 75px;
    height: 75px;
    display: grid;
    place-items: center;
    border-radius: 50%;
    font-size: 38px;
    margin: 0 auto 20px;
}

h1 {
    color: #10264b;
}

p {
    color: #68758a;
    line-height: 1.7;
}

.order-number {
    background: #f3f6fb;
    padding: 18px;
    border-radius: 10px;
    margin: 25px 0;
}

.order-number strong {
    display: block;
    color: #ed333b;
    font-size: 22px;
    margin-top: 8px;
}

a {
    display: inline-block;
    text-decoration: none;
    padding: 14px 22px;
    margin: 7px;
    border-radius: 8px;
    font-weight: bold;
}

.track {
    background: #ed333b;
    color: white;
}

.home {
    background: #10264b;
    color: white;
}
</style>
</head>

<body>

<div class="confirmation">

    <div class="check">✓</div>

    <h1>Order Placed Successfully!</h1>

    <p>
        Thank you for shopping with ANAND Supermarket.
        Your order has been received.
    </p>

    <div class="order-number">
        Your Order Number
        <strong><?php echo htmlspecialchars($orderNumber); ?></strong>
    </div>

    <p>Please keep your order number for tracking.</p>

    <a class="track"
       href="tracking.php?order=<?php echo urlencode($orderNumber); ?>">
       Track My Order
    </a>

    <a class="home" href="index.php">Continue Shopping</a>

</div>

</body>
</html>
