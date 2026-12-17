
<?php
$payments = [
    ["PAY001", "AN001", "John Mwangi", "M-Pesa", "MPESA12345", 2500, "Completed"],
    ["PAY002", "AN002", "Mary Akinyi", "ATM / Debit Card", "CARD56789", 1800, "Completed"],
    ["PAY003", "AN003", "Peter Kimani", "Cash on Delivery", "CASH003", 3200, "Pending"],
    ["PAY004", "AN004", "Grace Wanjiku", "Credit Card", "CARD78901", 4500, "Completed"],
    ["PAY005", "AN005", "David Otieno", "M-Pesa", "MPESA98765", 1200, "Pending"],
    ["PAY006", "AN006", "Faith Njeri", "ATM / Debit Card", "CARD45678", 2800, "Failed"]
];

$totalPayments = count($payments);
$completed = 0;
$pending = 0;
$failed = 0;
$totalAmount = 0;

foreach ($payments as $payment) {
    if ($payment[6] === "Completed") {
        $completed++;
        $totalAmount += $payment[5];
    } elseif ($payment[6] === "Pending") {
        $pending++;
    } else {
        $failed++;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ANAND | Payments Management</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f3f5f9;
    color: #202b3c;
}

.sidebar {
    width: 250px;
    height: 100vh;
    position: fixed;
    background: #102b50;
    color: white;
    padding: 28px 20px;
}

.brand {
    font-size: 25px;
    font-weight: bold;
    margin-bottom: 40px;
}

.brand span {
    color: #ff4545;
}

.sidebar a {
    display: block;
    color: #dce6f3;
    text-decoration: none;
    padding: 15px;
    margin: 8px 0;
    border-radius: 8px;
}

.sidebar a:hover,
.sidebar a.active {
    background: #244b7b;
}

.main {
    margin-left: 250px;
    padding: 30px;
}

.header {
    margin-bottom: 30px;
}

.header h1 {
    font-size: 27px;
}

.header p {
    color: #788397;
    margin-top: 8px;
}

.stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
    margin-bottom: 25px;
}

.stat {
    background: white;
    padding: 22px;
    border-radius: 12px;
    box-shadow: 0 4px 15px #00000008;
}

.stat p {
    color: #788397;
    margin-bottom: 12px;
}

.stat h2 {
    color: #102b50;
    font-size: 25px;
}

.payment-card {
    background: white;
    padding: 25px;
    border-radius: 13px;
    overflow-x: auto;
}

.payment-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 22px;
}

.search {
    padding: 12px;
    border: 1px solid #dce1e9;
    border-radius: 7px;
    width: 270px;
    max-width: 100%;
}

table {
    width: 100%;
    min-width: 950px;
    border-collapse: collapse;
}

th, td {
    padding: 15px;
    text-align: left;
    border-bottom: 1px solid #edf0f5;
}

th {
    background: #f7f8fb;
    color: #68758a;
}

.status {
    padding: 7px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.completed {
    background: #e1f7e9;
    color: #188344;
}

.pending {
    background: #fff0d6;
    color: #a66b00;
}

.failed {
    background: #ffe3e3;
    color: #d52c2c;
}

.method {
    font-weight: bold;
    color: #102b50;
}

.demo-note {
    color: #788397;
    font-size: 13px;
    margin-top: 18px;
}

@media(max-width: 1100px) {
    .stats {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 650px) {
    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
    }

    .main {
        margin-left: 0;
        padding: 18px;
    }

    .stats {
        grid-template-columns: 1fr;
    }
}
</style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">ANAND<span>.</span></div>
    <a href="admin-dashboard.php">📊 Dashboard</a>
    <a href="inventory.php">🛒 Inventory</a>
    <a href="orders.php">📦 Orders</a>
    <a href="customers.php">👥 Customers</a>
    <a href="deliveries.php">🚚 Deliveries</a>
    <a href="payments.php" class="active">💳 Payments</a>
    <a href="index.php">🏠 View Website</a>
</aside>

<main class="main">

    <div class="header">
        <h1>Payments Management</h1>
        <p>Monitor and review supermarket payment transactions.</p>
    </div>

    <section class="stats">

        <div class="stat">
            <p>Total Transactions</p>
            <h2><?php echo $totalPayments; ?></h2>
        </div>

        <div class="stat">
            <p>Completed Payments</p>
            <h2><?php echo $completed; ?></h2>
        </div>

        <div class="stat">
            <p>Pending Payments</p>
            <h2><?php echo $pending; ?></h2>
        </div>

        <div class="stat">
            <p>Successful Revenue</p>
            <h2>KSh <?php echo number_format($totalAmount); ?></h2>
        </div>

    </section>

    <section class="payment-card">

        <div class="payment-top">
            <h2>Payment Transactions</h2>

            <input
                type="text"
                id="searchInput"
                class="search"
                placeholder="Search payments..."
                onkeyup="searchPayments()"
            >
        </div>

        <table id="paymentTable">

            <thead>
                <tr>
                    <th>Payment ID</th>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Payment Method</th>
                    <th>Reference</th>
                    <th>Amount</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

            <?php foreach ($payments as $payment): ?>

                <tr>
                    <td><?php echo htmlspecialchars($payment[0]); ?></td>
                    <td><?php echo htmlspecialchars($payment[1]); ?></td>
                    <td><?php echo htmlspecialchars($payment[2]); ?></td>

                    <td class="method">
                        <?php echo htmlspecialchars($payment[3]); ?>
                    </td>

                    <td><?php echo htmlspecialchars($payment[4]); ?></td>

                    <td>KSh <?php echo number_format($payment[5]); ?></td>

                    <td>
                        <?php
                        $statusClass = strtolower($payment[6]);
                        ?>

                        <span class="status <?php echo $statusClass; ?>">
                            <?php echo htmlspecialchars($payment[6]); ?>
                        </span>
                    </td>
                </tr>

            <?php endforeach; ?>

            </tbody>
        </table>

        <p class="demo-note">
            Sample payment records for frontend demonstration only.
            Real payment processing and verification will be implemented by the backend developer.
        </p>

    </section>

</main>

<script>
function searchPayments() {
    const filter = document.getElementById("searchInput").value.toLowerCase();
    const rows = document.querySelectorAll("#paymentTable tbody tr");

    rows.forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(filter)
            ? ""
            : "none";
    });
}
</script>

</body>
</html>
