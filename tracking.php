
<?php
session_start();
require_once "db.php";

$orderNumber = trim($_GET["order"] ?? "");
$order = null;
$error = "";

if ($orderNumber !== "") {
    $stmt = $conn->prepare(
        "SELECT customer_name, phone, location,
         delivery_fee, total_amount, payment_method,
         order_number, order_status
         FROM orders WHERE order_number = ?"
    );

    if ($stmt) {
        $stmt->bind_param("s", $orderNumber);
        $stmt->execute();

        $result = $stmt->get_result();
        $order = $result->fetch_assoc();

        if (!$order) {
            $error = "Order number not found. Please check and try again.";
        }

        $stmt->close();
    } else {
        $error = "Unable to retrieve order details.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Track Order | ANAND Supermarket</title>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f3f6fb;
    color: #17233b;
}

header {
    background: #10264b;
    color: white;
    padding: 20px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

.logo {
    font-size: 25px;
    font-weight: bold;
}

.logo span {
    color: #ed333b;
}

header a {
    color: white;
    text-decoration: none;
    margin-left: 20px;
}

.container {
    width: 90%;
    max-width: 1100px;
    margin: 35px auto;
}

.intro {
    text-align: center;
    margin-bottom: 28px;
}

.intro h1 {
    font-size: 32px;
    margin-bottom: 10px;
}

.intro p {
    color: #69758a;
}

.search-box, .card {
    background: white;
    padding: 25px;
    border-radius: 14px;
    box-shadow: 0 5px 20px #10264b10;
    margin-bottom: 22px;
}

.search-box form {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}

.search-box input {
    flex: 1;
    min-width: 220px;
    padding: 15px;
    border: 1px solid #dce2eb;
    border-radius: 8px;
    font-size: 15px;
}

button {
    background: #ed333b;
    color: white;
    border: none;
    padding: 15px 25px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
}

button:hover {
    background: #c9212a;
}

.notice {
    background: #fff5df;
    color: #805b13;
    padding: 13px;
    border-radius: 8px;
    margin-top: 15px;
    font-size: 13px;
}

#trackingResult {
    display: none;
}

.order-heading {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    flex-wrap: wrap;
    align-items: center;
}

.status {
    background: #fff0e0;
    color: #b36a00;
    padding: 9px 15px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: bold;
}

.timeline {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 8px;
    margin: 30px 0 15px;
}

.step {
    text-align: center;
    position: relative;
    color: #9aa4b4;
    font-size: 13px;
}

.circle {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background: #e5e9f0;
    margin: 0 auto 10px;
    display: grid;
    place-items: center;
    font-weight: bold;
}

.step.done .circle {
    background: #168b58;
    color: white;
}

.step.active .circle {
    background: #ed333b;
    color: white;
}

.step.done, .step.active {
    color: #17233b;
    font-weight: bold;
}

#deliveryMap {
    height: 350px;
    width: 100%;
    border-radius: 12px;
    margin-top: 18px;
}

.map-note {
    color: #788397;
    font-size: 13px;
    margin-top: 12px;
}

footer {
    text-align: center;
    padding: 25px;
    background: #10264b;
    color: white;
    margin-top: 45px;
}

@media(max-width: 650px) {
    .timeline {
        grid-template-columns: 1fr;
        gap: 15px;
    }

    .step {
        display: flex;
        align-items: center;
        gap: 12px;
        text-align: left;
    }

    .circle {
        margin: 0;
        flex-shrink: 0;
    }

    header nav a {
        margin-left: 0;
        margin-right: 12px;
    }
}
</style>
</head>

<body>

<header>
    <div class="logo">ANAND <span>SUPERMARKET</span></div>
    <nav>
        <a href="index.php">Home</a>
        <a href="index.php">Shop</a>
        <a href="checkout.php">Checkout</a>
    </nav>
</header>

<div class="container">

    <div class="intro">
        <h1>Track Your Order</h1>
        <p>Stay updated on your ANAND Supermarket delivery.</p>
    </div>

    <div class="search-box">
        <h3>Enter your order number</h3>
        <br>
        
<form method="GET" action="tracking.php">
    <input type="text"
           name="order"
           id="orderNumber"
           placeholder="Enter your ANAND order number"
           value="<?php echo htmlspecialchars($orderNumber); ?>"
           required>

    <button type="submit">Track Order</button>
</form>

        <?php if ($error !== ""): ?>
    <p style="color:red;margin-top:15px;">
        <?php echo htmlspecialchars($error); ?>
    </p>
<?php endif; ?>

        <div class="notice">
            Frontend preview: this page currently demonstrates the tracking design.
            Real order lookup and delivery updates will work after backend integration.
        </div>
    </div>

<div class="card">
    <h2>🛒 Order Summary</h2>
    <p style="color:#788397;margin-top:8px;">
        Your purchase and delivery details
    </p>

    <div style="margin-top:20px;display:grid;
    grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:15px;">

        <div style="background:#f3f6fb;padding:16px;border-radius:10px;">
            <small>Customer Name</small>
            <h3 style="margin-top:8px;">ANAND Customer</h3>
        </div>

<?php if ($order): ?>
<div class="card">
    <h2>🛒 Order Summary</h2>
    <p style="color:#788397;margin-top:8px;">
        Your actual purchase and delivery details
    </p>

    <div style="display:grid;
    grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
    gap:15px;margin-top:20px;">

        <div style="background:#f3f6fb;padding:16px;border-radius:10px;">
            <small>Customer Name</small>
            <h3><?php echo htmlspecialchars($order["customer_name"]); ?></h3>
        </div>

        <div style="background:#f3f6fb;padding:16px;border-radius:10px;">
            <small>Phone Number</small>
            <h3><?php echo htmlspecialchars($order["phone"]); ?></h3>
        </div>

        <div style="background:#f3f6fb;padding:16px;border-radius:10px;">
            <small>Delivery Location</small>
            <h3><?php echo htmlspecialchars($order["location"]); ?></h3>
        </div>
    </div>

    <h3 style="margin-top:25px;">Payment Breakdown</h3>

    <div style="margin-top:15px;line-height:2.5;">
        <div style="display:flex;justify-content:space-between;">
            <span>Products and Delivery Total</span>
            <b>KSh <?php echo number_format($order["total_amount"], 2); ?></b>
        </div>

        <div style="display:flex;justify-content:space-between;">
            <span>Delivery Fee</span>
            <b>KSh <?php echo number_format($order["delivery_fee"], 2); ?></b>
        </div>

        <div style="display:flex;justify-content:space-between;">
            <span>Payment Method</span>
            <b><?php echo htmlspecialchars($order["payment_method"]); ?></b>
        </div>
    </div>
</div>
<?php endif; ?>


        <div style="display:flex;justify-content:space-between;">
            <span>Delivery Fee</span>
            <b>KSh 100</b>
        </div>

        <hr style="border:0;border-top:1px solid #ddd;margin:12px 0;">

        <div style="display:flex;justify-content:space-between;
        color:#ed333b;font-size:19px;">
            <b>Grand Total</b>
            <b>KSh 2,100</b>
        </div>
    </div>
</div>

    <div class="card">
    <div class="order-heading">

    <div id="trackingResult">

        <div class="card">
            <div class="order-heading">
                <div>
                    <h2>Order <span id="displayOrder"></span></h2>
                    <p style="color:#788397;margin-top:8px;">
                        ANAND delivery progress preview
                    </p>
                </div>
                <span class="status">DEMO STATUS: PROCESSING</span>
            </div>

<?php
$statusSteps = [
    "Order Received",
    "Confirmed",
    "Processing",
    "Out for Delivery",
    "Delivered"
];

$currentStatus = $order["order_status"] ?? "";

$statusIndex = array_search($currentStatus, $statusSteps);

if ($statusIndex === false) {
    $statusIndex = 0;
}
?>

<div class="timeline">
    <?php foreach ($statusSteps as $index => $step): ?>
        <div class="step
            <?php
            if ($index < $statusIndex) echo 'done';
            elseif ($index === $statusIndex) echo 'active';
            ?>">
            
            <div class="circle">
                <?php echo $index < $statusIndex ? '✓' : $index + 1; ?>
            </div>

            <span><?php echo htmlspecialchars($step); ?></span>
        </div>
    <?php endforeach; ?>
</div>


                <div class="step">
                    <div class="circle">5</div>
                    <span>Delivered</span>
                </div>
            </div>
        </div>

        <div class="card">

<div class="card">
  <h2>Admin Order Management (Demo)</h2>
    <p style="color:#788397;margin:10px 0 18px;">
        Update the order progress (frontend demonstration).
    </p>

    <label for="adminStatus"><b>Change Order Status:</b></label>

    <select id="adminStatus"
        onchange="updateTracking(Number(this.value))"
        style="width:100%;padding:14px;margin-top:12px;
        border:1px solid #dce2eb;border-radius:8px;">

        <option value="0">Order Placed</option>
        <option value="1">Confirmed</option>
        <option value="2" selected>Processing</option>
        <option value="3">Out for Delivery</option>
        <option value="4">Delivered</option>
    </select>

    <p style="margin-top:15px;color:#168b58;font-size:13px;">
        Select a status to preview the customer's tracking progress.
    </p>
</div>

<div class="card">
    <h2>🚴 Delivery Information</h2>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:18px;margin-top:20px;">

        <div style="background:#f3f6fb;padding:18px;border-radius:10px;">
            <p style="color:#788397;font-size:13px;">Delivery Rider</p>
            <h3 style="margin-top:8px;">ANAND Delivery Team</h3>
        </div>

        <div style="background:#f3f6fb;padding:18px;border-radius:10px;">
            <p style="color:#788397;font-size:13px;">Estimated Delivery</p>
            <h3 style="margin-top:8px;color:#168b58;">30–45 Minutes</h3>
        </div>

        <div style="background:#f3f6fb;padding:18px;border-radius:10px;">
            <p style="color:#788397;font-size:13px;">Delivery Status</p>
            <h3 id="deliveryStatus" style="margin-top:8px;">Processing</h3>
        </div>

    </div>

    <p style="margin-top:18px;color:#788397;font-size:13px;">
        Rider contact and live delivery information will be connected to the backend.
    </p>
</div>


            <h2>Delivery Location</h2>
            <p style="color:#788397;margin-top:8px;">
                Map preview — actual customer and rider coordinates will be connected by the backend.
            </p>

            <div id="deliveryMap"></div>

            <p class="map-note">
                Map currently shows the Voi area as a sample location, not a live rider position.
            </p>
        </div>

    </div>
</div>

<footer>
    &copy; <?php echo date("Y"); ?> ANAND Supermarket.
    All rights reserved.
</footer>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
let mapInitialized = false;

document.getElementById("trackingForm").addEventListener("submit", function(e) {
    e.preventDefault();

    const order = document.getElementById("orderNumber").value.trim();

    if (!order) {
        alert("Please enter your order number.");
        return;
    }

    document.getElementById("displayOrder").textContent = order;
    document.getElementById("trackingResult").style.display = "block";

    if (!mapInitialized) {
        const map = L.map("deliveryMap").setView([-3.396, 38.556], 13);

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
document.getElementById("deliveryStatus").textContent =
    statuses[statusIndex];
<script>
let mapInitialized = false;

const statuses = [
    "Order Received",
    "Confirmed",
    "Processing",
    "Out for Delivery",
    "Delivered"
];

document.getElementById("trackingForm").addEventListener("submit", function(e) {
    e.preventDefault();

    const order = document.getElementById("orderNumber").value.trim();

    if (!order) return;

    document.getElementById("displayOrder").textContent = order;
    document.getElementById("trackingResult").style.display = "block";

    if (!mapInitialized) {
        const map = L.map("deliveryMap").setView([-3.396, 38.556], 13);

        L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
            attribution: "&copy; OpenStreetMap contributors"
        }).addTo(map);

        L.marker([-3.396, 38.556])
            .addTo(map)
            .bindPopup("Sample delivery area - Voi");

        mapInitialized = true;
        setTimeout(() => map.invalidateSize(), 200);
    }

    document.getElementById("trackingResult").scrollIntoView({
        behavior: "smooth"
    });
});

function updateTracking(statusIndex) {
    document.querySelectorAll(".timeline .step").forEach((step, index) => {
        step.classList.remove("done", "active");

        const circle = step.querySelector(".circle");

        if (index < statusIndex) {
            step.classList.add("done");
            circle.textContent = "✓";
        } else if (index === statusIndex) {
            step.classList.add("active");
            circle.textContent = index + 1;
        } else {
            circle.textContent = index + 1;
        }
    });

    document.querySelector(".status").textContent =
        "DEMO STATUS: " + statuses[statusIndex].toUpperCase();
}
</script>
</body>
</html>
