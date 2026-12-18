
<?php
session_start();
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Invalid request.");
}

$name = trim($_POST["customer_name"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$location = trim($_POST["location"] ?? "");
$payment = $_POST["payment_method"] ?? "";
$fee = (float)($_POST["delivery_fee"] ?? 0);

$fees = [
    "Voi Town" => 100,
    "Mbuyuni" => 150,
    "Mwatate" => 250,
    "Taveta" => 350,
    "Wundanyi" => 300,
    "Other" => 400
];

if ($name === "" || !preg_match('/^0[17][0-9]{8}$/', $phone)
    || !isset($fees[$location])
    || !in_array($payment, ["MPESA", "Cash"], true)) {
    exit("Please enter valid customer and delivery details.");
}

$fee = $fees[$location];
$subtotal = (float)($_SESSION["cart_total"] ?? 0);

if ($subtotal <= 0) {
    exit("Your cart is empty. Please add products first.");
}

$total = $subtotal + $fee;
$orderNumber = "ANAND" . date("YmdHis") . random_int(100,999);

$sql = "INSERT INTO orders
(customer_name, phone, location, delivery_fee, total_amount,
 payment_method, order_number, order_status)
VALUES (?, ?, ?, ?, ?, ?, ?, 'Order Received')";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    exit("Database error: " . $conn->error);
}

$stmt->bind_param(
    "sssddss",
    $name,
    $phone,
    $location,
    $fee,
    $total,
    $payment,
    $orderNumber
);

if (!$stmt->execute()) {
    exit("Could not save your order.");
}

$_SESSION["last_order"] = $orderNumber;

header("Location: order_confirmation.php");
exit;
?>
